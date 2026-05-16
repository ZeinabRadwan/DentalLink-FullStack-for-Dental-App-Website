<?php

namespace App\Modules\Api\Http\Controllers\V1;

use App\Http\Resources\WishlistItemResource;
use App\Models\Product;
use App\Models\WishlistItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WishlistController extends BaseApiController
{
    /**
     * List current user's wishlist.
     */
    public function index(Request $request): JsonResponse
    {
        $items = $request->user()
            ->wishlistItems()
            ->with('product')
            ->orderByDesc('created_at')
            ->get();
        return $this->success(WishlistItemResource::collection($items));
    }

    /**
     * Add product to wishlist.
     */
    public function add(Request $request): JsonResponse
    {
        $request->validate(['product_id' => ['required', 'integer', 'exists:products,id']]);
        $user = $request->user();
        $product = Product::findOrFail($request->product_id);
        $exists = $user->wishlistProducts()->where('product_id', $product->id)->exists();
        if ($exists) {
            return $this->success(null, 'Product already in wishlist.');
        }
        $item = WishlistItem::create(['user_id' => $user->id, 'product_id' => $product->id]);
        $item->load('product');
        return $this->success(new WishlistItemResource($item), 'Added to wishlist.', 201);
    }

    /**
     * Remove product from wishlist (by product_id or wishlist item id).
     */
    public function remove(Request $request): JsonResponse
    {
        $user = $request->user();
        if ($request->filled('product_id')) {
            $request->validate(['product_id' => ['required', 'integer', 'exists:products,id']]);
            $deleted = WishlistItem::where('user_id', $user->id)->where('product_id', $request->product_id)->delete();
        } elseif ($request->filled('id')) {
            $request->validate(['id' => ['required', 'integer']]);
            $deleted = WishlistItem::where('user_id', $user->id)->where('id', $request->id)->delete();
        } else {
            return $this->error('Provide product_id or id.', 422);
        }
        if (!$deleted) {
            return $this->error('Item not found in wishlist.', 404);
        }
        return $this->success(null, 'Removed from wishlist.');
    }
}
