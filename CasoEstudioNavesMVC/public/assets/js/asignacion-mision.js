'use strict';

document.addEventListener('DOMContentLoaded', () => {
    const form         = document.getElementById('form-mision');
    const selectNave   = document.getElementById('idnave');
    const inputPiloto  = document.getElementById('piloto');
    const inputDestino = document.getElementById('destino');
    const fechaSalida  = document.getElementById('fecha-salida');
    const boton        = document.getElementById('btn-asignar');
    const mensaje      = document.getElementById('mensaje-mision');
    const contadorPiloto  = document.getElementById('piloto-contador');
    const contadorDestino = document.getElementById('destino-contador');

    if (!form || !selectNave || !inputPiloto || !inputDestino || !boton || !mensaje) {
        console.error('asignacion-mision.js: faltan elementos en la vista (revise los id).');
        return;
    }

    const MAX_TEXTO = 50;
    const PATRON_TEXTO = /^[\p{L}\p{N} .,'\-]+$/u;
    const token = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    const textoBoton = boton.textContent;

    let enviando = false;

    actualizarReloj();
    setInterval(actualizarReloj, 1000);

    selectNave.addEventListener('change', validarNave);

    inputPiloto.addEventListener('input', () => {
        actualizarContador(inputPiloto, contadorPiloto);
        validarTexto(inputPiloto, 'piloto');
    });
    inputDestino.addEventListener('input', () => {
        actualizarContador(inputDestino, contadorDestino);
        validarTexto(inputDestino, 'destino');
    });
    inputPiloto.addEventListener('blur', () => validarTexto(inputPiloto, 'piloto'));
    inputDestino.addEventListener('blur', () => validarTexto(inputDestino, 'destino'));

    form.addEventListener('submit', enviarMision);

    actualizarContador(inputPiloto, contadorPiloto);
    actualizarContador(inputDestino, contadorDestino);
    cargarDisponibles();

    // GET: naves con estado Disponible(SP).
    async function cargarDisponibles() {
        selectNave.disabled = true;
        boton.disabled = true;
        selectNave.replaceChildren(new Option('Cargando naves disponibles…', ''));

        try {
            const respuesta = await fetch('index.php?route=naves/disponibles', {
                headers: { 'Accept': 'application/json' },
            });
            if (respuesta.status === 401) {
                window.location.href = 'index.php?route=login';
                return;
            }
            const datos = await leerJson(respuesta);
            if (!respuesta.ok || !datos.ok) {
                throw new Error(datos.mensaje || 'No fue posible cargar las naves disponibles.');
            }

            if (!Array.isArray(datos.naves) || datos.naves.length === 0) {
                selectNave.replaceChildren(new Option('No hay naves disponibles', ''));
                mostrarMensaje('No hay naves disponibles para asignar una misión.', 'warning');
                return;
            }

            selectNave.replaceChildren(new Option('Seleccione una nave', ''));
            for (const nave of datos.naves) {
                const texto = `${nave.NOMBRENAVE} · ${nave.MODELO} · Cap. ${nave.CAPACIDAD}`;
                const opcion = new Option(texto, String(nave.IDNAVE));
                opcion.dataset.nombre = nave.NOMBRENAVE;
                selectNave.add(opcion);
            }
            selectNave.disabled = false;
            boton.disabled = false;
        } catch (error) {
            selectNave.replaceChildren(new Option('No se pudieron cargar las naves', ''));
            mostrarMensaje(error.message || 'Error de comunicación con el servidor.', 'danger');
        }
    }

    function validarNave() {
        const valido = /^[1-9]\d*$/.test(selectNave.value);
        mostrarError(selectNave, valido ? '' : 'Seleccione una nave disponible.');
        return valido;
    }

    function validarTexto(input, campo) {
        const valor = input.value.trim();
        const largo = [...valor].length;
        let error = '';
        if (valor === '') {
            error = `El ${campo} es obligatorio.`;
        } else if (largo > MAX_TEXTO) {
            error = `El ${campo} admite máximo 50 caracteres (actual: ${largo}).`;
        } else if (!PATRON_TEXTO.test(valor)) {
            error = `El ${campo} contiene caracteres no permitidos.`;
        }
        mostrarError(input, error);
        return error === '';
    }

    // POST: asigna la misión tras validar y confirmar.
    async function enviarMision(evento) {
        evento.preventDefault();
        if (enviando) return;
        limpiarMensaje();

        const valido = [
            validarNave(),
            validarTexto(inputPiloto, 'piloto'),
            validarTexto(inputDestino, 'destino'),
        ].every(Boolean);

        if (!valido) {
            mostrarMensaje('Revise los campos marcados antes de continuar.', 'danger');
            return;
        }

        const nombreNave = selectNave.selectedOptions[0]?.dataset.nombre ?? 'la nave seleccionada';
        const piloto  = inputPiloto.value.trim();
        const destino = inputDestino.value.trim();

        // Confirmación: si se cancela, no se envía nada y no cambian los datos.
        const confirmar = window.confirm(
            `¿Confirma asignar la misión?\n\nNave: ${nombreNave}\nPiloto: ${piloto}\nDestino: ${destino}`
        );
        if (!confirmar) {
            mostrarMensaje('Operación cancelada. No se realizaron cambios.', 'info');
            return;
        }

        enviando = true;
        boton.disabled = true;
        boton.textContent = 'Asignando…';

        try {
            const respuesta = await fetch('index.php?route=naves/asignar', {
                method: 'POST',
                headers: { 'Accept': 'application/json' },
                body: new URLSearchParams({
                    _token: token,
                    idnave: selectNave.value,   // nombre que lee NavesController
                    piloto,
                    destino,
                }),
            });

            if (respuesta.status === 401) {
                window.location.href = 'index.php?route=login';
                return;
            }

            const datos = await leerJson(respuesta);

            if (respuesta.ok && datos.ok) {
                sessionStorage.setItem('avisoNaves', datos.mensaje || 'Misión asignada correctamente.');
                window.location.href = datos.redirect || 'index.php?route=naves';
                return;
            }

            // Errores por campo (422) junto a cada control.
            if (datos.errores) {
                if (datos.errores.idnave)  mostrarError(selectNave, datos.errores.idnave);
                if (datos.errores.piloto)  mostrarError(inputPiloto, datos.errores.piloto);
                if (datos.errores.destino) mostrarError(inputDestino, datos.errores.destino);
            }
            mostrarMensaje(datos.mensaje || 'No fue posible asignar la misión.', 'danger');

            // 409: la nave dejó de estar disponible → refrescar la lista.
            if (respuesta.status === 409) {
                await cargarDisponibles();
            }
        } catch (error) {
            mostrarMensaje(error.message || 'Error de comunicación con el servidor.', 'danger');
        } finally {
            enviando = false;
            boton.textContent = textoBoton;
            if (!selectNave.disabled) boton.disabled = false;
        }
    }

    async function leerJson(respuesta) {
        try {
            return await respuesta.json();
        } catch {
            throw new Error('El servidor devolvió una respuesta no válida.');
        }
    }

    function actualizarContador(input, contador) {
        if (contador) contador.textContent = [...input.value].length;
    }

    function mostrarError(control, texto) {
        const destinoError = document.getElementById(control.id + '-error');
        if (destinoError) destinoError.textContent = texto;
        control.setAttribute('aria-invalid', texto ? 'true' : 'false');
    }

    function mostrarMensaje(texto, tipo) {
        mensaje.hidden = false;
        mensaje.className = 'alert alert-' + tipo;
        mensaje.textContent = texto;
    }

    function limpiarMensaje() {
        mensaje.hidden = true;
        mensaje.textContent = '';
    }

    function actualizarReloj() {
        if (!fechaSalida) return;
        fechaSalida.value = new Date().toLocaleString('es-CR', {
            day: '2-digit', month: '2-digit', year: 'numeric',
            hour: '2-digit', minute: '2-digit',
        });
    }
});