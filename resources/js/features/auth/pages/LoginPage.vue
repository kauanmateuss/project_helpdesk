<script setup>
import { reactive } from 'vue';
import { useRouter } from 'vue-router';
import AuthCard from '../components/AuthCard.vue';
import AuthField from '../components/AuthField.vue';
import { useAuthRequest } from '../session';

const router = useRouter();
const form = reactive({ email: '', password: '', remember: false });
const { submit, pending, errors, message } = useAuthRequest();

async function login() {
    if (await submit('login', form)) await router.replace({ name: 'dashboard' });
}
</script>

<template>
    <AuthCard title="Bem-vindo ao Helpdesk" subtitle="Faça login para acessar sua conta">
        <form class="flex flex-col gap-6" @submit.prevent="login">
            <AuthField v-model="form.email" name="email" label="E-mail" type="email" autocomplete="username" placeholder="seu@email.com" :error="errors.email?.[0]" />
            <AuthField v-model="form.password" name="password" label="Senha" type="password" autocomplete="current-password" placeholder="••••••••" :error="errors.password?.[0]" />
            <div class="flex flex-wrap items-center justify-between gap-2 text-sm text-slate-500">
                <label class="flex items-center gap-2"><input v-model="form.remember" type="checkbox"> Lembrar-me</label>
                <button type="button" disabled title="Recuperação de senha indisponível">Esqueceu a senha?</button>
            </div>
            <p v-if="message" role="alert" class="text-sm text-red-700">{{ message }}</p>
            <button class="auth-submit" :disabled="pending">{{ pending ? 'Entrando…' : 'Entrar' }}</button>
            <p class="text-center text-sm text-slate-500">Não tem conta? <RouterLink class="auth-link" :to="{ name: 'register' }">Cadastre-se</RouterLink></p>
        </form>
    </AuthCard>
</template>
