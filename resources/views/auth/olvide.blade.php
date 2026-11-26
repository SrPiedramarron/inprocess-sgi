@extends('layouts.app')
@section('titulo','Recuperar contraseña')
@section('clase','login')
@section('contenido')
<img class="logo-grande" src="/img/logo-blanco.svg" alt="Quantum Calibraciones" style="margin:0 auto 26px">
@if(session('ok'))<div class="ok" style="max-width:400px;margin:0 auto 14px">{{ session('ok') }}</div>@endif
<div class="card">
  <h1>Recuperar contraseña</h1>
  <form method="post" action="/olvide">
    @csrf
    <p class="mut" style="margin-top:0">Escribe tu correo y te enviamos un enlace para crear una contraseña nueva.</p>
    @error('email')<div class="aviso-error" role="alert">{{ $message }}</div>@enderror
    <label>Correo</label><input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
    <p style="margin-bottom:0"><button class="btn">Enviar enlace</button></p>
    <p style="margin:14px 0 0;text-align:center;font-size:13px"><a href="/login">Volver a ingresar</a></p>
  </form>
</div>
@endsection
