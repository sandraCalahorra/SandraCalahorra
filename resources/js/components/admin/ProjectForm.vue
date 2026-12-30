<template>
    <form ref="form" novalidate @submit.prevent="save">
        <header class="admin-top">
            <button type="button" class="admin-icon" title="Volver" aria-label="Volver a proyectos" :disabled="saving" @click="cancel"><AppIcon name="arrow-left" /></button>
            <h1>{{ project ? project.title : 'Proyecto nuevo' }}</h1>
            <span v-if="changed" class="admin-hint">Cambios sin guardar</span>
            <button class="admin-button primary" :disabled="saving || !changed">{{ saving ? 'Guardando…' : 'Guardar' }}</button>
            <ul v-if="errors.length" class="admin-error" role="alert"><li v-for="error in errors" :key="error">{{ error }}</li></ul>
        </header>

        <div class="admin-body admin-columns">
            <div class="grid gap-6 min-w-0">
                <fieldset class="admin-box p-6!">
                    <h2 class="mb-4">Contenido</h2>
                    <div class="admin-fields">
                        <TextField v-model="form.title" label="Título" @update:model-value="suggestSlug" />
                        <TextEditor v-model="form.summary" label="Resumen" />
                        <TextEditor v-model="form.problem" label="Problema que resuelve" />
                        <TextEditor v-model="form.role" label="Mi participación" />
                    </div>
                </fieldset>

                <fieldset class="admin-box p-6!">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                        <div>
                            <h2>Capturas</h2>
                            <p class="admin-hint">JPG, PNG o WebP de hasta 5 MB. La primera sale en la portada.</p>
                        </div>
                        <FileButton accept="image/jpeg,image/png,image/webp" multiple @files="addImages"><AppIcon name="add" />Añadir capturas</FileButton>
                    </div>
                    <p v-if="!form.screenshots.length">Sin capturas. En su lugar se muestra el dibujo elegido en «Ficha».</p>
                    <div class="grid gap-3">
                        <div v-for="(shot, i) in form.screenshots" :key="shot.key" class="admin-item">
                            <div class="admin-item-top"><h3>Captura {{ i + 1 }}</h3><ItemActions :index="i" :list="form.screenshots" label="captura" /></div>
                            <div class="grid grid-cols-[180px_minmax(0,1fr)] gap-4 items-start max-[640px]:grid-cols-1">
                                <img class="w-full rounded-[4px] border border-line" :src="shot.preview ?? shot.src" alt="">
                                <div class="grid gap-3">
                                    <TextField v-model="shot.name" label="Nombre" :maxlength="100" />
                                    <TextField v-model="shot.alt" label="Descripción para quien no ve la imagen" />
                                    <TextField v-model="shot.note" label="Nota" optional />
                                </div>
                            </div>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="admin-box p-6!">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                        <div>
                            <h2>Caso de estudio</h2>
                            <p class="admin-hint">Los apartados que se leen en la página del proyecto.</p>
                        </div>
                        <button type="button" class="admin-button" @click="form.sections.push({ key: nextKey(), title: '', copy: '', items: [] })"><AppIcon name="add" />Añadir apartado</button>
                    </div>
                    <p v-if="!form.sections.length">Sin apartados todavía.</p>
                    <div class="grid gap-3">
                        <div v-for="(section, i) in form.sections" :key="section.key" class="admin-item">
                            <div class="admin-item-top"><h3>Apartado {{ i + 1 }}</h3><ItemActions :index="i" :list="form.sections" label="apartado" /></div>
                            <div class="grid gap-3">
                                <TextField v-model="section.title" label="Título" />
                                <TextEditor v-model="section.copy" label="Texto" />
                                <div v-for="(item, j) in section.items" :key="item.key" class="grid gap-3 pt-2 border-t border-line">
                                    <div class="admin-item-top mb-0!"><h3>Punto {{ j + 1 }}</h3><ItemActions :index="j" :list="section.items" label="punto" /></div>
                                    <TextField v-model="item.name" label="Nombre" />
                                    <TextEditor v-model="item.detail" label="Detalle" />
                                </div>
                                <button type="button" class="admin-button justify-self-start" @click="section.items.push({ key: nextKey(), name: '', detail: '' })"><AppIcon name="add" />Añadir punto</button>
                            </div>
                        </div>
                    </div>
                </fieldset>
            </div>

            <fieldset class="admin-box p-6!">
                <h2 class="mb-4">Ficha</h2>
                <div class="grid gap-[18px]">
                    <SwitchField v-model="form.published" label="Visible en la web" />
                    <TextField v-model="form.slug" label="Dirección" prefix="/proyectos/" pattern="[a-z0-9]+(-[a-z0-9]+)*" hint="Minúsculas, números y guiones." @update:model-value="slugEdited = true" />
                    <TextField v-model="form.category" label="Categoría" placeholder="Aplicación web · Gestión" />
                    <TagsField v-model="form.technologies" label="Tecnologías" />
                    <TextField v-model="form.url" label="Enlace a la web" type="url" placeholder="https://" optional />
                    <TextField v-model="form.url_note" label="Nota junto al enlace" optional />
                    <SelectField v-model="form.illustration" label="Dibujo, si no hay capturas" :options="illustrations" />
                </div>
            </fieldset>
        </div>
    </form>
