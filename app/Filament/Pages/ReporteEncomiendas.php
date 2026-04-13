<?php

namespace App\Filament\Pages;

use App\Models\Encomienda;
use App\Models\Sucursal;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class ReporteEncomiendas extends Page implements HasForms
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

    protected static ?string $navigationIcon = 'heroicon-o-document-chart-bar';
    protected static ?string $navigationGroup = 'Reportes';
    protected static ?string $navigationLabel = 'Reporte de Encomiendas';
    protected static ?string $title = 'Reporte de Encomiendas';
    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.dashboard.pages.reporte-encomiendas';

    public ?array $data = [];
    public Collection $resultados;

    public function mount(): void
    {
        $this->resultados = collect();
        $this->form->fill([
            'fecha_desde' => Carbon::now()->startOfMonth()->format('Y-m-d'),
            'fecha_hasta'  => Carbon::now()->format('Y-m-d'),
            'sucursal_origen_id'  => null,
            'sucursal_destino_id' => null,
            'estado_pago' => 'todos',
        ]);
        $this->buscar();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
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

                Select::make('sucursal_origen_id')
                    ->label('Sucursal Origen')
                    ->options(Sucursal::pluck('ciudad', 'id'))
                    ->searchable()
                    ->placeholder('Todas')
                    ->nullable(),

                Select::make('sucursal_destino_id')
                    ->label('Sucursal Destino')
                    ->options(Sucursal::pluck('ciudad', 'id'))
                    ->searchable()
                    ->placeholder('Todas')
                    ->nullable(),

                Select::make('estado_pago')
                    ->label('Estado de Pago')
                    ->options([
                        'todos'     => 'Todos',
                        'pagado'    => 'Cancelado',
                        'con_saldo' => 'Por Pagar',
                    ])
                    ->default('todos'),
            ])
            ->columns(5)
            ->statePath('data');
    }

    public function buscar(): void
    {
        $data = $this->form->getState();

        $query = Encomienda::with(['sucursalOrigen', 'sucursalDestino'])
            ->whereBetween('created_at', [
                Carbon::parse($data['fecha_desde'])->startOfDay(),
                Carbon::parse($data['fecha_hasta'])->endOfDay(),
            ]);

        if (!empty($data['sucursal_origen_id'])) {
            $query->where('sucursal_origen_id', $data['sucursal_origen_id']);
        }

        if (!empty($data['sucursal_destino_id'])) {
            $query->where('sucursal_destino_id', $data['sucursal_destino_id']);
        }

        if (!empty($data['estado_pago']) && $data['estado_pago'] !== 'todos') {
            $query->where('estado_pago', $data['estado_pago']);
        }

        $this->resultados = $query->orderByDesc('created_at')->get();
    }

    public function getTotalPrecio(): float
    {
        return $this->resultados->sum(fn($e) => (float) $e->precio);
    }

    public function getTotalCancelado(): float
    {
        return $this->resultados->sum(fn($e) => (float) ($e->monto_cancelado ?? 0));
    }

    public function getTotalDescuento(): float
    {
        return $this->resultados->sum(fn($e) => (float) ($e->descuento ?? 0));
    }

    public function getTotalPagado(): float
    {
        return $this->resultados->sum(fn($e) => (float) ($e->monto_pagado ?? 0));
    }

    public function getTotalSaldo(): float
    {
        return $this->resultados->sum(fn($e) => (float) $e->saldo_pendiente);
    }

    public function exportarPdf(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $resultados = $this->resultados;
        $data       = $this->data;

        return response()->streamDownload(function () use ($resultados, $data) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
                'reportes.reporte-encomiendas-pdf',
                compact('resultados', 'data')
            )->setPaper('a4', 'landscape');
            echo $pdf->output();
        }, 'reporte-encomiendas-' . now()->format('Y-m-d') . '.pdf');
    }
}
