<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Support\UlidUuidMigrationReadiness;
use Illuminate\Console\Command;
use RuntimeException;

final class VerifyUlidUuidMigrationReadinessCommand extends Command
{
    protected $signature = 'ids:verify-readiness
        {--step=* : Limit the readiness check to map, backfill-identities, backfill-references, and/or backfill-polymorphic}';

    protected $description = 'Verify staged ULID-to-UUID readiness and report remaining blockers or warnings.';

    public function handle(): int
    {
        try {
            $report = app(UlidUuidMigrationReadiness::class)->analyze((array) $this->option('step'));
            $rows = $report['rows'];

            if ($rows === []) {
                $this->info('No applicable staged ULID → UUID readiness rows were found for the current schema.');

                return self::SUCCESS;
            }

            $this->table([
                'Step',
                'Target',
                'Status',
                'Pending',
                'Orphans',
                'Ignored',
                'Total',
                'Notes',
            ], $rows);

            $blockingRows = $report['blocking'];
            $warningRows = $report['warnings'];

            if ($blockingRows > 0) {
                $this->error("Readiness check found {$blockingRows} blocking target(s).");

                return self::FAILURE;
            }

            if ($warningRows > 0) {
                $this->warn("Readiness check passed with {$warningRows} warning target(s).");

                return self::SUCCESS;
            }

            $this->info('Readiness check passed. No blocking staged work remains.');

            return self::SUCCESS;
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }
    }
}
