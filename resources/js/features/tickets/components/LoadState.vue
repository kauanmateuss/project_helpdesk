<script setup>
defineProps({ error: String });
defineEmits(['retry']);
</script>
<template>
    <div class="desk-panel flex items-center justify-center gap-3 p-8 text-sm text-slate-600" role="status">
        {{ error || 'Carregando…' }}
        <button v-if="error" class="desk-link" @click="$emit('retry')">Tentar novamente</button>
    </div>
</template>
