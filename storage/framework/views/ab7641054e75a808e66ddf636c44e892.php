<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#ee7d00">
<title><?php echo $__env->yieldContent('titulo', 'Gestión'); ?> · Quantum Calibraciones</title>
<link rel="icon" href="/img/favicon.svg" type="image/svg+xml">
<link rel="preload" href="/fonts/montserrat-latin.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/css/fonts.css?v=<?php echo e(filemtime(public_path('css/fonts.css'))); ?>">
<link rel="stylesheet" href="/css/app.css?v=<?php echo e(filemtime(public_path('css/app.css'))); ?>">
</head>
<body class="<?php echo $__env->yieldContent('clase'); ?>">
<?php if(auth()->guard()->check()): ?>
<?php ($u = auth()->user()); ?>
<header class="top">
  <div class="marca">
    <a href="/"><img class="logo" src="/img/logo-fondo-oscuro.svg" alt="Quantum Calibraciones"></a>
    <nav>
      <?php ($menu = [['/inicio','Inicio','inicio*'],['/documentos','Documentos','documentos*'],['/matrices','Matrices','matrices*'],['/capacitaciones','Capacitaciones','capacitaciones*'],['/firmas','Firmas','firmas*'],['/objetivos','Objetivos','objetivos*'],['/tnc','TNC','tnc*'],['/quejas','Quejas','quejas*'],['/encuestas','Encuestas','encuestas*']]); ?>
      <?php if($u->es('admin')): ?><?php ($menu[] = ['/usuarios','Usuarios','usuarios*']); ?><?php endif; ?>
      <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$href, $txt, $pat]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="<?php echo e($href); ?>" class="<?php echo e(request()->is($pat) ? 'on' : ''); ?>"><?php echo e($txt); ?></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </nav>
  </div>
  <form method="post" action="/logout" class="usuario"><?php echo csrf_field(); ?> <a href="/cuenta" style="color:var(--nav-ink);text-decoration:none" title="Mi cuenta"><?php echo e(auth()->user()->name); ?></a> <button class="btn sec">Salir</button></form>
</header>
<?php endif; ?>
<main>
  <?php if(session('ok')): ?><div class="ok"><?php echo e(session('ok')); ?></div><?php endif; ?>
  <?php if($errors->any() && trim($__env->yieldContent('clase')) !== 'login'): ?><div class="card err"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div><?php echo e($e); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div><?php endif; ?>
  <?php echo $__env->yieldContent('contenido'); ?>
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
<?php /**PATH C:\laragon\www\quantum-sgi\resources\views/layouts/app.blade.php ENDPATH**/ ?>