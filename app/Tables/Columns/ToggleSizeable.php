<?php

declare(strict_types=1);

namespace App\Tables\Columns;

use Filament\Tables\Columns\ToggleColumn;

final class ToggleSizeable extends ToggleColumn
{
    protected string $view = 'tables.columns.toggle-sizeable';

    protected function setUp(): void
    {
        parent::setUp();

        // Set up the custom view and ensure proper configuration
        $this->view = 'tables.columns.toggle-sizeable';
    }
}
