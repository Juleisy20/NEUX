// Duplica automáticamente el primer bloque de cada carrusel para crear un loop infinito
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.moving-wrapper').forEach((wrapper) => {
    if (wrapper.dataset.carruselClonado === 'true') return;

    const originalGrid = wrapper.querySelector('.moving-grid');
    if (!originalGrid) return;

    const clone = originalGrid.cloneNode(true);
    clone.setAttribute('aria-hidden', 'true');
    clone.classList.add('moving-grid-clone');

    wrapper.appendChild(clone);
    wrapper.dataset.carruselClonado = 'true';
  });
});
