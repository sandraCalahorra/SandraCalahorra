<template>
    <div v-if="hasFormat" class="rich" v-html="text"></div>
    <div v-else class="rich"><p v-for="(paragraph, i) in text.split(/\n\s*\n/)" :key="i">{{ paragraph }}</p></div>
</template>

<script>
import { hasFormat } from '../richText.js';

// Texto escrito con el editor del panel. El servidor (RichText.php) ya lo ha limpiado al guardarlo.
export default {
    props: {
        text: { type: String, required: true },
    },

    computed: {
        hasFormat() {
            return hasFormat(this.text);
        },
    },
};
</script>
