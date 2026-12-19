<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

use App\Models\Project;

class Snapshot
{
    public static function make()
    {
        return new self();
    }

    // site=all|gm|rooftop
    public function load($sites = 'all')
    {
        /**
         * $empty = [
         *     'rows'  => [],
         *     'total' => [
         *         'current_power' => '',
         *         'project_size_ac' => '',
         *         'average_irradiance' => '',
         *         'performance' => '',
         *     ]
         * ];
         */

        $result = DB::table('snapshot')
            ->when($sites, function($query, $sites) {
                if (in_array($sites, ['gm', 'rooftop'])) {
                    $query->where('project_type', $sites);
                }
            })
            ->orderBy('project_type')
            ->get();

#       $user = auth()->user();

#       $userProjects = User::getUserProjects($user->id);

        $totalPower = 0;
        $totalProjectSizeAC = 0;
        $averageIrradiance = 0;

        $data = [];
        foreach ($result as $key => $val) {
            $projectId = $val->project_id;
#           if (!in_array($projectId, $userProjects)) {
#               continue; // current user doesn't have permission to the project
#           }

            $result[$key]->error = [];

            // check if GCPR is too low
            $gcpr = intval($val->GCPR);
            if ($gcpr >= 200) {
               #$result[$key]['error']['GCPR'] = 'WARN-3';
            }
            else if ($gcpr >= 90) {
                $result[$key]->error['GCPR'] = '';
            }
            else if ($gcpr >= 80) {
                $result[$key]->error['GCPR'] = 'WARN-1';
            }
            else if ($gcpr >= 65) {
                $result[$key]->error['GCPR'] = 'WARN-2';
            }
            else { // ($gcpr < 65)
                $result[$key]->error['GCPR'] = 'WARN-4';
            }

            // check if irradiance is too low
           #$result[$key]['error']['current_power'] = 1;
            $irr = 1000*$val->current_power / $val->project_size_ac;
            if ($irr > 100 && $val->irradiance < ($irr/2)) {
                $result[$key]->error['irradiance'] = 'WARN-3';
            }

            // check if current_power is too low
           #if ($val['current_power'] < 2 && $val['irradiance'] >= 100) {
           #    $result[$key]['error']['inverters_generating'] = 'red';
           #} else if ($val['current_power'] < 4) {
           #    list($a, $b) = explode('/', $val['inverters_generating']);
           #    $result[$key]['inverters_generating'] = "0/$b";
           #}

            // highlight inverters_generating if something is wrong
            if ($val->current_power < 4) {
                list($a, $b) = explode('/', $val->inverters_generating);
                $result[$key]->inverters_generating = "0/$b";
            }
            list($a, $b) = explode('/', $val->inverters_generating);
            if ($a < $b) {
                $result[$key]->error['inverters_generating'] = 'WARN-4';
            }

            // highlight devices_communicating if something is wrong
            list($a, $b) = explode('/', $val->devices_communicating);
            if ($a < $b) {
                $result[$key]->error['devices_communicating'] = 'WARN-4';
            }

            $totalPower         += $val->current_power;
            $totalProjectSizeAC += $val->project_size_ac;
            $averageIrradiance  += $val->irradiance;

            $result[$key]->project_size_ac = number_format($val->project_size_ac);
            $result[$key]->current_power   = number_format($val->current_power);

           #$result[$key]->error['last_com'] = 1;
           #$result[$key]->error['Avg_Irradiance_POA'] = 1;
           #$result[$key]->error['Avg_Module_Temp'] = 1;
           #$result[$key]->error['Measured_Energy'] = 1;

            // Get camera link
            $project = Project::find($projectId);
            if (isset($project->cameraLink)) {
                $result[$key]->camera_link = $project->cameraLink;
            }

            $data[$key] = $result[$key];
        }

        $total['current_power']      = number_format($totalPower);
        $total['project_size_ac']    = number_format($totalProjectSizeAC);
        $total['average_irradiance'] = number_format($averageIrradiance/count($result));
        $total['performance']        = number_format($totalPower / $totalProjectSizeAC * 100);

        return [ 'rows' => $data, 'total' => $total ];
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

            $GCPR                 = $this->getGCPR($project);
            $currentPower         = $this->getCurrentPower($project);
            $irradiance           = $this->getIrradiance($project);
            $temperature          = $this->getTemperature($project);
            $invertersGenerating  = $this->getGeneratingInverters($project, $currentPower, $irradiance);
            $devicesCommunicating = $this->getCommunicatingDevices($project);
            $lastCom              = $this->getLastCom($project);

            $sql = "REPLACE INTO snapshot SET"
                 . " project_id = $id,"
                 . " project_name = '$name',"
                 . " project_size_ac = '$sizeAC',"
                 . " project_type = '$type',"
                 . " GCPR = '$GCPR',"
                 . " current_power = '$currentPower',"
                 . " irradiance = '$irradiance',"
                 . " temperature = '$temperature',"
                 . " inverters_generating = '$invertersGenerating',"
                 . " devices_communicating = '$devicesCommunicating',"
                 . " camera = '$camera',"
                 . " last_com = '$lastCom'";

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
        //return $project->getSnapshotTime();
        return $project->getLatestTime();
    }
}
