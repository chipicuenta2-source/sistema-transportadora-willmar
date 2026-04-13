<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Control de Caja</title>
<style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family: Arial, sans-serif; font-size:9px; color:#333; }
    .container { padding:12px 14px; }

    .header { text-align:center; border-bottom:3px solid #2c3e50; padding-bottom:8px; margin-bottom:10px; }
    .company  { font-size:17px; font-weight:bold; color:#2c3e50; }
    .title    { font-size:12px; font-weight:bold; color:#34495e; margin-top:2px; }
    .meta     { font-size:7.5px; color:#7f8c8d; margin-top:3px; }

    .cards { display:table; width:100%; margin-bottom:10px; border-spacing:5px; border-collapse:separate; }
    .card  { display:table-cell; border:1px solid #dee2e6; border-radius:4px; padding:5px 8px; text-align:center; background:#f8f9fa; }
    .cv    { font-size:12px; font-weight:bold; }
    .cl    { font-size:7px; color:#7f8c8d; text-transform:uppercase; margin-top:1px; }
    .cblue  { color:#2980b9; }
    .cgreen { color:#27ae60; }
    .corange{ color:#e67e22; }
    .cred   { color:#e74c3c; }

    h3 { font-size:9px; font-weight:bold; color:#2c3e50; text-transform:uppercase;
         border-bottom:1px solid #bdc3c7; padding-bottom:3px; margin:10px 0 6px; }

    table { width:100%; border-collapse:collapse; margin-bottom:10px; font-size:8px; }
    th { background:#34495e; color:#fff; padding:4px 5px; text-align:center;
         font-size:7.5px; text-transform:uppercase; }
    td { padding:3px 5px; border-bottom:1px solid #ecf0f1; }
    tr:nth-child(even) td { background:#f8f9fa; }
    .tfoot-main td { background:#2c3e50 !important; color:#fff !important; font-weight:bold; padding:5px; }
    .tfoot-sub  td { background:#546e7a !important; color:#fff !important; font-weight:bold; padding:4px; }
    .tr  { text-align:right; }
    .tc  { text-align:center; }
    .green  { color:#27ae60; font-weight:bold; }
    .orange { color:#e67e22; }
    .red    { color:#e74c3c; }
    .green-w  { color:#a5d6a7 !important; }
    .orange-w { color:#ffcc80 !important; }
    .red-w    { color:#ef9a9a !important; }

    .suc-title { font-size:9px; font-weight:bold; color:#1a5276; margin:8px 0 4px;
                 border-left:3px solid #2980b9; padding-left:6px; }

    .firmas { display:table; width:100%; margin-top:18px; }
    .fcol   { display:table-cell; width:33%; text-align:center; padding:0 12px; }
    .fline  { border-bottom:1px solid #2c3e50; height:22px; margin-bottom:3px; }
    .flbl   { font-size:7px; font-weight:bold; color:#2c3e50; text-transform:uppercase; }
    .footer { text-align:center; font-size:7px; color:#aaa; margin-top:10px;
              border-top:1px dashed #ccc; padding-top:5px; }
</style>
</head>
<body>
<div class="container">

    <div class="header">
        <div class="company">{{ strtoupper(\App\Models\ConfiguracionSistema::get('nombre_empresa', 'Mi Empresa')) }}</div>
        <div class="title">CONTROL DE CAJA POR SUCURSAL</div>
        <div class="meta">
            Período: {{ \Carbon\Carbon::parse($data['fecha_desde'])->format('d/m/Y') }}
            al {{ \Carbon\Carbon::parse($data['fecha_hasta'])->format('d/m/Y') }}
            &nbsp;|&nbsp; Emisión: {{ now()->format('d/m/Y H:i') }}
            &nbsp;|&nbsp; Total registros: {{ $resultados->count() }}
        </div>
    </div>

    {{-- CARDS --}}
    <div class="cards">
        <div class="card"><div class="cv cblue">{{ $resultados->count() }}</div><div class="cl">Encomiendas</div></div>
        <div class="card"><div class="cv cblue">Bs. {{ number_format($totales['facturado'],2) }}</div><div class="cl">Facturado</div></div>
        <div class="card"><div class="cv cgreen">Bs. {{ number_format($totales['cancelado'],2) }}</div><div class="cl">✔ Ingresó a Caja</div></div>
        <div class="card"><div class="cv corange">Bs. {{ number_format($totales['descuento'],2) }}</div><div class="cl">🏷 Descuentos</div></div>
        <div class="card"><div class="cv cred">Bs. {{ number_format($totales['saldo'],2) }}</div><div class="cl">⚠ Por Cobrar</div></div>
        <div class="card"><div class="cv cgreen">{{ $totales['canceladas'] }} <span style="color:#999;font-size:9px;">/</span> <span style="color:#e74c3c;">{{ $totales['por_pagar'] }}</span></div><div class="cl">Cancel. / x Pagar</div></div>
    </div>

    {{-- POR SUCURSAL --}}
    <h3>🏢 Resumen por Sucursal</h3>
    <table>
        <thead>
            <tr>
                <th style="text-align:left;">Sucursal</th>
                <th>Enc.</th>
                <th>Facturado (Bs.)</th>
                <th>Ingresó a Caja (Bs.)</th>
                <th>Descuentos (Bs.)</th>
                <th>Por Cobrar (Bs.)</th>
                <th>✔ Cancel.</th>
                <th>⚠ x Pagar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($porSucursal as $suc)
            <tr>
                <td style="font-weight:bold;">{{ $suc['ciudad'] }}</td>
                <td class="tc">{{ $suc['cantidad'] }}</td>
                <td class="tr">{{ number_format($suc['facturado'],2) }}</td>
                <td class="tr green">{{ number_format($suc['cancelado'],2) }}</td>
                <td class="tr orange">{{ $suc['descuento']>0 ? '- '.number_format($suc['descuento'],2) : '—' }}</td>
                <td class="tr red">{{ $suc['saldo']>0 ? number_format($suc['saldo'],2) : '—' }}</td>
                <td class="tc green">{{ $suc['canceladas'] }}</td>
                <td class="tc red">{{ $suc['por_pagar']>0 ? $suc['por_pagar'] : '—' }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="tfoot-main">
                <td>TOTAL GENERAL</td>
                <td class="tc">{{ $resultados->count() }}</td>
                <td class="tr">Bs. {{ number_format($totales['facturado'],2) }}</td>
                <td class="tr green-w">Bs. {{ number_format($totales['cancelado'],2) }}</td>
                <td class="tr orange-w">{{ $totales['descuento']>0 ? '- Bs. '.number_format($totales['descuento'],2) : '—' }}</td>
                <td class="tr red-w">{{ $totales['saldo']>0 ? 'Bs. '.number_format($totales['saldo'],2) : '—' }}</td>
                <td class="tc green-w">{{ $totales['canceladas'] }}</td>
                <td class="tc red-w">{{ $totales['por_pagar']?:' —' }}</td>
            </tr>
        </tfoot>
    </table>

    {{-- POR DÍA --}}
    <h3>📅 Resumen por Día</h3>
    <table>
        <thead>
            <tr>
                <th style="text-align:left;">Fecha</th>
                <th style="text-align:left;">Día</th>
                <th>Enc.</th>
                <th>Facturado (Bs.)</th>
                <th>Ingresó a Caja (Bs.)</th>
                <th>Descuentos (Bs.)</th>
                <th>Por Cobrar (Bs.)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($porDia as $dia)
            <tr>
                <td style="font-weight:bold;">{{ $dia['fecha_fmt'] }}</td>
                <td style="text-transform:capitalize; color:#7f8c8d;">{{ $dia['dia_semana'] }}</td>
                <td class="tc">{{ $dia['cantidad'] }}</td>
                <td class="tr">{{ number_format($dia['facturado'],2) }}</td>
                <td class="tr green">{{ number_format($dia['cancelado'],2) }}</td>
                <td class="tr orange">{{ $dia['descuento']>0 ? '- '.number_format($dia['descuento'],2) : '—' }}</td>
                <td class="tr red">{{ $dia['saldo']>0 ? number_format($dia['saldo'],2) : '—' }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="tfoot-main">
                <td colspan="2">TOTAL GENERAL</td>
                <td class="tc">{{ $resultados->count() }}</td>
                <td class="tr">Bs. {{ number_format($totales['facturado'],2) }}</td>
                <td class="tr green-w">Bs. {{ number_format($totales['cancelado'],2) }}</td>
                <td class="tr orange-w">{{ $totales['descuento']>0 ? '- Bs. '.number_format($totales['descuento'],2) : '—' }}</td>
                <td class="tr red-w">{{ $totales['saldo']>0 ? 'Bs. '.number_format($totales['saldo'],2) : '—' }}</td>
            </tr>
        </tfoot>
    </table>

    {{-- DETALLE POR SUCURSAL Y DÍA --}}
    @foreach($porSucYDia as $suc)
    <div class="suc-title">🏢 {{ $suc['ciudad'] }} — Detalle por Día</div>
    <table>
        <thead>
            <tr>
                <th style="text-align:left;">Fecha</th>
                <th>Enc.</th>
                <th>Facturado (Bs.)</th>
                <th>Ingresó a Caja (Bs.)</th>
                <th>Descuentos (Bs.)</th>
                <th>Por Cobrar (Bs.)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($suc['dias'] as $dia)
            <tr>
                <td style="font-weight:bold;">{{ $dia['fecha_fmt'] }}</td>
                <td class="tc">{{ $dia['cantidad'] }}</td>
                <td class="tr">{{ number_format($dia['facturado'],2) }}</td>
                <td class="tr green">{{ number_format($dia['cancelado'],2) }}</td>
                <td class="tr orange">{{ $dia['descuento']>0 ? '- '.number_format($dia['descuento'],2) : '—' }}</td>
                <td class="tr red">{{ $dia['saldo']>0 ? number_format($dia['saldo'],2) : '—' }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="tfoot-sub">
                <td>Subtotal {{ $suc['ciudad'] }}</td>
                <td class="tc">—</td>
                <td class="tr">Bs. {{ number_format($suc['subtotal_facturado'],2) }}</td>
                <td class="tr green-w">Bs. {{ number_format($suc['subtotal_cancelado'],2) }}</td>
                <td class="tr orange-w">{{ $suc['subtotal_descuento']>0 ? '- Bs. '.number_format($suc['subtotal_descuento'],2) : '—' }}</td>
                <td class="tr red-w">{{ $suc['subtotal_saldo']>0 ? 'Bs. '.number_format($suc['subtotal_saldo'],2) : '—' }}</td>
            </tr>
        </tfoot>
    </table>
    @endforeach

    <div class="firmas">
        <div class="fcol"><div class="fline"></div><div class="flbl">Responsable de Caja</div></div>
        <div class="fcol"><div class="fline"></div><div class="flbl">Supervisor</div></div>
        <div class="fcol"><div class="fline"></div><div class="flbl">Gerencia</div></div>
    </div>

    <div class="footer">
        {{ \App\Models\ConfiguracionSistema::get('nombre_empresa', 'Mi Empresa') }} © {{ now()->year }} &nbsp;|&nbsp; Generado el {{ now()->format('d/m/Y H:i:s') }}
    </div>

</div>
</body>
</html>
