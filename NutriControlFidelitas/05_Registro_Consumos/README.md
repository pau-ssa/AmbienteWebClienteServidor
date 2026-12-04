# Prototipo P05 | Registro de consumos

**Resultado de aprendizaje:** Registrar consumos reales ficticios mediante entradas HTML y formularios AJAX con doble validacion.

- **Aplicación:** `proyecto/public/index.php`.
- **Diagnóstico:** `proyecto/public/diagnostico.php`.
- **Base SQL:** `nutricontrol_p05`.
- **Instalador:** `database/00_INSTALAR_TODO.sql` (destructivo para la versión).
- **Recursos:** jQuery 3.7.1 local, CSS institucional, PHP y PDO MySQL.

**URL XAMPP:** `http://localhost/NutriControlFidelitas/05_Registro_Consumos/proyecto/public/index.php`

**Qué agrega:** Se agrega la tabla consumos, formulario de entradas y el modelo para registrar alimentos consumidos.

## Ejecución independiente
1. Iniciar Apache/MySQL en XAMPP.
2. Importar solo el instalador SQL de esta carpeta en phpMyAdmin.
3. Abrir diagnóstico: debe indicar PDO MySQL y conexión correcta.
4. Abrir el `index.php` público de esta carpeta y realizar las pruebas indicadas.
5. Comparar `documentacion/08_DIFF_REAL_DE_CODIGO.patch` con P04.

**Límite:** uso en localhost con datos ficticios; no constituye sistema clínico real.
