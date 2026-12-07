const panel = document.querySelector('#panel-mapa');
let solicitud;
document.querySelectorAll('[data-nodo]').forEach(enlace => {
    enlace.addEventListener('click', async evento => {
        if (evento.ctrlKey || evento.shiftKey || evento.metaKey) return;
        evento.preventDefault();
        solicitud?.abort();
        solicitud = new AbortController();
        const datos = document.querySelector('#datos-nodo');
        panel.hidden = false;
        datos.textContent = 'Cargando evidencia…';
        document.querySelector('#abrir-detalle').href = enlace.href;
        panel.scrollIntoView();
        try {
            const respuesta = await fetch(enlace.href, {signal: solicitud.signal});
            if (!respuesta.ok) throw new Error();
            const detalle = new DOMParser().parseFromString(await respuesta.text(), 'text/html');
            datos.replaceChildren(...detalle.querySelectorAll('main h1, main section.card, main .empty'));
        } catch (error) {
            if (error.name !== 'AbortError') datos.textContent = 'No se pudo cargar la evidencia.';
        }
    });
});
