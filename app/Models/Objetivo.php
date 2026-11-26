<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Objetivo extends Model
{
    protected $guarded = [];

    protected $casts = ['activo' => 'boolean', 'meta' => 'float'];

    public function responsable()
    {
        return $this->belongsTo(User::class, 'responsable_id');
    }

    public function mediciones()
    {
        return $this->hasMany(ObjetivoMedicion::class);
    }

    public function cumple(float $valor): bool
    {
        return $this->sentido === 'mayor' ? $valor >= $this->meta : $valor <= $this->meta;
    }

    /**
     * Periodos del año del objetivo hasta hoy. Cada uno: clave, etiqueta, fin, medicion y estado:
     * cumple | no_cumple | pendiente (el periodo terminó sin medición) | en_curso
     */
    public function periodos(): array
    {
        $y = $this->anio;
        $meses = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
        $def = [];
        switch ($this->frecuencia) {
            case 'mensual':
                for ($m = 1; $m <= 12; $m++) {
                    $def[] = [sprintf('%d-%02d', $y, $m), "{$meses[$m - 1]} $y", Carbon::create($y, $m, 1)->endOfMonth(), Carbon::create($y, $m, 1)];
                }
                break;
            case 'trimestral':
                for ($q = 1; $q <= 4; $q++) {
                    $def[] = ["$y-T$q", "T$q $y", Carbon::create($y, $q * 3, 1)->endOfMonth(), Carbon::create($y, $q * 3 - 2, 1)];
                }
                break;
            case 'semestral':
                for ($s = 1; $s <= 2; $s++) {
                    $def[] = ["$y-S$s", "S$s $y", Carbon::create($y, $s * 6, 1)->endOfMonth(), Carbon::create($y, $s * 6 - 5, 1)];
                }
                break;
            default:
                $def[] = [(string) $y, "Año $y", Carbon::create($y, 12, 31), Carbon::create($y, 1, 1)];
        }
        $hechas = $this->mediciones->keyBy('periodo');
        $hoy = Carbon::today();
        $out = [];
        foreach ($def as [$clave, $etq, $fin, $ini]) {
            if ($ini->gt($hoy) && ! $hechas->has($clave)) {
                continue; // aún no comienza
            }
            $med = $hechas->get($clave);
            $estado = $med ? ($this->cumple((float) $med->valor) ? 'cumple' : 'no_cumple') : ($fin->lt($hoy) ? 'pendiente' : 'en_curso');
            $out[] = ['clave' => $clave, 'etiqueta' => $etq, 'fin' => $fin, 'medicion' => $med, 'estado' => $estado];
        }

        return $out;
    }

    public function pendientes(): int
    {
        return collect($this->periodos())->where('estado', 'pendiente')->count();
    }
}
