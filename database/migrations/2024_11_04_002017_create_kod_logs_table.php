<?php

declare(strict_types=1);

use App\Models\ActionType;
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
            $table->foreignUlid('session_id')->constrained('kod_log_sessions');
            $table->string('kod', 70);
            $table->foreignUlid('kod_id')->nullable()->constrained('kods');
            $table->boolean('is_active')->nullable();
            $table->string('is_secure')->nullable();
            $table->string('method'); // e.g., 'direct_input', 'url', 'qr_code', 'app', 'widget', 'api'
            $table->string('referer')->nullable(); // e.g., 'url', 'text', 'file', 'image', 'video', 'audio', 'document', 'code', 'app', 'widget', 'api'
            $table->boolean('is_hub')->default(false);
            $table->foreignIdFor(ActionType::class)->nullable()->constrained();
            $table->text('value')->nullable();
            $table->timestamp('searched_at')->nullable();
            $table->timestamp('accessed_at')->nullable();
            $table->timestamp('authenticated_at')->nullable();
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
