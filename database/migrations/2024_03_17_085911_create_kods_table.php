<?php

declare(strict_types=1);

use App\Models\Preset;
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
            $table->ulid('id')->primary();
            $table->foreignUlid('parent_id')->nullable();
            $table->foreignUlid('user_id')->nullable()->constrained('users');
            $table->foreignUlid('company_id')->nullable()->constrained('companies');
            $table->foreignIdFor(Preset::class)->nullable()->constrained();
            $table->string('kod', 33);
            $table->string('sub', 67)->nullable();
            $table->string('name', 255);
            $table->text('desc')->nullable();
            $table->boolean('is_active')->default(false);
            $table->string('is_secure')->default(0);
            $table->boolean('is_premium')->default(false);
            $table->boolean('is_test')->default(false);
            $table->boolean('is_private')->default(false);
            $table->string('theme')->nullable();
            $table->string('passcode')->nullable();
            $table->string('password')->nullable();
            $table->string('country', 2)->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['kod']);
            $table->index(['sub']);
            $table->index(['is_active']);
        });

        Schema::table('kods', function (Blueprint $table) {
            $table->foreignUlid('parent_id')->nullable()->change()->constrained('kods');

            $table->unique(['parent_id', 'kod', 'country']);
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
