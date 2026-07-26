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
        'side_image',
        'mission_title',
        'mission_body',
        'vision_title',
        'vision_body',
        'impact_stat1_value',
        'impact_stat1_label',
        'impact_stat2_value',
        'impact_stat2_label',
        'impact_stat3_value',
        'impact_stat3_label',
        'impact_stat4_value',
        'impact_stat4_label',
        'impact_stat5_value',
        'impact_stat5_label',
        'impact_stat6_value',
        'impact_stat6_label',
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
            'side_image' => null,
            'mission_title' => 'Our Mission',
            'mission_body' => 'Deliver premium dental solutions with trusted brands and exceptional service.',
            'vision_title' => 'Vision',
            'vision_body' => 'Become Egypt\'s most trusted partner for dental professionals.',
            'impact_stat1_value' => '26',
            'impact_stat1_label' => 'Years Experience',
            'impact_stat2_value' => '18570+',
            'impact_stat2_label' => 'Customers',
            'impact_stat3_value' => '99%',
            'impact_stat3_label' => 'Customer Satisfaction',
            'impact_stat4_value' => '5+',
            'impact_stat4_label' => 'Official Brands',
            'impact_stat5_value' => '8400+',
            'impact_stat5_label' => 'Premium Products',
            'impact_stat6_value' => '10000+',
            'impact_stat6_label' => 'Orders Delivered',
        ];
    }

    public function sideImageUrl(): ?string
    {
        return $this->side_image ? asset($this->side_image) : null;
    }
}
