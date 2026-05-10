<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Support\UlidUuidMigrationReadiness;
use Illuminate\Console\Command;
use RuntimeException;

final class PlanUlidUuidCutoverCommand extends Command
{
    protected $signature = 'ids:plan-cutover';

    protected $description = 'Summarize the final ULID-to-UUID cutover plan and special-case handling.';

    public function handle(): int
    {
        try {
            $report = app(UlidUuidMigrationReadiness::class)->analyze();
            $rows = $report['rows'];

            if ($rows === []) {
                $this->info('No applicable staged ULID → UUID cutover rows were found for the current schema.');

                return self::SUCCESS;
            }

            $blockingRows = array_values(array_filter($rows, static fn (array $row): bool => $row['Status'] === 'blocking'));
            $warningRows = array_values(array_filter($rows, static fn (array $row): bool => $row['Status'] === 'warning'));
            $strictWarningRows = array_values(array_filter(
                $warningRows,
                static fn (array $row): bool => $row['Target'] !== 'audits.auditable',
            ));

            $auditsUserRow = $this->findRow($rows, 'backfill-polymorphic', 'audits.user');
            $auditsAuditableRow = $this->findRow($rows, 'backfill-polymorphic', 'audits.auditable');

            $planRows = [
                [
                    'Area' => 'Staged readiness',
                    'Status' => $blockingRows !== [] ? 'blocked' : ($warningRows !== [] ? 'ready-with-warnings' : 'ready'),
                    'Guidance' => $blockingRows !== []
                        ? 'Resolve blocking staged targets before any final cutover work.'
                        : ($warningRows !== []
                            ? 'All live staged work is complete, but some historical rows require explicit cutover handling.'
                            : 'All staged ULID→UUID preparation work is complete.'),
                ],
            ];

            if ($blockingRows !== []) {
                $planRows[] = [
                    'Area' => 'Blocking targets',
                    'Status' => 'attention',
                    'Guidance' => 'Resolve: '.$this->summarizeRowLabels($blockingRows).'.',
                ];
            }

            if ($warningRows !== []) {
                $planRows[] = [
                    'Area' => 'Warning targets',
                    'Status' => 'caution',
                    'Guidance' => 'Review: '.$this->summarizeRowLabels($warningRows).'.',
                ];
            }

            $planRows[] = [
                'Area' => 'Core strict ULID-backed swap',
                'Status' => $blockingRows !== [] ? 'blocked' : ($strictWarningRows !== [] ? 'review' : 'ready'),
                'Guidance' => $blockingRows !== []
                    ? 'Do not swap strict ULID-backed identities/references until all blocking staged work is cleared.'
                    : ($strictWarningRows !== []
                        ? 'Review non-audit warning targets before enforcing a strict UUID-only cutover.'
                        : 'Identity tables, direct references, and UUID-safe polymorphic targets are ready for a controlled cutover window.'),
            ];

            if ($auditsUserRow !== null) {
                $planRows[] = [
                    'Area' => 'audits.user strategy',
                    'Status' => $auditsUserRow['Status'] === 'blocking' ? 'blocked' : 'ready',
                    'Guidance' => $auditsUserRow['Status'] === 'blocking'
                        ? 'Catch up [audits.user] shadow UUID values before cutover.'
                        : 'Use the normal UUID cutover path for [audits.user_id].',
                ];
            }

            if ($auditsAuditableRow !== null) {
                $auditsAuditableNotes = mb_trim((string) $auditsAuditableRow['Notes']);

                $planRows[] = [
                    'Area' => 'audits.auditable strategy',
                    'Status' => match ($auditsAuditableRow['Status']) {
                        'blocking' => 'blocked',
                        'warning' => 'special-case',
                        default => 'ready',
                    },
                    'Guidance' => match ($auditsAuditableRow['Status']) {
                        'blocking' => 'Resolve pending [audits.auditable] UUID shadows before any audit-related cutover work.',
                        'warning' => 'Keep [audits.auditable_id] text-compatible or dual-column during cutover; do not force a pure UUID rewrite for mixed historical audit data. '.$auditsAuditableNotes,
                        default => 'Migratable [audits.auditable] rows are backfilled. Retain the mixed-type audit strategy if historical non-UUID audit history must remain queryable.',
                    },
                ];
            }

            $planRows[] = [
                'Area' => 'Pre-cutover catch-up',
                'Status' => 'action',
                'Guidance' => 'Immediately before the maintenance window rerun the staged map/backfill commands and [ids:verify-readiness] to catch live writes since the last backfill pass.',
            ];

            $planRows[] = [
                'Area' => 'Final cutover command',
                'Status' => $blockingRows !== [] ? 'blocked' : 'action',
                'Guidance' => $blockingRows !== []
                    ? 'Do not run [ids:run-cutover] until blocking staged readiness targets are cleared.'
                    : 'Run [ids:run-cutover] during the maintenance window after the final catch-up pass.',
            ];

            $this->table(['Area', 'Status', 'Guidance'], $planRows);

            if ($blockingRows !== []) {
                $this->error('Cutover plan blocked by staged readiness failures.');

                return self::FAILURE;
            }

            if ($warningRows !== []) {
                $this->warn('Cutover plan generated with special-case handling notes.');

                return self::SUCCESS;
            }

            $this->info('Cutover plan generated. Staged work is ready for cutover design.');

            return self::SUCCESS;
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }
    }

    /**
     * @param  list<array<string, int|string>>  $rows
     * @return array<string, int|string>|null
     */
    private function findRow(array $rows, string $step, string $target): ?array
    {
        foreach ($rows as $row) {
            if ($row['Step'] === $step && $row['Target'] === $target) {
                return $row;
            }
        }

        return null;
    }

    /**
     * @param  list<array<string, int|string>>  $rows
     */
    private function summarizeRowLabels(array $rows, int $limit = 3): string
    {
        $labels = array_map(
            static fn (array $row): string => $row['Step'].':'.$row['Target'],
            $rows,
        );

        $uniqueLabels = array_values(array_unique($labels));
        $visibleLabels = array_slice($uniqueLabels, 0, $limit);

        if (count($uniqueLabels) <= $limit) {
            return implode(', ', $visibleLabels);
        }

        return implode(', ', $visibleLabels).', …';
    }
}
