<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Models\Order;
use App\Models\Shipment;
use App\Services\ShipmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShipmentController extends BaseAdminController
{
    public function __construct(
        protected ShipmentService $shipmentService
    ) {}

    public function index(Request $request): View
    {
        $query = Shipment::query()->with(['order:id,order_number,status', 'courier']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('order_number')) {
            $query->whereHas('order', fn ($q) => $q->where('order_number', 'like', '%' . $request->order_number . '%'));
        }
        if ($request->filled('tracking')) {
            $query->where('tracking_number', 'like', '%' . $request->tracking . '%');
        }

        $shipments = $query->orderByDesc('created_at')->paginate(20)->withQueryString();

        $stats = [
            'total' => Shipment::count(),
            'pending' => Shipment::where('status', Shipment::STATUS_PENDING)->count(),
            'in_transit' => Shipment::whereIn('status', [Shipment::STATUS_PICKED, Shipment::STATUS_IN_TRANSIT, Shipment::STATUS_OUT_FOR_DELIVERY])->count(),
            'delivered' => Shipment::where('status', Shipment::STATUS_DELIVERED)->count(),
        ];

        return $this->view('shipments.index', compact('shipments', 'stats'));
    }

    public function create(Request $request): View
    {
        $orderId = $request->get('order_id');
        $order = $orderId ? Order::find($orderId) : null;
        $couriers = \App\Models\Courier::active()->orderBy('name')->get();
        return $this->view('shipments.create', compact('order', 'couriers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'courier_id' => ['nullable', 'exists:couriers,id'],
            'tracking_number' => ['nullable', 'string', 'max:255'],
            'carrier' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $order = Order::findOrFail($request->order_id);
        $shipment = $this->shipmentService->create(
            $order,
            $request->courier_id ? (int) $request->courier_id : null,
            $request->tracking_number ?: null,
            $request->carrier ?: null,
            $request->notes ?: null
        );

        return redirect()->route('admin.shipments.show', $shipment)
            ->with('status', 'Shipment created.');
    }

    public function show(Shipment $shipment): View
    {
        $shipment->load(['order.user', 'order.items', 'courier', 'statusEvents' => fn ($q) => $q->orderByDesc('occurred_at')]);
        return $this->view('shipments.show', compact('shipment'));
    }

    public function updateStatus(Request $request, Shipment $shipment): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'string', 'in:' . implode(',', Shipment::STATUSES)],
            'note' => ['nullable', 'string', 'max:500'],
        ]);
        $this->shipmentService->updateStatus($shipment, $request->status, $request->note);
        return back()->with('status', 'Status updated.');
    }

    public function updateTracking(Request $request, Shipment $shipment): RedirectResponse
    {
        $request->validate([
            'tracking_number' => ['required', 'string', 'max:255'],
            'courier_id' => ['nullable', 'exists:couriers,id'],
        ]);
        $this->shipmentService->setTracking(
            $shipment,
            $request->tracking_number,
            $request->courier_id ? (int) $request->courier_id : null
        );
        return back()->with('status', 'Tracking updated.');
    }
}
