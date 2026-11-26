@extends('layouts.app')
@php($tnc = $tipo === 'tnc')
@php($base = $tnc ? '/tnc' : '/quejas')
@section('titulo', $c->codigo)
@section('contenido')
@php($e = auth()->user()->escribe())
<h1>{{ $c->codigo }} · {{ $c->titulo }} <span class="badge" data-estado="{{ $c->estado }}">{{ config('quantum.estados_caso.'.$c->estado) }}</span></h1>
<div class="card">
  <div class="grid">
    <div><span class="mut">Fecha</span><br>{{ $c->fecha->format('d/m/Y') }}</div>
    <div><span class="mut">Área</span><br>{{ config('quantum.areas.'.$c->area) ?: '—' }}</div>
    @if($tnc)<div><span class="mut">Detectado por</span><br>{{ $c->detectado_por ?: '—' }}</div>
    @else<div><span class="mut">Cliente</span><br>{{ $c->cliente }}</div><div><span class="mut">Contacto</span><br>{{ $c->contacto ?: '—' }}</div>@endif
    <div><span class="mut">Plazo</span><br>{{ $c->fecha_limite?->format('d/m/Y') ?: '—' }}@if($c->vencido()) <span class="badge" data-estado="vencido">Vencido</span>@endif</div>
    <div><span class="mut">Cierre</span><br>{{ $c->fecha_cierre?->format('d/m/Y') ?: '—' }}</div>
  </div>
  <p style="white-space:pre-line">{{ $c->descripcion }}</p>
  @foreach($c->adjuntos as $a)<p style="margin:4px 0"><a href="/archivos/{{ $a->id }}">{{ $a->nombre }}</a> <span class="mut">({{ App\Services\Archivos::tamano($a->tamano) }})</span></p>@endforeach
</div>

<form method="post" action="{{ $base }}/{{ $c->id }}/tratar" class="card">
  @csrf
  <h2>Tratamiento</h2>
  <fieldset @disabled(! $e) style="border:0;padding:0;margin:0">
  @if($tnc)<label>Acción inmediata / contención</label><textarea name="contencion" rows="2">{{ old('contencion', $c->contencion) }}</textarea>@endif
  <label>Análisis de causa</label><textarea name="causa" rows="2">{{ old('causa', $c->causa) }}</textarea>
  <label>Acción correctiva / de tratamiento</label><textarea name="accion" rows="2">{{ old('accion', $c->accion) }}</textarea>
  @unless($tnc)<label>Respuesta dada al cliente</label><textarea name="respuesta" rows="2">{{ old('respuesta', $c->respuesta) }}</textarea>@endunless
  <div class="grid">
    <div><label>Responsable</label><select name="responsable_id"><option value="">—</option>@foreach($usuarios as $x)<option value="{{ $x->id }}" @selected(old('responsable_id', $c->responsable_id) == $x->id)>{{ $x->name }}</option>@endforeach</select></div>
    <div><label>Fecha límite</label><input type="date" name="fecha_limite" value="{{ old('fecha_limite', $c->fecha_limite?->toDateString()) }}"></div>
    <div><label>Estado</label><select name="estado">@foreach(config('quantum.estados_caso') as $k => $n)<option value="{{ $k }}" @selected(old('estado', $c->estado) === $k)>{{ $n }}</option>@endforeach</select></div>
  </div>
  @if($e)<p><button class="btn">Guardar tratamiento</button></p>@endif
  </fieldset>
</form>

<div class="card">
  <h2>Seguimiento</h2>
  @foreach($c->seguimientos as $s)
  <div class="hist"><strong>{{ $s->usuario?->name }}</strong> <span class="mut">· {{ $s->created_at->format('d/m/Y H:i') }}</span><br><span style="white-space:pre-line">{{ $s->texto }}</span></div>
  @endforeach
  @if($e)
  <form method="post" action="{{ $base }}/{{ $c->id }}/seguimiento" enctype="multipart/form-data">
    @csrf
    <label>Agregar un avance o nota</label><textarea name="texto" rows="2" required></textarea>
    <label>Adjuntar evidencias</label><input type="file" name="adjuntos[]" multiple>
    <p><button class="btn sec">Agregar</button></p>
  </form>
  @endif
</div>
@endsection
