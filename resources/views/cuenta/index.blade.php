@extends('layouts.app')
@section('titulo','Mi cuenta')
@section('contenido')
<h1>Mi cuenta</h1>
<div class="card">
  <div class="grid">
    <div><span class="mut">Nombre</span><br>{{ $u->name }}</div>
    <div><span class="mut">Usuario</span><br>{{ $u->email }}</div>
    <div><span class="mut">Roles</span><br>@foreach($u->roles() as $r){{ $roles[$r]['nombre'] ?? $r }}@if(! $loop->last), @endif @endforeach</div>
  </div>
</div>

<form method="post" action="/cuenta/clave" class="card">
  @csrf
  <h2>{{ $u->cambiar_clave ? 'Elige tu contraseña' : 'Cambiar contraseña' }}</h2>
  @error('actual')<div class="aviso-error" role="alert">{{ $message }}</div>@enderror
  @error('password')<div class="aviso-error" role="alert">{{ $message }}</div>@enderror
  <div class="grid">
    <div><label>Contraseña actual</label><input type="password" name="actual" required autocomplete="current-password"></div>
    <div><label>Nueva contraseña</label><input type="password" name="password" required minlength="10" autocomplete="new-password"></div>
    <div><label>Repite la nueva</label><input type="password" name="password_confirmation" required autocomplete="new-password"></div>
  </div>
  <p class="mut" style="font-size:12px">Mínimo 10 caracteres, con letras y números.</p>
  <p><button class="btn">Guardar contraseña</button></p>
</form>
@endsection
