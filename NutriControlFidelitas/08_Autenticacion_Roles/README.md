# Prototipo P08 | Sesiones y permisos

**Resultado de aprendizaje:** Incorporar sesiones, hashes y permisos de nutricionista/paciente sin recargar la aplicacion.

- **Aplicación:** `proyecto/public/index.php`.
- **Diagnóstico:** `proyecto/public/diagnostico.php`.
- **Base SQL:** `nutricontrol_p08`.
- **Instalador:** `database/00_INSTALAR_TODO.sql` (destructivo para la versión).
- **Recursos:** jQuery 3.7.1 local, CSS institucional, PHP y PDO MySQL.

**URL XAMPP:** `http://localhost/NutriControlFidelitas/08_Autenticacion_Roles/proyecto/public/index.php`

**Qué agrega:** Se incorporan usuarios y asignaciones, autenticacion AJAX, sesion y autorizacion por rol para cada operacion.

## Ejecución independiente
1. Iniciar Apache/MySQL en XAMPP.
2. Importar solo el instalador SQL de esta carpeta en phpMyAdmin.
3. Abrir diagnóstico: debe indicar PDO MySQL y conexión correcta.
4. Abrir el `index.php` público de esta carpeta y realizar las pruebas indicadas.
5. Comparar `documentacion/08_DIFF_REAL_DE_CODIGO.patch` con P07.

**Límite:** uso en localhost con datos ficticios; no constituye sistema clínico real.
