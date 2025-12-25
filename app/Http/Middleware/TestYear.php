<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TestYear
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $year = $request->route('year');

        if ($year !== null && $year < 2000) {
            // Lógica de restricción: si el año existe y es menor a 2000,
            // TERMINA la solicitud y devuelve una redirección o error.
            return redirect('/error')->with('error', 'Solo se permiten películas del año 2000 o posteriores y el valor añadido es :' . $year);
        }

        // Si la lógica no disparó un 'return' anterior (o el año es null, o es >= 2000), 
        // SE PERMITE el paso de la solicitud al controlador.
        return $next($request);
    }
}
