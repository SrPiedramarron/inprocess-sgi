@extends('layouts.app')
@section('titulo','Usuarios')
@section('contenido')
<h1>Usuarios y roles</h1>
@error('usuario')<div class="card err">{{ $message }}</div>@enderror

<p><a class="btn" href="/usuarios/nuevo">+ Nuevo usuario</a></p>

<div class="card tabla">
  <table>
    <tr><th>Nombre</th><th>Correo</th><th>Roles y áreas</th><th>Estado</th><th>Último acceso</th><th></th></tr>
    @foreach($usuarios as $x)
    <tr>
      <td>{{ $x->name }}@if($x->is(auth()->user()))<span class="mut"> (tú)</span>@endif</td>
      <td>{{ $x->email }}</td>
      <td>@foreach($x->roles() as $r)<span class="badge" data-estado="{{ $r === 'admin' ? 'entregada' : 'aprobada' }}">{{ $roles[$r]['nombre'] ?? $r }}</span> @endforeach<br>@foreach($x->areas() as $a)<span class="mut" style="font-size:12px">{{ config('quantum.areas.'.$a) }}@if(! $loop->last) · @endif</span>@endforeach</td>
      <td>
        @if(! $x->activo)<span class="badge" data-estado="registrada">Desactivado</span>
        @elseif($x->cambiar_clave)<span class="badge" data-estado="aprobada">Clave pendiente</span>
        @else<span class="badge" data-estado="certificada">Activo</span>@endif
      </td>
      <td class="mut">{{ $x->ultimo_acceso?->format('d/m/Y H:i') ?: 'Nunca' }}</td>
      <td style="white-space:nowrap">
        <a href="/usuarios/{{ $x->id }}/editar">Editar</a>
        @if($x->activo)
          <form method="post" action="/usuarios/{{ $x->id }}/enlace" style="display:inline" onsubmit="return confirm('¿Enviar a {{ $x->email }} un enlace para crear su contraseña?')">@csrf <button class="btn sec" style="padding:3px 9px;font-size:12px">Enviar enlace</button></form>
        @endif
        @unless($x->is(auth()->user()))
          <form method="post" action="/usuarios/{{ $x->id }}/activo" style="display:inline" onsubmit="return confirm('{{ $x->activo ? '¿Desactivar a '.$x->name.'? Se cerrarán sus sesiones.' : '¿Activar a '.$x->name.'?' }}')">@csrf <button class="btn sec" style="padding:3px 9px;font-size:12px">{{ $x->activo ? 'Desactivar' : 'Activar' }}</button></form>
        @endunless
      </td>
    </tr>
    @endforeach
  </table>
</div>

<div class="card">
  <h2>Qué ve y qué hace cada rol</h2>
  <p class="mut" style="margin-top:0">Un usuario puede tener varios roles; se suman sus permisos.</p>
  <div class="grid">
    @foreach($roles as $clave => $rol)
      <div>
        <p style="margin:0"><strong>{{ $rol['nombre'] }}</strong><br><span class="mut">{{ $rol['descripcion'] }}</span></p>
        <ul style="margin:6px 0 12px;padding-left:18px;font-size:13px">@foreach($rol['ve'] as $item)<li>{{ $item }}</li>@endforeach</ul>
      </div>
    @endforeach
  </div>
</div>
@endsection
