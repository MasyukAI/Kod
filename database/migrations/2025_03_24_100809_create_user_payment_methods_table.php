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
        Schema::create('user_payment_methods', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id');
            $table->string('method_type');
            $table->jsonb('details');
            $table->boolean('is_preferred')->default(false);
            $table->string('status')->default('pending');
            $table->timestampTz('verified_at')->nullable();
            $table->timestampsTz();
        });
    }
};
