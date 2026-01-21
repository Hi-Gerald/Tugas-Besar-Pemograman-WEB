<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Schedule;
use App\Models\Room;
use App\Models\Device;
use App\Models\ActivityLog;
use Carbon\Carbon;

class ActivateRoomBeforeClass extends Command
{
    protected $signature = 'room:activate-before-class';
    protected $description = 'Aktifkan ruangan 60 menit sebelum jadwal kelas dimulai';

    public function handle()
    {
        $now = Carbon::now();
        $target = $now->copy()->addMinutes(60);

        $schedules = Schedule::whereDate('date', $target->toDateString())
            ->whereTime('start_time', $target->format('H:i:00'))
            ->get();

        foreach ($schedules as $schedule) {
            $room = $schedule->room;
            if ($room) {
                // Aktifkan semua device di ruangan
                foreach ($room->devices as $device) {
                    $device->status = 1; // 1 = aktif
                    $device->save();
                }
                // Log aktivitas
                ActivityLog::create([
                    'user' => 'System',
                    'action' => 'Aktivasi otomatis sebelum kelas: ' . $schedule->subject . ' di ' . $room->nama,
                    'timestamp' => $now,
                ]);
                $this->info('Room ' . $room->nama . ' activated for class: ' . $schedule->subject);
            }
        }
    }
}
