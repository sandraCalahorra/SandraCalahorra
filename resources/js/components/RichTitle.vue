<script>
import { h } from 'vue';

const lines = (text) => text.split('\n').flatMap((line, i) => i ? [h('br'), line] : [line]);

// Título editable: lo que va entre *asteriscos* sale destacado y se respetan los saltos de línea.
// Se construye sin v-html para que nada de lo escrito se interprete como código.
export default {
    props: {
        text: { type: String, required: true },
    },

    render() {
        return this.text.split(/\*([^*]+)\*/).flatMap((part, i) => i % 2 ? [h('em', lines(part))] : lines(part));
    },
};
</script>
