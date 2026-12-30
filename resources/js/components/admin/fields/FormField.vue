<template>
    <div class="admin-field" :class="{ invalid: error }">
        <label :id="id + '-etiqueta'" :for="id">{{ label }}<span v-if="optional" class="admin-hint"> (opcional)</span></label>
        <slot />
        <p v-if="error || hint" :id="id + '-ayuda'" class="admin-hint">{{ error || hint }}</p>
    </div>
</template>

<script>
// Marco de un campo: etiqueta arriba y, debajo, la ayuda o el error.
export default {
    props: {
        id: { type: String, required: true },
        label: { type: String, required: true },
        hint: String,
        error: String,
        optional: Boolean,
    },
};
</script>
