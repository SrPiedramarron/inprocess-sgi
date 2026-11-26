<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /** Solo desarrollo: usuarios de prueba (clave "quantum123"). Reemplazar en producción. */
    public function run(): void
    {
        foreach ([
            ['Administrador', 'admin@quantum.test', 'admin'],
            ['Comercial', 'comercial@quantum.test', 'comercial'],
            ['Fabián (aprobador)', 'fabian@quantum.test', 'aprobador'],
            ['Elvis (laboratorio)', 'elvis@quantum.test', 'laboratorio'],
        ] as [$nombre, $email, $rol]) {
            User::forceCreate(['name' => $nombre, 'email' => $email, 'rol' => $rol, 'password' => Hash::make('quantum123')]);
        }

        Cliente::create(['nombre' => 'INDUSTRIAL PROCESS S. R. L.', 'contacto' => 'Contacto de ejemplo']);

        $this->call(ContadoresSeeder::class);
    }
}
