{{ $titulo }}

{{ $intro }}
@foreach($detalles ?? [] as $etiqueta => $valor)

{{ $etiqueta }}: {{ $valor }}
@endforeach
@if(!empty($boton))

{{ $boton['texto'] }}: {{ $boton['url'] }}
@endif

--
Aviso automático del sistema de gestión de Quantum Calibraciones · Grupo Inprocess
