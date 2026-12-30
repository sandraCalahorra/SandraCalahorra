<template>
    <article class="group panel border border-line rounded-[22px]
        [background:linear-gradient(150deg,_var(--paper),_var(--panel))] shadow-[var(--shadow)] grid grid-cols-2
        overflow-hidden [&.reversed_.project-art]:[order:2] max-[781px]:grid-cols-1
        max-[781px]:gap-[0] max-[781px]:[&.reversed_.project-art]:[order:0]" :class="{ reversed }">
        <div class="project-art relative grid place-items-center p-8 min-h-[300px]
            [background:linear-gradient(135deg,_var(--lavender),_var(--rose))] [&.dashboard]:bg-lavender
            [&.website]:bg-rose-tint [&_small]:absolute [&_small]:bottom-[12px] [&_small]:right-[14px]
            [&_small]:[font:.67rem_ui-monospace,_monospace] [&_small]:text-muted max-[781px]:min-h-0
            max-[781px]:p-[34px] max-[781px]:[&_.devices]:max-w-[480px]" :class="project.illustration">
            <span class="absolute top-[8px] left-[19px] [font:5rem/1_var(--serif)] opacity-[.1]" :class="{ 'max-[781px]:hidden': screenshot }" aria-hidden="true">{{ projectNumber }}</span>
            <BrowserFrame v-if="screenshot" class="relative w-full">
                <img class="block w-full [aspect-ratio:2.12] object-cover object-top transition-transform duration-500 motion-safe:group-hover:scale-[1.03]" :src="screenshot.src" :alt="screenshot.alt" loading="lazy">
            </BrowserFrame>
            <DeviceIllustration v-else :type="project.illustration" />
            <small v-if="!screenshot">Vista ilustrativa</small>
        </div>
        <div class="p-6 md:p-8 lg:p-11 [&_h3]:[margin:10px_0_14px] [&_h3]:text-2xl sm:[&_h3]:text-3xl lg:[&_h3]:text-4xl
            [&_.project-meta]:[margin:20px_0] [&_.project-meta]:pt-[17px]
            [&_.project-meta]:border-t [&_.project-meta]:border-line">
            <p class="eyebrow [font:10px/1.6_ui-monospace,_monospace] tracking-[.15em] uppercase text-muted">{{ project.category }}</p>
            <h3>{{ project.title }}</h3>
            <RichText class="text-[.92rem]" :text="project.summary" />
            <ProjectMeta :project="project" />
            <RouterLink class="button inline-flex items-center justify-center gap-2 border border-transparent rounded-full bg-ink
                text-page text-[.84rem] font-semibold px-5 py-2.5 transition duration-200
                hover:-translate-y-0.5" :to="{ name: 'project', params: { slug: project.slug } }">Ver caso de estudio<AppIcon name="arrow-up-right" /></RouterLink>
        </div>
    </article>
</template>

<script>
import AppIcon from './AppIcon.vue';
import BrowserFrame from './BrowserFrame.vue';
import DeviceIllustration from './DeviceIllustration.vue';
import ProjectMeta from './ProjectMeta.vue';
import RichText from './RichText.vue';

export default {
    components: { AppIcon, BrowserFrame, DeviceIllustration, ProjectMeta, RichText },

    props: {
        project: { type: Object, required: true },
        reversed: Boolean,
    },

    computed: {
        screenshot() {
            return this.project.screenshots?.[0];
        },
        projectNumber() {
            return String(this.project.position).padStart(2, '0');
        },
    },
};
</script>
