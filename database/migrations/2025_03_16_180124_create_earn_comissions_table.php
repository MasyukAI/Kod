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
        Schema::create('earn_commissions', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('referral_id');
            $table->foreignUlid('user_id');
            $table->unsignedTinyInteger('level')->default(1);
            $table->unsignedBigInteger('amount');
            $table->ulidMorphs('source');
            $table->string('status')->default('pending');
            $table->foreignUlid('payment_id')->nullable();
            $table->timestampsTz();
        });
    }
};
