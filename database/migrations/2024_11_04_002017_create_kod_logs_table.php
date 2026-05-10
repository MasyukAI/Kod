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
        Schema::create('kod_logs', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('session_id')->index();
            $table->string('kod', 70);
            $table->foreignUuid('kod_id')->nullable()->index();
            $table->boolean('is_active')->nullable();
            $table->string('is_secure')->nullable();
            $table->string('method');
            $table->string('referer')->nullable();
            $table->boolean('is_hub')->default(false);
            $table->foreignId('action_type_id')->nullable()->index();
            $table->text('value')->nullable();
            $table->jsonb('message')->nullable();
            $table->foreignUuid('first_kod_id')->nullable()->index();
            $table->timestampTz('first_kod_at')->nullable();
            $table->foreignUuid('last_kod_id')->nullable()->index();
            $table->timestampTz('last_kod_at')->nullable();
            $table->timestampTz('searched_at')->nullable();
            $table->timestampTz('accessed_at')->nullable();
            $table->timestampTz('authenticated_at')->nullable();
            $table->timestampsTz();
        });
    }
};
