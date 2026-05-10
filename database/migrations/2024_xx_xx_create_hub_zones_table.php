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
        Schema::create('hub_zones', function (Blueprint $table): void {
            $table->foreignUuid('kod_id')->primary();
            $table->boolean('is_avatar')->default(false);
            $table->jsonb('header')->nullable();
            $table->jsonb('footer')->nullable();
            $table->boolean('show_header')->default(true);
            $table->boolean('show_footer')->default(true);
            $table->string('layout')->default('default'); // For predefined layouts
            $table->jsonb('layout_options')->nullable();
            $table->jsonb('styles')->nullable();
            $table->timestampsTz();
        });
    }
};
