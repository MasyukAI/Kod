<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class RunIP2LocationDownload extends Command
{
    protected $signature = 'ip2location:download';

    protected $description = 'Download the IP2Location data';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        // Run the bash script
        $output = null;
        $resultCode = null;

        exec('bash '.base_path('scripts/download-ip2location-bin.sh'), $output, $resultCode);

        if ($resultCode === 0) {
            Log::info('IP2Location download script ran successfully.');
        } else {
            Log::error('IP2Location download script failed with result code: '.$resultCode);
        }

        return $resultCode;
    }
}
