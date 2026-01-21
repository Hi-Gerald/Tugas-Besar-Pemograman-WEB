<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Room;

class RoomList extends Component
{
    public $search = '';
    public $filterGedung = '';
    public $rooms = [];

    public function mount()
    {
        $this->loadRooms();
    }

    public function updatedSearch()
    {
        $this->loadRooms();
    }

    public function updatedFilterGedung()
    {
        $this->loadRooms();
    }

    public function loadRooms()
    {
        $this->rooms = Room::when($this->search, function($query) {
                $query->where('nama', 'like', '%' . $this->search . '%');
            })
            ->when($this->filterGedung, function($query) {
                $query->where('gedung', $this->filterGedung);
            })
            ->with('devices')
            ->get();
    }

    public function render()
    {
        return view('livewire.room-list');
    }
}