// Retira la pantalla de carga inicial, definida en welcome.blade.php. Solo actúa la primera vez.
export function hideLoader() {
    const loader = document.getElementById('loader');
    if (!loader || loader.classList.contains('done')) return;

    loader.classList.add('done');
    setTimeout(() => loader.remove(), 400);
}
