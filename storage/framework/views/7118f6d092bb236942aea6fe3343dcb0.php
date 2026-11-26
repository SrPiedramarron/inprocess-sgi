<div class="grid">
  <div><label>Cliente / empresa</label><input name="cliente" value="<?php echo e(old('cliente')); ?>" required></div>
  <div><label>Contacto (nombre o correo)</label><input name="contacto" value="<?php echo e(old('contacto')); ?>"></div>
  <div><label>Servicio recibido</label><input name="servicio" value="<?php echo e(old('servicio')); ?>" placeholder="Calibración de manómetros"></div>
</div>
<?php $__currentLoopData = ['calidad' => 'Calidad del servicio', 'plazo' => 'Cumplimiento del plazo de entrega', 'atencion' => 'Atención y trato recibido', 'recomendaria' => 'Nos recomendaría a otras empresas']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<label><?php echo e($n); ?> (1 = muy mala, 5 = excelente)</label>
<div class="nota"><?php for($i = 1; $i <= 5; $i++): ?><label><input type="radio" name="<?php echo e($k); ?>" value="<?php echo e($i); ?>" <?php if(old($k) == $i): echo 'checked'; endif; ?> required> <?php echo e($i); ?></label><?php endfor; ?></div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<label>Comentarios y sugerencias</label><textarea name="comentarios" rows="3"><?php echo e(old('comentarios')); ?></textarea>
<?php /**PATH C:\laragon\www\quantum-sgi\resources\views/encuestas/_campos.blade.php ENDPATH**/ ?>