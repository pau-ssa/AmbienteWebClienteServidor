# P02_crud | Apache XAMPP

Copie SC502_Backend_MVC completo a C:\xampp\htdocs. Inicie Apache en XAMPP. PHP 8.1 o superior.

Base: http://localhost/SC502_Backend_MVC/P02_crud/public/index.php

Consulta: http://localhost/SC502_Backend_MVC/P02_crud/public/index.php/categorias

Por defecto JSON. Para MySQL, iniciar MySQL en XAMPP e importar database/instalar.sql mediante phpMyAdmin. En config.php cambiar el valor por defecto de driver de json a mysql; revisar DSN, usuario y clave. La base se llama sc502_categorias_p02. No utilizar datos reales.

La carpeta public admite solo conexiones locales; app, storage, database y config.php deben devolver 403 directamente. Apache debe permitir .htaccess (AllowOverride All). Si no devuelve 403, detenga Apache y corrija la configuracion antes de continuar. Origin: null solo para laboratorio local. No publicar en Internet. Para reiniciar JSON, detener Apache y borrar storage/categorias.json si existe; conservar seed.json.
