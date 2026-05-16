<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RoleSeeder::class);
        $this->call(CourierSeeder::class);

        $admin = User::updateOrCreate(
            ['email' => 'admin@dentallink.co'],
            [
                'name' => 'Admin',
                'email_verified_at' => now(),
                'password' => 'password',
            ]
        );
        $admin->syncRoles(['super_admin']);
    }
}
