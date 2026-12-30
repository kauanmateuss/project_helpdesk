import { createRouter, createWebHistory } from 'vue-router';
import HomeView from '../views/HomeView.vue';

export default createRouter({
    history: createWebHistory('/vue'),
    routes: [
        { path: '/', name: 'home', component: HomeView },
    ],
});
