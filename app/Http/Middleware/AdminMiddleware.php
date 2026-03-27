<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('acceso')
                ->with('error', 'Debes iniciar sesión.');
        }

        if (Auth::user()->role !== 'admin') {
            return redirect()->route('pacientes.index')
                ->with('error', 'No cuentas con permisos de administrador.');
        }

        return $next($request);
    }
}