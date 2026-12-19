<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use App\Services\SmartAlert;
#use Facades\App\Services\SmartAlert; // Real-Time Facade

class SmartAlertCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'gcs:smart-alert';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Smart Alert';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $smartAlert = new SmartAlert();
        $smartAlert->scan();

       #SmartAlert::scan();
    }
}
