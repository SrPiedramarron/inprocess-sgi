@extends('layouts.app')
@section('titulo','Nueva capacitación')
@section('contenido')
<h1>Nueva capacitación</h1>
<form method="post" action="/capacitaciones" enctype="multipart/form-data" class="card">
  @csrf
  <label>Tema</label><input name="tema" value="{{ old('tema') }}" required>
  <div class="grid">
    <div><label>Área</label><select name="area">@foreach(config('quantum.areas') as $k => $n)<option value="{{ $k }}" @selected(old('area') === $k)>{{ $n }}</option>@endforeach</select></div>
    <div><label>Fecha</label><input type="date" name="fecha" value="{{ old('fecha', now()->toDateString()) }}" required></div>
    <div><label>Horas</label><input type="number" step="0.5" min="0" name="horas" value="{{ old('horas') }}"></div>
    <div><label>Instructor</label><input name="instructor" value="{{ old('instructor') }}"></div>
  </div>
  <label>Contenido / observaciones</label><textarea name="descripcion" rows="3">{{ old('descripcion') }}</textarea>
  <label>Material (varios archivos)</label><input type="file" name="material[]" multiple>
  <h2 style="margin-top:18px">Asistentes (firman su asistencia virtualmente)</h2>
  <div class="checks">@foreach($usuarios as $x)<label><input type="checkbox" name="asistentes[]" value="{{ $x->id }}" @checked(in_array($x->id, old('asistentes', [])))> {{ $x->name }}</label>@endforeach</div>
  <p><button class="btn">Registrar</button> <a href="/capacitaciones" style="margin-left:12px">Cancelar</a></p>
</form>
@endsection
