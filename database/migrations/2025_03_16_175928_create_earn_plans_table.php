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
        Schema::create('earn_plans', function (Blueprint $table): void {
            $table->id();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->string('commission_type')->default('single');
            $table->jsonb('commission_structure');
            $table->string('attribution_model')->default('last_kod_id');
            $table->unsignedSmallInteger('cookie_expiry');
            $table->timestampTz('expires_at')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestampsTz();
        });
    }
};
