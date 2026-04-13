<?php

namespace App\Filament\Resources\EncomiendaResource\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Encomienda;
use App\Enums\EncomiendaEstado;

class StatsOverviewWidget extends BaseWidget
{
    protected function getStats(): array
    {
        // No mostrar stats para Bodeguero
        if (auth()->user()?->hasRole('Bodeguero')) {
            return [];
        }

        $total       = Encomienda::count();
        $registradas = Encomienda::where('estado', EncomiendaEstado::Registrada)->count();
        $enCamino    = Encomienda::where('estado', EncomiendaEstado::EnCamino)->count();
        $enDestino   = Encomienda::where('estado', EncomiendaEstado::EnDestino)->count();

        return [
            Stat::make('Total de Encomiendas', $total)
                ->description('Todas las encomiendas registradas')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            Stat::make('Registradas', $registradas)
                ->description('Pendientes de despacho')
                ->descriptionIcon('heroicon-o-clipboard-document-list')
                ->color('info'),

            Stat::make('En Camino', $enCamino)
                ->description('Encomiendas en tránsito')
                ->descriptionIcon('heroicon-o-truck')
                ->color('warning'),

            Stat::make('En Destino', $enDestino)
                ->description('Llegaron a destino')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('success'),
        ];
    }
}
