<?php

declare(strict_types=1);

namespace App\Livewire\App;

use Livewire\Attributes\Lazy;

#[Lazy]
final class HubQrKod extends QrKod
{
    public string $link = '';

    public bool $is_hub = true;
}
