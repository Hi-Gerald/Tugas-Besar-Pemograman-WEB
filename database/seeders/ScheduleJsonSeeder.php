<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Room;
use App\Models\Schedule;

class ScheduleJsonSeeder extends Seeder
{
    public function run()
    {
        $json = file_get_contents(base_path('schedules.json'));
        $data = json_decode($json, true);

        foreach ($data as $item) {
            // Cari room berdasarkan nama di tabel rooms
            $room = Room::where('nama', $item['room_name'])->first();
            if (!$room) {
                // Jika room tidak ditemukan, skip
                continue;
            }
            Schedule::create([
                'room_id' => $room->id,
                'date' => $item['date'],
                'start_time' => $item['start_time'],
                'end_time' => $item['end_time'],
                'subject' => $item['course_name'],
            ]);
        }
    }
}
