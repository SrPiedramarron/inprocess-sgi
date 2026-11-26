<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CasoSeguimiento extends Model
{
    protected $table = 'caso_seguimientos';

    protected $guarded = [];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
