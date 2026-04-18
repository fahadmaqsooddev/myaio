<template>
  <div v-if="show" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-sm">
    <div class="completion-modal bg-gray-900 rounded-2xl p-8 max-w-md w-full mx-4 border border-gray-800">
      <!-- Validating state -->
      <div v-if="isValidating" class="text-center">
        <div class="relative w-16 h-16 mx-auto mb-6">
          <div class="absolute inset-0 rounded-full animate-spin bg-[conic-gradient(from_0deg,#8448C8_21.53%,#2297FC_100%)]"></div>
          <div class="absolute inset-[4px] bg-gray-900 rounded-full"></div>
        </div>
        <h3 class="text-xl font-bold text-white mb-2">{{ title }}</h3>
        <p class="text-gray-400">{{ validationStep }}</p>
      </div>

      <!-- Success state -->
      <div v-else class="text-center">
        <div class="w-16 h-16 mx-auto mb-6 rounded-full bg-green-500/20 flex items-center justify-center">
          <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
          </svg>
        </div>
        <h3 class="text-xl font-bold text-white mb-2">{{ successTitle }}</h3>
        <p class="text-gray-400">{{ successMessage }}</p>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "CompletionModal",
  props: {
    show: { type: Boolean, default: false },
    isValidating: { type: Boolean, default: false },
    title: { type: String, default: "Processing..." },
    validationStep: { type: String, default: "" },
    successTitle: { type: String, default: "Success!" },
    successMessage: { type: String, default: "Your changes have been saved." },
  },
}
</script>

<style scoped>
@keyframes modalEnter {
  from {
    opacity: 0;
    transform: scale(0.9) translateY(-10px);
  }
  to {
    opacity: 1;
    transform: scale(1) translateY(0);
  }
}

.completion-modal {
  animation: modalEnter 0.3s ease-out;
}
</style>
