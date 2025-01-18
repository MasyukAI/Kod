<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('socialite_users', function (Blueprint $table): void {
            $table->id();

            $table->foreignUlid('user_id')->constrained('users');
            $table->string('provider');
            $table->string('provider_id');
            $table->string('avatar')->nullable();

            $table->timestamps();

            $table->unique([
                'provider',
                'provider_id',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('socialite_users');
    }
};
