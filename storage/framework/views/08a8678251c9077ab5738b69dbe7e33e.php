<?php $__env->startSection('titulo','Usuarios'); ?>
<?php $__env->startSection('contenido'); ?>
<h1>Usuarios y roles</h1>
<?php $__errorArgs = ['usuario'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="card err"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

<p><a class="btn" href="/usuarios/nuevo">+ Nuevo usuario</a></p>

<div class="card tabla">
  <table>
    <tr><th>Nombre</th><th>Correo</th><th>Roles y áreas</th><th>Estado</th><th>Último acceso</th><th></th></tr>
    <?php $__currentLoopData = $usuarios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <tr>
      <td><?php echo e($x->name); ?><?php if($x->is(auth()->user())): ?><span class="mut"> (tú)</span><?php endif; ?></td>
      <td><?php echo e($x->email); ?></td>
      <td><?php $__currentLoopData = $x->roles(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span class="badge" data-estado="<?php echo e($r === 'admin' ? 'entregada' : 'aprobada'); ?>"><?php echo e($roles[$r]['nombre'] ?? $r); ?></span> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><br><?php $__currentLoopData = $x->areas(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span class="mut" style="font-size:12px"><?php echo e(config('quantum.areas.'.$a)); ?><?php if(! $loop->last): ?> · <?php endif; ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></td>
      <td>
        <?php if(! $x->activo): ?><span class="badge" data-estado="registrada">Desactivado</span>
        <?php elseif($x->cambiar_clave): ?><span class="badge" data-estado="aprobada">Clave pendiente</span>
        <?php else: ?><span class="badge" data-estado="certificada">Activo</span><?php endif; ?>
      </td>
      <td class="mut"><?php echo e($x->ultimo_acceso?->format('d/m/Y H:i') ?: 'Nunca'); ?></td>
      <td style="white-space:nowrap">
        <a href="/usuarios/<?php echo e($x->id); ?>/editar">Editar</a>
        <?php if($x->activo): ?>
          <form method="post" action="/usuarios/<?php echo e($x->id); ?>/enlace" style="display:inline" onsubmit="return confirm('¿Enviar a <?php echo e($x->email); ?> un enlace para crear su contraseña?')"><?php echo csrf_field(); ?> <button class="btn sec" style="padding:3px 9px;font-size:12px">Enviar enlace</button></form>
        <?php endif; ?>
        <?php if (! ($x->is(auth()->user()))): ?>
          <form method="post" action="/usuarios/<?php echo e($x->id); ?>/activo" style="display:inline" onsubmit="return confirm('<?php echo e($x->activo ? '¿Desactivar a '.$x->name.'? Se cerrarán sus sesiones.' : '¿Activar a '.$x->name.'?'); ?>')"><?php echo csrf_field(); ?> <button class="btn sec" style="padding:3px 9px;font-size:12px"><?php echo e($x->activo ? 'Desactivar' : 'Activar'); ?></button></form>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </table>
</div>

<div class="card">
  <h2>Qué ve y qué hace cada rol</h2>
  <p class="mut" style="margin-top:0">Un usuario puede tener varios roles; se suman sus permisos.</p>
  <div class="grid">
    <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $clave => $rol): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div>
        <p style="margin:0"><strong><?php echo e($rol['nombre']); ?></strong><br><span class="mut"><?php echo e($rol['descripcion']); ?></span></p>
        <ul style="margin:6px 0 12px;padding-left:18px;font-size:13px"><?php $__currentLoopData = $rol['ve']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($item); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\quantum-sgi\resources\views/usuarios/index.blade.php ENDPATH**/ ?>