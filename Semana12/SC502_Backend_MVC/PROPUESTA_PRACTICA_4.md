# Propuesta de ajuste | Práctica programada 4
SC-502 Ambiente Web Cliente/Servidor | Individual | 5 %
Apertura: 26 de noviembre de 2026. Cierre: 3 de diciembre de 2026, 18:00 (antes de clase).

## Objetivo
Utilizar el proyecto MVC trabajado en clase y realizar los ajustes necesarios para implementar, mediante JavaScript, un CRUD funcional de una entidad diferente a categorias. El ejemplo docente resuelve categorias; el estudiante debe desarrollar productos.

## Requerimientos propuestos (para aprobación docente)
1. Mantener el CRUD de categorias. Crear la tabla productos con id (PK autoincremental), nombre (obligatorio, max. 100 caracteres), precio (decimal no negativo, dos decimales), existencias (entero no negativo) y categoria_id (FK a categorias). No incluir el CRUD de productos ya resuelto en el ejemplo.
2. Crear el modelo Producto y el controlador ProductoController siguiendo MVC. Reutilizar la vista JSON. Incorporar GET /productos, GET /productos/{id}, POST /productos, PUT /productos/{id}, DELETE /productos/{id}. Validar tipos, campos, existencia de categoria y reglas de negocio en el servidor. Usar PDO y consultas preparadas con MySQL/MariaDB. Evitar eliminar categorias vinculadas a productos (restricción FK; informar conflicto).
3. Construir una interfaz HTML/CSS/JS con listado, formulario para crear/editar, selección de categoria desde la API y eliminación con confirmación. Mostrar resultados y errores sin recargar la página. Usar **AJAX de jQuery o Fetch**, a eleccion; se recomienda probar ambos, pero no es requisito adicional. No basta con un formulario HTML que navegue a PHP ni con un CRUD solo en memoria.
4. Reutilizar CORS con lista de orígenes permitidos. Conservar los controles de autenticación/autorización si se parte de P03; no eliminar controles para hacer funcionar el CRUD. Como alternativa minima, P02 puede utilizarse exclusivamente en entorno local, sin publicarlo. Aplicar salida segura en el DOM.
5. Comprobar crear, consultar, actualizar y eliminar; probar datos inválidos (precio negativo, existencias invalidas o categoria inexistente), y verificar persistencia tras recargar. Si se parte de P03, verificar que consulta no pueda escribir.

## Entrega propuesta
Un ZIP individual con backend, frontend, SQL de instalación (tablas categorias y productos), README con pasos, URL/puertos y datos de prueba, y enlace al repositorio GitHub en comentarios del Campus. El docente debe poder extraer, instalar y ejecutar. Incluir capturas o una breve lista de pruebas como apoyo recomendado. No subir claves reales ni tokens.

## Lista de verificacion
- Los dos modelos corresponden a las tablas y la relación es valida.
- El CRUD de productos realiza las cuatro operaciones con datos persistentes.
- La interfaz utiliza JS para llamar a la API y se actualiza sin recarga.
- Las validaciones se ejecutan en el servidor y se muestran los errores.
- Se conservan MVC y las buenas practicas de seguridad del prototipo elegido.
- El ZIP incluye los archivos necesarios para reproducir el trabajo.

Esta propuesta desarrolla el objetivo de la actividad visible en Campus; no modifica el valor, modalidad ni fecha. La ponderación por criterio requiere confirmación docente. Docker y el segundo mecanismo de consumo son ampliaciones opcionales, no requisitos obligatorios de la práctica.
