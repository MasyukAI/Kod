<?php

declare(strict_types=1);

namespace App\Infolists\Components;

use Filament\Infolists\Components\Entry;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

final class QrCodeEntry extends Entry
{
    protected string $view = 'infolists.components.qr-code-entry';

    public function code()
    {
        return QrCode::size(300)->eye('circle')->generate('SOMETHING');
    }
}
