<?php

declare(strict_types=1);

namespace App\Providers;

use App\Contracts\RendersQrCode;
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
use App\Models\PersonalAccessToken;
use App\Models\Qr;
use App\Models\Role;
use App\Models\Timezone;
use App\Models\User;
use App\Services\QrCodeRenderer;
use BezhanSalleh\FilamentShield\FilamentShield;
use BezhanSalleh\PanelSwitch\PanelSwitch;
use Carbon\CarbonImmutable;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Database\LazyLoadingViolationException;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Laravel\Sanctum\Sanctum;
use Override;
use Spatie\Permission\PermissionRegistrar;
use Throwable;

final class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Blade::anonymousComponentPath(resource_path('views/components/layouts'), 'layouts');
        View::addNamespace('layouts', resource_path('views/components/layouts'));

        $this->configureCommands();
        $this->configureModels();
        $this->configureDates();
        $this->configureUrls();
        $this->configureVite();

        Sanctum::usePersonalAccessTokenModel(PersonalAccessToken::class);

        resolve(PermissionRegistrar::class)
            ->setPermissionClass(Permission::class)
            ->setRoleClass(Role::class);

        $this->configurePermissionTeams();

        PanelSwitch::configureUsing(function (PanelSwitch $panelSwitch): void {
            $panelSwitch
                ->simple()
                ->panels(function (): array {
                    $user = auth()->user();

                    if (! $user) {
                        return [];
                    }

                    if ($user->hasAnyRole(['super', 'hq'])) {
                        return ['app', 'company', 'hq'];
                    }

                    return ['app', 'company'];
                })
                ->labels([
                    'app' => 'Personal',
                    'company' => 'Teams',
                    'hq' => 'HQ',
                ]);
        });

        resolve(FilamentShield::class)->prohibitDestructiveCommands($this->app->isProduction());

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

        //        KnowledgeBasePanel::configureUsing(
        //            fn (KnowledgeBasePanel $panel): KnowledgeBasePanel => $panel
        //                ->viteTheme('resources/css/filament/app/theme.css')
        //        );

        $this->app->bind(RendersQrCode::class, QrCodeRenderer::class);
        $this->app->bind(\Filament\Auth\Http\Responses\Contracts\LogoutResponse::class, LogoutResponse::class);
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
     * Configure the active permission team when the database is available.
     */
    private function configurePermissionTeams(): void
    {
        try {
            if (! Schema::hasTable('companies')) {
                return;
            }

            $companyId = Config::get('filament-shield.default_company_id') ?? Company::query()->first()?->id;

            setPermissionsTeamId($companyId);
        } catch (Throwable $exception) {
            if ($this->app->runningInConsole() || $this->app->runningUnitTests()) {
                return;
            }

            throw $exception;
        }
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
                throw new LazyLoadingViolationException($model, $relation);
            }
        });

        Model::automaticallyEagerLoadRelationships();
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
