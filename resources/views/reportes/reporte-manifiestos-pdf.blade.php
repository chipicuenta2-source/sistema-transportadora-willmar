<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Manifiestos - {{ \App\Models\ConfiguracionSistema::get('nombre_empresa', 'Mi Empresa') }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 9px; color: #333; }

        .container { padding: 15px 20px; }

        /* ENCABEZADO */
        .header { text-align: center; border-bottom: 3px solid #2c3e50; padding-bottom: 10px; margin-bottom: 12px; }
        .company-name { font-size: 18px; font-weight: bold; color: #2c3e50; line-height: 1.2; }
        .company-sub  { font-size: 10px; color: #7f8c8d; margin-top: 3px; }

        /* TÍTULO */
        .doc-title {
            text-align: center; font-size: 13px; font-weight: bold;
            color: #2c3e50; background: #ecf0f1;
            padding: 8px; margin-bottom: 10px;
            border-left: 4px solid #3498db; text-transform: uppercase;
        }

        /* FILTROS APLICADOS */
        .filtros {
            background: #f8f9fa; border: 1px solid #dee2e6;
            border-radius: 4px; padding: 8px 12px; margin-bottom: 12px;
            font-size: 8.5px;
        }
        .filtros strong { color: #2c3e50; }

        /* CARDS RESUMEN */
        .cards { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        .cards td {
            width: 16.66%; text-align: center; padding: 8px 5px;
            border: 1px solid #dee2e6; background: #f8f9fa;
        }
        .cards .card-val { font-size: 13px; font-weight: bold; color: #2c3e50; }
        .cards .card-lbl { font-size: 7.5px; color: #7f8c8d; margin-top: 2px; }
        .cards .green  { color: #27ae60; }
        .cards .red    { color: #e74c3c; }
        .cards .blue   { color: #2980b9; }
        .cards .indigo { color: #8e44ad; }

        /* TABLA PRINCIPAL */
        .main-table { width: 100%; border-collapse: collapse; font-size: 8px; }

        /* Fila agrupadora */
        .main-table .grp-empty { background: #34495e; }
        .main-table .grp-cancelado {
            background: #1a6b3a; color: white; text-align: center;
            font-weight: bold; font-size: 8px; letter-spacing: 0.3px;
            border-left: 2px solid #fff;
        }
        .main-table .grp-pagar {
            background: #922b21; color: white; text-align: center;
            font-weight: bold; font-size: 8px; letter-spacing: 0.3px;
            border-left: 2px solid #fff;
        }

        /* Cabecera columnas */
        .main-table th {
            background: #34495e; color: white;
            padding: 6px 5px; text-align: center;
            font-size: 7.5px; text-transform: uppercase; letter-spacing: 0.3px;
        }
        .main-table th.left { text-align: left; }
        .main-table th.right { text-align: right; }

        /* Celdas */
        .main-table td {
            padding: 5px 5px; border-bottom: 1px solid #dee2e6; vertical-align: middle;
        }
        .main-table tr:nth-child(even) td { background: #f8f9fa; }

        .td-codigo  { font-family: monospace; font-weight: bold; color: #2980b9; }
        .td-precio  { text-align: right; font-weight: bold; }
        .td-pagado  { text-align: right; color: #27ae60; font-weight: bold; }
        .td-saldo   { text-align: right; color: #e74c3c; font-weight: bold; }
        .td-enc     { text-align: center; font-weight: bold; color: #8e44ad; }
        .td-csaldo  { text-align: center; }
        .td-center  { text-align: center; }

        /* Badges estado */
        .badge { padding: 2px 6px; border-radius: 10px; font-size: 7px; font-weight: bold; }
        .badge-info    { background: #d6eaf8; color: #1a5276; }
        .badge-warning { background: #fef9e7; color: #9a7d0a; }
        .badge-success { background: #d5f5e3; color: #1e8449; }

        /* FILA TOTALES */
        .total-row td {
            background: #2c3e50 !important; color: white !important;
            font-weight: bold; font-size: 8.5px;
            padding: 7px 5px; border: none;
        }
        .total-row .lbl { text-align: right; padding-right: 8px; }
        .total-row .val { text-align: right; }
        .total-row .val-green  { text-align: right; color: #82e0aa; }
        .total-row .val-red    { text-align: right; color: #f1948a; }
        .total-row .val-indigo { text-align: center; color: #d2b4de; }

        /* FOOTER */
        .footer {
            text-align: center; font-size: 7.5px; color: #7f8c8d;
            border-top: 1px solid #dee2e6; padding-top: 8px; margin-top: 15px;
        }
    </style>
</head>
<body>
<div class="container">

    {{-- ENCABEZADO --}}
    <div class="header">
        <div class="company-name">{{ strtoupper(\App\Models\ConfiguracionSistema::get('nombre_empresa', 'Mi Empresa')) }}</div>
        <div class="company-sub">SANTA CRUZ · ORURO · COCHABAMBA · LLALLAGUA</div>
    </div>

    <div class="doc-title">Reporte de Manifiestos</div>

    {{-- FILTROS APLICADOS --}}
    @php
        $desde   = \Carbon\Carbon::parse($data['fecha_desde'])->format('d/m/Y');
        $hasta   = \Carbon\Carbon::parse($data['fecha_hasta'])->format('d/m/Y');
        $total      = $resultados->count();
        $totalEnc   = $resultados->sum(fn($m) => $m->encomiendas->count());
        $totalPrecio = $resultados->sum(fn($m) => (float)$m->precio_total);
        $totalPagado = $resultados->sum(fn($m) => $m->encomiendas->sum(fn($e) => (float)($e->monto_pagado ?? 0)));
        $totalSaldo  = $resultados->sum(fn($m) => $m->encomiendas->sum(fn($e) => (float)($e->saldo_pendiente ?? 0)));
        $cantCreados  = $resultados->filter(fn($m) => $m->estado?->value === 1)->count();
        $cantCamino   = $resultados->filter(fn($m) => $m->estado?->value === 2)->count();
        $cantDestino  = $resultados->filter(fn($m) => $m->estado?->value === 3)->count();
    @endphp
    <div class="filtros">
        <strong>Período:</strong> {{ $desde }} al {{ $hasta }}
        &nbsp;&nbsp;|&nbsp;&nbsp;
        <strong>Generado:</strong> {{ now()->format('d/m/Y H:i') }}
    </div>

    {{-- CARDS RESUMEN --}}
    <table class="cards">
        <tr>
            <td>
                <div class="card-val blue">{{ $total }}</div>
                <div class="card-lbl">🚛 Manifiestos</div>
            </td>
            <td>
                <div class="card-val indigo">{{ $totalEnc }}</div>
                <div class="card-lbl">📦 Encomiendas</div>
            </td>
            <td>
                <div class="card-val">Bs. {{ number_format($totalPrecio, 2) }}</div>
                <div class="card-lbl">💰 Total Facturado</div>
            </td>
            <td>
                <div class="card-val green">Bs. {{ number_format($totalPagado, 2) }}</div>
                <div class="card-lbl">✔ Total Pagado</div>
            </td>
            <td>
                <div class="card-val red">Bs. {{ number_format($totalSaldo, 2) }}</div>
                <div class="card-lbl">⚠ Saldo Pendiente</div>
            </td>
            <td>
                <div class="card-val" style="font-size:10px;">
                    <span style="color:#2980b9;">{{ $cantCreados }}</span> /
                    <span style="color:#d4ac0d;">{{ $cantCamino }}</span> /
                    <span style="color:#27ae60;">{{ $cantDestino }}</span>
                </div>
                <div class="card-lbl">📋 Creado / 🚛 Camino / ✅ Destino</div>
            </td>
        </tr>
    </table>

    {{-- TABLA PRINCIPAL --}}
    <table class="main-table">
        <thead>
            {{-- Fila agrupadora --}}
            <tr>
                <th colspan="7" class="grp-empty" style="padding:4px;"></th>
                <th colspan="3" class="grp-cancelado" style="padding:4px;">✔ CANCELADO</th>
                <th colspan="2" class="grp-pagar" style="padding:4px;">⚠ POR PAGAR</th>
            </tr>
            <tr>
                <th class="left" style="width:10%;">Código</th>
                <th class="left" style="width:14%;">Conductor</th>
                <th style="width:7%;">Placa</th>
                <th style="width:9%;">Origen</th>
                <th style="width:9%;">Destino</th>
                <th style="width:8%;">Fecha</th>
                <th style="width:8%;">Estado</th>
                <th class="right" style="width:9%; border-left:2px solid #1a6b3a;">Precio (Bs)</th>
                <th class="right" style="width:9%;">Pagado (Bs)</th>
                <th style="width:5%;">Enc.</th>
                <th class="right" style="width:9%; border-left:2px solid #922b21;">Saldo (Bs)</th>
                <th style="width:5%;">c/Saldo</th>
            </tr>
        </thead>
        <tbody>
            @forelse($resultados as $man)
            @php
                $pagado   = $man->encomiendas->sum('monto_pagado');
                $saldo    = $man->encomiendas->sum('saldo_pendiente');
                $conSaldo = $man->encomiendas->where('estado_pago', 'con_saldo')->count();
                $eColor   = $man->estado?->getColor() ?? 'gray';
            @endphp
            <tr>
                <td class="td-codigo">{{ $man->codigo_manifiesto }}</td>
                <td>{{ $man->conductor?->nombre_conductor ?? '-' }}</td>
                <td class="td-center">{{ $man->vehiculo?->placa ?? '-' }}</td>
                <td class="td-center">{{ $man->sucursalOrigen?->ciudad ?? '-' }}</td>
                <td class="td-center">{{ $man->sucursalDestino?->ciudad ?? '-' }}</td>
                <td class="td-center">{{ \Carbon\Carbon::parse($man->fecha_envio)->format('d/m/Y') }}</td>
                <td class="td-center">
                    <span class="badge
                        @if($eColor === 'success') badge-success
                        @elseif($eColor === 'warning') badge-warning
                        @else badge-info @endif">
                        {{ $man->estado?->getLabel() ?? '-' }}
                    </span>
                </td>
                <td class="td-precio">{{ number_format($man->precio_total, 2) }}</td>
                <td class="td-pagado">{{ number_format($pagado, 2) }}</td>
                <td class="td-enc">{{ $man->encomiendas->count() }}</td>
                <td class="td-saldo">{{ $saldo > 0 ? number_format($saldo, 2) : '—' }}</td>
                <td class="td-csaldo">
                    @if($conSaldo > 0)
                        <span style="color:#e74c3c; font-weight:bold;">{{ $conSaldo }}</span>
                    @else
                        <span style="color:#27ae60;">✔</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="12" style="text-align:center; padding:15px; color:#7f8c8d;">
                    No hay manifiestos para mostrar.
                </td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="7" class="lbl">TOTALES ({{ $total }} manifiestos):</td>
                <td class="val">Bs. {{ number_format($totalPrecio, 2) }}</td>
                <td class="val-green">Bs. {{ number_format($totalPagado, 2) }}</td>
                <td class="val-indigo">{{ $totalEnc }}</td>
                <td class="val-red">{{ $totalSaldo > 0 ? 'Bs. ' . number_format($totalSaldo, 2) : '—' }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        {{ \App\Models\ConfiguracionSistema::get('nombre_empresa', 'Mi Empresa') }} © {{ now()->year }} — Reporte generado el {{ now()->format('d/m/Y \a \l\a\s H:i') }}
    </div>

</div>
</body>
</html>
