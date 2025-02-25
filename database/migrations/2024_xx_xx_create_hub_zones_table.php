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
        Schema::create('hub_zones', function (Blueprint $table): void {
            $table->foreignUlid('kod_id')->primary()->constrained('kods');
            $table->text('header')->nullable();
            $table->text('footer')->nullable();
            $table->boolean('show_header')->default(true);
            $table->boolean('show_footer')->default(true);
            $table->json('styles')->nullable();
            $table->timestamps();
        });
    }
};
