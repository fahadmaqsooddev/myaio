<template>
    <div
      class="relative overflow-hidden bg-gray-700/50 rounded-md"
      :style="{ height, width, borderRadius }"
    >
      <!-- animated gradient -->
      <div
        class="absolute inset-0 animate-shimmer bg-gradient-to-r from-transparent via-white/20 to-transparent"
      />
    </div>
  </template>
  
  <script setup>
  defineProps({
    height: { type: String, default: "16px" },
    width: { type: String, default: "100%" },
    borderRadius: { type: String, default: "8px" },
  });
  </script>
  
  <style scoped>
  @keyframes shimmer {
    0% {
      transform: translateX(-100%);
    }
    100% {
      transform: translateX(100%);
    }
  }
  
  .animate-shimmer {
    animation: shimmer 1.5s infinite;
    transform: translateX(-100%);
  }
  </style>
  