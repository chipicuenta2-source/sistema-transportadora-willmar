<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class ConfiguracionSistema extends Model
{
    protected $table = 'configuracion_sistema';

    protected $fillable = ['clave', 'valor'];

    /**
     * Obtener un valor de configuración con caché automático.
     */
    public static function get(string $clave, mixed $default = null): mixed
    {
        return Cache::remember("config_sistema_{$clave}", 3600, function () use ($clave, $default) {
            $registro = static::where('clave', $clave)->first();
            return $registro ? $registro->valor : $default;
        });
    }

    /**
     * Guardar un valor de configuración y limpiar su caché.
     */
    public static function set(string $clave, mixed $valor): void
    {
        static::updateOrCreate(['clave' => $clave], ['valor' => $valor]);
        Cache::forget("config_sistema_{$clave}");
    }

    /**
     * Guardar múltiples valores a la vez.
     */
    public static function setMultiple(array $datos): void
    {
        foreach ($datos as $clave => $valor) {
            static::set($clave, $valor);
        }
    }

    /**
     * Limpiar toda la caché de configuración.
     */
    public static function limpiarCache(): void
    {
        $claves = ['nombre_empresa', 'slogan', 'nit', 'telefono', 'email',
                   'ciudad', 'direccion', 'logo_path', 'color_primario', 'pie_factura'];
        foreach ($claves as $clave) {
            Cache::forget("config_sistema_{$clave}");
        }
    }
}
