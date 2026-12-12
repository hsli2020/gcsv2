<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyReport extends Model
{
    protected function casts(): array
    {
        return [
            'report' => 'array',
        ];
    }
}
