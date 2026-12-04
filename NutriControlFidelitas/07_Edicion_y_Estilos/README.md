# Prototipo P07 | Edicion y estilos

**Resultado de aprendizaje:** Cargar modal como HTML parcial, modificar mediciones y aplicar clases, atributos y CSS mediante jQuery.

- **Aplicación:** `proyecto/public/index.php`.
- **Diagnóstico:** `proyecto/public/diagnostico.php`.
- **Base SQL:** `nutricontrol_p07`.
- **Instalador:** `database/00_INSTALAR_TODO.sql` (destructivo para la versión).
- **Recursos:** jQuery 3.7.1 local, CSS institucional, PHP y PDO MySQL.

**URL XAMPP:** `http://localhost/NutriControlFidelitas/07_Edicion_y_Estilos/proyecto/public/index.php`

**Qué agrega:** Se agrega edicion mediante modal PHP por AJAX y efecto visual con atributos, clases y estilos.

## Ejecución independiente
1. Iniciar Apache/MySQL en XAMPP.
2. Importar solo el instalador SQL de esta carpeta en phpMyAdmin.
3. Abrir diagnóstico: debe indicar PDO MySQL y conexión correcta.
4. Abrir el `index.php` público de esta carpeta y realizar las pruebas indicadas.
5. Comparar `documentacion/08_DIFF_REAL_DE_CODIGO.patch` con P06.

**Límite:** uso en localhost con datos ficticios; no constituye sistema clínico real.
