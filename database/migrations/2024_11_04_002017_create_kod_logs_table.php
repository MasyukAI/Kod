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
            $table->ulid('id')->primary();
            $table->foreignUlid('session_id')->index();
            $table->string('kod', 70);
            $table->foreignUlid('kod_id')->nullable()->index();
            $table->boolean('is_active')->nullable();
            $table->string('is_secure')->nullable();
            $table->string('method'); // e.g., 'direct_input', 'url', 'qr_code', 'app', 'widget', 'api'
            $table->string('referer')->nullable(); // e.g., 'url', 'text', 'file', 'image', 'video', 'audio', 'document', 'code', 'app', 'widget', 'api'
            $table->boolean('is_hub')->default(false);
            $table->foreignId('action_type_id')->nullable()->index();
            $table->text('value')->nullable();
            $table->json('message')->nullable();
            $table->timestamp('searched_at')->nullable();
            $table->timestamp('accessed_at')->nullable();
            $table->timestamp('authenticated_at')->nullable();
            $table->timestamps();
        });
    }
};
