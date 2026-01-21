<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = file_get_contents(base_path('rooms.json'));
        $data = json_decode($json, true);

        foreach ($data as $item) {
            DB::table('rooms')->updateOrInsert(
                ['id' => $item['room_id']],
                [
                    'nama' => $item['room_name'],
                    'gedung' => $item['Gedung'],
                ]
            );
        }
    }
}
