import { ref, toValue, watch } from 'vue';

export const statuses = { aberto: 'Aberto', em_andamento: 'Em andamento', aguardando: 'Aguardando', resolvido: 'Resolvido' };
export const priorities = { baixa: 'Baixa', media: 'Média', alta: 'Alta', urgente: 'Urgente' };
export const categories = { geral: 'Geral', hardware: 'Hardware', software: 'Software', rede: 'Rede' };

export function formatDate(value) {
    return value ? new Intl.DateTimeFormat('pt-BR', { dateStyle: 'short', timeStyle: 'short' }).format(new Date(value)) : '—';
}

export function deadline(ticket) {
    if (!ticket.due_at) return 'Sem prazo';
    const due = Date.parse(ticket.due_at);
    if (ticket.status === 'resolvido') {
        if (!ticket.resolved_at) return 'Concluído';
        return Date.parse(ticket.resolved_at) <= due ? 'Concluído no prazo' : 'Concluído em atraso';
    }
    const hours = Math.ceil((due - Date.now()) / 3600000);
    return due <= Date.now() ? 'Prazo vencido' : hours + 'h restantes';
}

export async function api(path, { method = 'GET', body, signal } = {}) {
    const cookie = document.cookie.split('; ').find(value => value.startsWith('XSRF-TOKEN='));
    const multipart = body instanceof FormData;
    const response = await fetch('/api/v1/' + path, {
        method, signal,
        headers: { Accept: 'application/json', ...(!multipart && { 'Content-Type': 'application/json' }), 'X-XSRF-TOKEN': decodeURIComponent(cookie?.slice(11) ?? '') },
        body: multipart || body === undefined ? body : JSON.stringify(body),
    });
    if (response.ok) return response.status === 204 ? null : response.json();
    const messages = {
        401: 'Sua sessão expirou. Entre novamente.',
        403: 'Você não tem permissão para esta ação.',
        404: 'Chamado não encontrado.',
        419: 'Sua sessão mudou. Atualize a página.',
        422: 'Confira os campos informados.',
    };
    if (response.status === 401) window.location.assign('/login');
    const error = new Error(messages[response.status] ?? 'Não foi possível concluir. Tente novamente.');
    if (response.status === 422) error.fields = (await response.json()).errors;
    throw error;
}

export function useApiData(path) {
    const data = ref(null);
    const error = ref('');
    const revision = ref(0);
    function reload() { revision.value++; }
    watch([() => toValue(path), revision], async ([url], _, onCleanup) => {
        const controller = new AbortController();
        onCleanup(() => controller.abort());
        data.value = null;
        error.value = '';
        try {
            data.value = await api(url, { signal: controller.signal });
        } catch (failure) {
            if (!controller.signal.aborted) error.value = failure.message;
        }
    }, { immediate: true });
    return { data, error, reload };
}
