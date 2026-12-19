<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

use App\Models\Project;
use App\Models\Device;

use App\Mail\SmartAlertMail;
use App\Mail\DailyReportMail;
use App\Mail\MonthlyReportMail;

class JustDoItCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'doit';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Playground';

    /**
     * Execute the console command.
     */
    public function handle()
    {
#       $this->logger();
#       $this->mailer();

#       $this->makeFolders();
        $this->makeFiles();
    }

    public function logger()
    {
        Log::info(__CLASS__. " Job Running At ". now());
    }

    public function mailer()
    {
        Mail::to('lihsca@gmail.com')->send(new SmartAlertMail());
        Mail::to('lihsca@gmail.com')->send(new DailyReportMail());
        Mail::to('lihsca@gmail.com')->send(new MonthlyReportMail());
    }

    public function makeFolders()
    {
        $dataDir = config('gcs.data_dir');

        $projects = Project::all();

        foreach ($projects as $project) {
            if (strlen($project->ftpdir) < 10) continue;
            $dir = $dataDir .'/'. $project->ftpdir;
            echo $dir, PHP_EOL;
            mkdir($dir);
        }
    }

    public function makeFiles()
    {
        $dataDir = config('gcs.data_dir');

        $projects = Project::all();

        foreach ($projects as $project) {
            $dir = $dataDir .'/'. $project->ftpdir;
            $devices = Device::where('project_id', $project->id)->get();
            foreach ($devices as $device) {
                $filename = $device->devcode .'.'. Str::random(8);
                $fullpath = "$dir/$filename.log.csv";

                echo $fullpath, PHP_EOL;
               #touch($fullpath);

                file_put_contents($fullpath, "filename\n");
                file_put_contents($fullpath, "$fullpath\n", FILE_APPEND);
            }
        }
    }
}
