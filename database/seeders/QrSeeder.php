<?php

namespace Database\Seeders;

use App\Models\Qr;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class QrSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Qr::create([
            'id' => 1,
            'kod_id' => 2,
            'is_hub' => 0,
            'is_theme' => 1,
            'size' => null,
            'margin' => null,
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
            'merge' => 'https://raw.githubusercontent.com/umarmaxx/kod/main/qr/matrix3d.png',
            'merge_percentage' => 0.25,
            'encoding' => null,
            'error_correction' => null,
            'created_at' => Carbon::parse('2024-08-05 11:53:15'),
            'updated_at' => Carbon::parse('2024-08-14 16:16:07'),
            'deleted_at' => null,
        ]);
    }
}
