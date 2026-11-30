(() => {
  const abrir = document.getElementById('rec-punto-abrir');
  const cerrar = document.getElementById('rec-punto-cerrar');
  const formulario = document.getElementById('rec-punto-formulario');

  if (!formulario) return;

  const mostrar = () => {
    formulario.hidden = false;
    if (abrir) {
      abrir.hidden = true;
      abrir.setAttribute('aria-expanded', 'true');
    }
    const primerCampo = formulario.querySelector('input[name="titulo"]');
    if (primerCampo) primerCampo.focus();
  };

  const ocultar = () => {
    formulario.hidden = true;
    if (abrir) {
      abrir.hidden = false;
      abrir.setAttribute('aria-expanded', 'false');
      abrir.focus();
    }
  };

  if (abrir) abrir.addEventListener('click', mostrar);
  if (cerrar) cerrar.addEventListener('click', ocultar);
})();
