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
        Schema::create('qr_codes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('code_id')->nullable();
            $table->tinyText('name');
            $table->string('description')->nullable();
            $table->tinyText('type');
            $table->text('value');
            $table->tinyText('format')->nullable();
            $table->unsignedSmallInteger('size')->nullable();
            $table->json('color')->nullable();
            $table->json('bg')->nullable();
            $table->json('gradient')->nullable();
            $table->tinyText('eye')->nullable();
            $table->json('eye_color')->nullable();
            $table->tinyText('style')->nullable();
            $table->unsignedSmallInteger('margin')->nullable();
            $table->tinyText('error_correction')->nullable();
            $table->tinyText('encoding')->nullable();
            $table->string('merge')->nullable();
            $table->string('merge_string')->nullable();
            $table->boolean('status')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qr_codes');
    }
};
