<?php

declare(strict_types=1);

namespace App\Providers;

use App\Http\Responses\LogoutResponse;
use App\Models\Action;
use App\Models\Company;
use App\Models\ConnectedAccount;
use App\Models\Country;
use App\Models\Hub;
use App\Models\HubZone;
use App\Models\Kod;
use App\Models\KodLog;
use App\Models\KodLogSession;
use App\Models\Permission;
use App\Models\Qr;
use App\Models\Role;
use App\Models\Timezone;
use App\Models\User;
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

final class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureCommands();
        $this->configureModels();
        $this->configureDates();
        $this->configureUrls();
        $this->configureVite();

        app(PermissionRegistrar::class)
            ->setPermissionClass(Permission::class)
            ->setRoleClass(Role::class);

        if (Schema::hasTable('companies')) {
            $companyId = Company::first()?->id;

            if ($companyId) {
                $permissionRegistrar = app(PermissionRegistrar::class);

                // Log the cache key and current cached value
                logger()->debug('Permission cache debug', [
                    'cache_key' => $permissionRegistrar->getCacheKey(),
                    'cached_permissions' => cache()->get($permissionRegistrar->getCacheKey()),
                    'setting_company_id' => $companyId
                ]);

                setPermissionsTeamId($companyId);

                // Log after setting to verify cache update
                logger()->debug('Permission cache after set', [
                    'cache_key' => $permissionRegistrar->getCacheKey(),
                    'cached_permissions' => cache()->get($permissionRegistrar->getCacheKey()),
                    'company_id' => $companyId
                ]);
            }
        }

        PanelSwitch::configureUsing(function (PanelSwitch $panelSwitch): void {
            $panelSwitch
                ->visible(fn (): bool => (bool) auth()->user()->hasAnyRole(['super', 'hq']))
                ->simple()
                ->excludes(function (): array {
                    if (auth()->user()->hasAnyRole(['super', 'hq'])) {
                        return ['directory', 'knowledge-base'];
                    }

                    return ['hq', 'directory', 'knowledge-base'];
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
            'action' => Action::class,
            'company' => Company::class,
            'connected_account' => ConnectedAccount::class,
            'country' => Country::class,
            'hub' => Hub::class,
            'hub_zone' => HubZone::class,
            'kod' => Kod::class,
            'kod_log' => KodLog::class,
            'kod_log_session' => KodLogSession::class,
            'permission' => Permission::class,
            'qr' => Qr::class,
            'role' => Role::class,
            'timezone' => Timezone::class,
            'user' => User::class,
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
            fn (KnowledgeBasePanel $panel): KnowledgeBasePanel => $panel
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

            info("Attempted to lazy load [$relation] on model [$class]");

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
