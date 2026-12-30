<template>
    <div class="admin">
        <main v-if="authenticated === false" class="grid min-h-screen place-items-center p-4">
            <form class="admin-box grid gap-5 w-full max-w-[380px] p-8" novalidate @submit.prevent="login">
                <p class="admin-brand p-0! text-ink"><b>SC</b>Sandra Calahorra</p>
                <h1>Entrar al panel</h1>
                <TextField v-model="credentials.email" label="Correo electrónico" type="email" autocomplete="username" />
                <TextField v-model="credentials.password" label="Contraseña" type="password" autocomplete="current-password" />
                <p v-if="error" class="admin-error m-0!" role="alert">{{ error }}</p>
                <button class="admin-button primary" :disabled="busy">{{ busy ? 'Entrando…' : 'Entrar' }}</button>
            </form>
        </main>

        <div v-else-if="authenticated" class="admin-shell">
            <aside class="admin-side">
                <p class="admin-brand text-ink"><b>SC</b>Sandra Calahorra</p>
                <nav class="admin-nav main" aria-label="Panel">
                    <button v-for="[id, label, icon] in tabs" :key="id" :aria-current="tab === id ? 'page' : null" @click="select(id)"><AppIcon :name="icon" />{{ label }}</button>
                </nav>
                <div class="admin-nav tools mt-auto max-[900px]:mt-0">
                    <a href="/" target="_blank"><AppIcon name="new-tab" /><span>Ver la web</span></a>
                    <button @click="toggleTheme"><AppIcon :name="dark ? 'sun' : 'moon'" /><span>{{ dark ? 'Tema claro' : 'Tema oscuro' }}</span></button>
                    <button @click="logout"><AppIcon name="sign-out" /><span>Salir</span></button>
                </div>
            </aside>
            <main>
                <p v-if="error" class="admin-error m-4!" role="alert">{{ error }}</p>
                <ProjectForm v-if="editing !== undefined" ref="view" :project="editing" @close="editing = undefined" @expired="expire" />
                <ProjectList v-else-if="tab === 'proyectos'" @edit="editing = $event" @expired="expire" />
                <HomeForm v-else-if="tab === 'portada'" ref="view" @expired="expire" />
                <MessageList v-else @expired="expire" />
            </main>
        </div>

        <main v-else-if="error" class="p-8" role="alert"><p class="admin-error">{{ error }}</p></main>

        <p v-if="notice" class="admin-toast" role="status">{{ notice }}</p>
        <dialog ref="dialog" class="admin-dialog" aria-labelledby="admin-dialog-title" @close="answer($refs.dialog.returnValue === 'yes')">
            <form method="dialog" class="grid gap-3">
                <h2 id="admin-dialog-title">{{ question.title }}</h2>
                <p>{{ question.text }}</p>
                <div class="flex flex-wrap justify-end gap-2 mt-3">
                    <button class="admin-button" value="no" autofocus>Cancelar</button>
                    <button class="admin-button danger" value="yes">{{ question.action }}</button>
                </div>
            </form>
        </dialog>
    </div>
</template>

<script>
import '../../css/admin.css';
import { adminRequest } from '../api.js';
import { hideLoader } from '../loader.js';
import AppIcon from '../components/AppIcon.vue';
import HomeForm from '../components/admin/HomeForm.vue';
import MessageList from '../components/admin/MessageList.vue';
import ProjectForm from '../components/admin/ProjectForm.vue';
import ProjectList from '../components/admin/ProjectList.vue';
import TextField from '../components/admin/fields/TextField.vue';
import { firstInvalid, showField } from '../components/admin/fields/field.js';

const tabs = [['proyectos', 'Proyectos', 'folder'], ['portada', 'Portada', 'home'], ['mensajes', 'Mensajes', 'mail']];

export default {
    components: { AppIcon, HomeForm, MessageList, ProjectForm, ProjectList, TextField },

    inject: ['dark', 'toggleTheme'],

    // Lo que usan las pantallas del panel para preguntar y avisar.
    provide() {
        return { ask: this.ask, notify: this.notify };
    },

    data() {
        const { seccion } = this.$route.query;

        return {
            authenticated: null,
            busy: false,
            credentials: { email: '', password: '' },
            // undefined: listado; null: proyecto nuevo; objeto: proyecto que se edita.
            editing: undefined,
            error: '',
            notice: '',
            question: {},
            tab: tabs.some(([id]) => id === seccion) ? seccion : 'proyectos',
            tabs,
        };
    },

    methods: {
        // Pregunta antes de algo que no se puede deshacer. Devuelve una promesa con true o false.
        ask(question) {
            this.question = question;
            this.$refs.dialog.returnValue = '';
            this.$refs.dialog.showModal();
            return new Promise((resolve) => { this.answer = resolve; });
        },
        notify(text) {
            clearTimeout(this.timer);
            this.notice = text;
            this.timer = setTimeout(() => { this.notice = ''; }, 3500);
        },
        async canLeave() {
            return !this.$refs.view?.changed || this.ask({
                title: '¿Descartar los cambios?', text: 'Hay cambios sin guardar y se perderán.', action: 'Descartar',
            });
        },
        async login({ target }) {
            const invalid = firstInvalid(target);
            if (invalid) return showField(invalid);
            this.busy = true;
            this.error = '';
            try {
                await adminRequest('session', { method: 'POST', body: this.credentials });
                this.authenticated = true;
            } catch (error) {
                this.error = error.message;
            }
            this.credentials.password = '';
            this.busy = false;
        },
        async select(id) {
            if ((id === this.tab && this.editing === undefined) || !await this.canLeave()) return;
            this.editing = undefined;
            this.tab = id;
            // Así, al recargar se vuelve a la misma pantalla.
            this.$router.replace({ query: { seccion: id } });
        },
        async logout() {
            if (!await this.canLeave()) return;
            try {
                await adminRequest('session', { method: 'DELETE' });
            } catch (error) {
                if (error.status !== 401) {
                    this.error = error.message;
                    return;
                }
            }
            this.editing = undefined;
            this.authenticated = false;
            this.error = '';
        },
        expire() {
            this.editing = undefined;
            this.authenticated = false;
            this.error = 'La sesión ha caducado. Vuelve a entrar.';
        },
    },

    created() {
        this.answer = () => {};
    },

    async mounted() {
        document.title = 'Panel · Sandra Calahorra';
        try {
            this.authenticated = (await adminRequest('session')).authenticated;
        } catch (error) {
            this.error = error.message;
        }
        hideLoader();
    },

    beforeUnmount() {
        clearTimeout(this.timer);
    },
};
</script>
