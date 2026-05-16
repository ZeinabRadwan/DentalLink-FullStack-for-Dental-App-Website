<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends BaseAdminController
{
    public function __construct(
        protected OrderService $orderService
    ) {}

    public function index(Request $request): View
    {
        $query = Order::query()->with(['user:id,name,email', 'items']);
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('order_number')) {
            $query->where('order_number', 'like', '%' . $request->order_number . '%');
        }
        if ($request->filled('customer')) {
            $query->where(function ($q) use ($request) {
                $q->where('customer_email', 'like', '%' . $request->customer . '%')
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', '%' . $request->customer . '%')->orWhere('email', 'like', '%' . $request->customer . '%'));
            });
        }
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }
        $orders = $query->orderByDesc('created_at')->paginate(20)->withQueryString();
        return $this->view('orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items.product', 'items.productVariant', 'payments', 'shipments.courier', 'coupon']);
        return $this->view('orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $request->validate(['status' => ['required', 'string', 'in:' . implode(',', array_merge(Order::STATUS_FLOW, [Order::STATUS_CANCELLED]))]]);
        try {
            if ($request->status === Order::STATUS_CANCELLED) {
                $this->orderService->cancel($order, $request->input('cancellation_reason'));
            } else {
                $this->orderService->transitionStatus($order, $request->status);
            }
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
        return back()->with('status', 'Order status updated.');
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        $request->validate(['cancellation_reason' => ['nullable', 'string', 'max:500']]);
        try {
            $this->orderService->cancel($order, $request->input('cancellation_reason'));
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }
        return back()->with('status', 'Order cancelled.');
    }

    public function updateFulfillment(Request $request, Order $order): RedirectResponse
    {
        $request->validate([
            'items' => ['required', 'array'],
            'items.*.id' => ['required', 'exists:order_items,id'],
            'items.*.quantity_fulfilled' => ['required', 'integer', 'min:0'],
        ]);
        foreach ($request->items as $row) {
            $item = $order->items()->findOrFail($row['id']);
            $qty = (int) $row['quantity_fulfilled'];
            if ($qty > $item->quantity) {
                return back()->with('error', "Fulfilled quantity for {$item->product_name} cannot exceed order quantity.");
            }
            $this->orderService->updateItemFulfillment($item, $qty);
        }
        return back()->with('status', 'Fulfillment updated.');
    }
}
