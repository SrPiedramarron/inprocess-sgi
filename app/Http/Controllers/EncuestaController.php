<?php

namespace App\Http\Controllers;

use App\Models\Adjunto;
use App\Models\Encuesta;
use App\Services\Archivos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EncuestaController extends Controller
{
    private const NOTA = 'required|integer|between:1,5';

    public function index()
    {
        $e = Encuesta::orderByDesc('fecha')->orderByDesc('id')->get();
        $prom = fn ($c) => ($v = $e->pluck($c)->filter())->isEmpty() ? null : round($v->avg(), 2);

        return view('encuestas.index', ['encuestas' => $e, 'prom' => ['calidad' => $prom('calidad'), 'plazo' => $prom('plazo'), 'atencion' => $prom('atencion'), 'recomendaria' => $prom('recomendaria')]]);
    }

    public function crear()
    {
        return view('encuestas.form');
    }

    /** Registro manual (encuesta recibida por correo o en papel), con el escaneo adjunto. */
    public function guardar(Request $r)
    {
        $d = $r->validate($this->reglas() + ['fecha' => 'required|date', 'adjuntos' => 'nullable|array', 'adjuntos.*' => Archivos::REGLA]);
        $e = Encuesta::create(collect($d)->except('adjuntos')->all() + ['origen' => 'manual', 'user_id' => $r->user()->id]);
        Archivos::adjuntar($e, $r->file('adjuntos'), $r->user()->id);

        return redirect("/encuestas/{$e->id}")->with('ok', 'Encuesta registrada.');
    }

    public function mostrar(Encuesta $encuesta)
    {
        return view('encuestas.show', ['e' => $encuesta->load('adjuntos')]);
    }

    // --- Formulario público que el cliente llena desde un enlace ---
    public function publico()
    {
        return view('encuestas.publico');
    }

    public function enviarPublico(Request $r)
    {
        if ($r->filled('sitio_web')) { // campo trampa para bots
            return redirect('/encuesta/gracias');
        }
        $d = $r->validate($this->reglas());
        Encuesta::create($d + ['fecha' => now()->toDateString(), 'origen' => 'web']);

        return redirect('/encuesta/gracias');
    }

    public function gracias()
    {
        return view('encuestas.gracias');
    }

    public function adjunto(Adjunto $adjunto)
    {
        abort_unless(Storage::disk('local')->exists($adjunto->ruta), 404);

        return Storage::disk('local')->download($adjunto->ruta, $adjunto->nombre);
    }

    private function reglas(): array
    {
        return [
            'cliente' => 'required|string|max:200', 'contacto' => 'nullable|string|max:200', 'servicio' => 'nullable|string|max:200',
            'calidad' => self::NOTA, 'plazo' => self::NOTA, 'atencion' => self::NOTA, 'recomendaria' => self::NOTA,
            'comentarios' => 'nullable|string|max:3000',
        ];
    }
}
