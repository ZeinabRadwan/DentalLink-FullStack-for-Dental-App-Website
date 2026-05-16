<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Media extends Model
{
    protected $fillable = [
        'model_type',
        'model_id',
        'collection',
        'disk',
        'path',
        'filename',
        'mime_type',
        'size',
        'alt',
        'sort_order',
        'custom_properties',
    ];

    protected function casts(): array
    {
        return [
            'custom_properties' => 'array',
        ];
    }

    public function model(): MorphTo
    {
        return $this->morphTo();
    }
}
