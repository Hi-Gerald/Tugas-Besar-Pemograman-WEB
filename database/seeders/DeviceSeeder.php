<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Device;
use App\Models\Room;

class DeviceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rooms = Room::all();
        foreach ($rooms as $room) {
            // AC
            $acBrand = (rand(0,1) == 0) ? 'Daikin' : 'Panasonic';
            Device::create([
                'room_id' => $room->id,
                'device_name' => 'AC ' . $room->nama,
                'brand' => $acBrand,
                'status' => (bool)rand(0,1),
                'temperatures' => rand(20,30),
            ]);

            // Lampu
            Device::create([
                'room_id' => $room->id,
                'device_name' => 'Lampu ' . $room->nama,
                'brand' => 'philip',
                'status' => (bool)rand(0,1),
                'temperatures' => null,
            ]);
        }
    }
}