</template>

<script>
import { adminRequest } from '../../api.js';
import AppIcon from '../AppIcon.vue';
import ItemActions from './ItemActions.vue';
import FileButton from './fields/FileButton.vue';
import SelectField from './fields/SelectField.vue';
import SwitchField from './fields/SwitchField.vue';
import TagsField from './fields/TagsField.vue';
import TextEditor from './fields/TextEditor.vue';
import TextField from './fields/TextField.vue';
import { firstInvalid, showField } from './fields/field.js';

let lastKey = 0;
const nextKey = () => ++lastKey;

const illustrations = [
    { value: 'dashboard', label: 'Panel de gestión', icon: 'server' },
    { value: 'website', label: 'Página web', icon: 'window' },
    { value: 'components', label: 'Componentes', icon: 'code' },
];

export default {
    components: { AppIcon, FileButton, ItemActions, SelectField, SwitchField, TagsField, TextEditor, TextField },

    inject: ['ask', 'notify'],

    props: {
        project: { type: Object, default: null },
    },

    emits: ['close', 'expired'],

    data() {
        const project = this.project ?? {};

        return {
            errors: [],
            initial: '',
            saving: false,
            slugEdited: Boolean(this.project),
            form: {
                title: project.title ?? '',
                slug: project.slug ?? '',
                category: project.category ?? '',
                technologies: project.technologies ?? [],
                illustration: project.illustration ?? 'dashboard',
                published: project.published ?? true,
                summary: project.summary ?? '',
                problem: project.problem ?? '',
                role: project.role ?? '',
                url: project.url ?? '',
                url_note: project.url_note ?? '',
                screenshots: (project.screenshots ?? []).map((shot) => ({ note: '', ...shot, key: nextKey() })),
                sections: (project.sections ?? []).map(([title, copy, items]) => ({
                    key: nextKey(), title, copy, items: (items ?? []).map(([name, detail]) => ({ key: nextKey(), name, detail })),
                })),
            },
        };
    },

    computed: {
        changed() {
            return JSON.stringify(this.payload()) !== this.initial;
        },
    },

    methods: {
        nextKey,
        suggestSlug() {
            if (this.slugEdited) return;
            this.form.slug = this.form.title.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase()
                .replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
        },
        addImages(files) {
            this.errors = [];
            for (const file of files) {
                if (file.size > 5 * 1024 * 1024) {
                    this.errors.push(`«${file.name}» pesa más de 5 MB.`);
                    continue;
                }
                const preview = URL.createObjectURL(file);
                this.previews.push(preview);
                this.form.screenshots.push({ key: nextKey(), file, preview, src: '', name: '', alt: '', note: '' });
            }
        },
        // Lo que se envía a la API. También sirve para saber si hay cambios.
        payload() {
            return {
                ...this.form,
                screenshots: this.form.screenshots.map(({ name, src, alt, note }) => ({ name, src, alt, note })),
                sections: this.form.sections.map(({ title, copy, items }) => [title, copy, items.map(({ name, detail }) => [name, detail])]),
            };
        },
        async save() {
            const invalid = firstInvalid(this.$refs.form);
            if (invalid) return showField(invalid);
            this.saving = true;
            this.errors = [];
            try {
                // Las capturas nuevas se suben ahora y no al elegirlas, para no dejar archivos sueltos si se cancela.
                for (const shot of this.form.screenshots) {
                    if (shot.src) continue;
                    const body = new FormData();
                    body.append('image', shot.file);
                    shot.src = (await adminRequest('images', { method: 'POST', body })).src;
                }
                await adminRequest(this.project ? 'projects/' + this.project.slug : 'projects', {
                    method: this.project ? 'PUT' : 'POST',
                    body: this.payload(),
                });
                this.notify('Proyecto guardado');
                this.$emit('close');
            } catch (error) {
                if (error.status === 401) this.$emit('expired');
                this.errors = error.errors ? [...new Set(Object.values(error.errors).flat())] : [error.message];
            }
            this.saving = false;
        },
        async cancel() {
            if (!this.changed || await this.ask({
                title: '¿Descartar los cambios?', text: 'Hay cambios sin guardar y se perderán.', action: 'Descartar',
            })) this.$emit('close');
        },
        warn(event) {
            if (this.changed) event.preventDefault();
        },
    },

    created() {
        this.illustrations = illustrations;
        this.previews = [];
        this.initial = JSON.stringify(this.payload());
    },

    mounted() {
        window.scrollTo(0, 0);
        window.addEventListener('beforeunload', this.warn);
    },

    beforeUnmount() {
        window.removeEventListener('beforeunload', this.warn);
        this.previews.forEach((preview) => URL.revokeObjectURL(preview));
    },
};
</script>
