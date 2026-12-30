<template>
    <label class="admin-button focus-within:outline-2 focus-within:outline-accent"><slot />
        <input class="sr-only" type="file" :accept="accept" :multiple="multiple" @change="choose"></label>
</template>

<script>
export default {
    props: {
        accept: { type: String, required: true },
        multiple: Boolean,
    },

    emits: ['files'],

    methods: {
        choose({ target }) {
            const files = [...target.files];
            // Permite volver a elegir el mismo archivo.
            target.value = '';
            if (files.length) this.$emit('files', files);
        },
    },
};
</script>
