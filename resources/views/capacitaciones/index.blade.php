@extends('layouts.app')
@section('titulo','Capacitaciones')
@section('contenido')
<h1>Capacitaciones</h1>
@if(auth()->user()->gestiona())<p><a class="btn" href="/capacitaciones/nueva">+ Nueva capacitación</a></p>@endif
<div class="card tabla">
  <table>
    <tr><th>Fecha</th><th>Tema</th><th>Área</th><th>Instructor</th><th>Horas</th><th>Asistencia firmada</th></tr>
    @forelse($caps as $c)
    <tr>
      <td>{{ $c->fecha->format('d/m/Y') }}</td>
      <td><a href="/capacitaciones/{{ $c->id }}">{{ $c->tema }}</a></td>
      <td>{{ config('quantum.areas.'.$c->area) }}</td>
      <td>{{ $c->instructor }}</td>
      <td>{{ $c->horas }}</td>
      <td>@if($c->firma){{ $c->firma->firmantes->whereNotNull('firmado_en')->count() }} / {{ $c->firma->firmantes->count() }}@endif</td>
    </tr>
    @empty
    <tr><td colspan="6" class="mut">Aún no hay capacitaciones.</td></tr>
    @endforelse
  </table>
</div>
@endsection
