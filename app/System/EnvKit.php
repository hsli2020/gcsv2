<?php

namespace App\System;

use Illuminate\Support\Facades\DB;

class EnvKit extends Device
{
    public function getIRR($period)
    {
        $table = $this->getDeviceTable();

        list($start, $end) = getPeriod($period);

        $result = DB::table($table)
            ->selectRaw('SUM(IRR) AS irr')
            ->where('time', '>=', $start)
            ->where('time', '<', $end)
            ->where('irr', '>', 0)
            ->where('error', '=', 0)
            ->first();

        if ($result) {
            return $result->irr;
           #return $result['irr'] / 60.0 / 1000.0;
        }

        return 0;
    }

    public function getAvgIRR($period)
    {
        $table = $this->getDeviceTable();

        list($start, $end) = getPeriod($period);

        $result = DB::table($table)
            ->selectRaw('AVG(IRR) AS irr')
            ->where('time', '>=', $start)
            ->where('time', '<', $end)
            ->where('irr', '>', 0)
            ->where('error', '=', 0)
            ->first();

        if ($result) {
            return $result->irr;
           #return $result['irr'] / 60.0 / 1000.0;
        }

        return 0;
    }

    public function getLatestIRR()
    {
        $data = $this->getLatestData();
        if ($data) {
            return $data['irr'];
        }
        return false;
    }

    public function getSnapshotIRR()
    {
        $data = $this->getSnapshotData();
        return $data['irr'];
    }

    public function getSnapshotOAT()
    {
        $data = $this->getSnapshotData();
        return $data['oat'];
    }

    public function getOAT($period)
    {
        $table = $this->getDeviceTable();

        list($start, $end) = getPeriod($period);

        $result = DB::table($table)
            ->selectRaw('AVG(OAT) AS tmp')
            ->where('time', '>=', $start)
            ->where('time', '<', $end)
            ->where('error', '=', 0)
            ->first();

        if ($result) {
            return round($result->tmp, 2);
        }

        return 0;
    }

    public function getTMP($period)
    {
        $table = $this->getDeviceTable();

        list($start, $end) = getPeriod($period);

        $result = DB::table($table)
            ->selectRaw('AVG(PANELT) AS tmp')
            ->where('time', '>=', $start)
            ->where('time', '<', $end)
            ->where('error', '=', 0)
            ->first();

        if ($result) {
            return round($result->tmp, 2);
        }

        return 0;
    }

    public function getChartData($date1, $date2, $interval)
    {
        $table = $this->getDeviceTable();

        $start = $date1 . ' 00:00:00';
        $end   = $date2 . ' 23:59:59';
        $secs  = $interval * 60;

        $sql = "SELECT time,
                       ROUND(AVG(IRR)) AS irr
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
            $values[$time] = [ $time*1000, max(0, intval($e['irr'])) ];
        };

        return $values;
    }

    // same as getTMP for now
    public function getAvgTMP($period)
    {
        $table = $this->getDeviceTable();

        list($start, $end) = getPeriod($period);

        $result = DB::table($table)
            ->selectRaw('AVG(PANELT) AS tmp')
            ->where('time', '>=', $start)
            ->where('time', '<', $end)
            ->where('error', '=', 0)
            ->first();

        if ($result) {
            return round($result->tmp, 2);
        }

        return 0;
    }

    // same as getOAT() for now
    public function getAvgOAT($period)
    {
        $table = $this->getDeviceTable();

        list($start, $end) = getPeriod($period);

        $result = DB::table($table)
            ->selectRaw('AVG(OAT) AS tmp')
            ->where('time', '>=', $start)
            ->where('time', '<', $end)
            ->where('error', '=', 0)
            ->first();

        if ($result) {
            return round($result->tmp, 2);
        }

        return 0;
    }

    public function export($interval, $start, $end)
    {
        $table = $this->getDeviceTable();

        $fmt = ($interval == 24*60) ? '%Y-%m-%d' : '%Y-%m-%d %H:%i';

        $sql = "SELECT DATE_FORMAT(CONVERT_TZ(time, 'UTC', 'EST'), '$fmt') AS time, oat, irr
            FROM $table WHERE time>='$start' AND time<'$end' AND error=0";

        if ($interval > 5) {
            $seconds = $interval*60; // convert to seconds
            $sql = "SELECT DATE_FORMAT(CONVERT_TZ(time, 'UTC', 'EST'), '$fmt') AS time,
                           ROUND(AVG(OAT))    AS oat,
                           ROUND(AVG(IRR))    AS irr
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
            $sql = "SELECT CONVERT_TZ(time, 'UTC', 'EST') AS time,
                           ROUND(AVG(IRR)) AS irr
                      FROM $table
                     WHERE time >= CONVERT_TZ('$startTime', 'EST', 'UTC') AND
                           time <  CONVERT_TZ('$endTime',   'EST', 'UTC') AND error=0
                     GROUP BY UNIX_TIMESTAMP(time) DIV $seconds";
            $data = $this->getDb()->fetchAll($sql);
            return array_column($data, 'irr', 'time');
        }
        return [];
    }
}
