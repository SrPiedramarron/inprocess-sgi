<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class CrearAdmin extends Command
{
    protected $signature = 'sgi:admin {email} {nombre}';

    protected $description = 'Crea (o promueve) un administrador y muestra el enlace para que cree su contraseña';

    public function handle(): int
    {
        $u = User::firstOrNew(['email' => $this->argument('email')]);
        if (! $u->exists) {
            $u->fill(['name' => $this->argument('nombre'), 'password' => Str::password(32)]);
        }
        $u->forceFill(['rol' => 'admin', 'activo' => true, 'cambiar_clave' => true])->save();
        $this->info('Enlace (vale 24 h): '.url('/restablecer/'.Password::broker()->createToken($u).'?email='.urlencode($u->email)));

        return self::SUCCESS;
    }
}
