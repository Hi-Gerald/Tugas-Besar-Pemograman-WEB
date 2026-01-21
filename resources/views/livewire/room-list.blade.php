<div>
    <!-- Search and Filter -->
    <div class="mb-6 flex flex-col sm:flex-row gap-4">
        <div class="flex-1">
            <input type="text" wire:model.live="search" placeholder="Cari ruangan (kode)..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>
        <div class="sm:w-64">
            <select wire:model.live="filterGedung" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option value="">Semua Gedung</option>
                <option value="Griya Legita">Griya Legita</option>
                <option value="Gedung Gor ABC">Gedung Gor ABC</option>
                <option value="Gedung Modular">Gedung Modular</option>
            </select>
        </div>
    </div>

    <!-- Room Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($rooms as $room)
            <a href="{{ route('room.show', $room->id) }}" class="card p-6 cursor-pointer">
                <div class="mb-4">
                    <div class="text-2xl font-bold text-gray-800 leading-none">{{ $room->nama }}</div>
                    <div class="text-sm text-gray-500 leading-tight">{{ $room->gedung }}</div>
                </div>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-snowflake text-blue-500"></i>
                            <span class="text-sm font-medium">AC</span>
                        </div>
                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $room->devices->where('tipe', 'AC')->first()?->status ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $room->devices->where('tipe', 'AC')->first()?->status ? 'ON' : 'OFF' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-lightbulb text-yellow-500"></i>
                            <span class="text-sm font-medium">Lampu</span>
                        </div>
                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $room->devices->where('tipe', 'Lampu')->first()?->status ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $room->devices->where('tipe', 'Lampu')->first()?->status ? 'ON' : 'OFF' }}
                        </span>
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full text-center py-8">
                <i class="fas fa-search text-gray-400 text-4xl mb-4"></i>
                <p class="text-gray-500">Tidak ada ruangan ditemukan.</p>
            </div>
        @endforelse
    </div>
</div>