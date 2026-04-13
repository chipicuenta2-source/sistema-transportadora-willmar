<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"/>
    <title>Comprobante de Entrega - {{ $encomienda->numero_guia }}</title>
    <style>
        @page { margin: 3mm 4mm; size: 80mm auto; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 7.5pt;
            color: #000;
            width: 72mm;
            line-height: 1.35;
        }
        @media print {
            @page { size: 80mm auto; margin: 3mm 4mm; }
            body { width: 72mm; font-size: 7pt; }
        }

        /* ENCABEZADO */
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 5px;
            margin-bottom: 5px;
        }
        .header h1 { font-size: 12pt; font-weight: 900; margin: 1px 0; }
        .header .subtitulo { font-size: 8pt; font-weight: 900; margin: 2px 0; }
        .header .guia { font-size: 11pt; font-weight: 900; margin: 4px 0 1px 0; letter-spacing: 1px; }
        .header .fecha { font-size: 6.5pt; }

        /* BADGE COMPROBANTE */
        .badge-comprobante {
            border: 2px solid #000;
            text-align: center;
            padding: 3px 5px;
            margin-bottom: 5px;
            font-size: 9pt;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* RUTA */
        .ruta {
            text-align: center;
            background: #000;
            color: #fff;
            font-size: 9pt;
            font-weight: 900;
            padding: 3px;
            margin-bottom: 5px;
        }

        /* TABLA DE DATOS */
        .datos-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4px;
            font-size: 7pt;
        }
        .datos-table td {
            border: 0.8px solid #000;
            padding: 2px 3px;
            vertical-align: top;
        }
        .datos-table td.lbl {
            width: 30%;
            font-weight: 900;
            white-space: nowrap;
        }

        /* DETALLE PAQUETES */
        .paquetes-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4px;
            font-size: 7pt;
        }
        .paquetes-table th {
            border: 0.8px solid #000;
            padding: 2px 3px;
            text-align: center;
            font-weight: 900;
        }
        .paquetes-table td {
            border: 0.8px solid #000;
            padding: 2px 3px;
            text-align: center;
        }
        .paquetes-table td.desc { text-align: left; }
        .paquetes-table .total-row td { font-weight: 900; }

        /* MONTO */
        .monto-box {
            text-align: right;
            font-size: 13pt;
            font-weight: 900;
            margin: 3px 0 1px 0;
        }
        .estado-pago-box {
            border: 1px solid #000;
            text-align: center;
            padding: 2px 4px;
            font-size: 7pt;
            margin-bottom: 5px;
        }

        /* SEPARADOR */
        .sep { text-align: center; font-size: 7pt; margin: 4px 0; }

        /* SECCIÓN FIRMAS */
        .firmas-titulo {
            font-size: 8pt;
            font-weight: 900;
            text-transform: uppercase;
            text-align: center;
            border-top: 1.5px solid #000;
            border-bottom: 1.5px solid #000;
            padding: 2px 0;
            margin-bottom: 6px;
            letter-spacing: 0.5px;
        }

        .firma-bloque {
            margin-bottom: 10px;
        }
        .firma-label {
            font-size: 7pt;
            font-weight: 900;
            text-transform: uppercase;
            margin-bottom: 2px;
        }
        .firma-linea {
            border-bottom: 1px solid #000;
            height: 20px;
            margin-bottom: 2px;
        }
        .firma-sub {
            font-size: 6pt;
            text-align: center;
            color: #444;
        }

        /* CUADRO CI */
        .ci-box {
            border: 0.8px solid #000;
            padding: 2px 4px;
            margin-top: 3px;
            font-size: 6.5pt;
        }
        .ci-box .ci-lbl { font-weight: 900; }
        .ci-linea {
            border-bottom: 1px solid #000;
            height: 14px;
            margin: 2px 0;
        }

        /* FECHA ENTREGA */
        .fecha-entrega-box {
            border: 0.8px solid #000;
            padding: 3px 5px;
            margin-bottom: 6px;
            font-size: 7pt;
        }
        .fecha-entrega-box .lbl { font-weight: 900; }
        .fecha-entrega-linea {
            border-bottom: 1px solid #000;
            height: 14px;
            margin-top: 3px;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            font-size: 6pt;
            border-top: 1px dashed #000;
            padding-top: 3px;
            margin-top: 5px;
        }
    </style>
