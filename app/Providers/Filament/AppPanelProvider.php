<?php

declare(strict_types=1);

namespace App\Providers\Filament;

use App\Filament\App\Pages\Auth\EmailVerification;
use App\Filament\App\Pages\Auth\Login;
use App\Filament\App\Pages\Auth\Register;
use App\Filament\App\Pages\Auth\RequestPasswordReset;
use App\Filament\App\Resources\Kods\Pages\Hub;
use App\Http\Middleware\JsFilamentData;
use Awcodes\LightSwitch\LightSwitchPlugin;
use Exception;
use Filament\Actions\Action;
use Filament\Enums\ThemeMode;
use Filament\Facades\Filament;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Leandrocfe\FilamentApexCharts\FilamentApexChartsPlugin;
use Wallo\FilamentCompanies\FilamentCompanies;
use Wallo\FilamentCompanies\Pages\User\PersonalAccessTokens;
use Wallo\FilamentCompanies\Pages\User\Profile;

final class AppPanelProvider extends PanelProvider
{
    /**
     * @throws Exception
     */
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
//            ->profile(EditProfile::class)
            ->brandLogoHeight('1.75rem')
            ->darkMode()
            ->defaultThemeMode(ThemeMode::Light)
            ->brandLogo(Storage::url('ui/logo-v2.png'))
            ->darkModeBrandLogo(Storage::url('ui/logo-v2-dark.png'))
            ->favicon(Storage::url('ui/favicon.ico'))
            ->login(Login::class)
            ->colors([
                'gray' => '#081c15',
                'primary' => '#33cc33',
            ])
            ->userMenuItems([
                'profile' => Action::make('Profile')
                    ->label('Profile')
                    ->icon('heroicon-o-user-circle')
                    ->url(static fn (): string => url(Profile::getUrl())),
                Action::make('kod')
                    ->label('< kod >')
                    ->url(fn (): string => config('app.url'))
                    ->icon('heroicon-o-code-bracket'),
                //                                'profile' => MenuItem::make()->label('Profile'),
                //                'logout' => fn (Action $action) => $action->label('Log out'),
                Action::make('Team')
                    ->icon('heroicon-o-building-office')
                    ->url(static function (): ?string {
                        $user = Auth::user();

                        if ($company = $user?->primaryCompany()) {
                            return Pages\Dashboard::getUrl(panel: FilamentCompanies::getCompanyPanel(), tenant: $company);
                        }

                        return Filament::getPanel(FilamentCompanies::getCompanyPanel())->getTenantRegistrationUrl();
                    }),

            ])
//            ->navigationItems([
//                NavigationItem::make('Personal Access Tokens')
//                    ->label(static fn (): string => __('filament-companies-old::default.navigation.links.tokens'))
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
                //                EarnOverview::class
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
                JsFilamentData::class,

            ])
            ->plugins([
                //                KnowledgeBasePlugin::make()
                //                    ->helpMenuRenderHook(PanelsRenderHook::USER_MENU_BEFORE)
                //                    ->modalPreviews()
                //                    ->slideOverPreviews(),
                LightSwitchPlugin::make(),
                //                FilamentThemeInspectorPlugin::make()
                //                    ->disabled(fn ():bool => app()->isProduction()),
                FilamentApexChartsPlugin::make(),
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

    public function boot(): void
    {
        //        Filament::registerRenderHook(
        //            PanelsRenderHook::USER_MENU_BEFORE,
        //            fn () => Livewire::mount('cart.cart-button')
        //        );

        FilamentView::registerRenderHook(
            PanelsRenderHook::AUTH_LOGIN_FORM_AFTER,
            fn (): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View => view('filament-companies::components.socialite')
        );

        FilamentView::registerRenderHook(
            PanelsRenderHook::AUTH_REGISTER_FORM_AFTER,
            fn (): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View => view('filament-companies::components.socialite')
        );

        FilamentView::registerRenderHook(
            PanelsRenderHook::RESOURCE_PAGES_MANAGE_RELATED_RECORDS_TABLE_BEFORE,
            fn (): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View => view('filament.app.pages.hub.logo'),
            scopes: Hub::class,
        );

        FilamentView::registerRenderHook(
            PanelsRenderHook::RESOURCE_PAGES_MANAGE_RELATED_RECORDS_TABLE_AFTER,
            fn (): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View => view('filament.app.pages.hub.footer'),
            scopes: Hub::class,
        );
    }
}
