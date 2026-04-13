<?php

namespace App\Http\Controllers;

use App\Models\Manifiesto;
use Barryvdh\DomPDF\Facade\Pdf;

class ManfiestoPdfController extends Controller
{
    public function show(Manifiesto $manifiesto)
    {
        $manifiesto = Manifiesto::with([
            'encomiendas' => fn($q) => $q->withoutGlobalScopes(),
            'conductor', 'vehiculo', 'sucursalOrigen', 'sucursalDestino'
        ])->find($manifiesto->id);

        $pdf = Pdf::loadView('reportes.manifiesto', compact('manifiesto'));
        return $pdf->stream('manifiesto_' . $manifiesto->codigo_manifiesto . '.pdf');
    }

    public function control(Manifiesto $manifiesto)
    {
        $manifiesto->load(['encomiendas', 'conductor', 'vehiculo', 'sucursalOrigen', 'sucursalDestino']);
        $pdf = Pdf::loadView('reportes.control-manifiesto', compact('manifiesto'))
            ->setPaper([0, 0, 204, 900], 'portrait')
            ->setOption('margin_top', 0)
            ->setOption('margin_right', 0)
            ->setOption('margin_bottom', 0)
            ->setOption('margin_left', 0);
        return $pdf->stream('control_' . $manifiesto->codigo_manifiesto . '.pdf');
    }
}
