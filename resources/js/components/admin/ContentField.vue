<template>
    <div v-if="field.type === 'list'" class="grid gap-3 mt-2">
        <div class="flex items-center justify-between gap-3">
            <h3>{{ field.label }}</h3>
            <button v-if="field.blank" type="button" class="admin-button" @click="target[field.name].push(field.blank())"><AppIcon name="add" />Añadir {{ field.item }}</button>
        </div>
        <div v-for="(item, i) in target[field.name]" :key="keyOf(item)" class="admin-item">
            <div class="admin-item-top"><h4 class="admin-hint">{{ i + 1 }} de {{ target[field.name].length }}</h4><ItemActions v-if="field.blank" :index="i" :list="target[field.name]" :label="field.item" /></div>
            <div class="admin-fields"><ContentField v-for="child in field.fields" :key="child.name" :class="{ half: child.half }" :field="child" :target="item" /></div>
        </div>
    </div>
    <component :is="component" v-else v-model="target[field.name]" v-bind="options" />
</template>

<script>
import { toRaw } from 'vue';
import AppIcon from '../AppIcon.vue';
import ItemActions from './ItemActions.vue';
import SelectField from './fields/SelectField.vue';
import TagsField from './fields/TagsField.vue';
import TextEditor from './fields/TextEditor.vue';
import TextField from './fields/TextField.vue';
import TitleField from './fields/TitleField.vue';

const components = { select: SelectField, tags: TagsField, text: TextEditor, title: TitleField };
const keys = new WeakMap();
let lastKey = 0;

// Un campo del formulario de la portada. Escribe directamente en el objeto que recibe.
export default {
    name: 'ContentField',

    components: { AppIcon, ItemActions },

    props: {
        field: { type: Object, required: true },
        target: { type: Object, required: true },
    },

    computed: {
        component() {
            return components[this.field.type] ?? TextField;
        },
        options() {
            const { label, hint, optional, options, type } = this.field;
            if (type === 'select') return { label, hint, options };
            return this.component === TextField ? { label, hint, optional, type } : { label, hint };
        },
    },

    methods: {
        keyOf(item) {
            const raw = toRaw(item);
            if (!keys.has(raw)) keys.set(raw, ++lastKey);
            return keys.get(raw);
        },
    },
};
</script>
