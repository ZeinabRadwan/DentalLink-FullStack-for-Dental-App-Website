<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Offer;
use Illuminate\Support\Collection;

class MarketingService
{
    /**
     * Validate coupon and return discount for given subtotal/user.
     * Returns ['valid' => bool, 'coupon' => Coupon|null, 'discount' => float, 'message' => string]
     */
    public function validateCoupon(string $code, float $subtotal, ?int $userId = null): array
    {
        $coupon = Coupon::where('code', $code)->where('is_active', true)->first();
        if (!$coupon) {
            return ['valid' => false, 'coupon' => null, 'discount' => 0.0, 'message' => 'Invalid or inactive coupon.'];
        }
        if ($coupon->starts_at && $coupon->starts_at->isFuture()) {
            return ['valid' => false, 'coupon' => $coupon, 'discount' => 0.0, 'message' => 'Coupon is not yet valid.'];
        }
        if ($coupon->expires_at && $coupon->expires_at->isPast()) {
            return ['valid' => false, 'coupon' => $coupon, 'discount' => 0.0, 'message' => 'Coupon has expired.'];
        }
        if ($coupon->usage_limit !== null && $coupon->used_count >= $coupon->usage_limit) {
            return ['valid' => false, 'coupon' => $coupon, 'discount' => 0.0, 'message' => 'Coupon usage limit reached.'];
        }
        if ($coupon->isUsageLimitPerUserExceeded($userId)) {
            return ['valid' => false, 'coupon' => $coupon, 'discount' => 0.0, 'message' => 'You have already used this coupon the maximum number of times.'];
        }
        if ($coupon->min_order_amount !== null && $subtotal < (float) $coupon->min_order_amount) {
            return [
                'valid' => false,
                'coupon' => $coupon,
                'discount' => 0.0,
                'message' => 'Minimum order amount is ' . number_format($coupon->min_order_amount, 2) . '.',
            ];
        }
        $discount = $this->calculateCouponDiscount($coupon, $subtotal);
        return ['valid' => true, 'coupon' => $coupon, 'discount' => $discount, 'message' => 'Coupon applied.'];
    }

    public function calculateCouponDiscount(Coupon $coupon, float $subtotal): float
    {
        if ($coupon->type === Coupon::TYPE_PERCENTAGE) {
            $discount = $subtotal * ((float) $coupon->value / 100);
        } else {
            $discount = (float) $coupon->value;
        }
        if ($coupon->max_discount_amount !== null) {
            $discount = min($discount, (float) $coupon->max_discount_amount);
        }
        return round(min($discount, $subtotal), 2);
    }

    /**
     * Get active offers that are currently valid (date range).
     */
    public function getActiveOffers(): Collection
    {
        return Offer::active()->current()->with(['products', 'categories'])->get();
    }

    /**
     * Calculate total offer discount for a cart (best discount per line: product-specific or category offer).
     * Returns ['total_offer_discount' => float, 'item_discounts' => array keyed by cart_item_id]
     */
    public function getOfferDiscountForCart(Cart $cart): array
    {
        $cart->load(['items.product.category', 'items.product.offers' => fn ($q) => $q->active()->current(), 'items.productVariant']);
        $offers = $this->getActiveOffers();
        $itemDiscounts = [];
        $totalOfferDiscount = 0.0;

        foreach ($cart->items as $item) {
            $price = (float) ($item->productVariant?->price ?? $item->product->price);
            $lineTotal = $price * $item->quantity;
            $bestDiscount = 0.0;

            // Product-specific: check offer_product pivot for this product
            foreach ($offers as $offer) {
                $pivot = $offer->products->firstWhere('id', $item->product_id);
                if (!$pivot) {
                    continue;
                }
                $pivotData = $pivot->pivot ?? null;
                $val = $pivotData ? (float) ($pivotData->discount_value ?? $offer->value ?? 0) : (float) $offer->value;
                $type = $pivotData->discount_type ?? $offer->type ?? Offer::TYPE_PERCENTAGE;
                $discount = $this->discountForValue($val, $type, $lineTotal);
                if ($discount > $bestDiscount) {
                    $bestDiscount = $discount;
                }
            }

            // Category offer: check if product's category is in offer
            $categoryId = $item->product->category_id;
            if ($categoryId) {
                foreach ($offers as $offer) {
                    $catPivot = $offer->categories->firstWhere('id', $categoryId);
                    if (!$catPivot) {
                        continue;
                    }
                    $pivotData = $catPivot->pivot ?? null;
                    $val = $pivotData ? (float) ($pivotData->discount_value ?? $offer->value ?? 0) : (float) $offer->value;
                    $type = $pivotData->discount_type ?? $offer->type ?? Offer::TYPE_PERCENTAGE;
                    $discount = $this->discountForValue($val, $type, $lineTotal);
                    if ($discount > $bestDiscount) {
                        $bestDiscount = $discount;
                    }
                }
            }

            $bestDiscount = round(min($bestDiscount, $lineTotal), 2);
            $itemDiscounts[$item->id] = $bestDiscount;
            $totalOfferDiscount += $bestDiscount;
        }

        return [
            'total_offer_discount' => round($totalOfferDiscount, 2),
            'item_discounts' => $itemDiscounts,
        ];
    }

    protected function discountForValue(float $value, string $type, float $lineTotal): float
    {
        if ($type === Offer::TYPE_PERCENTAGE) {
            return $lineTotal * ($value / 100);
        }
        return min($value, $lineTotal);
    }

    /**
     * Get cart totals with auto-applied best discount (offers + optional coupon).
     * Returns: subtotal, offer_discount, coupon_discount, total_discount, total, coupon (if valid), message.
     */
    public function getCartTotalsWithDiscounts(Cart $cart, ?string $couponCode = null, ?int $userId = null): array
    {
        $cartService = app(CartService::class);
        $totals = $cartService->getTotals($cart);
        $subtotal = $totals['subtotal'];
        $offerResult = $this->getOfferDiscountForCart($cart);
        $offerDiscount = $offerResult['total_offer_discount'];

        $couponDiscount = 0.0;
        $coupon = null;
        $message = null;
        if ($couponCode !== null && $couponCode !== '') {
            $validation = $this->validateCoupon($couponCode, $subtotal, $userId);
            if ($validation['valid']) {
                $coupon = $validation['coupon'];
                $couponDiscount = $validation['discount'];
                $message = $validation['message'];
            } else {
                $message = $validation['message'];
            }
        }

        $totalDiscount = $offerDiscount + $couponDiscount;
        $total = max(0, round($subtotal - $totalDiscount, 2));

        return [
            'subtotal' => $subtotal,
            'offer_discount' => $offerDiscount,
            'coupon_discount' => $couponDiscount,
            'total_discount' => $totalDiscount,
            'total' => $total,
            'coupon' => $coupon,
            'message' => $message,
            'item_count' => $totals['item_count'],
            'item_discounts' => $offerResult['item_discounts'],
        ];
    }
}
