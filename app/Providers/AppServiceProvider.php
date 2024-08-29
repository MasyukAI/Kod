<?php

namespace App\Providers;

use Filament\Support\Colors\Color;
use Filament\Support\Facades\FilamentColor;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use PostHog\PostHog;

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

        PostHog::init(
            'phc_ezgklWdscnBRgTzwZexqwR2i3nGCR7mMQZglJ5VCBwR',
            [
                'host' => 'https://us.i.posthog.com',
            ]
        );
    }

    /**
     * Register any application services.
     */
    public function register(): void
    {
        FilamentColor::register([
            'whiteish' => Color::hex('#FFFFFF'),
        ]);

        FilamentView::registerRenderHook(
            PanelsRenderHook::HEAD_END,
            function (): string {
                return Blade::render('
                    <script
                        defer
                        src="{{ config(\'tracking.imam_src\') }}"
                        data-website-id="{{ config(\'tracking.imam_website_id\') }}">
                    </script>
                    <script>
                      var _mtm = window._mtm = window._mtm || [];
                      _mtm.push({\'mtm.startTime\': (new Date().getTime()), \'event\': \'mtm.Start\'});
                      (function() {
                        var d=document, g=d.createElement(\'script\'), s=d.getElementsByTagName(\'script\')[0];
                        g.async=true; g.src="{{ config(\'tracking.atom_src\') }}"; s.parentNode.insertBefore(g,s);
                      })();
                    </script>
                ');
            }
        );
    }
}
