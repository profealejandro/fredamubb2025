<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

use Illuminate\Support\Facades\Auth;

class SoloMunicipalidad
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        switch (auth::user()->tipo) {
            case ('1'):
                return redirect(''); //si es un usuario Admin redirige al inicio
                break;
            case ('2'):
                return $next($request); // si es un usuario Municipalidad continua al HOME
                break;
            case ('3'):
                return redirect(''); //si es un usuario Trabajador redirige al inicio
                break;
        }
    }
}
