<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeWhySetting extends Model
{
    protected $fillable = [
        'is_active',
        'eyebrow',
        'title',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate([], static::defaults());
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'is_active' => true,
            'eyebrow' => 'Our difference',
            'title' => 'Why Dental Link',
            'description' => 'Built for dental professionals who need reliable supply, trusted brands, and fast fulfillment.',
        ];
    }
}
