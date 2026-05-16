<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\WishlistItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function toggle(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $user = $request->user();
        $productId = (int) $validated['product_id'];
        $product = Product::query()->where('is_active', true)->find($productId);

        if ($product === null) {
            return response()->json(['message' => 'Product not available.'], 404);
        }

        $item = WishlistItem::query()
            ->where('user_id', $user->id)
            ->where('product_id', $productId)
            ->first();

        if ($item !== null) {
            $item->delete();
            $inWishlist = false;
            $message = 'Removed from wishlist.';
        } else {
            WishlistItem::create([
                'user_id' => $user->id,
                'product_id' => $productId,
            ]);
            $inWishlist = true;
            $message = 'Added to wishlist.';
        }

        return response()->json([
            'in_wishlist' => $inWishlist,
            'product_id' => $productId,
            'count' => $user->wishlistItems()->count(),
            'message' => $message,
        ]);
    }
}
