<?php

namespace App\Services;

use App\Models\Clinic;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportingService
{
    protected function lowStockThreshold(): int
    {
        return config('reporting.low_stock_threshold', 10);
    }

    protected function topLimit(): int
    {
        return config('reporting.top_limit', 10);
    }

    /**
     * Sales summary: order count and total amount in date range (non-cancelled).
     */
    public function sales(Carbon $from, Carbon $to): array
    {
        $query = Order::query()
            ->notCancelled()
            ->whereBetween('created_at', [$from, $to]);

        $totalRevenue = (float) (clone $query)->sum('total');
        $orderCount = (clone $query)->count();
        $avgOrderValue = $orderCount > 0 ? round($totalRevenue / $orderCount, 2) : 0;

        return [
            'order_count' => $orderCount,
            'total_revenue' => $totalRevenue,
            'average_order_value' => $avgOrderValue,
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
        ];
    }

    /**
     * Revenue over time (daily breakdown) for charts.
     */
    public function revenue(Carbon $from, Carbon $to): array
    {
        $totals = Order::query()
            ->notCancelled()
            ->whereBetween('created_at', [$from, $to])
            ->selectRaw('DATE(created_at) as date, SUM(total) as total, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $summary = $this->sales($from, $to);

        return [
            'summary' => $summary,
            'by_date' => $totals->map(fn ($r) => [
                'date' => $r->date,
                'total' => (float) $r->total,
                'order_count' => (int) $r->count,
            ])->values()->all(),
        ];
    }

    /**
     * Top products by quantity sold and by revenue.
     */
    public function topProducts(Carbon $from, Carbon $to, ?int $limit = null): array
    {
        $limit = $limit ?? $this->topLimit();

        $baseQuery = OrderItem::query()
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereNull('orders.deleted_at')
            ->where('orders.status', '!=', Order::STATUS_CANCELLED)
            ->whereBetween('orders.created_at', [$from, $to]);

        $byQuantity = (clone $baseQuery)
            ->select('order_items.product_id', 'order_items.product_name', 'order_items.sku')
            ->selectRaw('SUM(order_items.quantity) as total_quantity, SUM(order_items.total_price) as total_revenue')
            ->groupBy('order_items.product_id', 'order_items.product_name', 'order_items.sku')
            ->orderByDesc('total_quantity')
            ->limit($limit)
            ->get();

        return [
            'items' => $byQuantity->map(fn ($r) => [
                'product_id' => $r->product_id,
                'product_name' => $r->product_name,
                'sku' => $r->sku,
                'total_quantity' => (int) $r->total_quantity,
                'total_revenue' => (float) $r->total_revenue,
            ])->values()->all(),
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
        ];
    }

    /**
     * Top clinics by order count and revenue.
     */
    public function topClinics(Carbon $from, Carbon $to, ?int $limit = null): array
    {
        $limit = $limit ?? $this->topLimit();

        $items = Order::query()
            ->notCancelled()
            ->whereBetween('created_at', [$from, $to])
            ->whereNotNull('clinic_id')
            ->select('clinic_id')
            ->selectRaw('COUNT(*) as order_count, SUM(total) as total_revenue')
            ->groupBy('clinic_id')
            ->orderByDesc('total_revenue')
            ->limit($limit)
            ->with('clinic:id,name,slug')
            ->get();

        return [
            'items' => $items->map(fn ($r) => [
                'clinic_id' => $r->clinic_id,
                'clinic_name' => $r->clinic?->name ?? 'Unknown',
                'order_count' => (int) $r->order_count,
                'total_revenue' => (float) $r->total_revenue,
            ])->values()->all(),
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
        ];
    }

    /**
     * Orders timeline: count and revenue grouped by day (for charts).
     */
    public function ordersTimeline(Carbon $from, Carbon $to, string $groupBy = 'day'): array
    {
        $dateSelect = $groupBy === 'month'
            ? DB::raw("DATE_FORMAT(created_at, '%Y-%m-01') as period")
            : DB::raw('DATE(created_at) as period');

        $rows = Order::query()
            ->notCancelled()
            ->whereBetween('created_at', [$from, $to])
            ->select($dateSelect)
            ->selectRaw('COUNT(*) as order_count, COALESCE(SUM(total), 0) as total_revenue')
            ->groupBy('period')
            ->orderBy('period')
            ->get();

        return [
            'timeline' => $rows->map(fn ($r) => [
                'period' => $r->period,
                'order_count' => (int) $r->order_count,
                'total_revenue' => (float) $r->total_revenue,
            ])->values()->all(),
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
        ];
    }

    /**
     * Inventory alerts: products/variants with low or out-of-stock.
     */
    public function inventoryAlerts(?int $threshold = null): array
    {
        $threshold = $threshold ?? $this->lowStockThreshold();

        $products = Product::query()
            ->where('track_quantity', true)
            ->where('stock_quantity', '<=', $threshold)
            ->orderBy('stock_quantity')
            ->get(['id', 'name', 'sku', 'stock_quantity', 'allow_backorder']);

        $variants = ProductVariant::query()
            ->whereHas('product', fn ($q) => $q->where('track_quantity', true))
            ->where('stock_quantity', '<=', $threshold)
            ->with('product:id,name,sku')
            ->orderBy('stock_quantity')
            ->get();

        $productAlerts = $products->map(fn ($p) => [
            'type' => 'product',
            'id' => $p->id,
            'name' => $p->name,
            'sku' => $p->sku,
            'stock_quantity' => (int) $p->stock_quantity,
            'allow_backorder' => $p->allow_backorder,
            'alert' => $p->stock_quantity <= 0 ? 'out_of_stock' : 'low_stock',
        ])->values()->all();

        $variantAlerts = $variants->map(fn ($v) => [
            'type' => 'variant',
            'id' => $v->id,
            'product_id' => $v->product_id,
            'product_name' => $v->product?->name,
            'name' => $v->name,
            'sku' => $v->sku,
            'stock_quantity' => (int) $v->stock_quantity,
            'alert' => $v->stock_quantity <= 0 ? 'out_of_stock' : 'low_stock',
        ])->values()->all();

        return [
            'threshold' => $threshold,
            'products' => $productAlerts,
            'variants' => $variantAlerts,
            'total_count' => count($productAlerts) + count($variantAlerts),
        ];
    }
}
