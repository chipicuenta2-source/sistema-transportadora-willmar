<x-filament-panels::page>

    {{-- FILTROS --}}
    <x-filament::section>
        <x-slot name="heading">🔍 Filtros</x-slot>
        <form wire:submit.prevent="buscar">
            {{ $this->form }}
            <div class="mt-4 flex gap-3">
                <x-filament::button type="submit" icon="heroicon-o-magnifying-glass">Buscar</x-filament::button>
                @if($resultados->isNotEmpty())
                <x-filament::button wire:click="exportarPdf" icon="heroicon-o-document-arrow-down" color="danger">
                    Exportar PDF
                </x-filament::button>
                @endif
            </div>
        </form>
    </x-filament::section>

    @if($resultados->isNotEmpty())

    {{-- CARDS RESUMEN --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <x-filament::section class="text-center">
            <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $resultados->count() }}</div>
            <div class="text-xs text-gray-500 mt-1">📦 Encomiendas</div>
        </x-filament::section>
        <x-filament::section class="text-center">
            <div class="text-xl font-bold text-blue-600 dark:text-blue-400">Bs. {{ number_format($this->getTotalFacturado(), 2) }}</div>
            <div class="text-xs text-gray-500 mt-1">📋 Facturado</div>
        </x-filament::section>
        <x-filament::section class="text-center">
            <div class="text-xl font-bold text-green-600 dark:text-green-400">Bs. {{ number_format($this->getTotalCancelado(), 2) }}</div>
            <div class="text-xs text-gray-500 mt-1">✅ Ingresó a Caja</div>
        </x-filament::section>
        <x-filament::section class="text-center">
            <div class="text-xl font-bold text-orange-500 dark:text-orange-400">Bs. {{ number_format($this->getTotalDescuento(), 2) }}</div>
            <div class="text-xs text-gray-500 mt-1">🏷️ Descuentos</div>
        </x-filament::section>
        <x-filament::section class="text-center">
            <div class="text-xl font-bold text-red-500 dark:text-red-400">Bs. {{ number_format($this->getTotalSaldo(), 2) }}</div>
            <div class="text-xs text-gray-500 mt-1">⏳ Por Cobrar</div>
        </x-filament::section>
        <x-filament::section class="text-center">
            <div class="text-xl font-bold text-emerald-600 dark:text-emerald-400">
                {{ $this->getCantCanceladas() }} <span class="text-gray-400 text-sm">/</span>
                <span class="text-red-500">{{ $this->getCantPorPagar() }}</span>
            </div>
            <div class="text-xs text-gray-500 mt-1">✔ Canceladas / ⚠ Por Pagar</div>
        </x-filament::section>
    </div>

    {{-- RESUMEN POR SUCURSAL --}}
    @php $agrupar = $data['agrupar_por'] ?? 'sucursal'; @endphp

    @if(in_array($agrupar, ['sucursal', 'ambos']))
    <x-filament::section>
        <x-slot name="heading">🏢 Resumen por Sucursal</x-slot>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-100 dark:bg-gray-700 text-xs uppercase text-gray-600 dark:text-gray-300">
                    <tr>
                        <th class="px-4 py-2">Sucursal</th>
                        <th class="px-4 py-2 text-center">Encomiendas</th>
                        <th class="px-4 py-2 text-right">Facturado (Bs.)</th>
                        <th class="px-4 py-2 text-right text-green-600 dark:text-green-400">Ingresó a Caja (Bs.)</th>
                        <th class="px-4 py-2 text-right text-orange-500">Descuentos (Bs.)</th>
                        <th class="px-4 py-2 text-right text-red-500">Por Cobrar (Bs.)</th>
                        <th class="px-4 py-2 text-center">✔ Cancel.</th>
                        <th class="px-4 py-2 text-center">⚠ x Pagar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($this->getPorSucursal() as $suc)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800">
                        <td class="px-4 py-3 font-semibold text-primary-600 dark:text-primary-400">🏢 {{ $suc['ciudad'] }}</td>
                        <td class="px-4 py-3 text-center font-bold">{{ $suc['cantidad'] }}</td>
                        <td class="px-4 py-3 text-right font-semibold">{{ number_format($suc['facturado'], 2) }}</td>
                        <td class="px-4 py-3 text-right font-bold text-green-600 dark:text-green-400">{{ number_format($suc['cancelado'], 2) }}</td>
                        <td class="px-4 py-3 text-right text-orange-500">{{ $suc['descuento'] > 0 ? '- '.number_format($suc['descuento'], 2) : '—' }}</td>
                        <td class="px-4 py-3 text-right font-semibold text-red-500">{{ $suc['saldo'] > 0 ? number_format($suc['saldo'], 2) : '—' }}</td>
                        <td class="px-4 py-3 text-center text-green-600 font-bold">{{ $suc['canceladas'] }}</td>
                        <td class="px-4 py-3 text-center text-red-500 font-bold">{{ $suc['por_pagar'] > 0 ? $suc['por_pagar'] : '—' }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-800 dark:bg-gray-900 text-white font-bold text-sm">
                    <tr>
                        <td class="px-4 py-3">TOTAL GENERAL</td>
                        <td class="px-4 py-3 text-center">{{ $resultados->count() }}</td>
                        <td class="px-4 py-3 text-right">Bs. {{ number_format($this->getTotalFacturado(), 2) }}</td>
                        <td class="px-4 py-3 text-right text-green-400">Bs. {{ number_format($this->getTotalCancelado(), 2) }}</td>
                        <td class="px-4 py-3 text-right text-orange-400">{{ $this->getTotalDescuento() > 0 ? '- Bs. '.number_format($this->getTotalDescuento(), 2) : '—' }}</td>
                        <td class="px-4 py-3 text-right text-red-400">{{ $this->getTotalSaldo() > 0 ? 'Bs. '.number_format($this->getTotalSaldo(), 2) : '—' }}</td>
                        <td class="px-4 py-3 text-center text-green-400">{{ $this->getCantCanceladas() }}</td>
                        <td class="px-4 py-3 text-center text-red-400">{{ $this->getCantPorPagar() ?: '—' }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </x-filament::section>
    @endif

    {{-- RESUMEN POR DÍA --}}
    @if(in_array($agrupar, ['dia', 'ambos']))
    <x-filament::section>
        <x-slot name="heading">📅 Resumen por Día</x-slot>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-100 dark:bg-gray-700 text-xs uppercase text-gray-600 dark:text-gray-300">
                    <tr>
                        <th class="px-4 py-2">Fecha</th>
                        <th class="px-4 py-2">Día</th>
                        <th class="px-4 py-2 text-center">Encomiendas</th>
                        <th class="px-4 py-2 text-right">Facturado (Bs.)</th>
                        <th class="px-4 py-2 text-right text-green-600 dark:text-green-400">Ingresó a Caja (Bs.)</th>
                        <th class="px-4 py-2 text-right text-orange-500">Descuentos (Bs.)</th>
                        <th class="px-4 py-2 text-right text-red-500">Por Cobrar (Bs.)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($this->getPorDia() as $dia)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800">
                        <td class="px-4 py-3 font-semibold">{{ $dia['fecha_fmt'] }}</td>
                        <td class="px-4 py-3 text-gray-500 capitalize">{{ $dia['dia_semana'] }}</td>
                        <td class="px-4 py-3 text-center font-bold">{{ $dia['cantidad'] }}</td>
                        <td class="px-4 py-3 text-right">{{ number_format($dia['facturado'], 2) }}</td>
                        <td class="px-4 py-3 text-right font-bold text-green-600 dark:text-green-400">{{ number_format($dia['cancelado'], 2) }}</td>
                        <td class="px-4 py-3 text-right text-orange-500">{{ $dia['descuento'] > 0 ? '- '.number_format($dia['descuento'], 2) : '—' }}</td>
                        <td class="px-4 py-3 text-right text-red-500">{{ $dia['saldo'] > 0 ? number_format($dia['saldo'], 2) : '—' }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-800 dark:bg-gray-900 text-white font-bold text-sm">
                    <tr>
                        <td colspan="2" class="px-4 py-3">TOTAL GENERAL</td>
                        <td class="px-4 py-3 text-center">{{ $resultados->count() }}</td>
                        <td class="px-4 py-3 text-right">Bs. {{ number_format($this->getTotalFacturado(), 2) }}</td>
                        <td class="px-4 py-3 text-right text-green-400">Bs. {{ number_format($this->getTotalCancelado(), 2) }}</td>
                        <td class="px-4 py-3 text-right text-orange-400">{{ $this->getTotalDescuento() > 0 ? '- Bs. '.number_format($this->getTotalDescuento(), 2) : '—' }}</td>
                        <td class="px-4 py-3 text-right text-red-400">{{ $this->getTotalSaldo() > 0 ? 'Bs. '.number_format($this->getTotalSaldo(), 2) : '—' }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </x-filament::section>
    @endif

    {{-- DETALLE POR SUCURSAL Y DÍA --}}
    @if($agrupar === 'ambos')
    @foreach($this->getPorSucursalYDia() as $suc)
    <x-filament::section>
        <x-slot name="heading">🏢 {{ $suc['ciudad'] }} — Detalle por Día</x-slot>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-100 dark:bg-gray-700 text-xs uppercase text-gray-600 dark:text-gray-300">
                    <tr>
                        <th class="px-4 py-2">Fecha</th>
                        <th class="px-4 py-2 text-center">Enc.</th>
                        <th class="px-4 py-2 text-right">Facturado</th>
                        <th class="px-4 py-2 text-right text-green-600">Ingresó a Caja</th>
                        <th class="px-4 py-2 text-right text-orange-500">Descuento</th>
                        <th class="px-4 py-2 text-right text-red-500">Por Cobrar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($suc['dias'] as $dia)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800">
                        <td class="px-4 py-2 font-semibold">{{ $dia['fecha_fmt'] }}</td>
                        <td class="px-4 py-2 text-center">{{ $dia['cantidad'] }}</td>
                        <td class="px-4 py-2 text-right">{{ number_format($dia['facturado'], 2) }}</td>
                        <td class="px-4 py-2 text-right text-green-600 font-semibold">{{ number_format($dia['cancelado'], 2) }}</td>
                        <td class="px-4 py-2 text-right text-orange-500">{{ $dia['descuento'] > 0 ? '- '.number_format($dia['descuento'], 2) : '—' }}</td>
                        <td class="px-4 py-2 text-right text-red-500">{{ $dia['saldo'] > 0 ? number_format($dia['saldo'], 2) : '—' }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-700 dark:bg-gray-800 text-white font-semibold text-xs">
                    <tr>
                        <td class="px-4 py-2">Subtotal {{ $suc['ciudad'] }}</td>
                        <td class="px-4 py-2 text-center">—</td>
                        <td class="px-4 py-2 text-right">Bs. {{ number_format($suc['subtotal_facturado'], 2) }}</td>
                        <td class="px-4 py-2 text-right text-green-400">Bs. {{ number_format($suc['subtotal_cancelado'], 2) }}</td>
                        <td class="px-4 py-2 text-right text-orange-400">{{ $suc['subtotal_descuento'] > 0 ? '- Bs. '.number_format($suc['subtotal_descuento'], 2) : '—' }}</td>
                        <td class="px-4 py-2 text-right text-red-400">{{ $suc['subtotal_saldo'] > 0 ? 'Bs. '.number_format($suc['subtotal_saldo'], 2) : '—' }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </x-filament::section>
    @endforeach
    @endif

    @else
    <x-filament::section>
        <div class="text-center py-8 text-gray-500">
            <x-heroicon-o-inbox class="mx-auto h-12 w-12 mb-3 opacity-40" />
            <p>No se encontraron registros con los filtros seleccionados.</p>
        </div>
    </x-filament::section>
    @endif

</x-filament-panels::page>
