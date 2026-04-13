<x-filament-panels::page>

    <x-filament::section>
        <x-slot name="heading">⚙️ Configuración del Sistema</x-slot>
        <x-slot name="description">Personaliza el nombre, logo y datos de tu empresa. Los cambios se reflejan en todo el sistema y en los PDFs generados.</x-slot>

        <form wire:submit.prevent="guardar">
            {{ $this->form }}

            <div class="mt-6">
                <x-filament::button type="submit" icon="heroicon-o-check">
                    Guardar Configuración
                </x-filament::button>
            </div>
        </form>
    </x-filament::section>

    {{-- Preview del logo actual --}}
    @php
        $logoPath = \App\Models\ConfiguracionSistema::get('logo_path', '');
        $tieneLogo = !empty($logoPath) && \Storage::disk('public')->exists($logoPath);
        $nombreEmpresa = \App\Models\ConfiguracionSistema::get('nombre_empresa', 'Mi Empresa');
    @endphp

    @if($tieneLogo)
    <x-filament::section>
        <x-slot name="heading">Vista Previa del Logo Actual</x-slot>
        <div class="flex items-center gap-4 p-4 bg-gray-50 dark:bg-gray-800 rounded-xl">
            <img src="{{ \Storage::url($logoPath) }}"
                 alt="{{ $nombreEmpresa }}"
                 style="max-height: 60px; width: auto; object-fit: contain;">
            <div>
                <div class="font-bold text-lg text-gray-800 dark:text-gray-100">{{ $nombreEmpresa }}</div>
                <div class="text-sm text-gray-500">Logo actual del sistema</div>
            </div>
        </div>
    </x-filament::section>
    @endif

</x-filament-panels::page>
