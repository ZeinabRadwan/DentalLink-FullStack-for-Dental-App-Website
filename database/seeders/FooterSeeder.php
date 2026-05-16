<?php

namespace Database\Seeders;

use App\Models\FooterLink;
use App\Models\FooterSetting;
use Illuminate\Database\Seeder;

class FooterSeeder extends Seeder
{
    public function run(): void
    {
        FooterSetting::query()->firstOrCreate([], FooterSetting::defaults());

        if (FooterLink::query()->exists()) {
            return;
        }

        $support = [
            ['label' => 'Quick Links to FAQ', 'url' => '#', 'is_highlight' => false],
            ['label' => 'Shipping Policy', 'url' => '#', 'is_highlight' => false],
            ['label' => 'Warranty', 'url' => '#', 'is_highlight' => false],
            ['label' => 'Support Page', 'url' => '/support', 'is_highlight' => true],
        ];

        foreach ($support as $i => $row) {
            FooterLink::create([
                'section' => FooterLink::SECTION_SUPPORT,
                'label' => $row['label'],
                'url' => $row['url'],
                'is_highlight' => $row['is_highlight'],
                'sort_order' => $i,
                'status' => FooterLink::STATUS_ACTIVE,
            ]);
        }

        $explore = [
            ['label' => 'Products', 'url' => '/products'],
            ['label' => 'Services', 'url' => '/offers'],
            ['label' => 'Community', 'url' => '/#community'],
        ];

        foreach ($explore as $i => $row) {
            FooterLink::create([
                'section' => FooterLink::SECTION_EXPLORE,
                'label' => $row['label'],
                'url' => $row['url'],
                'sort_order' => $i,
                'status' => FooterLink::STATUS_ACTIVE,
            ]);
        }

        $social = [
            ['platform' => FooterLink::PLATFORM_LINKEDIN, 'label' => 'LinkedIn', 'url' => '#'],
            ['platform' => FooterLink::PLATFORM_INSTAGRAM, 'label' => 'Instagram', 'url' => '#'],
            ['platform' => FooterLink::PLATFORM_X, 'label' => 'X', 'url' => '#'],
        ];

        foreach ($social as $i => $row) {
            FooterLink::create([
                'section' => FooterLink::SECTION_SOCIAL,
                'label' => $row['label'],
                'url' => $row['url'],
                'platform' => $row['platform'],
                'sort_order' => $i,
                'status' => FooterLink::STATUS_ACTIVE,
            ]);
        }
    }
}
