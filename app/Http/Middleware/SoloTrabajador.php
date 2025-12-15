<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

use Illuminate\Support\Facades\Auth;

class SoloTrabajador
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
                return redirect(''); // si es un usuario Municipalidad redirige al inicio
                break;
            case ('3'):
                return $next($request); // si es un usuario Trabajador continua al HOME
                break;
        }
    }
}
