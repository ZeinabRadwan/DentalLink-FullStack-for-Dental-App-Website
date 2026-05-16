<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Models\Review;
use App\Services\ReviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends BaseAdminController
{
    public function __construct(
        protected ReviewService $reviewService
    ) {}

    public function index(Request $request): View
    {
        $query = Review::query()->with(['user:id,name,email', 'reviewable', 'approvedBy:id,name'])
            ->forProduct();

        if ($request->filled('status')) {
            if ($request->status === 'approved') {
                $query->approved();
            } elseif ($request->status === 'pending') {
                $query->pending();
            }
        }
        if ($request->filled('product_id')) {
            $query->where('reviewable_id', $request->product_id)->where('reviewable_type', Review::REVIEWABLE_PRODUCT);
        }
        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        $reviews = $query->orderByDesc('created_at')->paginate(20)->withQueryString();
        return $this->view('reviews.index', compact('reviews'));
    }

    public function approve(Review $review): RedirectResponse
    {
        $this->reviewService->approve($review);
        return back()->with('status', 'Review approved.');
    }

    public function reject(Review $review): RedirectResponse
    {
        $this->reviewService->reject($review);
        return back()->with('status', 'Review rejected.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $product = $review->reviewable;
        $review->delete();
        if ($product && method_exists($product, 'recalculateRating')) {
            $product->recalculateRating();
        }
        return back()->with('status', 'Review deleted.');
    }
}
