<script setup>
import { computed, reactive } from 'vue';
import { useRouter } from 'vue-router';
import AuthCard from '../components/AuthCard.vue';
import AuthField from '../components/AuthField.vue';
import { departments, useAuthRequest } from '../session';

const router = useRouter();
const { submit, pending, errors, message } = useAuthRequest();
const form = reactive({ first_name: '', last_name: '', email: '', department: '', password: '', password_confirmation: '', terms: false, email_updates: false });
const strength = computed(() => [form.password.length >= 8, /\p{Lu}/u.test(form.password), /\p{Ll}/u.test(form.password), /\p{N}/u.test(form.password), /[\p{P}\p{S}\p{Z}]/u.test(form.password)].filter(Boolean).length);

async function register() {
    if (await submit('register', form)) await router.replace({ name: 'dashboard' });
}
</script>

<template>
    <AuthCard wide title="Criar sua conta" subtitle="Preencha os dados para acessar o Helpdesk">
        <form class="flex flex-col gap-6" @submit.prevent="register">
            <div class="grid gap-4 sm:grid-cols-2">
                <AuthField v-model="form.first_name" name="first_name" label="Nome" mark autocomplete="given-name" maxlength="127" placeholder="João" :error="errors.first_name?.[0]" />
                <AuthField v-model="form.last_name" name="last_name" label="Sobrenome" mark autocomplete="family-name" maxlength="127" placeholder="Silva" :error="errors.last_name?.[0]" />
            </div>
            <AuthField v-model="form.email" name="email" label="E-mail corporativo" type="email" mark autocomplete="email" placeholder="joao.silva@empresa.com" hint="Use seu e-mail da empresa para facilitar a aprovação" :error="errors.email?.[0]" />
            <div class="flex flex-col gap-1">
                <label for="department" class="text-sm font-medium">Departamento <span aria-hidden="true" class="text-red-600">*</span></label>
                <select id="department" v-model="form.department" class="auth-input" required>
                    <option disabled value="">Selecione seu departamento</option>
                    <option v-for="department in departments" :key="department">{{ department }}</option>
                </select>
                <p v-if="errors.department" role="alert" class="text-sm text-red-700">{{ errors.department[0] }}</p>
            </div>
            <AuthField v-model="form.password" name="password" label="Senha" type="password" mark reveal minlength="8" autocomplete="new-password" placeholder="••••••••" hint="Mínimo de 8 caracteres, com maiúscula, minúscula, número e símbolo" :error="errors.password?.[0]">
                <div class="h-1 overflow-hidden rounded-full bg-slate-100" role="meter" aria-label="Requisitos de senha atendidos" :aria-valuenow="strength" aria-valuemin="0" aria-valuemax="5">
                    <div class="h-full" :class="strength === 5 ? 'bg-emerald-600' : 'bg-amber-600'" :style="{ width: strength * 20 + '%' }"></div>
                </div>
            </AuthField>
            <AuthField v-model="form.password_confirmation" name="password_confirmation" label="Confirmar senha" type="password" mark reveal autocomplete="new-password" placeholder="••••••••" />
            <label class="flex items-start gap-2 rounded-lg border border-slate-200 bg-slate-50 p-4 text-sm">
                <input v-model="form.terms" required type="checkbox" class="mt-1">
                <span>Concordo com os <strong class="font-medium">Termos de Uso</strong> e a <strong class="font-medium">Política de Privacidade</strong></span>
            </label>
            <p v-if="errors.terms" role="alert" class="text-sm text-red-700">{{ errors.terms[0] }}</p>
            <label class="flex items-center gap-2 text-sm text-slate-500"><input v-model="form.email_updates" type="checkbox"> Receber atualizações e dicas por e-mail</label>
            <p v-if="message" role="alert" class="text-sm text-red-700">{{ message }}</p>
            <button class="auth-submit" :disabled="pending">{{ pending ? 'Criando conta…' : 'Criar conta' }}</button>
            <div class="flex items-center gap-4 text-sm text-slate-500"><hr class="grow"> ou <hr class="grow"></div>
            <div class="flex flex-col gap-2" title="Login com provedores externos indisponível">
                <button type="button" disabled class="auth-provider">
                    <svg width="20" height="20" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4" />
                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853" />
                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05" />
                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335" />
              </svg>
                    Continuar com Google
                </button>
                <button type="button" disabled class="auth-provider">
                    <svg width="20" height="20" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M12 0C5.374 0 0 5.373 0 12c0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23A11.509 11.509 0 0112 5.803c1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576C20.566 21.797 24 17.3 24 12c0-6.627-5.373-12-12-12z" fill="currentColor" />
              </svg>
                    Continuar com GitHub
                </button>
                <button type="button" disabled class="auth-provider">
                    <svg width="20" height="20" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" fill="currentColor" />
              </svg>
                    Continuar com Microsoft
                </button>
            </div>
            <p class="text-center text-sm text-slate-500">Já tem conta? <RouterLink class="auth-link" :to="{ name: 'login' }">Faça login</RouterLink></p>
        </form>
    </AuthCard>
</template>
