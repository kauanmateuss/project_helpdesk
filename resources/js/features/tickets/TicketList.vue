<script setup>
import { useRoute, useRouter } from 'vue-router';
import { departments } from '../auth/session';
import { statuses, priorities, useApiData } from './tickets';
import DeskIcon from './components/DeskIcon.vue';
import LoadState from './components/LoadState.vue';
import TicketTable from './components/TicketTable.vue';

const route = useRoute();
const router = useRouter();
const { data, error, reload } = useApiData(() => 'tickets?' + new URLSearchParams(route.query));
function filter(key, value) {
    router.push({ name: 'tickets', query: { ...route.query, page: undefined, [key]: value || undefined } });
}
</script>
<template>
    <div class="flex flex-col gap-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap gap-1 rounded-lg border border-slate-200 bg-white p-1" aria-label="Filtrar por status">
                <button v-for="(label, value) in { '': 'Todos', ...statuses }" :key="value" class="rounded-md px-3 py-2 text-sm font-medium" :aria-pressed="(route.query.status || '') === value"
                    :class="(route.query.status || '') === value ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-50'" @click="filter('status', value)">{{ label }}</button>
            </div>
            <RouterLink to="/chamados/novo" class="desk-primary"><DeskIcon name="plus" />Novo Chamado</RouterLink>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <select aria-label="Filtrar por prioridade" class="desk-input w-auto" :value="route.query.priority || ''" @change="filter('priority', $event.target.value)">
                <option value="">Prioridade: Todas</option><option v-for="(label, value) in priorities" :key="value" :value="value">{{ label }}</option>
            </select>
            <select aria-label="Filtrar por departamento" class="desk-input w-auto" :value="route.query.department || ''" @change="filter('department', $event.target.value)">
                <option value="">Departamento: Todos</option><option v-for="department in departments" :key="department">{{ department }}</option>
            </select>
            <button v-if="route.query.search" class="desk-link" @click="filter('search', '')">Limpar busca “{{ route.query.search }}”</button>
        </div>
        <LoadState v-if="!data" :error="error" @retry="reload" />
        <section v-else class="desk-panel overflow-hidden">
            <TicketTable :rows="data.data" :filtered="Object.keys(route.query).length > 0" />
            <footer class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 px-5 py-4 text-sm text-slate-600">
                <span>{{ data.meta.total ? 'Mostrando ' + (data.meta.from ?? 0) + ' a ' + (data.meta.to ?? 0) + ' de ' + data.meta.total + ' resultados' : '0 resultados' }}</span>
                <nav v-if="data.meta.last_page > 1" aria-label="Paginação" class="flex items-center gap-2">
                    <button class="desk-button" :disabled="data.meta.current_page <= 1" @click="filter('page', data.meta.current_page - 1)">Anterior</button>
                    {{ data.meta.current_page }} / {{ data.meta.last_page }}
                    <button class="desk-button" :disabled="data.meta.current_page >= data.meta.last_page" @click="filter('page', data.meta.current_page + 1)">Próxima</button>
                </nav>
            </footer>
        </section>
    </div>
</template>
