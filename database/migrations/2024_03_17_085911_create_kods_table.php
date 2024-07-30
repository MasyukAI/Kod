<?php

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
        Schema::create('kods', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class);
            $table->foreignId('parent_id')->nullable()->constrained('kods');
            $table->string('kod');
            $table->string('subs')->nullable();
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(false);
            $table->string('is_secure')->default(0);
            $table->boolean('is_premium')->default(false);
            $table->string('passcode')->nullable();
            $table->string('password')->nullable();
            $table->string('countries')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['parent_id', 'kod']);

            $table->index(['kod']);
            $table->index(['subs']);
            $table->index(['is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kods');
    }
};
