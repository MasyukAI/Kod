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
        Schema::create('earners', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignId('plan_id');
            $table->foreignUlid('kod_id');
            $table->boolean('is_current')->default(false);
            $table->timestamps();
            $table->index(['kod_id', 'is_current']);
        });
    }
};
