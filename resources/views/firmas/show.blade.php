@extends('layouts.app')
@section('titulo', $f->titulo)
@section('contenido')
<h1>{{ $f->titulo }} <span class="badge" data-estado="{{ $f->estado }}">{{ $f->estado === 'completa' ? 'Completa' : 'Pendiente' }}</span></h1>
<div class="card">
  <div class="grid">
    <div><span class="mut">Tipo</span><br>{{ config('quantum.tipos_firma.'.$f->tipo) ?? $f->tipo }}</div>
    <div><span class="mut">Solicitó</span><br>{{ $f->solicitante?->name }}</div>
    <div><span class="mut">Fecha</span><br>{{ $f->created_at->format('d/m/Y H:i') }}</div>
  </div>
  @if($f->descripcion)<p style="white-space:pre-line">{{ $f->descripcion }}</p>@endif
  @if($f->archivo_ruta)<p><a class="btn sec" href="/firmas/{{ $f->id }}/archivo">Descargar {{ $f->archivo_nombre }}</a></p>@endif
  <p class="mut" style="font-size:12px;word-break:break-all">Huella del contenido (SHA-256): {{ $f->huella }}</p>
</div>

@if($mio && ! $mio->firmado_en && auth()->user()->escribe())
<form method="post" action="/firmas/{{ $f->id }}/firmar" class="card">
  @csrf
  <h2>Tu firma</h2>
  <label style="color:inherit;font-size:14px"><input type="checkbox" name="acepto" value="1"> He leído el documento y firmo de conformidad.</label>
  @error('acepto')<p class="err">{{ $message }}</p>@enderror
  <label>Confirma con tu contraseña</label><input type="password" name="password" required autocomplete="current-password" style="max-width:320px">
  <p><button class="btn">Firmar</button></p>
</form>
@endif

<div class="card tabla">
  <h2>Firmantes</h2>
  <table>
    <tr><th>Nombre</th><th>Estado</th><th>Fecha</th><th>IP</th><th>Sello</th></tr>
    @foreach($f->firmantes as $x)
    <tr>
      <td>{{ $x->usuario?->name }}</td>
      <td><span class="badge" data-estado="{{ $x->firmado_en ? 'completa' : 'pendiente' }}">{{ $x->firmado_en ? 'Firmó' : 'Pendiente' }}</span></td>
      <td>{{ $x->firmado_en?->format('d/m/Y H:i') }}</td>
      <td>{{ $x->ip }}</td>
      <td class="mut" style="font-size:11px;word-break:break-all">{{ $x->sello ? substr($x->sello, 0, 16).'…' : '' }}</td>
    </tr>
    @endforeach
  </table>
</div>
<p><a class="btn" href="/firmas/{{ $f->id }}/constancia" target="_blank">Constancia en PDF</a></p>
@endsection
