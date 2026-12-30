<template>
    <main class="w-[min(100%_-_48px,_1080px)] mx-auto max-[411px]:w-[calc(100%_-_30px)] min-h-[65vh] py-[55px_10px]">
        <RouterLink class="hover:text-accent inline-block text-[.9rem] text-muted mb-6" :to="{ name: 'home', hash: '#proyectos' }"><AppIcon name="arrow-left" /> Todos los proyectos</RouterLink>
        <template v-if="result">
            <div class="grid grid-cols-[1.12fr_1fr] gap-8 items-end mb-[38px] max-[781px]:grid-cols-1
                max-[781px]:gap-[18px]">
                <div>
                    <p class="eyebrow [font:10px/1.6_ui-monospace,_monospace] tracking-[.15em] uppercase text-muted">{{ result.project.category }}</p>
                    <h1 class="text-4xl sm:text-5xl lg:text-7xl xl:text-8xl [margin:12px_0_17px]">{{ result.project.title }}</h1>
                    <RichText :text="result.project.summary" />
                    <div v-if="result.project.url || result.project.url_note" class="flex flex-wrap items-center gap-x-4 gap-y-2 mt-6">
                        <a v-if="result.project.url" class="button inline-flex items-center justify-center gap-2 border border-transparent rounded-full bg-ink
                            text-page text-[.84rem] font-semibold px-5 py-2.5 transition duration-200
                            hover:-translate-y-0.5" :href="result.project.url" target="_blank" rel="noopener noreferrer">Visitar la web<AppIcon name="new-tab" /><span class="sr-only"> (se abre en una pestaña nueva)</span></a>
                        <small v-if="result.project.url_note" class="text-muted">{{ result.project.url_note }}</small>
                    </div>
                </div>
                <div class="panel border border-line rounded-[22px]
                    [background:linear-gradient(150deg,_var(--paper),_var(--panel))] shadow-[var(--shadow)]
                    p-5 md:p-7"><ProjectMeta :project="result.project" /></div>
            </div>
            <ScreenshotViewer v-if="result.project.screenshots?.length" :key="result.project.slug" :screenshots="result.project.screenshots" />
            <div v-else class="project-art relative grid place-items-center p-7 md:p-10 lg:p-16 min-h-0
                [background:linear-gradient(135deg,_var(--lavender),_var(--rose))] [&.dashboard]:bg-lavender
                [&.website]:bg-rose-tint [&_small]:absolute [&_small]:bottom-[12px] [&_small]:right-[14px]
                [&_small]:[font:.67rem_ui-monospace,_monospace] [&_small]:text-muted max-[781px]:min-h-0
                max-[781px]:p-[34px] max-[781px]:[&_.devices]:max-w-[480px] rounded-[28px]
                border border-line [&_.devices]:w-[min(100%,_690px)]"><DeviceIllustration :type="result.project.illustration" /></div>
            <div class="grid gap-12 lg:gap-16 my-14 lg:my-20">
                <div v-for="(row, r) in rows" :key="r" class="grid gap-10 md:grid-flow-col md:auto-cols-fr lg:gap-14">
                    <section v-for="{ number, title, copy, items } in row" :key="title">
                        <span class="eyebrow [font:10px/1.6_ui-monospace,_monospace] tracking-[.15em] uppercase text-muted">{{ number }}</span>
                        <h2 class="text-[1.65rem] mt-2 mb-3">{{ title }}</h2>
                        <RichText class="max-w-[38rem]" :text="copy" />
                        <dl v-if="items" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-x-10 gap-y-7 mt-7">
                            <div v-for="[name, detail] in items" :key="name" class="border-t border-line pt-3">
                                <dt class="font-semibold">{{ name }}</dt>
                                <dd class="text-[.9rem] mt-1"><RichText :text="detail" /></dd>
                            </div>
                        </dl>
                    </section>
                </div>
            </div>
            <RouterLink v-if="result.next.slug !== result.project.slug" class="panel border border-line rounded-[22px]
                [background:linear-gradient(150deg,_var(--paper),_var(--panel))] shadow-[var(--shadow)] flex justify-between
                items-center gap-[14px] p-5 md:p-8 [&_h2]:text-2xl sm:[&_h2]:text-3xl lg:[&_h2]:text-4xl [&_h2]:mt-[5px]" :to="{ name: 'project', params: { slug: result.next.slug } }">
                <div><p class="eyebrow [font:10px/1.6_ui-monospace,_monospace] tracking-[.15em] uppercase text-muted">Siguiente proyecto</p><h2>{{ result.next.title }}</h2></div><span class="button inline-flex items-center justify-center gap-2 border border-transparent rounded-full bg-ink
                    text-page text-[.84rem] font-semibold px-5 py-2.5 transition duration-200
                    hover:-translate-y-0.5" aria-hidden="true"><AppIcon name="arrow-right" /></span>
            </RouterLink>
        </template>
        <LoadingSpinner v-else-if="state === 'loading'">Cargando proyecto…</LoadingSpinner>
        <h1 v-else-if="state === 'missing'">Proyecto no encontrado</h1>
        <div v-else role="status"><p>No se pudo cargar el caso de estudio.</p><button class="button inline-flex items-center justify-center gap-2 border border-transparent rounded-full bg-ink
            text-page text-[.84rem] font-semibold px-5 py-2.5 transition duration-200
            hover:-translate-y-0.5" @click="loadProject">Reintentar</button></div>
    </main>
</template>

<script>
import { request } from '../api.js';
import { hideLoader } from '../loader.js';
import AppIcon from '../components/AppIcon.vue';
import DeviceIllustration from '../components/DeviceIllustration.vue';
import LoadingSpinner from '../components/LoadingSpinner.vue';
import ProjectMeta from '../components/ProjectMeta.vue';
import RichText from '../components/RichText.vue';
import ScreenshotViewer from '../components/ScreenshotViewer.vue';

export default {
    components: { AppIcon, DeviceIllustration, LoadingSpinner, ProjectMeta, RichText, ScreenshotViewer },

    props: {
        slug: { type: String, required: true },
    },

    data() {
        return {
            result: null,
            state: 'loading',
            controller: null,
        };
    },

    computed: {
        // Los apartados seguidos comparten fila; los que llevan lista ocupan una fila entera.
        rows() {
            const rows = [];
            let previousHasItems = true;

            this.result.project.sections.forEach(([title, copy, items], i) => {
                const section = { number: String(i + 1).padStart(2, '0'), title, copy, items };

                if (items || previousHasItems) rows.push([section]);
                else rows.at(-1).push(section);

                previousHasItems = Boolean(items);
            });

            return rows;
        },
    },

    watch: {
        slug() {
            this.loadProject();
        },
    },

    methods: {
        async loadProject() {
            this.controller?.abort();
            const controller = new AbortController();
            this.controller = controller;
            this.state = 'loading';
            this.result = null;
            document.title = 'Caso de estudio · Sandra Calahorra';

            try {
                const result = await request('projects/' + encodeURIComponent(this.slug), { signal: controller.signal });
                if (controller.signal.aborted) return;

                this.result = result;
                document.title = result.project.title + ' · Sandra Calahorra';
                this.state = 'ready';
            } catch (error) {
                if (!controller.signal.aborted) this.state = error.status === 404 ? 'missing' : 'error';
            }
            if (!controller.signal.aborted) hideLoader();
        },
    },

    mounted() {
        this.loadProject();
    },

    beforeUnmount() {
        this.controller?.abort();
    },
};
</script>
