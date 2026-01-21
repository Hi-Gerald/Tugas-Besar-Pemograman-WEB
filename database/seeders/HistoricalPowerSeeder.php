<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class HistoricalPowerSeeder extends Seeder
{
    /**
     * Seed historical power consumption data for Oct-Dec 2025
     * to create trend data for visualization.
     */
    public function run(): void
    {
        // Get valid room and device IDs
        $roomIds = DB::table('rooms')->pluck('id')->toArray();
        $deviceIds = DB::table('devices')->pluck('id')->toArray();
        
        if (empty($roomIds) || empty($deviceIds)) {
            $this->command->warn('No rooms or devices found. Skipping historical data seeding.');
            return;
        }

        $data = [];
        
        // Generate data for October 2025
        $this->generateMonthData($data, 2025, 10, $roomIds, $deviceIds, 450, 550);
        
        // Generate data for November 2025
        $this->generateMonthData($data, 2025, 11, $roomIds, $deviceIds, 480, 580);
        
        // Generate data for December 2025
        $this->generateMonthData($data, 2025, 12, $roomIds, $deviceIds, 520, 620);

        // Insert in chunks
        foreach (array_chunk($data, 500) as $chunk) {
            DB::table('power_consumptions')->insert($chunk);
        }

        $this->command->info('Historical power consumption data seeded: ' . count($data) . ' records.');
    }

    private function generateMonthData(array &$data, int $year, int $month, array $roomIds, array $deviceIds, float $minTotal, float $maxTotal): void
    {
        $daysInMonth = Carbon::create($year, $month)->daysInMonth;
        $targetTotal = rand((int)$minTotal, (int)$maxTotal);
        $dailyAvg = $targetTotal / $daysInMonth;
        
        for ($day = 1; $day <= $daysInMonth; $day++) {
            // Generate 3-5 records per day
            $recordsPerDay = rand(3, 5);
            $dailyKwh = $dailyAvg * (0.8 + (rand(0, 40) / 100)); // ±20% variation
            $kwhPerRecord = $dailyKwh / $recordsPerDay;
            
            for ($r = 0; $r < $recordsPerDay; $r++) {
                $hour = rand(8, 17);
                $minute = rand(0, 59);
                
                // Only columns that exist in power_consumptions table
                $data[] = [
                    'room_id' => $roomIds[array_rand($roomIds)],
                    'kwh' => round($kwhPerRecord * (0.7 + (rand(0, 60) / 100)), 2),
                    'temperature' => round(rand(230, 280) / 10, 1),
                    'timestamp' => Carbon::create($year, $month, $day, $hour, $minute, 0)->format('Y-m-d H:i:s'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }
    }
}
