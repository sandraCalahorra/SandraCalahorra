<template>
    <main>
        <section class="relative isolate pt-10 pb-9 md:pt-16 xl:pt-24 before:[content:''] before:absolute
            before:[inset:-76px_0_0] before:-z-10
            before:[background:radial-gradient(ellipse_at_56%_8%,_var(--rose),_transparent_42%),_radial-gradient(ellipse_at_35%_10%,_var(--lavender),_transparent_45%),_repeating-linear-gradient(90deg,_transparent_0_39px,_color-mix(in_srgb,_var(--line),_transparent_55%)_40px),_repeating-linear-gradient(0deg,_transparent_0_39px,_color-mix(in_srgb,_var(--line),_transparent_55%)_40px)]
            before:[mask-image:radial-gradient(ellipse_at_top,_black_22%,_transparent_74%)]">
            <div class="w-[min(100%_-_48px,_1080px)] mx-auto max-[411px]:w-[calc(100%_-_30px)] grid grid-cols-2
                items-center gap-[34px] max-[781px]:grid-cols-1 max-[781px]:gap-[18px]">
                <div>
                    <p class="inline-flex items-center gap-[7px] [padding:5px_11px] border border-line rounded-[25px]
                        bg-paper text-[.72rem] [&_strong]:text-ink [&_i]:w-2 [&_i]:h-2 [&_i]:rounded-full
                        [&_i]:bg-[#42ad83]"><i></i><strong>Sandra Calahorra</strong> · Web Developer & Designer</p>
                    <h1 class="my-6 text-5xl leading-none sm:text-7xl min-[48.875rem]:text-[6.7vw] lg:text-[min(6rem,7.9vw)] lg:font-light">
                        Diseño<br>experiencias.<br><em>Desarrollo<br>ideas.</em></h1>
                    <p class="max-w-[36ch] mb-[25px] text-base lg:text-lg">Transformo ideas en
                        experiencias digitales que combinan diseño, tecnología y funcionalidad.</p>
                    <div class="flex gap-[10px] items-center flex-wrap">
                        <RouterLink class="button inline-flex items-center justify-center gap-2 border border-transparent rounded-full bg-ink
                            text-page text-[.84rem] font-semibold px-5 py-2.5 transition duration-200
                            hover:-translate-y-0.5" :to="{ hash: '#proyectos' }">Explorar proyectos ↘
                        </RouterLink>
                        <RouterLink
                            class="button inline-flex items-center justify-center gap-2 border border-transparent rounded-full
                            bg-paper! text-ink! text-[.84rem] font-semibold px-5 py-2.5
                            transition duration-200 hover:-translate-y-0.5 [border-color:var(--line)]!"
                            :to="{ hash: '#contacto' }">Hablemos →</RouterLink>
                    </div>
                    <p class="eyebrow [font:10px/1.6_ui-monospace,_monospace] tracking-[.15em] uppercase text-muted mt-[30px]
                        [&_span]:[margin:0_8px]">Diseño UI/UX <span>◆</span> Frontend <span>◆</span> Backend</p>
                </div>
                <DeviceIllustration hero />
            </div>
            <RouterLink class="eyebrow [margin:26px_auto_0] grid justify-items-center w-max gap-[7px] [&_span]:border [&_span]:border-line
                [&_span]:rounded-[20px] [&_span]:[padding:5px_7px] [font:10px/1.6_ui-monospace,_monospace] tracking-[.15em]
                uppercase text-muted transition-colors duration-200 hover:text-accent" :to="{ hash: '#sobre-mi' }"><span class="arrow-down">↓</span>Descubre</RouterLink>
        </section>

        <section id="sobre-mi"
            class="py-16 md:py-24 xl:py-32 w-[min(100%_-_48px,_1080px)] mx-auto max-[411px]:w-[calc(100%_-_30px)]">
            <SectionHeading label="01 — Sobre mí">Del boceto a la <em>lógica</em><br> que lo hace funcionar.
            </SectionHeading>
            <div class="grid grid-cols-[5fr_7fr] gap-[14px] max-[781px]:grid-cols-1">
                <div class="panel row-[span_2] min-h-[330px] relative grid place-items-center
                    [background:linear-gradient(150deg,_var(--paper),_var(--panel))] p-[15px] [&_>_div]:absolute
                    [&_>_div]:[inset:auto_15px_15px] [&_>_div]:rounded-[14px] [&_>_div]:[padding:12px_15px]
                    [&_>_div]:[background:color-mix(in_srgb,_var(--paper)_85%,_transparent)] [&_h3]:text-[1.2rem] [&_p]:text-[.86rem]
                    max-[781px]:row-[auto] max-[781px]:min-h-[240px] border border-line
                    rounded-[22px] shadow-[var(--shadow)]">
                    <span
                        class="text-accent font-serif text-7xl leading-none italic lg:text-9xl opacity-40"
                        aria-hidden="true">SC</span>
                    <div>
                        <h3>Sandra Calahorra</h3>
                        <p>Web Developer & Designer · España</p>
                    </div>
                </div>
                <div class="panel p-5 md:p-8 lg:p-9 [&_p_+_p]:mt-[14px] border border-line rounded-[22px]
                    [background:linear-gradient(150deg,_var(--paper),_var(--panel))] shadow-[var(--shadow)]">
                    <p
                        class="font-serif leading-tight text-xl sm:text-2xl lg:text-3xl text-ink">
                        Soy una desarrolladora web apasionada por transformar ideas en productos digitales reales. Me
                        gusta participar en todo el proceso, desde pensar cómo debería funcionar una interfaz hasta
                        desarrollar la lógica que hace posible su funcionamiento.</p>
                    <p>Trabajo tanto en frontend como en backend, y disfruto especialmente creando interfaces limpias,
                        intuitivas y visualmente atractivas.</p>
                    <p>Mi experiencia incluye plataformas de gestión, aplicaciones web, páginas corporativas,
                        formularios complejos, paneles administrativos y funcionalidades personalizadas.</p>
                </div>
                <div class="[&_p]:text-[.86rem] grid grid-cols-3 gap-[14px] [&_>_div]:p-[14px]
                    [&_strong]:[font:2.3rem/1_var(--serif)] [&_b]:block [&_b]:mt-[6px] [&_b]:text-[.88rem]
                    max-[411px]:gap-[6px] max-[411px]:[&_>_div]:p-[9px]">
                    <div v-for="[value, title, copy] in [['2', 'Disciplinas', 'Diseño y desarrollo, de principio a fin'], ['Full', 'Stack', 'Frontend con Vue 3 y backend con Laravel'], ['4', 'Fases de trabajo', 'Descubrir, diseñar, desarrollar y mejorar']]"
                        :key="title" class="panel border border-line rounded-[22px]
                        [background:linear-gradient(150deg,_var(--paper),_var(--panel))] shadow-[var(--shadow)]">
                        <strong><em>{{ value }}</em></strong><b>{{ title }}</b>
                        <p>{{ copy }}</p>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-[2fr_1fr] gap-[14px] mt-[14px] max-[781px]:grid-cols-1">
                <div class="[&_p]:text-[.86rem] rounded-[22px] p-5 md:p-8 bg-[#1c1824] text-[#f6f1ec] [&_p]:text-[#d1c8d8]
                    [&_>_div]:grid [&_>_div]:grid-cols-3 [&_>_div]:gap-4 [&_>_div]:mt-4 [&_span]:text-[#d6b9f2] [&_h3]:text-[1.15rem]
                    [&_h3]:[margin:5px_0_8px] max-[411px]:[&_>_div]:grid-cols-1">
                    <p
                        class="eyebrow [font:10px/1.6_ui-monospace,_monospace] tracking-[.15em] uppercase text-muted">
                        Filosofía de trabajo</p>
                    <div>
                        <article v-for="([title, copy], i) in principles" :key="title">
                            <span
                                class="eyebrow [font:10px/1.6_ui-monospace,_monospace] tracking-[.15em] uppercase text-muted">0{{
                                i + 1 }}</span>
                            <h3>{{ title }}</h3>
                            <p>{{ copy }}</p>
                        </article>
                    </div>
                </div>
                <div class="panel rounded-[22px] p-5 md:p-8 [background:linear-gradient(150deg,_var(--paper),_var(--panel))]
                    [&_.tags]:mt-3 border border-line shadow-[var(--shadow)]">
                    <p
                        class="eyebrow [font:10px/1.6_ui-monospace,_monospace] tracking-[.15em] uppercase text-muted">
                        He trabajado en</p>
                    <div class="tags flex flex-wrap gap-[6px] [&_span]:border [&_span]:border-line [&_span]:bg-paper
                        [&_span]:rounded-[100px] [&_span]:[padding:3px_10px] [&_span]:text-[.76rem]"><span
                            v-for="item in ['Plataformas de gestión', 'Aplicaciones web', 'Webs corporativas', 'Formularios complejos', 'Paneles administrativos', 'Funcionalidades a medida']"
                            :key="item">{{ item }}</span></div>
                </div>
            </div>
        </section>

        <section id="habilidades" class="py-16 md:py-24 xl:py-32 bg-band">
            <div class="w-[min(100%_-_48px,_1080px)] mx-auto max-[411px]:w-[calc(100%_-_30px)]">
                <SectionHeading label="02 — Tecnologías y habilidades"
                    description="Separo el trabajo en tres frentes que se complementan: lo que se ve, lo que funciona por debajo y cómo se siente al usarlo.">
                    Diseño y código, <em>en el mismo lenguaje.</em></SectionHeading>
                <div class="grid grid-cols-[1.4fr_1fr] gap-[15px] max-[781px]:grid-cols-1">
                    <article v-for="[title, copy, symbol, items] in skills" :key="title" class="panel border border-line rounded-[22px]
                        [background:linear-gradient(150deg,_var(--paper),_var(--panel))] shadow-[var(--shadow)] [&_p]:text-[.86rem]
                        p-5 md:p-8 [&_p]:[margin:7px_0_19px]">
                        <span class="grid place-items-center rounded-full w-[34px] h-[34px]
                            [background:linear-gradient(130deg,_var(--lavender),_var(--rose))] border border-line float-right
                            text-[1rem]" aria-hidden="true">{{ symbol }}</span>
                        <h3>{{ title }}</h3>
                        <p>{{ copy }}</p>
                        <div class="tags flex flex-wrap gap-[6px] [&_span]:border [&_span]:border-line [&_span]:bg-paper
                            [&_span]:rounded-[100px] [&_span]:[padding:3px_10px] [&_span]:text-[.76rem]"><span
                                v-for="item in items" :key="item">{{ item }}</span></div>
                    </article>
                </div>
            </div>
        </section>

        <section id="proyectos"
            class="py-16 md:py-24 xl:py-32 w-[min(100%_-_48px,_1080px)] mx-auto max-[411px]:w-[calc(100%_-_30px)]">
            <SectionHeading label="03 — Proyectos destacados"
                description="Una selección de trabajos donde he participado tanto en el diseño como en el desarrollo.">
                Producto real, <em>pensado de principio a fin.</em></SectionHeading>
            <div class="grid gap-[22px]">
                <ProjectCard v-for="(project, index) in projects" :key="project.slug" :project="project"
                    :reversed="index % 2 === 1" />
            </div>
            <div class="panel flex flex-wrap items-center justify-between gap-x-8 gap-y-4 mt-[22px] p-5 md:p-8 border border-line rounded-[22px]
                [background:linear-gradient(150deg,_var(--paper),_var(--panel))] shadow-[var(--shadow)]">
                <div>
                    <p class="eyebrow flex items-center gap-2 [font:10px/1.6_ui-monospace,_monospace] tracking-[.15em] uppercase text-muted"><i
                        class="w-2 h-2 rounded-full bg-[#42ad83]" aria-hidden="true"></i>Ahora mismo</p>
                    <h3 class="mt-2">Desarrollando la intranet de mi empresa</h3>
                </div>
                <div class="tags flex flex-wrap gap-[6px] [&_span]:border [&_span]:border-line [&_span]:bg-paper
                    [&_span]:rounded-[100px] [&_span]:[padding:3px_10px] [&_span]:text-[.76rem]"><span
                        v-for="item in ['Angular', 'Laravel 11', 'Tailwind CSS']" :key="item">{{ item }}</span></div>
            </div>
            <LoadingSpinner v-if="state === 'loading'">Cargando proyectos…</LoadingSpinner>
            <div v-else-if="state === 'error'" role="status">
                <p>No se pudieron cargar los proyectos.</p><button class="button inline-flex items-center justify-center gap-2 border border-transparent rounded-full bg-ink
                text-page text-[.84rem] font-semibold px-5 py-2.5 transition duration-200
                hover:-translate-y-0.5" @click="loadProjects">Reintentar</button>
            </div>
            <p v-else-if="!projects.length">Todavía no hay proyectos publicados.</p>
        </section>

        <section id="proceso" class="py-16 md:py-24 xl:py-32 bg-band">
            <div class="w-[min(100%_-_48px,_1080px)] mx-auto max-[411px]:w-[calc(100%_-_30px)]">
                <SectionHeading label="04 — Mi proceso creativo"
                    description="Cada proyecto pasa por el mismo recorrido: escuchar, dar forma, construir y pulir.">
                    Cuatro fases,<br><em>una sola visión.</em></SectionHeading>
                <ol
                    class="[&_p]:text-[.86rem] list-none p-0 grid grid-cols-4 gap-[14px] text-center [&_li]:relative
                    [&_li_+_li::before]:[content:''] [&_li_+_li::before]:absolute [&_li_+_li::before]:top-[21px]
                    [&_li_+_li::before]:right-[calc(50%_+_21px)] [&_li_+_li::before]:w-[calc(100%_-_28px)]
                    [&_li_+_li::before]:border-t [&_li_+_li::before]:border-line [&_.panel]:[padding:19px_12px]
                    [&_.panel]:h-[calc(100%_-_56px)] [&_h3]:[margin:5px_0_8px] [&_h3]:text-[1.35rem]
                    max-[781px]:grid-cols-2 max-[781px]:[&_li:nth-child(3)::before]:hidden">
                    <li v-for="([title, copy, symbol], i) in phases" :key="title">
                        <span class="grid place-items-center rounded-[14px] w-[42px] h-[42px] bg-ink border border-line
                            [margin:0_auto_14px] text-page" aria-hidden="true">{{ symbol }}</span>
                        <div class="panel border border-line rounded-[22px]
                            [background:linear-gradient(150deg,_var(--paper),_var(--panel))] shadow-[var(--shadow)]">
                            <span
                                class="eyebrow [font:10px/1.6_ui-monospace,_monospace] tracking-[.15em] uppercase text-muted">0{{
                                i + 1 }}</span>
                            <h3>{{ title }}</h3>
                            <p>{{ copy }}</p>
                        </div>
                    </li>
                </ol>
            </div>
        </section>

        <section id="contacto" class="[&_h2]:text-4xl sm:[&_h2]:text-5xl lg:[&_h2]:text-6xl [&_h2]:mt-3 [margin:24px_auto_0] w-[min(100%_-_32px,_1300px)]
            rounded-[32px] text-[#f6f1ec]
            [background:radial-gradient(ellipse_at_92%_13%,_#5a455f,_transparent_39%),_radial-gradient(ellipse_at_0%_100%,_#3a3047,_transparent_34%),_#1b1721]
            [&_p]:text-[#d5cbd9] [&_p]:mt-3 [&_p]:max-w-[43ch]
            [&_em]:[background-image:linear-gradient(120deg,_#d8c1f6,_#ef9fba)] [&_.email-link]:inline-block
            [&_.email-link]:[margin:20px_0] [&_.email-link]:underline [&_.email-link]:underline-offset-4
            [&_.email-link]:font-serif [&_.email-link]:text-base sm:[&_.email-link]:text-xl lg:[&_.email-link]:text-2xl">
            <div
                class="w-[min(100%_-_48px,_1080px)] mx-auto max-[411px]:w-[calc(100%_-_30px)] grid grid-cols-2 gap-11
                items-center py-9 md:py-16 xl:py-24 max-[781px]:grid-cols-1 max-[781px]:gap-7">
                <div>
                    <p
                        class="eyebrow [font:10px/1.6_ui-monospace,_monospace] tracking-[.15em] uppercase text-muted">
                        05 — Contacto</p>
                    <h2>¿Creamos<br> algo <em>increíble?</em></h2>
                    <p>¿Tienes una idea, un proyecto o simplemente quieres saludar? Me encantará escucharte.</p>
                    <a class="email-link" href="mailto:sandracalahorra03@gmail.com">✉ sandracalahorra03@gmail.com ↗</a>
                    <div class="flex gap-[10px] items-center flex-wrap"><a
                            class="button inline-flex items-center justify-center gap-2 border border-transparent rounded-full
                        bg-transparent! text-[#f6f1ec]! text-[.84rem] font-semibold px-5 py-2.5
                        transition duration-200 hover:-translate-y-0.5 [border-color:#ffffff40]!"
                            href="https://github.com/sandraCalahorra">GitHub ↗</a><a class="button inline-flex items-center justify-center gap-2 border border-transparent rounded-full bg-[#f6f1ec]!
                        text-[#1b1721]! text-[.84rem] font-semibold px-5 py-2.5 transition duration-200
                        hover:-translate-y-0.5"
                            href="/cv-sandra-calahorra.pdf" download="CV Sandra Calahorra.pdf">Descargar CV ↓</a></div>
                </div>
                <ContactForm />
            </div>
        </section>
    </main>
</template>

<script>
import { request } from '../api.js';
import { hideLoader } from '../loader.js';
import ContactForm from '../components/ContactForm.vue';
import LoadingSpinner from '../components/LoadingSpinner.vue';
import DeviceIllustration from '../components/DeviceIllustration.vue';
import ProjectCard from '../components/ProjectCard.vue';
import SectionHeading from '../components/SectionHeading.vue';

export default {
    components: { ContactForm, DeviceIllustration, LoadingSpinner, ProjectCard, SectionHeading },

    data() {
        return {
            projects: [],
            state: 'loading',
            skills: [
                ['Frontend', 'Interfaces reactivas, rápidas y bien estructuradas.', '⌘', ['Vue.js 3', 'JavaScript', 'HTML5', 'CSS3', 'Tailwind CSS', 'Element Plus', 'Vite']],
                ['Backend', 'La lógica que hace que todo funcione.', '▤', ['PHP', 'Laravel', 'MySQL', 'APIs REST']],
                ['Diseño', 'Pensar la experiencia antes de escribir código.', '✦', ['Diseño UI', 'Diseño responsive', 'UX', 'Prototipado', 'Diseño de componentes', 'Arquitectura visual']],
                ['Herramientas', 'Mi entorno de trabajo diario.', '⌁', ['Git', 'GitHub', 'Visual Studio Code']],
            ],
            principles: [
                ['Claridad antes que adorno', 'Cada elemento de la interfaz tiene que ayudar a alguien a hacer algo.'],
                ['Código que se pueda mantener', 'Componentes ordenados y reutilizables que crecen con el producto.'],
                ['Detalle en lo pequeño', 'Las microinteracciones y los estados vacíos también cuentan.'],
            ],
            phases: [
                ['Descubrir', 'Entender las necesidades y los objetivos.', '◎'],
                ['Diseñar', 'Transformar ideas en interfaces claras y atractivas.', '✎'],
                ['Desarrollar', 'Convertir el diseño en una aplicación funcional.', '⌘'],
                ['Mejorar', 'Probar, optimizar y perfeccionar la experiencia.', '↻'],
            ],
        };
    },

    methods: {
        async loadProjects() {
            this.state = 'loading';
            try {
                this.projects = await request('projects');
                this.state = 'ready';
            } catch {
                this.state = 'error';
            }
            hideLoader();
        },
    },

    mounted() {
        document.title = 'Sandra Calahorra — Web Developer & Designer';
        this.loadProjects();
    },
};
</script>
