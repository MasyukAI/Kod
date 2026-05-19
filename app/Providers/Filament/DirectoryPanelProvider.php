<?php

declare(strict_types=1);

namespace App\Providers\Filament;

use Exception;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Middleware\ShareErrorsFromSession;

final class DirectoryPanelProvider extends PanelProvider
{
    /**
     * @throws Exception
     */
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('directory')
            ->domain(config('filament.directory_domain'))
            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Directory/Resources'), for: 'App\\Filament\\Directory\\Resources')
            ->discoverPages(in: app_path('Filament/Directory/Pages'), for: 'App\\Filament\\Directory\\Pages')
            ->pages([
                //                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Directory/Widgets'), for: 'App\\Filament\\Directory\\Widgets')
            ->widgets([
                //                Widgets\AccountWidget::class,
                //                Widgets\FilamentInfoWidget::class,
            ])
            ->navigation(false)
            ->breadcrumbs(false)
            ->topbar(false)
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
            ])
            ->renderHook(
                // PanelsRenderHook::BODY_END,
                PanelsRenderHook::FOOTER,
                fn (): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View => view('filament.directory.footer')
            )
            ->databaseTransactions()
            ->renderHook(
                PanelsRenderHook::HEAD_START,
                fn (): string => Blade::render("@vite('resources/js/directory.js')")
            )
            ->viteTheme('resources/css/filament/directory/theme.css')
            ->authMiddleware([
                //                Authenticate::class,
            ]);
    }
}
