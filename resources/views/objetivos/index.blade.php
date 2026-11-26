@extends('layouts.app')
@section('titulo','Objetivos')
@section('contenido')
<h1>Objetivos {{ $anio }}</h1>
<div class="chips">
  <a href="/objetivos?anio={{ $anio }}" class="{{ ! $area ? 'on' : '' }}">Todas las áreas</a>
  @foreach(config('quantum.areas') as $k => $n)<a href="/objetivos?anio={{ $anio }}&area={{ $k }}" class="{{ $area === $k ? 'on' : '' }}">{{ $n }}</a>@endforeach
</div>
<p>
  <a class="chips" href="/objetivos?anio={{ $anio - 1 }}">← {{ $anio - 1 }}</a> <a href="/objetivos?anio={{ $anio + 1 }}">{{ $anio + 1 }} →</a>
  @if(auth()->user()->gestiona())<a class="btn" style="margin-left:16px" href="/objetivos/nuevo">+ Nuevo objetivo</a>@endif
</p>
<div class="card tabla">
  <table>
    <tr><th>Área</th><th>Objetivo</th><th>Meta</th><th>Frecuencia</th><th>Responsable</th><th>Seguimiento</th></tr>
    @forelse($objetivos as $o)
    @php($per = $o->periodos())
    <tr>
      <td>{{ config('quantum.areas.'.$o->area) }}</td>
      <td><a href="/objetivos/{{ $o->id }}">{{ $o->nombre }}</a>@unless($o->activo) <span class="badge" data-estado="registrada">Inactivo</span>@endunless</td>
      <td>{{ $o->sentido === 'mayor' ? '≥' : '≤' }} {{ rtrim(rtrim(number_format($o->meta, 2, '.', ''), '0'), '.') }} {{ $o->unidad }}</td>
      <td>{{ config('quantum.frecuencias.'.$o->frecuencia) }}</td>
      <td>{{ $o->responsable?->name }}</td>
      <td>@foreach($per as $p)<span class="badge" data-estado="{{ $p['estado'] }}" title="{{ $p['etiqueta'] }}">{{ $p['etiqueta'] }}{{ $p['medicion'] ? ': '.(float) $p['medicion']->valor : ($p['estado'] === 'pendiente' ? ': falta' : '') }}</span> @endforeach</td>
    </tr>
    @empty
    <tr><td colspan="6" class="mut">No hay objetivos para {{ $anio }}.</td></tr>
    @endforelse
  </table>
</div>
@endsection
