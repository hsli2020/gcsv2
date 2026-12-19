<?php

namespace App\System;

use Illuminate\Support\Facades\DB;

class Inverter extends Device
{
    public $inverterNumber;  // 1,2,3
    public $inverterLabel;   // "Inverter 1"
    public $inverterName;    // INV01A
    public $inverterIp;      // 192.168.0.XXX
    public $inverterFile;    // mb-060
    public $recombinerIp;    // 192.168.XXX
    public $recombinerFile;  // mb-160
    public $ihouseNumber;    // 1,2,3

    public function __construct($project, $info)
    {
        parent::__construct($project, $info);

        $this->inverterNumber = $info['inverter_number'];
        $this->inverterLabel = $info['inverter_label'] ?? $info['name'];
        $this->inverterName = $info['inverter_name'];
        $this->inverterIp = $info['inverter_ip'];
        $this->inverterFile = $info['inverter_file'];
        $this->recombinerIp = $info['recombiner_ip'];
        $this->recombinerFile = $info['recombiner_file'];
        $this->ihouseNumber = $info['ihouse_number'];
    }

    // Copy from Combiner::load(), move to Device::load()?
    public function load($limit = 100)
    {
        return DB::table($this->table)
            ->orderBy('time', 'DESC')
            ->limit($limit)
            ->get();
    }

    public function getCombiner()
    {
        return $this->reference;
    }

    public function getKW($period)
    {
        $column = $this->getColumnKW();

        list($start, $end) = getPeriod($period);

        $result = DB::table($this->table)
            ->selectRaw("SUM($column) AS kw")
            ->where('time', '>=', $start)
            ->where('time', '<', $end)
            ->where($column, '>', 0)
            ->where('error', '=', 0)
            ->first();

        if ($result) {
            return $result->kw;
           #return $result['kw'] / 60.0; // to kwH
        }

        return 0;
    }

    public function getAvgKW($period)
    {
        $column = $this->getColumnKW();

        list($start, $end) = getPeriod($period);

        $result = DB::table($this->table)
            ->selectRaw("AVG($column) AS kw")
            ->where('time', '>=', $start)
            ->where('time', '<', $end)
            ->where($column, '>', 0)
            ->where('error', '=', 0)
            ->first();

        if ($result) {
            return $result->kw;
           #return $result['kw'] / 60.0; // to kwH
        }

        return 0;
    }

    public function getLatestKW()
    {
        $data = $this->getLatestData();
        if ($data) {
            if (isset($data['kw'])) {
                return $data['kw'];
            }
            if (isset($data['line_kw'])) {
                return $data['line_kw'];
            }
        }
        return 0;
    }

    public function getSnapshotKW()
    {
        return $this->getLatestKW();
    }

    public function export($interval, $start, $end)
    {
        $table = $this->getDeviceTable();

        $kwcol = $this->getColumnKW();

        $fmt = ($interval == 24*60) ? '%Y-%m-%d' : '%Y-%m-%d %H:%i';

        $sql = "SELECT DATE_FORMAT(CONVERT_TZ(time, 'UTC', 'EST'), '$fmt') AS time,
                       $kwcol AS kw
                  FROM $table
                 WHERE time>='$start' AND time<'$end' AND error=0";

        if ($interval > 5) {
            $seconds = $interval*60; // convert to seconds

            $kw = "ROUND(AVG($kwcol)) AS kw";
            if ($interval > 60) { // daily
                $kw = "ROUND(SUM($kwcol)/12) AS kw";
            }

            $sql = "SELECT DATE_FORMAT(CONVERT_TZ(time, 'UTC', 'EST'), '$fmt') AS time,
                           $kw
                      FROM $table
                     WHERE time>='$start' AND time<'$end' AND error=0
                     GROUP BY UNIX_TIMESTAMP(time) DIV $seconds";
        }

        $data = $this->getDb()->fetchAll($sql);
        return array_column($data, null, 'time');
    }

    public function getDataToCompare($startTime, $endTime, $interval)
    {
        $table = $this->getDeviceTable();

        if ($interval > 0) {
            $seconds = $interval*60; // convert to seconds
            $column = $this->getColumnKW();
            $sql = "SELECT CONVERT_TZ(time, 'UTC', 'EST') AS time,
                           ROUND(AVG($column)) AS kw
                      FROM $table
                     WHERE time >= CONVERT_TZ('$startTime', 'EST', 'UTC') AND
                           time <  CONVERT_TZ('$endTime',   'EST', 'UTC') AND error=0
                     GROUP BY UNIX_TIMESTAMP(time) DIV $seconds";
            $data = $this->getDb()->fetchAll($sql);
            return array_column($data, 'kw', 'time');
        }

        return [];
    }

    public function getChartData($date1, $date2, $interval)
    {
        $table = $this->getDeviceTable();

        $start = $date1 . ' 00:00:00';
        $end   = $date2 . ' 23:59:59';
        $secs  = $interval * 60;

        $column = $this->getColumnKW();
        $sql = "SELECT time,
                       ROUND(SUM($column)) AS kw
                  FROM $table
                 WHERE time >= CONVERT_TZ('$start', 'EST', 'UTC') AND
                       time <= CONVERT_TZ('$end',   'EST', 'UTC') AND error=0
                 GROUP BY UNIX_TIMESTAMP(time) DIV $secs";

        $result = $this->getDb()->fetchAll($sql);

        // utc time to local time
        $values = [];
        foreach ($result as $e) {
            $time = strtotime($e['time'].' UTC') + date('Z');
            $time -= $time%60; // floor to minute (no seconds)
           #$values[$time] = [ $time*1000, intval($e['kw']) ];
            $values[$time] = [ $time*1000, max(0, intval($e['kw'])) ];
        };

        return $values;
    }

    protected function getColumnKW()
    {
        $column = 'kw';

       #$column = ($this->model == 'SERIAL') ?  'line_kw' : 'kw';
       #$column = ($projectId == 2) ? 'line_kw' : 'kw';

        if (in_array($this->project->id, [51, 52, 53, 54, 55, 56, 57, 58, 59, 60, 61, 62, 63, 64, 65]) || $this->model == 'SERIAL') {
            $column = 'line_kw';
        }

        return $column;
    }
}
