<!doctype html>
<html lang="es"><head><meta charset="utf-8">
<style>
body{font-family:DejaVu Sans,sans-serif;font-size:11px;color:#231f20}
h1{font-size:17px;margin:0 0 4px}
.barra{border-bottom:4px solid #ee7d00;padding-bottom:8px;margin-bottom:16px;font-size:12px;color:#868888}
table{width:100%;border-collapse:collapse;margin-top:10px}
th,td{border:1px solid #ccc;padding:6px;text-align:left;vertical-align:top}
th{background:#f1f1f1;font-size:10px;text-transform:uppercase}
.h{font-size:9px;word-break:break-all;color:#555}
</style></head>
<body>
<div class="barra"><strong style="color:#ee7d00">QUANTUM CALIBRACIONES</strong> · Constancia de firma virtual</div>
<h1><?php echo e($f->titulo); ?></h1>
<p>Tipo: <?php echo e(config('quantum.tipos_firma.'.$f->tipo) ?? $f->tipo); ?> · Solicitado por <?php echo e($f->solicitante?->name); ?> el <?php echo e($f->created_at->format('d/m/Y H:i')); ?></p>
<?php if($f->descripcion): ?><p style="white-space:pre-line"><?php echo e($f->descripcion); ?></p><?php endif; ?>
<?php if($f->archivo_nombre): ?><p>Archivo: <?php echo e($f->archivo_nombre); ?><br><span class="h">SHA-256 del archivo: <?php echo e($f->archivo_hash); ?></span></p><?php endif; ?>
<p class="h">Huella del contenido (SHA-256): <?php echo e($f->huella); ?></p>
<table>
  <tr><th>Firmante</th><th>Fecha y hora</th><th>IP</th><th>Sello de la firma (SHA-256)</th></tr>
  <?php $__currentLoopData = $f->firmantes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <tr><td><?php echo e($x->usuario?->name); ?></td><td><?php echo e($x->firmado_en ? $x->firmado_en->format('d/m/Y H:i:s') : 'PENDIENTE'); ?></td><td><?php echo e($x->ip); ?></td><td class="h"><?php echo e($x->sello); ?></td></tr>
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</table>
<p class="h" style="margin-top:14px">Cada firmante confirmó su identidad con su contraseña personal en el sistema de gestión. El sello es SHA-256 de huella|usuario|fecha. Constancia generada el <?php echo e(now()->format('d/m/Y H:i')); ?>.</p>
</body></html>
<?php /**PATH C:\laragon\www\quantum-sgi\resources\views/firmas/constancia.blade.php ENDPATH**/ ?>