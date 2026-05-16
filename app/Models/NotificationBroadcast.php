<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationBroadcast extends Model
{
    protected $fillable = [
        'title',
        'body',
        'link',
        'channels',
        'sent_count',
        'sent_by',
    ];

    protected function casts(): array
    {
        return [
            'channels' => 'array',
        ];
    }

    public function sentByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sent_by');
    }
}
