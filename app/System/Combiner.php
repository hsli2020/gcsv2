<?php

namespace App\System;

use Illuminate\Support\Facades\DB;

class Combiner extends Device
{
    public function getInverter()
    {
        return $this->reference;
    }

    public function load($limit = 100)
    {
        return DB::table($this->table)
            ->orderBy('time', 'DESC')
            ->limit($limit)
            ->get();
    }

    // Overwrite Device::getLatestData()
    public function getLatestData()
    {
        $projectId = $this->project->id;
        $devcode   = $this->code;

        $channels = DB::table('combiner_channel')
            ->where('project_id', $projectId)
            ->where('devcode', $devcode)
            ->first();

        $data = parent::getLatestData();

        $result = [];
        for ($i=1; $i<=8; $i++) {
            $input = [];
            $input['chn'] = $channels->{"input_$i"}; // Channel #
            $input['cur'] = $data->{"input_{$i}"};
            $input['ave'] = $data->{"input_{$i}_ave"};
            $input['min'] = $data->{"input_{$i}_min"};
            $input['max'] = $data->{"input_{$i}_max"};

            $result["input-$i"] = $input;
        }

        return $result;
    }
}
