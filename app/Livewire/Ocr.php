<?php

declare(strict_types=1);

namespace App\Livewire;

use Livewire\Component;

final class Ocr extends Component
{
    protected $listeners = [
        'kod-detected' => 'handleKodDetected',
    ];

    public function handleKodDetected($kod): void
    {
        redirect()->to(config('app.url').'/'.$kod.'?ocr');
    }

    public function render()
    {
        return view('livewire.ocr'); // Pass to view
    }
}
