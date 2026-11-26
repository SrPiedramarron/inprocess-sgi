<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ObjetivoMedicion extends Model
{
    protected $table = 'objetivo_mediciones';

    protected $guarded = [];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
