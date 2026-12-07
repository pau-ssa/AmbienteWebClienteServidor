<section class="login-grid" aria-labelledby="login-title">
    <div class="login-intro">
        <p class="course-kicker">Federación Galáctica / Centro de operaciones</p>
        <h1>Administración de naves espaciales</h1>
        <p>Plataforma académica para el control de la flota y sus operaciones.</p>
        <div class="intro-rule"></div>
        <p class="small">SC-502 · Ambiente Web Cliente/Servidor</p>
        <p class="small mb-0">Universidad Fidélitas</p>
    </div>
    <div class="card login-card">
        <div class="card-body">
            <p class="course-kicker">Acceso al sistema</p>
            <h2 id="login-title">Inicio de sesión</h2>
            <p>Ingrese las credenciales del usuario de laboratorio.</p>
            <?php if (isset($data['error'])): ?>
                <div class="alert alert-danger" role="alert"><?= e($data['error']) ?></div>
            <?php endif; ?>
            <form action="index.php?route=login" method="post">
                <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
                <div class="form-group">
                    <label for="usuario">Usuario</label>
                    <input type="text" id="usuario" name="usuario" maxlength="50" autocomplete="username" required value="<?= e($data['username'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="contrasena">Contraseña</label>
                    <input type="password" id="contrasena" name="contrasena" autocomplete="current-password" required>
                    <button type="button" class="btn btn-outline btn-sm password-toggle" id="toggle-password" aria-controls="contrasena" aria-pressed="false" hidden>Mostrar contraseña</button>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Ingresar</button>
            </form>
            <p class="small login-help">¿Problemas de conexión? Consulte la guía de instalación o el <a href="diagnostico.php">diagnóstico local</a>.</p>
        </div>
    </div>
</section>