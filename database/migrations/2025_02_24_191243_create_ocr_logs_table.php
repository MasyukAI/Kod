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
        Schema::create('ocr_logs', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->nullable()->index(); // User ID
            $table->longText('text')->nullable(); // Detected text content
            $table->text('kods')->nullable()->index(); // Detected KODs (array or JSON)
            $table->string('service')->nullable(); // Service used for detection (e.g., tesseract, google-vision)
            $table->string('mime_type'); // MIME type of processed image
            $table->timestampsTz();
        });
    }
};
