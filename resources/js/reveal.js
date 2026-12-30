// Directiva v-reveal: el elemento aparece al entrar en pantalla, una sola vez.
// Admite un retraso en milisegundos para escalonar varios: v-reveal="i * 90".
const reduced = matchMedia('(prefers-reduced-motion: reduce)');

const observer = new IntersectionObserver((entries) => {
    for (const { isIntersecting, target } of entries) {
        if (!isIntersecting) continue;
        target.dataset.reveal = 'in';
        observer.unobserve(target);
    }
    // El margen superior incluye lo que ya ha quedado por encima, p. ej. al entrar por un enlace a una sección.
}, { rootMargin: '100000px 0px -8% 0px' });

export default {
    mounted(el, { value }) {
        if (reduced.matches) return;
        if (value) el.style.setProperty('--reveal-delay', `${value}ms`);
        el.dataset.reveal = '';
        observer.observe(el);
    },
    unmounted(el) {
        observer.unobserve(el);
    },
};
