<?php
return [
    'cors' => true, // Cambiar a false en P01 para observar el bloqueo CORS.
    // 'null' permite origen opaco de archivos locales: SOLO laboratorio en loopback.
    'origins' => ['http://127.0.0.1:5500', 'http://127.0.0.1:5501', 'null'],
];
