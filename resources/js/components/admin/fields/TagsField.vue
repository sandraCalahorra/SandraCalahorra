<template>
    <FormField v-bind="frame">
        <div class="admin-control admin-tags" @click.self="$refs.input.focus()">
            <span v-for="(tag, i) in modelValue" :key="tag" class="admin-tag">{{ tag }}<button type="button" :aria-label="'Quitar ' + tag" @click="remove(i)"><AppIcon name="close" /></button></span>
            <input :id="id" ref="input" v-model="text" type="text" maxlength="100" autocomplete="off" :placeholder="modelValue.length ? 'Añadir…' : 'Escribe y pulsa Enter'" v-bind="described"
                @keydown.enter.prevent="add" @keydown.backspace="removeLast" @input="split" @blur="add">
        </div>
    </FormField>
</template>

<script>
import AppIcon from '../../AppIcon.vue';
import field from './field.js';

// Lista de etiquetas: se añaden con Enter o coma y se quitan con la ×.
export default {
    components: { AppIcon },

    mixins: [field],

    props: {
        modelValue: { type: Array, required: true },
    },

    data() {
        return { text: '' };
    },

    methods: {
        add() {
            const tags = this.text.split(',').map((tag) => tag.trim()).filter(Boolean);
            this.text = '';
            if (tags.length) this.$emit('update:modelValue', [...new Set([...this.modelValue, ...tags])]);
        },
        split() {
            if (this.text.includes(',')) this.add();
        },
        remove(index) {
            this.$emit('update:modelValue', this.modelValue.filter((tag, i) => i !== index));
            this.$refs.input.focus();
        },
        removeLast() {
            if (!this.text && this.modelValue.length) this.remove(this.modelValue.length - 1);
        },
    },
};
</script>
