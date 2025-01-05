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
        Schema::create('presets', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(ActionType::class)->constrained('action_types');
            $table->string('name');
            $table->string('sub');
            $table->string('prefix')->nullable();
            $table->string('suffix')->nullable();
            $table->string('domain')->nullable();
            $table->boolean('is_hidden')->default(false);
            $table->unsignedSmallInteger('sort')->nullable();
            $table->timestamps();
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
