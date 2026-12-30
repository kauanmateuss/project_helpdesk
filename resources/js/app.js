import { createApp } from 'vue';
import App from './App.vue';
import router from './core/routes';

createApp(App).use(router).mount('#app');
