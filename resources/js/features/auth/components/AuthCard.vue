<script setup>
defineProps({ title: String, subtitle: String, wide: Boolean });
</script>

<template>
    <main class="flex min-h-screen items-center justify-center p-4 sm:p-8">
        <section :class="wide ? 'max-w-[480px]' : 'max-w-[420px]'" class="flex w-full flex-col gap-8 rounded-2xl border border-slate-200 bg-white px-6 py-8 sm:p-12">
            <header class="flex flex-col items-center text-center">
                <div class="mb-4 grid h-12 w-12 place-items-center rounded-xl bg-slate-900 text-white">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                </div>
                <h1 class="text-3xl font-bold tracking-tight">{{ title }}</h1>
                <p class="mt-1 text-slate-500">{{ subtitle }}</p>
            </header>
            <slot />
        </section>
    </main>
</template>
