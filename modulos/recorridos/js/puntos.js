// Cambia la fotografía del visor principal sin navegar ni abrir otro visor.
const selectorPunto = document.getElementById('punto-interes-selector');
const enlaceFoto = document.getElementById('rec-foto-enlace');
const fotoEscena = document.getElementById('rec-foto-escena');
const avisoFoto = document.getElementById('rec-foto-vacio');
const botonesDetalle = document.querySelectorAll('[data-punto-detalle]');

if (selectorPunto && enlaceFoto && fotoEscena && avisoFoto) {
  function mostrarFotografia(url, titulo, mensajeVacio) {
    if (url) {
      fotoEscena.src = url;
      fotoEscena.alt = `Imagen de ${titulo}`;
      enlaceFoto.href = url;
      enlaceFoto.setAttribute('aria-label', `Ampliar imagen de ${titulo}`);
      enlaceFoto.hidden = false;
      avisoFoto.textContent = '';
      avisoFoto.hidden = true;
      return;
    }

    enlaceFoto.hidden = true;
    avisoFoto.textContent = mensajeVacio;
    avisoFoto.hidden = false;
  }

  function actualizarPunto() {
    const opcion = selectorPunto.selectedOptions[0];
    const puntoId = selectorPunto.value;
    const urlEscena = enlaceFoto.dataset.escenaImagen || '';
    const tituloEscena = enlaceFoto.dataset.escenaTitulo || 'la escena';

    if (!puntoId) {
      mostrarFotografia(
        urlEscena,
        tituloEscena,
        'Esta escena todavía no tiene una fotografía principal.'
      );
    } else {
      const urlPunto = opcion.dataset.imagen || '';
      const tituloPunto = opcion.dataset.titulo || opcion.textContent.trim();
      mostrarFotografia(
        urlPunto,
        tituloPunto,
        `El punto «${tituloPunto}» todavía no tiene una fotografía.`
      );
    }

    for (const boton of botonesDetalle) {
      boton.hidden = boton.dataset.puntoDetalle !== puntoId || !puntoId;
    }
  }

  selectorPunto.addEventListener('change', actualizarPunto);
  actualizarPunto();
}
