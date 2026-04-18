<template>
  <div v-if="visible" class="splash-overlay">
    <div class="splash-spinner"></div>
  </div>
</template>

<script setup>
import { defineProps } from 'vue';
const props = defineProps({ visible: Boolean });
</script>

<style scoped>
.splash-overlay {
  position: fixed;
  z-index: 9999;
  inset: 0;
  background: #18181a;
  display: flex;
  align-items: center;
  justify-content: center;
}
.splash-spinner {
  width: 48px;
  height: 48px;
  border: 4px solid #a78bfa;
  border-top: 4px solid transparent;
  border-radius: 50%;
  animation: spin 1s linear infinite;
}
@keyframes spin {
  to { transform: rotate(360deg); }
}
</style> 