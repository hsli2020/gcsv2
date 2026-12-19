<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    public $timestamps = false;

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    protected function casts(): array
    {
        return [
            'colmap' => 'array',
        ];
    }
}
