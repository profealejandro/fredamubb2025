<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

use Illuminate\Support\Facades\Auth;

class SoloAdmin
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
                return $next($request); //si es usuario Admin continua al HOME
                break;
            case ('2'):
                return redirect('municipalidad'); // si es un usuario Municipalidad redirige a Municipalidad
                break;
            case ('3'):
                return redirect('usuario'); //si es un usuario Trabajador redirige a Trabajador
                break;
        }
    }
}
