<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    public static function shouldRegisterNavigation(): bool
    {
        // Ocultar "Escritorio" del menú para el Bodeguero
        return !auth()->user()?->hasRole('Bodeguero');
    }
}
