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
            'impact_stat1_value' => '15+',
            'impact_stat1_label' => 'Years Experience',
            'impact_stat2_value' => '5000+',
            'impact_stat2_label' => 'Customers',
            'impact_stat3_value' => '100+',
            'impact_stat3_label' => 'Cities Served',
            'impact_stat4_value' => '99%',
            'impact_stat4_label' => 'Customer Satisfaction',
        ];
    }

    public function sideImageUrl(): ?string
    {
        return $this->side_image ? asset($this->side_image) : null;
    }
}
