<template>
    <header class="admin-top"><h1>Mensajes</h1></header>
    <div class="admin-body">
        <p v-if="error" class="admin-error" role="alert">{{ error }}</p>
        <p v-if="!messages && !error">Cargando…</p>
        <p v-else-if="messages && !messages.length">No hay mensajes. Aquí verás lo que te escriban desde el formulario de contacto.</p>
        <div v-else-if="messages" class="admin-box admin-inbox" :class="{ reading }">
            <ul>
                <li v-for="message in messages" :key="message.id">
                    <button :aria-current="message === selected ? 'true' : null" @click="open(message)">
                        <span class="flex justify-between gap-3"><strong class="truncate">{{ message.name }}</strong><span class="admin-hint whitespace-nowrap">{{ date(message.created_at, { day: 'numeric', month: 'short' }) }}</span></span>
                        <span class="admin-hint truncate">{{ message.message }}</span>
                    </button>
                </li>
            </ul>
            <article v-if="selected" class="p-6 min-w-0">
                <button class="admin-button admin-back mb-4" @click="reading = false"><AppIcon name="arrow-left" />Mensajes</button>
                <div class="flex flex-wrap items-start justify-between gap-3 pb-4 mb-5 border-b border-line">
                    <div class="min-w-0">
                        <h2>{{ selected.name }}</h2>
                        <p class="break-words">{{ selected.email }}</p>
                        <p class="admin-hint">{{ date(selected.created_at) }}</p>
                    </div>
                    <div class="flex items-center gap-1">
                        <a class="admin-button" :href="'mailto:' + selected.email"><AppIcon name="mail" />Responder</a>
                        <button class="admin-icon danger" title="Borrar" :aria-label="`Borrar el mensaje de ${selected.name}`" @click="remove(selected)"><AppIcon name="delete" /></button>
                    </div>
                </div>
                <p class="whitespace-pre-wrap break-words text-ink max-w-[70ch]">{{ selected.message }}</p>
            </article>
        </div>
    </div>
</template>

<script>
import { adminRequest } from '../../api.js';
import AppIcon from '../AppIcon.vue';

export default {
    components: { AppIcon },

    inject: ['ask', 'notify'],

    emits: ['expired'],

    data() {
        return { error: '', messages: null, reading: false, selected: null };
    },

    methods: {
        date(value, options = { dateStyle: 'long', timeStyle: 'short' }) {
            return new Date(value).toLocaleString('es-ES', options);
        },
        async run(action) {
            this.error = '';
            try {
                await action();
            } catch (error) {
                if (error.status === 401) this.$emit('expired');
                this.error = error.message;
            }
        },
        open(message) {
            this.selected = message;
            this.reading = true;
        },
        async remove(message) {
            if (!await this.ask({
                title: '¿Borrar el mensaje?', text: `Se borrará el mensaje de ${message.name}. No se puede deshacer.`, action: 'Borrar',
            })) return;
            this.run(async () => {
                await adminRequest('messages/' + message.id, { method: 'DELETE' });
                this.messages = this.messages.filter((other) => other !== message);
                this.selected = this.messages[0];
                this.reading = false;
                this.notify('Mensaje borrado');
            });
        },
    },

    mounted() {
        this.run(async () => {
            this.messages = await adminRequest('messages');
            this.selected = this.messages[0];
        });
    },
};
</script>
