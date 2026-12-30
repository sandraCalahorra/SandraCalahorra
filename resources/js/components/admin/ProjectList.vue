<template>
    <header class="admin-top">
        <h1>Proyectos</h1>
        <button class="admin-button primary" @click="$emit('edit', null)"><AppIcon name="add" />Añadir proyecto</button>
    </header>
    <div class="admin-body">
        <p v-if="error" class="admin-error" role="alert">{{ error }}</p>
        <p v-if="!loaded && !error">Cargando…</p>
        <p v-else-if="loaded && !projects.length">Todavía no hay proyectos. Añade el primero para que aparezca en la portada.</p>
        <template v-else-if="loaded">
            <p class="mb-4">Aparecen en la web en este mismo orden. Los ocultos solo los ves aquí.</p>
            <ul class="admin-box p-0 m-0 list-none">
                <li v-for="(project, i) in projects" :key="project.slug" class="admin-row">
                    <div class="order flex">
                        <button class="admin-icon" :disabled="busy || i === 0" title="Subir" :aria-label="`Subir ${project.title}`" @click="move(i, -1)"><AppIcon name="arrow-up" /></button>
                        <button class="admin-icon" :disabled="busy || i === projects.length - 1" title="Bajar" :aria-label="`Bajar ${project.title}`" @click="move(i, 1)"><AppIcon name="arrow-down" /></button>
                    </div>
                    <img v-if="project.screenshots?.length" class="admin-thumb" :src="project.screenshots[0].src" alt="">
                    <span v-else class="admin-thumb"><AppIcon name="image" /></span>
                    <div class="title">
                        <h2><button class="text-left hover:text-accent" @click="$emit('edit', project)">{{ project.title }}</button></h2>
                        <p class="admin-hint">{{ project.category }}</p>
                    </div>
                    <SwitchField class="state" :model-value="project.published" :label="project.published ? 'Visible' : 'Oculto'" :disabled="busy" :aria-label="`${project.title}: visible en la web`" @update:model-value="toggle(project)" />
                    <div class="actions flex items-center gap-1">
                        <button class="admin-icon" :disabled="busy" title="Editar" :aria-label="`Editar ${project.title}`" @click="$emit('edit', project)"><AppIcon name="edit" /></button>
                        <button class="admin-icon danger" :disabled="busy" title="Borrar" :aria-label="`Borrar ${project.title}`" @click="remove(project)"><AppIcon name="delete" /></button>
                    </div>
                </li>
            </ul>
        </template>
    </div>
</template>

<script>
import { adminRequest } from '../../api.js';
import AppIcon from '../AppIcon.vue';
import SwitchField from './fields/SwitchField.vue';

export default {
    components: { AppIcon, SwitchField },

    inject: ['ask', 'notify'],

    emits: ['edit', 'expired'],

    data() {
        return { busy: false, error: '', loaded: false, projects: [] };
    },

    methods: {
        async run(action) {
            this.busy = true;
            this.error = '';
            try {
                await action();
                this.loaded = true;
            } catch (error) {
                if (error.status === 401) this.$emit('expired');
                this.error = error.message;
            }
            this.busy = false;
        },
        load() {
            return this.run(async () => { this.projects = await adminRequest('projects'); });
        },
        move(from, step) {
            const slugs = this.projects.map(({ slug }) => slug);
            slugs.splice(from + step, 0, ...slugs.splice(from, 1));
            return this.run(async () => { this.projects = await adminRequest('project-order', { method: 'PUT', body: { slugs } }); });
        },
        toggle(project) {
            return this.run(async () => {
                const body = { ...project, screenshots: project.screenshots ?? [], published: !project.published };
                Object.assign(project, await adminRequest('projects/' + project.slug, { method: 'PUT', body }));
                this.notify(project.published ? 'Proyecto publicado' : 'Proyecto oculto');
            });
        },
        async remove(project) {
            if (!await this.ask({
                title: '¿Borrar el proyecto?', text: `Se borrarán «${project.title}» y las capturas que subiste. No se puede deshacer.`, action: 'Borrar',
            })) return;
            this.run(async () => {
                await adminRequest('projects/' + project.slug, { method: 'DELETE' });
                this.projects = this.projects.filter((other) => other !== project);
                this.notify('Proyecto borrado');
            });
        },
    },

    mounted() {
        this.load();
    },
};
</script>
