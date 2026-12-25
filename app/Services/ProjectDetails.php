<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

use App\Models\Project;

class ProjectDetails
{
	public function get(Project $project): array
	{
        $details = [
            'ac_size' => $project->ac_size !== null ? number_format((float) $project->ac_size, 1) : '',
            'dc_size' => $project->dc_size !== null ? number_format((float) $project->dc_size, 1) : '',
            'address' => $project->name,

            'inverter_type' => '',

            'num_of_inverters' => '',
            'num_of_envkits' => '',
            'num_of_genmeters' => '',

            'yesterday' => [
                'prod' => '',
                'inso' => '',
            ],

            'month-to-date' => [
                'prod' => '',
                'inso' => '',
            ],

            'today' => [
                'prod' => '',
                'inso' => '',
            ],

            'envkits' => [],
            'genmeters' => [],
            'inverters' => [],
        ];
        return $details;
	}
}