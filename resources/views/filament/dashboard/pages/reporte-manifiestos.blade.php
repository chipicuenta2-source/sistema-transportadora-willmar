<x-filament-panels::page>

    {{-- FILTROS --}}
    <x-filament::section>
        <x-slot name="heading">Filtros de Búsqueda</x-slot>
        <form wire:submit.prevent="buscar">
            {{ $this->form }}
            <div class="mt-4 flex gap-3">
                <x-filament::button type="submit" icon="heroicon-o-magnifying-glass">
                    Buscar
                </x-filament::button>
                @if($resultados->isNotEmpty())
                <x-filament::button
                    wire:click="exportarPdf"
                    icon="heroicon-o-document-arrow-down"
                    color="danger">
                    Exportar PDF
                </x-filament::button>
                @endif
            </div>
        </form>
    </x-filament::section>

    {{-- CARDS DE RESUMEN --}}
    @if($resultados->isNotEmpty())
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <x-filament::section class="text-center">
            <div class="text-3xl font-bold text-blue-600 dark:text-blue-400">{{ $resultados->count() }}</div>
            <div class="text-sm text-gray-500 mt-1">🚛 Manifiestos</div>
        </x-filament::section>

        <x-filament::section class="text-center">
            <div class="text-3xl font-bold text-indigo-600 dark:text-indigo-400">{{ $this->getTotalEncomiendas() }}</div>
            <div class="text-sm text-gray-500 mt-1">📦 Encomiendas</div>
        </x-filament::section>

        <x-filament::section class="text-center">
            <div class="text-2xl font-bold text-gray-700 dark:text-gray-200">Bs. {{ number_format($this->getTotalPrecio(), 2) }}</div>
            <div class="text-sm text-gray-500 mt-1">💰 Total Facturado</div>
        </x-filament::section>

        <x-filament::section class="text-center">
            <div class="text-2xl font-bold text-green-600 dark:text-green-400">Bs. {{ number_format($this->getTotalCancelado(), 2) }}</div>
            <div class="text-sm text-gray-500 mt-1">✅ Total Cancelado</div>
        </x-filament::section>

        <x-filament::section class="text-center">
            <div class="text-2xl font-bold text-red-600 dark:text-red-400">Bs. {{ number_format($this->getTotalSaldo(), 2) }}</div>
            <div class="text-sm text-gray-500 mt-1">⚠ Saldo Pendiente</div>
        </x-filament::section>

        <x-filament::section class="text-center">
            <div class="text-xl font-bold">
                <span class="text-blue-500">{{ $this->getCantCreados() }}</span>
                <span class="text-gray-400 text-base"> / </span>
                <span class="text-yellow-500">{{ $this->getCantEnCamino() }}</span>
                <span class="text-gray-400 text-base"> / </span>
                <span class="text-green-500">{{ $this->getCantEnDestino() }}</span>
            </div>
            <div class="text-xs text-gray-500 mt-1">📋 Creado / 🚛 Camino / ✅ Destino</div>
        </x-filament::section>
    </div>

    {{-- TABLA --}}
    <x-filament::section>
        <x-slot name="heading">Detalle de Manifiestos ({{ $resultados->count() }})</x-slot>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 uppercase text-xs">
                    {{-- Fila agrupadora --}}
                    <tr>
                        <th colspan="7" class="px-3 py-2 bg-gray-200 dark:bg-gray-600"></th>
                        <th colspan="3" class="px-3 py-2 text-center bg-green-700 text-white" style="border-left: 2px solid #fff;">
                            ✔ CANCELADO
                        </th>
                        <th colspan="2" class="px-3 py-2 text-center bg-red-700 text-white" style="border-left: 2px solid #fff;">
                            ⚠ POR PAGAR
                        </th>
                    </tr>
                    <tr>
                        <th class="px-3 py-2">Código</th>
                        <th class="px-3 py-2">Conductor</th>
                        <th class="px-3 py-2">Placa</th>
                        <th class="px-3 py-2">Origen</th>
                        <th class="px-3 py-2">Destino</th>
                        <th class="px-3 py-2">Fecha</th>
                        <th class="px-3 py-2 text-center">Estado</th>
                        <th class="px-3 py-2 text-right" style="border-left: 2px solid #16a34a;">Precio (Bs.)</th>
                        <th class="px-3 py-2 text-right">Cancelado (Bs.)</th>
                        <th class="px-3 py-2 text-center">Enc.</th>
                        <th class="px-3 py-2 text-right" style="border-left: 2px solid #dc2626;">Saldo (Bs.)</th>
                        <th class="px-3 py-2 text-center">Con Saldo</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($resultados as $man)
                    @php
                        $cancelado  = $man->encomiendas->sum('monto_cancelado');
                        $saldo      = $man->encomiendas->sum('saldo_pendiente');
                        $conSaldo   = $man->encomiendas->where('estado_pago', 'con_saldo')->count();
                        $color      = $man->estado?->getColor() ?? 'gray';
                    @endphp
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800">
                        <td class="px-3 py-2 font-mono font-semibold text-primary-600 dark:text-primary-400">
                            {{ $man->codigo_manifiesto }}
                        </td>
                        <td class="px-3 py-2">{{ $man->conductor?->nombre_conductor ?? '-' }}</td>
                        <td class="px-3 py-2">{{ $man->vehiculo?->placa ?? '-' }}</td>
                        <td class="px-3 py-2">{{ $man->sucursalOrigen?->ciudad ?? '-' }}</td>
                        <td class="px-3 py-2">{{ $man->sucursalDestino?->ciudad ?? '-' }}</td>
                        <td class="px-3 py-2">{{ \Carbon\Carbon::parse($man->fecha_envio)->format('d/m/Y') }}</td>
                        <td class="px-3 py-2 text-center">
                            <span class="px-2 py-1 rounded-full text-xs font-semibold
                                @if($color === 'success') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                @elseif($color === 'warning') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                @else bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200 @endif">
                                {{ $man->estado?->getLabel() ?? '-' }}
                            </span>
                        </td>
                        <td class="px-3 py-2 text-right font-semibold">{{ number_format($man->precio_total, 2) }}</td>
                        <td class="px-3 py-2 text-right text-green-600 dark:text-green-400 font-semibold">{{ number_format($cancelado, 2) }}</td>
                        <td class="px-3 py-2 text-center font-semibold text-indigo-600 dark:text-indigo-400">{{ $man->encomiendas->count() }}</td>
                        <td class="px-3 py-2 text-right font-semibold text-red-600 dark:text-red-400">
                            {{ $saldo > 0 ? number_format($saldo, 2) : '—' }}
                        </td>
                        <td class="px-3 py-2 text-center">
                            @if($conSaldo > 0)
                            <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300">
                                {{ $conSaldo }}
                            </span>
                            @else
                            <span class="text-green-500 font-bold">✔</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-100 dark:bg-gray-700 font-bold text-gray-800 dark:text-gray-100 text-xs">
                    <tr>
                        <td colspan="7" class="px-3 py-2 text-right uppercase">
                            Totales ({{ $resultados->count() }} manifiestos):
                        </td>
                        <td class="px-3 py-2 text-right">Bs. {{ number_format($this->getTotalPrecio(), 2) }}</td>
                        <td class="px-3 py-2 text-right text-green-700 dark:text-green-300">Bs. {{ number_format($this->getTotalCancelado(), 2) }}</td>
                        <td class="px-3 py-2 text-center text-indigo-700 dark:text-indigo-300">{{ $this->getTotalEncomiendas() }}</td>
                        <td class="px-3 py-2 text-right text-red-700 dark:text-red-300">
                            {{ $this->getTotalSaldo() > 0 ? 'Bs. ' . number_format($this->getTotalSaldo(), 2) : '—' }}
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </x-filament::section>

    @else
    <x-filament::section>
        <div class="text-center py-8 text-gray-500">
            <x-heroicon-o-inbox class="mx-auto h-12 w-12 mb-3 opacity-40" />
            <p>No se encontraron manifiestos con los filtros seleccionados.</p>
        </div>
    </x-filament::section>
    @endif

</x-filament-panels::page>
