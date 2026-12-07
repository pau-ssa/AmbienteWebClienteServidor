<section class="card error-card">
    <div class="card-body">
        <h1><?= e($data['title'] ?? 'Error') ?></h1>
        <p><?= e($data['message'] ?? 'Ocurrió un problema.') ?></p>
        <div class="app-actions">
            <a class="btn btn-primary" href="index.php?route=login">Cerrar Sesión</a>
            <a class="btn btn-primary" href="index.php?route=dashboard">Ir al Inicio</a>
            <a class="btn btn-outline" href="diagnostico.php">Diagnóstico local</a>
        </div>
    </div>
</section>
