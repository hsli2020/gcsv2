<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Database\QueryException;

use App\Models\Project;

class DataImport
{
    public static function make()
    {
        return new self();
    }

    public function import()
    {
        // $columns = Schema::getColumns('users');

        $this->log('Start importing');

        $projects = Project::with('devices')->where('active', 1)->get();

        $ftpRoot = "c:/laragon/www/gcsv2/storage/data/"; // config('gcs.data_dir') config('gcs.ftp_root')

        $fileCount = 0;
        foreach ($projects as $project) {
            echo $project->name, PHP_EOL;

            $dir = $ftpRoot . $project->ftpdir;
            foreach (glob($dir . '/*.csv') as $filename) {
                echo "\t", $filename, PHP_EOL;

                // wait until the file is completely uploaded
               #while (time() - filemtime($filename) < 10) {
               #    sleep(1);
               #}

                $fileCount++;

                $this->importFile($filename, $project);
#OK             $this->backupFile($filename, $dir);
            }

            if ($project->cbdir) {
                $cbdir = $ftpRoot . $project->cbdir;
                $this->importCombiners($project, $cbdir);
            }
        }

        $this->log("Importing completed, $fileCount file(s) imported.\n");
    }

    protected function backupFile($filename, $ftpdir)
    {
        $backupDir = "c:/laragon/www/gcsv2/storage/backup/"; // config('gcs.backup_dir')

        // move file to BACKUP folder, even it's not imported
        $dir = $backupDir . basename($ftpdir);
        if (!file_exists($dir) && !is_dir($dir)) {
            mkdir($dir);
        }

        $newfile = $dir . '/' . basename($filename);
        if (filesize($filename) > 0) {
            rename($filename, $newfile);
        }
    }

    protected function importFile($filename, $project)
    {
        // filename: c:\FTP-Backup\125Bermondsey_001EC6053434\mb-001.57BEE4B7_1.log.csv
        $dev = substr(basename($filename), 0, 6); // mb-001

        $device = $project->devices->where('devcode', $dev)->first();

        if (!$device) {
            $this->log("Device not found for file: $filename");
            return;
        }

        $colmap = $device->colmap;

        if (($handle = fopen($filename, "r")) !== FALSE) {
            $latest = [];

            fgetcsv($handle); // skip first line

            while (($fields = fgetcsv($handle)) !== FALSE) {
                $data = [];

                // Convert empty string to zero (Avoid a lot of MySQL warnings)
                $fields = array_map(function($v) { return $v == '' ? 0 : $v; }, $fields);

                foreach ($colmap as $name => $pos) {
                    $data[$name] = $fields[$pos];
                }

                $this->insertIntoDeviceTable($device, $data);

                $latest = $data; // $fields
            }
            fclose($handle);

            $this->saveLatestData($project, $device, $latest);
        }
    }

    protected function insertIntoDeviceTable($device, $data)
    {
        try {
            $table = $device->table;
            DB::table($table)->insert($data);
        } catch (UniqueConstraintViolationException $e) {
            //$this->log($e->getMessage());
        } catch (QueryException $e) {
            $this->log($e->getMessage());
        }
    }

    protected function saveLatestData($project, $device, $data)
    {
        if (empty($data)) {
            return;
        }

        DB::table('latest_data')->upsert(
            [
                [
                    "project_id"   => $project->id,
                    "project_name" => $project->name,
                    "time"         => $data['time_utc'],
                    "devtype"      => $device->type,
                    "devcode"      => $device->devcode,
                    "data"         => json_encode($data),
                ]
            ],
            ['project_id', 'devcode'],
            ['time', 'data'],
        );
    }

