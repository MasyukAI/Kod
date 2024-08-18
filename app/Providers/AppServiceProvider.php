<?php

namespace App\Providers;

use Filament\Support\Colors\Color;
use Filament\Support\Facades\FilamentColor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::unguard();

        Pivot::unguard();

        Relation::morphMap([
            'kod' => 'App\Models\Kod',
        ]);
    }

    /**
     * Register any application services.
     */
    public function register(): void
    {
        FilamentColor::register([
            'whiteish' => Color::hex('#FFFFFF'),
            // ...
        ]);
    }
}
