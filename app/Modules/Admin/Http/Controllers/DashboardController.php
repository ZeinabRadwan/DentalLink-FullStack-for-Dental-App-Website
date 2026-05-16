<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Contracts\View\View;

/**
 * Admin dashboard home controller.
 */
class DashboardController extends BaseAdminController
{
    /**
     * Display the admin dashboard.
     */
    public function index(): View
    {
        $revenue = Order::notCancelled()
            ->whereIn('status', [Order::STATUS_COMPLETED, Order::STATUS_DELIVERED, Order::STATUS_SHIPPED])
            ->sum('total');

        $ordersCount = Order::notCancelled()->count();
        $ordersPending = Order::where('status', Order::STATUS_PENDING)->count();
        $productsCount = Product::where('is_active', true)->count();

        $recentOrders = Order::with(['user:id,name'])
            ->notCancelled()
            ->orderByDesc('created_at')
            ->limit(8)
            ->get(['id', 'order_number', 'user_id', 'status', 'total', 'created_at']);

        $topProducts = Product::where('is_active', true)
            ->orderByDesc('sort_order')
            ->limit(5)
            ->get(['id', 'name', 'slug']);

        return $this->view('dashboard.index', [
            'title' => 'Dashboard',
            'revenue' => $revenue,
            'ordersCount' => $ordersCount,
            'ordersPending' => $ordersPending,
            'productsCount' => $productsCount,
            'recentOrders' => $recentOrders,
            'topProducts' => $topProducts,
        ]);
    }
}
