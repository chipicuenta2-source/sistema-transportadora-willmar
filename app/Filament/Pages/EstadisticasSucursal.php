<?php

namespace App\Filament\Pages;

use App\Models\Encomienda;
use App\Models\Manifiesto;
use App\Models\Sucursal;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class EstadisticasSucursal extends Page implements HasForms
{
    use InteractsWithForms;

    public static function canAccess(): bool
    {
        return !auth()->user()?->hasRole('Bodeguero');
    }

    public static function shouldRegisterNavigation(): bool
    {
        return !auth()->user()?->hasRole('Bodeguero');
    }

    public static function canViewAny(): bool
    {
        return !auth()->user()?->hasRole('Bodeguero');
    }

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationGroup = 'Estadísticas';
    protected static ?string $navigationLabel = 'Estadísticas por Sucursal';
    protected static ?string $title = 'Estadísticas por Sucursal';
    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.dashboard.pages.estadisticas-sucursal';

    public ?array $data = [];
    public Collection $encomiendas;
    public Collection $manifiestos;
    public array $chartData = [];
    public Collection $resumenSucursales;

    public function mount(): void
    {
        $this->encomiendas = collect();
        $this->manifiestos = collect();
        $this->resumenSucursales = collect();
        $this->form->fill([
            'sucursal_id' => null,
            'fecha_desde' => Carbon::now()->startOfMonth()->format('Y-m-d'),
            'fecha_hasta'  => Carbon::now()->format('Y-m-d'),
        ]);
        $this->buscar();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('sucursal_id')
                    ->label('Sucursal')
                    ->options(Sucursal::pluck('ciudad', 'id'))
                    ->searchable()
                    ->placeholder('Todas las sucursales')
                    ->nullable(),

                DatePicker::make('fecha_desde')
                    ->label('Fecha Desde')
                    ->required()
                    ->native(false)
                    ->displayFormat('d/m/Y'),

                DatePicker::make('fecha_hasta')
                    ->label('Fecha Hasta')
                    ->required()
                    ->native(false)
                    ->displayFormat('d/m/Y'),
            ])
            ->columns(3)
            ->statePath('data');
    }

    public function buscar(): void
    {
        $data = $this->form->getState();
        $desde = Carbon::parse($data['fecha_desde'])->startOfDay();
        $hasta = Carbon::parse($data['fecha_hasta'])->endOfDay();
        $sucursalId = $data['sucursal_id'] ?? null;

        // Encomiendas
        $qEnc = Encomienda::whereBetween('created_at', [$desde, $hasta]);
        if ($sucursalId) $qEnc->where('sucursal_origen_id', $sucursalId);
        $this->encomiendas = $qEnc->get();

        // Manifiestos
        $qMan = Manifiesto::whereBetween('fecha_envio', [$desde, $hasta]);
        if ($sucursalId) $qMan->where('sucursal_origen_id', $sucursalId);
        $this->manifiestos = $qMan->get();

        // Chart: encomiendas por día
        $this->buildChartData($desde, $hasta, $sucursalId);

        // Resumen por sucursal (solo si no hay filtro de sucursal)
        if (!$sucursalId) {
            $this->buildResumenSucursales($desde, $hasta);
        } else {
            $this->resumenSucursales = collect();
        }
    }

    private function buildChartData(Carbon $desde, Carbon $hasta, ?int $sucursalId): void
    {
        $labels = [];
        $pagado = [];
        $conSaldo = [];

        $current = $desde->copy()->startOfDay();
        while ($current->lte($hasta)) {
            $labels[] = $current->format('d/m');

            $qBase = Encomienda::whereDate('created_at', $current);
            if ($sucursalId) $qBase->where('sucursal_origen_id', $sucursalId);

            $pagado[]   = (clone $qBase)->where('estado_pago', 'pagado')->count();
            $conSaldo[] = (clone $qBase)->where('estado_pago', 'con_saldo')->count();

            $current->addDay();
        }

        $this->chartData = compact('labels', 'pagado', 'conSaldo');
    }

    private function buildResumenSucursales(Carbon $desde, Carbon $hasta): void
    {
        $sucursales = Sucursal::all();
        $resumen = [];

        foreach ($sucursales as $sucursal) {
            $encs = Encomienda::where('sucursal_origen_id', $sucursal->id)
                ->whereBetween('created_at', [$desde, $hasta])
                ->get();

            $mans = Manifiesto::where('sucursal_origen_id', $sucursal->id)
                ->whereBetween('fecha_envio', [$desde, $hasta])
                ->count();

            if ($encs->count() > 0 || $mans > 0) {
                $resumen[] = [
                    'sucursal'          => $sucursal->ciudad,
                    'total_encomiendas' => $encs->count(),
                    'total_recaudado'   => $encs->sum(fn($e) => (float) $e->monto_pagado),
                    'total_pendiente'   => $encs->sum(fn($e) => (float) $e->saldo_pendiente),
                    'total_manifiestos' => $mans,
                ];
            }
        }

        $this->resumenSucursales = collect($resumen);
    }

    public function getTotalEncomiendas(): int  { return $this->encomiendas->count(); }
    public function getTotalManifiestos(): int   { return $this->manifiestos->count(); }
    public function getTotalRecaudado(): float   { return $this->encomiendas->sum(fn($e) => (float) $e->monto_pagado); }
    public function getTotalPendiente(): float   { return $this->encomiendas->sum(fn($e) => (float) $e->saldo_pendiente); }
}
