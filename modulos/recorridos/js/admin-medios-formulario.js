(() => {
  const abrir = document.getElementById('rec-mostrar-formulario-medio');
  const cerrar = document.getElementById('rec-cerrar-formulario-medio');
  const formulario = document.getElementById('rec-formulario-medio');

  if (!abrir || !cerrar || !formulario) return;

  const cambiarVisibilidad = (visible) => {
    formulario.hidden = !visible;
    abrir.setAttribute('aria-expanded', String(visible));
    if (visible) {
      formulario.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      document.getElementById('tipo')?.focus({ preventScroll: true });
    } else {
      abrir.focus({ preventScroll: true });
    }
  };

  abrir.addEventListener('click', () => cambiarVisibilidad(true));
  cerrar.addEventListener('click', () => cambiarVisibilidad(false));
})();
