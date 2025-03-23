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
        Schema::create('kod_log_sessions', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->string('session_id')->index();
            $table->foreignUlid('user_id')->nullable()->index();
            $table->foreignUlid('first_kod_id')->nullable()->index();
            $table->timestamp('first_kod_at')->nullable();
            $table->foreignUlid('last_kod_id')->nullable()->index();
            $table->timestamp('last_kod_at')->nullable();
            $table->string('ip', 45);
            $table->string('ref_url', 2048)->nullable();
            $table->text('location'); // Store city, country, etc.
            $table->string('user_agent', 512)->nullable();
            $table->string('device_type')->nullable();        // e.g., 'desktop', 'mobile', 'tablet', 'bot'
            $table->string('device_family')->nullable();      // e.g., 'iPhone', 'Samsung'
            $table->string('device_model')->nullable();       // e.g., 'iPhone X', 'Galaxy S10'
            $table->string('os_name')->nullable();            // e.g., 'Windows', 'macOS', 'Android', 'iOS'
            $table->string('os_family')->nullable();
            $table->string('os_version')->nullable();         // e.g., '10', '14.6'
            $table->string('browser_name')->nullable();       // e.g., 'Chrome', 'Firefox'
            $table->string('browser_family')->nullable();    // e.g., '91.0.4472.77'
            $table->string('browser_version')->nullable();    // e.g., '91.0.4472.77'
            $table->string('browser_engine')->nullable();    // e.g., '91.0.4472.77'
            $table->boolean('is_bot')->default(false);
            $table->timestamps();
        });
    }
};
