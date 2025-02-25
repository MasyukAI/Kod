<?php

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
        Schema::create('ocr_logs', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('user_id')->nullable()->constrained('users'); // User ID
            $table->text('text')->nullable(); // Detected text content
            $table->string('kods')->nullable(); // Detected KODs (array or JSON)
            $table->string('service')->nullable(); // Service used for detection (e.g., tesseract, google-vision)
            $table->string('mime_type'); // MIME type of processed image
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ocr_logs');
    }
};
