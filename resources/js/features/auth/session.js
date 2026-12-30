import { ref } from 'vue';

export const accountName = ref(document.querySelector('meta[name="account-name"]').content);
export const departments = JSON.parse(document.querySelector('meta[name="departments"]').content);

export function useAuthRequest() {
    const pending = ref(false);
    const errors = ref({});
    const message = ref('');

    async function submit(action, data = {}) {
        if (pending.value) return false;

        pending.value = true;
        errors.value = {};
        message.value = '';

        try {
            const cookie = document.cookie.split('; ').find(value => value.startsWith('XSRF-TOKEN='));
            const response = await fetch('/api/v1/' + action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'Content-Type': 'application/json',
                    'X-XSRF-TOKEN': decodeURIComponent(cookie?.slice('XSRF-TOKEN='.length) ?? ''),
                },
                body: JSON.stringify(data),
            });

            if (response.status === 422) {
                errors.value = (await response.json()).errors;
                return false;
            }

            if (response.status === 401 && action === 'logout') {
                accountName.value = '';
                return true;
            }

            if (!response.ok || response.redirected) {
                if (response.status === 419 || response.redirected) {
                    message.value = 'Sua sessão mudou. Atualize a página para continuar.';
                } else if (response.status === 429) {
                    message.value = 'Muitas tentativas. Aguarde um minuto e tente novamente.';
                } else {
                    message.value = 'Não foi possível concluir. Tente novamente.';
                }
                return false;
            }

            accountName.value = action === 'logout' ? '' : (await response.json()).name;
            return true;
        } catch {
            message.value = 'Não foi possível conectar. Verifique sua conexão e tente novamente.';
            return false;
        } finally {
            pending.value = false;
        }
    }

    return { submit, pending, message, errors };
}
