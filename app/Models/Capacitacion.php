<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Capacitacion extends Model
{
    protected $table = 'capacitaciones';

    protected $guarded = [];

    protected $casts = ['fecha' => 'date'];

    public function firma()
    {
        return $this->belongsTo(Firma::class);
    }

    public function adjuntos()
    {
        return $this->morphMany(Adjunto::class, 'adjuntable');
    }
}
