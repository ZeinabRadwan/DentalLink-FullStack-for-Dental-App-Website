<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shipment extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_PICKED = 'picked';
    public const STATUS_IN_TRANSIT = 'in_transit';
    public const STATUS_OUT_FOR_DELIVERY = 'out_for_delivery';
    public const STATUS_DELIVERED = 'delivered';
    public const STATUS_FAILED = 'failed';
    public const STATUS_RETURNED = 'returned';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_PICKED,
        self::STATUS_IN_TRANSIT,
        self::STATUS_OUT_FOR_DELIVERY,
        self::STATUS_DELIVERED,
        self::STATUS_FAILED,
        self::STATUS_RETURNED,
    ];

    protected $fillable = [
        'order_id',
        'courier_id',
        'carrier',
        'tracking_number',
        'status',
        'shipped_at',
        'delivered_at',
        'address',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'address' => 'array',
            'shipped_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function courier(): BelongsTo
    {
        return $this->belongsTo(Courier::class);
    }

    public function statusEvents(): HasMany
    {
        return $this->hasMany(ShipmentStatusEvent::class)->orderBy('occurred_at');
    }

    /** Display name: courier name or legacy carrier string */
    public function carrierName(): string
    {
        return $this->courier?->name ?? $this->carrier ?? '—';
    }

    /** Tracking URL from courier template or null */
    public function trackingUrl(): ?string
    {
        if ($this->courier_id && $this->tracking_number) {
            return $this->courier?->trackingUrl($this->tracking_number);
        }
        return null;
    }
}
