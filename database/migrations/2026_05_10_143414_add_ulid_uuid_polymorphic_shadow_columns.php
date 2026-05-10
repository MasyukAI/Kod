<?php

declare(strict_types=1);

use App\Support\UlidUuidMigrationPlan;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $shadowColumnsByTable = [];

        foreach (UlidUuidMigrationPlan::polymorphicTableColumns() as $tableColumn => $_sourceTableColumns) {
            ['table' => $table] = UlidUuidMigrationPlan::parseTableColumn($tableColumn);
            $typeColumn = UlidUuidMigrationPlan::polymorphicTypeColumnForTableColumn($tableColumn);
            $idColumn = UlidUuidMigrationPlan::polymorphicIdColumnForTableColumn($tableColumn);
            $shadowColumn = UlidUuidMigrationPlan::polymorphicShadowColumnForTableColumn($tableColumn);

            if (! Schema::hasTable($table)
                || ! Schema::hasColumn($table, $typeColumn)
                || ! Schema::hasColumn($table, $idColumn)
                || Schema::hasColumn($table, $shadowColumn)) {
                continue;
            }

            $columnInfo = $this->columnInfo($table, $idColumn);

            if ($columnInfo === null || ! $this->isLegacyUlidColumn($columnInfo)) {
                continue;
            }

            $shadowColumnsByTable[$table][] = [
                'id_column' => $idColumn,
                'shadow_column' => $shadowColumn,
            ];
        }

        foreach ($shadowColumnsByTable as $tableName => $columns) {
            Schema::table($tableName, function (Blueprint $table) use ($columns): void {
                foreach ($columns as $column) {
                    $table->uuid($column['shadow_column'])->nullable()->after($column['id_column']);
                }
            });
        }
    }

    public function down(): void
    {
        $shadowColumnsByTable = [];

        foreach (UlidUuidMigrationPlan::polymorphicTableColumns() as $tableColumn => $_sourceTableColumns) {
            ['table' => $table] = UlidUuidMigrationPlan::parseTableColumn($tableColumn);
            $shadowColumn = UlidUuidMigrationPlan::polymorphicShadowColumnForTableColumn($tableColumn);

            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $shadowColumn)) {
                continue;
            }

            $shadowColumnsByTable[$table][] = $shadowColumn;
        }

        foreach ($shadowColumnsByTable as $tableName => $shadowColumns) {
            Schema::table($tableName, function (Blueprint $table) use ($shadowColumns): void {
                $table->dropColumn($shadowColumns);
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
