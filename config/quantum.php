<?php

return [
    // Áreas del sistema de gestión. 'general' agrupa lo transversal (matrices, políticas).
    'areas' => [
        'logistica' => 'Logística',
        'comercial' => 'Comercial',
        'gerencia_tecnica' => 'Gerencia Técnica',
        'laboratorio' => 'Laboratorio',
        'general' => 'General',
    ],

    'tipos_documento' => [
        'procedimiento' => 'Procedimiento',
        'formato' => 'Formato',
        'instructivo' => 'Instructivo',
        'politica' => 'Política / manual',
        'otro' => 'Otro',
    ],

    'tipos_firma' => [
        'registro' => 'Registro',
        'compromiso' => 'Compromiso',
        'autorizacion' => 'Autorización de trabajo',
        'asistencia' => 'Asistencia a capacitación',
        'otro' => 'Otro',
    ],

    'frecuencias' => ['mensual' => 'Mensual', 'trimestral' => 'Trimestral', 'semestral' => 'Semestral', 'anual' => 'Anual'],

    'estados_caso' => ['abierto' => 'Abierto', 'en_tratamiento' => 'En tratamiento', 'cerrado' => 'Cerrado'],

    // Roles (un usuario puede tener varios). 've' alimenta la ayuda de la pantalla de usuarios.
    'roles' => [
        'admin' => ['nombre' => 'Administrador', 'descripcion' => 'Todo el sistema y la gestión de usuarios.', 've' => ['Todas las pantallas', 'Usuarios, roles y áreas']],
        'calidad' => ['nombre' => 'Gestor del sistema', 'descripcion' => 'Administra el sistema de gestión.', 've' => ['Sube y actualiza documentos y matrices', 'Programa capacitaciones y solicitudes de firma', 'Define objetivos y gestiona TNC, quejas y encuestas']],
        'colaborador' => ['nombre' => 'Colaborador', 'descripcion' => 'Consulta documentos, firma y registra.', 've' => ['Consulta documentos y matrices', 'Firma registros y compromisos', 'Registra TNC y quejas, y su seguimiento', 'Registra las mediciones de sus objetivos']],
        'consulta' => ['nombre' => 'Consulta', 'descripcion' => 'Solo lectura.', 've' => ['Consulta documentos, objetivos y registros', 'No puede modificar nada']],
    ],
];
