<script setup>
import { computed, ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { accountName, useAuthRequest } from '../auth/session';
import DeskIcon from './components/DeskIcon.vue';

const route = useRoute();
const router = useRouter();
const search = ref('');
watch(() => route.query.search, value => { search.value = value || ''; }, { immediate: true });
const { submit, pending, message } = useAuthRequest();
const initials = computed(() => accountName.value.trim().split(/\s+/).slice(0, 2).map(part => part[0]).join('').toUpperCase());
const nav = [{ name: 'dashboard', label: 'Dashboard', icon: 'dashboard' }, { name: 'tickets', label: 'Meus Chamados', icon: 'tickets' }];
function findTickets() {
    const query = route.name === 'tickets' ? { ...route.query } : {};
    delete query.page;
    query.search = search.value.trim() || undefined;
    router.push({ name: 'tickets', query });
}
async function logout() {
    if (await submit('logout')) await router.replace({ name: 'login' });
}
</script>
<template>
    <div class="min-h-screen bg-slate-50 lg:flex">
        <aside class="flex shrink-0 flex-col border-b border-slate-200 bg-white lg:sticky lg:top-0 lg:h-screen lg:w-[280px] lg:border-b-0 lg:border-r">
            <RouterLink to="/dashboard" class="flex items-center gap-2 border-slate-200 px-6 py-4 lg:border-b lg:py-6">
                <span class="grid size-9 place-items-center rounded-lg bg-slate-900 text-white"><DeskIcon name="logo" /></span>
                <span class="text-xl font-bold tracking-tight">Helpdesk</span>
            </RouterLink>
            <nav aria-label="Principal" class="flex flex-wrap gap-1 px-3 pb-2 lg:flex-col lg:gap-2 lg:p-4">
                <p class="hidden px-3 pb-1 pt-2 text-xs font-semibold uppercase tracking-wider text-slate-500 lg:block">Principal</p>
                <RouterLink v-for="item in nav" :key="item.name" :to="{ name: item.name }" class="desk-nav"
                    :class="{ 'bg-slate-100 text-slate-900': route.name === item.name || (item.name === 'tickets' && route.path.startsWith('/chamados')) }">
                    <DeskIcon :name="item.icon" />{{ item.label }}
                </RouterLink>
            </nav>
            <button class="desk-nav hidden border-t border-slate-200 lg:mt-auto lg:flex lg:rounded-none lg:p-6" :disabled="pending" @click="logout"><DeskIcon name="logout" />Sair</button>
        </aside>
        <div class="min-w-0 flex-1">
            <header class="flex min-h-16 flex-wrap items-center justify-between gap-3 border-b border-slate-200 bg-white px-4 py-3 lg:px-8">
                <h1 class="text-xl font-bold tracking-tight sm:text-2xl">{{ route.name === 'ticket' ? 'Chamado #' + route.params.id : route.meta.title }}</h1>
                <div class="flex items-center gap-4">
                    <form v-if="['tickets', 'dashboard'].includes(route.name)" role="search" class="relative" @submit.prevent="findTickets">
                        <DeskIcon name="search" class="pointer-events-none absolute left-3 top-2.5 text-slate-500" />
                        <input v-model="search" type="search" maxlength="255" aria-label="Buscar chamados" placeholder="Buscar chamados..." class="w-40 rounded-full border-slate-200 bg-slate-50 py-2 pl-10 text-sm sm:w-64">
                    </form>
                    <RouterLink to="/conta" aria-label="Minha conta" class="grid size-10 place-items-center rounded-full bg-slate-900 text-sm font-semibold text-white">{{ initials }}</RouterLink>
                </div>
            </header>
            <main class="mx-auto max-w-[1600px] p-4 sm:p-6 lg:p-8">
                <p v-if="message" role="alert" class="text-red-700">{{ message }}</p>
                <RouterView :key="route.path" />
            </main>
        </div>
    </div>
</template>
