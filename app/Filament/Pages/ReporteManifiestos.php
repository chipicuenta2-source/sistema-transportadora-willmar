<?php

namespace App\Filament\Pages;

use App\Enums\ManifiestoEstado;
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

class ReporteManifiestos extends Page implements HasForms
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

    protected static ?string $navigationIcon = 'heroicon-o-truck';
    protected static ?string $navigationGroup = 'Reportes';
    protected static ?string $navigationLabel = 'Reporte de Manifiestos';
    protected static ?string $title = 'Reporte de Manifiestos';
    protected static ?int $navigationSort = 2;

    protected static string $view = 'filament.dashboard.pages.reporte-manifiestos';

    public ?array $data = [];
    public Collection $resultados;

    public function mount(): void
    {
        $this->resultados = collect();
        $this->form->fill([
            'fecha_desde'         => Carbon::now()->subMonths(6)->format('Y-m-d'),
            'fecha_hasta'         => Carbon::now()->format('Y-m-d'),
            'sucursal_origen_id'  => null,
            'sucursal_destino_id' => null,
            'estado'              => null,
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

                Select::make('estado')
                    ->label('Estado')
                    ->options(collect(ManifiestoEstado::cases())->mapWithKeys(
                        fn($case) => [$case->value => $case->getLabel()]
                    ))
                    ->placeholder('Todos')
                    ->nullable(),
            ])
            ->columns(5)
            ->statePath('data');
    }

    public function buscar(): void
    {
        $data = $this->form->getState();

        $desde = Carbon::parse($data['fecha_desde'])->format('Y-m-d');
        $hasta  = Carbon::parse($data['fecha_hasta'])->format('Y-m-d');

        // Usamos whereDate para comparar correctamente campos tipo DATE
        $query = Manifiesto::with(['conductor', 'vehiculo', 'sucursalOrigen', 'sucursalDestino', 'encomiendas'])
            ->whereDate('fecha_envio', '>=', $desde)
            ->whereDate('fecha_envio', '<=', $hasta);

        if (!empty($data['sucursal_origen_id'])) {
            $query->where('sucursal_origen_id', $data['sucursal_origen_id']);
        }

        if (!empty($data['sucursal_destino_id'])) {
            $query->where('sucursal_destino_id', $data['sucursal_destino_id']);
        }

        if (!empty($data['estado'])) {
            $query->where('estado', $data['estado']);
        }

        $this->resultados = $query->orderByDesc('fecha_envio')->get();
    }

    public function getTotalPrecio(): float
    {
        return $this->resultados->sum(fn($m) => (float) $m->precio_total);
    }

    public function getTotalEncomiendas(): int
    {
        return $this->resultados->sum(fn($m) => $m->encomiendas->count());
    }

    public function getCantCreados(): int
    {
        return $this->resultados->filter(fn($m) => $m->estado?->value === 1)->count();
    }

    public function getCantEntregados(): int
    {
        return $this->resultados->filter(fn($m) => $m->estado?->value === 2)->count();
    }

    public function getCantEnEspera(): int
    {
        return $this->resultados->filter(fn($m) => $m->estado?->value === 3)->count();
    }

    public function getCantEnCamino(): int
    {
        return $this->resultados->filter(fn($m) => $m->estado?->value === 2)->count();
    }

    public function getCantEnDestino(): int
    {
        return $this->resultados->filter(fn($m) => $m->estado?->value === 3)->count();
    }

    public function getTotalCancelado(): float
    {
        return $this->resultados->sum(function ($m) {
            return $m->encomiendas->sum(fn($e) => (float) ($e->monto_cancelado ?? 0));
        });
    }

    public function getTotalPagado(): float
    {
        return $this->getTotalCancelado();
    }

    public function getTotalSaldo(): float
    {
        return $this->resultados->sum(function ($m) {
            return $m->encomiendas->sum(fn($e) => (float) ($e->saldo_pendiente ?? 0));
        });
    }

    public function exportarPdf(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $resultados = $this->resultados;
        $data       = $this->data;

        return response()->streamDownload(function () use ($resultados, $data) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
                'reportes.reporte-manifiestos-pdf',
                compact('resultados', 'data')
            )->setPaper('letter', 'landscape');
            echo $pdf->output();
        }, 'reporte_manifiestos_' . now()->format('Y-m-d') . '.pdf');
    }
}
