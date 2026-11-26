@extends('layouts.app')
@section('titulo','Solicitar firmas')
@section('contenido')
<h1>Solicitar firmas</h1>
<form method="post" action="/firmas" enctype="multipart/form-data" class="card">
  @csrf
  <div class="grid">
    <div><label>Tipo</label><select name="tipo">@foreach(config('quantum.tipos_firma') as $k => $n)@continue($k === 'asistencia')<option value="{{ $k }}" @selected(old('tipo') === $k)>{{ $n }}</option>@endforeach</select></div>
    <div><label>Archivo a firmar (opcional)</label><input type="file" name="archivo"></div>
  </div>
  <label>Título</label><input name="titulo" value="{{ old('titulo') }}" required placeholder="Compromiso de confidencialidad 2026">
  <label>Detalle / texto que se firma</label><textarea name="descripcion" rows="4">{{ old('descripcion') }}</textarea>
  <h2 style="margin-top:18px">Firmantes</h2>
  <div class="checks">
    @foreach($usuarios as $x)<label><input type="checkbox" name="firmantes[]" value="{{ $x->id }}" @checked(in_array($x->id, old('firmantes', [])))> {{ $x->name }}</label>@endforeach
  </div>
  <p class="mut" style="font-size:12px">Cada firmante confirma con su contraseña. Queda registrada la fecha, la IP y un sello de integridad del contenido.</p>
  <p><button class="btn">Enviar a firmar</button> <a href="/firmas" style="margin-left:12px">Cancelar</a></p>
</form>
@endsection
