'use strict';

document.addEventListener('DOMContentLoaded', () => {
    const inputNombre  = document.getElementById('filtro-nombre');
    const selectEstado = document.getElementById('filtro-estado');
    const errorNombre  = document.getElementById('filtro-nombre-error');
    const tbody        = document.getElementById('naves-body');
    const mensaje      = document.getElementById('mensaje-consulta');
    const formFiltros  = document.getElementById('form-filtros');
    if (!inputNombre || !selectEstado || !tbody || !mensaje) return;

    const ESTADOS = ['', 'Disponible', 'En misión', 'Mantenimiento'];
    const MAX_NOMBRE = 50;
    const PATRON_NOMBRE = /^[\p{L}\p{N} .\-]*$/u;

    let temporizador = null;
    let controlador = null; // AbortController de la última solicitud

    const aviso = sessionStorage.getItem('avisoNaves');
    if (aviso) {
        mostrarMensaje(aviso, 'success');
        sessionStorage.removeItem('avisoNaves');
    }

    // El formulario de filtros nunca recarga la página.
    formFiltros?.addEventListener('submit', (evento) => {
        evento.preventDefault();
        cargarNaves();
    });

    selectEstado.addEventListener('change', () => cargarNaves());

    inputNombre.addEventListener('input', () => {
        clearTimeout(temporizador);
        if (!validarNombre()) return;          // validación en tiempo real
        temporizador = setTimeout(cargarNaves, 300);
    });

    cargarNaves(); // consulta inicial

    function validarNombre() {
        const valor = inputNombre.value.trim();
        let error = '';
        if ([...valor].length > MAX_NOMBRE) {
            error = 'El nombre admite máximo 50 caracteres.';
        } else if (!PATRON_NOMBRE.test(valor)) {
            error = 'Use solo letras, números, espacios, punto y guion.';
        }
        errorNombre.textContent = error;
        inputNombre.setAttribute('aria-invalid', error ? 'true' : 'false');
        return error === '';
    }

    function validarEstado() {
        return ESTADOS.includes(selectEstado.value);
    }

    async function cargarNaves() {
        if (!validarNombre()) return;
        if (!validarEstado()) {
            mostrarMensaje('El estado seleccionado no es válido.', 'danger');
            return;
        }

        // Cancela una búsqueda anterior que aún no haya respondido.
        controlador?.abort();
        controlador = new AbortController();

        const parametros = new URLSearchParams({
            route: 'naves/listar',
            estado: selectEstado.value,
            nombre: inputNombre.value.trim(),
        });
        mostrarMensaje('Consultando naves…', 'info');

        try {
            const respuesta = await fetch('index.php?' + parametros.toString(), {
                headers: { 'Accept': 'application/json' },
                signal: controlador.signal,
            });

            if (respuesta.status === 401) {
                window.location.href = 'index.php?route=login';
                return;
            }

            let datos;
            try {
                datos = await respuesta.json();
            } catch {
                throw new Error('El servidor devolvió una respuesta no válida.');
            }

            if (!respuesta.ok || !datos.ok) {
                limpiarTabla();
                mostrarMensaje(datos.mensaje || 'No fue posible consultar las naves.', 'danger');
                return;
            }

            renderizarNaves(datos.naves);
        } catch (error) {
            if (error.name === 'AbortError') return; // búsqueda reemplazada
            limpiarTabla();
            mostrarMensaje(error.message || 'Error de comunicación con el servidor.', 'danger');
        }
    }

    function renderizarNaves(naves) {
        limpiarTabla();

        if (!Array.isArray(naves) || naves.length === 0) {
            const fila = tbody.insertRow();
            const celda = fila.insertCell();
            celda.colSpan = 7;
            celda.className = 'text-center text-muted';
            celda.textContent = 'No se encontraron naves con los criterios indicados.';
            mostrarMensaje('Sin coincidencias.', 'warning');
            return;
        }

        for (const nave of naves) {
            const fila = tbody.insertRow();
            agregarCelda(fila, nave.NOMBRENAVE);
            agregarCelda(fila, nave.MODELO);
            agregarCelda(fila, nave.CAPACIDAD, 'text-right');
            fila.insertCell().appendChild(crearBadgeEstado(nave.ESTADO));
            agregarCelda(fila, nave.PILOTOASIGNADO);
            agregarCelda(fila, nave.DESTINO);
            agregarCelda(fila, formatearFecha(nave.FECHASALIDA));
        }

        const total = naves.length;
        mostrarMensaje(`${total} ${total === 1 ? 'nave encontrada' : 'naves encontradas'}.`, 'info');
    }

    // textContent: los datos se muestran como texto, no como HTML.
    function agregarCelda(fila, valor, clase = '') {
        const celda = fila.insertCell();
        celda.textContent = (valor === null || valor === undefined || valor === '') ? '—' : String(valor);
        if (clase) celda.className = clase;
    }

    function crearBadgeEstado(estado) {
        const clases = {
            'Disponible': 'badge-success',
            'En misión': 'badge-primary',
            'Mantenimiento': 'badge-warning',
        };
        const badge = document.createElement('span');
        badge.className = 'badge ' + (clases[estado] || '');
        badge.textContent = estado;
        return badge;
    }

    function formatearFecha(valor) {
        if (!valor) return null;
        const [fecha, hora = ''] = String(valor).split(' ');
        const [anio, mes, dia] = fecha.split('-');
        return `${dia}/${mes}/${anio} ${hora.slice(0, 5)}`.trim();
    }

    function limpiarTabla() {
        tbody.replaceChildren();
    }

    function mostrarMensaje(texto, tipo) {
        mensaje.className = 'alert alert-' + tipo;
        mensaje.textContent = texto;
    }
});