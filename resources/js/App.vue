<template>
    <header v-if="!$route.meta.admin" class="relative z-5">
        <div class="w-[min(100%_-_48px,_1080px)] mx-auto max-[411px]:w-[calc(100%_-_30px)] min-h-[76px] flex
            items-center justify-between gap-[18px] max-[781px]:min-h-[64px]">
            <RouterLink class="inline-flex items-center gap-[9px] text-[.85rem] font-[650] whitespace-nowrap [&_b]:grid [&_b]:place-items-center
                [&_b]:rounded-full [&_b]:w-[34px] [&_b]:h-[34px]
                [&_b]:[background:linear-gradient(130deg,_var(--lavender),_var(--rose))] [&_b]:border [&_b]:border-line" to="/" @click="menu = false"><b>SC</b> Sandra Calahorra</RouterLink>
            <nav class="flex items-center gap-3 lg:gap-7 text-muted text-[.82rem] [&_a:hover]:text-accent
                max-[781px]:hidden max-[781px]:absolute max-[781px]:top-[100%]
                max-[781px]:left-0 max-[781px]:right-0 max-[781px]:px-6 max-[781px]:py-4
                max-[781px]:bg-paper max-[781px]:shadow-[var(--shadow)]
                max-[781px]:border-b max-[781px]:border-line max-[781px]:[&.open]:flex
                max-[781px]:[&.open]:flex-col max-[781px]:[&.open]:items-stretch
                max-[781px]:[&_a]:py-1" id="site-nav" :class="{ open: menu }" aria-label="Navegación principal">
                <RouterLink v-for="[id, label] in links" :key="id" :to="{ name: 'home', hash: '#' + id }" @click="menu = false">{{ label }}</RouterLink>
            </nav>
            <div class="flex gap-[10px] items-center flex-wrap max-[411px]:[&_.button]:hidden">
                <button type="button" class="inline-flex items-center justify-center gap-2 border border-transparent rounded-full bg-paper
                    text-ink text-[.84rem] font-semibold p-0 transition duration-200
                    hover:-translate-y-0.5 border-line w-[38px] h-[38px]" :aria-label="themeLabel" @click="dark = !dark"><AppIcon :name="dark ? 'moon' : 'sun'" class="w-[18px] h-[18px]" /></button>
                <RouterLink class="button inline-flex items-center justify-center gap-2 border border-transparent rounded-full bg-ink
                    text-page text-[.84rem] font-semibold px-5 py-2.5 transition duration-200
                    hover:-translate-y-0.5" :to="{ name: 'home', hash: '#contacto' }">Hablemos</RouterLink>
                <button type="button" class="hidden items-center justify-center gap-2 border border-transparent rounded-full bg-paper
                    text-ink text-[.84rem] font-semibold p-0 transition duration-200
                    hover:-translate-y-0.5 border-line w-[38px] h-[38px]
                    max-[781px]:inline-flex" aria-label="Menú" aria-controls="site-nav" :aria-expanded="menu" @click="menu = !menu"><AppIcon :name="menu ? 'close' : 'menu'" class="w-[18px] h-[18px]" /></button>
            </div>
        </div>
    </header>
    <RouterView />
    <footer v-if="!$route.meta.admin" class="w-[min(100%_-_48px,_1080px)] mx-auto max-[411px]:w-[calc(100%_-_30px)] flex justify-between
        gap-[14px] py-[52px_30px] text-muted text-[.78rem] [&_button]:whitespace-nowrap
        max-[411px]:flex-wrap">
        <span>© {{ new Date().getFullYear() }} Sandra Calahorra · {{ role }}</span>
        <button type="button" class="transition-colors duration-200 hover:text-accent" @click="toTop">Volver arriba <span class="arrow-up"><AppIcon name="arrow-up" /></span></button>
    </footer>
</template>

<script>
import { computed } from 'vue';
import AppIcon from './components/AppIcon.vue';
import content from './content.js';
import { scrollMode } from './rutas';

export default {
    components: { AppIcon },

    // El panel tiene su propio botón de tema.
    provide() {
        return { dark: computed(() => this.dark), toggleTheme: () => { this.dark = !this.dark; } };
    },

    data() {
        return {
            links: [
                ['sobre-mi', 'Sobre mí'], ['habilidades', 'Habilidades'], ['proyectos', 'Proyectos'],
                ['proceso', 'Proceso'], ['contacto', 'Contacto'],
            ],
            dark: (localStorage.getItem('portfolio-theme') ?? (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')) === 'dark',
            menu: false,
            role: content.hero.role,
        };
    },

    computed: {
        themeLabel() {
            return this.dark ? 'Activar tema claro' : 'Activar tema oscuro';
        },
    },

    watch: {
        dark() {
            this.applyTheme();
        },
    },

    methods: {
        applyTheme() {
            const theme = this.dark ? 'dark' : 'light';
            document.documentElement.dataset.theme = theme;
            localStorage.setItem('portfolio-theme', theme);
        },
        toTop() {
            window.scrollTo({ top: 0, behavior: scrollMode() });
        },
    },

    mounted() {
        this.applyTheme();
    },
};
</script>
