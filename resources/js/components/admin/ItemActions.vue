<template>
    <div class="flex">
        <button type="button" class="admin-icon" :disabled="index === 0" title="Subir" :aria-label="'Subir ' + label" @click="move(-1)"><AppIcon name="arrow-up" /></button>
        <button type="button" class="admin-icon" :disabled="index === list.length - 1" title="Bajar" :aria-label="'Bajar ' + label" @click="move(1)"><AppIcon name="arrow-down" /></button>
        <button type="button" class="admin-icon danger" title="Quitar" :aria-label="'Quitar ' + label" @click="list.splice(index, 1)"><AppIcon name="delete" /></button>
    </div>
</template>

<script>
import AppIcon from '../AppIcon.vue';

// Botones para ordenar y quitar un elemento de una lista del formulario. Modifica la lista recibida.
export default {
    components: { AppIcon },

    props: {
        index: { type: Number, required: true },
        list: { type: Array, required: true },
        label: { type: String, required: true },
    },

    methods: {
        move(step) {
            this.list.splice(this.index + step, 0, ...this.list.splice(this.index, 1));
        },
    },
};
</script>
