<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        protected CartService $cartService,
        protected OrderService $orderService
    ) {}

    public function index(Request $request): View|RedirectResponse
    {
        $cart = $this->cartService->getOrCreateCart($request->user());
        $totals = $this->cartService->getTotals($cart);
        if ($totals['item_count'] === 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }
        $cart->load(['items.product', 'items.productVariant']);
        $discountTotals = app(\App\Services\MarketingService::class)->getCartTotalsWithDiscounts($cart, $request->input('coupon_code'), $request->user()->id);
        return view('store.checkout.index', [
            'cart' => $cart,
            'totals' => $totals,
            'discountTotals' => $discountTotals,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'shipping_address' => ['nullable', 'array'],
            'shipping_address.street' => ['nullable', 'string'],
            'shipping_address.city' => ['nullable', 'string'],
            'shipping_address.state' => ['nullable', 'string'],
            'shipping_address.country' => ['nullable', 'string'],
            'shipping_address.postal_code' => ['nullable', 'string'],
            'billing_address' => ['nullable', 'array'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'coupon_code' => ['nullable', 'string', 'max:50'],
            'shipping_amount' => ['nullable', 'numeric', 'min:0'],
            'tax_amount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);
        $cart = $this->cartService->getOrCreateCart($request->user());
        $validated['customer_email'] = $request->user()->email;
        $validated['currency'] = 'EGP';
        try {
            $order = $this->orderService->createFromCart($cart, $validated);
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
        return redirect()->route('account.orders.show', $order)->with('status', 'Order placed successfully.');
    }
}
