@extends('layouts.app')
@php($tnc = $tipo === 'tnc')
@php($base = $tnc ? '/tnc' : '/quejas')
@section('titulo', $tnc ? 'Trabajos no conformes' : 'Quejas')
@section('contenido')
<h1>{{ $tnc ? 'Trabajos no conformes' : 'Quejas de clientes' }}</h1>
<div class="chips">
  <a href="{{ $base }}" class="{{ ! $estado ? 'on' : '' }}">Todos</a>
  @foreach(config('quantum.estados_caso') as $k => $n)<a href="{{ $base }}?estado={{ $k }}" class="{{ $estado === $k ? 'on' : '' }}">{{ $n }}</a>@endforeach
</div>
@if(auth()->user()->escribe())<p><a class="btn" href="{{ $base }}/nuevo">+ Registrar {{ $tnc ? 'trabajo no conforme' : 'queja' }}</a></p>@endif
<div class="card tabla">
  <table>
    <tr><th>Código</th><th>Fecha</th><th>Asunto</th>@unless($tnc)<th>Cliente</th>@endunless<th>Área</th><th>Responsable</th><th>Plazo</th><th>Estado</th></tr>
    @forelse($casos as $c)
    <tr>
      <td><a href="{{ $base }}/{{ $c->id }}">{{ $c->codigo }}</a></td>
      <td>{{ $c->fecha->format('d/m/Y') }}</td>
      <td>{{ $c->titulo }}</td>
      @unless($tnc)<td>{{ $c->cliente }}</td>@endunless
      <td>{{ config('quantum.areas.'.$c->area) }}</td>
      <td>{{ $c->responsable?->name }}</td>
      <td>{{ $c->fecha_limite?->format('d/m/Y') }}@if($c->vencido()) <span class="badge" data-estado="vencido">Vencido</span>@endif</td>
      <td><span class="badge" data-estado="{{ $c->estado }}">{{ config('quantum.estados_caso.'.$c->estado) }}</span></td>
    </tr>
    @empty
    <tr><td colspan="8" class="mut">No hay registros.</td></tr>
    @endforelse
  </table>
</div>
@endsection
