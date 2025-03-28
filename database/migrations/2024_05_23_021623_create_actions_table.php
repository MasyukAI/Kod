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
        Schema::create('actions', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignId('action_type_id')->nullable()->index();
            $table->foreignUlid('kod_id')->index();
            $table->string('name');
            $table->text('value')->nullable();
            $table->jsonb('message')->nullable();
            $table->boolean('is_active')->default(false)->index();
            $table->timestampsTz();
        });
    }
};
