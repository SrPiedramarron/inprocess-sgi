@extends('layouts.app')
@section('titulo', $u->exists ? 'Editar usuario' : 'Nuevo usuario')
@section('contenido')
<h1>{{ $u->exists ? 'Editar usuario' : 'Nuevo usuario' }}</h1>
<form method="post" action="{{ $u->exists ? '/usuarios/'.$u->id : '/usuarios' }}" class="card">
  @csrf
  <div class="grid">
    <div><label>Nombre</label><input name="name" value="{{ old('name', $u->name) }}" required></div>
    <div><label>Correo (es su usuario)</label><input type="email" name="email" value="{{ old('email', $u->email) }}" required></div>
  </div>

  <h2 style="margin-top:18px">Roles</h2>
  @php($marcados = old('roles', $u->roles()))
  @foreach($roles as $clave => $rol)
    <label style="display:block;color:inherit;font-size:14px;margin:8px 0">
      <input type="checkbox" name="roles[]" value="{{ $clave }}" style="width:auto" @checked(in_array($clave, $marcados))>
      <strong>{{ $rol['nombre'] }}</strong> — <span class="mut">{{ $rol['descripcion'] }}</span>
    </label>
  @endforeach
  @error('roles')<p class="err">{{ $message }}</p>@enderror

  <h2 style="margin-top:18px">Áreas</h2>
  <p class="mut" style="margin-top:0;font-size:13px">Recibe los avisos de cambios en los documentos de estas áreas.</p>
  @php($areasU = old('areas', $u->areas()))
  @foreach(config('quantum.areas') as $clave => $nombre)
    @continue($clave === 'general')
    <label style="display:inline-block;color:inherit;font-size:14px;margin:4px 16px 4px 0"><input type="checkbox" name="areas[]" value="{{ $clave }}" style="width:auto" @checked(in_array($clave, $areasU))> {{ $nombre }}</label>
  @endforeach

  @unless($u->exists)
    <label style="display:block;color:inherit;font-size:14px;margin-top:14px"><input type="checkbox" name="invitar" value="1" style="width:auto" checked> Enviarle un correo para que cree su contraseña</label>
  @endunless
  <p><button class="btn">{{ $u->exists ? 'Guardar cambios' : 'Crear usuario' }}</button> <a href="/usuarios" style="margin-left:12px">Cancelar</a></p>
</form>
@endsection
