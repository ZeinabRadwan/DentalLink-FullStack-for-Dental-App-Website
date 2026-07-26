<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeWhyItem extends Model
{
    public const STATUS_ACTIVE = 'active';

    public const STATUS_INACTIVE = 'inactive';

    protected $fillable = [
        'title',
        'description',
        'icon',
        'status',
        'sort_order',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
