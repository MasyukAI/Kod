<?php

declare(strict_types=1);

namespace App\Providers\Filament;

use App\Filament\App\Pages\Auth\EditProfile;
use App\Filament\App\Pages\Auth\Login;
use App\Http\Middleware\JsFilamentData;
use App\Models\SocialiteUser;
use CodeWithDennis\FilamentThemeInspector\FilamentThemeInspectorPlugin;
use DutchCodingCompany\FilamentDeveloperLogins\FilamentDeveloperLoginsPlugin;
use DutchCodingCompany\FilamentSocialite\FilamentSocialitePlugin;
use DutchCodingCompany\FilamentSocialite\Provider;
use Filament\Enums\ThemeMode;
use Filament\Facades\Filament;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\MenuItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Leandrocfe\FilamentApexCharts\FilamentApexChartsPlugin;
use Livewire\Livewire;
use Wallo\FilamentCompanies\Pages\User\PersonalAccessTokens;
use Wallo\FilamentCompanies\Pages\User\Profile;

final class AppPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('app')
            ->domain(config('filament.app_domain'))
            ->path('')
            ->registration()
            ->profile(EditProfile::class)
//            ->tenant(Company::class)
            ->brandLogoHeight('2.5rem')
            ->darkMode(true)
            ->defaultThemeMode(ThemeMode::Dark)
            ->brandLogo(Storage::url('images/ui/logo.png?v=1.2'))
            ->darkModeBrandLogo(Storage::url('images/ui/logo-dark.png'))
            ->favicon(Storage::url('images/ui/favicon.ico'))
            ->login(Login::class)
            ->colors([
                'gray' => '#081c15',
                'primary' => '#33cc33',
            ])
            ->userMenuItems([
                MenuItem::make()
                    ->label(config('filament.domain'))
                    ->url(fn (): string => config('app.url'))
                    ->icon('heroicon-o-cog-6-tooth'),
                //                'profile' => MenuItem::make()->label('Profile'),
                'logout' => MenuItem::make()->label('Log out'),
                'profile' => MenuItem::make()
                    ->label('Profile')
                    ->icon('heroicon-o-user-circle')
                    ->url(static fn () => url(Profile::getUrl())),
                MenuItem::make()
                    ->visible(fn () => Auth::user()->personalCompany())
                    ->label('Company P')
                    ->icon('heroicon-o-building-office')
                    ->url(static fn () => url(Dashboard::getUrl(panel: 'company', tenant: Auth::user()->personalCompany()))),
                MenuItem::make()
                    ->visible(fn () => ! Auth::user()->personalCompany())
                    ->label('Company No')
                    ->icon('heroicon-o-building-office')
                    ->url(static fn () => 'https://teams.kod.test'),
            ])
//            ->navigationItems([
//                NavigationItem::make('Personal Access Tokens')
//                    ->label(static fn (): string => __('filament-companies::default.navigation.links.tokens'))
//                    ->icon('heroicon-o-key')
//                    ->url(static fn () => url(PersonalAccessTokens::getUrl())),
//            ])
            ->discoverResources(in: app_path('Filament/App/Resources'), for: 'App\\Filament\\App\\Resources')
            ->discoverPages(in: app_path('Filament/App/Pages'), for: 'App\\Filament\\App\\Pages')
            ->resources([

            ])
            ->pages([
                Profile::class,
                PersonalAccessTokens::class,
            ])
            ->discoverWidgets(in: app_path('Filament/App/Widgets'), for: 'App\\Filament\\App\\Widgets')
            ->widgets([

            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
                JsFilamentData::class,
            ])
            ->plugins([
                FilamentThemeInspectorPlugin::make()
                    ->disabled(fn () => ! app()->hasDebugModeEnabled()),
                FilamentApexChartsPlugin::make(),
                FilamentSocialitePlugin::make()
                    // (required) Add providers corresponding with providers in `config/services.php`.
                    ->providers([
                        // Create a provider 'gitlab' corresponding to the Socialite driver with the same name.
                        Provider::make('github')
                            ->label('Github')
                            ->icon('fab-github')
                            ->scopes(['read:user'])
                            ->color(Color::hex('#2f2a6b'))
                            ->outlined(false),
                        Provider::make('google')
                            ->label('Google')
                            ->icon('fab-google')
                            ->scopes(['openid', 'profile', 'email'])
                            ->color(Color::hex('#2f2a6b'))
                            ->outlined(false),
                    ])
                    // (optional) Enable/disable registration of new (socialite-) users.
                    ->registration()
                    ->socialiteUserModelClass(SocialiteUser::class),
                //                    // (optional) Enable/disable registration of new (socialite-) users using a callback.
                //                    // In this example, a login flow can only continue if there exists a user (Authenticatable) already.
                //                    ->registration(fn (string $provider, SocialiteUserContract $oauthUser, ?Authenticatable $user) => (bool) $user)
                //                    // (optional) Change the associated model class.
                //                    ->userModelClass(\App\Models\User::class),
                //                FilamentShieldPlugin::make(),
                FilamentDeveloperLoginsPlugin::make()
                    ->switchable(false)
                    ->enabled(app()->environment('local'))
                    ->users([
                        'Admin' => 'saiffil@maxx.my',
                        'User' => 'fariz@maxx.my',
                    ]),
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn (): string => Blade::render("@vite('resources/js/app.js')")
            )
            ->maxContentWidth('full')
            ->topNavigation()
            ->breadcrumbs(false)
            ->databaseTransactions()
            ->viteTheme('resources/css/filament/app/theme.css')
            ->spa();
    }

    public function boot()
    {
        Filament::registerRenderHook(
            PanelsRenderHook::USER_MENU_BEFORE,
            fn () => Livewire::mount('cart.cart-button')
        );

        FilamentView::registerRenderHook(
            PanelsRenderHook::RESOURCE_PAGES_MANAGE_RELATED_RECORDS_TABLE_BEFORE,
            fn () => view('filament.app.pages.hub.logo'),
            scopes: \App\Filament\App\Resources\KodResource\Pages\Hub::class,
        );

    }
}
