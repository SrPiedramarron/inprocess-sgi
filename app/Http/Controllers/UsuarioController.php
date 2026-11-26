<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\Avisos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Mantenimiento de usuarios y roles (solo administrador). */
class UsuarioController extends Controller
{
    public function index()
    {
        return view('usuarios.index', ['usuarios' => User::orderByDesc('activo')->orderBy('name')->get(), 'roles' => config('quantum.roles')]);
    }

    public function crear()
    {
        return view('usuarios.form', ['u' => new User(['activo' => true]), 'roles' => config('quantum.roles')]);
    }

    public function guardar(Request $r)
    {
        $d = $this->validar($r);
        $u = new User(['name' => $d['name'], 'email' => $d['email'], 'password' => Str::password(32)]);
        $u->forceFill(['rol' => implode(',', $d['roles']), 'areas' => implode(',', $d['areas'] ?? []), 'activo' => true, 'cambiar_clave' => true])->save();

        $msg = "Usuario {$u->name} creado.";
        if ($r->boolean('invitar', true)) {
            Avisos::enlaceClave($u, Password::broker()->createToken($u), true);
            $msg .= " Se envió un correo a {$u->email} para que cree su contraseña.";
        }

        return redirect('/usuarios')->with('ok', $msg);
    }

    public function editar(User $usuario)
    {
        return view('usuarios.form', ['u' => $usuario, 'roles' => config('quantum.roles')]);
    }

    public function actualizar(Request $r, User $usuario)
    {
        $d = $this->validar($r, $usuario);
        if ($error = $this->proteccionAdmin($usuario, $d['roles'], true)) {
            return back()->withInput()->withErrors(['roles' => $error]);
        }
        $usuario->forceFill(['name' => $d['name'], 'email' => $d['email'], 'rol' => implode(',', $d['roles']), 'areas' => implode(',', $d['areas'] ?? [])])->save();

        return redirect('/usuarios')->with('ok', "Usuario {$usuario->name} actualizado.");
    }

    public function alternar(Request $r, User $usuario)
    {
        $activar = ! $usuario->activo;
        if (! $activar) {
            if ($usuario->is($r->user())) {
                return back()->withErrors(['usuario' => 'No puedes desactivar tu propio usuario.']);
            }
            if ($error = $this->proteccionAdmin($usuario, $usuario->roles(), false)) {
                return back()->withErrors(['usuario' => $error]);
            }
        }
        $usuario->forceFill(['activo' => $activar])->save();
        if (! $activar) {
            DB::table('sessions')->where('user_id', $usuario->id)->delete(); // cierra sus sesiones abiertas
        }

        return back()->with('ok', $activar ? "{$usuario->name} fue activado." : "{$usuario->name} fue desactivado y se cerraron sus sesiones.");
    }

    /** Envía un correo con el enlace para (re)crear la contraseña. */
    public function enlace(User $usuario)
    {
        abort_unless($usuario->activo, 409);
        Avisos::enlaceClave($usuario, Password::broker()->createToken($usuario), false);

        return back()->with('ok', "Se envió el enlace de acceso a {$usuario->email}.");
    }

    private function validar(Request $r, ?User $u = null): array
    {
        return $r->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($u?->id)],
            'roles' => 'required|array|min:1',
            'roles.*' => ['string', Rule::in(array_keys(config('quantum.roles')))],
            'areas' => 'nullable|array',
            'areas.*' => ['string', Rule::in(array_keys(config('quantum.areas')))],
        ], ['roles.required' => 'Elige al menos un rol.']);
    }

    /** Siempre debe quedar al menos un administrador activo. */
    private function proteccionAdmin(User $u, array $nuevosRoles, bool $editando): ?string
    {
        $eraAdmin = $u->activo && $u->es('admin');
        $seguiraAdmin = in_array('admin', $nuevosRoles, true);
        if ($eraAdmin && ! ($editando ? $seguiraAdmin : false)) {
            $otros = User::conRol('admin')->reject(fn ($x) => $x->is($u))->count();
            if ($otros === 0) {
                return 'Debe quedar al menos un administrador activo.';
            }
        }

        return null;
    }
}
