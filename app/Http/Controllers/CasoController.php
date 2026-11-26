<?php

namespace App\Http\Controllers;

use App\Models\Caso;
use App\Models\User;
use App\Services\Archivos;
use App\Services\Avisos;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Trabajos no conformes (/tnc) y quejas (/quejas): mismo ciclo de registro, tratamiento y cierre. */
class CasoController extends Controller
{
    private function tipo(Request $r): string
    {
        return $r->is('quejas*') ? 'queja' : 'tnc';
    }

    public function index(Request $r)
    {
        $q = Caso::with('responsable')->where('tipo', $this->tipo($r))->orderByRaw("case estado when 'cerrado' then 1 else 0 end")->orderByDesc('fecha')->orderByDesc('id');
        if ($e = $r->query('estado')) {
            $q->where('estado', $e);
        }

        return view('casos.index', ['casos' => $q->get(), 'tipo' => $this->tipo($r), 'estado' => $e]);
    }

    public function crear(Request $r)
    {
        return view('casos.form', ['tipo' => $this->tipo($r), 'usuarios' => User::where('activo', true)->orderBy('name')->get()]);
    }

    public function guardar(Request $r)
    {
        $tipo = $this->tipo($r);
        $d = $r->validate([
            'fecha' => 'required|date',
            'area' => ['nullable', Rule::in(array_keys(config('quantum.areas')))],
            'titulo' => 'required|string|max:200',
            'descripcion' => 'required|string|max:4000',
            'cliente' => $tipo === 'queja' ? 'required|string|max:200' : 'nullable|string|max:200',
            'contacto' => 'nullable|string|max:200',
            'detectado_por' => 'nullable|string|max:150',
            'contencion' => 'nullable|string|max:3000',
            'responsable_id' => 'nullable|exists:users,id',
            'fecha_limite' => 'nullable|date',
            'adjuntos' => 'nullable|array',
            'adjuntos.*' => Archivos::REGLA,
        ]);
        $caso = Caso::create(collect($d)->except('adjuntos')->all() + ['tipo' => $tipo, 'codigo' => Caso::siguienteCodigo($tipo), 'user_id' => $r->user()->id]);
        Archivos::adjuntar($caso, $r->file('adjuntos'), $r->user()->id);
        $caso->seguimientos()->create(['user_id' => $r->user()->id, 'texto' => 'Registrado.', 'estado' => 'abierto']);
        Avisos::casoNuevo($caso->load('responsable'));

        return redirect($this->base($tipo)."/{$caso->id}")->with('ok', "Registrado como {$caso->codigo}.");
    }

    public function mostrar(Caso $caso)
    {
        return view('casos.show', ['c' => $caso->load('seguimientos', 'adjuntos', 'responsable'), 'tipo' => $caso->tipo, 'usuarios' => User::where('activo', true)->orderBy('name')->get()]);
    }

    /** Tratamiento: contención, causa, acción, responsable, plazo, respuesta y estado. */
    public function tratar(Request $r, Caso $caso)
    {
        $d = $r->validate([
            'contencion' => 'nullable|string|max:3000',
            'causa' => 'nullable|string|max:3000',
            'accion' => 'nullable|string|max:3000',
            'respuesta' => 'nullable|string|max:3000',
            'responsable_id' => 'nullable|exists:users,id',
            'fecha_limite' => 'nullable|date',
            'estado' => ['required', Rule::in(array_keys(config('quantum.estados_caso')))],
        ]);
        if ($d['estado'] === 'cerrado' && $caso->tipo === 'queja' && empty($d['respuesta'])) {
            return back()->withInput()->withErrors(['respuesta' => 'Para cerrar una queja registra la respuesta dada al cliente.']);
        }
        $cambio = $d['estado'] !== $caso->estado;
        $caso->fill($d);
        $caso->fecha_cierre = $d['estado'] === 'cerrado' ? ($caso->fecha_cierre ?? now()->toDateString()) : null;
        $caso->save();
        $caso->seguimientos()->create(['user_id' => $r->user()->id, 'texto' => $cambio ? 'Cambió el estado a '.config("quantum.estados_caso.{$d['estado']}").'.' : 'Actualizó el tratamiento.', 'estado' => $d['estado']]);

        return back()->with('ok', 'Tratamiento guardado.');
    }

    public function seguimiento(Request $r, Caso $caso)
    {
        $d = $r->validate(['texto' => 'required|string|max:3000', 'adjuntos' => 'nullable|array', 'adjuntos.*' => Archivos::REGLA]);
        $caso->seguimientos()->create(['user_id' => $r->user()->id, 'texto' => $d['texto']]);
        Archivos::adjuntar($caso, $r->file('adjuntos'), $r->user()->id);

        return back()->with('ok', 'Seguimiento agregado.');
    }

    private function base(string $tipo): string
    {
        return $tipo === 'tnc' ? '/tnc' : '/quejas';
    }
}
