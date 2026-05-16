<?php

namespace App\Modules\Api\Http\Controllers\V1;

use App\Http\Resources\ReviewResource;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewController extends BaseApiController
{
    protected function resolveProduct(string $product): Product
    {
        $isId = ctype_digit($product);
        $q = $isId ? Product::where('id', $product) : Product::where('slug', $product);
        return $q->firstOrFail();
    }

    /**
     * List approved reviews for a product (public).
     */
    public function index(Request $request, string $product): JsonResponse
    {
        $productModel = $this->resolveProduct($product);
        $reviews = $productModel->approvedReviews()
            ->with('user:id,name')
            ->orderByDesc('created_at')
            ->paginate($this->perPage($request));
        return $this->success(ReviewResource::collection($reviews));
    }

    /**
     * Create a review for a product (auth).
     */
    public function store(Request $request, string $product): JsonResponse
    {
        $productModel = $this->resolveProduct($product);
        $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['nullable', 'string', 'max:255'],
            'body' => ['nullable', 'string', 'max:2000'],
        ]);
        $user = $request->user();
        $existing = Review::where('reviewable_type', Review::REVIEWABLE_PRODUCT)
            ->where('reviewable_id', $productModel->id)
            ->where('user_id', $user->id)
            ->first();
        if ($existing) {
            return $this->error('You have already reviewed this product.', 422);
        }
        $review = $productModel->reviews()->create([
            'user_id' => $user->id,
            'rating' => $request->rating,
            'title' => $request->title,
            'body' => $request->body,
            'is_approved' => false,
        ]);
        $review->load('user:id,name');
        return $this->success(new ReviewResource($review), 'Review submitted for moderation.', 201);
    }

    /**
     * Update own review.
     */
    public function update(Request $request, string $product, Review $review): JsonResponse
    {
        $productModel = $this->resolveProduct($product);
        if ((int) $review->user_id !== (int) $request->user()->id) {
            abort(404);
        }
        if ($review->reviewable_id != $productModel->id || $review->reviewable_type !== Review::REVIEWABLE_PRODUCT) {
            abort(404);
        }
        $request->validate([
            'rating' => ['sometimes', 'integer', 'min:1', 'max:5'],
            'title' => ['nullable', 'string', 'max:255'],
            'body' => ['nullable', 'string', 'max:2000'],
        ]);
        $review->update($request->only(['rating', 'title', 'body']));
        $review->load('user:id,name');
        return $this->success(new ReviewResource($review), 'Review updated.');
    }

    /**
     * Delete own review.
     */
    public function destroy(Request $request, string $product, Review $review): JsonResponse
    {
        $productModel = $this->resolveProduct($product);
        if ((int) $review->user_id !== (int) $request->user()->id) {
            abort(404);
        }
        if ($review->reviewable_id != $productModel->id || $review->reviewable_type !== Review::REVIEWABLE_PRODUCT) {
            abort(404);
        }
        $review->delete();
        $productModel->recalculateRating();
        return $this->success(null, 'Review deleted.');
    }
}
