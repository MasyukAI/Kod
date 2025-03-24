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
        Schema::create('earn_referrals', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('referred_user_id');
            $table->foreignUlid('first_kod_id');
            $table->timestamp('first_kod_at');
            $table->foreignUlid('last_kod_id')->nullable();
            $table->timestamp('last_kod_at')->nullable();
            $table->string('source')->nullable();
            $table->string('status')->default('approved');
            $table->timestamps();
        });
    }
};
