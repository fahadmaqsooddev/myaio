<template>
    <div class="flex items-center gap-3 mb-4">
      <button
        class='inline-flex items-center gap-2 p-2 text-sm transition font-medium bg-theme-blue rounded-xl'
        @click="$emit('deploy-all')"
      >
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 bg-theme-blue" viewBox="0 0 21 21" fill="none">
          <path d="M10.9577 19.2611C15.5554 19.2611 19.2825 15.5339 19.2825 10.9362C19.2825 6.3385 15.5554 2.61133 10.9577 2.61133C6.35998 2.61133 2.63281 6.3385 2.63281 10.9362C2.63281 15.5339 6.35998 19.2611 10.9577 19.2611Z" fill="white"/>
          <path d="M7.21094 10.9359L9.7084 13.4334L14.7033 8.43848" stroke="#2B82F7" stroke-width="1.66497" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <span class="text-white">Deploy all in Category</span>
      </button>
      
    </div>
  </template>
  
<script setup lang="ts">
  defineEmits<{
    (e:'deploy-all'):void; 
  }>()
  </script>
  