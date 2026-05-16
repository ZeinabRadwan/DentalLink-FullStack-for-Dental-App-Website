<?php

namespace Database\Seeders;

use App\Models\Courier;
use Illuminate\Database\Seeder;

class CourierSeeder extends Seeder
{
    public function run(): void
    {
        $couriers = [
            ['name' => 'DHL', 'code' => 'dhl', 'tracking_url_template' => 'https://www.dhl.com/en/express/tracking.html?AWB={tracking_number}', 'is_active' => true],
            ['name' => 'Aramex', 'code' => 'aramex', 'tracking_url_template' => 'https://www.aramex.com/track/?l={tracking_number}', 'is_active' => true],
            ['name' => 'FedEx', 'code' => 'fedex', 'tracking_url_template' => 'https://www.fedex.com/fedextrack/?trknbr={tracking_number}', 'is_active' => true],
            ['name' => 'UPS', 'code' => 'ups', 'tracking_url_template' => 'https://www.ups.com/track?tracknum={tracking_number}', 'is_active' => true],
        ];

        foreach ($couriers as $c) {
            Courier::firstOrCreate(
                ['code' => $c['code']],
                $c
            );
        }
    }
}
