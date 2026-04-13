<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BodegueroMiddleware
{
    // Rutas permitidas para bodeguero (contiene estas palabras en la URL)
    private const PERMITIDAS = [
        'encomiendas',
        'manifiestos',
        'seguimiento-encomienda',
        'seguimiento-manifiesto',
        'entrega-encomienda',
    ];

    // Rutas BLOQUEADAS para bodeguero
    private const BLOQUEADAS = [
        'conductores',
        'conductor',
        'usuarios',
        'users',
        'oficinas',
        'sucursales',
        'vehiculos',
        'roles',
        'shield',
        'estadisticas',
        'reporte',
        'preferencias',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->hasRole('Bodeguero')) {
            $path = strtolower($request->path());

            foreach (self::BLOQUEADAS as $bloqueada) {
                if (str_contains($path, $bloqueada)) {
                    return redirect('/dashboard')
                        ->with('error', 'No tienes permiso para acceder a esta sección.');
                }
            }
        }

        return $next($request);
    }
}
