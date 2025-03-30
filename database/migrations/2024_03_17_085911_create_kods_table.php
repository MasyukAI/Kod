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
        // 1. Ensure the citext extension is enabled in PostgreSQL
        // This should be done first so the type is available.
        DB::statement('CREATE EXTENSION IF NOT EXISTS citext;');

        // 2. Create the table using standard Blueprint methods
        // Define 'kod', 'sub', and 'country' as standard string types initially.
        Schema::create('kods', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('parent_id')->nullable()->constrained('kods')->nullOnDelete();
            $table->foreignUlid('user_id')->nullable()->index();
            $table->foreignUlid('company_id')->nullable()->index();
            $table->foreignId('preset_id')->nullable();

            // Define columns that will become citext as string first
            $table->string('kod', 33);
            $table->string('sub', 67)->nullable();
            $table->string('country', 2)->nullable();

            // Other columns
            $table->string('name', 255);
            $table->text('desc')->nullable();
            $table->boolean('is_active')->default(false)->index();
            $table->string('is_secure')->default(0); // Re-evaluate if boolean is more appropriate
            $table->boolean('is_premium')->default(false);
            $table->boolean('is_test')->default(false)->index();
            $table->boolean('is_private')->default(true)->index();
            $table->string('passcode')->nullable();
            $table->string('password')->nullable(); // Ensure hashing mechanism is in place
            $table->string('status')->nullable();
            $table->timestampTz('expires_at')->nullable();
            $table->timestampsTz();

            // These unique constraints will operate on the FINAL column types (citext)
            // making them automatically case-insensitive where citext columns are involved.
            $table->unique(['sub', 'country']); // Becomes case-insensitive for both columns
            $table->unique(['kod', 'country', 'parent_id']); // Becomes case-insensitive for 'kod' and 'country'
        });

        // 3. Alter the specific column types to citext using raw SQL statements
        // This runs after the table structure is initially created.

        // Statement for 'kod' column: Alter type and add constraint
        DB::statement('
            ALTER TABLE kods
                ALTER COLUMN kod TYPE citext,
                ADD CONSTRAINT kods_kod_length_check CHECK (length(kod) <= 33);
        ');

        // Statement for 'sub' column: Alter type and add constraint
        DB::statement('
            ALTER TABLE kods
                ALTER COLUMN sub TYPE citext,
                ADD CONSTRAINT kods_sub_length_check CHECK (length(sub) <= 67);
        ');

        // Statement for 'country' column: Alter type and add constraint
        DB::statement('
            ALTER TABLE kods
                ALTER COLUMN country TYPE citext,
                ADD CONSTRAINT kods_country_length_check CHECK (length(country) <= 2);
        ');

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
