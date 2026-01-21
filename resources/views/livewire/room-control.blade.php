<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    @foreach($rooms as $room)
        @php
            $ac = $room->devices->first(function($d){ return \Illuminate\Support\Str::startsWith($d->device_name, 'AC'); });
            $lamp = $room->devices->first(function($d){ return \Illuminate\Support\Str::startsWith($d->device_name, 'Lampu'); });
        @endphp
        <div class="card p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">{{ $room->nama }}</h3>
                <span class="text-sm text-gray-500">{{ $room->gedung }}</span>
            </div>
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-snowflake text-blue-500"></i>
                        <span class="text-sm font-medium">AC</span>
                    </div>
                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ ($ac && $ac->status) ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ ($ac && $ac->status) ? 'ON' : 'OFF' }}
                    </span>
                </div>
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-lightbulb text-yellow-500"></i>
                        <span class="text-sm font-medium">Lampu</span>
                    </div>
                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ ($lamp && $lamp->status) ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ ($lamp && $lamp->status) ? 'ON' : 'OFF' }}
                    </span>
                </div>
                <div class="pt-4">
                    <a href="{{ route('room.show', $room->id) }}"
                       class="block w-full border border-gray-300 rounded-md py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 text-center transition-colors">
                        Kontrol Ruangan
                    </a>
                </div>
            </div>
        </div>
    @endforeach
</div>

<!-- Modal Livewire dihapus: navigasi dilakukan via link Kontrol Ruangan -->