<section class="dashboard-hero" aria-labelledby="asignacion-title">
    <p class="course-kicker">Centro de operaciones</p>
    <h1 id="asignacion-title">Asignación de misión</h1>
    <p class="mb-0">Seleccione una nave disponible, indique el piloto y el destino de la misión.</p>
</section>

<section class="card workspace-card" aria-labelledby="form-mision-title">
    <div class="card-header"><h2 id="form-mision-title" class="card-title mb-0">Datos de la misión</h2></div>
    <div class="card-body">
        <div id="mensaje-mision" class="alert" role="status" hidden></div>

        <form id="form-mision" action="index.php?route=naves/asignar" method="post" novalidate>
            <div class="form-group">
                <label for="idnave">Nave disponible</label>
                <select id="idnave" name="idnave" required aria-describedby="idnave-error">
                    <option value="">Cargando naves disponibles…</option>
                </select>
                <small id="idnave-error" class="form-error" aria-live="polite"></small>
            </div>

            <div class="form-group">
                <label for="piloto">Piloto asignado</label>
                <input type="text" id="piloto" name="piloto" maxlength="50" required placeholder="Nombre del piloto" autocomplete="off"  aria-describedby="piloto-ayuda piloto-error">
                <small id="piloto-ayuda" class="form-help"><span id="piloto-contador">0</span>/50 caracteres</small>
                <small id="piloto-error" class="form-error" aria-live="polite"></small>
            </div>

            <div class="form-group">
                <label for="destino">Destino</label>
                <input type="text" id="destino" name="destino" maxlength="50" required
                       placeholder="Destino de la misión" autocomplete="off"
                       aria-describedby="destino-ayuda destino-error">
                <small id="destino-ayuda" class="form-help"><span id="destino-contador">0</span>/50 caracteres</small>
                <small id="destino-error" class="form-error" aria-live="polite"></small>
            </div>

            <div class="form-group">
                <label for="fecha-salida">Fecha de salida</label>
                <input type="text" id="fecha-salida" value="Fecha y hora actuales del sistema" readonly
                       aria-describedby="fecha-ayuda">
                <small id="fecha-ayuda" class="form-help">La registra el servidor al confirmar la asignación.</small>
            </div>

            <div class="app-actions">
                <button type="submit" id="btn-asignar" class="btn btn-primary" disabled>Asignar misión</button>
                <a href="index.php?route=naves" class="btn btn-outline">Consultar naves</a>
            </div>
        </form>
    </div>
</section>

