<?php

namespace App\Filament\Resources\EncomiendaResource\Pages;

use App\Filament\Resources\EncomiendaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditEncomienda extends EditRecord
{
    protected static string $resource = EncomiendaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $montoPagado = (float) ($data['monto_pagado'] ?? 0);
        $precio      = (float) ($data['precio'] ?? 0);

        // Sincronizar monto_cancelado con monto_pagado al editar
        // Solo si monto_cancelado es menor — no pisamos pagos registrados por Entrega
        $montoCanceladoActual = (float) ($this->record->monto_cancelado ?? 0);

        if ($montoPagado > $montoCanceladoActual) {
            $data['monto_cancelado'] = $montoPagado;
        }

        // Si pagó todo al editar
        if ($montoPagado >= $precio && $precio > 0) {
            $data['estado_pago']     = 'pagado';
            $data['saldo_pendiente'] = 0;
            $data['monto_cancelado'] = $precio;
            $data['monto_pagado']    = $precio;
        }

        return $data;
    }
}
