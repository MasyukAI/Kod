<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Models\Kod;
use Illuminate\Support\HtmlString;

interface RendersQrCode
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function render(Kod $record, array $data, bool $isHub = false, ?string $tempLogo = null, ?string $link = null): HtmlString|string;
}
