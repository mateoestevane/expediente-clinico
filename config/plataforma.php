<?php

/*
| Cuenta inicial del panel /plataforma. Se usa en servidores sin terminal
| (como el plan gratuito de Render): el arranque corre
| `php artisan plataforma:crear-admin --desde-entorno`.
*/

return [
    'admin' => [
        'correo' => env('PLATAFORMA_ADMIN_CORREO'),
        'contrasena' => env('PLATAFORMA_ADMIN_CONTRASENA'),
        'nombre' => env('PLATAFORMA_ADMIN_NOMBRE', 'Administrador de la plataforma'),
    ],
];
