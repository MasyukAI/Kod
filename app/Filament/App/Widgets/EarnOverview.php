<?php

declare(strict_types=1);

namespace App\Filament\App\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

final class EarnOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $user = auth()->user();
        $allReferrals = $user->kods()->with(['firstReferrals', 'lastReferrals'])->get()
            ->flatMap(function ($kod) {
                return $kod->firstReferrals->merge($kod->lastReferrals);
            })->count();

        return [
            Stat::make('Sign Up', $allReferrals)
                ->color('success'),
        ];
    }
}
