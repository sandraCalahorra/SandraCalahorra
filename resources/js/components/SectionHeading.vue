<template>
    <div class="grid grid-cols-[1.4fr_1fr] gap-[42px] items-end mb-8 md:mb-12 lg:mb-16
        [&_h2]:text-4xl sm:[&_h2]:text-5xl lg:[&_h2]:text-6xl [&_h2]:mt-3 max-[781px]:grid-cols-1
        max-[781px]:gap-[18px]">
        <div><p class="eyebrow [font:10px/1.6_ui-monospace,_monospace] tracking-[.15em] uppercase text-muted">{{ label }}</p><h2><slot /></h2></div>
        <RichText v-if="description" class="max-w-[43ch]" :text="description" />
    </div>
</template>

<script>
import RichText from './RichText.vue';

export default {
    components: { RichText },

    props: {
        label: String,
        description: String,
    },
};
</script>
