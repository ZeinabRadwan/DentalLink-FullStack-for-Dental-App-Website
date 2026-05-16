<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Courier extends Model
{
    protected $fillable = [
        'name',
        'code',
        'tracking_url_template',
        'phone',
        'email',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get tracking URL for a tracking number (replace {tracking_number} in template).
     */
    public function trackingUrl(?string $trackingNumber): ?string
    {
        if (!$trackingNumber || !$this->tracking_url_template) {
            return null;
        }
        return str_replace('{tracking_number}', rawurlencode($trackingNumber), $this->tracking_url_template);
    }

    public function shipments(): HasMany
    {
        return $this->hasMany(Shipment::class);
    }
}
