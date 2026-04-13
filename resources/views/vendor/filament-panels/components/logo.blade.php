@php
    $logoPath      = \App\Models\ConfiguracionSistema::get('logo_path', '');
    $nombreEmpresa = \App\Models\ConfiguracionSistema::get('nombre_empresa', 'Mi Sistema');
    $tieneLogo     = !empty($logoPath) && \Storage::disk('public')->exists($logoPath);
@endphp

@if ($tieneLogo)
    <img src="{{ \Storage::url($logoPath) }}"
         alt="{{ $nombreEmpresa }}"
         style="height: 2rem; width: auto; object-fit: contain;">
@else
    <span style="font-size: 1.1rem; font-weight: 700; color: inherit;">
        {{ $nombreEmpresa }}
    </span>
@endif
