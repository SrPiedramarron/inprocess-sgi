<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/** Correlativos que continúan donde van los Excel (ver config/quantum.php). Seguro en producción. */
class ContadoresSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('quantum.contadores_2026') as $clave => $ultimo) {
            $anio = str_starts_with($clave, 'cod:') ? 0 : 2026;
            DB::table('secuencias')->updateOrInsert(['tipo' => $clave, 'anio' => $anio], ['ultimo' => $ultimo]);
        }
    }
}
