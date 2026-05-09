<?php

declare(strict_types=1);

use App\Contracts\RendersQrCode;
use App\Filament\Hq\Pages\QrTheme;
use App\Models\Kod;
use Illuminate\Support\HtmlString;

it('uses the shared matrix logo when qr theme preview has no selected logo', function (): void {
    $kod = Kod::factory()->create();

    $renderer = new class implements RendersQrCode
    {
        /** @var array<int, array{data: array<string, mixed>, isHub: bool, link: ?string, tempLogo: ?string}> */
        public array $calls = [];

        public function render(Kod $record, array $data, bool $isHub = false, ?string $tempLogo = null, ?string $link = null): HtmlString|string
        {
            $this->calls[] = [
                'data' => $data,
                'isHub' => $isHub,
                'link' => $link,
                'tempLogo' => $tempLogo,
            ];

            return 'preview';
        }
    };

    $page = new QrTheme();
    $page->kod = $kod;
    $page->data = [
        'style' => 'round',
        'merge' => null,
    ];
    $page->tempLogo = null;
    $page->boot($renderer);

    expect($page->qr())->toBe('preview')
        ->and($renderer->calls)->toHaveCount(1)
        ->and($renderer->calls[0]['data']['merge'])->toBe('matrix.png')
        ->and($renderer->calls[0]['link'])->toBe('qr-design')
        ->and($renderer->calls[0]['tempLogo'])->toBeNull();
});
