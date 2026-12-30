<script setup>
import { useRouter } from 'vue-router';
import AuthCard from '../components/AuthCard.vue';
import { accountName, useAuthRequest } from '../session';

const router = useRouter();
const { submit, pending, message } = useAuthRequest();

async function logout() {
    if (await submit('logout')) await router.replace({ name: 'login' });
}
</script>

<template>
    <AuthCard title="Minha conta" :subtitle="'Você entrou como ' + accountName + '.'">
        <p v-if="message" role="alert" class="text-sm text-red-700">{{ message }}</p>
        <button class="auth-submit" :disabled="pending" @click="logout">{{ pending ? 'Saindo…' : 'Sair' }}</button>
    </AuthCard>
</template>
