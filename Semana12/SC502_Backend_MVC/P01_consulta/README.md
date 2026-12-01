# P01_consulta | Apache XAMPP

Copie SC502_Backend_MVC completo a C:\xampp\htdocs. Inicie Apache en XAMPP. PHP 8.1 o superior.

Base: http://localhost/SC502_Backend_MVC/P01_consulta/public/index.php

Consulta: http://localhost/SC502_Backend_MVC/P01_consulta/public/index.php/categorias

P01 consulta solamente; no necesita MySQL.

La carpeta public admite solo conexiones locales; app, storage, database y config.php deben devolver 403 directamente. Apache debe permitir .htaccess (AllowOverride All). Si no devuelve 403, detenga Apache y corrija la configuracion antes de continuar. Origin: null solo para laboratorio local. No publicar en Internet. Para reiniciar JSON, detener Apache y borrar storage/categorias.json si existe; conservar seed.json.
