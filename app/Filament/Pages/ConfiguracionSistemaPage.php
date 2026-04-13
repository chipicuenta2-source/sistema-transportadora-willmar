<?php

namespace App\Filament\Pages;

use App\Models\ConfiguracionSistema;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ConfiguracionSistemaPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon  = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationGroup = 'Configuración';
    protected static ?string $navigationLabel = 'Configuración del Sistema';
    protected static ?string $title           = 'Configuración del Sistema';
    protected static ?int    $navigationSort  = 99;

    protected static string $view = 'filament.dashboard.pages.configuracion-sistema';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole('super_admin') || auth()->user()?->hasRole('Admin');
    }

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->hasRole('super_admin') || auth()->user()?->hasRole('Admin');
    }

    public function mount(): void
    {
        $this->form->fill([
            'nombre_empresa' => ConfiguracionSistema::get('nombre_empresa', 'Mi Empresa'),
            'slogan'         => ConfiguracionSistema::get('slogan', ''),
            'nit'            => ConfiguracionSistema::get('nit', ''),
            'telefono'       => ConfiguracionSistema::get('telefono', ''),
            'email'          => ConfiguracionSistema::get('email', ''),
            'ciudad'         => ConfiguracionSistema::get('ciudad', ''),
            'direccion'      => ConfiguracionSistema::get('direccion', ''),
            'logo_path'      => ConfiguracionSistema::get('logo_path', '') ?: null,
            'color_primario' => ConfiguracionSistema::get('color_primario', 'Blue'),
            'pie_factura'    => ConfiguracionSistema::get('pie_factura', 'Gracias por su confianza'),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Identidad de la Empresa')
                    ->columns(2)
                    ->schema([
                        TextInput::make('nombre_empresa')
                            ->label('Nombre de la Empresa')
                            ->required()
                            ->maxLength(100),

                        TextInput::make('slogan')
                            ->label('Slogan')
                            ->maxLength(150),

                        TextInput::make('nit')
                            ->label('NIT / RUC')
                            ->maxLength(50),

                        TextInput::make('telefono')
                            ->label('Teléfono')
                            ->maxLength(50),

                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->maxLength(100),

                        TextInput::make('ciudad')
                            ->label('Ciudad')
                            ->maxLength(80),

                        Textarea::make('direccion')
                            ->label('Dirección')
                            ->maxLength(200)
                            ->columnSpanFull(),

                        Textarea::make('pie_factura')
                            ->label('Pie de Factura / Documento')
                            ->maxLength(200)
                            ->columnSpanFull(),
                    ]),

                Section::make('Logo y Apariencia')
                    ->columns(2)
                    ->schema([
                        FileUpload::make('logo_path')
                            ->label('Logo de la Empresa')
                            ->image()
                            ->disk('public')
                            ->directory('logos')
                            ->maxSize(2048)
                            ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/svg+xml', 'image/webp'])
                            ->helperText('Recomendado: PNG o SVG con fondo transparente. Máx 2MB.')
                            ->columnSpanFull(),

                        Select::make('color_primario')
                            ->label('Color Primario del Sistema')
                            ->options([
                                'Blue'   => '🔵 Azul',
                                'Green'  => '🟢 Verde',
                                'Red'    => '🔴 Rojo',
                                'Purple' => '🟣 Morado',
                                'Orange' => '🟠 Naranja',
                                'Yellow' => '🟡 Amarillo',
                                'Pink'   => '🩷 Rosa',
                                'Cyan'   => '🩵 Cyan',
                                'Indigo' => '💙 Índigo',
                                'Teal'   => '🩵 Teal',
                            ])
                            ->default('Blue'),
                    ]),
            ])
            ->statePath('data');
    }

    public function guardar(): void
    {
        $data = $this->form->getState();

        ConfiguracionSistema::setMultiple([
            'nombre_empresa' => $data['nombre_empresa'],
            'slogan'         => $data['slogan'] ?? '',
            'nit'            => $data['nit'] ?? '',
            'telefono'       => $data['telefono'] ?? '',
            'email'          => $data['email'] ?? '',
            'ciudad'         => $data['ciudad'] ?? '',
            'direccion'      => $data['direccion'] ?? '',
            'logo_path'      => $data['logo_path'] ?? '',
            'color_primario' => $data['color_primario'] ?? 'Blue',
            'pie_factura'    => $data['pie_factura'] ?? 'Gracias por su confianza',
        ]);

        ConfiguracionSistema::limpiarCache();

        Notification::make()
            ->title('✅ Configuración guardada correctamente')
            ->success()
            ->send();
    }
}
