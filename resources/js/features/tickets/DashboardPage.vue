<script setup>
import { computed } from 'vue';
import DeskIcon from './components/DeskIcon.vue';
import LoadState from './components/LoadState.vue';
import TicketTable from './components/TicketTable.vue';
import { useApiData } from './tickets';

const { data, error, reload } = useApiData('dashboard');
const cards = computed(() => {
    if (!data.value) return [];
    const { total, counts, within_sla, measured } = data.value;
    return [
        { label: 'Total de Chamados', value: total, note: 'em todos os status', icon: 'file', tone: 'bg-slate-200 text-slate-800' },
        { label: 'Abertos', value: counts.aberto, note: 'precisam de atenção', icon: 'open', tone: 'bg-amber-100 text-amber-700', status: 'aberto' },
        { label: 'Em Andamento', value: counts.em_andamento, note: 'sendo trabalhados', icon: 'clock', tone: 'bg-sky-100 text-sky-700', status: 'em_andamento' },
        { label: 'Resolvidos (SLA)', value: counts.resolvido, note: measured ? Math.round(100 * within_sla / measured) + '% dentro do prazo' : 'sem resoluções com prazo', icon: 'check', tone: 'bg-emerald-100 text-emerald-700', status: 'resolvido' },
    ];
});
const actions = [
    { label: 'Novo Chamado', icon: 'plus', to: { name: 'ticket-create' } },
    { label: 'Ver Todos os Chamados', icon: 'list', to: { name: 'tickets' } },
    { label: 'Chamados em Andamento', icon: 'reply', to: { name: 'tickets', query: { status: 'em_andamento' } } },
];
</script>
<template>
    <LoadState v-if="!data" :error="error" @retry="reload" />
    <div v-else class="flex flex-col gap-6 lg:gap-8">
        <section aria-label="Resumo de chamados" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4 xl:gap-6">
            <RouterLink v-for="card in cards" :key="card.label" :to="{ name: 'tickets', query: { status: card.status } }" class="desk-panel flex flex-col gap-2 p-6 transition hover:border-slate-400 xl:p-7">
                <div class="mb-2 flex items-center justify-between gap-2"><h2 class="text-sm font-medium text-slate-600">{{ card.label }}</h2>
                    <span class="grid size-10 shrink-0 place-items-center rounded-lg" :class="card.tone"><DeskIcon :name="card.icon" /></span>
                </div>
                <strong class="text-4xl tracking-tight">{{ card.value ?? 0 }}</strong><span class="text-sm text-slate-500">{{ card.note }}</span>
            </RouterLink>
        </section>
        <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,2fr)_minmax(250px,1fr)]">
            <section class="desk-panel min-w-0 overflow-hidden">
                <div class="desk-section-head"><h2>Chamados Recentes</h2><RouterLink class="desk-link" to="/chamados">Ver todos</RouterLink></div>
                <TicketTable :rows="data.recent" compact />
            </section>
            <aside class="grid gap-6 sm:grid-cols-2 xl:grid-cols-1">
                <section class="desk-panel grid gap-4 p-6"><h2 class="desk-title">Ações Rápidas</h2>
                    <RouterLink v-for="(action,index) in actions" :key="action.label" :to="action.to" :class="index === 0 ? 'desk-primary' : 'desk-button'" class="justify-start"><DeskIcon :name="action.icon" />{{ action.label }}</RouterLink>
                </section>
                <section class="desk-panel grid gap-5 p-6"><h2 class="desk-title">Minhas Estatísticas</h2>
                    <dl class="grid grid-cols-2 gap-3">
                        <div v-for="[label, value] in [['Atribuídos a mim', data.assigned], ['Resolvidos hoje', data.resolved_today], ['Fora do SLA', data.overdue], ['Urgentes ativos', data.urgent]]" :key="label" class="flex flex-col-reverse gap-1 rounded-lg bg-slate-50 p-3 text-center">
                            <dt class="text-xs text-slate-600">{{ label }}</dt><dd class="text-2xl font-bold">{{ value }}</dd>
                        </div>
                    </dl>
                </section>
            </aside>
        </div>
    </div>
</template>
