<?php $__env->startSection('titulo', $d->titulo); ?>
<?php $__env->startSection('contenido'); ?>
<?php ($g = auth()->user()->gestiona()); ?>
<h1><?php echo e(trim($d->codigo.' '.$d->titulo)); ?> <?php if (! ($d->vigente)): ?><span class="badge" data-estado="registrada">Obsoleto</span><?php endif; ?></h1>
<div class="card">
  <div class="grid">
    <div><span class="mut">Área</span><br><?php echo e(config('quantum.areas.'.$d->area)); ?></div>
    <div><span class="mut">Tipo</span><br><?php echo e($d->es_matriz ? 'Matriz' : (config('quantum.tipos_documento.'.$d->tipo) ?? $d->tipo)); ?></div>
    <div><span class="mut">Versión vigente</span><br><?php echo e($versiones->first()?->version); ?></div>
    <div><span class="mut">Vigente desde</span><br><?php echo e($versiones->first()?->fecha_vigencia->format('d/m/Y')); ?></div>
  </div>
  <?php if($d->descripcion): ?><p><?php echo e($d->descripcion); ?></p><?php endif; ?>
  <?php if($v = $versiones->first()): ?><p><a class="btn" href="/documentos/version/<?php echo e($v->id); ?>/descargar">Descargar <?php echo e($v->archivo_nombre); ?></a></p><?php endif; ?>
</div>

<div class="card tabla">
  <h2>Historial de versiones</h2>
  <table>
    <tr><th>Versión</th><th>Vigente desde</th><th>Qué cambió</th><th>Publicó</th><th>Archivo</th></tr>
    <?php $__currentLoopData = $versiones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <tr><td><?php echo e($v->version); ?><?php if($loop->first): ?> <span class="badge" data-estado="certificada">Vigente</span><?php endif; ?></td><td><?php echo e($v->fecha_vigencia->format('d/m/Y')); ?></td><td><?php echo e($v->cambios ?: 'Versión inicial'); ?></td><td><?php echo e($v->autor?->name); ?></td><td><a href="/documentos/version/<?php echo e($v->id); ?>/descargar"><?php echo e($v->archivo_nombre); ?></a> <span class="mut">(<?php echo e(App\Services\Archivos::tamano($v->archivo_tamano)); ?>)</span></td></tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </table>
</div>

<?php if($g): ?>
<form method="post" action="/documentos/<?php echo e($d->id); ?>/version" enctype="multipart/form-data" class="card">
  <?php echo csrf_field(); ?>
  <h2>Publicar una versión nueva</h2>
  <div class="grid">
    <div><label>Versión</label><input name="version" required placeholder="<?php echo e((int) $versiones->first()?->version + 1); ?>"></div>
    <div><label>Vigente desde</label><input type="date" name="fecha_vigencia" value="<?php echo e(now()->toDateString()); ?>" required></div>
    <div><label>Archivo</label><input type="file" name="archivo" required></div>
  </div>
  <label>Qué cambió (va en el correo)</label><textarea name="cambios" rows="2" required></textarea>
  <label style="color:inherit;font-size:14px"><input type="checkbox" name="notificar" value="1" checked> Avisar por correo al área</label>
  <p><button class="btn">Publicar versión</button></p>
</form>

<form method="post" action="/documentos/<?php echo e($d->id); ?>" class="card">
  <?php echo csrf_field(); ?>
  <h2>Datos del documento</h2>
  <div class="grid">
    <div><label>Área</label><select name="area"><?php $__currentLoopData = config('quantum.areas'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if($d->area === $k): echo 'selected'; endif; ?>><?php echo e($n); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <?php if (! ($d->es_matriz)): ?><div><label>Tipo</label><select name="tipo"><?php $__currentLoopData = config('quantum.tipos_documento'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if($d->tipo === $k): echo 'selected'; endif; ?>><?php echo e($n); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div><?php endif; ?>
    <div><label>Código</label><input name="codigo" value="<?php echo e($d->codigo); ?>"></div>
  </div>
  <label>Título</label><input name="titulo" value="<?php echo e($d->titulo); ?>" required>
  <label>Descripción</label><textarea name="descripcion" rows="2"><?php echo e($d->descripcion); ?></textarea>
  <p><button class="btn sec">Guardar datos</button></p>
</form>
<form method="post" action="/documentos/<?php echo e($d->id); ?>/vigencia" onsubmit="return confirm('¿Cambiar el estado de vigencia?')"><?php echo csrf_field(); ?> <button class="btn sec"><?php echo e($d->vigente ? 'Marcar como obsoleto' : 'Volver a marcar como vigente'); ?></button></form>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\quantum-sgi\resources\views/documentos/show.blade.php ENDPATH**/ ?>