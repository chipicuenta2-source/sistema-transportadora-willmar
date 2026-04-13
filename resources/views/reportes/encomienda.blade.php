<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"/>
    <title>Guía {{ $encomienda->numero_guia }}</title>
    <style>
        @page {
            margin: 3mm 4mm;
            size: 80mm auto;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 8.5pt;
            font-weight: bold;
            color: #000;
            width: 72mm;
            line-height: 1.25;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        @media print {
            @page { size: 80mm auto; margin: 3mm 4mm; }
            body { width: 72mm; font-size: 8pt; font-weight: bold; }
        }

        /* ── ENCABEZADO ── */
        .top-badge {
            border: 1.5px solid #000;
            text-align: center;
            padding: 2px 4px;
            margin-bottom: 3px;
        }
        .top-badge .tipo {
            font-size: 8pt;
            font-weight: 900;
            text-transform: uppercase;
        }
        .top-badge .estado-header {
            font-size: 11pt;
            font-weight: 900;
            text-transform: uppercase;
        }

        .empresa-nombre { white-space: nowrap;
            text-align: center;
            font-size: 14pt;
            font-weight: 900;
            letter-spacing: 1px;
            margin: 2px 0;
        }
        .no-fiscal {
            text-align: center;
            font-size: 7.5pt;
            font-weight: bold;
            margin-bottom: 3px;
        }

        /* ── EMISIÓN ── */
        .linea { font-size: 8pt; font-weight: 900; margin: 1px 0; }
        .linea b { font-weight: 900; }

        /* ── GUÍA ── */
        .guia-numero {
            text-align: center;
            font-size: 12pt;
            font-weight: 900;
            border-top: 2px solid #000;
            border-bottom: 2px solid #000;
            padding: 2px 0;
            margin: 4px 0;
            letter-spacing: 1px;
        }

        /* ── RUTA ── */
        .ruta-row {
            font-size: 9pt;
            font-weight: 900;
            text-transform: uppercase;
            margin: 1px 0;
        }
        .ruta-row .ciudad { font-size: 10.5pt; font-weight: 900; }
        .ruta-dir {
            font-size: 7pt;
            font-weight: bold;
            margin-bottom: 3px;
            padding-left: 2mm;
        }

        /* ── TABLA DATOS ── */
        .datos-table {
            width: 100%;
            border-collapse: collapse;
            margin: 3px 0;
            font-size: 8.5pt;
            font-weight: 900;
        }
        .datos-table td {
            border: 1px solid #000;
            padding: 2px 3px;
            vertical-align: top;
        }
        .datos-table td.lbl {
            width: 29%;
            font-weight: 900;
            white-space: nowrap;
        }

        /* ── TABLA DETALLE ── */
        .detalle-table {
            width: 100%;
            border-collapse: collapse;
            margin: 3px 0;
            font-size: 8.5pt;
            font-weight: 900;
        }
        .detalle-table th {
            border: 1px solid #000;
            padding: 2px 3px;
            text-align: center;
            font-weight: 900;
        }
        .detalle-table td {
            border: 1px solid #000;
            padding: 2px 3px;
            text-align: center;
            font-weight: bold;
        }
        .detalle-table td.desc { text-align: left; }
        .detalle-table .totales td { font-weight: 900; }

        /* ── NOTAS ── */
        .notas {
            border: 1px solid #000;
            border-top: none;
            font-size: 7pt;
            font-weight: bold;
            padding: 2px 3px;
            font-style: italic;
            margin-bottom: 3px;
        }

        /* ── MONTO ── */
        .sep { text-align: center; font-size: 7.5pt; font-weight: 900; margin: 3px 0; letter-spacing: 1px; }
        .monto-total {
            text-align: right;
            font-size: 15pt;
            font-weight: 900;
            margin: 2px 0;
        }
        .monto-son { font-size: 7.5pt; font-weight: 900; margin-bottom: 3px; }

        /* ── SALDO ── */
        .saldo-box {
            border: 1.5px solid #000;
            padding: 2px 4px;
            font-size: 8pt;
            font-weight: 900;
            margin-bottom: 3px;
            text-align: center;
        }

        /* ── ESTADO PAGO ── */
        .estado-pago-box {
            border: 2px solid #000;
            text-align: center;
            padding: 4px;
            margin: 5px 0;
            font-weight: 900;
            font-size: 10pt;
            letter-spacing: 1px;
        }

        /* ── FOOTER ── */
        .footer {
            text-align: center;
            font-size: 7pt;
            font-weight: bold;
            margin-top: 5px;
            border-top: 0.8px dashed #000;
            padding-top: 3px;
        }
    </style>
</head>
<body>

    {{-- BADGE SUPERIOR --}}
    <div class="top-badge">
        <div class="tipo">GUÍA DE CARGA</div>
        <div class="estado-header">
            @if($encomienda->estado_pago === 'pagado') PAGADO EN ORIGEN
            @else CON SALDO PENDIENTE
            @endif
        </div>
    </div>

    {{-- EMPRESA --}}
    <div class="empresa-nombre">{{ strtoupper(\App\Models\ConfiguracionSistema::get('nombre_empresa', 'Mi Empresa')) }}</div>
    <div class="no-fiscal">NO VÁLIDO PARA CRÉDITO FISCAL</div>

    {{-- EMISIÓN --}}
    <div class="linea"><b>Emisión:</b> {{ strtoupper(trim($encomienda->sucursalOrigen->ciudad)) }}</div>
    <div class="linea"><b>Fecha:</b> {{ now()->format('d/m/Y') }} &nbsp;/&nbsp; {{ now()->format('H:i:s') }}</div>
    <div class="linea"><b>Emitido por:</b> {{ strtoupper(auth()->user()->name ?? 'SISTEMA') }}</div>

    {{-- NÚMERO DE GUÍA --}}
    <div class="guia-numero">GUÍA: {{ $encomienda->numero_guia }}</div>

    {{-- RUTA --}}
    <div class="ruta-row">ORIGEN: <span class="ciudad">{{ strtoupper(trim($encomienda->sucursalOrigen->ciudad)) }}</span></div>
    <div class="ruta-row">DESTINO: <span class="ciudad">{{ strtoupper(trim($encomienda->sucursalDestino->ciudad)) }}</span></div>
    <div class="ruta-dir">
        {{ $encomienda->sucursalDestino->calle }}, {{ $encomienda->sucursalDestino->zona }}
        @if($encomienda->sucursalDestino->contacto) | Tel: {{ $encomienda->sucursalDestino->contacto }}@endif
    </div>

    {{-- DATOS REMITENTE / DESTINATARIO --}}
    <table class="datos-table">
        <tr>
            <td class="lbl">Remitente:</td>
            <td>{{ strtoupper($encomienda->nombre_remitente) }}</td>
        </tr>
        <tr>
            <td class="lbl">C.I./Tel:</td>
            <td>{{ $encomienda->contacto_remitente ?? '—' }}</td>
        </tr>
        <tr>
            <td class="lbl">Consignatario:</td>
            <td>{{ strtoupper($encomienda->nombre_destinatario) }}</td>
        </tr>
        <tr>
            <td class="lbl">Teléfono:</td>
            <td>{{ $encomienda->contacto_destinatario ?? '—' }}</td>
        </tr>
        @if($encomienda->direccion_destinatario)
        <tr>
            <td class="lbl">Dirección:</td>
            <td>{{ $encomienda->direccion_destinatario }}</td>
        </tr>
        @endif
    </table>

    {{-- DETALLE PAQUETES --}}
    <table class="detalle-table">
        <thead>
            <tr>
                <th colspan="3">Detalle</th>
            </tr>
            <tr>
                <th style="width:13%;">Cant.</th>
                <th>Descripción</th>
                <th style="width:25%;">Flete Bs</th>
            </tr>
        </thead>
        <tbody>
            @foreach($encomienda->paquetes as $paquete)
            <tr>
                <td>1</td>
                <td class="desc">{{ $paquete->descripcion ?: $encomienda->descripcion_contenido }}</td>
                <td>{{ number_format($paquete->precio, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="totales">
                <td colspan="2" style="text-align:right;">Totales:</td>
                <td>{{ number_format($encomienda->precio, 2) }}</td>
            </tr>
        </tfoot>
    </table>

    {{-- NOTAS --}}
    <div class="notas">
        S/D: Sin Dinero ni objetos de valor / Contenido no declarado / Interprovincial
    </div>

    <div class="sep">- - - - - - - - - - - - - - - - - - -</div>

    {{-- MONTO TOTAL --}}
    <div class="monto-total">Bs {{ number_format($encomienda->precio, 2) }}</div>

    {{-- MONTO EN LETRAS --}}
    @php
        function numLetras($n) {
            if ($n == 0) return 'cero';
            if ($n == 100) return 'cien';
            $u = ['','uno','dos','tres','cuatro','cinco','seis','siete','ocho','nueve',
                  'diez','once','doce','trece','catorce','quince','dieciséis','diecisiete','dieciocho','diecinueve'];
            $d = ['','','veinte','treinta','cuarenta','cincuenta','sesenta','setenta','ochenta','noventa'];
            $c = ['','ciento','doscientos','trescientos','cuatrocientos','quinientos',
                  'seiscientos','setecientos','ochocientos','novecientos'];
            $r = '';
            if ($n >= 100) { $r = $c[(int)($n/100)]; $n = $n % 100; if ($n > 0) $r .= ' '; }
            if ($n >= 20)  { $r .= $d[(int)($n/10)]; if ($n % 10 > 0) $r .= ' y ' . $u[$n % 10]; }
            elseif ($n > 0) { $r .= $u[$n]; }
            return $r;
        }
        $entero   = (int) $encomienda->precio;
        $centavos = round(($encomienda->precio - $entero) * 100);
        $miles    = (int)($entero / 1000);
        $resto    = $entero % 1000;
        $texto    = '';
        if ($miles == 1)     $texto = 'mil ';
        elseif ($miles > 1)  $texto = numLetras($miles) . ' mil ';
        $texto .= numLetras($resto);
    @endphp
    <div class="monto-son">
        <b>SON:</b> {{ ucfirst($texto) }} {{ str_pad($centavos, 2, '0', STR_PAD_LEFT) }}/100 Bs.
    </div>

    {{-- SALDO --}}
    <div class="saldo-box">
        <b>Cancelado:</b> Bs {{ number_format(max((float)($encomienda->monto_cancelado ?? 0), (float)($encomienda->monto_pagado ?? 0)), 2) }}
        &nbsp;|&nbsp;
        <b>Por Pagar:</b> Bs {{ number_format($encomienda->saldo_pendiente, 2) }}
    </div>

    {{-- ESTADO DE PAGO DESTACADO --}}
    <div class="estado-pago-box">
        @if($encomienda->estado_pago === 'pagado')
            ✔ ESTADO: CANCELADO
        @else
            ⚠ ESTADO: POR PAGAR | SALDO: Bs {{ number_format($encomienda->saldo_pendiente, 2) }}
        @endif
    </div>

    {{-- FOOTER --}}
    <div class="footer">
        {{ \App\Models\ConfiguracionSistema::get('nombre_empresa', 'Mi Empresa') }} © {{ now()->year }}<br>
        Documento generado automáticamente | Gracias por su confianza
    </div>

</body>
</html>
