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
        'side_image',
        'use_banner_as_background',
        'show_stats',
        'stat1_value',
        'stat1_label',
        'stat2_value',
        'stat2_label',
        'stat3_value',
        'stat3_label',
        'stat4_value',
        'stat4_label',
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
            'eyebrow' => 'Dental Link',
            'title' => 'Everything Your Clinic Needs In Perfect Sync',
            'description' => 'Official Distributor of Premium Dental Brands',
            'primary_cta_text' => 'Explore Products',
            'primary_cta_url' => '/products',
            'secondary_cta_text' => 'Our Brands',
            'secondary_cta_url' => '/partners',
            'background_image' => null,
            'side_image' => null,
            'use_banner_as_background' => false,
            'show_stats' => true,
            'stat1_value' => '5+',
            'stat1_label' => 'Official Brands',
            'stat2_value' => '5000+',
            'stat2_label' => 'Happy Dentists',
            'stat3_value' => '10000+',
            'stat3_label' => 'Orders Delivered',
            'stat4_value' => '24h',
            'stat4_label' => 'Fast Delivery',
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

    public function sideImageUrl(): ?string
    {
        return $this->side_image ? asset($this->side_image) : null;
    }
}
