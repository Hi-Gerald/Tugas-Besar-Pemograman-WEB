<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PowerConsumption;
use App\Models\Room;
use App\Models\ActivityLog;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $startOfDay = Carbon::now()->startOfDay();
        $endOfDay = Carbon::now()->endOfDay();
        
        // Total konsumsi hari ini
        $totalConsumption = PowerConsumption::whereBetween('timestamp', [$startOfDay, $endOfDay])->sum('kwh');
        
        // Status ruangan aktif
        $activeRooms = Room::whereHas('devices', function($query) {
            $query->where('status', true);
        })->count();
        
        $totalRooms = Room::count();

        // Jadwal kelas hari ini dan besok (berdasarkan kolom 'date')
        $schedules = \App\Models\Schedule::with('room')
            ->whereBetween('date', [$today->toDateString(), $today->copy()->addDay()->toDateString()])
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();
        
        // Statistik energi
        $now = Carbon::now();
        $todayEnergy = PowerConsumption::whereBetween('timestamp', [$startOfDay, $endOfDay])->sum('kwh');
        $monthEnergy = PowerConsumption::whereYear('timestamp', $now->year)
            ->whereMonth('timestamp', $now->month)
            ->sum('kwh');

        // Prediksi bulan depan (rata-rata 3 bulan terakhir)
        $last3months = [];
        for ($i = 1; $i <= 3; $i++) {
            $date = $now->copy()->subMonths($i);
            $last3months[] = PowerConsumption::whereYear('timestamp', $date->year)
                ->whereMonth('timestamp', $date->month)
                ->sum('kwh');
        }
        $prediction = count($last3months) ? round(array_sum($last3months) / count($last3months), 2) : 0;

        return view('dashboard', compact(
            'totalConsumption', 'activeRooms', 'totalRooms', 'schedules',
            'todayEnergy', 'monthEnergy', 'prediction'
        ));
    }

    public function showRoom($id)
    {
        // All authenticated users can access room control
        $room = Room::with('devices')->findOrFail($id);
        return view('room', compact('room'));
    }

    public function updateRoom(Request $request, $id)
    {
        // All authenticated users can update room controls
        
        // Validate inputs
        $validated = $request->validate([
            'temperature' => ['nullable', 'integer', 'min:16', 'max:30'],
            'ac_status' => ['nullable'],
            'lamp_status' => ['nullable'],
        ]);

        $room = Room::with('devices')->findOrFail($id);
        
        $ac = $room->devices->first(function($d){ return str_starts_with($d->device_name, 'AC'); });
        $lamp = $room->devices->first(function($d){ return str_starts_with($d->device_name, 'Lampu'); });
        
        $userId = auth()->id();

        if ($ac) {
            $newAcStatus = $request->has('ac_status');
            $newTemp = (int) ($validated['temperature'] ?? 24);
            $changed = false;

            if ((bool)$ac->status !== (bool)$newAcStatus) {
                $changed = true;
                ActivityLog::create([
                    'user_id' => $userId,
                    'device_id' => $ac->id,
                    'room_id' => $room->id,
                    'action' => $newAcStatus ? 'ON' : 'OFF',
                    'keterangan' => ($newAcStatus ? 'Menyalakan' : 'Mematikan') . ' AC di ' . $room->nama,
                ]);
            }

            if ($ac->temperatures != $newTemp) {
                $changed = true;
                ActivityLog::create([
                    'user_id' => $userId,
                    'device_id' => $ac->id,
                    'room_id' => $room->id,
                    'action' => $newAcStatus ? 'ON' : 'OFF',
                    'keterangan' => 'Mengatur suhu AC ' . $room->nama . ' ke ' . $newTemp . '°C',
                ]);
            }

            if ($changed) {
                $ac->update([
                    'status' => $newAcStatus,
                    'temperatures' => $newTemp,
                ]);
            } else {
                // tetap sinkronisasi nilai walau tidak ada perubahan terdeteksi
                $ac->update([
                    'status' => $newAcStatus,
                    'temperatures' => $newTemp,
                ]);
            }
        }
        
        if ($lamp) {
            $newLampStatus = $request->has('lamp_status');
            if ((bool)$lamp->status !== (bool)$newLampStatus) {
                ActivityLog::create([
                    'user_id' => $userId,
                    'device_id' => $lamp->id,
                    'room_id' => $room->id,
                    'action' => $newLampStatus ? 'ON' : 'OFF',
                    'keterangan' => ($newLampStatus ? 'Menyalakan' : 'Mematikan') . ' Lampu di ' . $room->nama,
                ]);
            }
            $lamp->update(['status' => $newLampStatus]);
        }
        
        return redirect()->route('room.show', $id)->with('success', 'Ruangan berhasil diperbarui');
    }
}
