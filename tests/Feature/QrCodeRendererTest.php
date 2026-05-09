<?php

declare(strict_types=1);

use App\Contracts\RendersQrCode;
use App\Models\Kod;

it('renders gradient qr codes as png blobs', function (): void {
    $kod = Kod::factory()->create([
        'kod' => 'gradient-test',
        'name' => 'Gradient Test',
    ]);

    $logoPath = tempnam(sys_get_temp_dir(), 'qr-logo-');

    expect($logoPath)->not->toBeFalse();

    $image = imagecreatetruecolor(1, 1);

    expect($image)->not->toBeFalse();

    expect(imagepng($image, $logoPath))->toBeTrue();
    imagedestroy($image);

    try {
        $qrCode = app(RendersQrCode::class)->render(
            record: $kod,
            data: [
                'style' => 'round',
                'eye' => 'pointy',
                'background_color' => '#2e2100',
                'is_gradient' => true,
                'gradient_from' => '#ffd600',
                'gradient_to' => '#9e7300',
                'gradient_type' => 'radial',
                'is_eye_color' => true,
                'eye_color_inner_0' => '#594001',
                'eye_color_outer_0' => '#9e7300',
                'eye_color_inner_1' => '#594001',
                'eye_color_outer_1' => '#9e7300',
                'eye_color_inner_2' => '#594001',
                'eye_color_outer_2' => '#9e7300',
                'merge_percentage' => '0.2',
            ],
            tempLogo: $logoPath,
            link: 'https://example.test/gradient-test',
        );

        expect(str_starts_with((string) $qrCode, "\x89PNG\r\n\x1a\n"))->toBeTrue();
    } finally {
        if (is_string($logoPath) && file_exists($logoPath)) {
            unlink($logoPath);
        }
    }
});
