<?php

return [

    // Primer usuario del panel. Solo se usa en "php artisan db:seed" si no hay usuarios.
    'admin' => [
        'name' => env('ADMIN_NAME', 'Administrador'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

];
