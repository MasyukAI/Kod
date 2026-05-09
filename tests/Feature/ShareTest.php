<?php

declare(strict_types=1);

use App\Contracts\RendersQrCode;
use App\Livewire\Share;
use App\Models\Kod;
use Illuminate\Support\HtmlString;
use Livewire\Livewire;

it('renders share qr codes through the qr renderer service', function (): void {
    $kod = Kod::factory()->create([
        'kod' => 'share-test',
        'name' => 'Share Test',
    ]);

    $renderer = new class implements RendersQrCode
    {
        /** @var array<int, array{data: array<string, mixed>, isHub: bool, link: ?string}> */
        public array $calls = [];

        public function render(Kod $record, array $data, bool $isHub = false, ?string $tempLogo = null, ?string $link = null): HtmlString|string
        {
            $this->calls[] = [
                'data' => $data,
                'isHub' => $isHub,
                'link' => $link,
            ];

            return $isHub ? 'hub-rendered' : 'kod-rendered';
        }
    };

    app()->instance(RendersQrCode::class, $renderer);

    Livewire::test(Share::class, ['record' => $kod])
        ->assertSee('Kod QR')
        ->assertSee('Hub QR')
        ->assertSee(base64_encode('kod-rendered'))
        ->assertSee(base64_encode('hub-rendered'));

    expect(collect($renderer->calls)->contains(
        fn (array $call): bool => $call['isHub'] === false
            && $call['link'] === "https://kod.to/{$kod->kod}"
            && $call['data']['style'] === 'round'
            && $call['data']['eye'] === 'circle',
    ))->toBeTrue()->and(collect($renderer->calls)->contains(
        fn (array $call): bool => $call['isHub'] === true
            && $call['link'] === "https://kod.to/@{$kod->kod}"
            && $call['data']['style'] === 'round'
            && $call['data']['eye'] === 'circle',
    ))->toBeTrue();
});