    protected function fixValues($project, $dev, $data)
    {
        $table = $project->devices[$dev]->getTable();

        // table_genmeter_ion
        $table_genmeter_ion = [
            'p26_mb_108_genmeter',
            'p27_mb_109_genmeter',
            'p29_mb_111_genmeter',
            'p30_mb_127_genmeter',
            'p31_mb_127_genmeter',
            'p35_mb_106_genmeter'
        ];

        if (in_array($table, $table_genmeter_ion)) {
            $data['vln_a'] = $data['vln_ave'];
            $data['vln_b'] = $data['vln_ave'];
            $data['vln_c'] = $data['vln_ave'];
        }

        // table_genmeter_ion_tcp
        $table_genmeter_ion_tcp = [
            'p28_mb_011_genmeter',
            'p32_mb_166_genmeter',
            'p33_mb_110_genmeter',
            'p34_mb_174_genmeter'
        ];

        if (in_array($table, $table_genmeter_ion_tcp)) {
            $data['vln_a'] = $data['vln'];
            $data['vln_b'] = $data['vln'];
            $data['vln_c'] = $data['vln'];
        }

        if ($project->id == 38 && $data['error'] = 139) {
            $data['error'] = 0;
        }

        if ($project->id == 39 && $data['error'] = 139) {
            $data['error'] = 0;
        }

        // p20inverters
        $p20inverters = [
            'p20_mb_001_inverter',
            'p20_mb_002_inverter',
            'p20_mb_003_inverter',
            'p20_mb_004_inverter'
        ];

        if (in_array($table, $p20inverters)) {
            $data['kw'] = floatval($data['kw']) / 1000.0;
        }

        return $data;
    }

    protected function importCombiners($project, $dir)
    {
        foreach (glob($dir . '/*.csv') as $filename) {
            echo "\t", $filename, PHP_EOL;

            // filename: c:\FTP-Backup\125Bermondsey_001EC6053434\mb-001.57BEE4B7_1.log.csv
            $dev = substr(basename($filename), 0, 6); // mb-001

            $device = $project->devices->where('devcode', $dev)->first();

            if (!$device) {
               #$this->log("Invalid Filename: $filename");
                continue;
            }

            #$columns = [ 'time', 'error', 'low_alarm', 'high_alarm',
            #    'CB_1',  'CB_2',  'CB_3',  'CB_4',  'CB_5',  'CB_6',  'CB_7',  'CB_8',  'CB_9',
            #    'CB_10', 'CB_11', 'CB_12', 'CB_13', 'CB_14', 'CB_15', 'CB_16', 'CB_17', 'CB_18',
            #    'CB_19', 'CB_20', 'CB_21', 'CB_22' ];

            if (($handle = fopen($filename, "r")) !== FALSE) {
                fgetcsv($handle); // skip first line

                while (($fields = fgetcsv($handle)) !== FALSE) {
                    $cbdata = array_slice($fields, 4);

                   #$keys = array_map(function($n) { return "CB_".($n+1); }, array_keys($cbdata));
                    $keys = array_map(fn($n) => "CB_$n", range(1, count($cbdata))); // better?
                    $data = array_combine($keys, $cbdata);

                    try {
                        DB::table($device->table)->insert([
                            'time_utc'   => $fields[0],
                            'error'      => intval($fields[1]),
                            'low_alarm'  => intval($fields[2]),
                            'high_alarm' => intval($fields[3]),
                            'data'       => json_encode($data),
                        ]);
                    } catch (UniqueConstraintViolationException $e) {
                        #$this->log("ERROR#1 ".$e->getMessage());
                        #$this->log("$filename\n\t" . implode(', ', $fields));
                        #$this->log($e->getMessage());
                    } catch (QueryException $e) {
                        $this->log($e->getMessage());
                    }
                }

                fclose($handle);

#               $this->backupFile($filename, $dir);
            }
        }
    }

    public function importCameraPicture()
    {
        $sql = "SELECT * FROM project_camera";
        $cameras = DB::select($sql);

        $rootDir = 'c:/GCS-FTP-ROOT';

        foreach ($cameras as $camera) {
            $dir = $camera->camera_dir;
            $prj = $camera->project_id;
            $cam = $camera->id; // camera id

            if ($prj >= 990) {
                continue; // skip temp project
            }

            # The picture filename looks like
            # c:/GCS-FTP-ROOT/45Progress-Camera1/14MPIX40_124440/2018-12-10/001/jpg/14/56/16[R][0@0][0].jpg

            $folder = $rootDir .'/'. $dir .'/'. date('Y-m-d'); // only today's files (for better performance)
            if (!file_exists($folder)) {
                #$folder = $rootDir .'/'. $dir; // all files
                continue;
            }

            $this->importPicturesInFolder($rootDir, $folder, $prj, $cam);
        }
    }

