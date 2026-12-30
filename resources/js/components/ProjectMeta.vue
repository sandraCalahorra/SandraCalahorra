<template>
    <dl class="project-meta grid grid-cols-[repeat(2,_minmax(0,_1fr))] gap-[14px] text-[.85rem] [&_dd]:mt-1
        [&_.technologies]:col-[1_/_-1]">
        <div><dt class="eyebrow [font:10px/1.6_ui-monospace,_monospace] tracking-[.15em] uppercase text-muted">Problema que resuelve</dt><dd><RichText class="text-ink" :text="project.problem" /></dd></div>
        <div><dt class="eyebrow [font:10px/1.6_ui-monospace,_monospace] tracking-[.15em] uppercase text-muted">Mi participación</dt><dd><RichText class="text-ink" :text="project.role" /></dd></div>
        <div v-if="project.technologies.length" class="technologies">
            <dt class="eyebrow [font:10px/1.6_ui-monospace,_monospace] tracking-[.15em] uppercase text-muted">Tecnologías</dt>
            <dd class="tags flex flex-wrap gap-[6px] [&_span]:border [&_span]:border-line [&_span]:bg-paper
                [&_span]:rounded-[100px] [&_span]:[padding:3px_10px] [&_span]:text-[.76rem]"><span v-for="technology in project.technologies" :key="technology">{{ technology }}</span></dd>
        </div>
    </dl>
</template>

<script>
import RichText from './RichText.vue';

export default {
    components: { RichText },

    props: {
        project: { type: Object, required: true },
    },
};
</script>
