<x-filament-panels::page>

    {{-- BÚSQUEDA --}}
    <x-filament::section>
        <x-slot name="heading">🔍 Buscar Encomienda por Número de Guía</x-slot>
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
        @if($encomienda)

        {{-- ══════════════════════════════════════════ --}}
        {{-- DATOS DE LA ENCOMIENDA                     --}}
        {{-- ══════════════════════════════════════════ --}}
        <x-filament::section>
            <x-slot name="heading">📦 Encomienda Encontrada</x-slot>

            {{-- ESTADO ACTUAL --}}
            <div class="mb-5 flex items-center gap-3">
                <span class="text-sm font-semibold text-gray-500 dark:text-gray-400">Estado actual:</span>
                @php $color = $encomienda->estado->getColor(); @endphp
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold
                    @if($color === 'success') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                    @elseif($color === 'warning') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                    @else bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200 @endif">
                    {{ $encomienda->estado->getLabel() }}
                </span>

                {{-- BADGE PAGO --}}
                @if($encomienda->estado_pago === 'pagado')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                        ✅ Pagado
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300">
                        ⚠ Saldo pendiente: Bs. {{ number_format($encomienda->saldo_pendiente, 2) }}
                    </span>
                @endif
            </div>

            {{-- GRID DATOS --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-3">
                    <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Nº Guía</div>
                    <div class="font-mono font-bold text-primary-600 dark:text-primary-400">{{ $encomienda->numero_guia }}</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-3">
                    <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Remitente</div>
                    <div class="font-semibold">{{ $encomienda->nombre_remitente }}</div>
                    @if($encomienda->contacto_remitente)
                    <div class="text-xs text-gray-400">{{ $encomienda->contacto_remitente }}</div>
                    @endif
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-3">
                    <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Destinatario</div>
                    <div class="font-semibold">{{ $encomienda->nombre_destinatario }}</div>
                    @if($encomienda->contacto_destinatario)
                    <div class="text-xs text-gray-400">{{ $encomienda->contacto_destinatario }}</div>
                    @endif
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-3">
                    <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Precio Total</div>
                    <div class="font-bold text-green-600 dark:text-green-400">Bs. {{ number_format($encomienda->precio, 2) }}</div>
                    <div class="text-xs mt-1">Pagado: <span class="text-green-500 font-semibold">Bs. {{ number_format($encomienda->monto_pagado, 2) }}</span></div>
                    @if($encomienda->estado_pago === 'con_saldo')
                    <div class="text-xs">Saldo: <span class="text-red-500 font-semibold">Bs. {{ number_format($encomienda->saldo_pendiente, 2) }}</span></div>
                    @endif
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-3">
                    <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Origen</div>
                    <div class="font-semibold">{{ $encomienda->sucursalOrigen?->ciudad ?? '-' }}</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-3">
                    <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Destino</div>
                    <div class="font-semibold">{{ $encomienda->sucursalDestino?->ciudad ?? '-' }}</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-3">
                    <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Paquetes</div>
                    <div class="font-semibold">{{ $encomienda->cantidad_paquetes }}</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-3">
                    <div class="text-xs text-gray-500 uppercase font-semibold mb-1">Fecha Registro</div>
                    <div class="font-semibold">{{ $encomienda->created_at->format('d/m/Y H:i') }}</div>
                </div>
            </div>

            {{-- ══════════════════════════════════════════ --}}
            {{-- PANEL DE COBRO DE SALDO (solo si hay saldo) --}}
            {{-- ══════════════════════════════════════════ --}}
            @if($encomienda->estado_pago === 'con_saldo')
            <div class="border border-red-300 dark:border-red-700 rounded-xl p-4 mb-5 bg-red-50 dark:bg-red-900/20">

                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h3 class="text-sm font-bold text-red-700 dark:text-red-400 uppercase tracking-wide">
                            💳 Cobro de Saldo Pendiente
                        </h3>
                        <p class="text-xs text-red-500 dark:text-red-400 mt-0.5">
                            Saldo a cobrar: <strong>Bs. {{ number_format($encomienda->saldo_pendiente, 2) }}</strong>
                        </p>
                    </div>
                    <button
                        wire:click="toggleMostrarPago"
                        type="button"
                        class="px-4 py-2 rounded-lg border-2 font-semibold text-sm transition-all
                            @if($mostrarPago) border-gray-400 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200
                            @else border-red-500 bg-red-500 text-white hover:bg-red-600 @endif">
                        @if($mostrarPago) ✕ Cancelar @else 💰 Registrar Pago @endif
                    </button>
                </div>

                @if($mostrarPago)
                <div class="mt-3 flex flex-col gap-4">

                    <div class="flex flex-wrap gap-3 items-end">

                        {{-- INPUT DESCUENTO --}}
                        <div class="flex-1 min-w-40">
                            <label class="block text-xs font-bold text-orange-700 dark:text-orange-400 mb-1 uppercase">
                                🏷️ Descuento (Bs.)
                            </label>
                            <div class="flex items-center border-2 border-orange-300 dark:border-orange-600 rounded-lg overflow-hidden bg-white dark:bg-gray-900">
                                <span class="px-3 py-2 bg-orange-50 dark:bg-orange-900/30 text-sm font-bold text-orange-600 dark:text-orange-400 border-r border-orange-300 dark:border-orange-600">
                                    Bs.
                                </span>
                                <input
                                    type="number"
                                    wire:model.blur="montoDescuento"
                                    min="0"
                                    max="{{ $encomienda->saldo_pendiente }}"
                                    step="0.01"
                                    placeholder="0.00"
                                    class="flex-1 px-3 py-2 text-sm bg-transparent outline-none text-gray-900 dark:text-gray-100"
                                />
                            </div>
                        </div>

                        {{-- INPUT MONTO A COBRAR --}}
                        <div class="flex-1 min-w-48">
                            <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1 uppercase">
                                Monto a Cobrar (Bs.)
                            </label>
                            <div class="flex items-center border-2 border-gray-300 dark:border-gray-600 rounded-lg overflow-hidden bg-white dark:bg-gray-900">
                                <span class="px-3 py-2 bg-gray-100 dark:bg-gray-700 text-sm font-bold text-gray-600 dark:text-gray-300 border-r border-gray-300 dark:border-gray-600">
                                    Bs.
                                </span>
                                <input
                                    type="number"
                                    wire:model.blur="montoPagoExtra"
                                    min="0.01"
                                    max="{{ max(0, $encomienda->saldo_pendiente - $montoDescuento) }}"
                                    step="0.01"
                                    placeholder="0.00"
                                    class="flex-1 px-3 py-2 text-sm bg-transparent outline-none text-gray-900 dark:text-gray-100"
                                />
                            </div>
                            @php $saldoAjustado = max(0, $encomienda->saldo_pendiente - $montoDescuento); @endphp
                            <div class="flex gap-2 mt-2">
                                <button
                                    wire:click="$set('montoPagoExtra', {{ $saldoAjustado }})"
                                    type="button"
                                    class="text-xs px-3 py-1 rounded-md bg-green-100 dark:bg-green-900/40 text-green-700 dark:text-green-400 font-semibold hover:bg-green-200 transition-all border border-green-300 dark:border-green-700">
                                    Pago total (Bs. {{ number_format($saldoAjustado, 2) }})
                                </button>
                            </div>
                        </div>

                        {{-- BOTÓN CONFIRMAR --}}
                        <x-filament::button
                            wire:click="registrarPago"
                            icon="heroicon-o-check-circle"
                            color="success"
                            size="lg">
                            Confirmar Cobro
                        </x-filament::button>

                    </div>

                    {{-- RESUMEN DEL COBRO --}}
                    <div class="rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-3 text-sm">
                        <div class="font-bold text-gray-600 dark:text-gray-300 mb-2 uppercase text-xs tracking-wide">📊 Resumen del cobro</div>
                        <div class="flex justify-between py-1 border-b border-gray-100 dark:border-gray-700">
                            <span class="text-gray-500">Saldo original:</span>
                            <span class="font-semibold">Bs. {{ number_format($encomienda->saldo_pendiente, 2) }}</span>
                        </div>
                        @if($montoDescuento > 0)
                        <div class="flex justify-between py-1 border-b border-gray-100 dark:border-gray-700 text-orange-600 dark:text-orange-400">
                            <span>— Descuento aplicado:</span>
                            <span class="font-semibold">Bs. {{ number_format($montoDescuento, 2) }}</span>
                        </div>
                        <div class="flex justify-between py-1 font-semibold">
                            <span class="text-gray-600 dark:text-gray-300">Saldo a cobrar tras descuento:</span>
                            <span class="text-blue-600 dark:text-blue-400">Bs. {{ number_format(max(0, $encomienda->saldo_pendiente - $montoDescuento), 2) }}</span>
                        </div>
                        @else
                        <div class="text-xs text-gray-400 mt-1 italic">Ingresa un descuento para ver el saldo ajustado.</div>
                        @endif
                    </div>

                </div>
                @endif
            </div>
            @else
            {{-- PAGADO COMPLETAMENTE --}}
            <div class="flex items-center gap-2 px-4 py-3 rounded-xl bg-green-50 dark:bg-green-900/20 border border-green-300 dark:border-green-700 mb-5">
                <span class="text-green-600 dark:text-green-400 font-bold text-sm">✅ Encomienda completamente pagada — Bs. {{ number_format($encomienda->precio, 2) }}</span>
            </div>
            @endif

            {{-- ══════════════════════════════════════════ --}}
            {{-- CAMBIAR ESTADO                             --}}
            {{-- ══════════════════════════════════════════ --}}
            <div class="border-t border-gray-200 dark:border-gray-700 pt-5">
                <h3 class="text-sm font-bold text-gray-700 dark:text-gray-300 mb-4 uppercase tracking-wide">
                    🔄 Cambiar Estado de la Encomienda
                </h3>
                <div class="flex flex-wrap gap-3 items-center">

                    {{-- SELECTOR DESPLEGABLE DE ESTADO --}}
                    <select wire:model="nuevoEstado"
                        class="px-4 py-2 rounded-lg border-2 font-semibold text-sm
                               border-gray-300 dark:border-gray-600
                               bg-white dark:bg-gray-800
                               text-gray-800 dark:text-gray-100
                               focus:border-primary-500 focus:ring-2 focus:ring-primary-500
                               transition-all cursor-pointer min-w-[180px]">
                        <option value="1" class="bg-white dark:bg-gray-800">📋 Registrada</option>
                        <option value="2" class="bg-white dark:bg-gray-800">🚛 En Camino</option>
                        <option value="3" class="bg-white dark:bg-gray-800">📍 En Destino</option>
                        <option value="4" class="bg-white dark:bg-gray-800">✅ Entregada</option>
                    </select>

                    <x-filament::button
                        wire:click="cambiarEstado"
                        icon="heroicon-o-check"
                        color="primary">
                        Guardar Cambio
                    </x-filament::button>

                    {{-- BOTÓN IMPRIMIR COMPROBANTE --}}
                    <a href="{{ route('encomienda.comprobante', $encomienda->id) }}"
                       target="_blank"
                       class="inline-flex items-center gap-2 px-5 py-2 rounded-lg border-2 border-gray-400 text-gray-700 dark:text-gray-200 dark:border-gray-500 font-semibold text-sm hover:bg-gray-100 dark:hover:bg-gray-700 transition-all">
                        🖨️ Imprimir Comprobante
                    </a>

                </div>
            </div>
        </x-filament::section>

        @else
        <x-filament::section>
            <div class="text-center py-10">
                <x-heroicon-o-magnifying-glass class="mx-auto h-14 w-14 text-gray-300 dark:text-gray-600 mb-3" />
                <p class="text-lg font-semibold text-gray-500 dark:text-gray-400">
                    No se encontró ninguna encomienda con ese número de guía.
                </p>
                <p class="text-sm text-gray-400 mt-1">Verifica el número e intenta nuevamente.</p>
            </div>
        </x-filament::section>
        @endif
    @endif

</x-filament-panels::page>
