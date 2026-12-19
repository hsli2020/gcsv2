<?php

namespace App\System;

use Illuminate\Support\Facades\DB;

abstract class Device
{
    protected $project;    // App\Models\Project
    protected $type;       // inverter|envkit|genmeter|combiner
    protected $code;       // mb-011
    protected $table;      // p23_mb_011_inverter
    protected $name;       // Inverter 1
    protected $model;      //
    protected $reference;  //

    public function __construct($project, $info)
    {
        $this->project   = $project;

        $this->type      = $info['type'];
        $this->code      = $info['devcode'];
        $this->table     = $info['table'];
        $this->name      = $info['name'];
        $this->model     = $info['model'];
        $this->reference = $info['reference'];
    }

    public function __toString()   { return $this->getDeviceTable(); }

    public function getProject()   { return $this->project; }
    public function getType()      { return $this->type; }
    public function getCode()      { return $this->code; }
    public function getTable()     { return $this->table; }
    public function getName()      { return $this->name; }
    public function getModel()     { return $this->model; }
    public function getReference() { return $this->reference; }

    // p23_mb_011_inverter
    public function getDeviceTable()
    {
       #return $this->table; // same as
        return 'p'.$this->project->id.'_'.
               str_replace('-', '_', $this->code).'_'.
               strtolower($this->type);
    }

    public function getTableColumns()
    {
        $table = $this->getTable();
        $columns = DB::select("DESC $table");
        return array_column($columns, 'Field');
    }

    public function __get($prop)
    {
        if (isset($this->$prop)) {
            return $this->$prop;
        }

        return null;
    }

    public function getLatestData()
    {
        $projectId = $this->project->id;
        $devcode   = $this->code;

        $result = DB::table('latest_data ')
            ->where('project_id', $projectId)
            ->where('devcode', $devcode)
            ->first();

        return json_decode($result->data, true);
    }

    public function loadData($cnt)
    {
        $table = $this->getDeviceTable();
        $result = DB::table($table)
            ->orderBy('time', 'DESC')
            ->limit($cnt)\
            ->get();
        return $result;
    }

    public function getLatestTime()
    {
        $data = $this->getLatestData();
        return toLocaltime($data['time']);
    }

    public function getSnapshotData()
    {
        return $this->getLatestData();
    }

    public function getSnapshotTime()
    {
        return $this->getLatestTime();
    }

    public function export($interval, $start, $end)
    {
        // nothing to do here
    }
}
