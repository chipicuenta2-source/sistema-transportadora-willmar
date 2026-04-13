<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Control Manifiesto {{ $manifiesto->codigo_manifiesto }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Courier New', monospace;
            font-size: 9.5px;
            font-weight: bold;
            color: #000;
            background: #fff;
            width: 72mm;
            line-height: 1.25;
        }

        .container { width: 72mm; padding: 3mm 2mm; }

        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 3mm;
            margin-bottom: 3mm;
        }
        .empresa { font-size: 13px; font-weight: 900; letter-spacing: 1px; white-space: nowrap; }
        .sub { font-size: 8.5px; font-weight: bold; margin-top: 1mm; }

        .doc-title {
            font-size: 11px; font-weight: 900; text-align: center;
            background: #000; color: #fff;
            padding: 2mm; margin: 2mm 0; letter-spacing: 0.5px;
        }

        .ruta {
            text-align: center; font-size: 12px; font-weight: 900;
            border: 2px solid #000; padding: 2mm; margin-bottom: 3mm;
        }

        .info-box {
            border: 1px solid #000; padding: 2mm;
            margin-bottom: 3mm; font-size: 9px;
            font-weight: bold; line-height: 1.6;
        }
        .info-box .lbl { font-weight: 900; }

        .tabla-titulo {
            font-size: 8.5px; font-weight: 900; text-transform: uppercase;
            margin-bottom: 1mm; text-align: center; letter-spacing: 0.5px;
        }

        table { width: 100%; border-collapse: collapse; font-size: 8.5px; font-weight: bold; }

        table thead tr th {
            background: #000; color: #fff;
            padding: 2mm 1mm; text-align: center;
            font-size: 8px; font-weight: 900; letter-spacing: 0.3px;
        }

        table tbody tr td {
            padding: 2.5mm 1mm;
            border-bottom: 1px dashed #999;
            vertical-align: middle;
            text-align: center;
        }

        .td-num  { width: 7%;  color: #333; font-size: 7.5px; }
        .td-guia { width: 35%; font-weight: 900; text-align: left; padding-left: 1.5mm; font-size: 9px; }
        .td-cant { width: 18%; }
        .td-check { width: 20%; }

        .cant-box {
            border: 1.5px solid #000;
            width: 10mm; height: 6mm;
            margin: 0 auto; display: block;
        }
        .check-box {
            border: 1.5px solid #000;
            width: 6mm; height: 6mm;
            margin: 0 auto; display: block;
        }

        .totales {
            border-top: 2px solid #000;
            margin-top: 2mm; padding-top: 2mm;
            font-size: 9px; font-weight: 900; text-align: right;
        }

        .footer { margin-top: 4mm; border-top: 1px dashed #000; padding-top: 3mm; }
        .footer-grid { display: table; width: 100%; }
        .footer-col { display: table-cell; width: 50%; padding: 0 1mm; }
        .firma-grande { border-bottom: 1px solid #000; height: 8mm; margin-bottom: 1mm; }
        .firma-lbl { text-align: center; font-size: 7.5px; font-weight: 900; text-transform: uppercase; }
        .emision { text-align: center; font-size: 7.5px; font-weight: bold; color: #333; margin-top: 3mm; }
    </style>
</head>
<body>
<div class="container">

    <div class="header">
        <div class="empresa">TRANSPORTADORA WILL MAR</div>
        <div class="sub">SANTA CRUZ · ORURO · COCHABAMBA</div>
    </div>

    <div class="doc-title">CONTROL DE MANIFIESTO</div>

    <div class="ruta">
        {{ strtoupper($manifiesto->sucursalOrigen->ciudad ?? 'ORIGEN') }}
        &nbsp;>&nbsp;
        {{ strtoupper($manifiesto->sucursalDestino->ciudad ?? 'DESTINO') }}
    </div>

    <div class="info-box">
        <span class="lbl">Código:</span> {{ $manifiesto->codigo_manifiesto }}<br>
        <span class="lbl">Fecha:</span> {{ \Carbon\Carbon::parse($manifiesto->fecha_envio)->format('d/m/Y') }} {{ $manifiesto->hora_envio }}<br>
        <span class="lbl">Conductor:</span> {{ $manifiesto->conductor?->nombre_conductor ?? '-' }}<br>
        <span class="lbl">Vehículo:</span> {{ $manifiesto->vehiculo?->placa ?? '-' }}<br>
        <span class="lbl">Total guías:</span> {{ $manifiesto->encomiendas->count() }}
    </div>

    <div class="tabla-titulo">— Listado de Guías —</div>

    <table>
        <thead>
            <tr>
                <th class="td-num">#</th>
                <th class="td-guia" style="text-align:left; padding-left:1.5mm;">GUÍA</th>
                <th class="td-cant">CANT.</th>
                <th class="td-check">ENVÍO</th>
                <th class="td-check">ENTREGA</th>
            </tr>
        </thead>
        <tbody>
            @forelse($manifiesto->encomiendas as $i => $enc)
            <tr>
                <td class="td-num">{{ $i + 1 }}</td>
                <td class="td-guia">{{ $enc->numero_guia }}</td>
                <td class="td-cant"><div class="cant-box"></div></td>
                <td class="td-check"><div class="check-box"></div></td>
                <td class="td-check"><div class="check-box"></div></td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center; padding:3mm;">Sin guías</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="totales">TOTAL: {{ $manifiesto->encomiendas->count() }} guías</div>

    <div class="footer">
        <div class="footer-grid">
            <div class="footer-col">
                <div class="firma-grande"></div>
                <div class="firma-lbl">Of. Despacho</div>
            </div>
            <div class="footer-col">
                <div class="firma-grande"></div>
                <div class="firma-lbl">Conductor</div>
            </div>
        </div>
        <div class="emision">Emitido: {{ now()->format('d/m/Y H:i') }}</div>
    </div>

</div>
</body>
</html>
