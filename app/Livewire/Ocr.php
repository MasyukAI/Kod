<?php

declare(strict_types=1);

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;

final class Ocr extends Component
{
    #[On('kod-detected')]
    public function handleKodDetected(array $kods): void
    {
        // Handle detected kods
        if (count($kods) > 1) {
            $this->dispatch('multiple-kods-detected', $kods);
        } else {
            redirect()->to(config('app.url').'/'.$kods[0].'?ocr');
        }
    }
}
