@extends('layouts.app')
@section('titulo', $matriz ? 'Matrices' : 'Documentos')
@section('contenido')
@php($base = $matriz ? '/matrices' : '/documentos')
<h1>{{ $matriz ? 'Matrices' : 'Documentos del sistema de gestión' }}</h1>
<div class="chips">
  <a href="{{ $base }}" class="{{ ! $area ? 'on' : '' }}">Todas</a>
  @foreach(config('quantum.areas') as $k => $n)
    @continue(! $matriz && $k === 'general' && ! ($conteo['general'] ?? 0))
    <a href="{{ $base }}?area={{ $k }}" class="{{ $area === $k ? 'on' : '' }}">{{ $n }} ({{ $conteo[$k] ?? 0 }})</a>
  @endforeach
</div>
<form method="get" style="display:flex;gap:8px;margin-bottom:14px">
  @if($area)<input type="hidden" name="area" value="{{ $area }}">@endif
  <input name="q" value="{{ $busqueda }}" placeholder="Buscar por código o título" style="max-width:320px">
  <button class="btn sec">Buscar</button>
  @if(auth()->user()->gestiona())<a class="btn" style="margin-left:auto" href="/documentos/nuevo?{{ $matriz ? 'matriz=1&' : '' }}area={{ $area }}">+ {{ $matriz ? 'Nueva matriz' : 'Nuevo documento' }}</a>@endif
</form>
<div class="card tabla">
  <table>
    <tr><th>Código</th><th>Título</th><th>Área</th>@unless($matriz)<th>Tipo</th>@endunless<th>Versión</th><th>Vigente desde</th><th></th></tr>
    @forelse($docs as $d)
    <tr>
      <td>{{ $d->codigo }}</td>
      <td><a href="/documentos/{{ $d->id }}">{{ $d->titulo }}</a>@unless($d->vigente) <span class="badge" data-estado="registrada">Obsoleto</span>@endunless</td>
      <td>{{ config('quantum.areas.'.$d->area) }}</td>
      @unless($matriz)<td>{{ config('quantum.tipos_documento.'.$d->tipo) ?? $d->tipo }}</td>@endunless
      <td>{{ $d->actual?->version }}</td>
      <td>{{ $d->actual?->fecha_vigencia->format('d/m/Y') }}</td>
      <td>@if($d->actual)<a href="/documentos/version/{{ $d->actual->id }}/descargar">Descargar</a>@endif</td>
    </tr>
    @empty
    <tr><td colspan="7" class="mut">No hay {{ $matriz ? 'matrices' : 'documentos' }} para este filtro.</td></tr>
    @endforelse
  </table>
</div>
@endsection
