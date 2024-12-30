<?php

declare(strict_types=1);

namespace App\Providers;

use App\Http\Responses\LogoutResponse;
use App\Models\Permission;
use App\Models\Role;
use BezhanSalleh\FilamentShield\FilamentShield;
use BezhanSalleh\PanelSwitch\PanelSwitch;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\TextInput;
use Filament\Http\Responses\Auth\Contracts\LogoutResponse as LogoutResponseContract;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Spatie\Permission\PermissionRegistrar;

final class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        app(PermissionRegistrar::class)
            ->setPermissionClass(Permission::class)
            ->setRoleClass(Role::class);

        FilamentShield::prohibitDestructiveCommands($this->app->isProduction());

        Model::unguard();

        Pivot::unguard();

        $this->app->isProduction() || Model::shouldBeStrict();

        Model::preventLazyLoading(! $this->app->isProduction());

        Model::handleLazyLoadingViolationUsing(function (Model $model, string $relation) {
            $class = $model::class;

            info("Attempted to lazy load [{$relation}] on model [{$class}]");

            if (! $this->app->isProduction()) {
                dd($model);
                //                dd("Attempted to lazy load [{$relation}] on model [{$class}]");
            }
        });

        Relation::morphMap([
            'kod' => 'App\Models\Kod',
            'user' => 'App\Models\User',
            'qr' => 'App\Models\Qr',
        ]);

        TextInput::configureUsing(function (TextInput $input) {
            $input->autocomplete(false);
            $input->extraAlpineAttributes(['@keydown.enter.prevent' => '']);
        });

        PanelSwitch::configureUsing(function (PanelSwitch $panelSwitch) {
            $panelSwitch
                ->labels([
                    'company' => 'Teams',
                    'hq' => 'HQ',
                ]);
        });

        Field::macro('tooltip', function (string $tooltip) {
            return $this->hintAction(
                Action::make('help')
                    ->icon('heroicon-o-question-mark-circle')
                    ->extraAttributes(['class' => 'text-gray-500'])
                    ->label('')
                    ->tooltip($tooltip)
            );
        });

        Vite::prefetch(concurrency: 3);
        //        PostHog::init(
        //            'phc_ezgklWdscnBRgTzwZexqwR2i3nGCR7mMQZglJ5VCBwR',
        //            [
        //                'host' => 'https://us.i.posthog.com',
        //            ]
        //        );
    }

    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(LogoutResponseContract::class, LogoutResponse::class);

        //        FilamentView::registerRenderHook(
        //            PanelsRenderHook::HEAD_END,
        //            function (): string {
        //                return Blade::render('
        //                    <script
        //                        defer
        //                        src="{{ config(\'tracking.imam_src\') }}"
        //                        data-website-id="{{ config(\'tracking.imam_website_id\') }}">
        //                    </script>
        //                    <script>
        //                      var _mtm = window._mtm = window._mtm || [];
        //                      _mtm.push({\'mtm.startTime\': (new Date().getTime()), \'event\': \'mtm.Start\'});
        //                      (function() {
        //                        var d=document, g=d.createElement(\'script\'), s=d.getElementsByTagName(\'script\')[0];
        //                        g.async=true; g.src="{{ config(\'tracking.atom_src\') }}"; s.parentNode.insertBefore(g,s);
        //                      })();
        //                    </script>
        //                ');
        //            }
        //        );
    }
}
