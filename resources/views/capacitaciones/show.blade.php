@extends('layouts.app')
@section('titulo', $c->tema)
@section('contenido')
<h1>{{ $c->tema }}</h1>
<div class="card">
  <div class="grid">
    <div><span class="mut">Fecha</span><br>{{ $c->fecha->format('d/m/Y') }}</div>
    <div><span class="mut">Área</span><br>{{ config('quantum.areas.'.$c->area) }}</div>
    <div><span class="mut">Instructor</span><br>{{ $c->instructor ?: '—' }}</div>
    <div><span class="mut">Horas</span><br>{{ $c->horas ?: '—' }}</div>
  </div>
  @if($c->descripcion)<p style="white-space:pre-line">{{ $c->descripcion }}</p>@endif
  @foreach($c->adjuntos as $a)<p style="margin:4px 0"><a href="/archivos/{{ $a->id }}">{{ $a->nombre }}</a> <span class="mut">({{ App\Services\Archivos::tamano($a->tamano) }})</span></p>@endforeach
</div>
<div class="card tabla">
  <h2>Registro de asistencia</h2>
  @if($c->firma)
  <table>
    <tr><th>Asistente</th><th>Estado</th><th>Firmó</th></tr>
    @foreach($c->firma->firmantes as $x)
    <tr><td>{{ $x->usuario?->name }}</td><td><span class="badge" data-estado="{{ $x->firmado_en ? 'completa' : 'pendiente' }}">{{ $x->firmado_en ? 'Asistió' : 'Pendiente' }}</span></td><td>{{ $x->firmado_en?->format('d/m/Y H:i') }}</td></tr>
    @endforeach
  </table>
  <p><a href="/firmas/{{ $c->firma->id }}">Abrir solicitud de firma</a> · <a href="/firmas/{{ $c->firma->id }}/constancia" target="_blank">Constancia PDF</a></p>
  @else<p class="mut">Esta capacitación no tiene asistentes registrados.</p>@endif
</div>
@endsection
