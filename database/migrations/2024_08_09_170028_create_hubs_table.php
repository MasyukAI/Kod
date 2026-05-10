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
        Schema::create('hubs', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('kod_id');
            $table->foreignUuid('sub_id');
            $table->unsignedSmallInteger('sort')->nullable();
            $table->timestampsTz();

            $table->unique(['kod_id', 'sub_id']);
        });
    }
};
