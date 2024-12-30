<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Kod;
use App\Models\Qr;
use Illuminate\Database\Seeder;

final class QrSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Fetch all Kod IDs and skip the first one
        $kodIds = Kod::query()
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
                'background_color' => '#2E2100',
                'is_gradient' => 1,
                'gradient_from' => '#FFD600',
                'gradient_to' => '#9E7300',
                'gradient_type' => 'radial',
                'is_eye_color' => 1,
                'eye_color_inner_0' => '#594001',
                'eye_color_outer_0' => '#9E7300',
                'eye_color_inner_1' => '#594001',
                'eye_color_outer_1' => '#9E7300',
                'eye_color_inner_2' => '#594001',
                'eye_color_outer_2' => '#9E7300',
                'merge' => 'blackngold.png',
            ],
            [
                'eye' => 'circle',
                'style' => 'square',
                'style_size' => null,
                'color' => null,
                'background_color' => '#D6F000',
                'is_gradient' => 1,
                'gradient_from' => '#7F57DD',
                'gradient_to' => '#3B198A',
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
                'color' => '#2A3D16',
                'background_color' => '#9DC66E',
                'is_gradient' => 0,
                'gradient_from' => null,
                'gradient_to' => null,
                'gradient_type' => null,
                'is_eye_color' => 1,
                'eye_color_inner_0' => '#4C692C',
                'eye_color_outer_0' => '#2A3D16',
                'eye_color_inner_1' => '#4C692C',
                'eye_color_outer_1' => '#2A3D16',
                'eye_color_inner_2' => '#4C692C',
                'eye_color_outer_2' => '#2A3D16',
                'merge' => 'casio.png',
            ],
            [
                'eye' => 'circle',
                'style' => 'round',
                'style_size' => null,
                'color' => null,
                'background_color' => '#E6E6E6',
                'is_gradient' => 1,
                'gradient_from' => '#156FAD',
                'gradient_to' => '#8A3E49',
                'gradient_type' => 'vertical',
                'is_eye_color' => 1,
                'eye_color_inner_0' => '#8A3E49',
                'eye_color_outer_0' => '#156FAD',
                'eye_color_inner_1' => '#8A3E49',
                'eye_color_outer_1' => '#156FAD',
                'eye_color_inner_2' => '#156FAD',
                'eye_color_outer_2' => '#8A3E49',
                'merge' => 'radgrad.png',
            ],
            [
                'eye' => 'pointy',
                'style' => 'dot',
                'style_size' => 0.90,
                'color' => '#EF1111',
                'background_color' => '#F8B220',
                'is_gradient' => 0,
                'gradient_from' => null,
                'gradient_to' => null,
                'gradient_type' => null,
                'is_eye_color' => 1,
                'eye_color_inner_0' => '#EF1111',
                'eye_color_outer_0' => '#1D4496',
                'eye_color_inner_1' => '#EF1111',
                'eye_color_outer_1' => '#1D4496',
                'eye_color_inner_2' => '#EF1111',
                'eye_color_outer_2' => '#1D4496',
                'merge' => 'foodie.png',
            ],
            [
                'eye' => 'circle',
                'style' => 'round',
                'style_size' => 0.70,
                'color' => null,
                'background_color' => '#123D1D',
                'is_gradient' => 1,
                'gradient_from' => '#BC2247',
                'gradient_to' => '#5D1B25',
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
                'color' => '#1749AE',
                'background_color' => null,
                'is_gradient' => 0,
                'gradient_from' => null,
                'gradient_to' => null,
                'gradient_type' => null,
                'is_eye_color' => 1,
                'eye_color_inner_0' => '#101010',
                'eye_color_outer_0' => '#1749AE',
                'eye_color_inner_1' => '#101010',
                'eye_color_outer_1' => '#1749AE',
                'eye_color_inner_2' => '#101010',
                'eye_color_outer_2' => '#1749AE',
                'merge' => 'matrix.png',
            ],
            [
                'eye' => 'pointy',
                'style' => 'square',
                'style_size' => 0.10,
                'color' => '#154B81',
                'background_color' => '#F9CD59',
                'is_gradient' => 0,
                'gradient_from' => null,
                'gradient_to' => null,
                'gradient_type' => null,
                'is_eye_color' => 1,
                'eye_color_inner_0' => '#0d0c0c',
                'eye_color_outer_0' => '#172234',
                'eye_color_inner_1' => '#0d0c0c',
                'eye_color_outer_1' => '#DA433F',
                'eye_color_inner_2' => '#DA433F',
                'eye_color_outer_2' => '#0d0c0c',
                'merge' => null,
            ],
        ];

        // Assign real Kod IDs to the `kod_id` field in $qrs
        foreach ($qrs as $index => $qr) {
            // Assign the next available Kod ID from the collection
            $qrs[$index]['kod_id'] = $kodIds[$index] ?? null; // Ensure no out-of-bounds error
            $qrs[$index]['is_theme'] = 1;
            $qrs[$index]['published_at'] = now();
        }

        // Insert the data into the Qr model
        foreach ($qrs as $qr) {
            Qr::create($qr);
        }
    }
}
