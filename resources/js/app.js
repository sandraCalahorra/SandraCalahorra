import { createApp } from 'vue';
import App from './App.vue';
import router from './rutas.js';
import reveal from './reveal.js';
import '../css/app.css';

createApp(App).use(router).directive('reveal', reveal).mount('#app');
