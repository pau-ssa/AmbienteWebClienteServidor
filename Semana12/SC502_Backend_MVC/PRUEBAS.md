Pruebas de laboratorio: comprobar GET de P01, CRUD P02, login y CRUD P03, preflight OPTIONS con Origin: null; confirmar HTTP 403 al acceder directamente a config.php, storage/seed.json y app/Http.php. Abrir los clientes locales en el navegador.

Verificado con Apache 2.4 y PHP 8.4 en Linux: consultas P01, CRUD P02/P03, login y revocacion P03, preflight CORS y bloqueo HTTP 403 de carpetas privadas. En Windows, storage debe permitir escritura al usuario que ejecuta Apache. Pendiente verificar XAMPP Windows, MySQL y navegador file:/// en el equipo docente.
