<?php

namespace App\Http\Controllers;

use App\Models\Encomienda;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class EncomiendaPdfController extends Controller
{
    public function show(Encomienda $encomienda)
    {
        $pdf = Pdf::loadView('reportes.encomienda', compact('encomienda'));
        return $pdf->stream('encomienda_' . $encomienda->id . '.pdf');
    }

    public function comprobante(Encomienda $encomienda)
    {
        $encomienda->load(['sucursalOrigen', 'sucursalDestino', 'paquetes']);
        $pdf = Pdf::loadView('reportes.comprobante-entrega', compact('encomienda'));
        return $pdf->stream('comprobante_entrega_' . $encomienda->numero_guia . '.pdf');
    }
}
