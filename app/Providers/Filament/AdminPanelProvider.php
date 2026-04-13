<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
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
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Illuminate\Support\Facades\Gate;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('dashboard')
            ->path('dashboard')
            ->login()
            ->plugins([
                \BezhanSalleh\FilamentShield\FilamentShieldPlugin::make(),
            ])
            ->colors(function () {
                $color = 'Blue';
                if (auth()->check()) {
                    $color = auth()->user()->color_tema ?? 'Blue';
                }
                $colorMap = [
                    'Slate'  => Color::Slate,  'Gray'   => Color::Gray,
                    'Zinc'   => Color::Zinc,   'Red'    => Color::Red,
                    'Orange' => Color::Orange, 'Amber'  => Color::Amber,
                    'Yellow' => Color::Yellow, 'Lime'   => Color::Lime,
                    'Green'  => Color::Green,  'Emerald'=> Color::Emerald,
                    'Teal'   => Color::Teal,   'Cyan'   => Color::Cyan,
                    'Sky'    => Color::Sky,    'Blue'   => Color::Blue,
                    'Indigo' => Color::Indigo, 'Violet' => Color::Violet,
                    'Purple' => Color::Purple, 'Fuchsia'=> Color::Fuchsia,
                    'Pink'   => Color::Pink,   'Rose'   => Color::Rose,
                ];
                return ['primary' => $colorMap[$color] ?? Color::Blue];
            })
            ->brandName(fn () => \App\Models\ConfiguracionSistema::get('nombre_empresa', 'Mi Sistema'))
            ->brandLogo(fn () => view('vendor.filament-panels.components.logo'))
            ->brandLogoHeight('2rem')
            ->favicon('images/logotw.png')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                \App\Filament\Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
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
                \App\Http\Middleware\BodegueroMiddleware::class,
            ]);
    }
}
