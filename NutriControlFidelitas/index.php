<!doctype html>
<html lang="es">

<head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width,initial-scale=1">
      <title>NutriControl | Laboratorio SC-502</title>
      <link rel="stylesheet" href="launcher.css">
</head>

<body>
      <header>
            <div class="wrap">
                  <div class="overline">UNIVERSIDAD FIDÉLITAS · SC-502</div>
                  <h1>NutriControl</h1>
                  <p class="subtitle">Laboratorio progresivo de PHP MVC, MySQL y jQuery/AJAX.</p>
                  <p>Ocho versiones autónomas con vistas parciales generadas en el servidor y navegación sin recarga.</p>
            </div>
      </header>
      <main class="wrap">
            <h2>Seleccionar un prototipo</h2>
            <p class="lead">Antes de abrir, importe el archivo SQL propio de la etapa. Consulte los diagnósticos.</p>
            <section class="cards" aria-label="Prototipos">
                  <article class="card"><span class="pill">P01</span>
                        <h3>SPA MVC y AJAX</h3>
                        <p>Carga unica del index y consulta MySQL</p>
                        <div class="links"><a class="primary" href="01_SPA_MVC_AJAX/proyecto/public/index.php">Abrir P01</a>
                              <a href="01_SPA_MVC_AJAX/proyecto/public/diagnostico.php">Diagnóstico</a>
                        </div>
                  </article>
                  <article class="card"><span class="pill">P02</span>
                        <h3>Expedientes de pacientes</h3>
                        <p>Navegacion por expediente sin recarga</p>
                        <div class="links"><a class="primary" href="02_Expedientes_Pacientes/proyecto/public/index.php">Abrir P02</a>
                              <a href="02_Expedientes_Pacientes/proyecto/public/diagnostico.php">Diagnóstico</a>
                        </div>
                  </article>
                  <article class="card"><span class="pill">P03</span>
                        <h3>Registro de mediciones</h3>
                        <p>Guardar pesos y medidas con PHP/PDO</p>
                        <div class="links"><a class="primary" href="03_Mediciones_MySQL/proyecto/public/index.php">Abrir P03</a>
                              <a href="03_Mediciones_MySQL/proyecto/public/diagnostico.php">Diagnóstico</a>
                        </div>
                  </article>
                  <article class="card"><span class="pill">P04</span>
                        <h3>Plan alimentario</h3>
                        <p>Consultas y asignacion de planes persistentes</p>
                        <div class="links"><a class="primary" href="04_Plan_Alimentario/proyecto/public/index.php">Abrir P04</a>
                              <a href="04_Plan_Alimentario/proyecto/public/diagnostico.php">Diagnóstico</a>
                        </div>
                  </article>
                  <article class="card"><span class="pill">P05</span>
                        <h3>Registro de consumos</h3>
                        <p>Formularios AJAX y validacion en el servidor</p>
                        <div class="links"><a class="primary" href="05_Registro_Consumos/proyecto/public/index.php">Abrir P05</a>
                              <a href="05_Registro_Consumos/proyecto/public/diagnostico.php">Diagnóstico</a>
                        </div>
                  </article>
                  <article class="card"><span class="pill">P06</span>
                        <h3>Historial dinamico</h3>
                        <p>Append, prepend, filtros y eliminacion</p>
                        <div class="links"><a class="primary" href="06_Historial_Dinamico/proyecto/public/index.php">Abrir P06</a>
                              <a href="06_Historial_Dinamico/proyecto/public/diagnostico.php">Diagnóstico</a>
                        </div>
                  </article>
                  <article class="card"><span class="pill">P07</span>
                        <h3>Edicion y estilos</h3>
                        <p>Modal HTML, actualizacion y CSS con jQuery</p>
                        <div class="links"><a class="primary" href="07_Edicion_y_Estilos/proyecto/public/index.php">Abrir P07</a>
                              <a href="07_Edicion_y_Estilos/proyecto/public/diagnostico.php">Diagnóstico</a>
                        </div>
                  </article>
                  <article class="card"><span class="pill">P08</span>
                        <h3>Sesiones y permisos</h3>
                        <p>Login AJAX y autorizacion por rol</p>
                        <div class="links"><a class="primary" href="08_Autenticacion_Roles/proyecto/public/index.php">Abrir P08</a>
                              <a href="08_Autenticacion_Roles/proyecto/public/diagnostico.php">Diagnóstico</a>
                        </div>
                  </article>
            </section>
            <section class="note">
                  <h2>Inicio recomendado</h2>
                  <p>Coloque la carpeta en <code>C:\xampp\htdocs\NutriControlFidelitas</code>.
                        Inicie Apache y MySQL. Importe el <code>database/00_INSTALAR_TODO.sql</code> de la versión elegida.
                  </p>
                  <p><strong>Seguridad:</strong> laboratorio exclusivamente local con identidades y planes ficticios.
                        No utilizar datos clínicos reales. P01-P07 no incluyen autenticación; P08 incorpora permisos didácticos.</p>
            </section>
      </main>
      <footer>
            <div class="wrap">SC-502 · Ambiente Web Cliente/Servidor · Material docente</div>
      </footer>
</body>

</html>