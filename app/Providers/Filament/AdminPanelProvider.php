<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\DesaOverviewWidget;
use App\Filament\Widgets\PanduanPengelolaWidget;
use App\Models\Setting;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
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
use Illuminate\Support\Facades\Schema;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Throwable;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName(fn (): string => $this->resolveBrandName())
            ->font('Plus Jakarta Sans')
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->colors([
                'primary' => [
                    50 => '#E8F5EC',
                    100 => '#CBEAD5',
                    200 => '#9BD7AF',
                    300 => '#68BE86',
                    400 => '#39A15F',
                    500 => '#1B7F47',
                    600 => '#176B3C',
                    700 => '#14532D',
                    800 => '#104224',
                    900 => '#0B301A',
                    950 => '#061C0F',
                ],
                'gray' => Color::Slate,
                'success' => Color::hex('#1B7F47'),
                'warning' => Color::hex('#F5B82E'),
                'info' => Color::hex('#0B3A6B'),
            ])
            ->navigationGroups([
                NavigationGroup::make('Informasi Desa'),
                NavigationGroup::make('Ekonomi & Publikasi'),
                NavigationGroup::make('Sistem & Akses'),
            ])
            ->navigationItems([
                NavigationItem::make('Lihat Website Publik')
                    ->url('/', shouldOpenInNewTab: true)
                    ->icon('heroicon-o-globe-alt')
                    ->sort(100),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                DesaOverviewWidget::class,
                PanduanPengelolaWidget::class,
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

    private function resolveBrandName(): string
    {
        try {
            if (Schema::hasTable('settings')) {
                $namaDesa = Setting::current()?->nama_desa;
                if (filled($namaDesa)) {
                    return 'Panel Admin ' . $namaDesa;
                }
            }
        } catch (Throwable) {
            // Gunakan nama bawaan bila database belum siap
        }

        return 'Panel Admin Desa Sukamaju';
    }
}
