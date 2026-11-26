@extends('layouts.app')
@section('titulo', $d->titulo)
@section('contenido')
@php($g = auth()->user()->gestiona())
<h1>{{ trim($d->codigo.' '.$d->titulo) }} @unless($d->vigente)<span class="badge" data-estado="registrada">Obsoleto</span>@endunless</h1>
<div class="card">
  <div class="grid">
    <div><span class="mut">Área</span><br>{{ config('quantum.areas.'.$d->area) }}</div>
    <div><span class="mut">Tipo</span><br>{{ $d->es_matriz ? 'Matriz' : (config('quantum.tipos_documento.'.$d->tipo) ?? $d->tipo) }}</div>
    <div><span class="mut">Versión vigente</span><br>{{ $versiones->first()?->version }}</div>
    <div><span class="mut">Vigente desde</span><br>{{ $versiones->first()?->fecha_vigencia->format('d/m/Y') }}</div>
  </div>
  @if($d->descripcion)<p>{{ $d->descripcion }}</p>@endif
  @if($v = $versiones->first())<p><a class="btn" href="/documentos/version/{{ $v->id }}/descargar">Descargar {{ $v->archivo_nombre }}</a></p>@endif
</div>

<div class="card tabla">
  <h2>Historial de versiones</h2>
  <table>
    <tr><th>Versión</th><th>Vigente desde</th><th>Qué cambió</th><th>Publicó</th><th>Archivo</th></tr>
    @foreach($versiones as $v)
    <tr><td>{{ $v->version }}@if($loop->first) <span class="badge" data-estado="certificada">Vigente</span>@endif</td><td>{{ $v->fecha_vigencia->format('d/m/Y') }}</td><td>{{ $v->cambios ?: 'Versión inicial' }}</td><td>{{ $v->autor?->name }}</td><td><a href="/documentos/version/{{ $v->id }}/descargar">{{ $v->archivo_nombre }}</a> <span class="mut">({{ App\Services\Archivos::tamano($v->archivo_tamano) }})</span></td></tr>
    @endforeach
  </table>
</div>

@if($g)
<form method="post" action="/documentos/{{ $d->id }}/version" enctype="multipart/form-data" class="card">
  @csrf
  <h2>Publicar una versión nueva</h2>
  <div class="grid">
    <div><label>Versión</label><input name="version" required placeholder="{{ (int) $versiones->first()?->version + 1 }}"></div>
    <div><label>Vigente desde</label><input type="date" name="fecha_vigencia" value="{{ now()->toDateString() }}" required></div>
    <div><label>Archivo</label><input type="file" name="archivo" required></div>
  </div>
  <label>Qué cambió (va en el correo)</label><textarea name="cambios" rows="2" required></textarea>
  <label style="color:inherit;font-size:14px"><input type="checkbox" name="notificar" value="1" checked> Avisar por correo al área</label>
  <p><button class="btn">Publicar versión</button></p>
</form>

<form method="post" action="/documentos/{{ $d->id }}" class="card">
  @csrf
  <h2>Datos del documento</h2>
  <div class="grid">
    <div><label>Área</label><select name="area">@foreach(config('quantum.areas') as $k => $n)<option value="{{ $k }}" @selected($d->area === $k)>{{ $n }}</option>@endforeach</select></div>
    @unless($d->es_matriz)<div><label>Tipo</label><select name="tipo">@foreach(config('quantum.tipos_documento') as $k => $n)<option value="{{ $k }}" @selected($d->tipo === $k)>{{ $n }}</option>@endforeach</select></div>@endunless
    <div><label>Código</label><input name="codigo" value="{{ $d->codigo }}"></div>
  </div>
  <label>Título</label><input name="titulo" value="{{ $d->titulo }}" required>
  <label>Descripción</label><textarea name="descripcion" rows="2">{{ $d->descripcion }}</textarea>
  <p><button class="btn sec">Guardar datos</button></p>
</form>
<form method="post" action="/documentos/{{ $d->id }}/vigencia" onsubmit="return confirm('¿Cambiar el estado de vigencia?')">@csrf <button class="btn sec">{{ $d->vigente ? 'Marcar como obsoleto' : 'Volver a marcar como vigente' }}</button></form>
@endif
@endsection
