<template>
  <div v-if="show" class="fixed top-4 right-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded z-50 flex items-center shadow-lg">
    <div class="flex-grow">
      <p class="font-bold">Session Expired</p>
      <p class="text-sm">Your session has expired. Please log in again.</p>
    </div>
    <button @click="hide" class="ml-4">
      <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
        <path d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" fill-rule="evenodd"></path>
      </svg>
    </button>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();
const show = ref(false);

onMounted(() => {
  show.value = route.query.session_expired === 'true';
});

const hide = () => {
  show.value = false;
};
</script> 