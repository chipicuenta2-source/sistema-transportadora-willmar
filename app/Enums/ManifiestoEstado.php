<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;

enum ManifiestoEstado: int implements HasLabel, HasColor, HasIcon
{
    case Creado    = 1;
    case EnCamino  = 2;
    case EnDestino = 3;

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Creado    => 'Creado',
            self::EnCamino  => 'En Camino',
            self::EnDestino => 'En Destino',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Creado    => 'info',
            self::EnCamino  => 'warning',
            self::EnDestino => 'success',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::Creado    => 'heroicon-o-clipboard-document-list',
            self::EnCamino  => 'heroicon-o-truck',
            self::EnDestino => 'heroicon-o-check-circle',
        };
    }
}
