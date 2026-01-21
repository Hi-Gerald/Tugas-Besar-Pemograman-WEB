<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PowerConsumption;

class PowerConsumptionJsonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = file_get_contents(base_path('dummy_power_consumptions.json'));
        $data = json_decode($json, true);
        foreach ($data as $item) {
            PowerConsumption::create([
                'room_id' => $item['room_id'],
                'kwh' => $item['kwh'],
                'timestamp' => $item['timestamp'],
            ]);
        }
    }
}
