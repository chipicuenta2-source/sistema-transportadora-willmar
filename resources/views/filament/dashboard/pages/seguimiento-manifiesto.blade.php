<x-filament-panels::page>

    {{-- BÚSQUEDA --}}
    <x-filament::section>
        <x-slot name="heading">🔍 Buscar Manifiesto por Código</x-slot>
        <form wire:submit.prevent="buscar">
            <div class="flex gap-4 items-end">
                <div class="flex-1">{{ $this->form }}</div>
                <x-filament::button type="submit" icon="heroicon-o-magnifying-glass" size="lg">
                    Buscar
                </x-filament::button>
            </div>
        </form>
    </x-filament::section>

    @if($buscado)
        @if($manifiesto)

        <x-filament::section>
            <x-slot name="heading">🚛 Manifiesto Encontrado</x-slot>

            {{-- ESTADO ACTUAL --}}
            <div class="mb-5 flex items-center gap-3">
                <span class="text-sm font-semibold text-gray-500 dark:text-gray-400">Estado actual:</span>
                @php $color = $manifiesto->estado->getColor(); @endphp
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold
                    @if($color === 'success') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                    @elseif($color === 'warning') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                    @else bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200 @endif">
                    {{ $manifiesto->estado->getLabel() }}
                </span>
            </div>

            {{-- GRID DATOS --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-3">
                    <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Código</div>
                    <div class="font-mono font-bold text-primary-600 dark:text-primary-400">{{ $manifiesto->codigo_manifiesto }}</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-3">
                    <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Conductor</div>
                    <div class="font-semibold">{{ $manifiesto->conductor?->nombre_conductor ?? '-' }}</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-3">
                    <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Vehículo</div>
                    <div class="font-semibold">{{ $manifiesto->vehiculo?->placa ?? '-' }}</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-3">
                    <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Fecha Envío</div>
                    <div class="font-semibold">{{ \Carbon\Carbon::parse($manifiesto->fecha_envio)->format('d/m/Y') }} {{ $manifiesto->hora_envio }}</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-3">
                    <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Origen</div>
                    <div class="font-semibold">{{ $manifiesto->sucursalOrigen?->ciudad ?? '-' }}</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-3">
                    <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Destino</div>
                    <div class="font-semibold">{{ $manifiesto->sucursalDestino?->ciudad ?? '-' }}</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-3">
                    <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Encomiendas</div>
                    <div class="font-bold text-indigo-600 dark:text-indigo-400">{{ $manifiesto->encomiendas->count() }}</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-3">
                    <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Precio Total</div>
                    <div class="font-bold text-green-600 dark:text-green-400">Bs. {{ number_format($manifiesto->precio_total, 2) }}</div>
                </div>
            </div>

            {{-- TABLA ENCOMIENDAS --}}
            @if($manifiesto->encomiendas->count() > 0)
            <div class="rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden mb-6">
                <div class="px-4 py-2 bg-gray-50 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                    <span class="text-sm font-bold text-gray-700 dark:text-gray-200">📦 Encomiendas del Manifiesto</span>
                </div>
                <div class="overflow-y-auto" style="max-height: 280px;">
                    <table class="w-full text-xs">
                        <thead class="sticky top-0 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 uppercase">
                            <tr>
                                <th class="px-3 py-2 text-left">Nº Guía</th>
                                <th class="px-3 py-2 text-left">Remitente</th>
                                <th class="px-3 py-2 text-left">Destinatario</th>
                                <th class="px-3 py-2 text-right">Precio</th>
                                <th class="px-3 py-2 text-center">Estado Pago</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @foreach($manifiesto->encomiendas as $enc)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800">
                                <td class="px-3 py-2 font-mono font-bold text-primary-600 dark:text-primary-400">{{ $enc->numero_guia }}</td>
                                <td class="px-3 py-2">{{ $enc->nombre_remitente }}</td>
                                <td class="px-3 py-2">{{ $enc->nombre_destinatario }}</td>
                                <td class="px-3 py-2 text-right font-semibold">Bs. {{ number_format($enc->precio, 2) }}</td>
                                <td class="px-3 py-2 text-center">
                                    @if($enc->estado_pago === 'pagado')
                                        <span class="px-2 py-0.5 rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 font-semibold">✔ Cancelado</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300 font-semibold">⚠ Por Pagar</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            {{-- CAMBIAR ESTADO --}}
            <div class="border-t border-gray-200 dark:border-gray-700 pt-5">
                <h3 class="text-sm font-bold text-gray-700 dark:text-gray-300 mb-4 uppercase tracking-wide">
                    🔄 Cambiar Estado del Manifiesto
                </h3>
                <div class="flex flex-wrap gap-3 items-center">

                    <button wire:click="setEstado(1)" type="button"
                        @class([
                            'px-5 py-2 rounded-lg border-2 font-semibold text-sm transition-all',
                            'border-blue-500 bg-blue-500 text-white shadow-md'   => (int)$nuevoEstado === 1,
                            'border-blue-300 text-blue-600 dark:text-blue-400 hover:bg-blue-50 dark:hover:bg-blue-900/30' => (int)$nuevoEstado !== 1,
                        ])>
                        📋 Creado
                    </button>

                    <button wire:click="setEstado(2)" type="button"
                        @class([
                            'px-5 py-2 rounded-lg border-2 font-semibold text-sm transition-all',
                            'border-yellow-500 bg-yellow-500 text-white shadow-md' => (int)$nuevoEstado === 2,
                            'border-yellow-400 text-yellow-600 dark:text-yellow-400 hover:bg-yellow-50 dark:hover:bg-yellow-900/30' => (int)$nuevoEstado !== 2,
                        ])>
                        🚛 En Camino
                    </button>

                    <button wire:click="setEstado(3)" type="button"
                        @class([
                            'px-5 py-2 rounded-lg border-2 font-semibold text-sm transition-all',
                            'border-green-500 bg-green-500 text-white shadow-md' => (int)$nuevoEstado === 3,
                            'border-green-400 text-green-600 dark:text-green-400 hover:bg-green-50 dark:hover:bg-green-900/30' => (int)$nuevoEstado !== 3,
                        ])>
                        ✅ En Destino
                    </button>

                    <x-filament::button
                        wire:click="cambiarEstado"
                        icon="heroicon-o-check"
                        color="primary">
                        Guardar Cambio
                    </x-filament::button>

                    {{-- BOTÓN IMPRIMIR PDF --}}
                    {{-- Manifiesto completo solo para no-bodeguero --}}
                    @if(!auth()->user()->hasRole('Bodeguero'))
                    <a href="{{ route('manifiesto.pdf', $manifiesto->id) }}"
                       target="_blank"
                       class="inline-flex items-center gap-2 px-5 py-2 rounded-lg border-2 border-gray-400 text-gray-700 dark:text-gray-200 dark:border-gray-500 font-semibold text-sm hover:bg-gray-100 dark:hover:bg-gray-700 transition-all">
                        🖨️ Imprimir Manifiesto
                    </a>
                    @endif

                    {{-- Control físico para todos --}}
                    <a href="{{ route('manifiesto.control', $manifiesto->id) }}"
                       target="_blank"
                       class="inline-flex items-center gap-2 px-5 py-2 rounded-lg border-2 border-indigo-400 text-indigo-700 dark:text-indigo-300 dark:border-indigo-500 font-semibold text-sm hover:bg-indigo-50 dark:hover:bg-indigo-900/30 transition-all">
                        🗂️ Control Físico
                    </a>

                </div>
            </div>
        </x-filament::section>

        @else
        <x-filament::section>
            <div class="text-center py-10">
                <x-heroicon-o-magnifying-glass class="mx-auto h-14 w-14 text-gray-300 dark:text-gray-600 mb-3" />
                <p class="text-lg font-semibold text-gray-500 dark:text-gray-400">
                    No se encontró ningún manifiesto con ese código.
                </p>
                <p class="text-sm text-gray-400 mt-1">Verifica el código e intenta nuevamente.</p>
            </div>
        </x-filament::section>
        @endif
    @endif

</x-filament-panels::page>
