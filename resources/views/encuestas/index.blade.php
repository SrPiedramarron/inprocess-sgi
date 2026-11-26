@extends('layouts.app')
@section('titulo','Encuestas')
@section('contenido')
<h1>Encuestas de clientes</h1>
<div class="card">
  <p style="margin-top:0"><strong>Enlace para tus clientes:</strong> <a href="/encuesta" target="_blank">{{ url('/encuesta') }}</a><br><span class="mut" style="font-size:13px">Envíalo por correo o WhatsApp; las respuestas llegan solas a esta lista.</span></p>
  <div class="kpi" style="margin:0">
    @foreach(['calidad' => 'Calidad del servicio', 'plazo' => 'Cumplimiento del plazo', 'atencion' => 'Atención recibida', 'recomendaria' => 'Nos recomendaría'] as $k => $n)<a href="#" onclick="return false"><b>{{ $prom[$k] ?? '—' }}</b><span>{{ $n }}</span></a>@endforeach
  </div>
</div>
@if(auth()->user()->escribe())<p><a class="btn" href="/encuestas/nueva">+ Registrar encuesta recibida</a></p>@endif
<div class="card tabla">
  <table>
    <tr><th>Fecha</th><th>Cliente</th><th>Servicio</th><th>Promedio</th><th>Origen</th><th></th></tr>
    @forelse($encuestas as $e)
    <tr><td>{{ $e->fecha->format('d/m/Y') }}</td><td>{{ $e->cliente }}</td><td>{{ $e->servicio }}</td><td>{{ $e->promedio() }}</td><td>{{ $e->origen === 'web' ? 'Enlace web' : 'Manual' }}</td><td><a href="/encuestas/{{ $e->id }}">Ver</a></td></tr>
    @empty
    <tr><td colspan="6" class="mut">Aún no hay encuestas.</td></tr>
    @endforelse
  </table>
</div>
@endsection
