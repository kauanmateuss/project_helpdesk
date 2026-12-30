<script setup>
import ClickCounter from '../components/ClickCounter.vue';
</script>

<template>
    <main class="mx-auto grid min-h-screen max-w-xl content-center gap-4 px-6 py-12">
        <h1 class="text-3xl font-semibold">Help Desk em Vue</h1>
        <p class="text-gray-600">Clique no botão para testar a reatividade da página.</p>
        <ClickCounter />
    </main>
</template>
