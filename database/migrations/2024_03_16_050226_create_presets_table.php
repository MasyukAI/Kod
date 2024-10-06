<?php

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
        Schema::create('presets', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(ActionType::class)->constrained();
            $table->string('name');
            $table->string('sub');
            $table->string('prefix')->nullable();
            $table->string('suffix')->nullable();
            $table->timestamps();
            $table->unsignedSmallInteger('sort')->nullable();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('presets');
    }
};
