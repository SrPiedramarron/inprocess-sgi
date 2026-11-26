<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentoVersion extends Model
{
    protected $table = 'documento_versiones';

    protected $guarded = [];

    protected $casts = ['fecha_vigencia' => 'date'];

    public function documento()
    {
        return $this->belongsTo(Documento::class);
    }

    public function autor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
