<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{
    protected $guarded = [];

    protected $casts = ['vigente' => 'boolean', 'es_matriz' => 'boolean'];

    public function versiones()
    {
        return $this->hasMany(DocumentoVersion::class)->orderByDesc('id');
    }

    public function actual()
    {
        return $this->hasOne(DocumentoVersion::class)->latestOfMany();
    }
}
