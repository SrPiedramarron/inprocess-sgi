<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use App\Models\DocumentoVersion;
use App\Services\Archivos;
use App\Services\Avisos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/** Documentos del sistema de gestión por área, y matrices (mismo mecanismo, con versiones). */
class DocumentoController extends Controller
{
    public function index(Request $r)
    {
        $matriz = $r->is('matrices*');
        $area = $r->query('area');
        $q = Documento::with('actual')->where('es_matriz', $matriz)->orderBy('area')->orderBy('codigo')->orderBy('titulo');
        if ($area && isset(config('quantum.areas')[$area])) {
            $q->where('area', $area);
        }
        if ($b = trim((string) $r->query('q'))) {
            $q->where(fn ($w) => $w->where('titulo', 'like', "%$b%")->orWhere('codigo', 'like', "%$b%"));
        }
        if (! $r->boolean('obsoletos')) {
            $q->where('vigente', true);
        }
        $conteo = Documento::where('es_matriz', $matriz)->where('vigente', true)->selectRaw('area, count(*) n')->groupBy('area')->pluck('n', 'area');

        return view('documentos.index', ['docs' => $q->get(), 'matriz' => $matriz, 'area' => $area, 'conteo' => $conteo, 'busqueda' => $b]);
    }

    public function crear(Request $r)
    {
        return view('documentos.form', ['d' => new Documento(['es_matriz' => $r->boolean('matriz'), 'area' => $r->query('area') ?: ($r->boolean('matriz') ? 'general' : 'logistica')])]);
    }

    public function guardar(Request $r)
    {
        $d = $r->validate([
            'es_matriz' => 'boolean',
            'area' => ['required', Rule::in(array_keys(config('quantum.areas')))],
            'tipo' => ['nullable', Rule::in(array_keys(config('quantum.tipos_documento')))],
            'codigo' => 'nullable|string|max:60',
            'titulo' => 'required|string|max:200',
            'descripcion' => 'nullable|string|max:2000',
            'version' => 'required|string|max:20',
            'fecha_vigencia' => 'required|date',
            'archivo' => 'required|'.Archivos::REGLA,
            'notificar' => 'boolean',
        ]);
        $matriz = $r->boolean('es_matriz');
        $doc = DB::transaction(function () use ($d, $r, $matriz) {
            $doc = Documento::create(['area' => $d['area'], 'es_matriz' => $matriz, 'tipo' => $matriz ? 'matriz' : ($d['tipo'] ?? 'otro'), 'codigo' => $d['codigo'] ?? null, 'titulo' => $d['titulo'], 'descripcion' => $d['descripcion'] ?? null]);
            $this->nuevaVersion($doc, $d['version'], $d['fecha_vigencia'], null, $r);

            return $doc;
        });
        if ($r->boolean('notificar', true)) {
            Avisos::cambioDocumento($doc, $doc->versiones()->first(), true);
        }

        return redirect("/documentos/{$doc->id}")->with('ok', 'Documento publicado.'.($r->boolean('notificar', true) ? ' Se avisó por correo al área.' : ''));
    }

    public function mostrar(Documento $documento)
    {
        return view('documentos.show', ['d' => $documento, 'versiones' => $documento->versiones()->with('autor')->get()]);
    }

    public function actualizar(Request $r, Documento $documento)
    {
        $d = $r->validate([
            'area' => ['required', Rule::in(array_keys(config('quantum.areas')))],
            'tipo' => ['nullable', Rule::in(array_keys(config('quantum.tipos_documento')))],
            'codigo' => 'nullable|string|max:60',
            'titulo' => 'required|string|max:200',
            'descripcion' => 'nullable|string|max:2000',
        ]);
        $documento->update($d + ['tipo' => $documento->es_matriz ? 'matriz' : ($d['tipo'] ?? $documento->tipo)]);

        return back()->with('ok', 'Datos actualizados.');
    }

    public function vigencia(Documento $documento)
    {
        $documento->update(['vigente' => ! $documento->vigente]);

        return back()->with('ok', $documento->vigente ? 'Documento marcado como vigente.' : 'Documento marcado como obsoleto: ya no aparece en el listado.');
    }

    public function version(Request $r, Documento $documento)
    {
        $d = $r->validate([
            'version' => 'required|string|max:20',
            'fecha_vigencia' => 'required|date',
            'cambios' => 'required|string|max:2000',
            'archivo' => 'required|'.Archivos::REGLA,
            'notificar' => 'boolean',
        ], ['cambios.required' => 'Describe qué cambió; se envía en el aviso por correo.']);
        $v = $this->nuevaVersion($documento, $d['version'], $d['fecha_vigencia'], $d['cambios'], $r);
        $documento->update(['vigente' => true]);
        if ($r->boolean('notificar', true)) {
            Avisos::cambioDocumento($documento, $v, false);
        }

        return back()->with('ok', "Versión {$v->version} publicada.".($r->boolean('notificar', true) ? ' Se avisó por correo al área.' : ''));
    }

    public function descargar(DocumentoVersion $version)
    {
        abort_unless(Storage::disk('local')->exists($version->archivo_ruta), 404);

        return Storage::disk('local')->download($version->archivo_ruta, $version->archivo_nombre);
    }

    private function nuevaVersion(Documento $doc, string $version, string $fecha, ?string $cambios, Request $r): DocumentoVersion
    {
        $a = Archivos::guardar($r->file('archivo'), 'documentos');

        return $doc->versiones()->create([
            'version' => $version, 'fecha_vigencia' => $fecha, 'cambios' => $cambios,
            'archivo_ruta' => $a['ruta'], 'archivo_nombre' => $a['nombre'], 'archivo_hash' => $a['hash'], 'archivo_tamano' => $a['tamano'],
            'user_id' => $r->user()->id,
        ]);
    }
}
