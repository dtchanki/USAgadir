<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

// Importe tes widgets ici pour les enregistrer manuellement si nécessaire
use App\Filament\Widgets\AttendanceOverview;
use App\Filament\Widgets\AttendanceChart;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')

            // ✅ Chargement du thème Filament
            ->viteTheme('resources/css/filament/admin/theme.css')

            // ✅ Branding
            ->brandLogo(asset('build/assets/logo.png'))
            ->brandLogoHeight('3rem')
            ->brandName('USAgadir')

            // ✅ Sidebar collapsible
            ->sidebarCollapsibleOnDesktop()

            // ✅ Auth pages
            ->login()
            ->registration()
            ->passwordReset()

            // ✅ Couleurs du panel
            ->colors([
                'primary' => Color::Green,
                'secondary' => Color::Slate,
                'success' => Color::Green,
                'danger' => Color::Red,
                'warning' => Color::Yellow,
                'info' => Color::Blue,
                'gray' => Color::Slate,
            ])

            // ✅ Auto discovery (Ressources, Pages et WIDGETS)
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')

            // Ajoute cette ligne pour détecter tes nouveaux graphiques
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')

            ->pages([
                Dashboard::class,
            ])

            // ✅ Configuration des Widgets sur le Dashboard
            ->widgets([
                AttendanceOverview::class,      // Les petites cartes en haut
                AttendanceChart::class,         // Le graphique linéaire

            ])

            // ✅ Middleware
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
