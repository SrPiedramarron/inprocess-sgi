<?php

namespace App\Http\Controllers;

use App\Models\Objetivo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ObjetivoController extends Controller
{
    public function index(Request $r)
    {
        $anio = (int) $r->query('anio', now()->year);
        $q = Objetivo::with('responsable', 'mediciones')->where('anio', $anio)->orderBy('area')->orderBy('nombre');
        if ($a = $r->query('area')) {
            $q->where('area', $a);
        }

        return view('objetivos.index', ['objetivos' => $q->get(), 'anio' => $anio, 'area' => $a]);
    }

    public function crear()
    {
        return view('objetivos.form', ['o' => new Objetivo(['anio' => now()->year, 'sentido' => 'mayor', 'frecuencia' => 'mensual']), 'usuarios' => User::where('activo', true)->orderBy('name')->get()]);
    }

    public function guardar(Request $r)
    {
        $o = Objetivo::create($this->validar($r));

        return redirect("/objetivos/{$o->id}")->with('ok', 'Objetivo creado.');
    }

    public function editar(Objetivo $objetivo)
    {
        return view('objetivos.form', ['o' => $objetivo, 'usuarios' => User::where('activo', true)->orderBy('name')->get()]);
    }

    public function actualizar(Request $r, Objetivo $objetivo)
    {
        $objetivo->update($this->validar($r) + ['activo' => $r->boolean('activo')]);

        return redirect("/objetivos/{$objetivo->id}")->with('ok', 'Objetivo actualizado.');
    }

    public function mostrar(Request $r, Objetivo $objetivo)
    {
        $objetivo->load('responsable', 'mediciones.usuario');

        return view('objetivos.show', ['o' => $objetivo, 'puede' => $this->puede($r, $objetivo)]);
    }

    public function medir(Request $r, Objetivo $objetivo)
    {
        abort_unless($this->puede($r, $objetivo), 403);
        $objetivo->load('mediciones');
        $d = $r->validate([
            'periodo' => ['required', Rule::in(collect($objetivo->periodos())->pluck('clave')->all())],
            'valor' => 'required|numeric',
            'observacion' => 'nullable|string|max:1000',
        ]);
        $objetivo->mediciones()->updateOrCreate(['periodo' => $d['periodo']], ['valor' => $d['valor'], 'observacion' => $d['observacion'] ?? null, 'user_id' => $r->user()->id]);

        return back()->with('ok', 'Medición registrada.');
    }

    private function puede(Request $r, Objetivo $o): bool
    {
        return $r->user()->gestiona() || ($r->user()->escribe() && $o->responsable_id === $r->user()->id);
    }

    private function validar(Request $r): array
    {
        return $r->validate([
            'area' => ['required', Rule::in(array_keys(config('quantum.areas')))],
            'nombre' => 'required|string|max:200',
            'descripcion' => 'nullable|string|max:2000',
            'indicador' => 'nullable|string|max:300',
            'meta' => 'required|numeric',
            'unidad' => 'nullable|string|max:20',
            'sentido' => ['required', Rule::in(['mayor', 'menor'])],
            'frecuencia' => ['required', Rule::in(array_keys(config('quantum.frecuencias')))],
            'anio' => 'required|integer|min:2020|max:2100',
            'responsable_id' => 'nullable|exists:users,id',
        ]);
    }
}
