<template>
    <form class="grid gap-[7px] p-5 md:p-8 bg-page text-ink rounded-[24px]
        shadow-[0_12px_28px_#0002] [&_h3]:mb-2 [&_label]:text-[.84rem] [&_label]:mt-1 [&_input]:w-full
        [&_input]:px-2.5 [&_input]:py-2 [&_input]:bg-paper [&_input]:rounded-[11px]
        [&_input]:border [&_input]:border-line [&_input]:text-ink [&_textarea]:w-full
        [&_textarea]:px-2.5 [&_textarea]:py-2 [&_textarea]:bg-paper [&_textarea]:rounded-[11px]
        [&_textarea]:border [&_textarea]:border-line [&_textarea]:text-ink [&_textarea]:resize-y
        [&_.button]:mt-[7px] [&_[aria-invalid='true']]:[border-color:var(--pink)] [&_small]:text-blush
        [&_p]:text-muted" @submit.prevent="submit">
        <h3>Escríbeme</h3>
        <label for="contact-name">Nombre</label>
        <input id="contact-name" v-model="form.name" autocomplete="name" maxlength="120" :aria-invalid="!!errors.name" required>
        <small v-if="errors.name">Escribe un nombre de hasta 120 caracteres.</small>
        <label for="contact-email">Correo electrónico</label>
        <input id="contact-email" v-model="form.email" type="email" autocomplete="email" maxlength="254" :aria-invalid="!!errors.email" required>
        <small v-if="errors.email">Introduce un correo válido.</small>
        <label for="contact-message">Mensaje</label>
        <textarea id="contact-message" v-model="form.message" placeholder="Cuéntame tu idea…" rows="4" maxlength="5000" :aria-invalid="!!errors.message" required></textarea>
        <small v-if="errors.message">Escribe un mensaje de hasta 5000 caracteres.</small>
        <button class="button inline-flex items-center justify-center gap-2 border border-transparent rounded-full bg-ink
            text-page text-[.84rem] font-semibold px-5 py-2.5 transition duration-200
            hover:-translate-y-0.5" type="submit" :disabled="sending">{{ sending ? 'Enviando…' : 'Enviar mensaje' }}<AppIcon v-if="!sending" name="send" /></button>
        <p v-if="status" role="status">{{ status }}</p>
    </form>
</template>

<script>
import { request } from '../api.js';
import AppIcon from './AppIcon.vue';

export default {
    components: { AppIcon },

    data() {
        return {
            form: { name: '', email: '', message: '' },
            sending: false,
            status: '',
            errors: {},
        };
    },

    methods: {
        async submit() {
            if (this.sending) return;
            this.sending = true;
            this.status = '';
            this.errors = {};

            try {
                const data = await request('contact', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(this.form),
                });
                Object.assign(this.form, { name: '', email: '', message: '' });
                this.status = data.message;
            } catch (error) {
                this.errors = error.errors ?? {};
                this.status = error.status === 422
                    ? 'Revisa los campos marcados.'
                    : error.status === 429
                        ? 'Has enviado varios mensajes. Espera un minuto y vuelve a intentarlo.'
                        : 'No se pudo guardar el mensaje. Vuelve a intentarlo.';
            } finally {
                this.sending = false;
            }
        },
    },
};
</script>
