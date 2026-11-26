<?php $__env->startSection('titulo', $u->exists ? 'Editar usuario' : 'Nuevo usuario'); ?>
<?php $__env->startSection('contenido'); ?>
<h1><?php echo e($u->exists ? 'Editar usuario' : 'Nuevo usuario'); ?></h1>
<form method="post" action="<?php echo e($u->exists ? '/usuarios/'.$u->id : '/usuarios'); ?>" class="card">
  <?php echo csrf_field(); ?>
  <div class="grid">
    <div><label>Nombre</label><input name="name" value="<?php echo e(old('name', $u->name)); ?>" required></div>
    <div><label>Correo (es su usuario)</label><input type="email" name="email" value="<?php echo e(old('email', $u->email)); ?>" required></div>
  </div>

  <h2 style="margin-top:18px">Roles</h2>
  <?php ($marcados = old('roles', $u->roles())); ?>
  <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $clave => $rol): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <label style="display:block;color:inherit;font-size:14px;margin:8px 0">
      <input type="checkbox" name="roles[]" value="<?php echo e($clave); ?>" style="width:auto" <?php if(in_array($clave, $marcados)): echo 'checked'; endif; ?>>
      <strong><?php echo e($rol['nombre']); ?></strong> — <span class="mut"><?php echo e($rol['descripcion']); ?></span>
    </label>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  <?php $__errorArgs = ['roles'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="err"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

  <h2 style="margin-top:18px">Áreas</h2>
  <p class="mut" style="margin-top:0;font-size:13px">Recibe los avisos de cambios en los documentos de estas áreas.</p>
  <?php ($areasU = old('areas', $u->areas())); ?>
  <?php $__currentLoopData = config('quantum.areas'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $clave => $nombre): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php if($clave === 'general') continue; ?>
    <label style="display:inline-block;color:inherit;font-size:14px;margin:4px 16px 4px 0"><input type="checkbox" name="areas[]" value="<?php echo e($clave); ?>" style="width:auto" <?php if(in_array($clave, $areasU)): echo 'checked'; endif; ?>> <?php echo e($nombre); ?></label>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

  <?php if (! ($u->exists)): ?>
    <label style="display:block;color:inherit;font-size:14px;margin-top:14px"><input type="checkbox" name="invitar" value="1" style="width:auto" checked> Enviarle un correo para que cree su contraseña</label>
  <?php endif; ?>
  <p><button class="btn"><?php echo e($u->exists ? 'Guardar cambios' : 'Crear usuario'); ?></button> <a href="/usuarios" style="margin-left:12px">Cancelar</a></p>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\quantum-sgi\resources\views/usuarios/form.blade.php ENDPATH**/ ?>