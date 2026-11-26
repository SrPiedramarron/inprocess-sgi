<?php $__env->startSection('titulo', $c->tema); ?>
<?php $__env->startSection('contenido'); ?>
<h1><?php echo e($c->tema); ?></h1>
<div class="card">
  <div class="grid">
    <div><span class="mut">Fecha</span><br><?php echo e($c->fecha->format('d/m/Y')); ?></div>
    <div><span class="mut">Área</span><br><?php echo e(config('quantum.areas.'.$c->area)); ?></div>
    <div><span class="mut">Instructor</span><br><?php echo e($c->instructor ?: '—'); ?></div>
    <div><span class="mut">Horas</span><br><?php echo e($c->horas ?: '—'); ?></div>
  </div>
  <?php if($c->descripcion): ?><p style="white-space:pre-line"><?php echo e($c->descripcion); ?></p><?php endif; ?>
  <?php $__currentLoopData = $c->adjuntos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><p style="margin:4px 0"><a href="/archivos/<?php echo e($a->id); ?>"><?php echo e($a->nombre); ?></a> <span class="mut">(<?php echo e(App\Services\Archivos::tamano($a->tamano)); ?>)</span></p><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<div class="card tabla">
  <h2>Registro de asistencia</h2>
  <?php if($c->firma): ?>
  <table>
    <tr><th>Asistente</th><th>Estado</th><th>Firmó</th></tr>
    <?php $__currentLoopData = $c->firma->firmantes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <tr><td><?php echo e($x->usuario?->name); ?></td><td><span class="badge" data-estado="<?php echo e($x->firmado_en ? 'completa' : 'pendiente'); ?>"><?php echo e($x->firmado_en ? 'Asistió' : 'Pendiente'); ?></span></td><td><?php echo e($x->firmado_en?->format('d/m/Y H:i')); ?></td></tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </table>
  <p><a href="/firmas/<?php echo e($c->firma->id); ?>">Abrir solicitud de firma</a> · <a href="/firmas/<?php echo e($c->firma->id); ?>/constancia" target="_blank">Constancia PDF</a></p>
  <?php else: ?><p class="mut">Esta capacitación no tiene asistentes registrados.</p><?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\quantum-sgi\resources\views/capacitaciones/show.blade.php ENDPATH**/ ?>