<?php

declare(strict_types=1);

namespace App\Providers;

use App\Http\Responses\LogoutResponse;
use App\Models\Company;
use App\Models\Permission;
use App\Models\Role;
use BezhanSalleh\FilamentShield\FilamentShield;
use BezhanSalleh\PanelSwitch\PanelSwitch;
use Carbon\CarbonImmutable;
use Filament\Forms\Components\TextInput;
use Filament\Http\Responses\Auth\Contracts\LogoutResponse as LogoutResponseContract;
use Guava\FilamentKnowledgeBase\Filament\Panels\KnowledgeBasePanel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Override;
use Spatie\Permission\PermissionRegistrar;
use Tapp\FilamentAuditing\RelationManagers\AuditsRelationManager;

final class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Temporary solution, revisit github issue
        class_alias(AuditsRelationManager::class, 'tapp.filament-auditing.relation-managers.audits-relation-manager');

        // Register the cached auth provider
        //        Auth::provider('cachedEloquent', function (Application $app, array $config) {
        //            return new CachedEloquentUserProvider(
        //                $app['hash'],
        //                $config['model']
        //            );
        //        });

        $this->configureCommands();
        $this->configureModels();
        $this->configureDates();
        $this->configureUrls();
        $this->configureVite();

        app(PermissionRegistrar::class)
            ->setPermissionClass(Permission::class)
            ->setRoleClass(Role::class);

        if (Schema::hasTable('companies')) {
            setPermissionsTeamId(Company::first()?->id);
        }

        PanelSwitch::configureUsing(function (PanelSwitch $panelSwitch): void {
            $panelSwitch
                ->visible(function (): bool {
                    if (auth()->user()->hasAnyRole(['super', 'hq'])) {
                        return true;
                    }

                    return false;
                })
                ->simple()
                ->excludes(function (): array {
                    if (auth()->user()->hasAnyRole(['super', 'hq'])) {
                        return ['directory','knowledge-base','company'];
                    }

                    return ['hq', 'directory','knowledge-base'];
                })
                ->labels([
                    'app' => 'Personal',
                    'company' => 'Teams',
                    'hq' => 'HQ',
                ]);
        });

        FilamentShield::prohibitDestructiveCommands($this->app->isProduction());

        Pivot::unguard();

        Relation::morphMap([
            'action' => \App\Models\Action::class,
            'company' => \App\Models\Company::class,
            'connected_account' => \App\Models\ConnectedAccount::class,
            'country' => \App\Models\Country::class,
            'hub' => \App\Models\Hub::class,
            'hub_zone' => \App\Models\HubZone::class,
            'kod' => \App\Models\Kod::class,
            'kod_log' => \App\Models\KodLog::class,
            'kod_log_session' => \App\Models\KodLogSession::class,
            'permission' => \App\Models\Permission::class,
            'qr' => \App\Models\Qr::class,
            'role' => \App\Models\Role::class,
            'timezone' => \App\Models\Timezone::class,
            'user' => \App\Models\User::class,
        ]);

        TextInput::configureUsing(function (TextInput $input): void {
            $input->autocomplete(false);
            $input->extraAlpineAttributes(['@keydown.enter.prevent' => '']);
        });
    }

    /**
     * Register any application services.
     */
    #[Override]
    public function register(): void
    {
        parent::register();

        KnowledgeBasePanel::configureUsing(
            fn (KnowledgeBasePanel $panel) => $panel
                ->viteTheme('resources/css/filament/app/theme.css')
        );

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
