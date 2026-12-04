// Comportamiento de interfaz del login. No implementa los módulos evaluados.
'use strict';

document.addEventListener('DOMContentLoaded', () => {
    const password = document.getElementById('contrasena');
    const toggle = document.getElementById('toggle-password');
    if (!password || !toggle) return;

    toggle.hidden = false;
    toggle.addEventListener('click', () => {
        const visible = password.type === 'password';
        password.type = visible ? 'text' : 'password';
        toggle.textContent = visible ? 'Ocultar contraseña' : 'Mostrar contraseña';
        toggle.setAttribute('aria-pressed', String(visible));
    });
});
