<?php

namespace App\Filament\Resources\ManifiestoResource\Pages;

use App\Enums\ManifiestoEstado;
use App\Filament\Resources\ManifiestoResource;
use App\Models\Encomienda;
use Filament\Forms;
use Filament\Forms\Components\Wizard\Step;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateManifiesto extends CreateRecord
{
    use CreateRecord\Concerns\HasWizard;

    protected static string $resource = ManifiestoResource::class;

    // Lista de IDs de encomiendas agregadas al manifiesto
    public array $encomiendas_seleccionadas = [];

    protected function getSteps(): array
    {
        return [

            // ── PASO 1: DATOS DEL MANIFIESTO ──────────────────────────
            Step::make('Manifiesto')
                ->schema([
                    Forms\Components\TextInput::make('codigo_manifiesto')
                        ->default('Generado Automaticamente')
                        ->disabled()->dehydrated(),

                    Forms\Components\DatePicker::make('fecha_envio')
                        ->label('📅 Fecha de Envío')
                        ->default(now()->format('Y-m-d'))
                        ->required()->native(false)->displayFormat('d/m/Y'),

                    Forms\Components\Select::make('hora_envio')
                        ->label('⏰ Hora de Envío')
                        ->options(collect(range(0, 23))->mapWithKeys(fn($h) => [sprintf('%02d:00', $h) => sprintf('%02d:00', $h)]))
                        ->default(now()->format('H:00'))
                        ->required()->searchable(),

                    Forms\Components\Select::make('conductor_id')
                        ->label('🧑‍✈️ Conductor')
                        ->options(
                            \App\Models\Conductor::whereHas('vehiculos')->with('vehiculos')->get()
                                ->mapWithKeys(fn($c) => [
                                    $c->id => $c->nombre_conductor . ($c->vehiculos->first() ? " ({$c->vehiculos->first()->placa})" : '')
                                ])->toArray()
                        )
                        ->searchable()->required()
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set) {
                            if ($state) {
                                $conductor = \App\Models\Conductor::with('vehiculos')->find($state);
                                $set('vehiculo_id', $conductor?->vehiculos->first()?->id);
                            } else {
                                $set('vehiculo_id', null);
                            }
                        }),

                    Forms\Components\Select::make('vehiculo_id')
                        ->label('🚚 Vehículo')
                        ->options(function (callable $get) {
                            $conductorId = $get('conductor_id');
                            if (!$conductorId) return [];
                            return \App\Models\Conductor::with('vehiculos')->find($conductorId)
                                ?->vehiculos->mapWithKeys(fn($v) => [$v->id => "{$v->placa} - {$v->marca} {$v->modelo}"])
                                ->toArray() ?? [];
                        })
                        ->searchable()->required()->reactive()->dehydrated(),

                    Forms\Components\Select::make('estado')
                        ->label('📊 Estado')
                        ->required()->options(ManifiestoEstado::class)->default(1),

                    Forms\Components\Section::make('Ruta')
                        ->columns(2)
                        ->schema([
                            Forms\Components\Select::make('sucursal_origen_id')
                                ->label('📍 Sucursal Origen')
                                ->relationship('sucursalOrigen', 'ciudad')
                                ->required()->searchable()->preload(),
                            Forms\Components\Select::make('sucursal_destino_id')
                                ->label('🎯 Sucursal Destino')
                                ->relationship('sucursalDestino', 'ciudad')
                                ->required()->searchable()->preload(),
                        ]),

                    Forms\Components\TextInput::make('precio_total')
                        ->label('💵 Precio Total de Encomiendas')
                        ->prefix('Bs.')->default(0)->disabled()->dehydrated()->required(),
                ]),

            // ── PASO 2: ENCOMIENDAS ───────────────────────────────────
            Step::make('📦 Encomiendas')
                ->schema([
                    // Campo oculto que transporta los IDs al afterCreate
                    Forms\Components\Hidden::make('encomiendas_ids')
                        ->default([])
                        ->dehydrated(),

                    // Livewire View component para la tabla interactiva
                    Forms\Components\View::make('filament.forms.components.tabla-encomiendas'),
                ]),
        ];
    }

    protected function afterCreate(): void
    {
        $manifiesto = $this->record;
        $ids = array_filter($this->encomiendas_seleccionadas);

        if (!empty($ids)) {
            $manifiesto->encomiendas()->sync($ids);
            $manifiesto->precio_total = Encomienda::whereIn('id', $ids)->sum('precio');
            $manifiesto->save();
        }

        // Si es Bodeguero, abrir automáticamente el control físico al crear
        if (auth()->user()?->hasRole('Bodeguero')) {
            $this->redirect(route('manifiesto.control', ['manifiesto' => $manifiesto->id]));
        }
    }

    // ── MÉTODOS LLAMADOS DESDE LA VISTA ──────────────────────────────

    public function agregarEncomienda(int $id): void
    {
        if (in_array($id, $this->encomiendas_seleccionadas)) {
            Notification::make()->title('Esta encomienda ya fue agregada')->warning()->send();
            return;
        }

        $enc = Encomienda::find($id);
        if (!$enc) return;

        $this->encomiendas_seleccionadas[] = $id;
        $this->actualizarPrecioTotal();

        Notification::make()
            ->title("Encomienda {$enc->numero_guia} agregada")
            ->success()->send();
    }

    public function quitarEncomienda(int $id): void
    {
        $this->encomiendas_seleccionadas = array_values(
            array_filter($this->encomiendas_seleccionadas, fn($i) => $i !== $id)
        );
        $this->actualizarPrecioTotal();
    }

    private function actualizarPrecioTotal(): void
    {
        $total = Encomienda::whereIn('id', $this->encomiendas_seleccionadas)->sum('precio');
        $this->data['precio_total'] = $total;
        $this->data['encomiendas_ids'] = $this->encomiendas_seleccionadas;
    }

    public function getEncomiendasSeleccionadasData(): array
    {
        if (empty($this->encomiendas_seleccionadas)) return [];

        return Encomienda::with(['sucursalOrigen', 'sucursalDestino'])
            ->whereIn('id', $this->encomiendas_seleccionadas)
            ->get()
            ->toArray();
    }

    public function getEncomiendasDisponibles(string $busqueda = ''): array
    {
        $query = Encomienda::whereDoesntHave('manifiestos')
            ->whereNotNull('numero_guia');

        if (!empty($busqueda)) {
            $query->where(function ($q) use ($busqueda) {
                $q->where('numero_guia', 'like', "%{$busqueda}%")
                  ->orWhere('nombre_remitente', 'like', "%{$busqueda}%")
                  ->orWhere('nombre_destinatario', 'like', "%{$busqueda}%");
            });
        }

        return $query->limit(30)->get(['id', 'numero_guia', 'nombre_remitente', 'nombre_destinatario', 'precio'])->toArray();
    }
}
