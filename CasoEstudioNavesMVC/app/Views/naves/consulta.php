<section class="dashboard-hero" aria-labelledby="consulta-title">
    <p class="course-kicker">Centro de operaciones</p>
    <h1 id="consulta-title">Consulta de naves</h1>
    <p class="mb-0">Busque naves por nombre o filtre por estado. Las naves disponibles se muestran primero.</p>
</section>

<section class="card workspace-card" aria-labelledby="filtros-title">
    <div class="card-header"><h2 id="filtros-title" class="card-title mb-0">Filtros</h2></div>
    <div class="card-body">
        <form id="form-filtros" class="grid grid-2 filtros-naves" novalidate>
            <div class="form-group">
                <label for="filtro-nombre">Buscar por nombre</label>
                <input type="search" id="filtro-nombre" name="nombre" maxlength="50"
                       placeholder="Nombre de la nave" autocomplete="off"
                       aria-describedby="filtro-nombre-ayuda filtro-nombre-error">
                <small id="filtro-nombre-ayuda" class="form-help">Admite coincidencias parciales (máximo 50 caracteres).</small>
                <small id="filtro-nombre-error" class="form-error" aria-live="polite"></small>
            </div>
            <div class="form-group">
                <label for="filtro-estado">Estado</label>
                <select id="filtro-estado" name="estado" aria-describedby="filtro-estado-error">
                    <option value="">Todos los estados</option>
                    <?php foreach ($data['estados'] as $estado): ?>
                        <option value="<?= e($estado) ?>"><?= e($estado) ?></option>
                    <?php endforeach; ?>
                </select>
                <small id="filtro-estado-error" class="form-error" aria-live="polite"></small>
            </div>
        </form>
    </div>
</section>

<section class="card workspace-card" aria-labelledby="resultados-title">
    <div class="card-header naves-header">
        <h2 id="resultados-title" class="card-title mb-0">Naves registradas</h2>
        <span id="total-naves" class="badge badge-primary" aria-live="polite"></span>
    </div>
    <div class="card-body">
        <div id="mensaje-consulta" class="alert" role="status" aria-live="polite"></div>
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="tabla-naves">
                <caption class="visually-hidden">Listado de naves espaciales</caption>
                <thead>
                    <tr>
                        <th scope="col">Nombre</th>
                        <th scope="col">Modelo</th>
                        <th scope="col">Cap.</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Piloto</th>
                        <th scope="col">Destino</th>
                        <th scope="col">Fecha de salida</th>
                    </tr>
                </thead>
                <tbody id="naves-body">
                </tbody>
            </table>
        </div>
    </div>
</section>


