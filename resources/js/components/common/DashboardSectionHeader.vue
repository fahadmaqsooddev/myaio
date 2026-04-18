<template>
    <div class="p-3 flex items-center justify-between">
      <div class="flex items-center space-x-3">
        <slot name="icon" />
        <span class="font-medium text-gray-900">{{ title }}</span>
      </div>
      <slot name="action" />
    </div>
  </template>
  
  <script setup>
  defineProps({
    title: { type: String, required: true }
  })
  </script>
  