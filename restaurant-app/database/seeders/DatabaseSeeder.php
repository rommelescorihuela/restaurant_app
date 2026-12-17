<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@restaurant.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $this->call([
            CategorySeeder::class,
            DishSeeder::class,
            TableSeeder::class,
            CustomerSeeder::class,
            ReservationSeeder::class,
            RoleSeeder::class,
        ]);

        // Usuario del salón: sin un usuario con `restaurant_id` el panel `/app` es inaccesible.
        User::firstOrCreate(
            ['email' => 'mesonero@restaurant.com'],
            [
                'name' => 'Mesonero Demo',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'restaurant_id' => 'demo',
            ]
        )->assignRole('mesonero');
    }
}
