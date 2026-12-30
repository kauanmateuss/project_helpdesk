import { createRouter, createWebHistory } from 'vue-router';
import { accountName } from '../../features/auth/session';
import LoginPage from '../../features/auth/pages/LoginPage.vue';
import RegisterPage from '../../features/auth/pages/RegisterPage.vue';
import AccountPage from '../../features/auth/pages/AccountPage.vue';
import DeskLayout from '../../features/tickets/DeskLayout.vue';
import DashboardPage from '../../features/tickets/DashboardPage.vue';
import TicketList from '../../features/tickets/TicketList.vue';
import TicketForm from '../../features/tickets/TicketForm.vue';
import TicketDetail from '../../features/tickets/TicketDetail.vue';

const router = createRouter({
    history: createWebHistory(),
    routes: [
        { path: '/', redirect: () => ({ name: accountName.value ? 'dashboard' : 'login' }) },
        { path: '/login', name: 'login', component: LoginPage, meta: { title: 'Entrar', guest: true } },
        { path: '/register', name: 'register', component: RegisterPage, meta: { title: 'Criar conta', guest: true } },
        { path: '/', component: DeskLayout, meta: { auth: true }, children: [
            { path: 'dashboard', name: 'dashboard', component: DashboardPage, meta: { title: 'Dashboard' } },
            { path: 'chamados', name: 'tickets', component: TicketList, meta: { title: 'Chamados' } },
            { path: 'chamados/novo', name: 'ticket-create', component: TicketForm, meta: { title: 'Novo chamado' } },
            { path: 'chamados/:id(\\d+)', name: 'ticket', component: TicketDetail, props: true, meta: { title: 'Detalhe do chamado' } },
            { path: 'chamados/:id(\\d+)/editar', name: 'ticket-edit', component: TicketForm, props: true, meta: { title: 'Editar chamado' } },
            { path: 'conta', name: 'account', component: AccountPage, meta: { title: 'Minha conta' } },
        ] },
    ],
    scrollBehavior: () => ({ top: 0 }),
});

router.beforeEach(to => {
    if (to.meta.auth && !accountName.value) return { name: 'login' };
    if (to.meta.guest && accountName.value) return { name: 'dashboard' };
});

router.afterEach(to => { document.title = to.meta.title + ' | Helpdesk'; });

export default router;
