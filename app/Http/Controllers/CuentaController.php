<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password as ReglaClave;

/** Cuenta propia: ver los roles asignados y cambiar la contraseña. */
class CuentaController extends Controller
{
    public function index(Request $r)
    {
        return view('cuenta.index', ['u' => $r->user(), 'roles' => config('quantum.roles')]);
    }

    public function cambiarClave(Request $r)
    {
        $d = $r->validate([
            'actual' => 'required|current_password',
            'password' => ['required', 'confirmed', 'different:actual', ReglaClave::min(10)->letters()->numbers()],
        ], ['actual.current_password' => 'La contraseña actual no es correcta.', 'password.different' => 'La nueva contraseña debe ser distinta de la actual.']);

        $r->user()->forceFill(['password' => $d['password'], 'cambiar_clave' => false])->save();

        return redirect('/')->with('ok', 'Contraseña actualizada.');
    }
}
