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

class ReporteCaja extends Page implements HasForms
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

    protected static ?string $navigationIcon  = 'heroicon-o-banknotes';
    protected static ?string $navigationGroup = 'Reportes';
    protected static ?string $navigationLabel = 'Control de Caja';
    protected static ?string $title           = 'Control de Caja por Sucursal';
    protected static ?int    $navigationSort  = 2;

    protected static string $view = 'filament.dashboard.pages.reporte-caja';

    public ?array $data      = [];
    public Collection $resultados;
    public Collection $sucursales;

    public function mount(): void
    {
        $this->resultados = collect();
        $this->sucursales = Sucursal::all();
        $this->form->fill([
            'fecha_desde'        => Carbon::now()->startOfMonth()->format('Y-m-d'),
            'fecha_hasta'        => Carbon::now()->format('Y-m-d'),
            'sucursal_origen_id' => null,
            'agrupar_por'        => 'sucursal',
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
                    ->label('Sucursal')
                    ->options(Sucursal::pluck('ciudad', 'id'))
                    ->searchable()
                    ->placeholder('Todas')
                    ->nullable(),

                Select::make('agrupar_por')
                    ->label('Agrupar por')
                    ->options([
                        'sucursal' => 'Sucursal',
                        'dia'      => 'Día',
                        'ambos'    => 'Sucursal y Día',
                    ])
                    ->default('sucursal'),
            ])
            ->columns(4)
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

        $this->resultados = $query->orderBy('sucursal_origen_id')->orderByDesc('created_at')->get();
    }

    // ── TOTALES GENERALES ────────────────────────────────────────
    public function getTotalFacturado(): float  { return $this->resultados->sum('precio'); }
    public function getTotalCancelado(): float  { return $this->resultados->sum('monto_cancelado'); }
    public function getTotalDescuento(): float  { return $this->resultados->sum('descuento'); }
    public function getTotalSaldo(): float      { return $this->resultados->sum('saldo_pendiente'); }
    public function getCantCanceladas(): int    { return $this->resultados->where('estado_pago','pagado')->count(); }
    public function getCantPorPagar(): int      { return $this->resultados->where('estado_pago','con_saldo')->count(); }

    // ── AGRUPADO POR SUCURSAL ────────────────────────────────────
    public function getPorSucursal(): Collection
    {
        return $this->resultados
            ->groupBy(fn($e) => $e->sucursalOrigen?->ciudad ?? 'Sin sucursal')
            ->map(fn($grupo, $ciudad) => [
                'ciudad'     => $ciudad,
                'cantidad'   => $grupo->count(),
                'facturado'  => $grupo->sum('precio'),
                'cancelado'  => $grupo->sum('monto_cancelado'),
                'descuento'  => $grupo->sum('descuento'),
                'saldo'      => $grupo->sum('saldo_pendiente'),
                'canceladas' => $grupo->where('estado_pago','pagado')->count(),
                'por_pagar'  => $grupo->where('estado_pago','con_saldo')->count(),
            ])->values();
    }

    // ── AGRUPADO POR DÍA ─────────────────────────────────────────
    public function getPorDia(): Collection
    {
        return $this->resultados
            ->groupBy(fn($e) => $e->created_at->format('Y-m-d'))
            ->map(fn($grupo, $fecha) => [
                'fecha'      => $fecha,
                'fecha_fmt'  => Carbon::parse($fecha)->format('d/m/Y'),
                'dia_semana' => Carbon::parse($fecha)->locale('es')->isoFormat('dddd'),
                'cantidad'   => $grupo->count(),
                'facturado'  => $grupo->sum('precio'),
                'cancelado'  => $grupo->sum('monto_cancelado'),
                'descuento'  => $grupo->sum('descuento'),
                'saldo'      => $grupo->sum('saldo_pendiente'),
            ])->sortKeys()->values();
    }

    // ── AGRUPADO POR SUCURSAL Y DÍA ──────────────────────────────
    public function getPorSucursalYDia(): Collection
    {
        return $this->resultados
            ->groupBy(fn($e) => $e->sucursalOrigen?->ciudad ?? 'Sin sucursal')
            ->map(fn($grupo, $ciudad) => [
                'ciudad' => $ciudad,
                'dias'   => $grupo->groupBy(fn($e) => $e->created_at->format('Y-m-d'))
                    ->map(fn($diaGrupo, $fecha) => [
                        'fecha'     => $fecha,
                        'fecha_fmt' => Carbon::parse($fecha)->format('d/m/Y'),
                        'cantidad'  => $diaGrupo->count(),
                        'facturado' => $diaGrupo->sum('precio'),
                        'cancelado' => $diaGrupo->sum('monto_cancelado'),
                        'descuento' => $diaGrupo->sum('descuento'),
                        'saldo'     => $diaGrupo->sum('saldo_pendiente'),
                    ])->sortKeys()->values(),
                'subtotal_facturado' => $grupo->sum('precio'),
                'subtotal_cancelado' => $grupo->sum('monto_cancelado'),
                'subtotal_descuento' => $grupo->sum('descuento'),
                'subtotal_saldo'     => $grupo->sum('saldo_pendiente'),
            ])->values();
    }

    // ── EXPORTAR PDF ─────────────────────────────────────────────
    public function exportarPdf(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $resultados    = $this->resultados;
        $data          = $this->data;
        $porSucursal   = $this->getPorSucursal();
        $porDia        = $this->getPorDia();
        $porSucYDia    = $this->getPorSucursalYDia();
        $totales = [
            'facturado'  => $this->getTotalFacturado(),
            'cancelado'  => $this->getTotalCancelado(),
            'descuento'  => $this->getTotalDescuento(),
            'saldo'      => $this->getTotalSaldo(),
            'canceladas' => $this->getCantCanceladas(),
            'por_pagar'  => $this->getCantPorPagar(),
        ];

        return response()->streamDownload(function () use ($resultados, $data, $porSucursal, $porDia, $porSucYDia, $totales) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
                'reportes.reporte-caja-pdf',
                compact('resultados', 'data', 'porSucursal', 'porDia', 'porSucYDia', 'totales')
            )->setPaper('a4', 'portrait');
            echo $pdf->output();
        }, 'control-caja-' . now()->format('Y-m-d') . '.pdf');
    }
}
