<?php

declare(strict_types=1);

namespace App\Providers;

use App\Auth\Providers\CachedEloquentUserProvider;
use App\Http\Responses\LogoutResponse;
use App\Models\Company;
use App\Models\Permission;
use App\Models\Role;
use BezhanSalleh\FilamentShield\FilamentShield;
use BezhanSalleh\PanelSwitch\PanelSwitch;
use Carbon\CarbonImmutable;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Http\Responses\Auth\Contracts\LogoutResponse as LogoutResponseContract;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Override;
use Spatie\Permission\PermissionRegistrar;

final class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register the cached auth provider
        Auth::provider('cachedEloquent', function (Application $app, array $config) {
            return new CachedEloquentUserProvider(
                $app['hash'],
                $config['model']
            );
        });

        $this->configureCommands();
        $this->configureModels();
        $this->configureDates();
        $this->configureUrls();
        $this->configureVite();

        app(PermissionRegistrar::class)
            ->setPermissionClass(Permission::class)
            ->setRoleClass(Role::class);

        setPermissionsTeamId(Company::first()?->id);

        FilamentShield::prohibitDestructiveCommands($this->app->isProduction());

        Pivot::unguard();

        Relation::morphMap([
            'kod' => \App\Models\Kod::class,
            'user' => \App\Models\User::class,
            'qr' => \App\Models\Qr::class,
        ]);

        TextInput::configureUsing(function (TextInput $input): void {
            $input->autocomplete(false);
            $input->extraAlpineAttributes(['@keydown.enter.prevent' => '']);
        });

        PanelSwitch::configureUsing(function (PanelSwitch $panelSwitch): void {
            $panelSwitch
                ->simple()
                ->excludes(function (): array {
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

        RichEditor::macro('tooltip', fn (string $tooltip) =>
            /** @phpstan-ignore method.notFound */
            $this->hintAction(
                Action::make('help')
                    ->icon('heroicon-o-question-mark-circle')
                    ->extraAttributes(['class' => 'text-gray-500'])
                    ->label('')
                    ->tooltip($tooltip)
            ));
    }

    /**
     * Register any application services.
     */
    #[Override]
    public function register(): void
    {
        parent::register();

        $this->app->bind(LogoutResponseContract::class, LogoutResponse::class);
    }

    /**
     * Configure the application's commands.
     */
    private function configureCommands(): void
    {
        DB::prohibitDestructiveCommands(
            $this->app->isProduction(),
        );
    }

    /**
     * Configure the application's dates.
     */
    private function configureDates(): void
    {
        Date::use(CarbonImmutable::class);
    }

    /**
     * Configure the application's models.
     */
    private function configureModels(): void
    {
        Model::unguard();

        Model::shouldBeStrict();

        Model::preventLazyLoading(! $this->app->isProduction());

        Model::handleLazyLoadingViolationUsing(function (Model $model, string $relation): void {
            $class = $model::class;

            info("Attempted to lazy load [{$relation}] on model [{$class}]");

            if (! $this->app->isProduction()) {
                dd($model, $relation);
            }
        });
    }

    /**
     * Configure the application's URLs.
     */
    private function configureUrls(): void
    {
        URL::forceScheme('https');
    }

    /**
     * Configure the application's Vite instance.
     */
    private function configureVite(): void
    {
        Vite::useAggressivePrefetching();
    }
}
