<template>
    <button type="button" class="admin-tool" :title="label" :aria-label="label" :aria-pressed="active" @mousedown.prevent><AppIcon :name="icon" /></button>
</template>

<script>
import AppIcon from '../../AppIcon.vue';

// Botón de la barra de un editor. `mousedown.prevent` evita que se pierda el texto seleccionado.
export default {
    components: { AppIcon },

    props: {
        icon: { type: String, required: true },
        label: { type: String, required: true },
        active: { type: Boolean, default: undefined },
    },
};
</script>
