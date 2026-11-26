@extends('layouts.app')
@php($tnc = $tipo === 'tnc')
@section('titulo', $tnc ? 'Registrar trabajo no conforme' : 'Registrar queja')
@section('contenido')
<h1>{{ $tnc ? 'Registrar trabajo no conforme' : 'Registrar queja' }}</h1>
<form method="post" action="{{ $tnc ? '/tnc' : '/quejas' }}" enctype="multipart/form-data" class="card">
  @csrf
  <div class="grid">
    <div><label>Fecha</label><input type="date" name="fecha" value="{{ old('fecha', now()->toDateString()) }}" required></div>
    <div><label>Área involucrada</label><select name="area"><option value="">—</option>@foreach(config('quantum.areas') as $k => $n)<option value="{{ $k }}" @selected(old('area') === $k)>{{ $n }}</option>@endforeach</select></div>
    @if($tnc)
    <div><label>Detectado por</label><input name="detectado_por" value="{{ old('detectado_por', auth()->user()->name) }}"></div>
    @else
    <div><label>Cliente</label><input name="cliente" value="{{ old('cliente') }}" required></div>
    <div><label>Contacto (persona, correo o teléfono)</label><input name="contacto" value="{{ old('contacto') }}"></div>
    @endif
  </div>
  <label>Asunto</label><input name="titulo" value="{{ old('titulo') }}" required>
  <label>{{ $tnc ? 'Descripción del trabajo no conforme' : 'Detalle de la queja' }}</label><textarea name="descripcion" rows="4" required>{{ old('descripcion') }}</textarea>
  @if($tnc)<label>Acción inmediata / contención</label><textarea name="contencion" rows="2">{{ old('contencion') }}</textarea>@endif
  <div class="grid">
    <div><label>Responsable del tratamiento</label><select name="responsable_id"><option value="">—</option>@foreach($usuarios as $x)<option value="{{ $x->id }}" @selected(old('responsable_id') == $x->id)>{{ $x->name }}</option>@endforeach</select></div>
    <div><label>Fecha límite</label><input type="date" name="fecha_limite" value="{{ old('fecha_limite') }}"></div>
    <div><label>Evidencias (fotos, correos, documentos)</label><input type="file" name="adjuntos[]" multiple></div>
  </div>
  <p><button class="btn">Registrar</button> <a href="{{ $tnc ? '/tnc' : '/quejas' }}" style="margin-left:12px">Cancelar</a></p>
</form>
@endsection
