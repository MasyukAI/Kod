<?php

declare(strict_types=1);

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;

final class Ocr extends Component
{
    #[On('kod-detected')]
    public function handleKodDetected($kod): void
    {
        redirect()->to(config('app.url').'/'.$kod.'?ocr');
    }
}
