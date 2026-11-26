<?php $__env->startSection('titulo','Encuesta de satisfacción'); ?>
<?php $__env->startSection('contenido'); ?>
<img src="/img/logo-fondo-claro.svg" alt="Quantum Calibraciones" style="height:38px;margin-bottom:18px">
<h1>Encuesta de satisfacción</h1>
<p class="mut">Tu opinión nos ayuda a mejorar. Toma menos de un minuto.</p>
<form method="post" action="/encuesta" class="card">
  <?php echo csrf_field(); ?>
  <div style="position:absolute;left:-9999px" aria-hidden="true"><input name="sitio_web" tabindex="-1" autocomplete="off"></div>
  <?php echo $__env->make('encuestas._campos', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <p><button class="btn">Enviar encuesta</button></p>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\quantum-sgi\resources\views/encuestas/publico.blade.php ENDPATH**/ ?>