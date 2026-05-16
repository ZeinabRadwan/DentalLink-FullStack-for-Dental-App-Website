<?php

namespace App\Modules\Api\Http\Controllers\V1;

use App\Http\Resources\ShipmentResource;
use App\Http\Resources\ShipmentWithTimelineResource;
use App\Models\Order;
use App\Models\Shipment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShipmentController extends BaseApiController
{
    /**
     * List shipments for an order (must be user's order).
     */
    public function index(Request $request, Order $order): JsonResponse
    {
        if ((int) $order->user_id !== (int) $request->user()->id) {
            abort(404);
        }
        $shipments = $order->shipments()->with('courier')->orderByDesc('created_at')->get();
        return $this->success(ShipmentResource::collection($shipments));
    }

    /**
     * Show a single shipment with timeline (must be user's order and shipment belongs to order).
     */
    public function show(Request $request, Order $order, Shipment $shipment): JsonResponse
    {
        if ((int) $order->user_id !== (int) $request->user()->id) {
            abort(404);
        }
        if ((int) $shipment->order_id !== (int) $order->id) {
            abort(404);
        }
        $shipment->load(['courier', 'statusEvents' => fn ($q) => $q->orderByDesc('occurred_at')]);
        return $this->success(new ShipmentWithTimelineResource($shipment));
    }
}
