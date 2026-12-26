import { createApp } from 'vue';
import App from './App.vue';
import router from './rutas.js';
import '../css/app.css';

createApp(App).use(router).mount('#app');
