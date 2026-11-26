<?php

namespace App\Http\Controllers;

use App\Models\Capacitacion;
use App\Models\User;
use App\Services\Archivos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/** Capacitaciones: el registro de asistencia se firma virtualmente por cada asistente. */
class CapacitacionController extends Controller
{
    public function index()
    {
        return view('capacitaciones.index', ['caps' => Capacitacion::with('firma.firmantes')->orderByDesc('fecha')->get()]);
    }

    public function crear()
    {
        return view('capacitaciones.form', ['usuarios' => User::where('activo', true)->orderBy('name')->get()]);
    }

    public function guardar(Request $r)
    {
        $d = $r->validate([
            'tema' => 'required|string|max:200',
            'area' => ['required', Rule::in(array_keys(config('quantum.areas')))],
            'fecha' => 'required|date',
            'horas' => 'nullable|numeric|min:0|max:99',
            'instructor' => 'nullable|string|max:150',
            'descripcion' => 'nullable|string|max:3000',
            'asistentes' => 'nullable|array',
            'asistentes.*' => 'integer|exists:users,id',
            'material' => 'nullable|array',
            'material.*' => Archivos::REGLA,
        ]);
        $cap = DB::transaction(fn () => Capacitacion::create(collect($d)->only(['tema', 'area', 'fecha', 'horas', 'instructor', 'descripcion'])->all() + ['user_id' => $r->user()->id]));
        Archivos::adjuntar($cap, $r->file('material'), $r->user()->id);
        if (! empty($d['asistentes'])) {
            $f = FirmaController::crearSolicitud('asistencia', "Asistencia: {$cap->tema} ({$cap->fecha->format('d/m/Y')})", trim("Capacitación dictada por ".($cap->instructor ?: 'n/d').'. Al firmar confirmas tu asistencia.'), null, $d['asistentes'], $r->user());
            $cap->update(['firma_id' => $f->id]);
        }

        return redirect("/capacitaciones/{$cap->id}")->with('ok', 'Capacitación registrada.');
    }

    public function mostrar(Capacitacion $capacitacion)
    {
        return view('capacitaciones.show', ['c' => $capacitacion->load('firma.firmantes', 'adjuntos')]);
    }
}
