@php
    $encomiendas    = $this->getEncomiendasSeleccionadasData();
    $totalPrecio    = collect($encomiendas)->sum('precio');
    $totalItems     = count($encomiendas);
@endphp

<div x-data="{ busqueda: '', resultados: [], buscando: false, timeout: null }"
     class="space-y-4">

    {{-- ── BUSCADOR ───────────────────────────────────────── --}}
    <div class="bg-gray-50 dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-4">
        <h3 class="text-sm font-bold text-gray-700 dark:text-gray-200 uppercase tracking-wide mb-3">
            🔍 Buscar y Agregar Encomiendas
        </h3>
        <div class="flex gap-3 items-center">
            <div class="relative flex-1">
                <input
                    type="text"
                    x-model="busqueda"
                    x-on:input="
                        clearTimeout(timeout);
                        if(busqueda.length >= 1) {
                            buscando = true;
                            timeout = setTimeout(() => {
                                $wire.getEncomiendasDisponibles(busqueda).then(r => {
                                    resultados = r;
                                    buscando = false;
                                });
                            }, 300);
                        } else {
                            resultados = [];
                            buscando = false;
                        }
                    "
                    placeholder="Escribe Nº guía, remitente o destinatario..."
                    class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 text-sm text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary-500 outline-none"
                />
                <div x-show="buscando" class="absolute right-3 top-2.5">
                    <svg class="animate-spin h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                    </svg>
                </div>
            </div>
            <button
                type="button"
                x-on:click="busqueda = ''; resultados = [];"
                class="px-3 py-2 text-xs rounded-lg border border-gray-300 dark:border-gray-600 text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                ✕ Limpiar
            </button>
        </div>

        {{-- RESULTADOS DE BÚSQUEDA --}}
        <div x-show="resultados.length > 0" class="mt-3 border border-gray-200 dark:border-gray-700 rounded-lg overflow-hidden">
            <table class="w-full text-xs">
                <thead class="bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 uppercase">
                    <tr>
                        <th class="px-3 py-2 text-left">Nº Guía</th>
                        <th class="px-3 py-2 text-left">Remitente</th>
                        <th class="px-3 py-2 text-left">Destinatario</th>
                        <th class="px-3 py-2 text-right">Precio</th>
                        <th class="px-3 py-2 text-center">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    <template x-for="enc in resultados" :key="enc.id">
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                            <td class="px-3 py-2 font-mono font-bold text-primary-600 dark:text-primary-400" x-text="enc.numero_guia"></td>
                            <td class="px-3 py-2" x-text="enc.nombre_remitente"></td>
                            <td class="px-3 py-2" x-text="enc.nombre_destinatario"></td>
                            <td class="px-3 py-2 text-right font-semibold" x-text="'Bs. ' + parseFloat(enc.precio).toFixed(2)"></td>
                            <td class="px-3 py-2 text-center">
                                <button
                                    type="button"
                                    x-on:click="
                                        $wire.agregarEncomienda(enc.id).then(() => {
                                            resultados = resultados.filter(r => r.id !== enc.id);
                                        });
                                    "
                                    class="px-3 py-1 rounded-md bg-primary-500 hover:bg-primary-600 text-white font-semibold text-xs transition">
                                    + Agregar
                                </button>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
            <div class="px-3 py-1 bg-gray-50 dark:bg-gray-800 text-xs text-gray-400 text-right">
                Mostrando <span x-text="resultados.length"></span> resultado(s) — máx. 30
            </div>
        </div>

        <div x-show="busqueda.length >= 1 && !buscando && resultados.length === 0"
             class="mt-2 text-xs text-gray-400 text-center py-2">
            Sin resultados para "<span x-text="busqueda"></span>"
        </div>
    </div>

    {{-- ── TABLA DE ENCOMIENDAS AGREGADAS ─────────────────── --}}
    <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">

        {{-- Cabecera con contador y total --}}
        <div class="flex items-center justify-between px-4 py-3 bg-gray-50 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center gap-2">
                <span class="text-sm font-bold text-gray-700 dark:text-gray-200">📦 Encomiendas en este Manifiesto</span>
                @if($totalItems > 0)
                <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-primary-100 text-primary-700 dark:bg-primary-900 dark:text-primary-300">
                    {{ $totalItems }}
                </span>
                @endif
            </div>
            @if($totalItems > 0)
            <div class="text-sm font-bold text-green-600 dark:text-green-400">
                Total: Bs. {{ number_format($totalPrecio, 2) }}
            </div>
            @endif
        </div>

        @if($totalItems > 0)
        {{-- Tabla con scroll si hay muchas --}}
        <div class="overflow-y-auto" style="max-height: 420px;">
            <table class="w-full text-sm">
                <thead class="sticky top-0 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 uppercase text-xs z-10">
                    <tr>
                        <th class="px-3 py-2 text-center w-10">#</th>
                        <th class="px-3 py-2 text-left">Nº Guía</th>
                        <th class="px-3 py-2 text-left">Remitente</th>
                        <th class="px-3 py-2 text-left">Destinatario</th>
                        <th class="px-3 py-2 text-left">Origen</th>
                        <th class="px-3 py-2 text-left">Destino</th>
                        <th class="px-3 py-2 text-right">Precio (Bs.)</th>
                        <th class="px-3 py-2 text-center">Quitar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @foreach($encomiendas as $i => $enc)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                        <td class="px-3 py-2 text-center text-gray-400 text-xs">{{ $i + 1 }}</td>
                        <td class="px-3 py-2 font-mono font-bold text-primary-600 dark:text-primary-400">
                            {{ $enc['numero_guia'] }}
                        </td>
                        <td class="px-3 py-2">{{ $enc['nombre_remitente'] }}</td>
                        <td class="px-3 py-2">{{ $enc['nombre_destinatario'] }}</td>
                        <td class="px-3 py-2 text-gray-500">{{ $enc['sucursal_origen']['ciudad'] ?? '-' }}</td>
                        <td class="px-3 py-2 text-gray-500">{{ $enc['sucursal_destino']['ciudad'] ?? '-' }}</td>
                        <td class="px-3 py-2 text-right font-semibold text-green-600 dark:text-green-400">
                            {{ number_format($enc['precio'], 2) }}
                        </td>
                        <td class="px-3 py-2 text-center">
                            <button
                                type="button"
                                wire:click="quitarEncomienda({{ $enc['id'] }})"
                                class="px-2 py-1 rounded-md bg-red-100 hover:bg-red-200 dark:bg-red-900/40 dark:hover:bg-red-900/70 text-red-600 dark:text-red-400 font-semibold text-xs transition">
                                ✕
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                {{-- FILA TOTAL --}}
                <tfoot class="sticky bottom-0 bg-gray-100 dark:bg-gray-700 font-bold text-gray-800 dark:text-gray-100 text-xs border-t-2 border-gray-300 dark:border-gray-600">
                    <tr>
                        <td colspan="6" class="px-3 py-2 text-right uppercase">
                            TOTAL ({{ $totalItems }} encomiendas):
                        </td>
                        <td class="px-3 py-2 text-right text-green-700 dark:text-green-300">
                            {{ number_format($totalPrecio, 2) }}
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        @else
        <div class="text-center py-10 text-gray-400">
            <x-heroicon-o-inbox class="mx-auto h-10 w-10 mb-2 opacity-40" />
            <p class="text-sm">Aún no hay encomiendas agregadas.</p>
            <p class="text-xs mt-1">Busca por número de guía, remitente o destinatario.</p>
        </div>
        @endif
    </div>

</div>
