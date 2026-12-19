<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

// Discard
class OttawaSnow
{
    public static function make()
    {
        return new self();
    }

    public function load()
    {
        $sql = "SELECT * FROM ottawa_snow ORDER BY time DESC LIMIT 300";
        return DB::select($sql);
    }

    public function export($startTime, $endTime)
    {
        $dir = str_replace('\\', '/', storage_path('tmp'));

        $timestamp = time();
        $filename = "$dir/ottawa-snow-project-$timestamp.csv";

        $sql =<<<EOS
            SELECT time, battery_volt, site_temp
            FROM ottawa_snow
            WHERE time>='$startTime' AND time<='$endTime'
            INTO OUTFILE '$filename'
            FIELDS TERMINATED BY ','
            ENCLOSED BY '"'
            LINES TERMINATED BY '\n';
        EOS;

        DB::statement($sql);
        return $filename;
    }

    public function import()
    {
        $dir = config('gcs.data_dir').'/Ottawa_Snow_Project_001EC6055C22';

        $columns = [
            'time',
            'error',
            'low_alarm',
            'high_alarm',
            'battery_volt',
            'site_temp',
        ];

        foreach (glob("$dir/*.csv") as $filename) {
            if (($handle = fopen($filename, "r")) !== FALSE) {
                fgetcsv($handle); // skip first line
                while (($fields = fgetcsv($handle)) !== FALSE) {
                    if (count($columns) != count($fields)) {
                        $this->log("DATA ERROR: $filename\n\t" . implode(', ', $fields));
                        continue;
                    };

                    $data = array_combine($columns, $fields);
                    try {
                        DB::table('ottawa_snow')->insert($data);
                    } catch (\Exception $e) {
                        $this->log(__METHOD__);
                        $this->log($e->getMessage());
                    }
                }
                fclose($handle);
                $this->backupFile($filename, $dir);
            }
        }
    }
}
