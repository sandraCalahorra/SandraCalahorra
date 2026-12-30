<template>
    <FormField v-bind="frame">
        <div class="admin-control admin-editor">
            <div v-if="editor" class="admin-tools" role="toolbar" :aria-label="'Formato de ' + label">
                <EditorButton icon="bold" label="Negrita" :active="editor.isActive('bold')" @click="run('toggleBold')" />
                <EditorButton icon="italic" label="Cursiva" :active="editor.isActive('italic')" @click="run('toggleItalic')" />
                <EditorButton icon="link" label="Enlace" :active="editor.isActive('link')" @click="openLink" />
                <i></i>
                <EditorButton icon="bullets" label="Lista" :active="editor.isActive('bulletList')" @click="run('toggleBulletList')" />
                <EditorButton icon="numbers" label="Lista numerada" :active="editor.isActive('orderedList')" @click="run('toggleOrderedList')" />
                <i></i>
                <EditorButton icon="undo" label="Deshacer" :disabled="!editor.can().undo()" @click="run('undo')" />
                <EditorButton icon="redo" label="Rehacer" :disabled="!editor.can().redo()" @click="run('redo')" />
            </div>
            <div v-if="link !== null" class="admin-link">
                <input ref="link" v-model="link" type="text" placeholder="https://…" aria-label="Dirección del enlace" @keydown.enter.prevent="applyLink" @keydown.esc="closeLink">
                <button type="button" class="admin-button" @click="applyLink">Aplicar</button>
                <button v-if="editor.isActive('link')" type="button" class="admin-button" @click="removeLink">Quitar</button>
                <p v-if="linkError" class="admin-link-error" role="alert">{{ linkError }}</p>
            </div>
            <EditorContent :editor="editor" />
            <input class="sr-only" tabindex="-1" aria-hidden="true" :value="filled" :required="!optional" @focus="editor.commands.focus()" @invalid="fail">
        </div>
    </FormField>
</template>

<script>
import { Editor, EditorContent } from '@tiptap/vue-3';
import StarterKit from '@tiptap/starter-kit';
import { hasFormat } from '../../../richText.js';
import EditorButton from './EditorButton.vue';
import field from './field.js';

const escape = (text) => text.replace(/&/g, '&amp;').replace(/</g, '&lt;');

// Editor de texto con formato. Solo ofrece lo que admite RichText.php.
export default {
    components: { EditorButton, EditorContent },

    mixins: [field],

    props: {
        modelValue: { type: String, default: '' },
    },

    data() {
        return { editor: null, link: null, linkError: '' };
    },

    computed: {
        // El navegador no valida el editor: lo hace un campo oculto con este valor.
        filled() {
            return this.modelValue ? 'sí' : '';
        },
    },

    methods: {
        run(command) {
            this.editor.chain().focus()[command]().run();
        },
        async openLink() {
            if (this.link !== null) return this.closeLink();
            this.link = this.editor.getAttributes('link').href ?? '';
            this.linkError = '';
            await this.$nextTick();
            this.$refs.link.focus();
        },
        closeLink() {
            this.link = null;
            this.editor.commands.focus();
        },
        applyLink() {
            let href = this.link.trim();
            if (!href) return this.removeLink();
            if (/^[^\s@/:]+@[^\s@/:]+$/.test(href)) href = 'mailto:' + href;
            else if (!/^[a-z][a-z0-9+.-]*:/i.test(href)) href = 'https://' + href;

            if (!/^(https?|mailto|tel):\S+$/i.test(href)) {
                this.linkError = 'Escribe una dirección web o un correo.';
                return;
            }

            const chain = this.editor.chain().focus();
            // Sin texto seleccionado se inserta la propia dirección, para que el enlace se vea.
            if (this.editor.state.selection.empty && !this.editor.isActive('link')) {
                chain.insertContent({ type: 'text', text: this.link.trim(), marks: [{ type: 'link', attrs: { href } }] }).run();
            } else {
                chain.extendMarkRange('link').setLink({ href }).run();
            }
            this.link = null;
        },
        removeLink() {
            this.editor.chain().focus().extendMarkRange('link').unsetLink().run();
            this.link = null;
        },
    },

    mounted() {
        this.editor = new Editor({
            content: hasFormat(this.modelValue) ? this.modelValue
                : this.modelValue.split(/\n\s*\n/).map((paragraph) => `<p>${escape(paragraph)}</p>`).join(''),
            extensions: [StarterKit.configure({
                blockquote: false, code: false, codeBlock: false, heading: false, horizontalRule: false, strike: false, trailingNode: false, underline: false,
                link: { openOnClick: false, defaultProtocol: 'https' },
            })],
            editorProps: {
                attributes: { id: this.id, class: 'rich', role: 'textbox', 'aria-multiline': 'true', 'aria-labelledby': this.id + '-etiqueta' },
            },
            onUpdate: ({ editor }) => this.$emit('update:modelValue', editor.isEmpty ? '' : editor.getHTML()),
        });
    },

    beforeUnmount() {
        this.editor?.destroy();
    },
};
</script>
