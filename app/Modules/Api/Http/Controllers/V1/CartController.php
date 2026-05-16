<?php

namespace App\Modules\Api\Http\Controllers\V1;

use App\Http\Requests\Api\CartAddRequest;
use App\Http\Requests\Api\CartUpdateRequest;
use App\Http\Resources\CartResource;
use App\Services\CartService;
use App\Services\MarketingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends BaseApiController
{
    public function __construct(
        protected CartService $cartService,
        protected MarketingService $marketingService
    ) {}

    public function index(Request $request): CartResource
    {
        $cart = $this->cartService->getOrCreateCart($request->user());
        $cart->load(['items.product', 'items.productVariant']);
        return new CartResource($cart);
    }

    public function add(CartAddRequest $request): JsonResponse
    {
        $cart = $this->cartService->getOrCreateCart($request->user());
        $this->cartService->addItem(
            $cart,
            (int) $request->product_id,
            $request->filled('product_variant_id') ? (int) $request->product_variant_id : null,
            (int) ($request->quantity ?? 1)
        );
        $cart->load(['items.product', 'items.productVariant']);
        return $this->success(new CartResource($cart), 'Item added to cart.');
    }

    public function update(CartUpdateRequest $request, int $cartItemId): JsonResponse
    {
        $cart = $this->cartService->getOrCreateCart($request->user());
        try {
            $this->cartService->updateQuantity($cart, $cartItemId, (int) $request->quantity);
        } catch (\InvalidArgumentException $e) {
            return $this->error($e->getMessage(), 422);
        }
        $cart->load(['items.product', 'items.productVariant']);
        return $this->success(new CartResource($cart), 'Cart updated.');
    }

    public function remove(Request $request, int $cartItemId): JsonResponse
    {
        $cart = $this->cartService->getOrCreateCart($request->user());
        $cart->items()->where('id', $cartItemId)->firstOrFail();
        $this->cartService->removeItem($cart, $cartItemId);
        $cart->load(['items.product', 'items.productVariant']);
        return $this->success(new CartResource($cart), 'Item removed.');
    }

    public function clear(Request $request): JsonResponse
    {
        $cart = $this->cartService->getOrCreateCart($request->user());
        $this->cartService->clear($cart);
        return $this->success(new CartResource($cart), 'Cart cleared.');
    }

    /**
     * Cart preview with auto-applied best discount (offers + optional coupon).
     * Query: coupon_code (optional).
     */
    public function preview(Request $request): JsonResponse
    {
        $cart = $this->cartService->getOrCreateCart($request->user());
        $cart->load(['items.product', 'items.productVariant']);
        $couponCode = $request->get('coupon_code');
        $totals = $this->marketingService->getCartTotalsWithDiscounts($cart, $couponCode, $request->user()->id);

        $items = $cart->items->map(function ($item) use ($totals) {
            $price = (float) ($item->productVariant?->price ?? $item->product->price);
            $lineTotal = $price * $item->quantity;
            $itemDiscount = $totals['item_discounts'][$item->id] ?? 0;
            return [
                'id' => $item->id,
                'product_id' => $item->product_id,
                'product_name' => $item->product->name,
                'quantity' => $item->quantity,
                'unit_price' => $price,
                'line_total' => $lineTotal,
                'discount' => $itemDiscount,
                'total_after_discount' => round($lineTotal - $itemDiscount, 2),
            ];
        });

        return $this->success([
            'subtotal' => $totals['subtotal'],
            'offer_discount' => $totals['offer_discount'],
            'coupon_discount' => $totals['coupon_discount'],
            'total_discount' => $totals['total_discount'],
            'total' => $totals['total'],
            'item_count' => $totals['item_count'],
            'coupon_applied' => $totals['coupon'] ? ['code' => $totals['coupon']->code, 'name' => $totals['coupon']->name] : null,
            'message' => $totals['message'],
            'items' => $items,
        ]);
    }
}
