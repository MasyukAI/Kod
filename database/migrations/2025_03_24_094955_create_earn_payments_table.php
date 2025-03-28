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
        Schema::create('earn_payments', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('user_id');
            $table->foreignUlid('payment_method_id')->nullable();
            $table->unsignedBigInteger('amount');
            $table->timestampTz('paid_at');
            $table->timestampsTz();
        });
    }
};
