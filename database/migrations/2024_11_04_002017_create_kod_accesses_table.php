<?php

use App\Models\Kod;
use App\Models\User;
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
        Schema::create('kod_accesses', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Kod::class)->nullable()->constrained('kods');
            $table->foreignIdFor(User::class)->nullable()->constrained('users');
            $table->foreignId('affiliate_id')->nullable()->constrained('users');
            $table->string('method'); // e.g., 'direct_input', 'url', 'qr_code', 'app', 'widget', 'api'
            $table->timestamp('searched_at')->nullable();
            $table->timestamp('accessed_at')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->string('referrer_url')->nullable();
            $table->json('location_data')->nullable(); // Store city, country, etc.
            $table->boolean('is_valid')->default(true);
            $table->string('input_kod', 70)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kod_accesses');
    }
};
