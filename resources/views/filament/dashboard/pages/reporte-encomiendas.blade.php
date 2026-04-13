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

    {{-- CARDS --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <x-filament::section class="text-center">
            <div class="text-3xl font-bold text-blue-600 dark:text-blue-400">{{ $resultados->count() }}</div>
            <div class="text-sm text-gray-500 mt-1">📦 Encomiendas</div>
        </x-filament::section>
        <x-filament::section class="text-center">
            <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">Bs. {{ number_format($this->getTotalPrecio(), 2) }}</div>
            <div class="text-sm text-gray-500 mt-1">📋 Total Facturado</div>
        </x-filament::section>
        <x-filament::section class="text-center">
            <div class="text-2xl font-bold text-green-600 dark:text-green-400">Bs. {{ number_format($this->getTotalCancelado(), 2) }}</div>
            <div class="text-sm text-gray-500 mt-1">✅ Total Cancelado</div>
        </x-filament::section>
        <x-filament::section class="text-center">
            <div class="text-2xl font-bold text-orange-500 dark:text-orange-400">Bs. {{ number_format($this->getTotalDescuento(), 2) }}</div>
            <div class="text-sm text-gray-500 mt-1">🏷️ Total Descuentos</div>
        </x-filament::section>
        <x-filament::section class="text-center">
            <div class="text-2xl font-bold text-red-500 dark:text-red-400">Bs. {{ number_format($this->getTotalSaldo(), 2) }}</div>
            <div class="text-sm text-gray-500 mt-1">⏳ Saldo Pendiente</div>
        </x-filament::section>
        <x-filament::section class="text-center">
            <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">
                {{ $resultados->where('estado_pago', 'pagado')->count() }}
                <span class="text-lg text-gray-400"> / </span>
                {{ $resultados->where('estado_pago', 'con_saldo')->count() }}
            </div>
            <div class="text-sm text-gray-500 mt-1">✔ Canceladas / ⚠ Por Pagar</div>
        </x-filament::section>
    </div>

    {{-- BARRA DE CUADRE --}}
    @php
        $totalPrecio    = $this->getTotalPrecio();
        $totalCancelado = $this->getTotalCancelado();
        $totalDescuento = $this->getTotalDescuento();
        $totalSaldo     = $this->getTotalSaldo();
        $cuadre         = round($totalCancelado + $totalSaldo, 2) === round($totalPrecio, 2);
    @endphp
    @if($resultados->isNotEmpty())
    <div class="flex items-center gap-3 px-4 py-3 rounded-xl border {{ $cuadre ? 'border-green-300 bg-green-50 dark:bg-green-900/20 dark:border-green-700' : 'border-red-300 bg-red-50 dark:bg-red-900/20 dark:border-red-700' }}">
        <span class="text-lg">{{ $cuadre ? '✅' : '⚠️' }}</span>
        <span class="text-sm font-semibold {{ $cuadre ? 'text-green-700 dark:text-green-300' : 'text-red-700 dark:text-red-300' }}">
            Cuadre: CANCELADO Bs. {{ number_format($totalCancelado, 2) }} + SALDO Bs. {{ number_format($totalSaldo, 2) }}
            = Bs. {{ number_format($totalCancelado + $totalSaldo, 2) }}
            &nbsp;|&nbsp; PRECIO TOTAL: Bs. {{ number_format($totalPrecio, 2) }}
            &nbsp;{{ $cuadre ? '→ ✔ CUADRA' : '→ ✗ NO CUADRA — Revisar registros' }}
        </span>
        @if($totalDescuento > 0)
        <span class="text-xs text-orange-600 dark:text-orange-400 font-medium">(Descuentos aplicados: Bs. {{ number_format($totalDescuento, 2) }})</span>
        @endif
    </div>
    @endif

    {{-- TABLA --}}
    @if($resultados->isNotEmpty())
    <x-filament::section>
        <x-slot name="heading">Detalle de Encomiendas ({{ $resultados->count() }})</x-slot>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 uppercase text-xs">
                    <tr>
                        <th colspan="5" class="px-3 py-2 bg-gray-200 dark:bg-gray-600"></th>
                        <th class="px-3 py-2 text-center bg-gray-300 dark:bg-gray-500" style="border-left:2px solid #9ca3af;">FACTURADO</th>
                        <th colspan="2" class="px-3 py-2 text-center bg-green-700 text-white" style="border-left:2px solid #fff;">✔ CANCELADO</th>
                        <th colspan="2" class="px-3 py-2 text-center bg-red-700 text-white" style="border-left:2px solid #fff;">⚠ POR PAGAR</th>
                        <th colspan="2" class="px-3 py-2 bg-gray-200 dark:bg-gray-600" style="border-left:2px solid #9ca3af;"></th>
                    </tr>
                    <tr>
                        <th class="px-3 py-2">Nº Guía</th>
                        <th class="px-3 py-2">Remitente</th>
                        <th class="px-3 py-2">Destinatario</th>
                        <th class="px-3 py-2">Origen</th>
                        <th class="px-3 py-2">Destino</th>
                        <th class="px-3 py-2 text-right" style="border-left:2px solid #9ca3af;">Precio (Bs.)</th>
                        <th class="px-3 py-2 text-right" style="border-left:2px solid #16a34a;">Cancelado (Bs.)</th>
                        <th class="px-3 py-2 text-right text-orange-600 dark:text-orange-400">Descuento (Bs.)</th>
                        <th class="px-3 py-2 text-right" style="border-left:2px solid #dc2626;">Saldo (Bs.)</th>
                        <th class="px-3 py-2 text-center">Estado</th>
                        <th class="px-3 py-2" style="border-left:2px solid #9ca3af;">Fecha</th>
                        <th class="px-3 py-2">Manifiesto</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($resultados as $enc)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800">
                        <td class="px-3 py-2 font-mono font-semibold text-primary-600 dark:text-primary-400">{{ $enc->numero_guia }}</td>
                        <td class="px-3 py-2">{{ $enc->nombre_remitente }}</td>
                        <td class="px-3 py-2">{{ $enc->nombre_destinatario }}</td>
                        <td class="px-3 py-2">{{ $enc->sucursalOrigen?->ciudad ?? '-' }}</td>
                        <td class="px-3 py-2">{{ $enc->sucursalDestino?->ciudad ?? '-' }}</td>
                        <td class="px-3 py-2 text-right font-semibold">{{ number_format($enc->precio, 2) }}</td>
                        <td class="px-3 py-2 text-right font-semibold text-green-600 dark:text-green-400">{{ number_format($enc->monto_cancelado ?? 0, 2) }}</td>
                        <td class="px-3 py-2 text-right text-orange-500 dark:text-orange-400">
                            @if(($enc->descuento ?? 0) > 0)
                                <span class="font-semibold">- {{ number_format($enc->descuento, 2) }}</span>
                            @else
                                <span class="text-gray-300 dark:text-gray-600">—</span>
                            @endif
                        </td>
                        <td class="px-3 py-2 text-right font-semibold text-red-600 dark:text-red-400">
                            @if(($enc->saldo_pendiente ?? 0) > 0) {{ number_format($enc->saldo_pendiente, 2) }}
                            @else <span class="text-green-500">—</span>
                            @endif
                        </td>
                        <td class="px-3 py-2 text-center">
                            @if($enc->estado_pago === 'pagado')
                                <span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">✔ Cancelado</span>
                            @else
                                <span class="px-2 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">⚠ Por Pagar</span>
                            @endif
                        </td>
                        <td class="px-3 py-2 text-gray-500 text-xs">{{ $enc->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-3 py-2 text-xs font-mono text-gray-500">{{ $enc->manifiesto?->codigo_manifiesto ?? '—' }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    @php
                        $canceladas = $resultados->where('estado_pago', 'pagado');
                        $porPagar   = $resultados->where('estado_pago', 'con_saldo');
                    @endphp
                    <tr class="bg-green-50 dark:bg-green-900/20 text-xs font-semibold text-green-700 dark:text-green-300">
                        <td colspan="5" class="px-3 py-2 text-right">✔ Subtotal Canceladas ({{ $canceladas->count() }}):</td>
                        <td class="px-3 py-2 text-right">{{ number_format($canceladas->sum('precio'), 2) }}</td>
                        <td class="px-3 py-2 text-right">{{ number_format($canceladas->sum('monto_cancelado'), 2) }}</td>
                        <td class="px-3 py-2 text-right text-orange-500">{{ $canceladas->sum('descuento') > 0 ? '- '.number_format($canceladas->sum('descuento'), 2) : '—' }}</td>
                        <td class="px-3 py-2 text-right">—</td>
                        <td colspan="3"></td>
                    </tr>
                    @if($porPagar->count() > 0)
                    <tr class="bg-red-50 dark:bg-red-900/20 text-xs font-semibold text-red-700 dark:text-red-300">
                        <td colspan="5" class="px-3 py-2 text-right">⚠ Subtotal Por Pagar ({{ $porPagar->count() }}):</td>
                        <td class="px-3 py-2 text-right">{{ number_format($porPagar->sum('precio'), 2) }}</td>
                        <td class="px-3 py-2 text-right text-green-600">{{ number_format($porPagar->sum('monto_cancelado'), 2) }}</td>
                        <td class="px-3 py-2 text-right text-orange-500">{{ $porPagar->sum('descuento') > 0 ? '- '.number_format($porPagar->sum('descuento'), 2) : '—' }}</td>
                        <td class="px-3 py-2 text-right">{{ number_format($porPagar->sum('saldo_pendiente'), 2) }}</td>
                        <td colspan="3"></td>
                    </tr>
                    @endif
                    <tr class="bg-gray-800 dark:bg-gray-900 text-white font-bold text-sm">
                        <td colspan="5" class="px-3 py-3 text-right uppercase">TOTAL GENERAL ({{ $resultados->count() }}):</td>
                        <td class="px-3 py-3 text-right">Bs. {{ number_format($this->getTotalPrecio(), 2) }}</td>
                        <td class="px-3 py-3 text-right text-green-400">Bs. {{ number_format($this->getTotalCancelado(), 2) }}</td>
                        <td class="px-3 py-3 text-right text-orange-400">{{ $this->getTotalDescuento() > 0 ? '- Bs. '.number_format($this->getTotalDescuento(), 2) : '—' }}</td>
                        <td class="px-3 py-3 text-right text-red-400">{{ $this->getTotalSaldo() > 0 ? 'Bs. '.number_format($this->getTotalSaldo(), 2) : '—' }}</td>
                        <td colspan="3"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </x-filament::section>
    @else
    <x-filament::section>
        <div class="text-center py-8 text-gray-500">
            <x-heroicon-o-inbox class="mx-auto h-12 w-12 mb-3 opacity-40" />
            <p>No se encontraron encomiendas con los filtros seleccionados.</p>
        </div>
    </x-filament::section>
    @endif

</x-filament-panels::page>
