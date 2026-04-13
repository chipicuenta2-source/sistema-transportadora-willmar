<x-filament-panels::page>

    <x-filament::section>
        <x-slot name="heading">🎨 Color Principal del Sistema</x-slot>
        <x-slot name="description">El color seleccionado se aplica a botones, enlaces y elementos destacados.</x-slot>

        {{-- GRID DE COLORES --}}
        <div class="grid grid-cols-4 sm:grid-cols-5 md:grid-cols-10 gap-3 mb-6">
            @foreach(\App\Filament\Pages\Preferencias::coloresDisponibles() as $clave => $info)
            <button
                wire:click="seleccionarColor('{{ $clave }}')"
                type="button"
                title="{{ $info['label'] }}"
                class="flex flex-col items-center gap-1.5 p-2 rounded-xl border-2 transition-all
                    {{ $colorSeleccionado === $clave
                        ? 'border-gray-900 dark:border-white scale-110 shadow-lg'
                        : 'border-transparent hover:border-gray-300 dark:hover:border-gray-500' }}">
                {{-- Círculo de color --}}
                <div class="w-10 h-10 rounded-full shadow-md ring-2 ring-white dark:ring-gray-800 transition-transform"
                     style="background-color: {{ $info['hex'] }};">
                    @if($colorSeleccionado === $clave)
                    <div class="w-full h-full flex items-center justify-center">
                        <svg class="w-5 h-5 text-white drop-shadow" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    @endif
                </div>
                {{-- Nombre --}}
                <span class="text-xs text-center leading-tight font-medium
                    {{ $colorSeleccionado === $clave
                        ? 'text-gray-900 dark:text-white font-bold'
                        : 'text-gray-500 dark:text-gray-400' }}">
                    {{ $info['label'] }}
                </span>
            </button>
            @endforeach
        </div>

        {{-- PREVIEW --}}
        <div class="mb-6 p-4 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Vista previa — color seleccionado:</p>
            <div class="flex flex-wrap items-center gap-3">
                {{-- Muestra el color actual del sistema como referencia --}}
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 rounded-full shadow" style="background-color: {{ \App\Filament\Pages\Preferencias::coloresDisponibles()[$colorSeleccionado]['hex'] ?? '#3b82f6' }};"></div>
                    <span class="text-sm font-bold text-gray-700 dark:text-gray-200">
                        {{ \App\Filament\Pages\Preferencias::coloresDisponibles()[$colorSeleccionado]['label'] ?? $colorSeleccionado }}
                    </span>
                </div>
                <span class="text-xs text-gray-400 dark:text-gray-500 font-mono">
                    {{ \App\Filament\Pages\Preferencias::coloresDisponibles()[$colorSeleccionado]['hex'] ?? '' }}
                </span>
                @if($colorSeleccionado === (auth()->user()->color_tema ?? 'Blue'))
                <span class="px-2 py-0.5 text-xs rounded-full bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300 font-semibold">
                    ✔ Color actual guardado
                </span>
                @else
                <span class="px-2 py-0.5 text-xs rounded-full bg-yellow-100 text-yellow-700 dark:bg-yellow-900 dark:text-yellow-300 font-semibold">
                    ⚠ Sin guardar
                </span>
                @endif
            </div>
        </div>

        {{-- BOTÓN GUARDAR --}}
        <x-filament::button
            wire:click="guardar"
            icon="heroicon-o-check"
            size="lg">
            Guardar y Aplicar Color
        </x-filament::button>

        <p class="text-xs text-gray-400 mt-3">
            💡 Después de guardar, recarga la página (F5) para ver el nuevo color aplicado en todo el sistema.
        </p>
    </x-filament::section>

</x-filament-panels::page>
