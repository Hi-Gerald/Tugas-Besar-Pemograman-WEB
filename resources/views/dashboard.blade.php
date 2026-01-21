<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Listrik Universitas Pertamina</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 100vh; }
        .pertamina-blue { background: linear-gradient(135deg, #003366 0%, #005580 100%); }
        .card { background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); transition: transform 0.2s, box-shadow 0.2s; }
        .card:hover { transform: translateY(-2px); box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15); }
        .sidebar-active { background: linear-gradient(135deg, #003366 0%, #005580 100%); color: white; }
        .sidebar-inactive { background: #f7fafc; color: #4a5568; }
        .sidebar-inactive:hover { background: #edf2f7; }
    </style>
</head>
<body class="font-sans antialiased">
    <!-- Header -->
    <header class="pertamina-blue text-white shadow-lg">
        <div class="container mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <i class="fas fa-bolt text-2xl"></i>
                <h1 class="text-2xl font-bold">Monitoring Listrik Universitas Pertamina</h1>
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-sm">Halo, {{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">Logout</button>
                </form>
            </div>
        </div>
    </header>

    <div class="flex min-h-screen bg-gray-100">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-lg">
            <div class="p-6">
                <div class="flex items-center space-x-2 mb-8">
                    <i class="fas fa-bolt text-blue-500 text-2xl"></i>
                    <h2 class="text-xl font-bold text-gray-800">Menu</h2>
                </div>
                <nav class="space-y-2">
                    <button id="tab-dashboard" class="sidebar-active w-full text-left py-3 px-4 rounded-lg font-medium transition-all duration-200 flex items-center space-x-3">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </button>
                    @if(in_array(auth()->user()->role, ['admin', 'operator']))
                    <button id="tab-statistics" class="sidebar-inactive w-full text-left py-3 px-4 rounded-lg font-medium transition-all duration-200 flex items-center space-x-3">
                        <i class="fas fa-chart-bar"></i>
                        <span>Statistik</span>
                    </button>
                    @endif
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8">
            <!-- Info Ringkasan -->
            <div id="content-dashboard" class="tab-content">
                @if(in_array(auth()->user()->role, ['admin', 'operator']))
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div class="card p-6">
                        <div class="flex items-center space-x-4">
                            <div class="bg-blue-100 p-3 rounded-full">
                                <i class="fas fa-bolt text-blue-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">Konsumsi Energi Hari Ini</h3>
                                <p class="text-3xl font-bold text-blue-600">{{ number_format($todayEnergy, 2) }} <span class="text-sm font-normal">kWh</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="card p-6">
                        <div class="flex items-center space-x-4">
                            <div class="bg-indigo-100 p-3 rounded-full">
                                <i class="fas fa-calendar-alt text-indigo-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">Konsumsi Energi Bulan Ini</h3>
                                <p class="text-3xl font-bold text-indigo-600">{{ number_format($monthEnergy, 2) }} <span class="text-sm font-normal">kWh</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="card p-6">
                        <div class="flex items-center space-x-4">
                            <div class="bg-green-100 p-3 rounded-full">
                                <i class="fas fa-chart-line text-green-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">Prediksi Konsumsi Energi Bulan Depan</h3>
                                <p class="text-3xl font-bold text-green-600">{{ number_format($prediction, 2) }} <span class="text-sm font-normal">kWh</span></p>
                            </div>
                        </div>
                    </div>
                    <div class="card p-6">
                        <div class="flex items-center space-x-4">
                            <div class="bg-green-100 p-3 rounded-full">
                                <i class="fas fa-check-circle text-green-600 text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">Ruangan Aktif</h3>
                                <p class="text-3xl font-bold text-green-600">{{ $activeRooms }} <span class="text-sm font-normal">/ {{ $totalRooms }}</span></p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Jadwal Kelas Akan Datang (hanya untuk admin/operator) -->
                @if(in_array(auth()->user()->role, ['admin', 'operator']))
                <div class="card p-6 mb-8">
                    <div class="flex items-center space-x-2 mb-4">
                        <i class="fas fa-calendar-alt text-blue-600"></i>
                        <h2 class="text-xl font-semibold text-gray-800">Jadwal Kelas Akan Datang (Hari Ini & Besok)</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Mata Kuliah</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Ruangan</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Jam Mulai</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Jam Selesai</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($schedules as $schedule)
                                    <tr>
                                        <td class="px-4 py-2">{{ $schedule->subject }}</td>
                                        <td class="px-4 py-2">{{ $schedule->room->nama ?? '-' }}</td>
                                        <td class="px-4 py-2">{{ $schedule->date ? $schedule->date->format('d M Y') : '-' }}</td>
                                        <td class="px-4 py-2">{{ $schedule->start_time }}</td>
                                        <td class="px-4 py-2">{{ $schedule->end_time }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-2 text-center text-gray-500">Tidak ada jadwal kelas akan datang.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif

                <!-- Kontrol Ruangan (untuk semua role) -->
                <div class="card p-6">
                    <div class="flex items-center space-x-2 mb-6">
                        <i class="fas fa-cogs text-gray-600"></i>
                        <h2 class="text-xl font-semibold text-gray-800">Kontrol Ruangan Manual</h2>
                    </div>
                    <livewire:room-control />
                </div>
            </div>

            @if(in_array(auth()->user()->role, ['admin', 'operator']))
            <div id="content-statistics" class="tab-content hidden">
                <div class="card p-6">
                    <div class="flex items-center space-x-2 mb-6">
                        <i class="fas fa-chart-line text-gray-600"></i>
                        <h2 class="text-xl font-semibold text-gray-800">Analisis Statistik</h2>
                    </div>
                    <livewire:statistics />
                </div>
            </div>
            @endif
        </main>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-6">
        <div class="text-center">
            <p>&copy; 2026 Universitas Pertamina. Sistem Monitoring Listrik.</p>
        </div>
    </footer>

    <script>
        document.getElementById('tab-dashboard').addEventListener('click', function() {
            showTab('dashboard');
        });
        
        // Only add listener if statistics tab exists (admin/operator only)
        var statsTab = document.getElementById('tab-statistics');
        if (statsTab) {
            statsTab.addEventListener('click', function() {
                showTab('statistics');
            });
        }

        function showTab(tab) {
            document.querySelectorAll('.tab-content').forEach(content => content.classList.add('hidden'));
            document.getElementById('content-' + tab).classList.remove('hidden');
            
            document.querySelectorAll('button[id^="tab-"]').forEach(btn => {
                btn.classList.remove('sidebar-active');
                btn.classList.add('sidebar-inactive');
            });
            document.getElementById('tab-' + tab).classList.remove('sidebar-inactive');
            document.getElementById('tab-' + tab).classList.add('sidebar-active');

            // Reinitialize charts when Statistik tab is shown
            if (tab === 'statistics' && typeof window.initCharts === 'function') {
                // Wait for DOM to update and canvas to be visible, then init charts
                setTimeout(function() {
                    console.log('Calling initCharts from showTab');
                    window.initCharts();
                }, 150);
            }
        }
    </script>
    <!-- Place for scripts pushed by Livewire component views -->
    @stack('scripts')
    @livewireScripts
</body>
</html>
