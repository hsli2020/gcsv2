<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'extra' => 'array',
        ];
    }

    public function devices(): HasMany
    {
        return $this->hasMany(Device::class);
    }

    public function inverters()
    {
        return $this->hasMany(Inverter::class);
    }

    public function genmeters()
    {
        return $this->hasMany(GenMeter::class);
    }

    public function envkits()
    {
        return $this->hasMany(EnvKit::class);
    }
}
