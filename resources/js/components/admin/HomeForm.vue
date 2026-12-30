<template>
    <form ref="form" novalidate @submit.prevent="save">
        <header class="admin-top">
            <h1>Portada</h1>
            <template v-if="content">
                <span v-if="changed" class="admin-hint">Cambios sin guardar</span>
                <button class="admin-button primary" :disabled="saving || !changed">{{ saving ? 'Guardando…' : 'Guardar' }}</button>
            </template>
            <ul v-if="errors.length" class="admin-error" role="alert"><li v-for="error in errors" :key="error">{{ error }}</li></ul>
        </header>
        <div class="admin-body">
            <p v-if="!content && !errors.length">Cargando…</p>
            <div v-else-if="content" class="admin-split">
                <nav class="admin-nav" aria-label="Secciones de la portada">
                    <button v-for="[id, legend] in groups" :key="id" type="button" :aria-current="section === id ? 'true' : null" @click="open(id)">{{ legend }}</button>
                </nav>
                <fieldset v-for="[id, legend, fields] in groups" v-show="section === id" :key="id" :data-section="id" class="admin-box p-6!">
                    <h2 class="mb-4">{{ legend }}</h2>
                    <div class="admin-fields">
                        <ContentField v-for="field in fields" :key="field.name" :field="field" :target="content[id]" />
                        <div v-if="id === 'contact'" class="admin-item flex flex-wrap items-center justify-between gap-3 pt-4!">
                            <div>
                                <h3>Currículum</h3>
                                <p class="admin-hint">{{ cv ? `Al guardar se publicará «${cv.name}».` : 'PDF de hasta 5 MB.' }} <a class="underline" :href="content.contact.cv" target="_blank">Ver el actual</a></p>
                            </div>
                            <FileButton accept="application/pdf" @files="chooseCv">Cambiar CV</FileButton>
                        </div>
                    </div>
                </fieldset>
            </div>
        </div>
    </form>
</template>

<script>
import { adminRequest } from '../../api.js';
import ContentField from './ContentField.vue';
import FileButton from './fields/FileButton.vue';
import { firstInvalid, showField } from './fields/field.js';

const title = { name: 'title', label: 'Título', type: 'title', hint: 'Selecciona unas palabras y pulsa «Destacar» para darles color.' };
const description = { name: 'description', label: 'Descripción', type: 'text' };
const name = { name: 'title', label: 'Título' };
const copy = { name: 'copy', label: 'Texto' };
const icons = [
    ['window', 'Ventana'], ['server', 'Servidor'], ['palette', 'Paleta'], ['tools', 'Herramientas'], ['code', 'Código'],
    ['edit', 'Lápiz'], ['search', 'Lupa'], ['sync', 'Flechas'], ['mail', 'Sobre'], ['send', 'Avión de papel'],
].map(([value, label]) => ({ value, label, icon: value }));

export default {
    components: { ContentField, FileButton },

    inject: ['notify'],

    emits: ['expired'],

    data() {
        return { content: null, cv: null, errors: [], initial: 'null', saving: false, section: 'hero' };
    },

    computed: {
        changed() {
            return Boolean(this.cv) || JSON.stringify(this.content) !== this.initial;
        },
    },

    methods: {
        chooseCv([file]) {
            this.errors = file.size > 5 * 1024 * 1024 ? ['El CV pesa más de 5 MB.'] : [];
            if (!this.errors.length) this.cv = file;
        },
        async run(action) {
            this.errors = [];
            try {
                await action();
            } catch (error) {
                if (error.status === 401) this.$emit('expired');
                this.errors = error.errors ? [...new Set(Object.values(error.errors).flat())] : [error.message];
            }
        },
        open(id) {
            this.section = id;
            window.scrollTo(0, 0);
        },
        async save() {
            // El campo que falta puede estar en una sección que no se ve: se abre antes de señalarlo.
            const invalid = firstInvalid(this.$refs.form);
            if (invalid) {
                this.section = invalid.closest('fieldset').dataset.section;
                await this.$nextTick();
                showField(invalid);
                return;
            }
            this.saving = true;
            await this.run(async () => {
                if (this.cv) {
                    const body = new FormData();
                    body.append('cv', this.cv);
                    this.content.contact.cv = (await adminRequest('cv', { method: 'POST', body })).src;
                    this.cv = null;
                }
                const sent = JSON.stringify(this.content);
                await adminRequest('home', { method: 'PUT', body: this.content });
                this.initial = sent;
                this.notify('Portada guardada');
            });
            this.saving = false;
        },
        warn(event) {
            if (this.changed) event.preventDefault();
        },
    },

    created() {
        this.groups = [
            ['hero', 'Inicio', [
                { name: 'role', label: 'Profesión' }, title,
                { name: 'intro', label: 'Presentación', type: 'text' }, { name: 'areas', label: 'Especialidades', type: 'tags' },
            ]],
            ['about', 'Sobre mí', [
                title, { name: 'lead', label: 'Texto principal', type: 'text' },
                { name: 'text', label: 'Texto secundario', type: 'text' },
                { name: 'stats', label: 'Datos', type: 'list', fields: [{ name: 'value', label: 'Destacado', half: true }, { ...name, half: true }, copy] },
                { name: 'principles', label: 'Filosofía de trabajo', type: 'list', fields: [name, copy] },
                { name: 'experience', label: 'He trabajado en', type: 'tags' },
            ]],
            ['skills', 'Habilidades', [
                title, description,
                {
                    name: 'items', label: 'Tarjetas', type: 'list', item: 'tarjeta',
                    fields: [{ ...name, half: true }, { name: 'icon', label: 'Icono', type: 'select', options: icons, half: true }, copy, { name: 'tags', label: 'Etiquetas', type: 'tags' }],
                    blank: () => ({ title: '', copy: '', icon: 'code', tags: [] }),
                },
            ]],
            ['projects', 'Proyectos', [
                title, description,
                { name: 'now', label: 'Ahora mismo', hint: 'Déjalo vacío para no mostrarlo.', optional: true }, { name: 'now_tags', label: 'Etiquetas de «Ahora mismo»', type: 'tags' },
            ]],
            ['process', 'Proceso', [title, description, { name: 'phases', label: 'Fases', type: 'list', fields: [name, copy] }]],
            ['contact', 'Contacto', [
                title, { name: 'text', label: 'Texto', type: 'text' },
                { name: 'email', label: 'Correo que se muestra', type: 'email' }, { name: 'github', label: 'Enlace de GitHub', type: 'url' },
            ]],
        ];
    },

    async mounted() {
        window.addEventListener('beforeunload', this.warn);
        await this.run(async () => {
            const content = await adminRequest('home');
            this.initial = JSON.stringify(content);
            this.content = content;
        });
    },

    beforeUnmount() {
        window.removeEventListener('beforeunload', this.warn);
    },
};
</script>
