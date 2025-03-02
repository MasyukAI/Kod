<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use ZipArchive;

final class DownloadIp2locationDatabase extends Command
{
    protected $signature = 'ip2location:download';

    protected $description = 'Download and update IP2Location database';

    private string $tempPath;

    private string $dbPath;

    public function __construct()
    {
        parent::__construct();
        $this->tempPath = Config::get('ip2location.paths.temp');
        $this->dbPath = Config::get('ip2location.paths.database');
    }

    public function handle(): int
    {
        $this->info('+--------------------------------------------------+');
        $this->info('|   IP2LOCATION AUTOMATED DATABASE UPDATE SCRIPT    |');
        $this->info('|   ============================================    |');
        $this->info('|        Website: http://www.ip2location.com        |');
        $this->info('|        Contact: support@ip2location.com           |');
        $this->info('+--------------------------------------------------+');
        $this->newLine();

        try {
            $this->setupPaths();
            $this->checkRequirements();
            $this->downloadDatabase();
            $this->extractDatabase();
            $this->moveDatabase();
            $this->cleanup();

            $this->info('DONE: IP2Location database has been updated.');

            return self::SUCCESS;

        } catch (RuntimeException $e) {
            $this->error($e->getMessage());
            Log::error('IP2Location download failed', ['error' => $e->getMessage()]);

            return self::FAILURE;
        }
    }

    private function setupPaths(): void
    {
        // Create temporary directory if it doesn't exist
        if (! File::exists($this->tempPath)) {
            File::makeDirectory($this->tempPath, 0755, true);
        }

        // Create database directory if it doesn't exist
        if (! File::exists($this->dbPath)) {
            File::makeDirectory($this->dbPath, 0755, true);
        }
    }

    private function checkRequirements(): void
    {
        $this->components->task('Checking requirements', function () {
            if (! extension_loaded('zip')) {
                throw new RuntimeException('PHP ZIP extension is not installed');
            }

            $token = Config::get('ip2location.token');
            if (empty($token)) {
                throw new RuntimeException('IP2Location token is not configured');
            }

            return true;
        });
    }

    private function downloadDatabase(): void
    {
        $this->components->task('Downloading database', function () {
            $response = Http::get(Config::get('ip2location.download_url'), [
                'token' => Config::get('ip2location.token'),
                'file' => Config::get('ip2location.database_code'),
            ]);

            if ($response->failed()) {
                throw new RuntimeException('Failed to download database');
            }

            $content = $response->body();

            if (str_contains($content, 'NO PERMISSION')) {
                throw new RuntimeException('Permission denied');
            }

            if (str_contains($content, '5 times')) {
                throw new RuntimeException('Download quota exceeded');
            }

            if (mb_strlen($content) < 102400) {
                throw new RuntimeException('Invalid database file size');
            }

            File::put($this->tempPath.'/database.zip', $content);

            return true;
        });
    }

    private function extractDatabase(): void
    {
        $this->components->task('Extracting database', function () {
            $zip = new ZipArchive;

            if ($zip->open($this->tempPath.'/database.zip') !== true) {
                throw new RuntimeException('Failed to open downloaded file');
            }

            $zip->extractTo($this->tempPath);
            $zip->close();

            $binFiles = glob($this->tempPath.'/*.BIN');

            if (empty($binFiles)) {
                throw new RuntimeException('No BIN file found in archive');
            }

            return true;
        });
    }

    private function moveDatabase(): void
    {
        $this->components->task('Moving database file', function () {
            $binFiles = glob($this->tempPath.'/*.BIN');
            $binFile = reset($binFiles);

            File::move($binFile, $this->dbPath.'/IP2LOCATION.BIN');

            return true;
        });
    }

    private function cleanup(): void
    {
        $this->components->task('Cleaning up', function () {
            File::deleteDirectory($this->tempPath);

            return true;
        });
    }
}
