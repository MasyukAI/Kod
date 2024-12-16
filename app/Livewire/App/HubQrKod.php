<?php

declare(strict_types=1);

namespace App\Livewire\App;

use App\Models\Qr;
use Livewire\Attributes\Lazy;

#[Lazy]
final class HubQrKod extends QrKod
{
    public function mount(): void
    {
        $data = Qr::where('kod_id', $this->record->id)
            ->where('is_theme', false)
            ->where('is_hub', true)
            ->first();

        if ($data) {
            $this->form->fill($data->toArray());
        } else {
            $this->form->fill();
        }
    }
}
