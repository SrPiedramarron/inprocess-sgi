@extends('layouts.app')
@section('titulo', $o->exists ? 'Editar objetivo' : 'Nuevo objetivo')
@section('contenido')
<h1>{{ $o->exists ? 'Editar objetivo' : 'Nuevo objetivo' }}</h1>
<form method="post" action="{{ $o->exists ? '/objetivos/'.$o->id : '/objetivos' }}" class="card">
  @csrf
  <label>Objetivo</label><input name="nombre" value="{{ old('nombre', $o->nombre) }}" required>
  <label>Indicador / cómo se mide</label><input name="indicador" value="{{ old('indicador', $o->indicador) }}" placeholder="N.º de certificados entregados a tiempo / total x 100">
  <div class="grid">
    <div><label>Área</label><select name="area">@foreach(config('quantum.areas') as $k => $n)<option value="{{ $k }}" @selected(old('area', $o->area) === $k)>{{ $n }}</option>@endforeach</select></div>
    <div><label>Frecuencia de seguimiento</label><select name="frecuencia">@foreach(config('quantum.frecuencias') as $k => $n)<option value="{{ $k }}" @selected(old('frecuencia', $o->frecuencia) === $k)>{{ $n }}</option>@endforeach</select></div>
    <div><label>Año</label><input type="number" name="anio" value="{{ old('anio', $o->anio) }}" required></div>
    <div><label>Responsable</label><select name="responsable_id"><option value="">—</option>@foreach($usuarios as $x)<option value="{{ $x->id }}" @selected(old('responsable_id', $o->responsable_id) == $x->id)>{{ $x->name }}</option>@endforeach</select></div>
  </div>
  <div class="grid">
    <div><label>Meta</label><input type="number" step="0.01" name="meta" value="{{ old('meta', $o->meta) }}" required></div>
    <div><label>Unidad</label><input name="unidad" value="{{ old('unidad', $o->unidad) }}" placeholder="%, días, n.º"></div>
    <div><label>Se cumple cuando el resultado es…</label><select name="sentido"><option value="mayor" @selected(old('sentido', $o->sentido) === 'mayor')>Mayor o igual a la meta</option><option value="menor" @selected(old('sentido', $o->sentido) === 'menor')>Menor o igual a la meta</option></select></div>
  </div>
  <label>Descripción</label><textarea name="descripcion" rows="2">{{ old('descripcion', $o->descripcion) }}</textarea>
  @if($o->exists)<label style="color:inherit;font-size:14px"><input type="checkbox" name="activo" value="1" @checked($o->activo)> Objetivo activo (recibe recordatorios)</label>@endif
  <p><button class="btn">Guardar</button> <a href="/objetivos" style="margin-left:12px">Cancelar</a></p>
</form>
@endsection
