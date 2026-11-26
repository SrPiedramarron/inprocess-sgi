<?php

namespace App\Services;

use App\Models\Adjunto;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/** Almacén de archivos privados (storage/app/private); se descargan siempre con sesión iniciada. */
class Archivos
{
    public const REGLA = 'file|max:20480|mimes:pdf,doc,docx,xls,xlsx,xlsm,ppt,pptx,png,jpg,jpeg,zip,csv,txt';

    /** @return array{ruta:string,nombre:string,hash:string,tamano:int} */
    public static function guardar(UploadedFile $f, string $carpeta): array
    {
        $ext = strtolower($f->getClientOriginalExtension());
        $ruta = $f->storeAs($carpeta, Str::random(24).($ext ? ".$ext" : ''), 'local');

        return [
            'ruta' => $ruta,
            'nombre' => Str::limit(preg_replace('/[^\pL\pN._() -]+/u', '_', $f->getClientOriginalName()), 120, ''),
            'hash' => hash_file('sha256', $f->getRealPath()),
            'tamano' => (int) $f->getSize(),
        ];
    }

    /** Adjunta uno o varios archivos a un modelo (caso, capacitación, encuesta). */
    public static function adjuntar(Model $modelo, ?array $archivos, ?int $userId): void
    {
        foreach ($archivos ?? [] as $f) {
            $a = self::guardar($f, 'adjuntos/'.class_basename($modelo));
            Adjunto::create(['adjuntable_type' => $modelo->getMorphClass(), 'adjuntable_id' => $modelo->getKey(), 'nombre' => $a['nombre'], 'ruta' => $a['ruta'], 'tamano' => $a['tamano'], 'user_id' => $userId]);
        }
    }

    public static function tamano(int $b): string
    {
        return $b >= 1048576 ? number_format($b / 1048576, 1).' MB' : max(1, round($b / 1024)).' KB';
    }
}
