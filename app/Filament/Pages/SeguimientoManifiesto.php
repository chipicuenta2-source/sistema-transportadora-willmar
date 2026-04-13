<?php

namespace App\Filament\Pages;

use App\Enums\ManifiestoEstado;
use App\Models\Manifiesto;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class SeguimientoManifiesto extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon  = 'heroicon-o-folder-open';
    protected static ?string $navigationGroup = 'Envios y Encomiendas';
    protected static ?string $navigationLabel = 'Seguimiento de Manifiesto';
    protected static ?string $title           = 'Seguimiento de Manifiesto';
    protected static ?int    $navigationSort  = 4;

    protected static string $view = 'filament.dashboard.pages.seguimiento-manifiesto';

    public ?array $data           = [];
    public ?Manifiesto $manifiesto = null;
    public ?int $nuevoEstado      = null;
    public bool $buscado          = false;

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('codigo_manifiesto')
                    ->label('Código de Manifiesto')
                    ->placeholder('Ej: 1 o M-00000001')
                    ->helperText('Puedes escribir solo el número, ej: 1')
                    ->required()
                    ->maxLength(100),
            ])
            ->statePath('data');
    }

    public function buscar(): void
    {
        $data     = $this->form->getState();
        $busqueda = trim($data['codigo_manifiesto']);

        // Si escribe solo número lo construimos como M-00000001
        if (is_numeric($busqueda)) {
            $codigo = 'M-' . str_pad($busqueda, 8, '0', STR_PAD_LEFT);
        } else {
            $codigo = strtoupper($busqueda);
        }

        $this->manifiesto = Manifiesto::with([
            'conductor', 'vehiculo',
            'sucursalOrigen', 'sucursalDestino',
            'encomiendas'
        ])
        ->whereRaw('UPPER(codigo_manifiesto) = ?', [$codigo])
        ->first();

        $this->buscado    = true;
        $this->nuevoEstado = $this->manifiesto ? (int) $this->manifiesto->estado->value : null;
    }

    public function setEstado(int $estado): void
    {
        $this->nuevoEstado = $estado;
    }

    public function cambiarEstado(): void
    {
        if (!$this->manifiesto || !$this->nuevoEstado) return;

        $this->manifiesto->estado = (int) $this->nuevoEstado;
        $this->manifiesto->save();

        $this->manifiesto = Manifiesto::with([
            'conductor', 'vehiculo',
            'sucursalOrigen', 'sucursalDestino',
            'encomiendas'
        ])->find($this->manifiesto->id);

        Notification::make()
            ->title('Estado del manifiesto actualizado correctamente')
            ->success()
            ->send();
    }
}
