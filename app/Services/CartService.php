<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CartService
{
    public function getOrCreateCart(User $user): Cart
    {
        return Cart::firstOrCreate(
            ['user_id' => $user->id],
            ['user_id' => $user->id]
        );
    }

    public function addItem(Cart $cart, int $productId, ?int $productVariantId, int $quantity = 1): CartItem
    {
        $product = Product::findOrFail($productId);
        if ($productVariantId) {
            ProductVariant::where('product_id', $productId)->findOrFail($productVariantId);
        }

        $existing = $cart->items()
            ->where('product_id', $productId)
            ->where('product_variant_id', $productVariantId)
            ->first();

        if ($existing) {
            $existing->update(['quantity' => $existing->quantity + $quantity]);
            return $existing->fresh();
        }

        return $cart->items()->create([
            'product_id' => $productId,
            'product_variant_id' => $productVariantId,
            'quantity' => $quantity,
        ]);
    }

    public function updateQuantity(Cart $cart, int $cartItemId, int $quantity): CartItem
    {
        $item = $cart->items()->findOrFail($cartItemId);
        if ($quantity <= 0) {
            $item->delete();
            throw new \InvalidArgumentException('Quantity must be positive; use remove to delete.');
        }
        $item->update(['quantity' => $quantity]);
        return $item->fresh();
    }

    public function removeItem(Cart $cart, int $cartItemId): void
    {
        $cart->items()->where('id', $cartItemId)->firstOrFail()->delete();
    }

    public function clear(Cart $cart): void
    {
        $cart->items()->delete();
    }

    /**
     * @return array{subtotal: float, item_count: int, items: \Illuminate\Support\Collection}
     */
    public function getTotals(Cart $cart): array
    {
        $cart->load(['items.product', 'items.productVariant']);
        $subtotal = 0;
        $itemCount = 0;
        foreach ($cart->items as $item) {
            $price = $item->productVariant?->price ?? $item->product->price;
            $subtotal += $price * $item->quantity;
            $itemCount += $item->quantity;
        }
        return [
            'subtotal' => round($subtotal, 2),
            'item_count' => $itemCount,
            'items' => $cart->items,
        ];
    }
}
