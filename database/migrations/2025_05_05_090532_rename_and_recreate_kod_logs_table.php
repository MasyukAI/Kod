<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, drop any conflicting indexes from the existing kod_logs table
        Schema::table('kod_logs', function (Blueprint $table): void {
            // Drop indexes that might conflict
            $indexes = [
                'kod_logs_session_id_index',
                'kod_logs_kod_id_index',
                'kod_logs_action_type_id_index',
                'kod_logs_first_kod_id_index',
                'kod_logs_last_kod_id_index'
            ];
            
            foreach ($indexes as $index) {
                // Check if index exists before attempting to drop
                $indexExists = DB::select("SELECT 1 FROM pg_indexes WHERE indexname = ?", [$index]);
                if (!empty($indexExists)) {
                    $table->dropIndex($index);
                }
            }
        });
        
        // Step 1: Rename the existing table to a temporary name
        Schema::rename('kod_logs', 'kod_logs_old');

        // Step 2: Create a new kod_logs table with the additional action_id field
        Schema::create('kod_logs', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('session_id')->index();
            $table->string('kod', 70);
            $table->foreignUlid('kod_id')->nullable()->index();
            $table->boolean('is_active')->nullable();
            $table->string('is_secure')->nullable();
            $table->string('method');
            $table->string('referer')->nullable();
            $table->boolean('is_hub')->default(false);
            $table->foreignUlid('action_id')->nullable()->index();
            $table->foreignUlid('first_kod_id')->nullable()->index();
            $table->timestampTz('first_kod_at')->nullable();
            $table->foreignUlid('last_kod_id')->nullable()->index();
            $table->timestampTz('last_kod_at')->nullable();
            $table->timestampTz('searched_at')->nullable();
            $table->timestampTz('accessed_at')->nullable();
            $table->timestampTz('authenticated_at')->nullable();
            $table->timestampsTz();
        });

        // Step 3: Copy all data from the old table to the new one
        // Note: action_id will be NULL for existing records
        DB::statement('
            INSERT INTO kod_logs (
                id, session_id, kod, kod_id, is_active, is_secure, method, referer,
                is_hub, first_kod_id, first_kod_at,
                last_kod_id, last_kod_at, searched_at, accessed_at, authenticated_at,
                created_at, updated_at
            )
            SELECT 
                id, session_id, kod, kod_id, is_active, is_secure, method, referer,
                is_hub, first_kod_id, first_kod_at,
                last_kod_id, last_kod_at, searched_at, accessed_at, authenticated_at,
                created_at, updated_at
            FROM kod_logs_old
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop the new table
        Schema::dropIfExists('kod_logs');

        // Rename the old table back to its original name
        Schema::rename('kod_logs_old', 'kod_logs');
    }
};
