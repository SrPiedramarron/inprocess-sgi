@extends('layouts.app')
@section('titulo','Crear contraseña')
@section('clase','login')
@section('contenido')
<img class="logo-grande" src="/img/logo-blanco.svg" alt="Quantum Calibraciones" style="margin:0 auto 26px">
<div class="card">
  <h1>Crea tu contraseña</h1>
  <form method="post" action="/restablecer">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    @error('email')<div class="aviso-error" role="alert">{{ $message }}</div>@enderror
    @error('password')<div class="aviso-error" role="alert">{{ $message }}</div>@enderror
    <label>Correo</label><input type="email" name="email" value="{{ old('email', $email) }}" required autocomplete="username">
    <label>Nueva contraseña</label><input type="password" name="password" required autocomplete="new-password" minlength="10">
    <label>Repite la contraseña</label><input type="password" name="password_confirmation" required autocomplete="new-password">
    <p class="mut" style="font-size:12px">Mínimo 10 caracteres, con letras y números.</p>
    <p style="margin-bottom:0"><button class="btn">Guardar contraseña</button></p>
  </form>
</div>
@endsection
