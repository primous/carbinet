<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\CabinetStatsOverview;
use App\Filament\Widgets\UrgentLeadsTable;
use Filament\FontProviders\LocalFontProvider;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        $manifestPath = public_path('build/manifest.json');
        $hasCustomViteTheme = is_file($manifestPath)
            && str_contains((string) file_get_contents($manifestPath), 'resources/css/filament/admin/theme.css');

        $panel = $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName('IFS Cabinet Conseil')
            ->brandLogo(asset('images/logo.png'))
            ->brandLogoHeight('2rem')
            ->favicon(asset('images/logo.png'))
            ->font('Poppins', provider: LocalFontProvider::class)
            ->darkMode(false);

        if ($hasCustomViteTheme) {
            $panel->viteTheme('resources/css/filament/admin/theme.css');
        } else {
            $panel->renderHook(
                PanelsRenderHook::STYLES_AFTER,
                fn (): HtmlString => new HtmlString('<link rel="stylesheet" href="'.e(asset('css/ifs-admin-overrides.css')).'" />'),
            );
        }

        return $panel
            ->login()
            ->colors([
                'primary' => Color::hex('#1B72D6'),
                'warning' => Color::hex('#FF6B00'),
                'danger' => Color::hex('#DC2626'),
                'success' => Color::hex('#16A34A'),
                'gray' => Color::Zinc,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
                CabinetStatsOverview::class,
                UrgentLeadsTable::class,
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
            ]);
    }
}
