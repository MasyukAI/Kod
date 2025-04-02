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
        // Enable citext extension
        DB::statement('CREATE EXTENSION IF NOT EXISTS citext');

        Schema::create('reserved_kods', function (Blueprint $table): void {
            $table->id();
            $table->foreignUlid('user_id')->nullable()->index();
            $table->foreignUlid('company_id')->nullable()->index();

            // Use citext for 'kod' with length check added later
            $table->string('kod', 33);

            // Use citext for 'country' with length check added later
            $table->string('country', 2)->nullable();

            $table->string('reason')->nullable();
            $table->unsignedBigInteger('price')->nullable();
            $table->unsignedBigInteger('min_price')->nullable();
            $table->timestampsTz();

            // Add composite unique constraint on 'kod' and 'country'
            $table->unique(['kod', 'country'], 'reserved_kods_kod_country_unique');

            DB::statement('ALTER TABLE reserved_kods
                ALTER COLUMN kod TYPE citext,
                ADD CONSTRAINT kod_length_check CHECK (length(kod) <= 33)');

            DB::statement('ALTER TABLE reserved_kods
                ALTER COLUMN country TYPE citext,
                ADD CONSTRAINT country_length_check CHECK (length(country) <= 2)');
        });
    }
};
