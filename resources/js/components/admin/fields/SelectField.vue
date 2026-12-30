<template>
    <FormField v-bind="frame">
        <Listbox :model-value="modelValue" as="div" class="relative" @update:model-value="$emit('update:modelValue', $event)">
            <ListboxButton :id="id" class="admin-control admin-select" :aria-labelledby="`${id}-etiqueta ${id}`">
                <AppIcon v-if="current?.icon" :name="current.icon" />
                <span class="mr-auto truncate">{{ current?.label ?? 'Elegir…' }}</span>
                <AppIcon name="chevron-down" class="text-muted" />
            </ListboxButton>
            <ListboxOptions class="admin-options" :aria-labelledby="id + '-etiqueta'">
                <ListboxOption v-for="option in options" :key="option.value" v-slot="{ active, selected }" as="template" :value="option.value">
                    <li :class="{ active, selected }">
                        <AppIcon v-if="option.icon" :name="option.icon" />
                        <span class="mr-auto">{{ option.label }}</span>
                        <AppIcon v-if="selected" name="check" />
                    </li>
                </ListboxOption>
            </ListboxOptions>
        </Listbox>
    </FormField>
</template>

<script>
import { Listbox, ListboxButton, ListboxOption, ListboxOptions } from '@headlessui/vue';
import AppIcon from '../../AppIcon.vue';
import field from './field.js';

export default {
    components: { AppIcon, Listbox, ListboxButton, ListboxOption, ListboxOptions },

    mixins: [field],

    props: {
        modelValue: String,
        // [{ value, label, icon? }]
        options: { type: Array, required: true },
    },

    computed: {
        current() {
            return this.options.find(({ value }) => value === this.modelValue);
        },
    },
};
</script>
