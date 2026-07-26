<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeaderNavLink extends Model
{
    public const STATUS_ACTIVE = 'active';

    public const STATUS_INACTIVE = 'inactive';

    protected $fillable = [
        'label',
        'url',
        'route_is',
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

    public function resolvedUrl(): string
    {
        $url = trim((string) $this->url);
        if ($url === '') {
            return url('/');
        }
        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://') || str_starts_with($url, '/')) {
            return $url;
        }

        return url($url);
    }

    public function isActiveRoute(): bool
    {
        $pattern = trim((string) $this->route_is);
        if ($pattern === '') {
            return false;
        }

        return request()->routeIs(...array_map('trim', explode(',', $pattern)));
    }
}
