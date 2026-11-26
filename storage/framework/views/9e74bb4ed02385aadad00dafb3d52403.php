<?php ($tnc = $tipo === 'tnc'); ?>
<?php ($base = $tnc ? '/tnc' : '/quejas'); ?>
<?php $__env->startSection('titulo', $tnc ? 'Trabajos no conformes' : 'Quejas'); ?>
<?php $__env->startSection('contenido'); ?>
<h1><?php echo e($tnc ? 'Trabajos no conformes' : 'Quejas de clientes'); ?></h1>
<div class="chips">
  <a href="<?php echo e($base); ?>" class="<?php echo e(! $estado ? 'on' : ''); ?>">Todos</a>
  <?php $__currentLoopData = config('quantum.estados_caso'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="<?php echo e($base); ?>?estado=<?php echo e($k); ?>" class="<?php echo e($estado === $k ? 'on' : ''); ?>"><?php echo e($n); ?></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php if(auth()->user()->escribe()): ?><p><a class="btn" href="<?php echo e($base); ?>/nuevo">+ Registrar <?php echo e($tnc ? 'trabajo no conforme' : 'queja'); ?></a></p><?php endif; ?>
<div class="card tabla">
  <table>
    <tr><th>Código</th><th>Fecha</th><th>Asunto</th><?php if (! ($tnc)): ?><th>Cliente</th><?php endif; ?><th>Área</th><th>Responsable</th><th>Plazo</th><th>Estado</th></tr>
    <?php $__empty_1 = true; $__currentLoopData = $casos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <tr>
      <td><a href="<?php echo e($base); ?>/<?php echo e($c->id); ?>"><?php echo e($c->codigo); ?></a></td>
      <td><?php echo e($c->fecha->format('d/m/Y')); ?></td>
      <td><?php echo e($c->titulo); ?></td>
      <?php if (! ($tnc)): ?><td><?php echo e($c->cliente); ?></td><?php endif; ?>
      <td><?php echo e(config('quantum.areas.'.$c->area)); ?></td>
      <td><?php echo e($c->responsable?->name); ?></td>
      <td><?php echo e($c->fecha_limite?->format('d/m/Y')); ?><?php if($c->vencido()): ?> <span class="badge" data-estado="vencido">Vencido</span><?php endif; ?></td>
      <td><span class="badge" data-estado="<?php echo e($c->estado); ?>"><?php echo e(config('quantum.estados_caso.'.$c->estado)); ?></span></td>
    </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <tr><td colspan="8" class="mut">No hay registros.</td></tr>
    <?php endif; ?>
  </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\quantum-sgi\resources\views/casos/index.blade.php ENDPATH**/ ?>