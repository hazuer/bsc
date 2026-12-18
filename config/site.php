<?php

return [

    // Copia de pruebas: pedir a los buscadores que no la indexen (SITE_NOINDEX=true en .env).
    'noindex' => (bool) env('SITE_NOINDEX', false),

    // Primer usuario del panel. Solo se usa en "php artisan db:seed" si no hay usuarios.
    'admin' => [
        'name' => env('ADMIN_NAME', 'Administrador'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

];
