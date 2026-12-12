<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonthlyReport extends Model
{
    protected function casts(): array
    {
        return [
            'report' => 'array',
        ];
    }
}
