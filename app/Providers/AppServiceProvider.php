<?php

declare(strict_types=1);

namespace App\Providers;

use App\Http\Responses\LogoutResponse;
use App\Models\Permission;
use App\Models\Role;
use BezhanSalleh\FilamentShield\FilamentShield;
use BezhanSalleh\PanelSwitch\PanelSwitch;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\RichEditor;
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
                dd($model, $relation);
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
                ->simple()
                ->excludes(function () {
                    if (auth()->user()->hasAnyRole(['super', 'hq'])) {
                        return [];
                    }

                    return ['hq', 'directory'];
                })
                ->labels([
                    'app' => 'Personal',
                    'company' => 'Teams',
                    'hq' => 'HQ',
                ]);
        });

        RichEditor::macro('tooltip', function (string $tooltip) {
            /** @phpstan-ignore-next-line */
            return $this->hintAction(
                Action::make('help')
                    ->icon('heroicon-o-question-mark-circle')
                    ->extraAttributes(['class' => 'text-gray-500'])
                    ->label('')
                    ->tooltip($tooltip)
            );
        });

        Vite::prefetch(concurrency: 3);
    }

    /**
     * Register any application services.
     */
    public function register(): void
    {
        parent::register();

        $this->app->bind(LogoutResponseContract::class, LogoutResponse::class);
    }
}
