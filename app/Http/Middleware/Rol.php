<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Uso: ->middleware('rol:comercial,aprobador'). Basta con tener uno de los roles; el admin siempre pasa. */
class Rol
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $u = $request->user();
        abort_unless($u && $u->activo && ($u->es('admin') || $u->es(...$roles)), 403);

        return $next($request);
    }
}
