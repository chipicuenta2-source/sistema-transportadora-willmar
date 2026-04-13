<x-filament-panels::page>

    {{-- FILTROS --}}
    <x-filament::section>
        <x-slot name="heading">Filtros</x-slot>
        <form wire:submit.prevent="buscar">
            {{ $this->form }}
            <div class="mt-4">
                <x-filament::button type="submit" icon="heroicon-o-magnifying-glass">
                    Actualizar
                </x-filament::button>
            </div>
        </form>
    </x-filament::section>

    {{-- CARDS DE RESUMEN --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <x-filament::section class="text-center">
            <div class="text-4xl font-bold text-primary-600 dark:text-primary-400">{{ $this->getTotalEncomiendas() }}</div>
            <div class="text-sm text-gray-500 mt-1">📦 Total Encomiendas</div>
        </x-filament::section>

        <x-filament::section class="text-center">
            <div class="text-4xl font-bold text-indigo-600 dark:text-indigo-400">{{ $this->getTotalManifiestos() }}</div>
            <div class="text-sm text-gray-500 mt-1">🚛 Total Manifiestos</div>
        </x-filament::section>

        <x-filament::section class="text-center">
            <div class="text-4xl font-bold text-green-600 dark:text-green-400">
                Bs. {{ number_format($this->getTotalRecaudado(), 2) }}
            </div>
            <div class="text-sm text-gray-500 mt-1">💰 Total Recaudado</div>
        </x-filament::section>

        <x-filament::section class="text-center">
            <div class="text-4xl font-bold text-red-500 dark:text-red-400">
                Bs. {{ number_format($this->getTotalPendiente(), 2) }}
            </div>
            <div class="text-sm text-gray-500 mt-1">⏳ Saldo Pendiente</div>
        </x-filament::section>
    </div>

    {{-- GRÁFICO DE BARRAS --}}
    @if(!empty($chartData['labels']))
    <x-filament::section>
        <x-slot name="heading">📊 Encomiendas por Día</x-slot>

        <div id="chart-encomiendas" wire:ignore></div>

        @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
        @endpush

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                renderChart();
            });

            document.addEventListener('livewire:update', function () {
                renderChart();
            });

            function renderChart() {
                const el = document.querySelector('#chart-encomiendas');
                if (!el) return;
                el.innerHTML = '';

                const options = {
                    chart: { type: 'bar', height: 320, toolbar: { show: false } },
                    series: [
                        { name: 'Pagado', data: @json($chartData['pagado'] ?? []) },
                        { name: 'Con Saldo', data: @json($chartData['conSaldo'] ?? []) },
                    ],
                    xaxis: { categories: @json($chartData['labels'] ?? []) },
                    colors: ['#16a34a', '#ef4444'],
                    plotOptions: { bar: { columnWidth: '55%', borderRadius: 4 } },
                    legend: { position: 'top' },
                    dataLabels: { enabled: false },
                };

                new ApexCharts(el, options).render();
            }
        </script>
    </x-filament::section>
    @endif

    {{-- TABLA RESUMEN POR SUCURSAL --}}
    @if($resumenSucursales->isNotEmpty())
    <x-filament::section>
        <x-slot name="heading">Resumen por Sucursal</x-slot>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 uppercase text-xs">
                    <tr>
                        <th class="px-3 py-2">Sucursal</th>
                        <th class="px-3 py-2 text-center">Total Encomiendas</th>
                        <th class="px-3 py-2 text-right">Total Recaudado (Bs.)</th>
                        <th class="px-3 py-2 text-right">Total Pendiente (Bs.)</th>
                        <th class="px-3 py-2 text-center">Total Manifiestos</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach($resumenSucursales as $row)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800">
                        <td class="px-3 py-2 font-semibold">{{ $row['sucursal'] }}</td>
                        <td class="px-3 py-2 text-center">{{ $row['total_encomiendas'] }}</td>
                        <td class="px-3 py-2 text-right text-green-600">{{ number_format($row['total_recaudado'], 2) }}</td>
                        <td class="px-3 py-2 text-right text-red-500">{{ number_format($row['total_pendiente'], 2) }}</td>
                        <td class="px-3 py-2 text-center">{{ $row['total_manifiestos'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-filament::section>
    @endif

</x-filament-panels::page>
