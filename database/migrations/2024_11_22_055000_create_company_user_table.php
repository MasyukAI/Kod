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
        Schema::create('company_user', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('company_id');
            $table->foreignUlid('user_id');
            $table->string('role')->nullable();
            $table->timestampsTz();

            $table->unique(['company_id', 'user_id']);
        });
    }
};
