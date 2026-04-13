<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Filament\Facades\Filament;
use Filament\Navigation\NavigationGroup;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Filament::serving(function () {
            if (!auth()->check() || !auth()->user()->hasRole('Bodeguero')) {
                return;
            }

            // Forzar navegación vacía y reemplazar solo con lo permitido
            Filament::registerNavigationGroups([
                NavigationGroup::make('Envios y Encomiendas')->collapsed(false),
            ]);
        });
    }
}
