<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function form()
    {
        return view('auth.login');
    }

    public function login(Request $r)
    {
        $cred = $r->validate(['email' => 'required|email', 'password' => 'required']);

        // Un usuario desactivado no puede ingresar aunque conozca su contraseña.
        if (! Auth::attempt($cred + ['activo' => true], $r->boolean('recordar'))) {
            return back()->withErrors(['email' => 'Credenciales incorrectas o usuario desactivado.'])->onlyInput('email');
        }
        $r->session()->regenerate();
        $u = $r->user();
        $u->forceFill(['ultimo_acceso' => now()])->save();

        return redirect(self::destino($u));
    }

    /** Página de inicio según los roles; quien solo es de laboratorio entra a su vista (sin clientes). */
    public static function destino(\App\Models\User $u): string
    {
        return match (true) {
            $u->cambiar_clave => '/cuenta',
            $u->es('admin', 'calidad', 'colaborador', 'consulta') => '/inicio',
            default => '/cuenta',
        };
    }

    public function inicio(Request $r)
    {
        return redirect($r->user() ? self::destino($r->user()) : '/login');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect('/login');
    }
}
