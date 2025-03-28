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
        Schema::create('cart_storage', function (Blueprint $table): void {
            $table->string('id')->index();
            $table->longText('cart_data');
            $table->timestampsTz();

            $table->primary('id');
        });
    }
};
