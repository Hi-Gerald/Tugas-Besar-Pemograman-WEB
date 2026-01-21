<div class="space-y-8">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl p-6 text-white">
        <div class="flex items-center space-x-3">
            <i class="fas fa-chart-bar text-2xl"></i>
            <div>
                <h1 class="text-2xl font-bold">Dashboard Statistik Konsumsi Listrik</h1>
                <p class="text-blue-100 mt-1">Visualisasi konsumsi energi berdasarkan data terakhir di database</p>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Konsumsi Hari Ini</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format(array_sum($dailyConsumption), 2) }} kWh</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-full">
                    <i class="fas fa-bolt text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Ruangan Terpantau</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $roomConsumption->count() }}</p>
                </div>
                <div class="bg-green-100 p-3 rounded-full">
                    <i class="fas fa-building text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-orange-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Suhu Rata-rata</p>
                    <p class="text-2xl font-bold text-gray-900">{{ count($temperatureStats) > 0 ? number_format(array_sum($temperatureStats) / count($temperatureStats), 1) : '25.0' }}°C</p>
                </div>
                <div class="bg-orange-100 p-3 rounded-full">
                    <i class="fas fa-thermometer-half text-orange-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Log Aktivitas Terbaru -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center space-x-3 mb-6">
                <div class="bg-red-100 p-2 rounded-lg">
                    <i class="fas fa-history text-red-600"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Log Aktivitas Terbaru</h3>
                    <p class="text-sm text-gray-600">Perubahan dan aksi terakhir di sistem</p>
                </div>
            </div>
            <div class="h-80 overflow-y-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="px-2 py-1 text-left">Waktu</th>
                            <th class="px-2 py-1 text-left">User</th>
                            <th class="px-2 py-1 text-left">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($activityLogPage as $log)
                        <tr>
                            <td class="px-2 py-1 text-gray-600">{{ optional($log->created_at)->format('Y-m-d H:i') }}</td>
                            <td class="px-2 py-1 text-gray-800">{{ $log->user->name ?? '-' }}</td>
                            <td class="px-2 py-1 text-gray-800">{{ $log->keterangan ?? $log->action }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-2">
                    {{ $activityLogPage->links() }}
                </div>
            </div>
        </div>

        <!-- Distribusi Per Ruangan -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center space-x-3 mb-6">
                <div class="bg-green-100 p-2 rounded-lg">
                    <i class="fas fa-building text-green-600"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Distribusi Per Ruangan (Hari Ini)</h3>
                    <p class="text-sm text-gray-600">Top 10 ruangan dengan konsumsi kWh tertinggi</p>
                </div>
            </div>
            @if($roomConsumption->count() === 0)
                <div class="h-80 flex items-center justify-center text-gray-400 text-sm">
                    Tidak ada data konsumsi untuk hari ini.
                </div>
            @else
                <div class="h-80 overflow-y-auto">
                    <ol class="divide-y">
                        @foreach($roomConsumption as $idx => $item)
                        <li class="py-3 flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-green-100 text-green-700 text-xs font-semibold">{{ $idx+1 }}</span>
                                <span class="text-gray-800">{{ $item['room'] }}</span>
                            </div>
                            <span class="text-gray-900 font-semibold">{{ number_format($item['kwh'], 2) }} kWh</span>
                        </li>
                        @endforeach
                    </ol>
                </div>
            @endif
        </div>

        <!-- Tren Konsumsi Listrik & Prediksi - FULL WIDTH -->
        <div class="bg-white rounded-xl shadow-lg p-6 lg:col-span-2">
            <div class="flex items-center space-x-3 mb-6">
                <div class="bg-blue-100 p-2 rounded-lg">
                    <i class="fas fa-chart-line text-blue-600"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Tren Konsumsi Listrik & Prediksi</h3>
                    <p class="text-sm text-gray-600">Data bulanan (Okt 2025 - Jan 2026) dengan prediksi Feb & Mar 2026</p>
                </div>
            </div>
            <div style="height: 400px; position: relative;">
                <canvas id="trendChart"></canvas>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function() {
    // Store data from PHP/Livewire
    const chartData = {
        trendLabels: @json($trendLabels ?? []),
        trendValues: @json($trendValues ?? []),
        trendPrediction: @json($trendPrediction ?? [])
    };
    
    console.log('Statistics: Chart data loaded', chartData);
    
    function initCharts() {
        console.log('initCharts() called');
        
        // Wait for Chart.js to load
        if (typeof Chart === 'undefined') {
            console.log('Waiting for Chart.js...');
            setTimeout(initCharts, 100);
            return;
        }
        
        const canvas = document.getElementById('trendChart');
        if (!canvas) {
            console.log('Canvas #trendChart not found');
            return;
        }
        
        // Check if canvas is visible
        const rect = canvas.getBoundingClientRect();
        if (rect.width < 10 || rect.height < 10) {
            console.log('Canvas not visible yet, waiting...', rect);
            setTimeout(initCharts, 200);
            return;
        }
        
        console.log('Canvas ready:', rect.width, 'x', rect.height);
        
        // Destroy existing chart instance
        if (window.trendChart instanceof Chart) {
            window.trendChart.destroy();
            window.trendChart = null;
        }
        
        const { trendLabels, trendValues, trendPrediction } = chartData;
        const hasData = Array.isArray(trendValues) && trendValues.length > 0;
        
        // Indonesian month names
        const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        
        // Format YYYY-MM to "Okt 2025"
        const formatLabel = (ym) => {
            if (!ym || typeof ym !== 'string' || !ym.includes('-')) return ym;
            const parts = ym.split('-');
            const monthIdx = parseInt(parts[1], 10) - 1;
            return monthNames[monthIdx] + ' ' + parts[0];
        };
        
        // Base data labels and values
        let baseLabels = hasData ? trendLabels.map(formatLabel) : ['No Data'];
        let baseValues = hasData ? trendValues.map(v => parseFloat(v) || 0) : [0];
        
        // Prediction labels (Feb, Mar after Jan 2026)
        let predLabels = [];
        if (hasData && trendPrediction.length > 0 && trendLabels.length > 0) {
            const lastYM = trendLabels[trendLabels.length - 1];
            const parts = lastYM.split('-');
            let yr = parseInt(parts[0], 10);
            let mo = parseInt(parts[1], 10);
            
            for (let i = 0; i < trendPrediction.length; i++) {
                mo++;
                if (mo > 12) { mo = 1; yr++; }
                predLabels.push(monthNames[mo - 1] + ' ' + yr);
            }
        }
        
        const allLabels = baseLabels.concat(predLabels);
        
        // Actual data: values for historical, null for prediction months
        const actualData = baseValues.concat(predLabels.map(() => null));
        
        // Prediction data: null until last actual, then predictions (to connect line)
        let predData = baseValues.map((v, i) => (i === baseValues.length - 1) ? v : null);
        predData = predData.concat(trendPrediction.map(v => parseFloat(v) || 0));
        
        // Calculate max for Y axis
        const allVals = [...baseValues, ...trendPrediction.map(v => parseFloat(v) || 0)];
        const maxVal = Math.max(...allVals, 100);
        
        console.log('Creating chart with:', { allLabels, actualData, predData, maxVal });
        
        window.trendChart = new Chart(canvas, {
            type: 'line',
            data: {
                labels: allLabels,
                datasets: [
                    {
                        label: 'Konsumsi Aktual (kWh)',
                        data: actualData,
                        borderColor: '#2563EB',
                        backgroundColor: 'rgba(37, 99, 235, 0.12)',
                        borderWidth: 3,
                        tension: 0.3,
                        fill: true,
                        pointBackgroundColor: '#2563EB',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 8,
                        pointHoverRadius: 11,
                        spanGaps: false
                    },
                    {
                        label: 'Prediksi (kWh)',
                        data: predData,
                        borderColor: '#F59E0B',
                        backgroundColor: 'rgba(245, 158, 11, 0.05)',
                        borderWidth: 3,
                        borderDash: [10, 5],
                        tension: 0.3,
                        fill: false,
                        pointBackgroundColor: '#F59E0B',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 8,
                        pointHoverRadius: 11,
                        spanGaps: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: { size: 13, weight: '500' }
                        }
                    },
                    tooltip: {
                        enabled: true,
                        backgroundColor: 'rgba(17, 24, 39, 0.92)',
                        titleFont: { size: 14, weight: 'bold' },
                        bodyFont: { size: 13 },
                        padding: 14,
                        cornerRadius: 8,
                        callbacks: {
                            label: function(ctx) {
                                if (ctx.parsed.y !== null) {
                                    return ' ' + ctx.dataset.label + ': ' + ctx.parsed.y.toFixed(2) + ' kWh';
                                }
                                return '';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        suggestedMax: maxVal * 1.15,
                        title: {
                            display: true,
                            text: 'Konsumsi (kWh)',
                            font: { size: 13, weight: 'bold' },
                            padding: { bottom: 10 }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.06)'
                        },
                        ticks: {
                            font: { size: 11 },
                            padding: 8
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Bulan',
                            font: { size: 13, weight: 'bold' },
                            padding: { top: 10 }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.06)'
                        },
                        ticks: {
                            font: { size: 11 },
                            padding: 8
                        }
                    }
                }
            }
        });
        
        console.log('Chart created successfully!');
    }
    
    // Expose globally for tab switching
    window.initCharts = initCharts;
    
    // Hook into Livewire updates
    document.addEventListener('livewire:load', function() {
        if (typeof Livewire !== 'undefined') {
            Livewire.hook('message.processed', () => {
                setTimeout(initCharts, 150);
            });
        }
    });
})();
</script>
@endpush
