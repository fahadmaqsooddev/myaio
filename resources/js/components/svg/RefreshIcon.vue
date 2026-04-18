<template>
    <svg
      :width="size"
      :height="height"
      viewBox="0 0 92 88"
      fill="none"
      xmlns="http://www.w3.org/2000/svg"
      v-bind="$attrs"
    >
      <path
        d="M23 47C23 33.7452 33.7452 23 47 23C56.3907 23 64.6218 28.8764 68.1386 37H62.5C61.1193 37 60 38.1193 60 39.5C60 40.8807 61.1193 42 62.5 42H75.5C76.8807 42 78 40.8807 78 39.5V26.5C78 25.1193 76.8807 24 75.5 24C74.1193 24 73 25.1193 73 26.5V31.5565C68.1238 22.7166 58.5426 17 47 17C30.4315 17 17 30.4315 17 47C17 63.5685 30.4315 77 47 77C60.8055 77 72.3716 68.1742 76.3085 55.5C76.7713 54.0803 75.8883 52.5395 74.4685 52.0767C73.0488 51.6139 71.508 52.497 71.0452 53.9167C67.7081 63.9171 58.2625 71 47 71C33.7452 71 23 60.2548 23 47Z"
        :fill="color"
      />
    </svg>
  </template>
  
  <script setup>
  import { computed } from 'vue'
  
  const props = defineProps({
    size: { type: [Number, String], default: 32 },
    color: { type: String, default: '#3176D3' }
  })
  
  const height = computed(() =>
    typeof props.size === 'number'
      ? (props.size * 88) / 92
      : `calc(${props.size} * 88 / 92)`
  )
  </script>
  