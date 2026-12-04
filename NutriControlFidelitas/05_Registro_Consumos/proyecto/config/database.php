<?php
declare(strict_types=1);
return [
    'host' => getenv('NUTRI_DB_HOST') ?: '127.0.0.1',
    'port' => (int) (getenv('NUTRI_DB_PORT') ?: '3306'),
    'database' => DB_NAME,
    'user' => getenv('NUTRI_DB_USER') ?: 'root',
    'password' => getenv('NUTRI_DB_PASS') !== false ? getenv('NUTRI_DB_PASS') : '',
];
