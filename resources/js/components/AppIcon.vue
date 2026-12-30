<template>
    <component :is="icons[name]" class="icon" aria-hidden="true" />
</template>

<script>
// Todos los iconos de la web salen de aquí: Fluent, versión sólida (xicons).
// Se importa cada archivo por separado para no cargar la colección entera.
import Add from '@vicons/fluent/es/Add20Filled.js';
import ArrowDown from '@vicons/fluent/es/ArrowDown20Filled.js';
import ArrowDownload from '@vicons/fluent/es/ArrowDownload20Filled.js';
import ArrowLeft from '@vicons/fluent/es/ArrowLeft20Filled.js';
import ArrowRedo from '@vicons/fluent/es/ArrowRedo20Filled.js';
import ArrowRight from '@vicons/fluent/es/ArrowRight20Filled.js';
import ArrowSync from '@vicons/fluent/es/ArrowSync20Filled.js';
import ArrowUndo from '@vicons/fluent/es/ArrowUndo20Filled.js';
import ArrowUp from '@vicons/fluent/es/ArrowUp20Filled.js';
import ArrowUpRight from '@vicons/fluent/es/ArrowUpRight20Filled.js';
import Checkmark from '@vicons/fluent/es/Checkmark20Filled.js';
import ChevronDown from '@vicons/fluent/es/ChevronDown20Filled.js';
import Code from '@vicons/fluent/es/Code20Filled.js';
import Color from '@vicons/fluent/es/Color24Filled.js';
import Delete from '@vicons/fluent/es/Delete20Filled.js';
import Diamond from '@vicons/fluent/es/Diamond16Filled.js';
import Dismiss from '@vicons/fluent/es/Dismiss20Filled.js';
import Edit from '@vicons/fluent/es/Edit20Filled.js';
import Eye from '@vicons/fluent/es/Eye20Filled.js';
import EyeOff from '@vicons/fluent/es/EyeOff20Filled.js';
import Folder from '@vicons/fluent/es/Folder20Filled.js';
import Highlight from '@vicons/fluent/es/Highlight20Filled.js';
import Home from '@vicons/fluent/es/Home20Filled.js';
import Image from '@vicons/fluent/es/Image20Filled.js';
import Link from '@vicons/fluent/es/Link20Filled.js';
import Mail from '@vicons/fluent/es/Mail20Filled.js';
import Navigation from '@vicons/fluent/es/Navigation20Filled.js';
import Open from '@vicons/fluent/es/Open20Filled.js';
import Search from '@vicons/fluent/es/Search20Filled.js';
import Send from '@vicons/fluent/es/Send20Filled.js';
import Server from '@vicons/fluent/es/Server24Filled.js';
import SignOut from '@vicons/fluent/es/SignOut20Filled.js';
import TextBold from '@vicons/fluent/es/TextBold20Filled.js';
import TextBullets from '@vicons/fluent/es/TextBulletListLtr20Filled.js';
import TextItalic from '@vicons/fluent/es/TextItalic20Filled.js';
import TextNumbers from '@vicons/fluent/es/TextNumberListLtr20Filled.js';
import WeatherMoon from '@vicons/fluent/es/WeatherMoon20Filled.js';
import WeatherSunny from '@vicons/fluent/es/WeatherSunny20Filled.js';
import WindowDevTools from '@vicons/fluent/es/WindowDevTools24Filled.js';
import WrenchScrewdriver from '@vicons/fluent/es/WrenchScrewdriver24Filled.js';

const icons = {
    add: Add,
    'arrow-down': ArrowDown,
    'arrow-left': ArrowLeft,
    'arrow-right': ArrowRight,
    'arrow-up': ArrowUp,
    'arrow-up-right': ArrowUpRight,
    bold: TextBold,
    bullets: TextBullets,
    check: Checkmark,
    'chevron-down': ChevronDown,
    close: Dismiss,
    code: Code,
    delete: Delete,
    diamond: Diamond,
    download: ArrowDownload,
    edit: Edit,
    eye: Eye,
    'eye-off': EyeOff,
    folder: Folder,
    highlight: Highlight,
    home: Home,
    image: Image,
    italic: TextItalic,
    link: Link,
    mail: Mail,
    menu: Navigation,
    moon: WeatherMoon,
    'new-tab': Open,
    numbers: TextNumbers,
    palette: Color,
    redo: ArrowRedo,
    search: Search,
    send: Send,
    server: Server,
    'sign-out': SignOut,
    sun: WeatherSunny,
    sync: ArrowSync,
    tools: WrenchScrewdriver,
    undo: ArrowUndo,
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
