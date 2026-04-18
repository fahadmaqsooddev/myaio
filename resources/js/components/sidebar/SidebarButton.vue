<template>
  <button
    @click="$emit('click')"
    :class="[
      'w-full flex flex-col items-center gap-1 p-3 rounded-lg transition-all duration-200 group hover:bg-[#23242A]',
      active ? 'bg-[#8B5CF6] hover:bg-[#7C3AED]' : ''
    ]"
  >
    <div class="w-6 h-6 flex items-center justify-center">
      <svg :class="[
        'w-full h-full transition-colors',
        active ? 'text-white' : 'text-gray-400 group-hover:text-white'
      ]" fill="currentColor" viewBox="0 0 24 24">
        <!-- Folder Icon -->
        <path v-if="icon === 'mdi:folder'" d="M10 4H4c-1.11 0-2 .89-2 2v12c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V8c0-1.11-.89-2-2-2h-8l-2-2z"/>
        <!-- Robot Icon -->
        <path v-else-if="icon === 'mdi:robot'" d="M12 2c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm6 8.5c0-.83-.67-1.5-1.5-1.5S15 9.67 15 10.5s.67 1.5 1.5 1.5S18 11.33 18 10.5zM7.5 9C6.67 9 6 9.67 6 10.5S6.67 12 7.5 12 9 11.33 9 10.5 8.33 9 7.5 9zm11.5 4h-1v3h-2v-3H8v3H6v-3H5c-.55 0-1 .45-1 1v5c0 .55.45 1 1 1h14c.55 0 1-.45 1-1v-5c0-.55-.45-1-1-1z"/>
        <!-- Chart Bar Icon -->
        <path v-else-if="icon === 'mdi:chart-bar'" d="M5 9.2h3V19H5zM10.6 5h2.8v14h-2.8zm5.6 8H19v6h-2.8z"/>
        <!-- Pencil Icon -->
        <path v-else-if="icon === 'mdi:pencil'" d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04c.39-.39.39-1.02 0-1.41l-2.34-2.34c-.39-.39-1.02-.39-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z"/>
        <!-- Chart Pie Icon -->
        <path v-else-if="icon === 'mdi:chart-pie'" d="M11 2v20c-5.07-.5-9-4.79-9-10s3.93-9.5 9-10zm2.03 0v8.99H22c-.47-4.74-4.24-8.52-8.97-8.99zm0 11.01V22c4.74-.47 8.5-4.25 8.97-8.99h-8.97z"/>
        <!-- Tag Icon -->
        <path v-else-if="icon === 'mdi:tag'" d="M5.5 7A1.5 1.5 0 0 1 4 5.5A1.5 1.5 0 0 1 5.5 4A1.5 1.5 0 0 1 7 5.5A1.5 1.5 0 0 1 5.5 7m15.91 4.58l-9-9C12.05 2.22 11.55 2 11 2H4c-1.1 0-2 .9-2 2v7c0 .55.22 1.05.59 1.41l9 9C11.95 21.78 12.45 22 13 22s1.05-.22 1.41-.59l7-7c.37-.36.59-.86.59-1.41s-.22-1.05-.59-1.42z"/>
        <!-- Map Marker Icon -->
        <path v-else-if="icon === 'mdi:map-marker'" d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
        <!-- File Chart Icon -->
        <path v-else-if="icon === 'mdi:file-chart'" d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.89 2 2 2h12c1.1 0 2-.9 2-2V8l-6-6zm4 18H6V4h7v5h5v11zm-4-6v4h2v-4h-2zm-2 1v3h2v-3h-2zm-2 2v1h2v-1H10z"/>
        <!-- Bullhorn Icon -->
        <path v-else-if="icon === 'mdi:bullhorn'" d="M12 8c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 2c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/>
        <!-- Dots Horizontal Icon -->
        <path v-else-if="icon === 'mdi:dots-horizontal'" d="M6 10c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm12 0c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm-6 0c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/>
        <!-- Logout Icon -->
        <path v-else-if="icon === 'mdi:logout'" d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/>
        <!-- Default Icon -->
        <path v-else d="M10 4H4c-1.11 0-2 .89-2 2v12c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V8c0-1.11-.89-2-2-2h-8l-2-2z"/>
      </svg>
    </div>
    <span
      :class="[
        'text-xs font-medium transition-colors leading-tight text-center whitespace-pre-line',
        active ? 'text-white' : 'text-gray-400 group-hover:text-white'
      ]"
    >
      {{ label }}
    </span>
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
