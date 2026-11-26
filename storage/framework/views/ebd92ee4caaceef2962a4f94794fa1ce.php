<?php $__env->startSection('titulo', $matriz ? 'Matrices' : 'Documentos'); ?>
<?php $__env->startSection('contenido'); ?>
<?php ($base = $matriz ? '/matrices' : '/documentos'); ?>
<h1><?php echo e($matriz ? 'Matrices' : 'Documentos del sistema de gestión'); ?></h1>
<div class="chips">
  <a href="<?php echo e($base); ?>" class="<?php echo e(! $area ? 'on' : ''); ?>">Todas</a>
  <?php $__currentLoopData = config('quantum.areas'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php if(! $matriz && $k === 'general' && ! ($conteo['general'] ?? 0)) continue; ?>
    <a href="<?php echo e($base); ?>?area=<?php echo e($k); ?>" class="<?php echo e($area === $k ? 'on' : ''); ?>"><?php echo e($n); ?> (<?php echo e($conteo[$k] ?? 0); ?>)</a>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<form method="get" style="display:flex;gap:8px;margin-bottom:14px">
  <?php if($area): ?><input type="hidden" name="area" value="<?php echo e($area); ?>"><?php endif; ?>
  <input name="q" value="<?php echo e($busqueda); ?>" placeholder="Buscar por código o título" style="max-width:320px">
  <button class="btn sec">Buscar</button>
  <?php if(auth()->user()->gestiona()): ?><a class="btn" style="margin-left:auto" href="/documentos/nuevo?<?php echo e($matriz ? 'matriz=1&' : ''); ?>area=<?php echo e($area); ?>">+ <?php echo e($matriz ? 'Nueva matriz' : 'Nuevo documento'); ?></a><?php endif; ?>
</form>
<div class="card tabla">
  <table>
    <tr><th>Código</th><th>Título</th><th>Área</th><?php if (! ($matriz)): ?><th>Tipo</th><?php endif; ?><th>Versión</th><th>Vigente desde</th><th></th></tr>
    <?php $__empty_1 = true; $__currentLoopData = $docs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <tr>
      <td><?php echo e($d->codigo); ?></td>
      <td><a href="/documentos/<?php echo e($d->id); ?>"><?php echo e($d->titulo); ?></a><?php if (! ($d->vigente)): ?> <span class="badge" data-estado="registrada">Obsoleto</span><?php endif; ?></td>
      <td><?php echo e(config('quantum.areas.'.$d->area)); ?></td>
      <?php if (! ($matriz)): ?><td><?php echo e(config('quantum.tipos_documento.'.$d->tipo) ?? $d->tipo); ?></td><?php endif; ?>
      <td><?php echo e($d->actual?->version); ?></td>
      <td><?php echo e($d->actual?->fecha_vigencia->format('d/m/Y')); ?></td>
      <td><?php if($d->actual): ?><a href="/documentos/version/<?php echo e($d->actual->id); ?>/descargar">Descargar</a><?php endif; ?></td>
    </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <tr><td colspan="7" class="mut">No hay <?php echo e($matriz ? 'matrices' : 'documentos'); ?> para este filtro.</td></tr>
    <?php endif; ?>
  </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\quantum-sgi\resources\views/documentos/index.blade.php ENDPATH**/ ?>