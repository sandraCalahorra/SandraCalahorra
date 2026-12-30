<template>
    <button type="button" class="admin-switch" role="switch" :aria-checked="modelValue" @click="$emit('update:modelValue', !modelValue)"><span>{{ label }}</span><i></i></button>
</template>

<script>
export default {
    props: {
        modelValue: { type: Boolean, required: true },
        label: { type: String, required: true },
    },

    emits: ['update:modelValue'],
};
</script>
