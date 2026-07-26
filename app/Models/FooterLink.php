<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class FooterLink extends Model
{
    public const SECTION_SUPPORT = 'support';

    public const SECTION_EXPLORE = 'explore';

    public const SECTION_SOCIAL = 'social';

    public const STATUS_ACTIVE = 'active';

    public const STATUS_INACTIVE = 'inactive';

    public const PLATFORM_LINKEDIN = 'linkedin';

    public const PLATFORM_INSTAGRAM = 'instagram';

    public const PLATFORM_FACEBOOK = 'facebook';

    public const PLATFORM_X = 'x';

    protected $fillable = [
        'section',
        'label',
        'url',
        'platform',
        'is_highlight',
        'status',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_highlight' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function scopeSection(Builder $query, string $section): Builder
    {
        return $query->where('section', $section);
    }

    public function resolvedUrl(): string
    {
        $url = trim((string) $this->url);

        if ($url === '') {
            return '#';
        }

        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://') || str_starts_with($url, '#')) {
            return $url;
        }

        return url(str_starts_with($url, '/') ? $url : '/'.$url);
    }

    /**
     * @return array<string, string>
     */
    public static function sectionLabels(): array
    {
        return [
            self::SECTION_SUPPORT => 'Customer Support',
            self::SECTION_EXPLORE => 'Explore',
            self::SECTION_SOCIAL => 'Social Media',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function platformLabels(): array
    {
        return [
            self::PLATFORM_FACEBOOK => 'Facebook',
            self::PLATFORM_INSTAGRAM => 'Instagram',
            self::PLATFORM_LINKEDIN => 'LinkedIn',
            self::PLATFORM_X => 'X (Twitter)',
        ];
    }
}
