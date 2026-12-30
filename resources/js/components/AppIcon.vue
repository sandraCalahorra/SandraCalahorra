<template>
    <component :is="icons[name]" class="icon" aria-hidden="true" />
</template>

<script>
// Todos los iconos de la web salen de aquí: Fluent, versión sólida (xicons).
// Se importa cada archivo por separado para no cargar la colección entera.
import ArrowDown from '@vicons/fluent/es/ArrowDown20Filled.js';
import ArrowDownload from '@vicons/fluent/es/ArrowDownload20Filled.js';
import ArrowLeft from '@vicons/fluent/es/ArrowLeft20Filled.js';
import ArrowRight from '@vicons/fluent/es/ArrowRight20Filled.js';
import ArrowSync from '@vicons/fluent/es/ArrowSync20Filled.js';
import ArrowUp from '@vicons/fluent/es/ArrowUp20Filled.js';
import ArrowUpRight from '@vicons/fluent/es/ArrowUpRight20Filled.js';
import Code from '@vicons/fluent/es/Code20Filled.js';
import Color from '@vicons/fluent/es/Color24Filled.js';
import Diamond from '@vicons/fluent/es/Diamond16Filled.js';
import Dismiss from '@vicons/fluent/es/Dismiss20Filled.js';
import Edit from '@vicons/fluent/es/Edit20Filled.js';
import Mail from '@vicons/fluent/es/Mail20Filled.js';
import Navigation from '@vicons/fluent/es/Navigation20Filled.js';
import Open from '@vicons/fluent/es/Open20Filled.js';
import Search from '@vicons/fluent/es/Search20Filled.js';
import Send from '@vicons/fluent/es/Send20Filled.js';
import Server from '@vicons/fluent/es/Server24Filled.js';
import WeatherMoon from '@vicons/fluent/es/WeatherMoon20Filled.js';
import WeatherSunny from '@vicons/fluent/es/WeatherSunny20Filled.js';
import WindowDevTools from '@vicons/fluent/es/WindowDevTools24Filled.js';
import WrenchScrewdriver from '@vicons/fluent/es/WrenchScrewdriver24Filled.js';

const icons = {
    'arrow-down': ArrowDown,
    'arrow-left': ArrowLeft,
    'arrow-right': ArrowRight,
    'arrow-up': ArrowUp,
    'arrow-up-right': ArrowUpRight,
    close: Dismiss,
    code: Code,
    diamond: Diamond,
    download: ArrowDownload,
    edit: Edit,
    mail: Mail,
    menu: Navigation,
    moon: WeatherMoon,
    'new-tab': Open,
    palette: Color,
    search: Search,
    send: Send,
    server: Server,
    sun: WeatherSunny,
    sync: ArrowSync,
    tools: WrenchScrewdriver,
    window: WindowDevTools,
};

export default {
    props: {
        name: { type: String, required: true, validator: (name) => name in icons },
    },

    created() {
        this.icons = icons;
    },
};
</script>
