<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeaderSetting extends Model
{
    protected $fillable = [
        'logo',
        'show_search',
    ];

    protected function casts(): array
    {
        return [
            'show_search' => 'boolean',
        ];
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'logo' => null,
            'show_search' => true,
        ]);
    }

    public function logoUrl(): string
    {
        if ($this->logo) {
            return asset($this->logo);
        }

        return asset('images/logo.png');
    }
}
