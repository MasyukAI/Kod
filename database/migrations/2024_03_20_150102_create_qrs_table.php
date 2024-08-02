<?php

use App\Models\Kod;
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
        Schema::create('qrs', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->nullable();
            $table->foreignIdFor(Kod::class)->nullable();
            $table->unsignedSmallInteger('size')->nullable();
            $table->integer('margin')->nullable();
            $table->string('eye')->nullable();
            $table->string('style')->nullable();
            $table->decimal('style_size')->nullable();
            $table->string('color')->nullable();
            $table->string('background_color')->nullable();
            $table->boolean('is_gradient')->nullable();
            $table->string('gradient_from')->nullable();
            $table->string('gradient_to')->nullable();
            $table->string('gradient_type')->nullable();
            $table->boolean('is_eye_color')->nullable();
            $table->string('eye_color_inner_0')->nullable();
            $table->string('eye_color_outer_0')->nullable();
            $table->string('eye_color_inner_1')->nullable();
            $table->string('eye_color_outer_1')->nullable();
            $table->string('eye_color_inner_2')->nullable();
            $table->string('eye_color_outer_2')->nullable();
            $table->string('merge')->nullable();
            $table->decimal('merge_percentage')->nullable();
            $table->string('encoding')->nullable();
            $table->string('error_correction')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qr');
    }
};
