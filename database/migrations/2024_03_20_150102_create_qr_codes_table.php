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
            $table->string('type');
            $table->text('value');
            $table->string('format')->nullable();
            $table->unsignedSmallInteger('size')->nullable();
            $table->string('color')->nullable();
            $table->string('bg')->nullable();
            $table->string('gradient')->nullable();
            $table->string('eye')->nullable();
            $table->string('eye_color')->nullable();
            $table->string('style')->nullable();
            $table->unsignedSmallInteger('margin')->nullable();
            $table->string('error_correction')->nullable();
            $table->string('encoding')->nullable();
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
