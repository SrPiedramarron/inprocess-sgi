<?php $__env->startSection('titulo','Encuestas'); ?>
<?php $__env->startSection('contenido'); ?>
<h1>Encuestas de clientes</h1>
<div class="card">
  <p style="margin-top:0"><strong>Enlace para tus clientes:</strong> <a href="/encuesta" target="_blank"><?php echo e(url('/encuesta')); ?></a><br><span class="mut" style="font-size:13px">Envíalo por correo o WhatsApp; las respuestas llegan solas a esta lista.</span></p>
  <div class="kpi" style="margin:0">
    <?php $__currentLoopData = ['calidad' => 'Calidad del servicio', 'plazo' => 'Cumplimiento del plazo', 'atencion' => 'Atención recibida', 'recomendaria' => 'Nos recomendaría']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="#" onclick="return false"><b><?php echo e($prom[$k] ?? '—'); ?></b><span><?php echo e($n); ?></span></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</div>
<?php if(auth()->user()->escribe()): ?><p><a class="btn" href="/encuestas/nueva">+ Registrar encuesta recibida</a></p><?php endif; ?>
<div class="card tabla">
  <table>
    <tr><th>Fecha</th><th>Cliente</th><th>Servicio</th><th>Promedio</th><th>Origen</th><th></th></tr>
    <?php $__empty_1 = true; $__currentLoopData = $encuestas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <tr><td><?php echo e($e->fecha->format('d/m/Y')); ?></td><td><?php echo e($e->cliente); ?></td><td><?php echo e($e->servicio); ?></td><td><?php echo e($e->promedio()); ?></td><td><?php echo e($e->origen === 'web' ? 'Enlace web' : 'Manual'); ?></td><td><a href="/encuestas/<?php echo e($e->id); ?>">Ver</a></td></tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <tr><td colspan="6" class="mut">Aún no hay encuestas.</td></tr>
    <?php endif; ?>
  </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\quantum-sgi\resources\views/encuestas/index.blade.php ENDPATH**/ ?>