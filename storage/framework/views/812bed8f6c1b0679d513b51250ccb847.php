<?php ($tnc = $tipo === 'tnc'); ?>
<?php ($base = $tnc ? '/tnc' : '/quejas'); ?>
<?php $__env->startSection('titulo', $c->codigo); ?>
<?php $__env->startSection('contenido'); ?>
<?php ($e = auth()->user()->escribe()); ?>
<h1><?php echo e($c->codigo); ?> · <?php echo e($c->titulo); ?> <span class="badge" data-estado="<?php echo e($c->estado); ?>"><?php echo e(config('quantum.estados_caso.'.$c->estado)); ?></span></h1>
<div class="card">
  <div class="grid">
    <div><span class="mut">Fecha</span><br><?php echo e($c->fecha->format('d/m/Y')); ?></div>
    <div><span class="mut">Área</span><br><?php echo e(config('quantum.areas.'.$c->area) ?: '—'); ?></div>
    <?php if($tnc): ?><div><span class="mut">Detectado por</span><br><?php echo e($c->detectado_por ?: '—'); ?></div>
    <?php else: ?><div><span class="mut">Cliente</span><br><?php echo e($c->cliente); ?></div><div><span class="mut">Contacto</span><br><?php echo e($c->contacto ?: '—'); ?></div><?php endif; ?>
    <div><span class="mut">Plazo</span><br><?php echo e($c->fecha_limite?->format('d/m/Y') ?: '—'); ?><?php if($c->vencido()): ?> <span class="badge" data-estado="vencido">Vencido</span><?php endif; ?></div>
    <div><span class="mut">Cierre</span><br><?php echo e($c->fecha_cierre?->format('d/m/Y') ?: '—'); ?></div>
  </div>
  <p style="white-space:pre-line"><?php echo e($c->descripcion); ?></p>
  <?php $__currentLoopData = $c->adjuntos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><p style="margin:4px 0"><a href="/archivos/<?php echo e($a->id); ?>"><?php echo e($a->nombre); ?></a> <span class="mut">(<?php echo e(App\Services\Archivos::tamano($a->tamano)); ?>)</span></p><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<form method="post" action="<?php echo e($base); ?>/<?php echo e($c->id); ?>/tratar" class="card">
  <?php echo csrf_field(); ?>
  <h2>Tratamiento</h2>
  <fieldset <?php if(! $e): echo 'disabled'; endif; ?> style="border:0;padding:0;margin:0">
  <?php if($tnc): ?><label>Acción inmediata / contención</label><textarea name="contencion" rows="2"><?php echo e(old('contencion', $c->contencion)); ?></textarea><?php endif; ?>
  <label>Análisis de causa</label><textarea name="causa" rows="2"><?php echo e(old('causa', $c->causa)); ?></textarea>
  <label>Acción correctiva / de tratamiento</label><textarea name="accion" rows="2"><?php echo e(old('accion', $c->accion)); ?></textarea>
  <?php if (! ($tnc)): ?><label>Respuesta dada al cliente</label><textarea name="respuesta" rows="2"><?php echo e(old('respuesta', $c->respuesta)); ?></textarea><?php endif; ?>
  <div class="grid">
    <div><label>Responsable</label><select name="responsable_id"><option value="">—</option><?php $__currentLoopData = $usuarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($x->id); ?>" <?php if(old('responsable_id', $c->responsable_id) == $x->id): echo 'selected'; endif; ?>><?php echo e($x->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
    <div><label>Fecha límite</label><input type="date" name="fecha_limite" value="<?php echo e(old('fecha_limite', $c->fecha_limite?->toDateString())); ?>"></div>
    <div><label>Estado</label><select name="estado"><?php $__currentLoopData = config('quantum.estados_caso'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($k); ?>" <?php if(old('estado', $c->estado) === $k): echo 'selected'; endif; ?>><?php echo e($n); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
  </div>
  <?php if($e): ?><p><button class="btn">Guardar tratamiento</button></p><?php endif; ?>
  </fieldset>
</form>

<div class="card">
  <h2>Seguimiento</h2>
  <?php $__currentLoopData = $c->seguimientos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <div class="hist"><strong><?php echo e($s->usuario?->name); ?></strong> <span class="mut">· <?php echo e($s->created_at->format('d/m/Y H:i')); ?></span><br><span style="white-space:pre-line"><?php echo e($s->texto); ?></span></div>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  <?php if($e): ?>
  <form method="post" action="<?php echo e($base); ?>/<?php echo e($c->id); ?>/seguimiento" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <label>Agregar un avance o nota</label><textarea name="texto" rows="2" required></textarea>
    <label>Adjuntar evidencias</label><input type="file" name="adjuntos[]" multiple>
    <p><button class="btn sec">Agregar</button></p>
  </form>
  <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\quantum-sgi\resources\views/casos/show.blade.php ENDPATH**/ ?>