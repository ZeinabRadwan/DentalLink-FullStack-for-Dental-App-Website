<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FooterSetting extends Model
{
    protected $fillable = [
        'tagline',
        'quote',
        'phone',
        'email',
        'address',
        'newsletter_enabled',
        'newsletter_placeholder',
        'subscribe_button_text',
        'terms_url',
        'privacy_url',
        'copyright_text',
    ];

    protected function casts(): array
    {
        return [
            'newsletter_enabled' => 'boolean',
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
            'tagline' => 'Forging Connections in Precision Dentistry',
            'quote' => 'Perfectly in Sync',
            'phone' => '+1-800-DENTAL-K',
            'email' => 'support@dentallink.co',
            'address' => '123 Precision Way, BioCity',
            'newsletter_enabled' => true,
            'newsletter_placeholder' => 'email',
            'subscribe_button_text' => 'SUBSCRIBE',
            'terms_url' => '#',
            'privacy_url' => '#',
            'copyright_text' => null,
        ];
    }

    public function copyrightLine(): string
    {
        $name = $this->copyright_text ?: strtoupper(config('app.name'));

        return 'Copyright © '.date('Y').' '.$name.' | All Rights Reserved';
    }
}
