<template>
    <main class="w-[min(100%_-_48px,_1080px)] mx-auto max-[411px]:w-[calc(100%_-_30px)] min-h-[65vh] py-[55px_10px]">
        <RouterLink class="hover:text-accent inline-block text-[.9rem] text-muted mb-6" :to="{ name: 'home', hash: '#proyectos' }">← Todos los proyectos</RouterLink>
        <template v-if="result">
            <div class="grid grid-cols-[1.12fr_1fr] gap-8 items-end mb-[38px] max-[781px]:grid-cols-1
                max-[781px]:gap-[18px]">
                <div>
                    <p class="eyebrow [font:10px/1.6_ui-monospace,_monospace] tracking-[.15em] uppercase text-muted">{{ result.project.category }}</p>
                    <h1 class="text-4xl sm:text-5xl lg:text-7xl xl:text-8xl [margin:12px_0_17px]">{{ result.project.title }}</h1>
                    <p>{{ result.project.summary }}</p>
                </div>
                <div class="panel border border-line rounded-[22px]
                    [background:linear-gradient(150deg,_var(--paper),_var(--panel))] shadow-[var(--shadow)]
                    p-5 md:p-7"><ProjectMeta :project="result.project" /></div>
            </div>
            <div class="project-art relative grid place-items-center p-7 md:p-10 lg:p-16 min-h-0
                [background:linear-gradient(135deg,_var(--lavender),_var(--rose))] [&.dashboard]:bg-lavender
                [&.website]:bg-rose-tint [&_small]:absolute [&_small]:bottom-[12px] [&_small]:right-[14px]
                [&_small]:[font:.67rem_ui-monospace,_monospace] [&_small]:text-muted max-[781px]:min-h-0
                max-[781px]:p-[34px] max-[781px]:[&_.devices]:max-w-[480px] rounded-[28px]
                border border-line [&_.devices]:w-[min(100%,_690px)]"><DeviceIllustration :type="result.project.illustration" /></div>
            <ol class="w-[min(100%,_700px)] list-none p-0 [margin:60px_auto] grid gap-7 [&_li]:grid
                [&_li]:grid-cols-[minmax(2rem,_1fr)_4fr] [&_li]:gap-3 [&_h2]:text-[1.65rem] [&_h2]:mb-2">
                <li v-for="([title, copy], i) in result.project.sections" :key="title">
                    <span class="eyebrow [font:10px/1.6_ui-monospace,_monospace] tracking-[.15em] uppercase text-muted">0{{ i + 1 }}</span>
                    <div><h2>{{ title }}</h2><p>{{ copy }}</p></div>
                </li>
            </ol>
            <RouterLink v-if="result.next.slug !== result.project.slug" class="panel border border-line rounded-[22px]
                [background:linear-gradient(150deg,_var(--paper),_var(--panel))] shadow-[var(--shadow)] flex justify-between
                items-center gap-[14px] p-5 md:p-8 [&_h2]:text-2xl sm:[&_h2]:text-3xl lg:[&_h2]:text-4xl [&_h2]:mt-[5px]" :to="{ name: 'project', params: { slug: result.next.slug } }">
                <div><p class="eyebrow [font:10px/1.6_ui-monospace,_monospace] tracking-[.15em] uppercase text-muted">Siguiente proyecto</p><h2>{{ result.next.title }}</h2></div><span class="button inline-flex items-center justify-center gap-2 border border-transparent rounded-full bg-ink
                    text-page text-[.84rem] font-semibold px-5 py-2.5 transition duration-200
                    hover:-translate-y-0.5" aria-hidden="true">→</span>
            </RouterLink>
        </template>
        <p v-else-if="state === 'loading'" role="status">Cargando caso de estudio…</p>
        <h1 v-else-if="state === 'missing'">Proyecto no encontrado</h1>
        <div v-else role="status"><p>No se pudo cargar el caso de estudio.</p><button class="button inline-flex items-center justify-center gap-2 border border-transparent rounded-full bg-ink
            text-page text-[.84rem] font-semibold px-5 py-2.5 transition duration-200
            hover:-translate-y-0.5" @click="loadProject">Reintentar</button></div>
    </main>
</template>

<script>
import { request } from '../api.js';
import DeviceIllustration from '../components/DeviceIllustration.vue';
import ProjectMeta from '../components/ProjectMeta.vue';

export default {
    components: { DeviceIllustration, ProjectMeta },

    props: {
        slug: { type: String, required: true },
    },

    data() {
        return { result: null, state: 'loading', controller: null };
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
