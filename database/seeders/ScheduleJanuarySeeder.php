<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Schedule;
use App\Models\Room;
use App\Models\Device;
use Carbon\Carbon;

class ScheduleJanuarySeeder extends Seeder
{
    /**
     * Daftar mata kuliah
     */
    private $subjects = [
        'Interaksi Manusia dan Komputer',
        'Bahasa Inggris II',
        'Pemrograman Web',
        'Organisasi dan Arsitektur Komputer',
        'Jaringan Komputer',
        'Pemrograman Perangkat Bergerak',
        'Kriptografi dan Keamanan Siber',
        'Metode Kreatif Penyelesaian Masalah',
        'Metode Numerik',
        'Pembelajaran Mesin',
        'Perancangan dan Analisis Algoritma',
        'Basis Data',
        'Sistem Operasi',
        'Kalkulus I',
        'Kalkulus II',
        'Matematika Diskrit',
        'Probabilitas dan Statistika',
        'Fisika Dasar',
        'Pemrograman Berorientasi Objek',
        'Struktur Data',
        'Rekayasa Perangkat Lunak',
        'Kecerdasan Buatan',
        'Prak. Pemrograman Web',
        'Prak. Basis Data',
        'Prak. Sistem Operasi',
        'Prak. Jaringan Komputer',
        'Pembangunan Berkelanjutan',
        'Dasar Pemrograman',
        'Etika Profesi',
        'Manajemen Proyek TI',
        'Pengantar Sains Data',
        'Berpikir Kritis',
        'Komputasi Paralel dan Terdistribusi',
        'Rekayasa Perangkat Lunak',
        'Pengantar Teknologi Informasi',
    ];

    /**
     * Slot waktu kuliah
     */
    private $timeSlots = [
        ['start' => '08:00:00', 'end' => '10:00:00'],
        ['start' => '10:00:00', 'end' => '12:00:00'],
        ['start' => '13:00:00', 'end' => '15:00:00'],
        ['start' => '15:00:00', 'end' => '17:00:00'],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rooms = Room::all();
        
        if ($rooms->isEmpty()) {
            $this->command->error('Tidak ada data ruangan! Jalankan RoomSeeder terlebih dahulu.');
            return;
        }

        // Hapus jadwal lama dari 20 Jan ke atas untuk regenerate
        Schedule::where('date', '>=', '2026-01-20')->delete();

        // Generate jadwal dari 20 Januari - 31 Januari 2026
        $startDate = Carbon::create(2026, 1, 20);
        $endDate = Carbon::create(2026, 1, 31);

        $schedulesCreated = 0;
        $roomArray = $rooms->toArray();

        // Loop setiap tanggal
        $currentDate = $startDate->copy();
        while ($currentDate <= $endDate) {
            // Skip hari Minggu (0 = Sunday)
            if ($currentDate->dayOfWeek !== Carbon::SUNDAY) {
                
                // Setiap hari, buat jadwal untuk sekitar 40-50 ruangan
                $roomsToSchedule = collect($roomArray)->shuffle()->take(rand(40, 50));
                
                foreach ($roomsToSchedule as $room) {
                    // Setiap ruangan dapat 1-3 slot waktu per hari
                    $numSlots = rand(1, 3);
                    $selectedSlots = collect($this->timeSlots)->shuffle()->take($numSlots);
                    
                    foreach ($selectedSlots as $slot) {
                        // Cek apakah jadwal sudah ada
                        $exists = Schedule::where('room_id', $room['id'])
                            ->where('date', $currentDate->toDateString())
                            ->where('start_time', $slot['start'])
                            ->exists();

                        if (!$exists) {
                            Schedule::create([
                                'room_id' => $room['id'],
                                'date' => $currentDate->toDateString(),
                                'start_time' => $slot['start'],
                                'end_time' => $slot['end'],
                                'subject' => $this->subjects[array_rand($this->subjects)],
                            ]);
                            $schedulesCreated++;
                        }
                    }
                }
            }
            
            $currentDate->addDay();
        }

        $this->command->info("Berhasil menambahkan {$schedulesCreated} jadwal untuk 20-31 Januari 2026!");

        // Sinkronkan status device dengan jadwal hari ini
        $this->syncDeviceStatus();
    }

    /**
     * Sinkronkan status device berdasarkan jadwal
     * Device ON jika: ada jadwal yang akan dimulai dalam 30 menit atau sedang berlangsung
     */
    private function syncDeviceStatus(): void
    {
        $now = Carbon::now();
        $today = $now->toDateString();
        $currentTime = $now->toTimeString();
        $thirtyMinutesLater = $now->copy()->addMinutes(30)->toTimeString();

        // Matikan semua device dulu
        Device::query()->update(['status' => false]);

        // Cari jadwal yang:
        // 1. Hari ini
        // 2. Sudah dimulai tapi belum selesai (sedang berlangsung)
        // 3. Atau akan dimulai dalam 30 menit ke depan
        $activeSchedules = Schedule::where('date', $today)
            ->where(function($query) use ($currentTime, $thirtyMinutesLater) {
                // Sedang berlangsung: start_time <= sekarang DAN end_time > sekarang
                $query->where(function($q) use ($currentTime) {
                    $q->where('start_time', '<=', $currentTime)
                      ->where('end_time', '>', $currentTime);
                })
                // Atau akan dimulai dalam 30 menit
                ->orWhere(function($q) use ($currentTime, $thirtyMinutesLater) {
                    $q->where('start_time', '>', $currentTime)
                      ->where('start_time', '<=', $thirtyMinutesLater);
                });
            })
            ->pluck('room_id')
            ->unique();

        // Nyalakan device untuk ruangan yang ada jadwal aktif
        if ($activeSchedules->isNotEmpty()) {
            Device::whereIn('room_id', $activeSchedules)->update(['status' => true]);
            $this->command->info("Menyalakan device untuk " . $activeSchedules->count() . " ruangan dengan jadwal aktif.");
        } else {
            $this->command->info("Tidak ada jadwal aktif saat ini. Semua device dimatikan.");
        }
    }
}
