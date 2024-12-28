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
        Schema::create('kod_logs', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('session_id')->constrained('kod_log_sessions');
            $table->string('kod', 70);
            $table->foreignUlid('kod_id')->nullable()->constrained('kods');
            $table->boolean('is_active');
            $table->string('method'); // e.g., 'direct_input', 'url', 'qr_code', 'app', 'widget', 'api'
            $table->boolean('is_hub')->default(false);
            $table->timestamp('auth_at')->nullable();
            $table->timestamp('searched_at')->nullable();
            $table->timestamp('accessed_at')->nullable();
            $table->timestamps();

            $table->index('kod_id');
            $table->index('session_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kod_logs');
    }
};
