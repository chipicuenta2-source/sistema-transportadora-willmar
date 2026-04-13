<?php

namespace App\Filament\Resources\EncomiendaResource\Pages;

use App\Filament\Resources\EncomiendaResource;
use Filament\Resources\Pages\CreateRecord;

class CreateEncomienda extends CreateRecord
{
    protected static string $resource = EncomiendaResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Sincronizar monto_cancelado con monto_pagado al crear
        // Así la impresión siempre muestra el adelanto correctamente
        $montoPagado = (float) ($data['monto_pagado'] ?? 0);
        $precio      = (float) ($data['precio'] ?? 0);

        $data['monto_cancelado'] = $montoPagado;

        // Si pagó todo, marcar como pagado
        if ($montoPagado >= $precio && $precio > 0) {
            $data['estado_pago']     = 'pagado';
            $data['saldo_pendiente'] = 0;
            $data['monto_cancelado'] = $precio;
        }

        return $data;
    }
}
