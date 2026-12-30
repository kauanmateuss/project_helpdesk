import { createRouter, createWebHistory } from 'vue-router';
import { accountName } from '../../features/auth/session';
import LoginPage from '../../features/auth/pages/LoginPage.vue';
import RegisterPage from '../../features/auth/pages/RegisterPage.vue';
import AccountPage from '../../features/auth/pages/AccountPage.vue';

const router = createRouter({
    history: createWebHistory(),
    routes: [
        { path: '/', redirect: () => ({ name: accountName.value ? 'account' : 'login' }) },
        { path: '/login', name: 'login', component: LoginPage, meta: { title: 'Entrar' } },
        { path: '/register', name: 'register', component: RegisterPage, meta: { title: 'Criar conta' } },
        { path: '/conta', name: 'account', component: AccountPage, meta: { title: 'Minha conta' } },
    ],
    scrollBehavior: () => ({ top: 0 }),
});

router.beforeEach(to => {
    if (to.name === 'account' && !accountName.value) return { name: 'login' };
    if (to.name !== 'account' && accountName.value) return { name: 'account' };
});

router.afterEach(to => { document.title = to.meta.title + ' | Helpdesk'; });

export default router;
