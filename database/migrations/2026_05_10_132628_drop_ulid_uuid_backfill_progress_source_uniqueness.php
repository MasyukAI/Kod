<?php

declare(strict_types=1);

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
        if (! Schema::hasTable('ulid_uuid_backfill_progress')) {
            return;
        }

        Schema::table('ulid_uuid_backfill_progress', function (Blueprint $table): void {
            $table->dropUnique(['step', 'source_table_column']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('ulid_uuid_backfill_progress')) {
            return;
        }

        DB::statement(
            <<<'SQL'
            WITH ranked AS (
                SELECT key,
                       ROW_NUMBER() OVER (
                           PARTITION BY step, source_table_column
                           ORDER BY finished_at DESC NULLS LAST,
                                    updated_at DESC NULLS LAST,
                                    created_at DESC NULLS LAST,
                                    key DESC
                       ) AS duplicate_rank
                FROM ulid_uuid_backfill_progress
            )
            DELETE FROM ulid_uuid_backfill_progress
            WHERE key IN (
                SELECT key
                FROM ranked
                WHERE duplicate_rank > 1
            )
            SQL,
        );

        Schema::table('ulid_uuid_backfill_progress', function (Blueprint $table): void {
            $table->unique(['step', 'source_table_column']);
        });
    }
};
