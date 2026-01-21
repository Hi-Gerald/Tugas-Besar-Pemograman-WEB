<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class PowerConsumption extends Model
{
    protected $fillable = ['room_id', 'kwh', 'timestamp'];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    protected static function booted(): void
    {
        static::created(function () {
            // mark last update time for SSE clients
            Cache::put('power_consumption_last_update', now()->timestamp, 86400);
        });
    }
}
