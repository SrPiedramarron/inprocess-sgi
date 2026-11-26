@extends('layouts.app')
@section('titulo','Firmas')
@section('contenido')
<h1>Firmas virtuales</h1>
@if(auth()->user()->gestiona())<p><a class="btn" href="/firmas/nueva">+ Solicitar firmas</a></p>@endif
@if($pendientes->count())
<div class="card">
  <h2>Pendientes de tu firma ({{ $pendientes->count() }})</h2>
  @foreach($pendientes as $f)<p style="margin:6px 0"><a href="/firmas/{{ $f->id }}">{{ $f->titulo }}</a> <span class="mut">· {{ config('quantum.tipos_firma.'.$f->tipo) }}</span></p>@endforeach
</div>
@endif
<div class="card tabla">
  <table>
    <tr><th>Documento</th><th>Tipo</th><th>Solicitó</th><th>Fecha</th><th>Firmas</th><th>Estado</th></tr>
    @forelse($firmas as $f)
    <tr>
      <td><a href="/firmas/{{ $f->id }}">{{ $f->titulo }}</a></td>
      <td>{{ config('quantum.tipos_firma.'.$f->tipo) ?? $f->tipo }}</td>
      <td>{{ $f->solicitante?->name }}</td>
      <td>{{ $f->created_at->format('d/m/Y') }}</td>
      <td>{{ $f->firmantes->whereNotNull('firmado_en')->count() }} / {{ $f->firmantes->count() }}</td>
      <td><span class="badge" data-estado="{{ $f->estado }}">{{ $f->estado === 'completa' ? 'Completa' : 'Pendiente' }}</span></td>
    </tr>
    @empty
    <tr><td colspan="6" class="mut">No hay solicitudes de firma.</td></tr>
    @endforelse
  </table>
</div>
@endsection
