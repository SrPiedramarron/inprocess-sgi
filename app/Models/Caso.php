<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Caso extends Model
{
    protected $table = 'casos';

    protected $guarded = [];

    protected $casts = ['fecha' => 'date', 'fecha_limite' => 'date', 'fecha_cierre' => 'date'];

    public function responsable()
    {
        return $this->belongsTo(User::class, 'responsable_id');
    }

    public function seguimientos()
    {
        return $this->hasMany(CasoSeguimiento::class)->with('usuario')->orderBy('id');
    }

    public function adjuntos()
    {
        return $this->morphMany(Adjunto::class, 'adjuntable');
    }

    public function vencido(): bool
    {
        return $this->estado !== 'cerrado' && $this->fecha_limite && $this->fecha_limite->endOfDay()->isPast();
    }

    public static function siguienteCodigo(string $tipo): string
    {
        $pre = $tipo === 'tnc' ? 'TNC' : 'QJ';
        $anio = now()->year;
        $n = static::where('tipo', $tipo)->whereYear('fecha', $anio)->count() + 1;
        do {
            $codigo = sprintf('%s-%d-%03d', $pre, $anio, $n++);
        } while (static::where('codigo', $codigo)->exists());

        return $codigo;
    }
}
