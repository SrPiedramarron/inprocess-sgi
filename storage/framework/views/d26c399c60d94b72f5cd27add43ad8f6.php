<?php $__env->startSection('titulo','Encuesta'); ?>
<?php $__env->startSection('contenido'); ?>
<h1>Encuesta de <?php echo e($e->cliente); ?></h1>
<div class="card">
  <div class="grid">
    <div><span class="mut">Fecha</span><br><?php echo e($e->fecha->format('d/m/Y')); ?></div>
    <div><span class="mut">Contacto</span><br><?php echo e($e->contacto ?: '—'); ?></div>
    <div><span class="mut">Servicio</span><br><?php echo e($e->servicio ?: '—'); ?></div>
    <div><span class="mut">Origen</span><br><?php echo e($e->origen === 'web' ? 'Enlace web' : 'Manual'); ?></div>
  </div>
  <div class="grid" style="margin-top:12px">
    <div><span class="mut">Calidad</span><br><?php echo e($e->calidad); ?>/5</div><div><span class="mut">Plazo</span><br><?php echo e($e->plazo); ?>/5</div>
    <div><span class="mut">Atención</span><br><?php echo e($e->atencion); ?>/5</div><div><span class="mut">Nos recomendaría</span><br><?php echo e($e->recomendaria); ?>/5</div>
  </div>
  <?php if($e->comentarios): ?><p style="white-space:pre-line"><?php echo e($e->comentarios); ?></p><?php endif; ?>
  <?php $__currentLoopData = $e->adjuntos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><p style="margin:4px 0"><a href="/archivos/<?php echo e($a->id); ?>"><?php echo e($a->nombre); ?></a></p><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<p><a href="/encuestas">← Volver</a></p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\quantum-sgi\resources\views/encuestas/show.blade.php ENDPATH**/ ?>