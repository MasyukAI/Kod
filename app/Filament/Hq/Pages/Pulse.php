<?php

declare(strict_types=1);

namespace App\Filament\Hq\Pages;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Pages\Dashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersAction;
use Filament\Support\Enums\Size;
use Filament\Widgets\Widget;
use Override;

final class Pulse extends Dashboard
{
    use HasFiltersAction;

    protected static string $routePath = 'pulse';

    protected static ?string $title = 'Pulse';

    protected static ?int $navigationSort = 15;

    #[Override]
    public function getColumns(): int
    {
        return 12;
    }

    #[Override]
    public function getWidgets(): array
    {
        $widgets = [
            'Dotswan\\FilamentLaravelPulse\\Widgets\\PulseServers',
            'Dotswan\\FilamentLaravelPulse\\Widgets\\PulseCache',
            'Dotswan\\FilamentLaravelPulse\\Widgets\\PulseExceptions',
            'Dotswan\\FilamentLaravelPulse\\Widgets\\PulseUsage',
            'Dotswan\\FilamentLaravelPulse\\Widgets\\PulseQueues',
            'Dotswan\\FilamentLaravelPulse\\Widgets\\PulseSlowQueries',
            'Dotswan\\FilamentLaravelPulse\\Widgets\\PulseSlowRequests',
            'Dotswan\\FilamentLaravelPulse\\Widgets\\PulseSlowOutGoingRequests',
        ];

        /** @var array<class-string<Widget>> $resolvedWidgets */
        $resolvedWidgets = array_values(array_filter(
            $widgets,
            class_exists(...)
        ));

        return $resolvedWidgets;
    }

    #[Override]
    protected function getHeaderActions(): array
    {
        return [
            ActionGroup::make([
                Action::make('1h')
                    ->action(fn () => $this->redirect(route('filament.manager.pages.dashboard'))),
                Action::make('24h')
                    ->action(fn () => $this->redirect(route('filament.manager.pages.dashboard', ['period' => '24_hours']))),
                Action::make('7d')
                    ->action(fn () => $this->redirect(route('filament.manager.pages.dashboard', ['period' => '7_days']))),
            ])
                ->label(__('Filter'))
                ->icon('heroicon-m-funnel')
                ->size(Size::Small)
                ->color('gray')
                ->button(),
        ];
    }
}
