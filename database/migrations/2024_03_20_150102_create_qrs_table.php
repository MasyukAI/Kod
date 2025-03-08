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
        Schema::create('qrs', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('qr_id')->nullable()->index();
            $table->foreignUlid('kod_id')->nullable()->index();
            $table->boolean('is_hub')->default(false);
            $table->boolean('is_theme')->default(false);
            $table->unsignedSmallInteger('size')->nullable();
            $table->integer('margin')->nullable();
            $table->string('eye')->nullable();
            $table->string('style')->nullable();
            $table->decimal('style_size')->nullable();
            $table->string('color')->nullable();
            $table->string('background_color')->nullable();
            $table->boolean('is_gradient')->nullable();
            $table->string('gradient_from')->nullable();
            $table->string('gradient_to')->nullable();
            $table->string('gradient_type')->nullable();
            $table->boolean('is_eye_color')->nullable();
            $table->string('eye_color_inner_0')->nullable();
            $table->string('eye_color_outer_0')->nullable();
            $table->string('eye_color_inner_1')->nullable();
            $table->string('eye_color_outer_1')->nullable();
            $table->string('eye_color_inner_2')->nullable();
            $table->string('eye_color_outer_2')->nullable();
            $table->string('merge')->nullable();
            $table->decimal('merge_percentage')->nullable();
            $table->string('encoding')->nullable();
            $table->string('error_correction')->nullable();
            $table->dateTime('published_at')->nullable();
            $table->timestamps();
        });

