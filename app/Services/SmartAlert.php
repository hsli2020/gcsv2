<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

use App\Models\User;
use App\Models\Project;
use App\Mail\SmartAlertMail;

class SmartAlert
{
    protected $alerts = [];

    public static function make()
    {
        return new self();
    }

    public function scan()
    {
        echo "Smart Alert is running ...\n";

        $this->alerts = [];

        $this->checkNoData();
        $this->checkLowEnergy();
       #$this->checkInverterStatus();
       #$this->checkErrorCode();

       #$this->checkFault();
       #$this->checkOverHeat();
       #$this->checkEnvkits();
       #$this->checkGenMeters();
       #$this->checkCombiners();

        if ($this->alerts) {
            echo count($this->alerts), " Alerts\n";
            $this->saveAlerts();
            $this->sendAlerts();
        }
    }

    protected function checkNoData()
    {
        $alertType = 'NO-DATA';

        $rows = DB::select("SELECT * FROM latest_data");

        $now = time();
        foreach ($rows as $data) {
            if ($this->alertTriggered($data->project_id, $alertType)) {
                continue;
            }
            $time = strtotime($data->time); // UTC to LocalTime
            if ($time > 0 && $now - $time >= 35*60) {
                //$this->log($data['devtype']. ' '. $data['devcode']. ' of '. $data['project_name']. ': '. $alertType);
                $this->alerts[] = [
                    'time'         => date('Y-m-d H:i:s'),
                    'project_id'   => $data->project_id,
                    'project_name' => $data->project_name,
                    'devtype'      => $data->devtype,
                    'devcode'      => $data->devcode,
                    'alert'        => $alertType,
                    'message'      => 'No data received over 30 minutes',
                ];
            }
        }
    }

    protected function checkLowEnergy()
    {
        $alertType = 'LOW-ENERGY';

        $now = date('Hi');
        if ($now < 830 || $now > 1830) {
            return;
        }

        $projects = Project::all();

        foreach ($projects as $project) {
            if ($project->id == 49) {
                // No devices for #49, only camera
                continue;
            }

            if ($this->alertTriggered($project->id, $alertType)) {
                continue;
            }

            $irr = $project->getLatestIRR();
            $kw = $project->getLatestKW();

            if ($irr > 100 && $kw < 6) {
                //$this->log($project->name. ': '. $alertType);
                $this->alerts[] = [
                    'time'         => date('Y-m-d H:i:s'),
                    'project_id'   => $project->id,
                    'project_name' => $project->name,
                    'devtype'      => '', // $data['devtype'],
                    'devcode'      => '', // $data['devcode'],
                    'alert'        => $alertType,
                    'message'      => 'Low energy while irradiance is great than 100',
                ];
            }
        }
    }

    protected function checkInverterStatus()
    {
        $alertType = 'INVERTER-BAD-STATUS';

        $rows = DB::select("SELECT * FROM latest_data");

        foreach ($rows as $row) {
            if ($this->alertTriggered($row['project_id'], $alertType)) {
                continue;
            }

            if ($row['devtype'] != 'Inverter') {
                continue;
            }

            $project = $this->projectService->get($row['project_id']);

            $devcode = $row['devcode'];
            $device = $project->devices[$devcode];

            $data = json_decode($row['data'], true);

            $badStatus = false;

            switch ($device->model) {
            case 'SMA':
                if ($data['status'] != 309) {
                    $badStatus = true;
                }
                break;

            case 'PVP':
                if ($data['status'] != 21) {
                    $badStatus = true;
                }
                break;

            case 'FRONIUS':
                if ($data['status'] != 4) {
                    $badStatus = true;
                }
                break;

            default:
                break;
            }

            if ($badStatus) {
                //$this->log("$device: $alertType (". $data['status']. ")");
                /*
                $this->alerts[] = [
                    'time'         => date('Y-m-d H:i:s'),
                    'project_id'   => $row['project_id'],
                    'project_name' => $row['project_name'],
                    'devtype'      => $row['devtype'],
                    'devcode'      => $row['devcode'],
                    'alert'        => $alertType,
                    'message'      => 'Inverter in Bad Status',
                ];
                */
            }
        }
    }

    protected function checkErrorCode()
    {
        $alertType = 'ERROR-NOT-ZERO';

        $rows = DB::select("SELECT * FROM latest_data");

        foreach ($rows as $row) {
            if ($this->alertTriggered($row['project_id'], $alertType)) {
                continue;
            }

            $data = json_decode($row['data'], true);
            $error = $data['error'];

            if ($error != 0) {
                //$this->log($data['devtype']. ' '. $data['devcode']. ' of '. $data['project_name']. ': '. $alertType);
                $this->alerts[] = [
                    'time'         => date('Y-m-d H:i:s'),
                    'project_id'   => $row['project_id'],
                    'project_name' => $row['project_name'],
                    'devtype'      => $row['devtype'],
                    'devcode'      => $row['devcode'],
                    'alert'        => $alertType,
                    'message'      => 'Error is not zero',
                ];
            }
        }
    }

    protected function checkCombiners()
    {
        $alertType = 'COMBINER-ALERTS';

        $inverters = DB::select("SELECT * FROM inverter_details");

        foreach ($inverters as $inverter) {
            $projectId = $inverter['project_id'];
            $inverterNum = $inverter['inverter_number'];

            $combiners = $this->projectService->loadCombinerDetails($projectId, $inverterNum);
            foreach ($combiners as $combiner) {
                $baseline = $combiner['baseline'];
                $cbname = $combiner['name'];
                $perf = $combiner['perf'];

                if ($this->combinerAlertTriggered($projectId, $cbname)) {
                    continue;
                }

                if ($perf > 0 && $perf < $baseline*0.9) {
                    $this->alerts[] = [
                        'time'         => date('Y-m-d H:i:s'),
                        'project_id'   => $combiner['project_id'],
                        'project_name' => $combiner['project_name'],
                        'devtype'      => 'Combiner',
                        'devcode'      => $combiner['name'],
                        'alert'        => $alertType,
                        'message'      => 'Combiner Low Performance: '. $combiner['inv_name'].'/'.$combiner['name'],
                    ];
                }
            }
        }
    }

