'use strict';

const formulario = document.querySelector('#ficha-form');
if (formulario) {
    formulario.addEventListener('submit', () => {
        if (formulario.checkValidity()) {
            const boton = formulario.querySelector('button[type="submit"]');
            boton.disabled = true;
            boton.textContent = 'Guardando…';
        }
    });
}
