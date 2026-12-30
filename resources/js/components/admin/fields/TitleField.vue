<template>
    <FormField v-bind="frame">
        <div class="admin-control admin-editor title">
            <div v-if="editor" class="admin-tools" role="toolbar" :aria-label="'Formato de ' + label">
                <button type="button" class="admin-tool wide" :aria-pressed="editor.isActive('italic')" @mousedown.prevent @click="editor.chain().focus().toggleItalic().run()"><AppIcon name="highlight" />Destacar</button>
                <i></i>
                <EditorButton icon="undo" label="Deshacer" :disabled="!editor.can().undo()" @click="editor.chain().focus().undo().run()" />
                <EditorButton icon="redo" label="Rehacer" :disabled="!editor.can().redo()" @click="editor.chain().focus().redo().run()" />
            </div>
            <EditorContent :editor="editor" />
            <input class="sr-only" tabindex="-1" aria-hidden="true" :value="modelValue.trim()" required @focus="editor.commands.focus()" @invalid="fail">
        </div>
    </FormField>
</template>

<script>
import { Editor, EditorContent } from '@tiptap/vue-3';
import Document from '@tiptap/extension-document';
import HardBreak from '@tiptap/extension-hard-break';
import StarterKit from '@tiptap/starter-kit';
import AppIcon from '../../AppIcon.vue';
import EditorButton from './EditorButton.vue';
import field from './field.js';

// El título se guarda como texto: *destacado* entre asteriscos y los saltos de línea tal cual (ver RichTitle.vue).
const parse = (title) => title.split(/\*([^*]+)\*/).flatMap((part, i) => part.split('\n').flatMap((text, line) => [
    ...(line ? [{ type: 'hardBreak' }] : []),
    ...(text ? [{ type: 'text', text, marks: i % 2 ? [{ type: 'italic' }] : [] }] : []),
]));

function serialize(nodes = []) {
    let title = '';
    let open = false;

    for (const { type, text, marks = [] } of nodes) {
        if (type === 'hardBreak') {
            title += '\n';
            continue;
        }
        const marked = marks.some((mark) => mark.type === 'italic');
        if (marked !== open) title += '*';
        open = marked;
        title += text.replace(/\*/g, '');
    }

    return title + (open ? '*' : '');
}

export default {
    components: { AppIcon, EditorButton, EditorContent },

    mixins: [field],

    props: {
        modelValue: { type: String, default: '' },
    },

    data() {
        return { editor: null };
    },

    mounted() {
        this.editor = new Editor({
            content: { type: 'doc', content: [{ type: 'paragraph', content: parse(this.modelValue) }] },
            extensions: [
                Document.extend({ content: 'paragraph' }),
                HardBreak.extend({
                    addKeyboardShortcuts() {
                        return { Enter: () => this.editor.commands.setHardBreak(), 'Shift-Enter': () => this.editor.commands.setHardBreak() };
                    },
                }),
                StarterKit.configure({
                    document: false, hardBreak: false, blockquote: false, bold: false, bulletList: false, code: false, codeBlock: false, heading: false,
                    horizontalRule: false, link: false, listItem: false, listKeymap: false, orderedList: false, strike: false, trailingNode: false, underline: false,
                }),
            ],
            editorProps: {
                attributes: { id: this.id, role: 'textbox', 'aria-multiline': 'true', 'aria-labelledby': this.id + '-etiqueta' },
            },
            onUpdate: ({ editor }) => this.$emit('update:modelValue', serialize(editor.getJSON().content[0].content)),
        });
    },

    beforeUnmount() {
        this.editor?.destroy();
    },
};
</script>
