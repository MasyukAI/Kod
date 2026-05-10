<?php

declare(strict_types=1);

use App\Support\UlidUuidMigrationPlan;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach (UlidUuidMigrationPlan::directReferenceTableColumns() as $tableColumn => $sourceTableColumn) {
            ['table' => $table, 'column' => $column] = UlidUuidMigrationPlan::parseTableColumn($tableColumn);
            $shadowColumn = UlidUuidMigrationPlan::shadowColumnForTableColumn($tableColumn);

            if (! Schema::hasTable($table) || Schema::hasColumn($table, $shadowColumn)) {
                continue;
            }

            $columnInfo = $this->columnInfo($table, $column);

            if ($columnInfo === null || ! $this->isLegacyUlidColumn($columnInfo)) {
                continue;
            }

            Schema::table($table, function (Blueprint $table) use ($shadowColumn): void {
                $table->uuid($shadowColumn)->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (array_keys(UlidUuidMigrationPlan::directReferenceTableColumns()) as $tableColumn) {
            ['table' => $table] = UlidUuidMigrationPlan::parseTableColumn($tableColumn);
            $shadowColumn = UlidUuidMigrationPlan::shadowColumnForTableColumn($tableColumn);

            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $shadowColumn)) {
                continue;
            }

            Schema::table($table, function (Blueprint $table) use ($shadowColumn): void {
                $table->dropColumn($shadowColumn);
            });
        }
    }

    private function columnInfo(string $table, string $column): ?object
    {
        $columns = DB::select(
            'SELECT data_type, character_maximum_length
            FROM information_schema.columns
            WHERE table_schema = current_schema()
              AND table_name = ?
              AND column_name = ?
            LIMIT 1',
            [$table, $column],
        );

        return $columns[0] ?? null;
    }

    private function isLegacyUlidColumn(object $columnInfo): bool
    {
        return in_array($columnInfo->data_type, ['character', 'character varying'], true)
            && (int) $columnInfo->character_maximum_length === 26;
    }
};
