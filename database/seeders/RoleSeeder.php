<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * DentalLink roles. Guard 'web' for admin; 'sanctum' uses same roles via default guard.
     */
    private const ROLES = [
        'super_admin',
        'sales_manager',
        'warehouse',
        'finance',
        'support',
    ];

    public function run(): void
    {
        foreach (self::ROLES as $name) {
            Role::firstOrCreate(
                ['name' => $name, 'guard_name' => 'web'],
                ['name' => $name, 'guard_name' => 'web']
            );
        }
    }
}
