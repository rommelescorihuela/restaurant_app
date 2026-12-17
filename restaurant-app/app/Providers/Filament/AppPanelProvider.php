<?php

namespace App\Providers\Filament;

use App\Filament\App\Pages\Dashboard;
use App\Http\Middleware\SetCurrentRestaurant;
use Filament\Enums\ThemeMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Enums\Width;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AppPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('app')
            ->path('app')
            ->login()
            ->brandName('Restaurant App')
            ->brandLogo(asset('brand/panel-mark.svg'))
            ->brandLogoHeight('2.25rem')
            ->favicon(asset('brand/panel-mark.svg'))
            ->darkMode(true)
            ->defaultThemeMode(ThemeMode::Dark)
            ->spa()
            ->sidebarCollapsibleOnDesktop()
            ->maxContentWidth(Width::Full)
            ->renderHook(PanelsRenderHook::HEAD_END, fn () => view('filament.panel-styles'))
            ->bootUsing(fn () => app()->setLocale('es'))
            ->colors([
                'primary' => [
                    50 => '#fbf7ee',
                    100 => '#f5ecd7',
                    200 => '#ead7ab',
                    300 => '#ddbd79',
                    400 => '#d2ab62',
                    500 => '#c8a45c',
                    600 => '#ab8543',
                    700 => '#8a6835',
                    800 => '#6d512b',
                    900 => '#573f24',
                    950 => '#312113',
                ],
                'danger' => '#d06040',
                'gray' => [
                    50 => '#f7f4f1',
                    100 => '#ece5df',
                    200 => '#d9cdc2',
                    300 => '#bfae9f',
                    400 => '#a08b78',
                    500 => '#83705f',
                    600 => '#6a594b',
                    700 => '#55473c',
                    800 => '#3b312a',
                    900 => '#241d18',
                    950 => '#140f0c',
                ],
                'info' => '#5b8def',
                'success' => '#5cb85c',
                'warning' => '#e89440',
            ])
            ->discoverResources(in: app_path('Filament/App/Resources'), for: 'App\Filament\App\Resources')
            ->discoverPages(in: app_path('Filament/App/Pages'), for: 'App\Filament\App\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/App/Widgets'), for: 'App\Filament\App\Widgets')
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
                SetCurrentRestaurant::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
