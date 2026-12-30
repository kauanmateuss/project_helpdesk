<script setup>
import { ref } from 'vue';

defineOptions({ inheritAttrs: false });
const model = defineModel({ type: String, default: '' });
defineProps({ name: String, label: String, type: { type: String, default: 'text' }, hint: String, error: String, reveal: Boolean, mark: Boolean });
const visible = ref(false);
</script>

<template>
    <div class="flex min-w-0 flex-col gap-1">
        <label :for="name" class="text-sm font-medium">{{ label }} <span v-if="mark" aria-hidden="true" class="text-red-600">*</span></label>
        <div class="relative">
            <input :id="name" v-model="model" :name="name" :type="visible ? 'text' : type" v-bind="$attrs" required
                class="auth-input" :class="{ 'pr-12': reveal }" :aria-invalid="Boolean(error)"
                :aria-describedby="[hint && name + '-hint', error && name + '-error'].filter(Boolean).join(' ') || undefined">
            <button v-if="reveal" type="button" class="absolute inset-y-0 right-0 px-4 text-slate-500" :aria-label="(visible ? 'Ocultar ' : 'Mostrar ') + label.toLowerCase()" :aria-pressed="visible" @click="visible = !visible">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/><path v-if="visible" d="m3 3 18 18"/>
                </svg>
            </button>
        </div>
        <slot />
        <p v-if="hint" :id="name + '-hint'" class="text-xs text-slate-500">{{ hint }}</p>
        <p v-if="error" :id="name + '-error'" role="alert" class="text-sm text-red-700">{{ error }}</p>
    </div>
</template>
