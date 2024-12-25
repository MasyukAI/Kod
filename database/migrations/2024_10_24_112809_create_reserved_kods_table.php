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
        Schema::create('reserved_kods', function (Blueprint $table) {
            $table->id();
            $table->foreignUlid('user_id')->nullable()->constrained('users');
            $table->foreignUlid('company_id')->nullable()->constrained('companies');
            $table->string('kod')->unique();
            $table->string('country', 2)->nullable();
            $table->string('reason')->nullable();
            $table->unsignedBigInteger('price')->nullable();
            $table->unsignedBigInteger('min_price')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reserved_kods');
    }
};
