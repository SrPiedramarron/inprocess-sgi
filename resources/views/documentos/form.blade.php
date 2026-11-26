@extends('layouts.app')
@section('titulo', $d->es_matriz ? 'Nueva matriz' : 'Nuevo documento')
@section('contenido')
<h1>{{ $d->es_matriz ? 'Nueva matriz' : 'Nuevo documento' }}</h1>
<form method="post" action="/documentos" enctype="multipart/form-data" class="card">
  @csrf
  <input type="hidden" name="es_matriz" value="{{ $d->es_matriz ? 1 : 0 }}">
  <div class="grid">
    <div><label>Área</label><select name="area">@foreach(config('quantum.areas') as $k => $n)<option value="{{ $k }}" @selected(old('area', $d->area) === $k)>{{ $n }}</option>@endforeach</select></div>
    @unless($d->es_matriz)
    <div><label>Tipo</label><select name="tipo">@foreach(config('quantum.tipos_documento') as $k => $n)<option value="{{ $k }}" @selected(old('tipo') === $k)>{{ $n }}</option>@endforeach</select></div>
    @endunless
    <div><label>Código (opcional)</label><input name="codigo" value="{{ old('codigo') }}" placeholder="PRO-LAB-01"></div>
  </div>
  <label>Título</label><input name="titulo" value="{{ old('titulo') }}" required>
  <label>Descripción (opcional)</label><textarea name="descripcion" rows="2">{{ old('descripcion') }}</textarea>
  <div class="grid">
    <div><label>Versión</label><input name="version" value="{{ old('version', '1') }}" required></div>
    <div><label>Vigente desde</label><input type="date" name="fecha_vigencia" value="{{ old('fecha_vigencia', now()->toDateString()) }}" required></div>
    <div><label>Archivo (PDF, Word, Excel…)</label><input type="file" name="archivo" required></div>
  </div>
  <label style="color:inherit;font-size:14px;margin-top:14px"><input type="checkbox" name="notificar" value="1" checked> Avisar por correo al área</label>
  <p><button class="btn">Publicar</button> <a href="{{ $d->es_matriz ? '/matrices' : '/documentos' }}" style="margin-left:12px">Cancelar</a></p>
</form>
@endsection
