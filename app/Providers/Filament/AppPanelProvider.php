<?php

declare(strict_types=1);

namespace App\Providers\Filament;

use App\Filament\App\Pages\Auth\EditProfile;
use App\Filament\App\Pages\Auth\EmailVerification;
use App\Filament\App\Pages\Auth\Login;
use App\Filament\App\Pages\Auth\Register;
use App\Filament\App\Pages\Auth\RequestPasswordReset;
use App\Filament\App\Pages\ManageTimezone;
use App\Http\Middleware\JsFilamentData;
use Awcodes\LightSwitch\LightSwitchPlugin;
use DutchCodingCompany\FilamentDeveloperLogins\FilamentDeveloperLoginsPlugin;
use Filament\Enums\ThemeMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\MenuItem;
use Filament\Pages\Auth\EmailVerification\EmailVerificationPrompt;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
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
            ->id('app')
            ->default()
            ->domain(config('filament.app_domain'))
            ->path('')
            ->registration(Register::class)
            ->passwordReset(RequestPasswordReset::class)
            ->emailVerification(EmailVerification::class)
            ->profile(EditProfile::class)
            ->brandLogoHeight('2.5rem')
            ->darkMode()
            ->defaultThemeMode(ThemeMode::Light)
            ->brandLogo(Storage::url('images/ui/logo.png'))
            ->darkModeBrandLogo(Storage::url('images/ui/logo-dark.png'))
            ->favicon(Storage::url('images/ui/favicon.ico'))
            ->login(Login::class)
            ->colors([
                'gray' => '#081c15',
                'primary' => '#33cc33',
            ])
            ->userMenuItems([
                'profile' => MenuItem::make()
                    ->sort(1)
                    ->label('Profile')
                    ->icon('heroicon-o-user-circle')
                    ->url(static fn () => url(Profile::getUrl())),
                'settings' => MenuItem::make()
                    ->label('Settings')
                    ->icon('gmdi-settings')
                    ->url(static fn () => url(ManageTimezone::getUrl())),
                MenuItem::make()
                    ->label('< kod >')
                    ->url(fn (): string => config('app.url'))
                    ->icon('zondicon-code'),
                //                'profile' => MenuItem::make()->label('Profile'),
                'logout' => MenuItem::make()->label('Log out'),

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
                ManageTimezone::class,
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
                LightSwitchPlugin::make(),
                //                FilamentThemeInspectorPlugin::make()
                //                    ->disabled(fn ():bool => app()->isProduction()),
                FilamentApexChartsPlugin::make(),
                FilamentDeveloperLoginsPlugin::make()
                    ->switchable(false)
                    ->enabled(app()->environment('local'))
                    ->users([
                        'Super' => 'super@kod.to',
                        'User' => 'user@kod.to',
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
            ->viteTheme('resources/css/filament/app/theme.css');
            // ->spa()
            // ->spaUrlExceptions([
            //     url('/kods/*/qr'),
            //     url('/kods/*/share'),
            // ]);
    }

    public function boot(): void
    {
        Route::domain(config('filament.app_domain'))->group(function (): void {
            // Move the Livewire update route inside the subdomain group
            Livewire::setUpdateRoute(function ($handle) {
                return Route::post('/livewire/update', $handle)
                    ->middleware('web')
                    ->name('app.livewire.update');
            });
        });

        //        Filament::registerRenderHook(
        //            PanelsRenderHook::USER_MENU_BEFORE,
        //            fn () => Livewire::mount('cart.cart-button')
        //        );

        FilamentView::registerRenderHook(
            PanelsRenderHook::RESOURCE_PAGES_MANAGE_RELATED_RECORDS_TABLE_BEFORE,
            fn () => view('filament.app.pages.hub.logo'),
            scopes: \App\Filament\App\Resources\KodResource\Pages\Hub::class,
        );

        FilamentView::registerRenderHook(
            PanelsRenderHook::RESOURCE_PAGES_MANAGE_RELATED_RECORDS_TABLE_AFTER,
            fn () => view('filament.app.pages.hub.footer'),
            scopes: \App\Filament\App\Resources\KodResource\Pages\Hub::class,
        );
    }
}
