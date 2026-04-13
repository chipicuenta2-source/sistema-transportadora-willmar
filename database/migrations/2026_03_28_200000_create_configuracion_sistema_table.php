<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('configuracion_sistema', function (Blueprint $table) {
            $table->id();
            $table->string('clave')->unique();
            $table->text('valor')->nullable();
            $table->timestamps();
        });

        // Valores por defecto
        $defaults = [
            ['clave' => 'nombre_empresa',  'valor' => 'Transportes Will Mar'],
            ['clave' => 'slogan',          'valor' => 'Tu carga, nuestra responsabilidad'],
            ['clave' => 'nit',             'valor' => ''],
            ['clave' => 'telefono',        'valor' => ''],
            ['clave' => 'email',           'valor' => ''],
            ['clave' => 'ciudad',          'valor' => 'Oruro'],
            ['clave' => 'direccion',       'valor' => ''],
            ['clave' => 'logo_path',       'valor' => ''],
            ['clave' => 'color_primario',  'valor' => 'Blue'],
            ['clave' => 'pie_factura',     'valor' => 'Gracias por su confianza'],
        ];

        foreach ($defaults as $d) {
            DB::table('configuracion_sistema')->insert(array_merge($d, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('configuracion_sistema');
    }
};
