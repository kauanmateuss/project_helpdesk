<script setup>
import { priorities, statuses } from '../tickets';
defineProps({ value: String });
const tones = {
    aberto: 'bg-sky-100 text-sky-800', em_andamento: 'bg-blue-100 text-blue-800',
    aguardando: 'bg-amber-100 text-amber-800', resolvido: 'bg-emerald-100 text-emerald-800',
    baixa: 'bg-slate-100 text-slate-600', media: 'bg-amber-100 text-amber-800',
    alta: 'bg-orange-100 text-orange-800', urgente: 'bg-red-100 text-red-700',
};
</script>
<template>
    <span class="inline-flex whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-semibold" :class="tones[value]">{{ statuses[value] ?? priorities[value] ?? value }}</span>
</template>
