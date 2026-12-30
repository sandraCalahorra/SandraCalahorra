import FormField from './FormField.vue';

let lastId = 0;

const reason = (validity) => {
    if (validity.valueMissing) return 'Rellena este campo.';
    if (validity.typeMismatch) return 'El formato no es válido.';
    return 'Revisa este campo.';
};

// Lo común a todos los campos del panel: etiqueta, ayuda y aviso de error.
export default {
    components: { FormField },

    props: {
        label: { type: String, required: true },
        hint: String,
        optional: Boolean,
    },

    emits: ['update:modelValue'],

    data() {
        return { error: '', id: 'campo-' + ++lastId };
    },

    computed: {
        frame() {
            return { id: this.id, label: this.label, hint: this.hint, optional: this.optional, error: this.error };
        },
        // Para el elemento que recibe el foco.
        described() {
            return { 'aria-describedby': this.error || this.hint ? this.id + '-ayuda' : null, 'aria-invalid': this.error ? 'true' : null };
        },
    },

    watch: {
        modelValue() {
            this.error = '';
        },
    },

    methods: {
        fail(event) {
            event.preventDefault();
            this.error = reason(event.target.validity);
        },
    },
};

// Marca los campos con errores y devuelve el primero, o null si está todo bien.
export function firstInvalid(form) {
    return form.checkValidity() ? null : form.querySelector(':is(input, textarea):invalid');
}

export function showField(input) {
    input.closest('.admin-field').scrollIntoView({ block: 'center' });
    input.focus({ preventScroll: true });
}
