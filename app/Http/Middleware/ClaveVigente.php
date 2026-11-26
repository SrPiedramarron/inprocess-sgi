<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Quien ingresa con una clave temporal solo puede cambiarla (o salir). También saca a los usuarios desactivados. */
class ClaveVigente
{
    public function handle(Request $request, Closure $next)
    {
        $u = $request->user();

        if ($u && ! $u->activo) {
            auth()->logout();
            $request->session()->invalidate();

            return redirect('/login')->withErrors(['email' => 'Tu usuario está desactivado.']);
        }
        if ($u && $u->cambiar_clave && ! $request->is('cuenta*', 'logout')) {
            return redirect('/cuenta')->with('ok', 'Elige una contraseña propia para continuar.');
        }

        return $next($request);
    }
}
