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
        $this->call([
            RoomSeeder::class,
            DeviceSeeder::class,
            ScheduleJsonSeeder::class,
            UserJsonSeeder::class, // Tambahkan seeder user dari user.json
            PowerConsumptionJsonSeeder::class, // Import dari dummy_power_consumptions.json
        ]);
    }
}
