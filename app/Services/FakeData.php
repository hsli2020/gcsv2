<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

use App\Models\Project;

class FakeData
{
    public static function make()
    {
        return new self();
    }

    public function forInverter()
    {
        $fmt = "INSERT INTO %s (time, error, low_alarm, high_alarm, kw, status, fault_code, vln_a, vln_b, vln_c)
                SELECT time, error, low_alarm, high_alarm, GREATEST(0, kva-%d), 0, 0, vln_a, vln_b, vln_c
                FROM %s ORDER BY time DESC LIMIT 10";

        $projects = Project::all();

        $map = DB::select("SELECT * FROM fake_inverter");
        foreach ($map as $info) {
            $projectId = $info['project_id'];
            $inverterCode = $info['inverter']; // mb-f01
            $genMeterCode = $info['genmeter']; // mb-011

            $project = $projects[$projectId];

            $offset = $project->offset;
            $devices = $project->devices;

            $fakeInverter = $devices[$inverterCode];
            $genMeter = $devices[$genMeterCode];

            $genMeterTable = $genMeter->getDeviceTable();
            $fakeInverterTable = $fakeInverter->getDeviceTable();

            echo 'Generating data for ', $fakeInverter, EOL;

            $sql = sprintf($fmt, $fakeInverterTable, $offset, $genMeterTable);
            DB::statement($sql);

            $this->latestData($projectId, $inverterCode, $genMeterCode, $offset);
        }
    }

    public function latestData($projectId, $inverterCode, $genMeterCode, $offset)
    {
        $row = DB::select("SELECT * FROM latest_data WHERE project_id=$projectId AND devcode='$genMeterCode'");
        if ($row) {
            $name = $row['project_name'];
            $time = $row['time'];
            $devtype = 'Inverter';
            $devcode = $inverterCode;
            $data = json_decode($row['data'], true);
            /**
             * `time`
             * `error`
             * `low_alarm`
             * `high_alarm`
             * `kva`
             * `kwh_del`
             * `kwh_rec`
             * `vln_a`
             * `vln_b`
             * `vln_c`
             */
            $data['status'] = 0;
            $data['fault_code'] = 0;
            $data['kw'] = max(0, $data['kva'] - $offset);

            unset($data['kva']);
            unset($data['kwh_del']);
            unset($data['kwh_rec']);

            $json = json_encode($data);

            $sql = "REPLACE INTO latest_data SET"
                 . " project_id = $projectId,"
                 . " project_name = '$name',"
                 . " time = '$time',"
                 . " devtype = '$devtype',"
                 . " devcode = '$devcode',"
                 . " data = '$json'";

            DB::statement($sql);
        }
    }

    public function forEnvkit()
    {
        $sql = "INSERT IGNORE INTO p36_mb_x71_envkit
                SELECT * FROM p35_mb_071_envkit WHERE time>(SELECT MAX(time) FROM p36_mb_x71_envkit)";
        DB::statement($sql);

        // latest data
        $sql = "SELECT * FROM p35_mb_071_envkit WHERE time=(SELECT MAX(time) FROM p36_mb_x71_envkit)";
        $row = DB::select($sql);

        $projectId = 36;
        $name = '400 Glen Hill';
        $time = $row['time'];
        $devtype = 'EnvKit';
        $devcode = 'mb-x71';
        $json = json_encode($row);

        $sql = "REPLACE INTO latest_data SET"
             . " project_id = $projectId,"
             . " project_name = '$name',"
             . " time = '$time',"
             . " devtype = '$devtype',"
             . " devcode = '$devcode',"
             . " data = '$json'";

        DB::statement($sql);
    }
}