    public function importPicturesInFolder($root, $folder, $prj, $camera)
    {
        if (!file_exists($folder)) {
            return;
        }

        foreach (new \DirectoryIterator($folder) as $fileInfo) {
            if (!$fileInfo->isDot()) {
                if ($fileInfo->isDir()) {
                    $this->importPicturesInFolder($root, $fileInfo->getPathname(), $prj, $camera);
                } else {
                    if (strtolower($fileInfo->getExtension()) != 'jpg') {
                        continue;
                    }

                    $fullpath = str_replace('\\', '/', $fileInfo->getPathname());
                    $filename = substr($fullpath, strlen($root)+1); // no root dir

                    $sql = "SELECT * FROM camera_picture WHERE filename='$filename'";
                    $pic = DB::select($sql);
                    if ($pic) {
                        continue;
                    }

                    $this->log($filename);

                    try {
                        DB::table('camera_picture')->insert([
                            'project_id' => $prj,
                            'camera_id'  => $camera,
                            'filename'   => $filename,
                            'createdon'  => date('Y-m-d H:i:s', filemtime($fullpath)),
                        ]);
                    } catch (\Exception $e) {
                        echo $e->getMessage(), EOL;
                    }
                }
            }
        }
    }

    public function importGMCameraPicture()
    {
        $baseDir = 'c:/GCS-FTP-ROOT/GM-Cameras';

        foreach (glob($baseDir."/*") as $dir) {
            foreach(glob($dir.'/*.jpg') as $filename) {
                $sql = "SELECT id FROM gm_camera_picture WHERE filename='$filename'";
                $row = DB::select($sql);
                if ($row) {
                    continue;
                }

                $this->log("New Picture $filename");

                DB::table('gm_camera_picture')->insert([
                    'dir'       => basename($dir),
                    'filename'  => $filename,
                    'createdon' => date('Y-m-d H:i:s', filectime($filename)),
                ]);
            }
        }

        // Delete old picture files
        $sql = "SELECT filename FROM gm_camera_picture WHERE createdon < DATE_SUB(NOW(), INTERVAL 1 DAY)";
        $rows = DB::select($sql);
        foreach ($rows as $row) {
            $filename = $row['filename'];
            @unlink($filename);
            $this->log("Deleting $filename");
        }

        // Delete old picture files
        $sql = "DELETE FROM gm_camera_picture WHERE createdon < DATE_SUB(NOW(), INTERVAL 1 DAY)";
        DB::statement($sql);

        // Re-index Primary Key
        $maxid = DB::scalar("SELECT max(id) FROM gm_camera_picture");
        if ($maxid > 1000) {
            $sql = "SET @newid=0;
                UPDATE gm_camera_picture SET id=(@newid:=@newid+1) ORDER BY id;
                ALTER TABLE gm_camera_picture AUTO_INCREMENT=1";
            DB::statement($sql);
        }

        // Set display order of pictures
        DB::statement('UPDATE gm_camera_picture SET seq=0 WHERE 1=1');

        $sql = "SET @newid=0;
            UPDATE gm_camera_picture SET seq=(@newid:=@newid+1)
            WHERE createdon>=DATE_SUB(NOW(), INTERVAL 3 HOUR)
            ORDER BY dir, id";
        DB::statement($sql);
    }

    // Discard
    public function importOttawaSnow()
    {
       #$service = new OttawaSnow();
       #$service->import();
    }

    protected function log($str)
    {
        $today = date('Y-m-d');
        $filename = storage_path("logs/import-$today.log");

       #if (file_exists($filename) && filesize($filename) > 1024*1024) {
       #    unlink($filename);
       #}

        $str = date('Y-m-d H:i:s ') . $str . "\n";

        echo $str;
        error_log($str, 3, $filename);
    }
}
