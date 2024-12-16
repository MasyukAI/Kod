<?php

declare(strict_types=1);

namespace App\Infolists\Components;

use Filament\Forms\Components\Concerns\HasToggleColors;
use Filament\Forms\Components\Concerns\HasToggleIcons;
use Filament\Infolists\Components\Entry;
use Filament\Tables\Columns\Concerns\CanBeValidated;
use Filament\Tables\Columns\Concerns\CanUpdateState;

final class Toggle extends Entry
{
    use CanBeValidated;
    use CanUpdateState;
    use HasToggleColors;
    use HasToggleIcons;

    protected string $view = 'infolists.components.toggle';

    protected function setUp(): void
    {
        parent::setUp();

        //        $this->disabledClick();

        $this->rules(['boolean']);
    }
}
