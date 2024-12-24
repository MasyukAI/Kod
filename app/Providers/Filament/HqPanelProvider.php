<?php

declare(strict_types=1);

namespace App\Providers\Filament;

use App\Filament\App\Pages\Auth\Login;
use App\Models\SocialiteUser;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use DutchCodingCompany\FilamentSocialite\FilamentSocialitePlugin;
use DutchCodingCompany\FilamentSocialite\Provider;
use Filament\Enums\ThemeMode;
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
use Illuminate\Support\Facades\Storage;
use Illuminate\View\Middleware\ShareErrorsFromSession;

final class HqPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('hq')
            ->domain(config('filament.hq_domain'))
            ->path('')
            ->brandLogoHeight('2.5rem')
            ->darkMode(true)
            ->defaultThemeMode(ThemeMode::Light)
            ->brandLogo(Storage::url('images/ui/logo.png'))
            ->darkModeBrandLogo(Storage::url('images/ui/logo-dark.png'))
            ->favicon(Storage::url('images/ui/favicon.ico'))
            ->login(Login::class)
            ->breadcrumbs(false)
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
//            ->tenant(Company::class)
            ->discoverWidgets(in: app_path('Filament/Hq/Widgets'), for: 'App\\Filament\\Hq\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
            ])
            ->plugins([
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
                FilamentShieldPlugin::make()
                    ->centralApp()
                    ->gridColumns([
                        'default' => 1,
                        'sm' => 2,
                        'lg' => 3,
                    ])
                    ->sectionColumnSpan(1)
                    ->checkboxListColumns([
                        'default' => 1,
                        'sm' => 2,
                        'lg' => 4,
                    ])
                    ->resourceCheckboxListColumns([
                        'default' => 1,
                        'sm' => 2,
                    ]),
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
