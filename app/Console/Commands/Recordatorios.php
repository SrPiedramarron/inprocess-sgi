<?php

namespace App\Console\Commands;

use App\Models\Caso;
use App\Models\Firma;
use App\Models\Objetivo;
use App\Services\Avisos;
use Illuminate\Console\Command;

/** Aviso diario: mediciones de objetivos vencidas, casos con plazo vencido y firmas pendientes. */
class Recordatorios extends Command
{
    protected $signature = 'sgi:recordatorios';

    protected $description = 'Envía los recordatorios diarios del sistema de gestión';

    public function handle(): int
    {
        // Objetivos: periodos terminados sin medición, al responsable
        Objetivo::with('responsable', 'mediciones')->where('activo', true)->where('anio', now()->year)->get()
            ->filter(fn ($o) => $o->responsable?->activo && $o->pendientes() > 0)
            ->groupBy('responsable_id')
            ->each(function ($lista) {
                Avisos::enviar([$lista->first()->responsable], 'Mediciones de objetivos pendientes', [
                    'titulo' => 'Tienes mediciones pendientes',
                    'intro' => 'Estos objetivos tienen periodos terminados sin registrar su resultado.',
                    'detalles' => $lista->mapWithKeys(fn ($o) => [$o->nombre => collect($o->periodos())->where('estado', 'pendiente')->pluck('etiqueta')->join(', ')])->all(),
                    'boton' => ['texto' => 'Registrar mediciones', 'url' => url('/objetivos')],
                ]);
            });

        // Casos vencidos, al responsable
        Caso::with('responsable')->where('estado', '!=', 'cerrado')->whereNotNull('fecha_limite')->whereDate('fecha_limite', '<', today())->get()
            ->filter(fn ($c) => $c->responsable?->activo)->groupBy('responsable_id')
            ->each(function ($lista) {
                Avisos::enviar([$lista->first()->responsable], 'Casos con plazo vencido', [
                    'titulo' => 'Tienes casos vencidos',
                    'intro' => 'El plazo de estos trabajos no conformes o quejas ya venció.',
                    'detalles' => $lista->mapWithKeys(fn ($c) => ["{$c->codigo} · {$c->titulo}" => 'Venció el '.$c->fecha_limite->format('d/m/Y')])->all(),
                    'boton' => ['texto' => 'Ver casos', 'url' => url('/tnc')],
                ]);
            });

        // Firmas con más de 3 días sin firmar
        $viejas = Firma::with('firmantes')->where('estado', 'pendiente')->where('created_at', '<', now()->subDays(3))->get();
        $viejas->flatMap(fn ($f) => $f->firmantes->whereNull('firmado_en')->map(fn ($x) => [$x->usuario, $f]))
            ->filter(fn ($p) => $p[0]?->activo)->groupBy(fn ($p) => $p[0]->id)
            ->each(function ($pares) {
                Avisos::enviar([$pares->first()[0]], 'Firmas pendientes', [
                    'titulo' => 'Tienes firmas pendientes',
                    'intro' => 'Estos documentos esperan tu firma hace más de 3 días.',
                    'detalles' => $pares->mapWithKeys(fn ($p) => [$p[1]->titulo => 'Solicitado el '.$p[1]->created_at->format('d/m/Y')])->all(),
                    'boton' => ['texto' => 'Firmar', 'url' => url('/firmas')],
                ]);
            });

        return self::SUCCESS;
    }
}
