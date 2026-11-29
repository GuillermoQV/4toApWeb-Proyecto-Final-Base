// Carrusel integrado al visor principal. El selector cambia el grupo de medios;
// las flechas y el gesto táctil solo recorren los archivos del grupo seleccionado.
const visorEscena = document.getElementById('rec-visor-escena');
const pistaVisor = document.getElementById('rec-visor-pista');
const selectorPunto = document.getElementById('punto-interes-selector');
const controlesVisor = document.getElementById('rec-visor-controles');
const puntosVisor = document.getElementById('rec-visor-puntos');

if (visorEscena && pistaVisor && selectorPunto && controlesVisor && puntosVisor) {
  const archivosVisor = [...pistaVisor.children];
  const flechas = [...controlesVisor.querySelectorAll('[data-archivo-paso]')];
  let grupoActual = '';
  let inicioGrupo = 0;
  let cantidadGrupo = 1;
  let indiceActual = 0;
  let inicioToque = null;

  function pausarMedios() {
    pistaVisor.querySelectorAll('video, audio').forEach(medio => medio.pause());
  }

  function moverPista() {
    const ancho = visorEscena.clientWidth;
    pistaVisor.style.transform = `translate3d(${-indiceActual * ancho}px, 0, 0)`;
  }

  function actualizarIndicadores() {
    const puntos = [...puntosVisor.children];
    puntos.forEach((punto, indice) => {
      punto.classList.toggle('activo', indice === indiceActual);
      punto.setAttribute('aria-current', indice === indiceActual ? 'true' : 'false');
    });
    controlesVisor.hidden = cantidadGrupo < 2;
    puntosVisor.hidden = cantidadGrupo < 2;
  }

  function mostrarIndice(indice, animar = true) {
    const destino = Math.max(0, Math.min(indice, cantidadGrupo - 1));
    if (destino !== indiceActual) pausarMedios();
    indiceActual = destino;
    pistaVisor.classList.toggle('sin-transicion', !animar);
    moverPista();
    actualizarIndicadores();
    if (!animar) {
      requestAnimationFrame(() => pistaVisor.classList.remove('sin-transicion'));
    }
  }

  function cambiarGrupo(id, opcion) {
    grupoActual = id;
    inicioGrupo = Number(opcion.dataset.inicio || 0);
    cantidadGrupo = Math.max(1, Number(opcion.dataset.cantidad || 1));
    indiceActual = 0;
    visorEscena.dataset.grupoActual = id;
    pausarMedios();

    archivosVisor.forEach((archivo, indice) => {
      archivo.hidden = indice < inicioGrupo || indice >= inicioGrupo + cantidadGrupo;
    });

    puntosVisor.replaceChildren();
    if (cantidadGrupo > 1) {
      for (let indice = 0; indice < cantidadGrupo; indice += 1) {
        const punto = document.createElement('button');
        punto.type = 'button';
        punto.className = 'rec-visor-escena__punto';
        punto.setAttribute('aria-label', `Mostrar archivo ${indice + 1} de ${cantidadGrupo}`);
        punto.addEventListener('click', () => mostrarIndice(indice));
        puntosVisor.append(punto);
      }
    }
    mostrarIndice(0, false);
  }

  flechas.forEach(flecha => {
    flecha.addEventListener('click', () => {
      const paso = Number(flecha.dataset.archivoPaso);
      const siguiente = (indiceActual + paso + cantidadGrupo) % cantidadGrupo;
      mostrarIndice(siguiente);
    });
  });

  selectorPunto.addEventListener('change', () => {
    cambiarGrupo(selectorPunto.value, selectorPunto.selectedOptions[0]);
  });

  // Deslizamiento horizontal táctil: los gestos verticales siguen desplazando la página.
  visorEscena.addEventListener('touchstart', evento => {
    if (evento.touches.length !== 1) return;
    inicioToque = { x: evento.touches[0].clientX, y: evento.touches[0].clientY };
  }, { passive: true });

  visorEscena.addEventListener('touchend', evento => {
    if (!inicioToque || !evento.changedTouches.length || cantidadGrupo < 2) {
      inicioToque = null;
      return;
    }
    const dx = evento.changedTouches[0].clientX - inicioToque.x;
    const dy = evento.changedTouches[0].clientY - inicioToque.y;
    inicioToque = null;
    if (Math.abs(dx) < 45 || Math.abs(dx) < Math.abs(dy) * 1.25) return;
    const siguiente = (indiceActual + (dx < 0 ? 1 : -1) + cantidadGrupo) % cantidadGrupo;
    mostrarIndice(siguiente);
  }, { passive: true });

  window.addEventListener('resize', moverPista);
  cambiarGrupo('', selectorPunto.selectedOptions[0]);
}
