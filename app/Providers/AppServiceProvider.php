<?php

namespace App\Providers;

use Filament\Support\Colors\Color;
use Filament\Support\Facades\FilamentColor;
use Illuminate\Database\Eloquent\Model;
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

        Relation::morphMap([
            'code' => 'App\Models\Code',
        ]);

        FilamentColor::register([
            //            'kod' => Color::hex('#9333E9'),
            'kod' => Color::hex('#9333ea'),

        ]);
    }

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }
}
