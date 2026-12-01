# Contrato API de categorias
Base: http://localhost/SC502_Backend_MVC/<prototipo>/public/index.php. JSON en UTF-8. P01 solo GET. P02 CRUD sin login (local). P03 requiere Bearer salvo POST /sesion y OPTIONS. admin escribe; consulta solo lee.

| Metodo | Recurso | Exito | Datos |
|---|---|---|---|
| GET | /categorias | 200 | {"data":[...]} |
| GET | /categorias/1 | 200 | {"data":{"id":1,"nombre":"Papeleria","descripcion":"Material de oficina"}} |
| POST | /categorias | 201 | cuerpo JSON, data con id |
| PUT | /categorias/1 | 200 | cuerpo JSON, data actualizado |
| DELETE | /categorias/1 | 204 | sin cuerpo |
| POST | /sesion | 200 | {"usuario":"admin","clave":"AdminClase2026!"}; data con token, rol y expira_en |
| GET | /sesion | 200 | data con usuario, rol, expira |
| DELETE | /sesion | 204 | revoca token |
| OPTIONS | recurso | 204 | preflight para origen permitido |

Ejemplo de cuerpo para POST/PUT: {"nombre":"Herramientas","descripcion":"Equipo de trabajo"}. Content-Type: application/json. Nombre obligatorio (1-80 caracteres), descripcion texto (0-160), nombre unico. Errores: 400 JSON invalido, 401 no autenticado, 403 sin permiso/origen, 404 no existe, 405 metodo, 409 duplicado, 413 cuerpo grande, 415 tipo, 422 validacion, 500 interno. Cuerpo de error: {"error":"mensaje"}.

Prueba de escritura (PowerShell, P02, desde cualquier carpeta):
```powershell
$base = 'http://localhost/SC502_Backend_MVC/P02_crud/public/index.php'
$r = Invoke-RestMethod -Method Post -Uri "$base/categorias" -ContentType 'application/json' -Body '{"nombre":"Herramientas","descripcion":"Prueba"}'
$id = $r.data.id
Invoke-RestMethod -Method Put -Uri "$base/categorias/$id" -ContentType 'application/json' -Body '{"nombre":"Herramientas editadas","descripcion":"Prueba"}'
Invoke-RestMethod -Method Delete -Uri "$base/categorias/$id"
```
P03: primero POST /sesion con credenciales; enviar `Authorization: Bearer TOKEN` en cada solicitud. Las operaciones sin token devuelven 401, y las escrituras con rol consulta devuelven 403. El control existe en el backend, no solo en los botones.
