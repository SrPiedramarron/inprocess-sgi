@extends('layouts.app')
@section('titulo','Ingresar')
@section('clase','login')
@section('contenido')
@if(session('ok'))<div class="ok" style="max-width:400px;margin:0 auto 14px">{{ session('ok') }}</div>@endif
<img class="logo-grande" src="/img/logo-blanco.svg" alt="Quantum Calibraciones" style="margin:0 auto 26px">
<div class="card">
  <h1>Ingresar</h1>
  <form method="post" action="/login">
    @csrf
    @error('email')<div class="aviso-error" role="alert">{{ $message }}</div>@enderror
    <label>Correo</label><input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
    <label>Contraseña</label><input type="password" name="password" required autocomplete="current-password">
    <p style="margin-bottom:0"><button class="btn">Entrar</button></p>
    <p style="margin:14px 0 0;text-align:center;font-size:13px"><a href="/olvide">¿Olvidaste tu contraseña?</a></p>
  </form>
</div>
@endsection
