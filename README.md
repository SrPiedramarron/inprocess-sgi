# Quantum Gestión

Sistema de gestión (documentos, capacitaciones, firmas, objetivos, TNC, quejas, encuestas, matrices).

- Desarrollo: php artisan migrate; php artisan sgi:admin correo nombre; php artisan serve
- Recordatorios diarios: cron `* * * * * php artisan schedule:run`
- Correo: MAIL_MAILER=brevo + BREVO_API_KEY (igual que quantum-lab)
- Archivos privados en storage/app/private
