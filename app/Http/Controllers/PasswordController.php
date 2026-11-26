<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\Avisos;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as ReglaClave;

/** "Olvidé mi contraseña" y enlaces de invitación (sin sesión). */
class PasswordController extends Controller
{
    public function olvide()
    {
        return view('auth.olvide');
    }

    public function enviar(Request $r)
    {
        $d = $r->validate(['email' => 'required|email']);
        $u = User::where('email', $d['email'])->where('activo', true)->first();
        if ($u) {
            Avisos::enlaceClave($u, Password::broker()->createToken($u), false);
        }

        // Misma respuesta exista o no el correo: no se revela quién tiene usuario.
        return back()->with('ok', 'Si el correo tiene un usuario activo, te enviamos un enlace para crear una nueva contraseña.');
    }

    public function formulario(Request $r, string $token)
    {
        return view('auth.restablecer', ['token' => $token, 'email' => $r->query('email')]);
    }

    public function guardar(Request $r)
    {
        $d = $r->validate([
            'token' => 'required', 'email' => 'required|email',
            'password' => ['required', 'confirmed', ReglaClave::min(10)->letters()->numbers()],
        ]);

        $estado = Password::reset(
            ['email' => $d['email'], 'password' => $d['password'], 'password_confirmation' => $r->password_confirmation, 'token' => $d['token'], 'activo' => true],
            function (User $u, string $clave) {
                $u->forceFill(['password' => $clave, 'cambiar_clave' => false, 'remember_token' => Str::random(60)])->save();
                event(new PasswordReset($u));
            }
        );

        return $estado === Password::PASSWORD_RESET
            ? redirect('/login')->with('ok', 'Contraseña creada. Ya puedes ingresar.')
            : back()->withInput($r->only('email'))->withErrors(['email' => 'El enlace no es válido o venció. Pide uno nuevo.']);
    }
}
