<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ulid_to_uuid', function (Blueprint $table): void {
            $table->string('table_column', 128);
            $table->char('ulid', 26);
            $table->uuid('uuid');
            $table->timestampsTz();

            $table->primary(['table_column', 'ulid']);
            $table->unique(['table_column', 'uuid']);
            $table->index('ulid');
            $table->index('uuid');
        });

        Schema::create('ulid_uuid_backfill_progress', function (Blueprint $table): void {
            $table->string('key')->primary();
            $table->string('step', 64)->index();
            $table->string('target_table', 64);
            $table->string('target_column', 64);
            $table->string('source_table_column', 128);
            $table->string('last_key', 191)->nullable();
            $table->unsignedBigInteger('rows_processed')->default(0);
            $table->string('status', 32)->default('pending')->index();
            $table->text('error')->nullable();
            $table->timestampTz('started_at')->nullable();
            $table->timestampTz('finished_at')->nullable();
            $table->timestampsTz();

            $table->unique(['step', 'source_table_column']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ulid_uuid_backfill_progress');
        Schema::dropIfExists('ulid_to_uuid');
    }
};
