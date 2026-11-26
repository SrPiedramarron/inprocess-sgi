<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Firma extends Model
{
    protected $guarded = [];

    public function firmantes()
    {
        return $this->hasMany(FirmaFirmante::class)->with('usuario');
    }

    public function solicitante()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
