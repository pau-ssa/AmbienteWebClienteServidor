# SC-502 | Backend MVC para Apache de XAMPP

1. Extraiga el ZIP. Copie la carpeta SC502_Backend_MVC completa en C:\xampp\htdocs.
2. En XAMPP Control Panel, inicie Apache. PHP 8.1 o superior.
3. Abra las direcciones indicadas abajo. No necesita iniciar.bat ni php -S.
4. Compruebe que config.php, app/Http.php y storage/seed.json devuelven 403 en cada prototipo. Si no, detenga Apache; verifique AllowOverride All en el bloque Directory de htdocs de httpd.conf y reinicie Apache. No exponga estas APIs en Internet.
5. Abra el index.html del ZIP de frontend local actualizado, desde cualquier carpeta del equipo.

- P01: http://localhost/SC502_Backend_MVC/P01_consulta/public/index.php
- P02: http://localhost/SC502_Backend_MVC/P02_crud/public/index.php
- P03: http://localhost/SC502_Backend_MVC/P03_seguridad/public/index.php

JSON por defecto, MySQL opcional (P02 y P03). Consulte README de cada prototipo. P03 usa tokens Bearer. Si Apache usa otro puerto, cambie las URL de assets/config.js en frontend.
