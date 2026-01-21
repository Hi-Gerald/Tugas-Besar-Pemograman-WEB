<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Room;
use App\Models\Device;
use App\Models\ActivityLog;

class RoomControl extends Component
{
    public $rooms;

    public function mount()
    {
        $this->rooms = Room::with('devices')->get();
    }

    // Modal interaksi dihapus; navigasi dilakukan lewat link pada kartu ruangan

    public function render()
    {
        return view('livewire.room-control');
    }
}