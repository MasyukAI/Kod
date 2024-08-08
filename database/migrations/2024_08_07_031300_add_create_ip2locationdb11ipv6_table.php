<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ip2location_db11_ipv6', function (Blueprint $table) {
            $table->unsignedInteger('ip_from');
            $table->unsignedInteger('ip_to')->primary();
            $table->char('country_code', 2);
            $table->string('country_name', 64);
            $table->string('region_name', 128);
            $table->string('city_name', 128);
            $table->double('latitude');
            $table->double('longitude');
            $table->string('zip_code', 30);
            $table->string('time_zone', 8);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ip2location_db11_ipv6');
    }
};
