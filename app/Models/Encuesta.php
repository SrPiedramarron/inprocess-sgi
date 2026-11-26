<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Encuesta extends Model
{
    protected $guarded = [];

    protected $casts = ['fecha' => 'date'];

    public function adjuntos()
    {
        return $this->morphMany(Adjunto::class, 'adjuntable');
    }

    public function promedio(): ?float
    {
        $v = array_filter([$this->calidad, $this->plazo, $this->atencion, $this->recomendaria]);

        return $v ? round(array_sum($v) / count($v), 1) : null;
    }
}
