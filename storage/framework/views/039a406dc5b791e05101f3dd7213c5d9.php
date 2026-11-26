<?php $__env->startSection('titulo','Objetivos'); ?>
<?php $__env->startSection('contenido'); ?>
<h1>Objetivos <?php echo e($anio); ?></h1>
<div class="chips">
  <a href="/objetivos?anio=<?php echo e($anio); ?>" class="<?php echo e(! $area ? 'on' : ''); ?>">Todas las áreas</a>
  <?php $__currentLoopData = config('quantum.areas'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="/objetivos?anio=<?php echo e($anio); ?>&area=<?php echo e($k); ?>" class="<?php echo e($area === $k ? 'on' : ''); ?>"><?php echo e($n); ?></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<p>
  <a class="chips" href="/objetivos?anio=<?php echo e($anio - 1); ?>">← <?php echo e($anio - 1); ?></a> <a href="/objetivos?anio=<?php echo e($anio + 1); ?>"><?php echo e($anio + 1); ?> →</a>
  <?php if(auth()->user()->gestiona()): ?><a class="btn" style="margin-left:16px" href="/objetivos/nuevo">+ Nuevo objetivo</a><?php endif; ?>
</p>
<div class="card tabla">
  <table>
    <tr><th>Área</th><th>Objetivo</th><th>Meta</th><th>Frecuencia</th><th>Responsable</th><th>Seguimiento</th></tr>
    <?php $__empty_1 = true; $__currentLoopData = $objetivos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <?php ($per = $o->periodos()); ?>
    <tr>
      <td><?php echo e(config('quantum.areas.'.$o->area)); ?></td>
      <td><a href="/objetivos/<?php echo e($o->id); ?>"><?php echo e($o->nombre); ?></a><?php if (! ($o->activo)): ?> <span class="badge" data-estado="registrada">Inactivo</span><?php endif; ?></td>
      <td><?php echo e($o->sentido === 'mayor' ? '≥' : '≤'); ?> <?php echo e(rtrim(rtrim(number_format($o->meta, 2, '.', ''), '0'), '.')); ?> <?php echo e($o->unidad); ?></td>
      <td><?php echo e(config('quantum.frecuencias.'.$o->frecuencia)); ?></td>
      <td><?php echo e($o->responsable?->name); ?></td>
      <td><?php $__currentLoopData = $per; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span class="badge" data-estado="<?php echo e($p['estado']); ?>" title="<?php echo e($p['etiqueta']); ?>"><?php echo e($p['etiqueta']); ?><?php echo e($p['medicion'] ? ': '.(float) $p['medicion']->valor : ($p['estado'] === 'pendiente' ? ': falta' : '')); ?></span> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></td>
    </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <tr><td colspan="6" class="mut">No hay objetivos para <?php echo e($anio); ?>.</td></tr>
    <?php endif; ?>
  </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\quantum-sgi\resources\views/objetivos/index.blade.php ENDPATH**/ ?>