<?php
return [
    'cors' => true, // Cambiar a false en P01 para observar el bloqueo CORS.
    // 'null' permite origen opaco de archivos locales: SOLO laboratorio en loopback.
    'origins' => ['http://127.0.0.1:5500', 'http://127.0.0.1:5501', 'null'],
    'driver' => getenv('DB_DRIVER') ?: 'json', // Cambiar a mysql para usar XAMPP.
    'dsn' => getenv('DB_DSN') ?: 'mysql:host=127.0.0.1;port=3306;dbname=sc502_categorias_p02;charset=utf8mb4',
    'user' => getenv('DB_USER') !== false ? getenv('DB_USER') : 'root',
    'password' => getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : '',
];
