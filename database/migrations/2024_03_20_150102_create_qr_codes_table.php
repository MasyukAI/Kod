<?php

use App\Models\Code;
use App\Models\User;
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
            $table->foreignIdFor(User::class)->constrained();
            $table->foreignIdFor(Code::class)->nullable();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('type')->nullable();
            $table->text('value')->nullable();
            $table->string('format')->default('svg');
            $table->unsignedSmallInteger('size')->nullable();
            $table->string('color')->nullable();
            $table->string('background_color')->nullable();
            $table->string('is_gradient')->nullable();
            $table->string('gradientFrom')->nullable();
            $table->string('gradientTo')->nullable();
            $table->string('gradientType')->nullable();
            $table->string('is_eye_color')->nullable();
            $table->string('eye_number')->nullable();
            $table->string('eye_color_inner')->nullable();
            $table->string('eye_color_outer')->nullable();
            $table->string('style')->nullable();
            $table->string('eye')->nullable();
            $table->unsignedSmallInteger('margin')->nullable();
            $table->string('error_correction')->nullable();
            $table->string('encoding')->nullable();
            $table->string('merge')->nullable();
            $table->string('merge_filepath')->nullable();
            $table->string('merge_percentage')->nullable();
            $table->string('merge_absolute')->nullable();
            $table->string('bts')->nullable();
            $table->string('email')->nullable();
            $table->string('geo')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('sms')->nullable();
            $table->string('wifi')->nullable();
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
