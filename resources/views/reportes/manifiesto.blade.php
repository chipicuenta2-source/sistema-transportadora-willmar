<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Manifiesto de Carga - {{ \App\Models\ConfiguracionSistema::get('nombre_empresa', 'Mi Empresa') }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #333;
            background: #fff;
        }

        .container {
            max-width: 8.5in;
            margin: 0 auto;
            padding: 0.4in 0.5in;
        }

        /* ── ENCABEZADO ── */
        .header {
            text-align: center;
            border-bottom: 3px solid #2c3e50;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }
        .company-name {
            font-size: 22px;
            font-weight: bold;
            color: #2c3e50;
            letter-spacing: 1px;
            line-height: 1.2;
        }
        .company-subtitle {
            font-size: 13px;
            color: #7f8c8d;
            margin: 4px 0 0 0;
            font-weight: 500;
        }

        /* ── RUTA DESTACADA ── */
        .ruta-box {
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            color: #2c3e50;
            background: #eaf4fb;
            border: 1.5px solid #3498db;
            border-radius: 6px;
            padding: 6px 12px;
            margin: 8px 0 14px 0;
            letter-spacing: 0.5px;
        }
        .ruta-box .arrow { color: #3498db; font-size: 15px; margin: 0 8px; }

        /* ── TÍTULO ── */
        .document-title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            color: #2c3e50;
            background-color: #ecf0f1;
            padding: 10px;
            margin-bottom: 14px;
            border-left: 4px solid #3498db;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* ── INFO GENERAL ── */
        .document-info {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 18px;
            background-color: #f8f9fa;
            padding: 12px 15px;
            border-radius: 5px;
            border: 1px solid #dee2e6;
            font-size: 11px;
        }
        .document-info strong { color: #2c3e50; font-weight: 600; }

        /* ── TABLA PRINCIPAL ── */
        .manifest-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 10.5px;
        }
        .manifest-table th {
            background-color: #34495e;
            color: white;
            padding: 9px 6px;
            text-align: center;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .manifest-table td {
            padding: 8px 6px;
            border-bottom: 1px solid #dee2e6;
            vertical-align: middle;
        }
        .manifest-table tr:nth-child(even) { background-color: #f8f9fa; }

        /* columnas */
        .col-num    { width: 4%;  text-align: center; color: #999; font-size: 10px; }
        .col-guia   { width: 12%; text-align: center; font-weight: bold; color: #2c3e50; }
        .col-remit  { width: 16%; }
        .col-dest   { width: 16%; }
        .col-cont   { width: 18%; font-size: 10px; color: #555; }
        .col-precio { width: 10%; text-align: right; font-weight: bold; color: #2c3e50; padding-right: 8px; }
        .col-pagado { width: 10%; text-align: right; color: #27ae60; font-weight: bold; padding-right: 8px; }
        .col-saldo  { width: 10%; text-align: right; color: #e74c3c; font-weight: bold; padding-right: 8px; }
        .col-estado { width: 9%;  text-align: center; }

        /* badges estado pago */
        .badge-pagado {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: bold;
            background: #d4edda;
            color: #155724;
        }
        .badge-saldo {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: bold;
            background: #f8d7da;
            color: #721c24;
        }

        /* ── FILAS DE SUBTOTALES ── */
        .subtotal-row td {
            background-color: #ecf0f1 !important;
            font-weight: bold;
            font-size: 10.5px;
            border-top: 1.5px solid #bdc3c7;
            border-bottom: 1.5px solid #bdc3c7;
            padding: 7px 6px;
        }

        /* ── FILA TOTAL GENERAL ── */
        .total-row td {
            background-color: #2c3e50 !important;
            color: white !important;
            font-weight: bold;
            font-size: 12px;
            padding: 10px 6px;
            border: none;
        }
        .total-row .lbl { text-align: right; padding-right: 10px; }
        .total-row .val { text-align: right; padding-right: 8px; }
        .total-row .val-saldo { text-align: right; padding-right: 8px; color: #f1948a !important; }

        /* ── FIRMAS ── */
        .firmas-table { width: 100%; margin-top: 45px; text-align: center; }
        .firmas-table td { padding: 10px 20px; vertical-align: bottom; }
        .firma-line {
            border-bottom: 2px solid #34495e;
            margin: 30px auto 5px auto;
            width: 80%;
        }
        .firma-lbl {
            font-size: 10px;
            font-weight: bold;
            color: #2c3e50;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* print */
        @media print {
            .container { padding: 8px; }
            body { font-size: 10px; }
        }
    </style>
</head>
<body>
<div class="container">

    {{-- ── ENCABEZADO ── --}}
    <div class="header">
        <div class="company-name">TRANSPORTES</div>
        <div class="company-name">WILL MAR</div>
        <div class="company-subtitle">SANTA CRUZ · ORURO · COCHABAMBA · LLALLAGUA</div>
    </div>

    {{-- ── RUTA DINÁMICA ── --}}
    <div class="ruta-box">
        {{ strtoupper(trim($manifiesto->sucursalOrigen->ciudad ?? 'ORIGEN')) }}
        <span class="arrow">➜</span>
        {{ strtoupper(trim($manifiesto->sucursalDestino->ciudad ?? 'DESTINO')) }}
    </div>

    {{-- ── TÍTULO ── --}}
    <div class="document-title">Manifiesto de Carga &nbsp;·&nbsp; {{ $manifiesto->codigo_manifiesto }}</div>

    {{-- ── INFO GENERAL ── --}}
    <div class="document-info">
        <div>
            <strong>Placa Camión:</strong> {{ $manifiesto->vehiculo->placa ?? 'N/A' }}<br>
            <strong>Fecha de Envío:</strong> {{ $manifiesto->fecha_envio ? \Carbon\Carbon::parse($manifiesto->fecha_envio)->format('d/m/Y') : 'N/A' }}<br>
            <strong>Hora de Envío:</strong> {{ $manifiesto->hora_envio ?? 'N/A' }}
        </div>
        <div>
            <strong>Conductor:</strong> {{ $manifiesto->conductor->nombre_conductor ?? 'N/A' }}<br>
            <strong>Oficina Origen:</strong> {{ $manifiesto->sucursalOrigen->ciudad ?? 'N/A' }}<br>
            <strong>Oficina Destino:</strong> {{ $manifiesto->sucursalDestino->ciudad ?? 'N/A' }}
        </div>
        <div style="text-align:right;">
            <strong>Total Encomiendas:</strong> {{ $manifiesto->encomiendas->count() }}<br>
            <strong>Estado:</strong> {{ $manifiesto->estado?->getLabel() ?? 'N/A' }}<br>
            <strong>Emisión:</strong> {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>

    {{-- ── TABLA DE ENCOMIENDAS ── --}}
    @php
        $encomiendas   = $manifiesto->encomiendas;
        $totalPrecio   = $encomiendas->sum('precio');
        $totalCancelado = $encomiendas->sum('monto_cancelado');
        $totalSaldo    = $encomiendas->sum('saldo_pendiente');
        $cantPagadas   = $encomiendas->where('estado_pago', 'pagado')->count();
        $cantConSaldo  = $encomiendas->where('estado_pago', 'con_saldo')->count();
    @endphp

    <table class="manifest-table">
        <thead>
            {{-- Fila agrupadora --}}
            <tr>
                <th colspan="5" style="background:#2c3e50;"></th>
                <th colspan="1" style="background:#2c3e50; border-left:2px solid #1a6b3a;"></th>
                <th colspan="1" style="background:#1a6b3a; font-size:10px; letter-spacing:0.5px; text-align:center; border-left:2px solid #fff; border-right:2px solid #fff;">
                    ✔ CANCELADO
                </th>
                <th colspan="2" style="background:#922b21; font-size:10px; letter-spacing:0.5px; text-align:center;">
                    ⚠ POR PAGAR
                </th>
            </tr>
            {{-- Fila de columnas --}}
            <tr>
                <th class="col-num">#</th>
                <th class="col-guia">GUÍA</th>
                <th class="col-remit">REMITENTE</th>
                <th class="col-dest">DESTINATARIO</th>
                <th class="col-cont">CONTENIDO</th>
                <th class="col-precio" style="border-left:2px solid #1a6b3a;">PRECIO (Bs)</th>
                <th class="col-pagado" style="border-right:2px solid #922b21;">CANCELADO (Bs)</th>
                <th class="col-saldo" style="border-left:2px solid #922b21;">SALDO (Bs)</th>
                <th class="col-estado">ESTADO</th>
            </tr>
        </thead>
        <tbody>
            @forelse($encomiendas as $i => $e)
            <tr>
                <td class="col-num">{{ $i + 1 }}</td>
                <td class="col-guia">{{ $e->numero_guia }}</td>
                <td class="col-remit">{{ $e->nombre_remitente }}</td>
                <td class="col-dest">{{ $e->nombre_destinatario }}</td>
                <td class="col-cont">{{ $e->descripcion_contenido }}</td>
                <td class="col-precio">{{ number_format($e->precio, 2) }}</td>
                <td class="col-pagado">
                    @if(($e->monto_cancelado ?? 0) > 0)
                        {{ number_format($e->monto_cancelado, 2) }}
                    @else
                        <span style="color:#999;">0.00</span>
                    @endif
                </td>
                <td class="col-saldo">
                    @if(($e->saldo_pendiente ?? 0) > 0)
                        {{ number_format($e->saldo_pendiente, 2) }}
                    @else
                        <span style="color:#27ae60;">—</span>
                    @endif
                </td>
                <td class="col-estado">
                    @if($e->estado_pago === 'pagado')
                        <span class="badge-pagado">✔ Cancelado</span>
                    @else
                        <span class="badge-saldo">⚠ Por Pagar</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" style="text-align:center; padding:20px; color:#7f8c8d;">
                    No hay encomiendas registradas.
                </td>
            </tr>
            @endforelse

            {{-- ── SUBTOTALES ── --}}
            @if($encomiendas->count() > 0)

            {{-- Subtotal canceladas --}}
            <tr class="subtotal-row">
                <td colspan="5" style="text-align:right; padding-right:10px; color:#155724;">
                    ✔ Subtotal Canceladas ({{ $cantPagadas }}):
                </td>
                <td class="col-precio" style="color:#155724;">
                    {{ number_format($encomiendas->where('estado_pago','pagado')->sum('precio'), 2) }}
                </td>
                <td class="col-pagado" style="color:#155724;">
                    {{ number_format($encomiendas->where('estado_pago','pagado')->sum('monto_cancelado'), 2) }}
                </td>
                <td class="col-saldo" style="color:#155724;">—</td>
                <td></td>
            </tr>

            {{-- Subtotal por pagar --}}
            @if($cantConSaldo > 0)
            <tr class="subtotal-row">
                <td colspan="5" style="text-align:right; padding-right:10px; color:#721c24;">
                    ⚠ Subtotal Por Pagar ({{ $cantConSaldo }}):
                </td>
                <td class="col-precio" style="color:#721c24;">
                    {{ number_format($encomiendas->where('estado_pago','con_saldo')->sum('precio'), 2) }}
                </td>
                <td class="col-pagado" style="color:#721c24;">
                    {{ number_format($encomiendas->where('estado_pago','con_saldo')->sum('monto_cancelado'), 2) }}
                </td>
                <td class="col-saldo" style="color:#721c24;">
                    {{ number_format($encomiendas->where('estado_pago','con_saldo')->sum('saldo_pendiente'), 2) }}
                </td>
                <td></td>
            </tr>
            @endif

            {{-- Total general --}}
            <tr class="total-row">
                <td colspan="4" class="lbl">
                    TOTAL GENERAL ({{ $encomiendas->count() }} encomiendas):
                </td>
                <td class="val" style="text-align:right; font-size:9px; color:#aaa; padding-right:4px;">
                    CANCELADO + SALDO = PRECIO
                </td>
                <td class="val">{{ number_format($totalPrecio, 2) }}</td>
                <td class="val">{{ number_format($totalCancelado, 2) }}</td>
                <td class="val-saldo">
                    @if($totalSaldo > 0) {{ number_format($totalSaldo, 2) }} @else — @endif
                </td>
                <td></td>
            </tr>

            @endif
        </tbody>
    </table>

    {{-- ── FIRMAS ── --}}
    <table class="firmas-table">
        <tr>
            <td>
                <div class="firma-line"></div>
                <div class="firma-lbl">Of. de Despacho</div>
            </td>
            <td>
                <div class="firma-line"></div>
                <div class="firma-lbl">Conductor</div>
            </td>
            <td>
                <div class="firma-line"></div>
                <div class="firma-lbl">Of. Recepción</div>
            </td>
        </tr>
    </table>

</div>
</body>
</html>
