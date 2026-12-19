<?php

namespace App\System;

use Illuminate\Support\Facades\DB;

class GenMeter extends Device
{
    public function getKWH($period, $f = 'rec')
    {
        $column = "kwh_$f";

        list($start, $end) = getPeriod($period);

        $result = DB::table($this->table)
            ->selectRaw("$column AS kwh")
            ->where('time', '>=', $start)
            ->where('time', '<', $end)
            ->where('error', '=', 0)
            ->orderBy('time', 'ASC') // !
            ->first();

        $first = $result->kwh;

        $result = DB::table($this->table)
            ->selectRaw("$column AS kwh")
            ->where('time', '>=', $start)
            ->where('time', '<', $end)
            ->where('error', '=', 0)
            ->orderBy('time', 'DESC') // !
            ->first();

        $last = $result->kwh;

        $val = $last - $first;

        // Alfred & Bruining kwh_del reset after reach 100,000,000
        if ($val < -50000000) {
            $val += 100000000;
        } else if ($val < -5000000) {
            // Norfolk kwh_del reset after reach 10,000,000
            $val += 10000000;
        }

        return $val;
    }

    public function getPowerSum($period, $col = 'kva')
    {
        $table = $this->getDeviceTable();
        list($start, $end) = getPeriod($period);

        $column = "kva";

        $sql = "
            SELECT vdate, SUM(avgkwh) AS vpower FROM (
                SELECT DATE(time) AS vdate, HOUR(time) as vhour, AVG($column) AS avgkwh
                  FROM $table
                 WHERE time>='$start' AND time<'$end' AND error=0
                 GROUP BY DATE(time), HOUR(time)
            ) hr
         -- GROUP BY vdate
        ";

        $result = $this->getDb()->fetchOne($sql);
        return $result['vpower'];
    }

    public function getKVA($period)
    {
        list($start, $end) = getPeriod($period);

        $result = DB::table($this->table)
            ->selectRaw('SUM(kva) AS kva')
            ->where('time', '>=', $start)
            ->where('time', '<', $end)
            ->where('error', '=', 0)
            ->first();

        if ($result) {
            return $result->kva;
        }

        return 0;
    }

    public function getAvgKVA($period)
    {
        list($start, $end) = getPeriod($period);

        $result = DB::table($this->table)
            ->selectRaw('AVG(kva) AS kva')
            ->where('time', '>=', $start)
            ->where('time', '<', $end)
            ->where('error', '=', 0)
            ->first();

        if ($result) {
            return $result->kva;
        }

        return 0;
    }

    public function getLatestKVA()
    {
        $data = $this->getLatestData();
        if ($data) {
            return $data['kva'];
        }
        return false;
    }

    public function getSnapshotKVA()
    {
        return $this->getLatestKVA();
    }

    public function getChartData($date1, $date2, $interval)
    {
        $table = $this->getDeviceTable();

        $start = $date1 . ' 00:00:00';
        $end   = $date2 . ' 23:59:59';
        $secs  = $interval * 60;

        $sql = "SELECT time,
                       ROUND(AVG(KVA)) AS kva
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
            $values[$time] = [ $time*1000, intval($e['kva']) ];
        };

        return $values;
    }

    public function export($interval, $start, $end)
    {
        $table = $this->getDeviceTable();

        $fmt = ($interval == 24*60) ? '%Y-%m-%d' : '%Y-%m-%d %H:%i';

        $sql = "SELECT DATE_FORMAT(CONVERT_TZ(time, 'UTC', 'EST'), '$fmt') AS time, kva
            FROM $table WHERE time>='$start' AND time<'$end' AND error=0";

        if ($interval > 5) {
            $kva = "ROUND(AVG(kva)) AS kva";
            if ($interval > 60) { // daily
                $kva = "ROUND(SUM(kva)/12) AS kva";
            }
            $seconds = $interval*60; // convert to seconds
            $sql = "SELECT DATE_FORMAT(CONVERT_TZ(time, 'UTC', 'EST'), '$fmt') AS time,
                           $kva
                      FROM $table
                     WHERE time>='$start' AND time<'$end' AND error=0
                     GROUP BY UNIX_TIMESTAMP(time) DIV $seconds";
        }

        $data = $this->getDb()->fetchAll($sql);
        return array_column($data, null, 'time');
    }

    public function getDataToCompare($startTime, $endTime, $interval, $col)
    {
        $table = $this->getDeviceTable();

        if ($interval > 0) {
            $seconds = $interval*60; // convert to seconds
            $sql = "SELECT CONVERT_TZ(time, 'UTC', 'EST') AS time,
                           ROUND(AVG($col)) AS kwh
                      FROM $table
                     WHERE time >= CONVERT_TZ('$startTime', 'EST', 'UTC') AND
                           time <  CONVERT_TZ('$endTime',   'EST', 'UTC') AND error=0
                     GROUP BY UNIX_TIMESTAMP(time) DIV $seconds";
            $data = $this->getDb()->fetchAll($sql);
            return array_column($data, 'kwh', 'time');
        }

        return [];
    }
}
