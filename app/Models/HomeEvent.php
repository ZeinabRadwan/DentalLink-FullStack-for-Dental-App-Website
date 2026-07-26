<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeEvent extends Model
{
    public const STATUS_ACTIVE = 'active';

    public const STATUS_INACTIVE = 'inactive';

    protected $fillable = [
        'title',
        'description',
        'event_date',
        'location',
        'image',
        'url',
        'status',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'datetime',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('event_date')->orderBy('id');
    }
}
