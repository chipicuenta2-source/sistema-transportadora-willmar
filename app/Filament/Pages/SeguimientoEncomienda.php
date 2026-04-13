<?php

namespace App\Filament\Pages;

use App\Enums\EncomiendaEstado;
use App\Models\Encomienda;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class SeguimientoEncomienda extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon  = 'heroicon-o-truck';
    protected static ?string $navigationGroup = 'Envios y Encomiendas';
    protected static ?string $navigationLabel = 'Entrega de Encomienda';
    protected static ?string $title           = 'Entrega de Encomienda';
    protected static ?int    $navigationSort  = 3;

    protected static string $view = 'filament.dashboard.pages.seguimiento-encomienda';

    public ?array $data           = [];
    public ?Encomienda $encomienda = null;
    public ?int $nuevoEstado      = null;
    public bool $buscado          = false;

    // Pago de saldo
    public float $montoPagoExtra  = 0;
    public float $montoDescuento  = 0;
    public bool  $mostrarPago     = false;

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('numero_guia')
                    ->label('Número de Guía')
                    ->placeholder('Ej: 12 o G-00000012')
                    ->helperText('Puedes escribir solo el número, ej: 12')
                    ->required()
                    ->maxLength(100),
            ])
            ->statePath('data');
    }

    public function buscar(): void
    {
        $data     = $this->form->getState();
        $busqueda = trim($data['numero_guia']);

        if (is_numeric($busqueda)) {
            $guia = 'G-' . str_pad($busqueda, 8, '0', STR_PAD_LEFT);
        } else {
            $guia = strtoupper($busqueda);
        }

        $this->encomienda = Encomienda::with(['sucursalOrigen', 'sucursalDestino', 'paquetes'])
            ->whereRaw('UPPER(numero_guia) = ?', [$guia])
            ->first();

        $this->buscado        = true;
        $this->mostrarPago    = false;
        $this->montoPagoExtra = 0;
        $this->montoDescuento = 0;
        $this->nuevoEstado    = $this->encomienda ? (int) $this->encomienda->estado->value : null;
    }

    public function setEstado(int $estado): void
    {
        $this->nuevoEstado = $estado;
    }

    public function cambiarEstado(): void
    {
        if (!$this->encomienda || !$this->nuevoEstado) return;

        $this->encomienda->estado = (int) $this->nuevoEstado;
        $this->encomienda->save();

        $this->encomienda = Encomienda::with(['sucursalOrigen', 'sucursalDestino', 'paquetes'])
            ->find($this->encomienda->id);

        Notification::make()
            ->title('Estado actualizado correctamente')
            ->success()
            ->send();
    }

    // ── PAGO DE SALDO ──────────────────────────────────────────────

    public function toggleMostrarPago(): void
    {
        $this->mostrarPago    = !$this->mostrarPago;
        $this->montoPagoExtra = 0;
        $this->montoDescuento = 0;
    }

    public function registrarPago(): void
    {
        if (!$this->encomienda) return;

        $saldoActual = (float) $this->encomienda->saldo_pendiente;
        $descuento   = (float) $this->montoDescuento;
        $pago        = (float) $this->montoPagoExtra;

        // Validar descuento
        if ($descuento < 0) {
            Notification::make()->title('El descuento no puede ser negativo')->warning()->send();
            return;
        }
        if ($descuento > $saldoActual) {
            Notification::make()->title('El descuento no puede ser mayor al saldo (Bs. ' . number_format($saldoActual, 2) . ')')->warning()->send();
            return;
        }

        // Saldo real a cobrar después del descuento
        $saldoConDescuento = round($saldoActual - $descuento, 2);

        if ($pago <= 0) {
            Notification::make()->title('El monto debe ser mayor a cero')->warning()->send();
            return;
        }
        if ($pago > $saldoConDescuento) {
            Notification::make()->title('El monto no puede ser mayor al saldo con descuento (Bs. ' . number_format($saldoConDescuento, 2) . ')')->warning()->send();
            return;
        }

        $nuevoSaldo          = round($saldoConDescuento - $pago, 2);
        $nuevoMontoCancelado = (float) ($this->encomienda->monto_cancelado ?? 0) + $pago + $descuento;
        $nuevoMontoPagado    = (float) ($this->encomienda->monto_pagado ?? 0) + $pago;

        $this->encomienda->monto_pagado    = $nuevoMontoPagado;
        $this->encomienda->monto_cancelado = $nuevoMontoCancelado;
        $this->encomienda->saldo_pendiente = $nuevoSaldo;

        // Si el saldo queda en 0 => marcar como pagado
        if ($nuevoSaldo <= 0) {
            $this->encomienda->saldo_pendiente = 0;
            $this->encomienda->monto_cancelado = (float) $this->encomienda->precio;
            $this->encomienda->monto_pagado    = (float) $this->encomienda->precio;
            $this->encomienda->estado_pago     = 'pagado';
        }

        $this->encomienda->save();

        $this->encomienda = Encomienda::with(['sucursalOrigen', 'sucursalDestino', 'paquetes'])
            ->find($this->encomienda->id);

        $this->mostrarPago    = false;
        $this->montoPagoExtra = 0;
        $this->montoDescuento = 0;

        $descMsg = $descuento > 0 ? ' (incluye descuento de Bs. ' . number_format($descuento, 2) . ')' : '';
        $msg = $nuevoSaldo <= 0
            ? '✅ Saldo cancelado completamente — Encomienda PAGADA' . $descMsg
            : '💰 Pago registrado. Saldo restante: Bs. ' . number_format($nuevoSaldo, 2) . $descMsg;

        Notification::make()->title($msg)->success()->send();
    }
}
