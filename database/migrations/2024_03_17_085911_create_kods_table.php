<?php

declare(strict_types=1);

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
        Schema::create('kods', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('parent_id')->nullable();
            $table->foreignUlid('user_id')->nullable()->index();
            $table->foreignUlid('company_id')->nullable()->index();
            $table->foreignId('preset_id')->nullable();
            $table->string('kod', 33);
            $table->string('sub', 67)->nullable();
            $table->string('name', 255);
            $table->text('desc')->nullable();
            $table->boolean('is_active')->default(false)->index();
            $table->string('is_secure')->default(0);
            $table->boolean('is_premium')->default(false);
            $table->boolean('is_test')->default(false)->index();
            $table->boolean('is_private')->default(true)->index();
            $table->string('passcode')->nullable();
            $table->string('password')->nullable();
            $table->string('country', 2)->nullable();
            $table->string('status')->nullable();
            $table->timestampTz('expires_at')->nullable();
            $table->timestampsTz();

            $table->unique(['sub', 'country']);
            $table->unique(['kod', 'country', 'parent_id']);
        });

        $user = User::first();

        $kod = Kod::create([
            'user_id' => $user->id,
            'kod' => 'qr_theme',
            'name' => 'qr',
        ]);

        $kods = [
            [
                'sub' => 'qr_theme/matrix',
                'kod' => 'matrix',
                'name' => 'The Matrix',
            ],
            [
                'sub' => 'qr_theme/blackngold',
                'kod' => 'blackngold',
                'name' => 'Black & Gold',
            ],
            [
                'sub' => 'qr_theme/limepurple',
                'kod' => 'limepurple',
                'name' => 'Lime Purple',
            ],
            [
                'sub' => 'qr_theme/casio',
                'kod' => 'casio',
                'name' => 'Casio',
            ],
            [
                'sub' => 'qr_theme/radgrad',
                'kod' => 'radgrad',
                'name' => 'Rad Grad',
            ],
            [
                'sub' => 'qr_theme/foodie',
                'kod' => 'foodie',
                'name' => 'Foodie',
            ],
            [
                'sub' => 'qr_theme/magrove',
                'kod' => 'Magrove',
                'name' => 'Magrove',
            ],
            [
                'sub' => 'qr_theme/bluew',
                'kod' => 'bluew',
                'name' => 'Bluew',
            ],
            [
                'sub' => 'qr_theme/janco',
                'kod' => 'JaNCo',
                'name' => 'JaNCo',
            ],
        ];

        foreach ($kods as $k) {
            Kod::create([
                'user_id' => $user->id,
                'parent_id' => $kod->id,
                'sub' => $k['sub'],
                'kod' => $k['kod'],
                'name' => $k['name'],
            ]);
        }
    }
};
