<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class OrderService
{
    public function __construct(
        protected CartService $cartService
    ) {}

    public function createFromCart(Cart $cart, array $data): Order
    {
        $totals = $this->cartService->getTotals($cart);
        if ($totals['item_count'] === 0) {
            throw new InvalidArgumentException('Cart is empty.');
        }

        $cart->load(['items.product', 'items.productVariant']);
        $marketing = app(MarketingService::class);
        $discountTotals = $marketing->getCartTotalsWithDiscounts($cart, $data['coupon_code'] ?? null, $cart->user_id);
        $subtotal = $discountTotals['subtotal'];
        $discountAmount = $discountTotals['total_discount']; // offer_discount + coupon_discount
        $coupon = $discountTotals['coupon'];

        $shippingAmount = (float) ($data['shipping_amount'] ?? 0);
        $taxAmount = (float) ($data['tax_amount'] ?? 0);
        $total = $subtotal - $discountAmount + $shippingAmount + $taxAmount;

        return DB::transaction(function () use ($cart, $data, $subtotal, $discountAmount, $shippingAmount, $taxAmount, $total, $coupon) {
            $order = Order::create([
                'user_id' => $cart->user_id,
                'clinic_id' => $data['clinic_id'] ?? null,
                'coupon_id' => $coupon?->id,
                'order_number' => $this->generateOrderNumber(),
                'status' => Order::STATUS_PENDING,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'discount_amount' => $discountAmount,
                'shipping_amount' => $shippingAmount,
                'total' => max(0, $total),
                'currency' => $data['currency'] ?? 'EGP',
                'notes' => $data['notes'] ?? null,
                'shipping_address' => $data['shipping_address'] ?? null,
                'billing_address' => $data['billing_address'] ?? null,
                'customer_email' => $data['customer_email'] ?? $cart->user?->email,
                'customer_phone' => $data['customer_phone'] ?? $cart->user?->phone,
            ]);

            foreach ($cart->items as $item) {
                $price = $item->productVariant?->price ?? $item->product->price;
                $qty = $item->quantity;
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'product_variant_id' => $item->product_variant_id,
                    'product_name' => $item->product->name,
                    'sku' => $item->productVariant?->sku ?? $item->product->sku,
                    'quantity' => $qty,
                    'quantity_fulfilled' => 0,
                    'unit_price' => $price,
                    'total_price' => $price * $qty,
                    'options' => $item->productVariant?->attributes,
                ]);
            }

            if ($coupon) {
                $coupon->increment('used_count');
            }

            app(InvoiceService::class)->createForOrder($order);

            $this->cartService->clear($cart);
            return $order->load('items');
        });
    }

    public function transitionStatus(Order $order, string $newStatus): Order
    {
        if (!$order->canTransitionTo($newStatus)) {
            throw new InvalidArgumentException("Order cannot transition from {$order->status} to {$newStatus}.");
        }
        $order->update(['status' => $newStatus]);
        app(NotificationService::class)->sendOrderStatus($order->fresh(), $newStatus);
        return $order->fresh();
    }

    public function cancel(Order $order, ?string $reason = null): Order
    {
        if ($order->isCancelled()) {
            throw new InvalidArgumentException('Order is already cancelled.');
        }
        $order->update([
            'status' => Order::STATUS_CANCELLED,
            'cancelled_at' => now(),
            'cancellation_reason' => $reason,
        ]);
        app(NotificationService::class)->sendOrderStatus($order->fresh(), Order::STATUS_CANCELLED);
        return $order->fresh();
    }

    public function updateItemFulfillment(OrderItem $orderItem, int $quantityFulfilled): OrderItem
    {
        if ($quantityFulfilled < 0 || $quantityFulfilled > $orderItem->quantity) {
            throw new InvalidArgumentException('Quantity fulfilled must be between 0 and order quantity.');
        }
        $orderItem->update(['quantity_fulfilled' => $quantityFulfilled]);
        return $orderItem->fresh();
    }

    protected function generateOrderNumber(): string
    {
        $prefix = 'DL';
        $unique = strtoupper(substr(uniqid(), -6));
        $seq = (string) (Order::withTrashed()->max('id') ?? 0) + 1;
        return $prefix . now()->format('Ymd') . '-' . str_pad($seq, 5, '0', STR_PAD_LEFT) . $unique;
    }

    protected function resolveCoupon(string $code, float $subtotal, ?int $userId): ?Coupon
    {
        $coupon = Coupon::where('code', $code)->where('is_active', true)->first();
        if (!$coupon) {
            return null;
        }
        if ($coupon->starts_at && $coupon->starts_at->isFuture()) {
            return null;
        }
        if ($coupon->expires_at && $coupon->expires_at->isPast()) {
            return null;
        }
        if ($coupon->usage_limit !== null && $coupon->used_count >= $coupon->usage_limit) {
            return null;
        }
        if ($coupon->isUsageLimitPerUserExceeded($userId)) {
            return null;
        }
        if ($coupon->min_order_amount !== null && $subtotal < (float) $coupon->min_order_amount) {
            return null;
        }
        return $coupon;
    }

    protected function calculateDiscount(Coupon $coupon, float $subtotal): float
    {
        if ($coupon->type === 'percentage') {
            $discount = $subtotal * ((float) $coupon->value / 100);
        } else {
            $discount = (float) $coupon->value;
        }
        if ($coupon->max_discount_amount !== null) {
            $discount = min($discount, (float) $coupon->max_discount_amount);
        }
        return round(min($discount, $subtotal), 2);
    }
}
