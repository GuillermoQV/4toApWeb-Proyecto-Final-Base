(() => {
  'use strict';

  const tabla = document.querySelector('[data-rec-escenas-tabla]');
  if (!tabla) return;

  const cuerpo = tabla.querySelector('tbody');
  const mensaje = document.querySelector('[data-rec-orden-mensaje]');
  let movimientoEnCurso = false;

  const actualizarOrdenVisual = () => {
    const filas = [...cuerpo.querySelectorAll('tr[id^="escena-"]')];
    filas.forEach((fila, indice) => {
      const numero = fila.querySelector('.rec-escenas-numero-valor');
      if (numero) numero.textContent = String(indice + 1);

      const subir = fila.querySelector('button[name="accion_orden"][value="subir"]');
      const bajar = fila.querySelector('button[name="accion_orden"][value="bajar"]');
      if (subir) subir.disabled = indice === 0;
      if (bajar) bajar.disabled = indice === filas.length - 1;
    });
  };

  cuerpo.addEventListener('submit', async (evento) => {
    const formulario = evento.target.closest('[data-rec-orden-form]');
    if (!formulario) return;
    evento.preventDefault();
    if (movimientoEnCurso) return;

    const boton = evento.submitter;
    if (!boton || !['subir', 'bajar'].includes(boton.value) || boton.disabled) return;

    const fila = formulario.closest('tr');
    const vecina = boton.value === 'subir' ? fila.previousElementSibling : fila.nextElementSibling;
    if (!vecina) return;

    const datos = new FormData(formulario);
    datos.set('accion_orden', boton.value);
    movimientoEnCurso = true;
    tabla.setAttribute('aria-busy', 'true');
    cuerpo.querySelectorAll('[data-rec-orden-form] button').forEach((control) => {
      control.disabled = true;
    });
    if (mensaje) mensaje.textContent = 'Guardando nuevo orden…';

    try {
      const respuesta = await fetch(window.location.href, {
        method: 'POST',
        body: datos,
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json'
        },
        credentials: 'same-origin'
      });
      const resultado = await respuesta.json();
      if (!respuesta.ok || !resultado.ok) {
        throw new Error(resultado.message || 'No se pudo actualizar el orden.');
      }

      // Solo se intercambian las dos filas involucradas; no se recarga ni se desplaza la página.
      if (boton.value === 'subir') {
        cuerpo.insertBefore(fila, vecina);
      } else {
        cuerpo.insertBefore(vecina, fila);
      }
      actualizarOrdenVisual();
      if (mensaje) mensaje.textContent = resultado.message || 'Orden actualizado.';
    } catch (error) {
      if (mensaje) mensaje.textContent = error.message || 'No se pudo actualizar el orden.';
    } finally {
      movimientoEnCurso = false;
      tabla.removeAttribute('aria-busy');
      actualizarOrdenVisual();
    }
  });
})();
