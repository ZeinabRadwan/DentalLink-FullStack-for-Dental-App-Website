<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(
        protected CartService $cartService
    ) {}

    public function index(Request $request): View|RedirectResponse
    {
        $cart = $this->cartService->getOrCreateCart($request->user());
        $cart->load(['items.product', 'items.productVariant']);
        $totals = $this->cartService->getTotals($cart);
        return view('store.cart.index', ['cart' => $cart, 'totals' => $totals]);
    }

    public function add(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'product_variant_id' => ['nullable', 'integer', 'exists:product_variants,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);
        $cart = $this->cartService->getOrCreateCart($request->user());
        $this->cartService->addItem(
            $cart,
            (int) $validated['product_id'],
            isset($validated['product_variant_id']) ? (int) $validated['product_variant_id'] : null,
            (int) ($validated['quantity'] ?? 1)
        );
        return redirect()->route('cart.index')->with('status', 'Added to cart.');
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        $cart = $this->cartService->getOrCreateCart($request->user());
        if ($cartItem->cart_id !== $cart->id) {
            abort(404);
        }
        $validated = $request->validate(['quantity' => ['required', 'integer', 'min:1', 'max:99']]);
        try {
            $this->cartService->updateQuantity($cart, (int) $cartItem->id, (int) $validated['quantity']);
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
        return redirect()->route('cart.index')->with('status', 'Cart updated.');
    }

    public function remove(Request $request, CartItem $cartItem): RedirectResponse
    {
        $cart = $this->cartService->getOrCreateCart($request->user());
        if ($cartItem->cart_id !== $cart->id) {
            abort(404);
        }
        $this->cartService->removeItem($cart, (int) $cartItem->id);
        return redirect()->route('cart.index')->with('status', 'Item removed.');
    }
}
