<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\PowerConsumption;
use Carbon\Carbon;

class Statistics extends Component
{
    use WithPagination;
    protected $paginationTheme = 'tailwind';
    public $period = 'today';
    public $activityLogs;
    public $dailyConsumption;
    public $roomConsumption;
    public $temperatureStats;
    public $trendConsumption;
    public $trendPrediction;
    public $trendLabels = [];
    public $trendValues = [];
    public $lastUpdated;

    public function mount()
    {
        $this->loadData();
        $this->lastUpdated = now()->format('Y-m-d H:i');
    }

    public function loadData()
    {
        // Periode untuk kotak biru (default: hari ini)
        $period = $this->period;
        $start = Carbon::today();
        $end = Carbon::today()->endOfDay();
        if ($period === 'week') {
            $start = Carbon::now()->startOfWeek();
            $end = Carbon::now()->endOfWeek();
        } elseif ($period === 'month') {
            $start = Carbon::now()->startOfMonth();
            $end = Carbon::now()->endOfMonth();
        }
        // Log Aktivitas Terbaru (kotak merah)
        // Gunakan kolom yang tersedia pada tabel: created_at
        $this->activityLogs = \App\Models\ActivityLog::orderByDesc('created_at')->limit(20)->get();
        // Tren Konsumsi Harian
        $startOfDay = Carbon::now()->startOfDay();
        $endOfDay = Carbon::now()->endOfDay();
        $this->dailyConsumption = PowerConsumption::whereBetween('timestamp', [$startOfDay, $endOfDay])
            ->selectRaw('HOUR(timestamp) as hour, SUM(kwh) as total_kwh')
            ->groupBy('hour')
            ->orderBy('hour')
            ->get()
            ->pluck('total_kwh', 'hour')
            ->toArray();

        // Distribusi Per Ruangan (hanya ruangan valid) - hari ini saja (tanpa cache)
        $this->roomConsumption = PowerConsumption::join('rooms', 'power_consumptions.room_id', '=', 'rooms.id')
            ->whereNotNull('power_consumptions.room_id')
            ->whereBetween('power_consumptions.timestamp', [$start, $end])
            ->selectRaw('rooms.id as room_id, rooms.nama as room_name, rooms.gedung as gedung, SUM(power_consumptions.kwh) as total_kwh')
            ->groupBy('rooms.id', 'rooms.nama', 'rooms.gedung')
            ->orderByDesc('total_kwh')
            ->take(10)
            ->get()
            ->map(function($item) {
                return [
                    'room' => $item->room_name . ' - ' . $item->gedung,
                    'kwh' => (float) $item->total_kwh,
                ];
            })
            ->values();

        // Tren Konsumsi Listrik bulanan: 4 bulan terakhir berdasarkan data terbaru
        $latestTs = PowerConsumption::max('timestamp');
        $anchor = $latestTs ? Carbon::parse($latestTs) : Carbon::now();
        $monthStart = $anchor->copy()->startOfMonth()->subMonths(3);
        $monthEnd = $anchor->copy()->endOfMonth();
        $rawMonthly = PowerConsumption::selectRaw('DATE_FORMAT(timestamp, "%Y-%m") as ym, SUM(kwh) as total_kwh')
            ->whereBetween('timestamp', [$monthStart, $monthEnd])
            ->groupBy('ym')
            ->orderBy('ym')
            ->pluck('total_kwh', 'ym')
            ->toArray();

        $labels = [];
        $values = [];
        $cursor = $monthStart->copy();
        while ($cursor <= $monthEnd) {
            $ym = $cursor->format('Y-m');
            $labels[] = $ym;
            $values[] = (float)($rawMonthly[$ym] ?? 0);
            $cursor->addMonth();
        }
        $this->trendLabels = $labels;
        $this->trendValues = $values;
        $this->trendConsumption = array_combine($labels, $values);

        // Prediksi dua bulan ke depan (Feb & Mar 2026) dengan regresi linear sederhana
        $this->trendPrediction = [];
        $n = count($values);
        if ($n >= 2) {
            $sumX = 0; $sumY = 0; $sumXY = 0; $sumXX = 0;
            for ($i = 0; $i < $n; $i++) {
                $sumX += $i;
                $sumY += $values[$i];
                $sumXY += $i * $values[$i];
                $sumXX += $i * $i;
            }
            $den = ($n * $sumXX - $sumX * $sumX);
            $slope = $den != 0 ? ($n * $sumXY - $sumX * $sumY) / $den : 0;
            $intercept = ($sumY - $slope * $sumX) / $n;
            
            // Predict next 2 months (Feb and Mar)
            $pred1 = max(0, round($slope * $n + $intercept, 2));       // Feb
            $pred2 = max(0, round($slope * ($n + 1) + $intercept, 2)); // Mar
            $this->trendPrediction = [$pred1, $pred2];
        }

        // Statistik Suhu Rata-rata
        $this->temperatureStats = PowerConsumption::selectRaw("DATE(timestamp) as date, AVG(temperature) as avg_temp")
            ->where('timestamp', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('avg_temp', 'date')
            ->toArray();

        $this->lastUpdated = now()->format('Y-m-d H:i');
    }

    public function render()
    {
        return view('livewire.statistics', [
            'activityLogPage' => \App\Models\ActivityLog::with(['user', 'device', 'room'])
                ->orderByDesc('created_at')
                ->paginate(20),
            'period' => $this->period,
            'trendConsumption' => $this->trendConsumption,
            'trendLabels' => $this->trendLabels,
            'trendValues' => $this->trendValues,
            'trendPrediction' => $this->trendPrediction,
        ]);
    }
}