    protected function combinerAlertTriggered($projectId, $devcode)
    {
        $alertType = 'COMBINER-ALERTS';
        $today = date('Y-m-d');
        $sql = "SELECT * FROM smart_alert_log
                 WHERE project_id=$projectId
                   AND alert='$alertType'
                   AND devtype='Combiner'
                   AND devcode='$devcode'
                   AND date(time)='$today'";
        $result = DB::select($sql);
        return $result;
    }

    protected function alertTriggered($projectId, $alertType)
    {
        $today = date('Y-m-d');
        $sql = "SELECT * FROM smart_alert_log WHERE project_id=$projectId AND alert='$alertType' AND date(time)='$today'";
        $result = DB::select($sql);
        return $result;
    }

    protected function getUserSpecificAlerts($user)
    {
        if (!$user) {
            return $this->alerts;
        }

        $alerts = [];

        $projects = $this->userService->getUserProjects($user['id']);

        foreach ($this->alerts as $alert) {
            if (in_array($alert['project_id'], $projects)) {
                $alerts[] = $alert;
            }
        }

        return $alerts;
    }

    protected function saveAlerts()
    {
        // save to database
        foreach ($this->alerts as $alert) {
            try {
                DB::table('smart_alert_log')->insert([
                    'time'         => $alert['time'],
                    'project_id'   => $alert['project_id'],
                    'project_name' => $alert['project_name'],
                    'devtype'      => $alert['devtype'],
                    'devcode'      => $alert['devcode'],
                    'alert'        => $alert['alert'],
                    'message'      => $alert['message'],
                ]);
            } catch (\Exception $e) {
                echo $e->getMessage(), EOL;
            }
        }
    }

    protected function sendAlerts()
    {
        if (gethostname() == 'GCS-AWS-New') {
            return;
        }

        $users = User::with('settings')->get();

        foreach ($users as $user) {
            if ($user->settings?->smart_alert == 0) {
                continue;
            }

            if (!str_contains($user->email, '@')) {
                continue;
            }

            $alerts = $this->alerts; //$this->getUserSpecificAlerts($user);
            if (empty($alerts)) {
                continue;
            }

            $this->sendEmail($user->email, $alerts);
        }
    }

    public function loadAlerts($startDate, $endDate)
    {
        $wheres = [];
        $where  = '';

        $wheres[] = "DATE(time)>='$startDate'";
        $wheres[] = "DATE(time)<='$endDate'";

        if ($wheres) {
            $where = 'WHERE '. implode(' AND ', $wheres);
        }

        $sql = "SELECT * FROM smart_alert_log $where ORDER BY id DESC";
        $rows = DB::select($sql);

        // Index alerts by Project-ID
        $alerts = [];
        foreach ($rows as $row) {
            $projectId = $row->project_id;
            $alerts[$projectId][] = $row;
        }

        // Attach alerts to Project
        $projects = Project::all();
        foreach ($projects as &$project) {
            $projectId = $project->id;

            $project->alerts = [];

            if (isset($alerts[$projectId])) {
                $project->alerts = $alerts[$projectId];
            }

            $project->totalAlerts = count($project->alerts);

            $project->lastAlertTime = '';
            if (count($project->alerts) > 0) {
                $project->lastAlertTime = $project->alerts[0]->time;
            }

            $project->envkitAlerts = 0;
            $project->inverterAlerts = 0;
            $project->genmeterAlerts = 0;
            $project->combinerAlerts = 0;

            foreach($project->alerts as $alert) {
                if ($alert->devtype == 'EnvKit') {
                    $project->envkitAlerts += 1;
                }
                if ($alert->devtype == 'Inverter') {
                    $project->inverterAlerts += 1;
                }
                if ($alert->devtype == 'GenMeter') {
                    $project->genmeterAlerts += 1;
                }
                if ($alert->devtype == 'Combiner') {
                    $project->combinerAlerts += 1;
                }
            }
        }

        return $projects;
    }

    protected function getSubject($alerts)
    {
        $alert = $alerts[0];

        $lines = [];
        $lines[] = 'Smart Alert:';

        $lines[] = $alert['project_name'];
        if ($alert['devtype']) {
            $lines[] = $alert['devtype'];
        }

        $type = $alert['alert'];
        $types = [
            'NO-DATA'    => 'No Data',
            'LOW-ENERGY' => 'Inverter is OFFLINE',
            'ERROR-NOT-ZERO' => 'Something is wrong, please check',
        ];

        if (isset($types[$type])) {
            $lines[] = $types[$type];
        }

        return implode(' ', $lines);
    }

    protected function sendEmail($recepient, $alerts)
    {
        $subject = $this->getSubject($alerts);

        try {
            Mail::to($recepient)->send(new SmartAlertMail($subject, $alerts));
            $this->log("Smart Alert sent to $recepient.");
        } catch (\Exception $e) {
            $this->log("Mailer Error: " . $e->getMessage());
        }
    }

    protected function log($str)
    {
        $today = date('Y-m-d');
        $filename = storage_path("logs/alert-$today.log");
        $str = date('Y-m-d H:i:s ') . $str . "\n";

        echo $str;
        error_log($str, 3, $filename);
    }
}
