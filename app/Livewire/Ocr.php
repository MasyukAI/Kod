<?php

declare(strict_types=1);

namespace App\Livewire;

use Illuminate\Support\Facades\Log;
use Livewire\Attributes\On;
use Livewire\Component;

final class Ocr extends Component
{
    #[On('kod-detected')]
    public function handleKodDetected(array $kods): void
    {
        Log::debug('Ocr.php: handleKodDetected method called', ['kods' => $kods]);

        // Handle detected kods
        if (count($kods) > 1) {
            $this->dispatch('multiple-kods-detected', $kods);
        } else {
            redirect()->to(config('app.url').'/'.$kods[0].'?image');
        }
    }
}
