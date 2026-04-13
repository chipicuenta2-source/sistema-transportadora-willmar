<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Filament\Support\Colors\Color;

class Preferencias extends Page
{

    public static function canAccess(): bool
    {
        return !auth()->user()?->hasRole('Bodeguero');
    }

    public static function shouldRegisterNavigation(): bool
    {
        return !auth()->user()?->hasRole('Bodeguero');
    }

    public static function canViewAny(): bool
    {
        return !auth()->user()?->hasRole('Bodeguero');
    }

    protected static ?string $navigationIcon  = 'heroicon-o-paint-brush';
    protected static ?string $navigationLabel = 'Preferencias';
    protected static ?string $navigationGroup = null;
    protected static ?int    $navigationSort  = 99;
    protected static ?string $title           = 'Preferencias del Sistema';

    protected static string $view = 'filament.dashboard.pages.preferencias';

    public string $colorSeleccionado = 'Blue';

    // Colores disponibles con su nombre, clave Filament y hex de muestra
    public static function coloresDisponibles(): array
    {
        return [
            'Slate'  => ['label' => 'Gris Pizarra',  'hex' => '#64748b'],
            'Gray'   => ['label' => 'Gris',           'hex' => '#6b7280'],
            'Zinc'   => ['label' => 'Zinc',           'hex' => '#71717a'],
            'Red'    => ['label' => 'Rojo',           'hex' => '#ef4444'],
            'Orange' => ['label' => 'Naranja',        'hex' => '#f97316'],
            'Amber'  => ['label' => 'Ámbar',          'hex' => '#f59e0b'],
            'Yellow' => ['label' => 'Amarillo',       'hex' => '#eab308'],
            'Lime'   => ['label' => 'Lima',           'hex' => '#84cc16'],
            'Green'  => ['label' => 'Verde',          'hex' => '#22c55e'],
            'Emerald'=> ['label' => 'Esmeralda',      'hex' => '#10b981'],
            'Teal'   => ['label' => 'Teal',           'hex' => '#14b8a6'],
            'Cyan'   => ['label' => 'Cian',           'hex' => '#06b6d4'],
            'Sky'    => ['label' => 'Cielo',          'hex' => '#0ea5e9'],
            'Blue'   => ['label' => 'Azul',           'hex' => '#3b82f6'],
            'Indigo' => ['label' => 'Índigo',         'hex' => '#6366f1'],
            'Violet' => ['label' => 'Violeta',        'hex' => '#8b5cf6'],
            'Purple' => ['label' => 'Púrpura',        'hex' => '#a855f7'],
            'Fuchsia'=> ['label' => 'Fucsia',         'hex' => '#d946ef'],
            'Pink'   => ['label' => 'Rosa',           'hex' => '#ec4899'],
            'Rose'   => ['label' => 'Rosado',         'hex' => '#f43f5e'],
        ];
    }

    public function mount(): void
    {
        $this->colorSeleccionado = auth()->user()->color_tema ?? 'Blue';
    }

    public function seleccionarColor(string $color): void
    {
        $this->colorSeleccionado = $color;
    }

    public function guardar(): void
    {
        $user = auth()->user();
        $user->color_tema = $this->colorSeleccionado;
        $user->save();

        Notification::make()
            ->title('✅ Preferencias guardadas — recarga la página para ver el nuevo color')
            ->success()
            ->send();
    }
}
