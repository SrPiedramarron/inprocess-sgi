@extends('layouts.app')
@section('titulo','Inicio')
@section('contenido')
<h1>Inicio</h1>
<div class="kpi">
  <a href="/firmas"><b>{{ $misFirmas }}</b><span>Firmas pendientes mías</span></a>
  <a href="/objetivos"><b>{{ $objPendientes }}</b><span>Mediciones de objetivos pendientes</span></a>
  <a href="/objetivos"><b>{{ $objIncumplidos }}</b><span>Objetivos con periodos sin cumplir</span></a>
  <a href="/tnc"><b>{{ $tnc->count() }}</b><span>TNC abiertos</span></a>
  <a href="/quejas"><b>{{ $quejas->count() }}</b><span>Quejas abiertas</span></a>
  <a href="/encuestas"><b>{{ $encuestaProm ?? '—' }}</b><span>Satisfacción de clientes (de 5)</span></a>
</div>
<div class="card tabla">
  <h2>Documentos publicados o actualizados recientemente</h2>
  <table>
    <tr><th>Código</th><th>Documento</th><th>Área</th><th>Versión</th><th>Vigente desde</th></tr>
    @forelse($recientes as $d)
    <tr><td>{{ $d->codigo }}</td><td><a href="/documentos/{{ $d->id }}">{{ $d->titulo }}</a></td><td>{{ config('quantum.areas.'.$d->area) }}</td><td>{{ $d->actual?->version }}</td><td>{{ $d->actual?->fecha_vigencia->format('d/m/Y') }}</td></tr>
    @empty
    <tr><td colspan="5" class="mut">Aún no hay documentos.</td></tr>
    @endforelse
  </table>
</div>
@endsection
