<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo e($titulo); ?></title>
</head>
<body style="margin:0;padding:0;background:#f4f4f5;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" bgcolor="#f4f4f5">
  <tr><td align="center" style="padding:24px 12px;">
    <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%;max-width:600px;background:#ffffff;border-radius:10px;overflow:hidden;font-family:Montserrat,'Avenir Next',Avenir,Arial,Helvetica,sans-serif;color:#231f20;">
      <tr><td bgcolor="#231f20" style="padding:22px 28px;border-bottom:4px solid #ee7d00;">
        <img src="<?php echo e(config('app.url')); ?>/img/email-logo.png" width="220" height="66" alt="Quantum Calibraciones" style="display:block;border:0;height:auto;max-width:220px;">
      </td></tr>
      <tr><td style="padding:28px 28px 8px;">
        <h1 style="margin:0 0 6px;font-size:22px;line-height:1.3;font-weight:800;color:#231f20;"><?php echo e($titulo); ?></h1>
        <table role="presentation" cellpadding="0" cellspacing="0" border="0"><tr><td width="44" height="4" bgcolor="#ee7d00" style="font-size:0;line-height:0;border-radius:2px;">&nbsp;</td></tr></table>
        <p style="margin:18px 0 0;font-size:15px;line-height:1.6;color:#231f20;"><?php echo e($intro); ?></p>
      </td></tr>
      <?php if(!empty($detalles)): ?>
      <tr><td style="padding:12px 28px 4px;">
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-top:1px solid #e4e4e5;">
          <?php $__currentLoopData = $detalles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $etiqueta => $valor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <tr>
            <td width="38%" valign="top" style="padding:10px 8px 10px 0;border-bottom:1px solid #e4e4e5;font-size:11px;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:#6b6d6d;"><?php echo e($etiqueta); ?></td>
            <td valign="top" style="padding:10px 0;border-bottom:1px solid #e4e4e5;font-size:14px;line-height:1.5;color:#231f20;"><?php echo nl2br(e($valor)); ?></td>
          </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </table>
      </td></tr>
      <?php endif; ?>
      <?php if(!empty($boton)): ?>
      <tr><td style="padding:22px 28px 30px;">
        <table role="presentation" cellpadding="0" cellspacing="0" border="0"><tr>
          <td bgcolor="#ee7d00" style="border-radius:7px;"><a href="<?php echo e($boton['url']); ?>" style="display:inline-block;padding:12px 26px;font-family:Montserrat,'Avenir Next',Arial,sans-serif;font-size:14px;font-weight:700;color:#231f20;text-decoration:none;"><?php echo e($boton['texto']); ?></a></td>
        </tr></table>
      </td></tr>
      <?php endif; ?>
      <tr><td bgcolor="#f9f9f9" style="padding:16px 28px;border-top:1px solid #e4e4e5;font-size:12px;line-height:1.5;color:#868888;">
        Aviso automático del sistema de gestión de Quantum Calibraciones · Grupo Inprocess.<br>
        <a href="https://quantumcalibraciones.com" style="color:#b85f00;text-decoration:none;">quantumcalibraciones.com</a>
      </td></tr>
    </table>
  </td></tr>
</table>
</body>
</html>
<?php /**PATH C:\laragon\www\quantum-sgi\resources\views/emails/aviso.blade.php ENDPATH**/ ?>