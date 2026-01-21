<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{

    protected $fillable = ['nama', 'gedung'];
    public $timestamps = false;

    public function devices()
    {
        return $this->hasMany(Device::class);
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    public function powerConsumptions()
    {
        return $this->hasMany(PowerConsumption::class);
    }
}
