<?php

namespace App\Http\Controllers;

use App\Models\Caso;
use App\Models\Documento;
use App\Models\Encuesta;
use App\Models\Firma;
use App\Models\Objetivo;
use Illuminate\Http\Request;

class InicioController extends Controller
{
    public function index(Request $r)
    {
        $u = $r->user();
        $misFirmas = Firma::whereHas('firmantes', fn ($q) => $q->where('user_id', $u->id)->whereNull('firmado_en'))->count();
        $objetivos = Objetivo::with('mediciones')->where('activo', true)->where('anio', now()->year)->get();
        $propios = $u->gestiona() ? $objetivos : $objetivos->where('responsable_id', $u->id);
        $casos = Caso::where('estado', '!=', 'cerrado')->get();

        return view('inicio', [
            'misFirmas' => $misFirmas,
            'objPendientes' => $propios->sum(fn ($o) => $o->pendientes()),
            'objIncumplidos' => $objetivos->filter(fn ($o) => collect($o->periodos())->contains('estado', 'no_cumple'))->count(),
            'tnc' => $casos->where('tipo', 'tnc'), 'quejas' => $casos->where('tipo', 'queja'),
            'encuestaProm' => ($p = Encuesta::whereYear('fecha', now()->year)->get()->map->promedio()->filter())->isEmpty() ? null : round($p->avg(), 1),
            'recientes' => Documento::with('actual')->where('vigente', true)->latest('updated_at')->limit(8)->get(),
        ]);
    }
}
