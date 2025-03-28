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
        Schema::create('companies', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('user_id')->index();
            $table->string('name');
            $table->boolean('personal_company');
            $table->timestampsTz();
        });

        $user = DB::table('users')->first();

        DB::table('companies')->insert([
            'id' => Str::lower(Str::lower(Str::ulid())),
            'user_id' => $user->id,
            'name' => 'Kod',
            'personal_company' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

    }
};
