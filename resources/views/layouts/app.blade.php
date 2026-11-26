<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#ee7d00">
<title>@yield('titulo', 'Gestión') · Quantum Calibraciones</title>
<link rel="icon" href="/img/favicon.svg" type="image/svg+xml">
<link rel="preload" href="/fonts/montserrat-latin.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/css/fonts.css?v={{ filemtime(public_path('css/fonts.css')) }}">
<link rel="stylesheet" href="/css/app.css?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body class="@yield('clase')">
@auth
@php($u = auth()->user())
<header class="top">
  <div class="marca">
    <a href="/"><img class="logo" src="/img/logo-fondo-oscuro.svg" alt="Quantum Calibraciones"></a>
    <nav>
      @php($menu = [['/inicio','Inicio','inicio*'],['/documentos','Documentos','documentos*'],['/matrices','Matrices','matrices*'],['/capacitaciones','Capacitaciones','capacitaciones*'],['/firmas','Firmas','firmas*'],['/objetivos','Objetivos','objetivos*'],['/tnc','TNC','tnc*'],['/quejas','Quejas','quejas*'],['/encuestas','Encuestas','encuestas*']])
      @if($u->es('admin'))@php($menu[] = ['/usuarios','Usuarios','usuarios*'])@endif
      @foreach($menu as [$href, $txt, $pat])<a href="{{ $href }}" class="{{ request()->is($pat) ? 'on' : '' }}">{{ $txt }}</a>@endforeach
    </nav>
  </div>
  <form method="post" action="/logout" class="usuario">@csrf <a href="/cuenta" style="color:var(--nav-ink);text-decoration:none" title="Mi cuenta">{{ auth()->user()->name }}</a> <button class="btn sec">Salir</button></form>
</header>
@endauth
<main>
  @if(session('ok'))<div class="ok">{{ session('ok') }}</div>@endif
  @if($errors->any() && trim($__env->yieldContent('clase')) !== 'login')<div class="card err">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
  @yield('contenido')
</main>
<footer class="pie">Quantum Calibraciones · Sistema de gestión</footer>
<script>
document.querySelectorAll('.tabla table').forEach(function (t) {
  var th = t.querySelectorAll('tr:first-child > th');
  if (!th.length) return;
  t.querySelectorAll('tr').forEach(function (tr) {
    Array.prototype.forEach.call(tr.children, function (td, i) {
      if (td.tagName === 'TD' && th[i] && th[i].textContent.trim() && td.colSpan === 1) td.setAttribute('data-label', th[i].textContent.trim());
    });
  });
});
</script>
</body>
</html>
