<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Kod;
use App\Models\KodLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

final class UpdateKodExpiryCommand extends Command
{
    protected $signature = 'kods:update-expiry';

    protected $description = 'Update expiry for non-premium and non-test kods based on recent access';

    public function handle(): int
    {
        try {
            // 1. Get unique accessed kods from last 24 hours
            $accessedKodIds = KodLog::where('accessed_at', '>=', now()->subDay())
                ->whereNotNull('kod_id')
                ->select('kod_id')
                ->distinct()
                ->pluck('kod_id');

            if ($accessedKodIds->isEmpty()) {
                $this->info('No kods accessed in the last 24 hours.');

                return self::SUCCESS;
            }

            // 2. Get kods that actually exist with their primary relationships
            $kods = Kod::whereIn('id', $accessedKodIds)
                ->with('primary')
                ->get();

            if ($kods->isEmpty()) {
                $this->info('No valid kods found to process.');

                return self::SUCCESS;
            }

            // 3. Update main kods in a transaction
            $updatedCount = 0;
            $skippedCount = 0;

            DB::transaction(function () use ($kods, &$updatedCount, &$skippedCount): void {
                foreach ($kods as $kod) {
                    // If this is a main kod (no parent)
                    if ($kod->parent_id === null) {
                        if (! $kod->is_premium && ! $kod->is_test) {
                            $kod->expires_at = \Illuminate\Support\Facades\Date::now()->addDays(90)->toDateTime();
                            $kod->save();
                            $updatedCount++;
                        } else {
                            $skippedCount++;
                        }
                    }
                    // If this is a sub kod, update its parent if eligible
                    else {
                        $mainKod = $kod->primary ?? null;
                        if ($mainKod && ! $mainKod->is_premium && ! $mainKod->is_test) {
                            $mainKod->expires_at = \Illuminate\Support\Facades\Date::now()->addDays(90)->toDateTime();
                            $mainKod->save();
                            $updatedCount++;
                        } else {
                            $skippedCount++;
                        }
                    }
                }
            });

            if ($updatedCount > 0) {
                $this->info("Successfully updated {$updatedCount} main kod(s).");
                if ($skippedCount > 0) {
                    $this->info("Skipped {$skippedCount} premium/test kod(s).");
                }
            } else {
                $this->info('No eligible non-premium, non-test main kods to update.');
            }

            return self::SUCCESS;

        } catch (Throwable $e) {
            Log::error('Failed to update kod expiry dates', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $this->error('Failed to update kod expiry dates: '.$e->getMessage());

            return self::FAILURE;
        }
    }
}
