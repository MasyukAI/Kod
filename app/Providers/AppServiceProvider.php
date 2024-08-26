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
            <!-- Imam Tracking Script -->
            <script defer src="{{ config(\'tracking.imam_url\') }}" data-website-id="41909376-53e1-4b75-94b4-883420b48968"></script>

            <!-- Matomo Tracking Script -->
            <script>
              var _paq = window._paq = window._paq || [];
              _paq.push(["setDocumentTitle", document.domain + "/" + document.title]);
              _paq.push(["setCookieDomain", "*.kod.to"]);
              _paq.push(["setDomains", ["*.kod.to"]]);
              _paq.push([\'trackPageView\']);
              _paq.push([\'enableLinkTracking\']);
              (function() {
                var u="{{ config(\'tracking.atom_url\') }}/";
                _paq.push([\'setTrackerUrl\', u + \'matomo.php\']);
                _paq.push([\'setSiteId\', \'1\']);
                var d = document, g = d.createElement(\'script\'), s = d.getElementsByTagName(\'script\')[0];
                g.async = true; g.src = u + \'matomo.js\'; s.parentNode.insertBefore(g, s);
              })();
            </script>
            <noscript><p><img referrerpolicy="no-referrer-when-downgrade" src="//{{ config(\'tracking.atom_url\') }}/matomo.php?idsite=1&amp;rec=1" style="border:0;" alt="" /></p></noscript>
        ');
            }
        );
    }
}
