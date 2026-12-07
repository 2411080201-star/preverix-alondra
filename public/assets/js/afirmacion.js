'use strict';
const tipo = document.querySelector('#tipo');
const sujeto = document.querySelector('#sujeto');
const fuente = document.querySelector('#fuente');
const vigencia = document.querySelector('#vigencia');
const justificacion = document.querySelector('#justificacion');
function actualizar() {
    if (tipo && sujeto) {
        for (const opcion of sujeto.options) {
            if (!opcion.value) continue;
            opcion.hidden = opcion.dataset.tipo !== tipo.value;
            opcion.disabled = opcion.hidden;
        }
        if (sujeto.selectedOptions[0]?.disabled) sujeto.value = '';
    }
    if (vigencia && justificacion) justificacion.required = vigencia.value === 'VIG-1';
    if (fuente && sujeto) {
        const simulada = sujeto.selectedOptions[0]?.dataset.simulada === '1';
        fuente.setCustomValidity(simulada && fuente.selectedOptions[0]?.dataset.simulada === '0' ? 'Un sujeto simulado requiere una fuente simulada.' : '');
    }
}
for (const elemento of [tipo, sujeto, fuente, vigencia]) elemento?.addEventListener('change', actualizar);
actualizar();