</head>
<body>

    {{-- ENCABEZADO --}}
    <div class="header">
        <h1>{{ strtoupper(\App\Models\ConfiguracionSistema::get('nombre_empresa', 'Mi Empresa')) }}</h1>
        <div class="subtitulo">NO VÁLIDO PARA CRÉDITO FISCAL</div>
        <div class="guia">{{ $encomienda->numero_guia }}</div>
        <div class="fecha">Impreso: {{ now()->format('d/m/Y H:i') }}</div>
    </div>

    {{-- BADGE --}}
    <div class="badge-comprobante">✍ Comprobante de Entrega</div>

    {{-- RUTA --}}
    <div class="ruta">
        {{ strtoupper(trim($encomienda->sucursalOrigen->ciudad)) }}
        &nbsp;➜&nbsp;
        {{ strtoupper(trim($encomienda->sucursalDestino->ciudad)) }}
    </div>

    {{-- DATOS REMITENTE / DESTINATARIO --}}
    <table class="datos-table">
        <tr>
            <td class="lbl">Remitente:</td>
            <td>{{ strtoupper($encomienda->nombre_remitente) }}</td>
        </tr>
        <tr>
            <td class="lbl">Tel. Rem.:</td>
            <td>{{ $encomienda->contacto_remitente ?? '—' }}</td>
        </tr>
        <tr>
            <td class="lbl">Destinatario:</td>
            <td>{{ strtoupper($encomienda->nombre_destinatario) }}</td>
        </tr>
        <tr>
            <td class="lbl">Tel. Dest.:</td>
            <td>{{ $encomienda->contacto_destinatario ?? '—' }}</td>
        </tr>
        <tr>
            <td class="lbl">Descripción:</td>
            <td>{{ $encomienda->descripcion_contenido ?? '—' }}</td>
        </tr>
    </table>

    {{-- DETALLE PAQUETES --}}
    <table class="paquetes-table">
        <thead>
            <tr>
                <th style="width:12%;">#</th>
                <th>Descripción</th>
                <th style="width:25%;">Bs.</th>
            </tr>
        </thead>
        <tbody>
            @foreach($encomienda->paquetes as $i => $paquete)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td class="desc">{{ $paquete->descripcion ?: $encomienda->descripcion_contenido }}</td>
                <td>{{ number_format($paquete->precio, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="2" style="text-align:right;">TOTAL:</td>
                <td>{{ number_format($encomienda->precio, 2) }}</td>
            </tr>
        </tfoot>
    </table>

    {{-- MONTO Y ESTADO --}}
    <div class="monto-box">Bs {{ number_format($encomienda->precio, 2) }}</div>
    <div class="estado-pago-box">
        @if($encomienda->estado_pago === 'pagado')
            <strong>✔ PAGADO EN ORIGEN</strong>
        @else
            <strong>⚠ CON SALDO PENDIENTE</strong>
            &nbsp;|&nbsp; Pagado: Bs {{ number_format($encomienda->monto_pagado, 2) }}
            &nbsp;|&nbsp; Saldo: Bs {{ number_format($encomienda->saldo_pendiente, 2) }}
        @endif
    </div>

    <div class="sep">- - - - - - - - - - - - - - - - - -</div>

    {{-- SECCIÓN DE FIRMAS --}}
    <div class="firmas-titulo">✍ Sección de Recepción y Entrega</div>

    {{-- FECHA DE ENTREGA --}}
    <div class="fecha-entrega-box">
        <span class="lbl">Fecha y Hora de Entrega:</span>
        <div class="fecha-entrega-linea"></div>
    </div>

    {{-- FIRMA DESTINATARIO --}}
    <div class="firma-bloque">
        <div class="firma-label">Firma del Destinatario / Receptor:</div>
        <div class="firma-linea"></div>
        <div class="firma-sub">Nombre completo y firma</div>
        <div class="ci-box">
            <div class="ci-lbl">C.I. / Documento de Identidad:</div>
            <div class="ci-linea"></div>
            <div class="ci-lbl">Relación con el destinatario (si aplica):</div>
            <div class="ci-linea"></div>
        </div>
    </div>

    {{-- FIRMA ENTREGADOR --}}
    <div class="firma-bloque">
        <div class="firma-label">Entregado por ({{ \App\Models\ConfiguracionSistema::get('nombre_empresa', 'Mi Empresa') }}):</div>
        <div class="firma-linea"></div>
        <div class="firma-sub">Nombre y firma del responsable de entrega</div>
    </div>

    <div class="sep">================================</div>

    {{-- FOOTER --}}
    <div class="footer">
        Este comprobante es válido como constancia de entrega.<br>
        {{ \App\Models\ConfiguracionSistema::get('nombre_empresa', 'Mi Empresa') }} © {{ now()->year }} — Gracias por su confianza
    </div>

</body>
</html>
