<script setup>
import { ref } from 'vue';

const clicks = ref(0);
</script>

<template>
    <button
        type="button"
        class="w-fit rounded-md bg-indigo-700 px-4 py-2 font-medium text-white hover:bg-indigo-800"
        @click="clicks++"
    >
        Cliques: {{ clicks }}
    </button>
</template>
