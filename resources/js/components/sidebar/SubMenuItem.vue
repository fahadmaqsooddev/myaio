<template>
  <button
    @click="$emit('click')"
    :class="[
      'w-full flex items-center gap-3 p-3 rounded-lg transition-all duration-200 text-left',
      active ? 'bg-[#3B82F6] text-white' : 'text-gray-300 hover:bg-[#2A2B32] hover:text-white'
    ]"
  >
    <div class="w-5 h-5 flex-shrink-0">
      <svg class="w-full h-full" fill="currentColor" viewBox="0 0 24 24">
        <!-- Content Genius Icon -->
        <path v-if="icon === 'genius'" d="M9.4 16.6L4.8 12l4.6-4.6L8 6l-6 6 6 6 1.4-1.4zm5.2 0L19.2 12l-4.6-4.6L16 6l6 6-6 6-1.4-1.4z"/>
        <!-- Audit Icon -->
        <path v-else-if="icon === 'audit'" d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.89 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zm4 18H6V4h7v5h5v11zm-4-6v4h2v-4h-2zm-2 1v3h2v-3h-2zm-2 2v1h2v-1H10z"/>
        <!-- Maps Icon -->
        <path v-else-if="icon === 'maps'" d="M20.5 3l-.16.03L15 5.1 9 3 3.36 4.9c-.21.07-.36.25-.36.48V20.5c0 .28.22.5.5.5l.16-.03L9 18.9l6 2.1 5.64-1.9c.21-.07.36-.25.36.48V3.5c0-.28-.22-.5-.5-.5zM15 19l-6-2.11V5l6 2.11V19z"/>
        <!-- Planner Icon -->
        <path v-else-if="icon === 'planner'" d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/>
        <!-- Scholar Icon -->
        <path v-else-if="icon === 'scholar'" d="M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82zM12 3L1 9l11 6 9-4.91V17h2V9L12 3z"/>
        <!-- Generator Icon -->
        <path v-else-if="icon === 'generator'" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        <!-- Templates Icon -->
        <path v-else-if="icon === 'templates'" d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zM16 18H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/>
        <!-- Rewriting Icon -->
        <path v-else-if="icon === 'rewriting'" d="M12 6v3l4-4-4-4v3c-4.42 0-8 3.58-8 8 0 1.57.46 3.03 1.24 4.26L6.7 14.8c-.45-.83-.7-1.79-.7-2.8 0-3.31 2.69-6 6-6zm6.76 1.74L17.3 9.2c.44.84.7 1.79.7 2.8 0 3.31-2.69 6-6 6v-3l-4 4 4 4v-3c4.42 0 8-3.58 8-8 0-1.57-.46-3.03-1.24-4.26z"/>
        <!-- Google Ads Icon -->
        <path v-else-if="icon === 'google-ads'" d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
        <!-- Meta Ads Icon -->
        <path v-else-if="icon === 'meta-ads'" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
        <!-- Default Icon -->
        <path v-else d="M3 13h2v-2H3v2zm0 4h2v-2H3v2zm0-8h2V7H3v2zm4 4h14v-2H7v2zm0 4h14v-2H7v2zM7 7v2h14V7H7z"/>
      </svg>
    </div>
    <span class="font-medium">{{ label }}</span>
  </button>
</template>

<script setup lang="ts">
defineProps<{
  icon: string
  label: string
  active?: boolean
}>()

defineEmits<{
  click: []
}>()
</script>
