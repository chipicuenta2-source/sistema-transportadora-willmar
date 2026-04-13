<?php
namespace App\Enums;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
enum EncomiendaEstado: int implements HasLabel, HasColor, HasIcon
{
    case Registrada = 1;
    case EnCamino   = 2;
    case EnDestino  = 3;
    case Entregada  = 4;
    public function getLabel(): ?string
    {
        return match ($this) {
            self::Registrada => 'Registrada',
            self::EnCamino   => 'En Camino',
            self::EnDestino  => 'En Destino',
            self::Entregada  => 'Entregada',
        };
    }
    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Registrada => 'info',
            self::EnCamino   => 'warning',
            self::EnDestino  => 'success',
            self::Entregada  => 'gray',
        };
    }
    public function getIcon(): ?string
    {
        return match ($this) {
            self::Registrada => 'heroicon-o-clipboard-document-list',
            self::EnCamino   => 'heroicon-o-truck',
            self::EnDestino  => 'heroicon-o-check-circle',
            self::Entregada  => 'heroicon-o-archive-box-check',
        };
    }
}
