<?php echo e($titulo); ?>


<?php echo e($intro); ?>

<?php $__currentLoopData = $detalles ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $etiqueta => $valor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

<?php echo e($etiqueta); ?>: <?php echo e($valor); ?>

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php if(!empty($boton)): ?>

<?php echo e($boton['texto']); ?>: <?php echo e($boton['url']); ?>

<?php endif; ?>

--
Aviso automático del sistema de gestión de Quantum Calibraciones · Grupo Inprocess
<?php /**PATH C:\laragon\www\quantum-sgi\resources\views/emails/aviso-texto.blade.php ENDPATH**/ ?>