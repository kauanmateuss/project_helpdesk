<script setup>
import TicketBadge from './TicketBadge.vue';
import DeskIcon from './DeskIcon.vue';
import { formatDate, deadline } from '../tickets';
defineProps({ rows: { type: Array, required: true }, compact: Boolean, filtered: Boolean });
</script>
<template>
    <div class="overflow-x-auto">
        <table class="desk-table" :aria-label="compact ? 'Chamados recentes' : 'Lista de chamados'">
            <thead><tr>
                <th>ID</th><th>Título</th><th>Solicitante</th><th v-if="!compact">Departamento</th><th>Status</th><th>Prioridade</th>
                <th v-if="!compact">SLA</th><th>{{ compact ? 'Atualizado' : 'Criado' }}</th><th v-if="!compact">Ações</th>
            </tr></thead>
            <tbody><tr v-for="ticket in rows" :key="ticket.id">
                <td class="font-mono text-slate-500">#{{ ticket.id }}</td>
                <td><RouterLink :to="{ name: 'ticket', params: { id: ticket.id } }" class="font-semibold text-slate-900 hover:underline">{{ ticket.title }}</RouterLink></td>
                <td>{{ ticket.requester.name }}</td><td v-if="!compact">{{ ticket.department || '—' }}</td>
                <td><TicketBadge :value="ticket.status" /></td><td><TicketBadge :value="ticket.priority" /></td>
                <td v-if="!compact">{{ deadline(ticket) }}</td><td>{{ formatDate(compact ? ticket.updated_at : ticket.created_at) }}</td>
                <td v-if="!compact"><RouterLink :to="{ name: 'ticket', params: { id: ticket.id } }" class="desk-link" :aria-label="'Ver chamado ' + ticket.id">Ver</RouterLink></td>
            </tr></tbody>
        </table>
    </div>
    <div v-if="!rows.length" class="flex flex-col items-center gap-3 px-6 py-12 text-center">
        <span class="grid size-12 place-items-center rounded-full bg-slate-100 text-slate-500"><DeskIcon name="tickets" /></span>
        <p class="font-medium">{{ filtered ? 'Nenhum chamado encontrado' : 'Nenhum chamado por aqui ainda' }}</p>
        <RouterLink v-if="!filtered" to="/chamados/novo" class="desk-link">Abrir primeiro chamado</RouterLink>
        <RouterLink v-else to="/chamados" class="desk-link">Limpar filtros</RouterLink>
    </div>
</template>
