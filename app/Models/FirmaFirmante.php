<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FirmaFirmante extends Model
{
    protected $table = 'firma_firmantes';

    protected $guarded = [];

    protected $casts = ['firmado_en' => 'datetime'];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function firma()
    {
        return $this->belongsTo(Firma::class);
    }
}
