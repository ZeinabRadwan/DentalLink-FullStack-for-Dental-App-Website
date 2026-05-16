<?php

namespace App\Services;

use App\Models\Courier;
use App\Models\Order;
use App\Models\Shipment;
use App\Models\ShipmentStatusEvent;
use InvalidArgumentException;

class ShipmentService
{
    public function __construct(
        protected OrderService $orderService
    ) {}

    /**
     * Create a shipment for an order and optionally record initial status.
     */
    public function create(
        Order $order,
        ?int $courierId = null,
        ?string $trackingNumber = null,
        ?string $carrierName = null,
        ?string $notes = null,
        ?array $address = null
    ): Shipment {
        $shipment = $order->shipments()->create([
            'courier_id' => $courierId,
            'carrier' => $carrierName ?? ($courierId ? Courier::find($courierId)?->name : null),
            'tracking_number' => $trackingNumber,
            'status' => Shipment::STATUS_PENDING,
            'notes' => $notes,
            'address' => $address ?? $order->shipping_address,
        ]);

        $this->recordStatusEvent($shipment, Shipment::STATUS_PENDING, 'Shipment created', $shipment->created_at);

        return $shipment;
    }

    /**
     * Update shipment status and optionally set shipped_at / delivered_at. Records timeline event.
     */
    public function updateStatus(Shipment $shipment, string $status, ?string $note = null): Shipment
    {
        if (!in_array($status, Shipment::STATUSES, true)) {
            throw new InvalidArgumentException("Invalid shipment status: {$status}");
        }

        $occurredAt = now();
        $shipment->status = $status;

        if ($status === Shipment::STATUS_PICKED || $status === Shipment::STATUS_IN_TRANSIT) {
            if (!$shipment->shipped_at) {
                $shipment->shipped_at = $occurredAt;
            }
        }
        if ($status === Shipment::STATUS_DELIVERED) {
            $shipment->delivered_at = $occurredAt;
        }

        $shipment->save();

        if (config('shipping.record_timeline', true)) {
            $this->recordStatusEvent($shipment, $status, $note ?? "Status updated to {$status}", $occurredAt);
        }

        if ($status === Shipment::STATUS_DELIVERED) {
            $this->orderService->transitionStatus($shipment->order, Order::STATUS_DELIVERED);
        }

        return $shipment;
    }

    /**
     * Set or update tracking number (and optionally courier). Records event if status changes.
     */
    public function setTracking(Shipment $shipment, string $trackingNumber, ?int $courierId = null): Shipment
    {
        $shipment->tracking_number = $trackingNumber;
        if ($courierId !== null) {
            $shipment->courier_id = $courierId;
            $courier = Courier::find($courierId);
            if ($courier) {
                $shipment->carrier = $courier->name;
            }
        }
        $shipment->save();

        if (config('shipping.record_timeline', true)) {
            $this->recordStatusEvent($shipment, $shipment->status, "Tracking number set: {$trackingNumber}", now());
        }

        return $shipment;
    }

    public function recordStatusEvent(Shipment $shipment, string $status, ?string $note = null, $occurredAt = null): ShipmentStatusEvent
    {
        return $shipment->statusEvents()->create([
            'status' => $status,
            'note' => $note,
            'occurred_at' => $occurredAt ?? now(),
        ]);
    }
}
