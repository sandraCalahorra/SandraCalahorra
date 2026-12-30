<template>
    <FormField v-bind="frame">
        <span class="admin-control">
            <span v-if="prefix" class="text-muted">{{ prefix }}</span>
            <input :id="id" :value="modelValue" :type="type" :required="!optional" :maxlength="maxlength" :placeholder="placeholder"
                :pattern="pattern" :autocomplete="autocomplete" v-bind="described" @input="$emit('update:modelValue', $event.target.value)" @invalid="fail">
        </span>
    </FormField>
</template>

<script>
import field from './field.js';

export default {
    mixins: [field],

    props: {
        modelValue: { type: String, default: '' },
        type: { type: String, default: 'text' },
        maxlength: { type: Number, default: 255 },
        prefix: String,
        placeholder: String,
        pattern: String,
        autocomplete: { type: String, default: 'off' },
    },
};
</script>
