<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('encomiendas', function (Blueprint $table) {
            $table->decimal('monto_cancelado', 10, 2)->default(0)->after('precio');
        });

        // Migrar datos existentes:
        // Si estado_pago = 'pagado' → monto_cancelado = precio, monto_pagado = 0
        // Si estado_pago = 'con_saldo' → monto_cancelado = monto_pagado (lo que ya pagó), monto_pagado = 0
        DB::statement("
            UPDATE encomiendas
            SET monto_cancelado = CASE
                WHEN estado_pago = 'pagado' THEN precio
                WHEN estado_pago = 'con_saldo' THEN COALESCE(monto_pagado, 0)
                ELSE 0
            END,
            saldo_pendiente = CASE
                WHEN estado_pago = 'pagado' THEN 0
                WHEN estado_pago = 'con_saldo' THEN COALESCE(saldo_pendiente, precio)
                ELSE precio
            END
        ");
    }

    public function down(): void
    {
        Schema::table('encomiendas', function (Blueprint $table) {
            $table->dropColumn('monto_cancelado');
        });
    }
};
