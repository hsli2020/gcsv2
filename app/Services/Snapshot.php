<?php

namespace App\Services;

use App\Models\Project;
use Illuminate\Support\Facades\DB;

class Snapshot
{
    public static function make(): self
    {
        return new self;
    }

    /**
     * Load snapshot data filtered by site type ('all', 'gm', or 'rooftop').
     *
     * @return array{rows: array<int, object>, total: array{current_power: string, project_size_ac: string, average_irradiance: string, performance: string}}
     */
    public function load(string $sites = 'all'): array
    {
        $result = DB::table('snapshot')
            ->when(in_array($sites, ['gm', 'rooftop'], true), function ($query) use ($sites): void {
                $query->where('project_type', $sites);
            })
            ->orderBy('project_type')
            ->orderBy('project_name')
            ->get();

        if ($result->isEmpty()) {
            return [
                'rows' => [],
                'total' => [
                    'current_power' => '0',
                    'project_size_ac' => '0',
                    'average_irradiance' => '0',
                    'performance' => '0',
                ],
            ];
        }

        $projectsById = Project::query()
            ->whereIn('id', $result->pluck('project_id')->filter()->all())
            ->get()
            ->keyBy('id');

        $totalPower = 0.0;
        $totalProjectSizeAC = 0.0;
        $totalIrradiance = 0.0;

        $data = [];
        foreach ($result as $row) {
            $projectId = $row->project_id;
            $currentPower = (float) $row->current_power;
            $projectSizeAc = (float) $row->project_size_ac;
            $irradiance = (float) $row->irradiance;

            $row->error = [];

            // Check if GCPR is too low.
            $gcpr = (int) $row->GCPR;
            if ($gcpr >= 200) {
                // High outlier ignored
            } elseif ($gcpr >= 90) {
                $row->error['GCPR'] = '';
            } elseif ($gcpr >= 80) {
                $row->error['GCPR'] = 'WARN-1';
            } elseif ($gcpr >= 65) {
                $row->error['GCPR'] = 'WARN-2';
            } else {
                $row->error['GCPR'] = 'WARN-4';
            }

            // Check if irradiance is too low relative to power output.
            if ($projectSizeAc > 0) {
                $irr = 1000 * $currentPower / $projectSizeAc;
                if ($irr > 100 && $irradiance < ($irr / 2)) {
                    $row->error['irradiance'] = 'WARN-3';
                }
            }

            // Highlight inverters_generating if something is wrong.
            [$generatingInverters, $totalInverters] = $this->parseRatio((string) $row->inverters_generating);
            if ($currentPower < 4) {
                $generatingInverters = 0;
                $row->inverters_generating = "0/{$totalInverters}";
            }
            if ($generatingInverters < $totalInverters) {
                $row->error['inverters_generating'] = 'WARN-4';
            }

            // Highlight devices_communicating if something is wrong.
            [$communicatingDevices, $totalDevices] = $this->parseRatio((string) $row->devices_communicating);
            if ($communicatingDevices < $totalDevices) {
                $row->error['devices_communicating'] = 'WARN-4';
            }

            $totalPower += $currentPower;
            $totalProjectSizeAC += $projectSizeAc;
            $totalIrradiance += $irradiance;

            $row->raw_gcpr = $gcpr;
            $row->raw_project_size_ac = $projectSizeAc;
            $row->raw_current_power = $currentPower;
            $row->raw_irradiance = $irradiance;
            $row->raw_inverters_generating = $generatingInverters;
            $row->raw_devices_communicating = $communicatingDevices;

            $row->project_size_ac = number_format($projectSizeAc);
            $row->current_power = number_format($currentPower);

            $project = $projectsById->get($projectId);
            $cameraLink = $project?->cameraLink ?? (is_array($project?->extra) ? ($project->extra['cameraLink'] ?? null) : null);
            if (is_string($cameraLink) && $cameraLink !== '') {
                $row->camera_link = $cameraLink;
            }

            $data[] = $row;
        }

        $rowCount = count($data);
        $total = [
            'current_power' => number_format($totalPower),
            'project_size_ac' => number_format($totalProjectSizeAC),
            'average_irradiance' => number_format($rowCount > 0 ? $totalIrradiance / $rowCount : 0),
            'performance' => number_format($totalProjectSizeAC > 0 ? ($totalPower / $totalProjectSizeAC * 100) : 0),
        ];

        return ['rows' => $data, 'total' => $total];
    }

    /**
     * Parse a "working/total" ratio string into integer parts.
     *
     * @return array{0: int, 1: int}
     */
    protected function parseRatio(string $ratio): array
    {
        $parts = explode('/', $ratio, 2);

        return [
            (int) ($parts[0] ?? 0),
            (int) ($parts[1] ?? 0),
        ];
    }

    public function generate()
    {
        echo 'Snapshot generating...';

        $projects = Project::all();

        // Prj49 is special, no devices, only cameram, this cause a lot of errors
        // disable it for now
        unset($projects[49]);

        foreach ($projects as $project) {
            $id = $project->id;
            $name = $project->name;
            $type = $project->type;
            $sizeAC = $project->capacityAC;
            $camera = count($project->getCameras());

            $GCPR = $this->getGCPR($project);
            $currentPower = $this->getCurrentPower($project);
            $irradiance = $this->getIrradiance($project);
            $temperature = $this->getTemperature($project);
            $invertersGenerating = $this->getGeneratingInverters($project, $currentPower, $irradiance);
            $devicesCommunicating = $this->getCommunicatingDevices($project);
            $lastCom = $this->getLastCom($project);

            $sql = 'REPLACE INTO snapshot SET'
                 ." project_id = $id,"
                 ." project_name = '$name',"
                 ." project_size_ac = '$sizeAC',"
                 ." project_type = '$type',"
                 ." GCPR = '$GCPR',"
                 ." current_power = '$currentPower',"
                 ." irradiance = '$irradiance',"
                 ." temperature = '$temperature',"
                 ." inverters_generating = '$invertersGenerating',"
                 ." devices_communicating = '$devicesCommunicating',"
                 ." camera = '$camera',"
                 ." last_com = '$lastCom'";

            DB::statement($sql);
        }
    }

    protected function getGCPR($project)
    {
        $pr = $project->getPR();

        return round($pr * 100).'%';
    }

    protected function getCurrentPower($project)
    {
        $kw = $project->getSnapshotKW();

        return round($kw);
    }

    protected function getIrradiance($project)
    {
        $irr = $project->getSnapshotIRR();

        return round($irr);
    }

    protected function getTemperature($project)
    {
        $oat = $project->getSnapshotOAT();

        return round($oat);
    }

    protected function getGeneratingInverters($project, $currentPower, $irradiance)
    {
        $total = $project->getTotalInverters();
        $working = $project->getGeneratingInverters();

        if ($currentPower < 4) {
            $working = 0;
        }

        return "$working/$total";
    }

    protected function getCommunicatingDevices($project)
    {
        $total = $project->getTotalDevices();
        $working = $project->getCommunicatingDevices();

        return "$working/$total";
    }

    protected function getLastCom($project)
    {
        // return $project->getSnapshotTime();
        return $project->getLatestTime();
    }
}
