<?php

namespace App\Filament\Resources;

use App\Enums\EncomiendaEstado;
use App\Filament\Resources\EncomiendaResource\Pages;
use App\Models\Encomienda;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use App\Filament\Resources\EncomiendaResource\Widgets\StatsOverviewWidget;
use Filament\Infolists\Components\TextEntry;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Tables\Actions\ViewAction;
use Filament\Infolists\Components\Group;
use Filament\Infolists\Components\Section;
use Filament\Notifications\Notification;

class EncomiendaResource extends Resource
{
    protected static ?string $model = Encomienda::class;

    protected static ?string $navigationIcon = 'heroicon-s-squares-plus';
    protected static ?string $navigationGroup = 'Envios y Encomiendas';

    public static function getWidgets(): array
    {
        return [
            StatsOverviewWidget::class,
        ];
    }

    public static function form(Form $form): Form
    {
        $recalcularTotales = function (Get $get, Set $set) {
            $paquetes = $get('paquetes') ?? [];

            $precioTotal = collect($paquetes)->sum(fn($item) => (float) ($item['precio'] ?? 0));
            $set('total_precio_display', number_format($precioTotal, 2, '.', ''));
            $set('precio', $precioTotal);

            $pesoTotal = collect($paquetes)->sum(fn($item) => (float) ($item['peso'] ?? 0));
            $set('total_peso_display', number_format($pesoTotal, 2, '.', ''));
            $set('peso', $pesoTotal);

            $alturaMax = collect($paquetes)->max(fn($item) => (float) ($item['altura'] ?? 0)) ?? 0;
            $set('total_altura_display', number_format($alturaMax, 2, '.', ''));
            $set('altura', $alturaMax);

            $anchoMax = collect($paquetes)->max(fn($item) => (float) ($item['ancho'] ?? 0)) ?? 0;
            $set('total_ancho_display', number_format($anchoMax, 2, '.', ''));
            $set('ancho', $anchoMax);

            $largoMax = collect($paquetes)->max(fn($item) => (float) ($item['largo'] ?? 0)) ?? 0;
            $set('total_largo_display', number_format($largoMax, 2, '.', ''));
            $set('largo', $largoMax);

            $set('cantidad_paquetes', count($paquetes));

            // Recalcular saldo pendiente automáticamente
            $montoPagado = (float) ($get('monto_pagado') ?? 0);
            $saldo = max(0, $precioTotal - $montoPagado);
            $set('saldo_pendiente', $saldo);
        };

        return $form->schema([
            Forms\Components\Section::make('Información General')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('numero_guia')
                        ->label('Número de Guía')
                        ->default('Generado Automaticamente')
                        ->disabled()
                        ->dehydrated(),

                    Forms\Components\Select::make('estado')
                        ->options(EncomiendaEstado::class)
                        ->label('Estado de la Encomienda')
                        ->required()
                        ->default(1),
                ]),

            Forms\Components\Grid::make(2)->schema([
                Forms\Components\Section::make('Datos del Remitente')
                    ->columnSpan(1)->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('nombre_remitente')->required()->maxLength(255)->label('Nombre Completo'),
                        Forms\Components\TextInput::make('contacto_remitente')->maxLength(255)->nullable()->label('Contacto/Celular'),
                        Forms\Components\Textarea::make('direccion_remitente')->nullable()->columnSpan('2')->label('Dirección')->hidden(),
                    ]),

                Forms\Components\Section::make('Datos del Destinatario')
                    ->columnSpan(1)->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('nombre_destinatario')->required()->maxLength(255)->label('Nombre Completo'),
                        Forms\Components\TextInput::make('contacto_destinatario')->maxLength(255)->nullable()->label('Contacto/Celular'),
                        Forms\Components\Textarea::make('direccion_destinatario')->maxLength(255)->nullable()->columnSpan('2')->label('Dirección')->hidden(),
                    ]),
            ]),

            Forms\Components\Section::make('Ruta de la Encomienda')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('sucursal_origen_id')->relationship('sucursalOrigen', 'ciudad')->required()->searchable()->preload()->label('Sucursal de Origen'),
                    Forms\Components\Select::make('sucursal_destino_id')->relationship('sucursalDestino', 'ciudad')->required()->searchable()->preload()->label('Sucursal de Destino'),
                ]),

            Forms\Components\Section::make('Valor Declarado')->hidden()
                ->columns(2)
                ->schema([
                    Forms\Components\Checkbox::make('tiene_valor_declarado')->label('¿Declarar un valor específico?')->live()->default(false),
                    Forms\Components\TextInput::make('valor_declarado')->numeric()->prefix('Bs.')->nullable()->requiredWith('tiene_valor_declarado')->visible(fn(Get $get): bool => $get('tiene_valor_declarado'))->label('Valor Declarado'),
                ]),

            Forms\Components\Section::make('Detalles de los Paquetes')
                ->schema([
                    Forms\Components\Textarea::make('descripcion_contenido')->maxLength(255)->columnSpanFull()->label('Descripción General de la Carga')->required(),

                    Forms\Components\Repeater::make('paquetes')
                        ->relationship()->label('Listado de Paquetes')
                        ->schema([
                            Forms\Components\TextInput::make('precio')->numeric()->required()->suffix('Bs')->lazy(),
                            Forms\Components\TextInput::make('peso')->numeric()->default(0)->suffix('kg')->hidden(),
                            Forms\Components\TextInput::make('altura')->numeric()->default(0)->suffix('cm')->hidden(),
                            Forms\Components\TextInput::make('ancho')->numeric()->default(0)->suffix('cm')->hidden(),
                            Forms\Components\TextInput::make('largo')->numeric()->default(0)->suffix('cm')->hidden(),
                            Forms\Components\TextInput::make('descripcion')->label('Descripción')->hidden(),
                        ])
                        ->columns(1)->defaultItems(1)->reorderableWithButtons()->collapsible()->minItems(1)
                        ->live()->afterStateUpdated($recalcularTotales)
                        ->afterStateHydrated(function (callable $get, callable $set) {
                            $paquetes = $get('paquetes') ?? [];
                            $precioTotal = $pesoTotal = $alturaTotal = $anchoTotal = $largoTotal = 0;
                            foreach ($paquetes as $p) {
                                $precioTotal += floatval($p['precio'] ?? 0);
                                $pesoTotal   += floatval($p['peso'] ?? 0);
                                $alturaTotal += floatval($p['altura'] ?? 0);
                                $anchoTotal  += floatval($p['ancho'] ?? 0);
                                $largoTotal  += floatval($p['largo'] ?? 0);
                            }
                            $set('precio', $precioTotal); $set('peso', $pesoTotal);
                            $set('altura', $alturaTotal); $set('ancho', $anchoTotal);
                            $set('largo', $largoTotal);   $set('cantidad_paquetes', count($paquetes));
                        })
                        ->dehydrateStateUsing(fn($state) => $state),

                    Forms\Components\Group::make()->schema([
                        Forms\Components\TextInput::make('total_precio_display')->label('💰 Total Precio')->prefix('Bs.')->readOnly()->live()->default('0.00')
                            ->afterStateHydrated(function (callable $set, $state, $record) { if ($record) $set('total_precio_display', number_format($record->precio ?? 0, 2, '.', '')); })
                            ->extraInputAttributes(['style' => 'font-weight: bold; font-size: 1.1em;']),
                        Forms\Components\TextInput::make('total_peso_display')->label('⚖️ Peso Total')->hidden()->suffix(' kg')->readOnly()->live()->default('0.00')
                            ->afterStateHydrated(function (callable $set, $state, $record) { if ($record) $set('total_peso_display', number_format($record->peso ?? 0, 2, '.', '')); }),
                    ])->columns(2),

                    Forms\Components\Hidden::make('cantidad_paquetes')->default(1),
                    Forms\Components\Hidden::make('precio')->default(0),
                    Forms\Components\Hidden::make('peso')->default(0),
                    Forms\Components\Hidden::make('altura')->default(0),
                    Forms\Components\Hidden::make('ancho')->default(0),
                    Forms\Components\Hidden::make('largo')->default(0),

                    Forms\Components\Radio::make('estado_pago')
                        ->label('Estado de Pago')
                        ->options(['pagado' => 'Pagado', 'con_saldo' => 'Con saldo pendiente'])
                        ->default('con_saldo')->reactive()->live(),

                    Forms\Components\TextInput::make('monto_pagado')
                        ->label('Monto Pagado')->prefix('Bs.')->numeric()->default(0)->live(debounce: 800)
                        ->afterStateHydrated(function (callable $set, $state, $record) {
                            if ($record) {
                                $set('monto_pagado', $record->monto_pagado ?? 0);
                            }
                        })
                        ->visible(fn(Get $get) => $get('estado_pago') === 'con_saldo')
                        ->afterStateUpdated(function ($state, callable $set, Get $get) {
                            $precioTotal = (float)($get('total_precio_display') ?? 0);
                            $montoPagado = (float)($state ?? 0);
                            $saldo = max(0, $precioTotal - $montoPagado);
                            $set('saldo_pendiente', number_format($saldo, 2, '.', ''));
                        }),

                    Forms\Components\TextInput::make('saldo_pendiente')
                        ->label('💵 Saldo Pendiente')->prefix('Bs.')->disabled()->default(0)->live()
                        ->afterStateHydrated(function (callable $set, $state, $record) {
                            if ($record) {
                                $set('saldo_pendiente', number_format($record->saldo_pendiente ?? 0, 2, '.', ''));
                            }
                        })
                        ->visible(fn(Get $get) => $get('estado_pago') === 'con_saldo')->dehydrated(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('numero_guia')
                    ->searchable()->sortable()->label('Nº Guía'),

                // ── SELECTOR DESPLEGABLE DE ESTADO ──────────────────────
                Tables\Columns\SelectColumn::make('estado')
                    ->label('Estado')
                    ->options([
                        1 => '📋 Registrada',
                        2 => '🚛 En Camino',
                        3 => '📍 En Destino',
                        4 => '✅ Entregada',
                    ])
                    ->afterStateUpdated(function ($record, $state) {
                        Notification::make()
                            ->title('Estado actualizado')
                            ->body("Guía {$record->numero_guia} → " . EncomiendaEstado::from((int)$state)->getLabel())
                            ->success()
                            ->send();
                    }),

                Tables\Columns\TextColumn::make('sucursalOrigen.ciudad')
                    ->searchable()->sortable()->label('Oficina Origen'),

                Tables\Columns\TextColumn::make('sucursalDestino.ciudad')
                    ->searchable()->sortable()->label('Oficina Destino'),

                Tables\Columns\TextColumn::make('nombre_remitente')
                    ->searchable()->label('Remitente')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('nombre_destinatario')
                    ->searchable()->label('Destinatario')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('cantidad_paquetes')
                    ->numeric()->label('Cant.'),

                Tables\Columns\TextColumn::make('precio')
                    ->numeric()->sortable()->label('Precio (Bs.)'),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('estado')
                    ->options([
                        1 => 'Registrada',
                        2 => 'En Camino',
                        3 => 'En Destino',
                        4 => 'Entregada',
                    ])
                    ->label('Estado de Encomienda'),
            ])
            ->actions([
                Tables\Actions\Action::make('imprimir')
                    ->label('Imprimir')
                    ->icon('heroicon-o-printer')
                    ->color('gray')
                    ->url(fn ($record) => route('encomienda.comprobante', $record))
                    ->openUrlInNewTab(),
                ViewAction::make()
                    ->modalHeading('📦 Detalles de Encomienda')
                    ->modalWidth('5xl')
                    ->color('secondary')
                    ->infolist([
                        Section::make('Información General')
                            ->schema([
                                TextEntry::make('numero_guia')->label('📄 Número de Guía'),
                                TextEntry::make('estado')->badge()->label('📌 Estado'),
                                TextEntry::make('created_at')->dateTime()->label('🗓 Fecha de Registro'),
                            ])->columns(3),

                        Section::make('Participantes')
                            ->schema([
                                Group::make()->schema([
                                    TextEntry::make('nombre_remitente')->label('✉️ Remitente'),
                                    TextEntry::make('sucursalOrigen.ciudad')->label('🏢 Ciudad de Origen'),
                                ]),
                                Group::make()->schema([
                                    TextEntry::make('nombre_destinatario')->label('📥 Receptor'),
                                    TextEntry::make('sucursalDestino.ciudad')->label('🏪 Ciudad de Destino'),
                                ]),
                            ])->columns(2),

                        Section::make('Detalles del Envío')
                            ->schema([
                                TextEntry::make('peso')->suffix(' kg')->label('⚖️ Peso'),
                                TextEntry::make('precio')->numeric()->label('💰 Precio Total'),
                                TextEntry::make('descripcion_contenido')->label('📝 Descripción')->columnSpanFull(),
                            ])->columns(2),
                    ])->url(null),

                Tables\Actions\EditAction::make()
                    ->visible(fn () => !auth()->user()->hasRole('Bodeguero')),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn () => !auth()->user()->hasRole('Bodeguero')),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListEncomiendas::route('/'),
            'create' => Pages\CreateEncomienda::route('/create'),
            'view'   => Pages\ViewEncomienda::route('/{record}'),
            'edit'   => Pages\EditEncomienda::route('/{record}/edit'),
        ];
    }
}
