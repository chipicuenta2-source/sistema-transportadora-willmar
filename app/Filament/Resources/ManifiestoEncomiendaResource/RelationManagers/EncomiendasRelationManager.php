<?php

namespace App\Filament\Resources\ManifiestoResource\RelationManagers;

use App\Models\Encomienda;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Actions\AttachAction;

class EncomiendasRelationManager extends RelationManager
{
    protected static string $relationship = 'encomiendas';
    protected static ?string $recordTitleAttribute = 'numero_guia';

    public function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            // Este form se usa solo si se edita la relación directamente
            Forms\Components\TextInput::make('numero_guia')
                ->label('Número de Guía')
                ->disabled(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('numero_guia')
                    ->label('Número de Guía')
                    ->searchable(),
                Tables\Columns\TextColumn::make('nombre_remitente')
                    ->label('Remitente')
                    ->searchable(),
                Tables\Columns\TextColumn::make('nombre_destinatario')
                    ->label('Destinatario')
                    ->searchable(),
                Tables\Columns\TextColumn::make('descripcion_contenido')
                    ->label('Contenido')
                    ->limit(30),
                Tables\Columns\TextColumn::make('precio')
                    ->label('Precio (Bs.)')
                    ->prefix('Bs. '),
            ])
            ->filters([])
            ->headerActions([
                AttachAction::make()
                    ->label('Agregar Encomienda')
                    ->form(fn(Forms\Form $form) => $form->schema([

                        // ── SELECT con búsqueda lazy (NO carga todo) ──────────
                        Forms\Components\Select::make('recordId')
                            ->label('Buscar Encomienda')
                            ->placeholder('Escribe el número de guía o remitente...')
                            ->searchable()
                            ->required()
                            // Solo carga resultados cuando el usuario escribe
                            ->getSearchResultsUsing(function (string $search) {
                                return Encomienda::whereDoesntHave('manifiestos')
                                    ->where(function ($q) use ($search) {
                                        $q->where('numero_guia', 'like', "%{$search}%")
                                          ->orWhere('nombre_remitente', 'like', "%{$search}%")
                                          ->orWhere('nombre_destinatario', 'like', "%{$search}%");
                                    })
                                    ->limit(30) // Máximo 30 resultados por búsqueda
                                    ->get()
                                    ->mapWithKeys(fn($e) => [
                                        $e->id => "{$e->numero_guia} — {$e->nombre_remitente} → {$e->nombre_destinatario} (Bs. {$e->precio})"
                                    ]);
                            })
                            // Muestra el label del registro ya seleccionado
                            ->getOptionLabelUsing(fn($value) => optional(Encomienda::find($value))->numero_guia),

                    ]))
                    ->after(function ($record, $data, RelationManager $livewire) {
                        $manifiesto = $livewire->getOwnerRecord();
                        $manifiesto->precio_total = $manifiesto->encomiendas()->sum('precio');
                        $manifiesto->save();
                    }),
            ])
            ->actions([
                Tables\Actions\DetachAction::make()
                    ->after(function ($record, RelationManager $livewire) {
                        $manifiesto = $livewire->getOwnerRecord();
                        $manifiesto->precio_total = $manifiesto->encomiendas()->sum('precio');
                        $manifiesto->save();
                    }),
            ])
            ->bulkActions([
                Tables\Actions\DetachBulkAction::make()
                    ->after(function ($records, RelationManager $livewire) {
                        $manifiesto = $livewire->getOwnerRecord();
                        $manifiesto->precio_total = $manifiesto->encomiendas()->sum('precio');
                        $manifiesto->save();
                    }),
            ]);
    }
}
