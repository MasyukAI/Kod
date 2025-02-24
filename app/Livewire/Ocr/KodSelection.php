<?php

declare(strict_types=1);

namespace App\Livewire\Ocr;

use Livewire\Attributes\On;
use Livewire\Component;

final class KodSelection extends Component
{
    public array $multipleDetectedKods = [];

    #[On('multiple-kods-detected')]
    public function handleMultipleKodsDetected(array $multipleDetectedKods): void // Handler method
    {
        $this->multipleDetectedKods = $multipleDetectedKods; // Set the public property
        $this->dispatch('close-modal', id: 'kod-ocr-modal'); // Emit event
        $this->dispatch('open-modal', id: 'kod-selection-modal'); // Emit event
    }
}
