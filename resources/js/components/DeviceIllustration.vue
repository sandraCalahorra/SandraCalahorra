<template>
    <div class="devices relative w-full [aspect-ratio:1.67] [&.hero-devices]:[aspect-ratio:1.24]
        [&.hero-devices]:[&_.laptop]:[inset:9%_12%_20%_1%] [&.hero-devices]:[&_.laptop]:border [&.hero-devices]:[&_.laptop]:border-line
        [&.hero-devices]:[&_.laptop::after]:hidden [&.hero-devices]:[&_.phone]:h-[42%]
        [&.hero-devices]:[&_.phone]:w-[23%] [&.hero-devices]:[&_.phone]:right-[auto] [&.hero-devices]:[&_.phone]:left-0
        [&.hero-devices]:[&_.phone]:bottom-0 [&.hero-devices]:[&_.bar-chart]:h-8 sm:[&.hero-devices]:[&_.bar-chart]:h-12 lg:[&.hero-devices]:[&_.bar-chart]:h-20
        [&.hero-devices]:[&_.bar-chart]:mb-[2%] max-[781px]:[&.hero-devices]:w-[min(100%,_490px)]
        max-[781px]:[&.hero-devices]:mx-auto" :class="{ 'hero-devices': hero }" aria-hidden="true">
        <div class="laptop absolute [inset:3%_13%_9%_4%] border-4 border-ink lg:border-[6px] rounded-[12px]
            bg-paper shadow-[0_18px_42px_#20132c30] after:[content:''] after:absolute after:[inset:auto_-8%_-5px]
            after:h-[5px] after:bg-ink after:rounded-[0_0_100%_100%]">
            <div class="flex items-center gap-1 h-[9%] min-h-[10px] border-b border-line [padding:0_3%] [&_i]:w-[6px]
                [&_i]:aspect-square [&_i]:rounded-full [&_i]:bg-[#c2a9e4] [&_i:first-child]:bg-[#e9a8b3]
                [&_span]:font-mono [&_span]:text-[8px] [&_span]:text-muted
                [&_span]:[margin-left:4px]"><i></i><i></i><i></i><span v-if="hero">tu-proyecto.app/panel</span></div>
            <div class="relative h-[91%] overflow-hidden rounded-[0_0_6px_6px] p-[2%]">
                <template v-if="type === 'website'">
                    <div class="[&_i]:block [&_i]:rounded-[5px] [&_i]:h-[3px] [&_i]:mb-[5px] [&_i]:bg-muted [&_i]:opacity-[.28] grid
                        grid-cols-2 gap-[8%] [padding:6%_4%] items-center h-[74%] mb-[2%] rounded-[7px]
                        [background:linear-gradient(135deg,_var(--lavender),_var(--rose))] [&_div_+_div]:h-full
                        [&_div_+_div]:rounded-[8px] [&_div_+_div]:bg-paper [&_b]:block [&_b]:bg-ink [&_b]:w-[26%]
                        [&_b]:h-[7px] [&_b]:rounded-[8px]"><div><i></i><i></i><i></i><b></b></div><div></div></div>
                    <div class="flex gap-[3%] mb-[3%] [&_i]:flex-1 [&_i]:rounded-[7px] [&_i]:bg-lavender [&_i]:p-[3%]
                        [&_i:nth-child(even)]:bg-rose-tint [&_i::after]:[content:''] [&_i::after]:block
                        [&_i::after]:bg-muted [&_i::after]:opacity-[.5] [&_i::after]:w-[75%] [&_i::after]:h-1
                        [&_i::after]:rounded-[6px]"><i v-for="n in 3" :key="n"></i></div>
                </template>
                <template v-else-if="type === 'components'">
                    <div class="[&_i]:block [&_i]:rounded-[5px] [&_i]:h-[3px] [&_i]:mb-[5px] [&_i]:bg-muted [&_i]:opacity-[.28]
                        [&_b]:block [&_b]:bg-ink [&_b]:w-[26%] [&_b]:h-[7px] [&_b]:rounded-[8px] grid grid-cols-[2fr_1fr]
                        gap-[3%] h-[56%] mb-[3%] [&_div]:border [&_div]:border-line [&_div]:bg-paper [&_div]:rounded-[9px]
                        [&_div]:p-[7%] [&_div_+_div]:bg-panel"><div><i></i><i></i><b></b></div><div><b></b></div></div>
                    <div class="bar-chart flex items-end gap-[4%] h-[35%] [padding:1%_6%] bg-panel rounded-[8px] [&_b]:flex-1
                        [&_b]:rounded-[5px_5px_0_0] [&_b]:bg-[#bda5df] [&_b:nth-child(even)]:bg-[#e8a7b2]"><b v-for="(height, index) in [45, 75, 40, 88, 60]" :key="index" :style="{ height: height + '%' }"></b></div>
                </template>
                <template v-else>
                    <div class="absolute [inset:0_auto_0_0] w-[18%] bg-panel [padding:4%_2%] [&_i]:block [&_i]:rounded-[5px]
                        [&_i]:h-[3px] [&_i]:mb-[5px] [&_i]:bg-muted [&_i]:opacity-[.28] [&_i:first-child]:bg-accent
                        [&_i:first-child]:opacity-[.6]"><i v-for="n in 6" :key="n"></i></div>
                    <div class="[margin-left:18%]">
                        <div class="flex gap-[3%] mb-[3%] [&_i]:flex-1 [&_i]:rounded-[7px] [&_i]:bg-lavender [&_i]:p-[3%]
                            [&_i:nth-child(even)]:bg-rose-tint [&_i::after]:[content:''] [&_i::after]:block
                            [&_i::after]:bg-muted [&_i::after]:opacity-[.5] [&_i::after]:w-[75%] [&_i::after]:h-1
                            [&_i::after]:rounded-[6px]"><i v-for="n in 4" :key="n"></i></div>
                        <div v-if="hero" class="bar-chart flex items-end gap-[4%] h-[35%] [padding:1%_6%] bg-panel rounded-[8px] [&_b]:flex-1
                            [&_b]:rounded-[5px_5px_0_0] [&_b]:bg-[#bda5df] [&_b:nth-child(even)]:bg-[#e8a7b2]"><b v-for="(height, index) in [45, 70, 55, 82, 95, 86, 67, 84, 59, 76]" :key="index" :style="{ height: height + '%', '--i': index }"></b></div>
                        <div v-for="n in 5" :key="n" class="[&_b]:block [&_b]:rounded-[5px] [&_b]:h-[3px] [&_b]:mb-[5px] [&_b]:bg-muted [&_b]:opacity-[.28]
                            [&_span]:block [&_span]:rounded-[5px] [&_span]:h-[3px] [&_span]:mb-[5px] [&_span]:bg-muted
                            [&_span]:opacity-[.28] flex items-center gap-[3%] [padding:1.4%_2%] border border-line rounded-[8px]
                            mb-[1%] [&_i]:w-[4%] [&_i]:aspect-square [&_i]:rounded-full [&_i]:bg-rose-tint [&_b]:m-0 [&_b]:w-[25%]
                            [&_span]:m-0 [&_span]:w-[18%]"><i></i><b></b><span></span></div>
                    </div>
                </template>
            </div>
        </div>
        <div class="phone [&_i]:block [&_i]:rounded-[5px] [&_i]:h-[3px] [&_i]:mb-[10%] [&_i]:bg-muted [&_i]:opacity-[.28]
            absolute z-[1] right-[6%] bottom-[1%] w-[23%] h-[73%] border-4 border-ink
            rounded-lg md:rounded-2xl [padding:5%_2%_2%] bg-paper shadow-[0_12px_23px_#20132c30]
            before:[content:''] before:absolute before:top-[4%] before:left-[35%] before:w-[30%] before:h-[2%]
            before:rounded-[9px] before:bg-line after:[content:''] after:absolute
            after:w-[84%] after:h-[4%] after:rounded-[9px] after:bg-ink after:[inset:auto_8%_3%] [&_span]:block
            [&_span]:h-[12%] [&_span]:[background:linear-gradient(130deg,_var(--lavender),_var(--rose))]
            [&_span]:rounded-[5px] [&_span]:mb-[11%] [&_i]:w-[70%]"><span></span><i v-for="n in 4" :key="n"></i></div>
        <div v-if="hero" class="palette [&_i]:w-[13%] [&_i]:aspect-square [&_i]:rounded-full [&_i]:bg-[#c2a9e4] absolute right-[2%] top-[2%] w-[34%]
            border border-line rounded-[14px] bg-paper shadow-[0_12px_24px_#20132c22] p-[3%] z-[2]
            [&_span]:block [&_span]:text-muted [&_span]:[font:9px_ui-monospace,_monospace] [&_span]:mb-[7px]
            [&_div]:flex [&_div]:gap-[3px] [&_i:nth-child(2)]:bg-[#e8a7b2] [&_i:last-child]:bg-ink
            [&_b]:[font:1.4rem_var(--serif)]"><span>PALETA</span><div><i></i><i></i><i></i></div><b>Aa</b></div>
        <pre v-if="hero" class="snippet absolute right-[-1%] top-[auto] w-[63%] border border-line rounded-[14px] bg-[#17141d]
            shadow-[0_12px_24px_#20132c22] p-[3%] z-[2] [&_span]:block [&_span]:text-[#bbb0c6]
            [&_span]:[font:9px_ui-monospace,_monospace] [&_span]:mb-[7px] bottom-[6%] text-[#a7e4d1]
            font-mono text-[8px] leading-normal md:text-xs overflow-hidden whitespace-pre-wrap"><span>•••　ProjectCard.vue</span><code>&lt;script setup&gt;
const props = defineProps({ title: String })
&lt;/script&gt;

&lt;article class="card"&gt;
  &lt;h3&gt;{{ '{' + '{ title }' + '}' }}&lt;/h3&gt;
&lt;/article&gt;</code></pre>
    </div>
</template>

<script>
export default {
    props: {
        type: { type: String, default: 'dashboard' },
        hero: Boolean,
    },
};
</script>

<style scoped>
/* Solo se anima la ilustración de la portada. Cada pieza lleva su propio ritmo
   para que no se muevan a la vez. Con «reducir movimiento», app.css lo desactiva todo. */
.hero-devices .laptop { animation: float 8s ease-in-out infinite; --y: -8px; }
.hero-devices .phone { animation: float 6s ease-in-out -2s infinite; --y: -14px; --r: -1.5deg; }
.hero-devices .palette { animation: float 5s ease-in-out -1s infinite; --y: 12px; --r: 2deg; }
.hero-devices .snippet { animation: float 7s ease-in-out -4s infinite; --y: -11px; --r: .6deg; }

.hero-devices .bar-chart b {
    transform-origin: bottom;
    animation: bar-breathe 3.6s ease-in-out calc(var(--i) * -.45s) infinite;
}

.snippet code::after {
    content: '';
    display: inline-block;
    width: .5em;
    height: 1em;
    margin-left: 2px;
    vertical-align: text-bottom;
    background: currentColor;
    animation: caret 1.1s steps(1) infinite;
}

@keyframes float {
    50% { transform: translateY(var(--y)) rotate(var(--r, 0deg)); }
}

@keyframes bar-breathe {
    50% { transform: scaleY(.78); }
}

@keyframes caret {
    50% { opacity: 0; }
}
</style>
