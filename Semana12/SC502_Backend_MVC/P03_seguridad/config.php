<?php
return [
    'cors' => true, // Cambiar a false en P01 para observar el bloqueo CORS.
    // 'null' permite origen opaco de archivos locales: SOLO laboratorio en loopback.
    'origins' => ['http://127.0.0.1:5500', 'http://127.0.0.1:5501', 'null'],
    'driver' => getenv('DB_DRIVER') ?: 'json', // Cambiar a mysql para usar XAMPP.
    'dsn' => getenv('DB_DSN') ?: 'mysql:host=127.0.0.1;port=3306;dbname=sc502_categorias_p03;charset=utf8mb4',
    'user' => getenv('DB_USER') !== false ? getenv('DB_USER') : 'root',
    'password' => getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : '',
    // Cuentas de prueba: nunca utilizar en produccion.
    'users' => [
        'admin' => ['rol'=>'admin', 'hash'=>'$2y$12$AX/K6N0VPjxFOFCU066K8OWAEOU620O0Yaa4tL1q/KQRtYTg0PF0K'],
        'consulta' => ['rol'=>'consulta', 'hash'=>'$2y$12$PDQKCuWqVw1BiSMY5XHcROUL/3AYQDlr9jH.sCBhnsR2ysJjEm7yW'],
    ],
];
