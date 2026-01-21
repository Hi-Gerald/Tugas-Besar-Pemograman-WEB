<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    protected $fillable = ['room_id', 'device_name', 'brand', 'status', 'temperatures'];
    public $timestamps = false;

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
