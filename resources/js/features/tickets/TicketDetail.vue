<script setup>
import { computed, ref } from 'vue';
import { useRouter } from 'vue-router';
import { api, categories, deadline, formatDate, useApiData } from './tickets';
import TicketBadge from './components/TicketBadge.vue';
import LoadState from './components/LoadState.vue';
import DeskIcon from './components/DeskIcon.vue';

const props = defineProps({ id: { type: String, required: true } });
const path = 'tickets/' + props.id;
const { data, error, reload } = useApiData(path);
const ticket = computed(() => data.value?.data);
const router = useRouter();
const body = ref('');
const pending = ref(false);
const message = ref('');
const deleting = ref(false);
const reply = ref(null);

async function act(action) {
    if (pending.value) return;
    pending.value = true;
    message.value = '';
    try {
        await action();
    } catch (failure) {
        message.value = Object.values(failure.fields || {}).flat()[0] || failure.message;
    } finally {
        pending.value = false;
    }
}
function send() {
    act(async () => {
        await api(path + '/comments', { method: 'POST', body: { body: body.value } });
        body.value = '';
        reload();
    });
}
function toggleResolved() {
    act(async () => {
        await api(path, { method: 'PATCH', body: { status: ticket.value.status === 'resolvido' ? 'aberto' : 'resolvido' } });
        reload();
    });
}
function remove() {
    act(async () => {
        await api(path, { method: 'DELETE' });
        await router.replace({ name: 'tickets' });
    });
}
function attach(event) {
    const files = Array.from(event.target.files);
    event.target.value = '';
    if (!files.length) return;
    act(async () => {
        const upload = new FormData();
        upload.append('_method', 'PATCH');
        for (const file of files) upload.append('attachments[]', file);
        await api(path, { method: 'POST', body: upload });
        reload();
    });
}
function assign(value) {
    act(async () => {
        await api(path, { method: 'PATCH', body: { assigned_to: value || null } });
        reload();
    });
}
</script>
<template>
    <LoadState v-if="!ticket" :error="error" @retry="reload" />
    <div v-else class="flex flex-col gap-6">
        <RouterLink to="/chamados" class="desk-link self-start">← Chamados</RouterLink>
        <header class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="min-w-0 break-words text-3xl font-bold tracking-tight">{{ ticket.title }}</h2>
            <div class="flex gap-2"><RouterLink :to="{ name: 'ticket-edit', params: { id } }" class="desk-button">Editar</RouterLink><button class="desk-primary" @click="reply?.focus()"><DeskIcon name="reply" />Nova Resposta</button></div>
        </header>
        <p v-if="message" role="alert" class="rounded-lg bg-red-50 p-3 text-red-800">{{ message }}</p>
        <div class="grid items-start gap-6 xl:grid-cols-[minmax(0,2fr)_minmax(240px,1fr)]">
            <div class="min-w-0 space-y-6">
                <section class="desk-panel space-y-6 p-6">
                    <div class="flex flex-wrap items-center gap-3"><TicketBadge :value="ticket.status" /><TicketBadge :value="ticket.priority" /><span class="text-sm text-slate-600">{{ categories[ticket.category] }} <template v-if="ticket.department">· {{ ticket.department }}</template></span></div>
                    <dl class="grid gap-4 text-sm sm:grid-cols-2">
                        <div v-for="[label, value] in [['Solicitante', ticket.requester.name], ['E-mail', ticket.requester.email], ['Atribuído a', ticket.assignee?.name || 'Sem atribuição'], ['Criado em', formatDate(ticket.created_at)], ['Ambiente', ticket.environment], ['Navegador/Sistema', ticket.platform]].filter(([, value]) => value)" :key="label">
                            <dt class="text-slate-500">{{ label }}</dt><dd class="break-words font-medium">{{ value }}</dd>
                        </div>
                    </dl>
                    <div class="border-t border-slate-200 pt-5"><h3 class="desk-title">Descrição do Problema</h3><p class="mt-3 whitespace-pre-wrap break-words text-sm leading-relaxed text-slate-700">{{ ticket.description }}</p></div>
                </section>
                <section class="desk-panel">
                    <div class="desk-section-head"><h2>Histórico e Comentários</h2><span class="text-sm text-slate-500">{{ ticket.comments.length + 1 }} atividades</span></div>
                    <ol class="grid gap-5 p-6 text-sm">
                        <li class="border-l-2 border-slate-200 pl-4"><time class="text-xs text-slate-500">{{ formatDate(ticket.created_at) }}</time><p>Chamado aberto por <strong>{{ ticket.requester.name }}</strong>.</p></li>
                        <li v-for="comment in ticket.comments" :key="comment.id" class="border-l-2 border-sky-300 pl-4">
                            <strong>{{ comment.user.name }}</strong><time class="ml-2 text-xs text-slate-500">{{ formatDate(comment.created_at) }}</time><p class="mt-1 whitespace-pre-wrap break-words">{{ comment.body }}</p>
                        </li>
                    </ol>
                    <form class="grid gap-3 border-t border-slate-200 p-6" @submit.prevent="send">
                        <label class="desk-field">Resposta pública<textarea ref="reply" v-model="body" required maxlength="10000" rows="3" class="desk-input" placeholder="Adicione uma resposta ao chamado…"></textarea></label>
                        <button class="desk-primary justify-self-end" :disabled="pending || !body.trim()">Enviar</button>
                    </form>
                </section>
            </div>
            <aside class="grid gap-5">
                <section class="desk-panel grid gap-3 p-6"><h3 class="desk-title">SLA de resolução</h3><strong class="text-xl">{{ deadline(ticket) }}</strong><p class="text-sm text-slate-500">{{ formatDate(ticket.due_at) }}</p></section>
                <section class="desk-panel grid gap-3 p-6"><h3 class="desk-title">Ações</h3>
                    <label v-if="data.agents" class="desk-field">Encaminhar para
                        <select class="desk-input" :disabled="pending" :value="ticket.assignee?.id || ''" @change="assign($event.target.value)">
                            <option value="">Sem atribuição</option><option v-for="agent in data.agents" :key="agent.id" :value="agent.id">{{ agent.name }}</option>
                        </select>
                    </label>
                    <button class="desk-button" :disabled="pending" @click="toggleResolved"><DeskIcon name="check" />{{ ticket.status === 'resolvido' ? 'Reabrir Chamado' : 'Marcar como Resolvido' }}</button>
                    <button v-if="ticket.can_delete && !deleting" class="desk-button text-red-700" @click="deleting = true">Excluir Chamado</button>
                    <div v-if="deleting" class="grid gap-3 rounded-lg bg-red-50 p-4" role="alert">
                        <p class="text-sm text-red-900">Excluir definitivamente este chamado, seus anexos e comentários?</p>
                        <div class="flex flex-wrap gap-2"><button class="desk-button" :disabled="pending" @click="deleting = false">Cancelar</button><button class="desk-primary bg-red-700 hover:bg-red-800" :disabled="pending" @click="remove">Confirmar exclusão</button></div>
                    </div>
                </section>
                <section class="desk-panel grid gap-3 p-6"><h3 class="desk-title">Anexos</h3>
                    <p v-if="!ticket.attachments.length" class="text-sm text-slate-500">Nenhum arquivo anexado.</p>
                    <a v-for="file in ticket.attachments" :key="file.id" class="desk-link break-all" :href="file.url" download>{{ file.name }}</a>
                    <label v-if="ticket.attachments.length < 5" class="desk-field">Adicionar anexo
                        <input class="max-w-full text-xs" type="file" accept=".png,.jpg,.jpeg,.pdf,.txt,.log" multiple :disabled="pending" @change="attach">
                    </label>
                </section>
            </aside>
        </div>
    </div>
</template>
