@extends('layouts.app')
@section('titulo','Encuesta')
@section('contenido')
<h1>Encuesta de {{ $e->cliente }}</h1>
<div class="card">
  <div class="grid">
    <div><span class="mut">Fecha</span><br>{{ $e->fecha->format('d/m/Y') }}</div>
    <div><span class="mut">Contacto</span><br>{{ $e->contacto ?: '—' }}</div>
    <div><span class="mut">Servicio</span><br>{{ $e->servicio ?: '—' }}</div>
    <div><span class="mut">Origen</span><br>{{ $e->origen === 'web' ? 'Enlace web' : 'Manual' }}</div>
  </div>
  <div class="grid" style="margin-top:12px">
    <div><span class="mut">Calidad</span><br>{{ $e->calidad }}/5</div><div><span class="mut">Plazo</span><br>{{ $e->plazo }}/5</div>
    <div><span class="mut">Atención</span><br>{{ $e->atencion }}/5</div><div><span class="mut">Nos recomendaría</span><br>{{ $e->recomendaria }}/5</div>
  </div>
  @if($e->comentarios)<p style="white-space:pre-line">{{ $e->comentarios }}</p>@endif
  @foreach($e->adjuntos as $a)<p style="margin:4px 0"><a href="/archivos/{{ $a->id }}">{{ $a->nombre }}</a></p>@endforeach
</div>
<p><a href="/encuestas">← Volver</a></p>
@endsection