//        Schema::table('qrs', function (Blueprint $table): void {
//            $table->foreignUlid('qr_id')->nullable()->change()->index()->constrained('qrs');
//        });

        // Fetch all Kod IDs and skip the first one
        $kodIds = DB::table('kods')
            ->orderBy('id') // Ensure IDs are in order
            ->pluck('id') // Get only the IDs
            ->skip(1) // Skip the first record from Kod
            ->values(); // Reset the index

        $qrs = [
            [
                'eye' => 'circle',
                'style' => 'dot',
                'style_size' => 0.70,
                'color' => null,
                'background_color' => '#000d00',
                'is_gradient' => 1,
                'gradient_from' => '#00ff00',
                'gradient_to' => '#016b01',
                'gradient_type' => 'radial',
                'is_eye_color' => 0,
                'eye_color_inner_0' => null,
                'eye_color_outer_0' => null,
                'eye_color_inner_1' => null,
                'eye_color_outer_1' => null,
                'eye_color_inner_2' => null,
                'eye_color_outer_2' => null,
                'merge' => 'matrix.png',
            ],
            [
                'eye' => 'pointy',
                'style' => 'round',
                'style_size' => 0.90,
                'color' => null,
                'background_color' => '#2e2100',
                'is_gradient' => 1,
                'gradient_from' => '#ffd600',
                'gradient_to' => '#9e7300',
                'gradient_type' => 'radial',
                'is_eye_color' => 1,
                'eye_color_inner_0' => '#594001',
                'eye_color_outer_0' => '#9e7300',
                'eye_color_inner_1' => '#594001',
                'eye_color_outer_1' => '#9e7300',
                'eye_color_inner_2' => '#594001',
                'eye_color_outer_2' => '#9e7300',
                'merge' => 'blackngold.png',
            ],
            [
                'eye' => 'circle',
                'style' => 'square',
                'style_size' => null,
                'color' => null,
                'background_color' => '#d6f000',
                'is_gradient' => 1,
                'gradient_from' => '#7f57dd',
                'gradient_to' => '#3b198a',
                'gradient_type' => 'radial',
                'is_eye_color' => 0,
                'eye_color_inner_0' => null,
                'eye_color_outer_0' => null,
                'eye_color_inner_1' => null,
                'eye_color_outer_1' => null,
                'eye_color_inner_2' => null,
                'eye_color_outer_2' => null,
                'merge' => 'limepurple.png',
            ],
            [
                'eye' => 'square',
                'style' => 'square',
                'style_size' => null,
                'color' => '#2a3d16',
                'background_color' => '#9dc66e',
                'is_gradient' => 0,
                'gradient_from' => null,
                'gradient_to' => null,
                'gradient_type' => null,
                'is_eye_color' => 1,
                'eye_color_inner_0' => '#4c692c',
                'eye_color_outer_0' => '#2a3d16',
                'eye_color_inner_1' => '#4c692c',
                'eye_color_outer_1' => '#2a3d16',
                'eye_color_inner_2' => '#4c692c',
                'eye_color_outer_2' => '#2a3d16',
                'merge' => 'casio.png',
            ],
            [
                'eye' => 'circle',
                'style' => 'round',
                'style_size' => null,
                'color' => null,
                'background_color' => '#e6e6e6',
                'is_gradient' => 1,
                'gradient_from' => '#156fad',
                'gradient_to' => '#8a3e49',
                'gradient_type' => 'vertical',
                'is_eye_color' => 1,
                'eye_color_inner_0' => '#8a3e49',
                'eye_color_outer_0' => '#156fad',
                'eye_color_inner_1' => '#8a3e49',
                'eye_color_outer_1' => '#156fad',
                'eye_color_inner_2' => '#156fad',
                'eye_color_outer_2' => '#8a3e49',
                'merge' => 'radgrad.png',
            ],
            [
                'eye' => 'pointy',
                'style' => 'dot',
                'style_size' => 0.90,
                'color' => '#ef1111',
                'background_color' => '#f8b220',
                'is_gradient' => 0,
                'gradient_from' => null,
                'gradient_to' => null,
                'gradient_type' => null,
                'is_eye_color' => 1,
                'eye_color_inner_0' => '#ef1111',
                'eye_color_outer_0' => '#1d4496',
                'eye_color_inner_1' => '#ef1111',
                'eye_color_outer_1' => '#1d4496',
                'eye_color_inner_2' => '#ef1111',
                'eye_color_outer_2' => '#1d4496',
                'merge' => 'foodie.png',
            ],
            [
                'eye' => 'circle',
                'style' => 'round',
                'style_size' => 0.70,
                'color' => null,
                'background_color' => '#123d1d',
                'is_gradient' => 1,
                'gradient_from' => '#bc2247',
                'gradient_to' => '#5d1b25',
                'gradient_type' => 'radial',
                'is_eye_color' => 0,
                'eye_color_inner_0' => null,
                'eye_color_outer_0' => null,
                'eye_color_inner_1' => null,
                'eye_color_outer_1' => null,
                'eye_color_inner_2' => null,
                'eye_color_outer_2' => null,
                'merge' => 'magrove.png',
            ],
            [
                'eye' => 'circle',
                'style' => 'square',
                'style_size' => 0.50,
                'color' => '#1749ae',
                'background_color' => null,
                'is_gradient' => 0,
                'gradient_from' => null,
                'gradient_to' => null,
                'gradient_type' => null,
                'is_eye_color' => 1,
                'eye_color_inner_0' => '#101010',
                'eye_color_outer_0' => '#1749ae',
                'eye_color_inner_1' => '#101010',
                'eye_color_outer_1' => '#1749ae',
                'eye_color_inner_2' => '#101010',
                'eye_color_outer_2' => '#1749ae',
                'merge' => 'matrix.png',
            ],
            [
                'eye' => 'pointy',
                'style' => 'square',
                'style_size' => 0.10,
                'color' => '#154b81',
                'background_color' => '#f9cd59',
                'is_gradient' => 0,
                'gradient_from' => null,
                'gradient_to' => null,
                'gradient_type' => null,
                'is_eye_color' => 1,
                'eye_color_inner_0' => '#0d0c0c',
                'eye_color_outer_0' => '#172234',
                'eye_color_inner_1' => '#0d0c0c',
                'eye_color_outer_1' => '#da433f',
                'eye_color_inner_2' => '#da433f',
                'eye_color_outer_2' => '#0d0c0c',
                'merge' => null,
            ],
        ];

        // Assign real Kod IDs to the `kod_id` field in $qrs
        foreach ($qrs as $index => $qr) {
            // Assign the next available Kod ID from the collection
            $qrs[$index]['id'] = (string) Str::ulid();
            $qrs[$index]['kod_id'] = $kodIds[$index] ?? null; // Ensure no out-of-bounds error
            $qrs[$index]['is_theme'] = 1;
            $qrs[$index]['published_at'] = now();
        }

        // Insert the data into the Qr model
        DB::table('qrs')->insert($qrs);
    }
};
