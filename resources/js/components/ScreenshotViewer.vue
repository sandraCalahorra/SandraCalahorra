<template>
    <figure class="m-0 p-4 md:p-8 lg:p-12 rounded-[28px] border border-line
        [background:linear-gradient(135deg,_var(--lavender),_var(--rose))]">
        <BrowserFrame>
            <a :href="current.src" target="_blank" rel="noopener" :aria-label="'Abrir la captura de ' + current.name + ' a tamaño completo'">
                <img class="block w-full [aspect-ratio:2.12] object-cover object-top" :src="current.src" :alt="current.alt">
            </a>
        </BrowserFrame>
        <figcaption v-if="screenshots.length > 1 || current.note" class="flex flex-wrap items-center justify-between gap-x-6 gap-y-3 mt-5">
            <div v-if="screenshots.length > 1" class="flex flex-wrap gap-2" role="group" aria-label="Capturas del proyecto">
                <button v-for="(screenshot, i) in screenshots" :key="screenshot.src" type="button" :aria-pressed="i === active"
                    class="border rounded-full px-4 py-1.5 text-[.8rem] font-semibold transition duration-200"
                    :class="i === active ? 'bg-ink text-page border-transparent' : 'bg-paper border-line hover:border-ink'"
                    @click="active = i">{{ screenshot.name }}</button>
            </div>
            <small v-if="current.note" class="text-muted">{{ current.note }}</small>
        </figcaption>
    </figure>
</template>

<script>
import BrowserFrame from './BrowserFrame.vue';

export default {
    components: { BrowserFrame },

    props: {
        screenshots: { type: Array, required: true },
    },

    data() {
        return { active: 0 };
    },

    computed: {
        current() {
            return this.screenshots[this.active];
        },
    },
};
</script>
