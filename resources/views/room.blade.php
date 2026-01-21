<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontrol Ruangan - {{ $room->nama }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: 100vh; }
        .pertamina-blue { background: linear-gradient(135deg, #003366 0%, #005580 100%); }
        .card { background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); transition: transform 0.2s, box-shadow 0.2s; }
        .card:hover { transform: translateY(-2px); box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15); }
    </style>
</head>
<body class="font-sans antialiased">
    <!-- Header -->
    <header class="pertamina-blue text-white shadow-lg">
        <div class="container mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <a href="{{ route('dashboard') }}" class="text-white hover:text-gray-200">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali ke Dashboard
                </a>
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

    <div class="container mx-auto p-6">
        <div class="max-w-2xl mx-auto">
            <div class="card p-8 mb-6">
                <div class="text-center mb-8">
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $room->nama }}</h1>
                    <p class="text-lg text-gray-600">{{ $room->gedung }}</p>
                </div>

                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('room.update', $room->id) }}" method="POST">
                    @csrf
                    <div class="space-y-6">
                        <!-- AC Control -->
                        @php $ac = $room->devices->first(function($d){ return \Illuminate\Support\Str::startsWith($d->device_name, 'AC'); }); @endphp
                        @if($ac)
                        <div class="p-6 bg-blue-50 rounded-lg">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center space-x-3">
                                    <i class="fas fa-snowflake text-blue-500 text-2xl"></i>
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-800">Air Conditioner</h3>
                                        <p class="text-sm text-gray-600">{{ $ac->brand }}</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="ac_status" value="1" {{ $ac->status ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                            <div class="mt-4">
                                <label class="block text-sm font-medium mb-2 text-gray-700">Suhu: {{ $ac->temperatures }}°C</label>
                                <input type="range" name="temperature" min="16" max="30" value="{{ $ac->temperatures }}" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer slider">
                                <div class="flex justify-between text-xs text-gray-500 mt-1">
                                    <span>16°C</span>
                                    <span>30°C</span>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Lamp Control -->
                        @php $lamp = $room->devices->first(function($d){ return \Illuminate\Support\Str::startsWith($d->device_name, 'Lampu'); }); @endphp
                        @if($lamp)
                        <div class="p-6 bg-yellow-50 rounded-lg">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <i class="fas fa-lightbulb text-yellow-500 text-2xl"></i>
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-800">Lampu</h3>
                                        <p class="text-sm text-gray-600">{{ $lamp->brand }}</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="lamp_status" value="1" {{ $lamp->status ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-yellow-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-yellow-500"></div>
                                </label>
                            </div>
                        </div>
                        @endif
                    </div>

                    <div class="mt-8 flex justify-center space-x-4">
                        <button type="submit" class="px-8 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium">
                            <i class="fas fa-save mr-2"></i>Simpan Perubahan
                        </button>
                        <a href="{{ route('dashboard') }}" class="px-8 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors font-medium">
                            <i class="fas fa-times mr-2"></i>Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-12 py-6">
        <div class="container mx-auto px-6 text-center">
            <p>&copy; 2026 Universitas Pertamina. Sistem Monitoring Listrik.</p>
        </div>
    </footer>
</body>
</html>