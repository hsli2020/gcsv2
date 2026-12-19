<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Services\DataImport;
use App\Services\FakeData;

class DataImportCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'gcs:data-import';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Data Import';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //move c:\GCS-FTP-ROOT\6MANCHESTER_02_001EC605201E\*.csv c:\GCS-FTP-ROOT\6MANCHESTER_001EC6054027

        $service = new DataImport();
        $service->import();
#       $service->importCameraPicture();
#       $service->importGMCameraPicture();
#       $service->importOttawaSnow();

#       $fakeData = new FakeData();
#       $fakeData->forInverter();
       #$fakeData->forEnvkit();
    }
}
