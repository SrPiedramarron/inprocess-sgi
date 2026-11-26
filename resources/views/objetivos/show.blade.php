@extends('layouts.app')
@section('titulo', $o->nombre)
@section('contenido')
@php($per = $o->periodos())
<h1>{{ $o->nombre }}</h1>
<div class="card">
  <div class="grid">
    <div><span class="mut">Área</span><br>{{ config('quantum.areas.'.$o->area) }}</div>
    <div><span class="mut">Meta</span><br>{{ $o->sentido === 'mayor' ? '≥' : '≤' }} {{ rtrim(rtrim(number_format($o->meta, 2, '.', ''), '0'), '.') }} {{ $o->unidad }}</div>
    <div><span class="mut">Frecuencia</span><br>{{ config('quantum.frecuencias.'.$o->frecuencia) }}</div>
    <div><span class="mut">Responsable</span><br>{{ $o->responsable?->name ?: '—' }}</div>
  </div>
  @if($o->indicador)<p><span class="mut">Indicador:</span> {{ $o->indicador }}</p>@endif
  @if($o->descripcion)<p>{{ $o->descripcion }}</p>@endif
  @if(auth()->user()->gestiona())<a href="/objetivos/{{ $o->id }}/editar">Editar objetivo</a>@endif
</div>
<div class="card tabla">
  <h2>Seguimiento por periodo</h2>
  <table>
    <tr><th>Periodo</th><th>Estado</th><th>Resultado</th><th>Observación</th><th>Registró</th>@if($puede)<th></th>@endif</tr>
    @foreach($per as $p)
    <tr>
      <td>{{ $p['etiqueta'] }}</td>
      <td><span class="badge" data-estado="{{ $p['estado'] }}">{{ ['cumple' => 'Cumple', 'no_cumple' => 'No cumple', 'pendiente' => 'Falta medir', 'en_curso' => 'En curso'][$p['estado']] }}</span></td>
      @if($puede)
      <td><input form="m{{ $loop->index }}" type="number" step="0.01" name="valor" value="{{ $p['medicion']?->valor }}" required style="max-width:110px"></td>
      <td><input form="m{{ $loop->index }}" name="observacion" value="{{ $p['medicion']?->observacion }}"></td>
      <td>{{ $p['medicion']?->usuario?->name }}</td>
      <td><button form="m{{ $loop->index }}" class="btn sec" style="padding:4px 10px;font-size:12px">Guardar</button></td>
      @else
      <td>{{ $p['medicion'] ? rtrim(rtrim(number_format($p['medicion']->valor, 2, '.', ''), '0'), '.') : '' }}</td><td>{{ $p['medicion']?->observacion }}</td><td>{{ $p['medicion']?->usuario?->name }}</td>
      @endif
    </tr>
    @endforeach
  </table>
  @if($puede)
    @foreach($per as $p)<form id="m{{ $loop->index }}" method="post" action="/objetivos/{{ $o->id }}/medir">@csrf<input type="hidden" name="periodo" value="{{ $p['clave'] }}"></form>@endforeach
  @endif
</div>
@endsection
