<?php $__env->startSection('titulo','Inicio'); ?>
<?php $__env->startSection('contenido'); ?>
<h1>Inicio</h1>
<div class="kpi">
  <a href="/firmas"><b><?php echo e($misFirmas); ?></b><span>Firmas pendientes mías</span></a>
  <a href="/objetivos"><b><?php echo e($objPendientes); ?></b><span>Mediciones de objetivos pendientes</span></a>
  <a href="/objetivos"><b><?php echo e($objIncumplidos); ?></b><span>Objetivos con periodos sin cumplir</span></a>
  <a href="/tnc"><b><?php echo e($tnc->count()); ?></b><span>TNC abiertos</span></a>
  <a href="/quejas"><b><?php echo e($quejas->count()); ?></b><span>Quejas abiertas</span></a>
  <a href="/encuestas"><b><?php echo e($encuestaProm ?? '—'); ?></b><span>Satisfacción de clientes (de 5)</span></a>
</div>
<div class="card tabla">
  <h2>Documentos publicados o actualizados recientemente</h2>
  <table>
    <tr><th>Código</th><th>Documento</th><th>Área</th><th>Versión</th><th>Vigente desde</th></tr>
    <?php $__empty_1 = true; $__currentLoopData = $recientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <tr><td><?php echo e($d->codigo); ?></td><td><a href="/documentos/<?php echo e($d->id); ?>"><?php echo e($d->titulo); ?></a></td><td><?php echo e(config('quantum.areas.'.$d->area)); ?></td><td><?php echo e($d->actual?->version); ?></td><td><?php echo e($d->actual?->fecha_vigencia->format('d/m/Y')); ?></td></tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <tr><td colspan="5" class="mut">Aún no hay documentos.</td></tr>
    <?php endif; ?>
  </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\quantum-sgi\resources\views/inicio.blade.php ENDPATH**/ ?>