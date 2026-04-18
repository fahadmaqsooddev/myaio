<template>
  <Modal :modelValue="modelValue" size="3xl" :closable="false">
    <div class="flex flex-col items-center justify-center p-8 text-center">
      <div class="mb-6">
        <svg
          class="animate-spin h-16 w-16 text-blue-500 mx-auto"
          xmlns="http://www.w3.org/2000/svg"
          fill="none"
          viewBox="0 0 24 24"
        >
          <circle
            class="opacity-25"
            cx="12"
            cy="12"
            r="10"
            stroke="currentColor"
            stroke-width="4"
          ></circle>
          <path
            class="opacity-75"
            fill="currentColor"
            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
          ></path>
        </svg>
        </div>
      <div class="text-2xl font-bold text-gray-900 mb-2">Analyzing Topical Dominance</div>
      <div class="text-sm text-gray-600 font-normal">
        Uncovering Topical Dominance details for your site and competitors. This won't take long...
      </div>
      <div class="w-full bg-gray-200 rounded-full h-2.5 mt-6 dark:bg-gray-700">
        <div class="bg-blue-600 h-2.5 rounded-full" style="width: 75%"></div>
      </div>
    </div>
  </Modal>
</template>

<script setup>
import Modal from './Modal.vue'; // Assuming Modal.vue is in the same directory

const props = defineProps({
  modelValue: Boolean, // Controls visibility
});
</script>

<style scoped>
/* Add specific styles for the spinner if needed, or rely on Tailwind's animate-spin */
</style>