<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use App\Models\Banner;

class HomeHeroSetting extends Model
{
    protected $fillable = [
        'is_active',
        'eyebrow',
        'title',
        'description',
        'primary_cta_text',
        'primary_cta_url',
        'secondary_cta_text',
        'secondary_cta_url',
        'background_image',
        'use_banner_as_background',
        'show_stats',
        'stat1_label',
        'stat2_label',
        'stat3_label',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'use_banner_as_background' => 'boolean',
            'show_stats' => 'boolean',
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
            'eyebrow' => 'Precision dentistry, delivered',
            'title' => 'Welcome to {{app_name}}',
            'description' => 'Clinical-grade supplies, curated categories, and fast ordering — built for modern dental practices.',
            'primary_cta_text' => 'Shop products',
            'primary_cta_url' => '/products',
            'secondary_cta_text' => 'View offers',
            'secondary_cta_url' => '/offers',
            'background_image' => null,
            'use_banner_as_background' => false,
            'show_stats' => true,
            'stat1_label' => 'Categories',
            'stat2_label' => 'Featured picks',
            'stat3_label' => 'Products listed',
        ];
    }

    public function resolvedTitle(): string
    {
        $title = $this->title ?: 'Welcome to {{app_name}}';

        return str_replace('{{app_name}}', config('app.name'), $title);
    }

    public function resolvedUrl(?string $url, string $fallbackRoute = 'products.index'): string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return route($fallbackRoute);
        }
        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://') || str_starts_with($url, '/')) {
            return $url;
        }

        return url($url);
    }

    /**
     * @param  Collection<int, Banner>|null  $banners
     */
    public function backgroundUrl(?Collection $banners = null): ?string
    {
        if ($this->background_image) {
            return asset($this->background_image);
        }
        if ($this->use_banner_as_background && $banners !== null && $banners->isNotEmpty()) {
            return asset($banners->first()->image);
        }

        return null;
    }
}
