<?php

declare(strict_types=1);

namespace App\Filament\App\Widgets;

use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Override;

final class EarnOverview extends BaseWidget
{
    #[Override]
    protected function getStats(): array
    {
        /** @var User|null $user */
        $user = auth()->user();

        if (! $user) {
            return [
                Stat::make('Sign Up', 0)
                    ->color('success'),
            ];
        }

        /** @var EloquentCollection<int, \App\Models\Kod> $kods */
        $kods = $user->kods()->with(['firstReferrals', 'lastReferrals'])->get();

        $allReferrals = $kods
            ->map(static fn (\App\Models\Kod $kod): int => $kod->firstReferrals->count() + $kod->lastReferrals->count())
            ->sum();

        return [
            Stat::make('Sign Up', $allReferrals)
                ->color('success'),
        ];
    }
}
