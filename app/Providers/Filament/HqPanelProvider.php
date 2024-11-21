<?php

namespace App\Providers\Filament;

use App\Models\SocialiteUser;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use DutchCodingCompany\FilamentSocialite\FilamentSocialitePlugin;
use DutchCodingCompany\FilamentSocialite\Provider;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use TomatoPHP\FilamentUsers\FilamentUsersPlugin;

class HQPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('HQ')
            ->domain(config('filament.hq_domain'))
            ->path('')
            ->brandLogoHeight('2.5rem')
            ->darkMode(true, true)
            ->darkModeBrandLogo(asset('storage/images/logo.png'))
            ->favicon(asset('storage/images/favicon.ico'))
            ->login()
            ->colors([
                'gray' => '#081c15',
                'primary' => '#33cc33',
            ])
            ->discoverResources(in: app_path('Filament/Hq/Resources'), for: 'App\\Filament\\Hq\\Resources')
            ->resources([
                //                KodResource::class,
            ])
            ->discoverPages(in: app_path('Filament/Hq/Pages'), for: 'App\\Filament\\Hq\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Hq/Widgets'), for: 'App\\Filament\\Hq\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
            ])
            ->plugins([
                FilamentUsersPlugin::make(),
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
                FilamentShieldPlugin::make(),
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
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->maxContentWidth('full')
            ->databaseTransactions()
            ->topNavigation()
            ->viteTheme('resources/css/filament/hq/theme.css')
            ->spa();
    }
}
