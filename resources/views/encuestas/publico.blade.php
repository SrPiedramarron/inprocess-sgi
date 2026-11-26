@extends('layouts.app')
@section('titulo','Encuesta de satisfacción')
@section('contenido')
<img src="/img/logo-fondo-claro.svg" alt="Quantum Calibraciones" style="height:38px;margin-bottom:18px">
<h1>Encuesta de satisfacción</h1>
<p class="mut">Tu opinión nos ayuda a mejorar. Toma menos de un minuto.</p>
<form method="post" action="/encuesta" class="card">
  @csrf
  <div style="position:absolute;left:-9999px" aria-hidden="true"><input name="sitio_web" tabindex="-1" autocomplete="off"></div>
  @include('encuestas._campos')
  <p><button class="btn">Enviar encuesta</button></p>
</form>
@endsection
