import { createRouter, createWebHistory } from 'vue-router';
import ExamplePage from '../../features/examples/pages/ExamplePage.vue';

export default createRouter({
    history: createWebHistory('/vue'),
    routes: [
        { path: '/', name: 'home', component: ExamplePage },
    ],
});
