// La aparición de las tarjetas respeta la preferencia de movimiento reducido.
if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
  for (const elemento of document.querySelectorAll('.rejilla .tarjeta, .rec-reproductor')) {
    elemento.animate([{ opacity: .82 }, { opacity: 1 }], { duration: 180 });
  }
}

// La opción completa sigue disponible al colocar el cursor sobre el selector.
for (const selector of document.querySelectorAll('.rec-pantalla select.campo__control')) {
  const actualizarTitulo = () => selector.title = selector.selectedOptions[0]?.textContent.trim() ?? '';
  selector.addEventListener('change', actualizarTitulo);
  actualizarTitulo();
}
