@extends('layouts.app')
@section('titulo','Registrar encuesta')
@section('contenido')
<h1>Registrar encuesta recibida</h1>
<form method="post" action="/encuestas" enctype="multipart/form-data" class="card">
  @csrf
  <label>Fecha</label><input type="date" name="fecha" value="{{ old('fecha', now()->toDateString()) }}" required style="max-width:200px">
  @include('encuestas._campos')
  <label>Encuesta original (escaneo, foto o PDF)</label><input type="file" name="adjuntos[]" multiple>
  <p><button class="btn">Registrar</button> <a href="/encuestas" style="margin-left:12px">Cancelar</a></p>
</form>
@endsection
