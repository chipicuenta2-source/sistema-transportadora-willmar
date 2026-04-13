<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Encomiendas</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Arial', sans-serif;
            font-size: 9px;
            color: #333;
            background: #fff;
        }
        .container { padding: 12px 14px; }

        /* ENCABEZADO */
        .header {
            text-align: center;
            border-bottom: 3px solid #2c3e50;
            padding-bottom: 10px;
            margin-bottom: 12px;
        }
        .company-name { font-size: 18px; font-weight: bold; color: #2c3e50; letter-spacing: 1px; }
        .report-title { font-size: 13px; font-weight: bold; color: #34495e; margin-top: 3px; }
        .report-meta { font-size: 8px; color: #7f8c8d; margin-top: 4px; }

        /* CARDS RESUMEN */
        .cards { display: table; width: 100%; margin-bottom: 12px; border-collapse: separate; border-spacing: 6px; }
        .card { display: table-cell; border: 1px solid #dee2e6; border-radius: 5px; padding: 6px 10px; text-align: center; background: #f8f9fa; }
        .card-value { font-size: 13px; font-weight: bold; }
        .card-label { font-size: 7px; color: #7f8c8d; margin-top: 2px; text-transform: uppercase; }
        .card-blue   { color: #2980b9; }
        .card-green  { color: #27ae60; }
        .card-orange { color: #e67e22; }
        .card-red    { color: #e74c3c; }

        /* BARRA CUADRE */
        .cuadre-bar {
            padding: 6px 10px;
            border-radius: 5px;
            margin-bottom: 12px;
            font-size: 8px;
            font-weight: bold;
        }
        .cuadre-ok  { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .cuadre-err { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        /* TABLA */
        .main-table { width: 100%; border-collapse: collapse; margin-bottom: 12px; font-size: 8px; }
        .main-table th {
            background: #34495e;
            color: white;
            padding: 5px 4px;
            text-align: center;
            font-size: 7.5px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .main-table td { padding: 4px 4px; border-bottom: 1px solid #dee2e6; vertical-align: middle; }
        .main-table tr:nth-child(even) td { background: #f8f9fa; }

        /* encabezado agrupador */
        .th-group-cancelado { background: #1a6b3a !important; }
        .th-group-porpagar  { background: #922b21 !important; }
        .th-group-empty     { background: #2c3e50 !important; }

        /* columnas */
        .col-guia    { width: 9%;  font-weight: bold; color: #2c3e50; font-family: monospace; }
        .col-remit   { width: 10%; }
        .col-dest    { width: 10%; }
        .col-origen  { width: 7%;  }
        .col-destino { width: 7%;  }
        .col-precio  { width: 8%;  text-align: right; font-weight: bold; }
        .col-cancel  { width: 8%;  text-align: right; color: #27ae60; font-weight: bold; }
        .col-desc    { width: 7%;  text-align: right; color: #e67e22; font-weight: bold; }
        .col-saldo   { width: 8%;  text-align: right; color: #e74c3c; font-weight: bold; }
        .col-estado  { width: 8%;  text-align: center; }
        .col-fecha   { width: 9%;  color: #7f8c8d; }
        .col-manif   { width: 9%;  font-family: monospace; color: #7f8c8d; }

        /* badges */
        .badge-cancelado { background: #d4edda; color: #155724; padding: 1px 5px; border-radius: 10px; font-size: 7px; font-weight: bold; }
        .badge-porpagar  { background: #f8d7da; color: #721c24; padding: 1px 5px; border-radius: 10px; font-size: 7px; font-weight: bold; }

        /* subtotales */
        .subtotal-cancelado td { background: #e8f5e9 !important; color: #1b5e20; font-weight: bold; font-size: 8px; border-top: 1.5px solid #a5d6a7; }
        .subtotal-porpagar  td { background: #ffebee !important; color: #b71c1c; font-weight: bold; font-size: 8px; border-top: 1.5px solid #ef9a9a; }
        .total-general      td { background: #2c3e50 !important; color: white !important; font-weight: bold; font-size: 9px; padding: 6px 4px; }
        .total-green  { color: #a5d6a7 !important; }
        .total-orange { color: #ffcc80 !important; }
        .total-red    { color: #ef9a9a !important; }

        /* FIRMAS */
        .firmas { display: table; width: 100%; margin-top: 20px; }
        .firma-col { display: table-cell; width: 33%; text-align: center; padding: 0 15px; }
        .firma-line { border-bottom: 1px solid #34495e; margin-bottom: 4px; height: 25px; }
        .firma-lbl { font-size: 7.5px; font-weight: bold; color: #2c3e50; text-transform: uppercase; }

        /* FOOTER */
        .footer { text-align: center; font-size: 7px; color: #aaa; margin-top: 12px; border-top: 1px dashed #ccc; padding-top: 6px; }
    </style>
</head>
<body>
<div class="container">

    {{-- ENCABEZADO --}}
    <div class="header">
        <div class="company-name">{{ strtoupper(\App\Models\ConfiguracionSistema::get('nombre_empresa', 'Mi Empresa')) }}</div>
        <div class="report-title">REPORTE DE ENCOMIENDAS</div>
        <div class="report-meta">
            Período: {{ isset($data['fecha_desde']) ? \Carbon\Carbon::parse($data['fecha_desde'])->format('d/m/Y') : '—' }}
            al {{ isset($data['fecha_hasta']) ? \Carbon\Carbon::parse($data['fecha_hasta'])->format('d/m/Y') : '—' }}
            &nbsp;|&nbsp; Emisión: {{ now()->format('d/m/Y H:i') }}
            &nbsp;|&nbsp; Total registros: {{ $resultados->count() }}
        </div>
    </div>

    {{-- CARDS RESUMEN --}}
    @php
        $totalPrecio    = $resultados->sum('precio');
        $totalCancelado = $resultados->sum('monto_cancelado');
        $totalDescuento = $resultados->sum('descuento');
        $totalSaldo     = $resultados->sum('saldo_pendiente');
        $cantCancel     = $resultados->where('estado_pago','pagado')->count();
        $cantPorPagar   = $resultados->where('estado_pago','con_saldo')->count();
        $cuadre         = round($totalCancelado + $totalSaldo, 2) === round($totalPrecio, 2);
    @endphp
    <div class="cards">
        <div class="card"><div class="card-value card-blue">{{ $resultados->count() }}</div><div class="card-label">📦 Encomiendas</div></div>
        <div class="card"><div class="card-value card-blue">Bs. {{ number_format($totalPrecio, 2) }}</div><div class="card-label">📋 Total Facturado</div></div>
        <div class="card"><div class="card-value card-green">Bs. {{ number_format($totalCancelado, 2) }}</div><div class="card-label">✔ Total Cancelado</div></div>
        <div class="card"><div class="card-value card-orange">Bs. {{ number_format($totalDescuento, 2) }}</div><div class="card-label">🏷 Total Descuentos</div></div>
        <div class="card"><div class="card-value card-red">Bs. {{ number_format($totalSaldo, 2) }}</div><div class="card-label">⚠ Saldo Pendiente</div></div>
        <div class="card"><div class="card-value" style="color:#1a6b3a;">{{ $cantCancel }} <span style="color:#aaa;font-size:10px;">/</span> <span style="color:#922b21;">{{ $cantPorPagar }}</span></div><div class="card-label">✔ Canceladas / ⚠ Por Pagar</div></div>
    </div>

    {{-- BARRA DE CUADRE --}}
    <div class="cuadre-bar {{ $cuadre ? 'cuadre-ok' : 'cuadre-err' }}">
        {{ $cuadre ? '✔ CUADRA' : '✗ NO CUADRA — Revisar registros' }}
        &nbsp;|&nbsp;
        CANCELADO Bs. {{ number_format($totalCancelado, 2) }} + SALDO Bs. {{ number_format($totalSaldo, 2) }}
        = Bs. {{ number_format($totalCancelado + $totalSaldo, 2) }}
        &nbsp;|&nbsp; PRECIO TOTAL: Bs. {{ number_format($totalPrecio, 2) }}
        @if($totalDescuento > 0)
            &nbsp;|&nbsp; Descuentos aplicados: Bs. {{ number_format($totalDescuento, 2) }}
        @endif
    </div>

    {{-- TABLA --}}
    <table class="main-table">
        <thead>
            <tr>
                <th colspan="5" class="th-group-empty"></th>
                <th colspan="1" style="background:#4a5568; font-size:7px;">FACTURADO</th>
                <th colspan="2" class="th-group-cancelado" style="font-size:7px;">✔ CANCELADO</th>
                <th colspan="2" class="th-group-porpagar"  style="font-size:7px;">⚠ POR PAGAR</th>
                <th colspan="2" class="th-group-empty"></th>
            </tr>
            <tr>
                <th class="col-guia">Nº Guía</th>
                <th class="col-remit">Remitente</th>
                <th class="col-dest">Destinatario</th>
                <th class="col-origen">Origen</th>
                <th class="col-destino">Destino</th>
                <th class="col-precio">Precio (Bs.)</th>
                <th class="col-cancel">Cancelado (Bs.)</th>
                <th class="col-desc">Descuento (Bs.)</th>
                <th class="col-saldo">Saldo (Bs.)</th>
                <th class="col-estado">Estado</th>
                <th class="col-fecha">Fecha</th>
                <th class="col-manif">Manifiesto</th>
            </tr>
        </thead>
        <tbody>
            @foreach($resultados as $enc)
            <tr>
                <td class="col-guia">{{ $enc->numero_guia }}</td>
                <td class="col-remit">{{ $enc->nombre_remitente }}</td>
                <td class="col-dest">{{ $enc->nombre_destinatario }}</td>
                <td class="col-origen">{{ $enc->sucursalOrigen?->ciudad ?? '-' }}</td>
                <td class="col-destino">{{ $enc->sucursalDestino?->ciudad ?? '-' }}</td>
                <td class="col-precio">{{ number_format($enc->precio, 2) }}</td>
                <td class="col-cancel">{{ number_format($enc->monto_cancelado ?? 0, 2) }}</td>
                <td class="col-desc">
                    @if(($enc->descuento ?? 0) > 0) - {{ number_format($enc->descuento, 2) }}
                    @else <span style="color:#ccc;">—</span>
                    @endif
                </td>
                <td class="col-saldo">
                    @if(($enc->saldo_pendiente ?? 0) > 0) {{ number_format($enc->saldo_pendiente, 2) }}
                    @else <span style="color:#27ae60;">—</span>
                    @endif
                </td>
                <td class="col-estado">
                    @if($enc->estado_pago === 'pagado')
                        <span class="badge-cancelado">✔ Cancelado</span>
                    @else
                        <span class="badge-porpagar">⚠ Por Pagar</span>
                    @endif
                </td>
                <td class="col-fecha">{{ $enc->created_at->format('d/m/Y H:i') }}</td>
                <td class="col-manif">{{ $enc->manifiesto?->codigo_manifiesto ?? '—' }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            {{-- Subtotal canceladas --}}
            @php
                $canceladas = $resultados->where('estado_pago','pagado');
                $porPagar   = $resultados->where('estado_pago','con_saldo');
            @endphp
            <tr class="subtotal-cancelado">
                <td colspan="5" style="text-align:right; padding-right:6px;">✔ Subtotal Canceladas ({{ $canceladas->count() }}):</td>
                <td style="text-align:right;">{{ number_format($canceladas->sum('precio'), 2) }}</td>
                <td style="text-align:right;">{{ number_format($canceladas->sum('monto_cancelado'), 2) }}</td>
                <td style="text-align:right; color:#e67e22;">{{ $canceladas->sum('descuento') > 0 ? '- '.number_format($canceladas->sum('descuento'), 2) : '—' }}</td>
                <td style="text-align:right;">—</td>
                <td colspan="3"></td>
            </tr>
            @if($porPagar->count() > 0)
            <tr class="subtotal-porpagar">
                <td colspan="5" style="text-align:right; padding-right:6px;">⚠ Subtotal Por Pagar ({{ $porPagar->count() }}):</td>
                <td style="text-align:right;">{{ number_format($porPagar->sum('precio'), 2) }}</td>
                <td style="text-align:right; color:#27ae60;">{{ number_format($porPagar->sum('monto_cancelado'), 2) }}</td>
                <td style="text-align:right; color:#e67e22;">{{ $porPagar->sum('descuento') > 0 ? '- '.number_format($porPagar->sum('descuento'), 2) : '—' }}</td>
                <td style="text-align:right;">{{ number_format($porPagar->sum('saldo_pendiente'), 2) }}</td>
                <td colspan="3"></td>
            </tr>
            @endif
            <tr class="total-general">
                <td colspan="5" style="text-align:right; padding-right:6px; text-transform:uppercase;">Total General ({{ $resultados->count() }} encomiendas):</td>
                <td style="text-align:right;">Bs. {{ number_format($totalPrecio, 2) }}</td>
                <td class="total-green" style="text-align:right;">Bs. {{ number_format($totalCancelado, 2) }}</td>
                <td class="total-orange" style="text-align:right;">{{ $totalDescuento > 0 ? '- Bs. '.number_format($totalDescuento, 2) : '—' }}</td>
                <td class="total-red" style="text-align:right;">{{ $totalSaldo > 0 ? 'Bs. '.number_format($totalSaldo, 2) : '—' }}</td>
                <td colspan="3"></td>
            </tr>
        </tfoot>
    </table>

    {{-- FIRMAS --}}
    <div class="firmas">
        <div class="firma-col"><div class="firma-line"></div><div class="firma-lbl">Responsable de Caja</div></div>
        <div class="firma-col"><div class="firma-line"></div><div class="firma-lbl">Supervisor</div></div>
        <div class="firma-col"><div class="firma-line"></div><div class="firma-lbl">Gerencia</div></div>
    </div>

    <div class="footer">
        {{ \App\Models\ConfiguracionSistema::get('nombre_empresa', 'Mi Empresa') }} © {{ now()->year }} &nbsp;|&nbsp; Documento generado automáticamente el {{ now()->format('d/m/Y H:i:s') }}
    </div>

</div>
</body>
</html>
