<script setup>
import { computed, reactive, ref, watch } from 'vue';
import { useRouter } from 'vue-router';
import { departments } from '../auth/session';
import { api, categories, priorities, statuses, useApiData } from './tickets';
import AuthField from '../auth/components/AuthField.vue';
import LoadState from './components/LoadState.vue';

const props = defineProps({ id: String });
const router = useRouter();
const form = reactive({ title: '', category: '', priority: 'media', department: '', description: '', environment: '', platform: '', sla_hours: 72 });
const fields = ref({});
const error = ref('');
const pending = ref(false);
const uploads = ref([]);
const source = props.id ? useApiData('tickets/' + props.id) : null;
const ready = computed(() => !source || source.data.value);
if (source) {
    watch(source.data, value => {
        if (!value) return;
        for (const key of Object.keys(form)) {
            if (key !== 'sla_hours') form[key] = value.data[key] ?? '';
        }
        form.status = value.data.status;
    });
}

async function save() {
    if (pending.value) return;
    pending.value = true;
    error.value = '';
    fields.value = {};
    try {
        const body = { ...form };
        if (props.id) delete body.sla_hours;
        let payload = body;
        if (uploads.value.length) {
            payload = new FormData();
            for (const [key, value] of Object.entries(body)) payload.append(key, value);
            for (const file of uploads.value) payload.append('attachments[]', file);
        }
        const response = await api(props.id ? 'tickets/' + props.id : 'tickets', { method: props.id ? 'PUT' : 'POST', body: payload });
        await router.replace({ name: 'ticket', params: { id: response.data.id } });
    } catch (failure) {
        error.value = failure.message;
        fields.value = failure.fields || {};
    } finally {
        pending.value = false;
    }
}
</script>
<template>
    <LoadState v-if="!ready" :error="source.error.value" @retry="source.reload" />
    <div v-else class="flex flex-col gap-5">
        <RouterLink to="/chamados" class="desk-link self-start">← Chamados</RouterLink>
        <header><h2 class="text-3xl font-bold tracking-tight">{{ id ? 'Editar chamado' : 'Criar novo chamado' }}</h2>
            <p class="mt-1 text-slate-600">{{ id ? 'Atualize as informações do chamado.' : 'Preencha as informações abaixo para abrir um novo chamado de suporte.' }}</p>
        </header>
        <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,2fr)_minmax(240px,1fr)]">
            <form class="desk-panel grid gap-6 p-5 sm:p-8" @submit.prevent="save">
                <AuthField v-model="form.title" name="title" label="Título do chamado" mark maxlength="255" placeholder="Resuma o problema em poucas palavras" :error="fields.title?.[0]" />
                <div class="grid gap-5 sm:grid-cols-2">
                    <label class="desk-field">Categoria *
                        <select v-model="form.category" class="desk-input" required><option disabled value="">Selecione uma categoria</option><option v-for="(label, value) in categories" :key="value" :value="value">{{ label }}</option></select>
                    </label>
                    <label class="desk-field">Prioridade *
                        <select v-model="form.priority" class="desk-input" required><option v-for="(label, value) in priorities" :key="value" :value="value">{{ label }}</option></select>
                    </label>
                    <label class="desk-field">Departamento
                        <select v-model="form.department" class="desk-input"><option value="">Selecione (opcional)</option><option v-for="item in departments" :key="item">{{ item }}</option></select>
                    </label>
                    <label v-if="id" class="desk-field">Status
                        <select v-model="form.status" class="desk-input"><option v-for="(label, value) in statuses" :key="value" :value="value">{{ label }}</option></select>
                    </label>
                    <label v-else class="desk-field">SLA desejado
                        <select v-model="form.sla_hours" class="desk-input"><option :value="72">Padrão · resolução em 72h</option><option :value="48">Resolução em 48h</option><option :value="24">Resolução em 24h</option></select>
                    </label>
                </div>
                <label class="desk-field">Descrição detalhada *
                    <textarea v-model="form.description" rows="6" class="desk-input" required maxlength="20000" placeholder="Descreva o problema, quando começou e os passos para reproduzi-lo."></textarea>
                </label>
                <label v-if="!id" class="desk-field">Anexos
                    <span class="grid gap-3 rounded-lg border border-dashed border-slate-300 bg-slate-50 p-5">
                        <span class="text-xs font-normal text-slate-600">PNG, JPG, PDF, TXT ou LOG. Até 5 arquivos de 10 MB cada.</span>
                        <input type="file" multiple accept=".png,.jpg,.jpeg,.pdf,.txt,.log" class="max-w-full text-sm" @change="uploads = Array.from($event.target.files)">
                    </span>
                </label>
                <fieldset class="grid gap-4 border-t border-slate-200 pt-4 sm:grid-cols-2">
                    <legend class="pr-2 font-semibold">Informações adicionais <span class="font-normal text-slate-500">(opcional)</span></legend>
                    <label class="desk-field">Ambiente<select v-model="form.environment" class="desk-input"><option value="">Selecione</option><option>Produção</option><option>Homologação</option><option>Desenvolvimento</option></select></label>
                    <label class="desk-field">Navegador/Sistema<input v-model="form.platform" maxlength="255" class="desk-input" placeholder="Ex.: Chrome / Windows 11"></label>
                </fieldset>
                <div v-if="error" role="alert" class="rounded-lg bg-red-50 p-3 text-sm text-red-800">{{ error }}
                    <p v-for="(messages, key) in fields" :key="key">{{ messages[0] }}</p>
                </div>
                <footer class="flex justify-end gap-3 border-t border-slate-200 pt-5">
                    <RouterLink :to="id ? { name: 'ticket', params: { id } } : { name: 'tickets' }" class="desk-button">Cancelar</RouterLink>
                    <button class="desk-primary" :disabled="pending">{{ pending ? 'Salvando…' : id ? 'Salvar alterações' : 'Criar Chamado' }}</button>
                </footer>
            </form>
            <aside class="rounded-xl border border-sky-200 bg-sky-50 p-6">
                <h3 class="font-semibold text-sky-900">Dicas para um chamado eficiente</h3>
                <ul class="mt-4 list-disc space-y-2 pl-5 text-sm leading-relaxed text-sky-900">
                    <li>Inclua passos claros para reproduzir o problema.</li><li>Informe o horário em que ocorreu.</li><li>Mencione se outros usuários estão afetados.</li><li>Descreva o impacto no seu trabalho.</li>
                </ul>
            </aside>
        </div>
    </div>
</template>
