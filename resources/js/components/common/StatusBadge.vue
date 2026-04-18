<template>
  <div 
    :class="[
      'inline-flex items-center text-sm font-medium',
      statusClasses
    ]"
    :style="{
      width: '123px',
      height: '40px',
      borderRadius: '10px',
      padding: '8px 12px 8px 8px',
      gap: '10px',
      backgroundColor: status === 'completed' ? 'rgba(65, 236, 35, 0.08)' : 
                      status === 'failed' ? 'rgba(227, 29, 28, 0.1)' : 
                      status === 'pending' ? '#d97706' : 
                      status === 'processing' ? '#2563eb' : '#6b7280',
      marginLeft: status === 'failed' ? '0px' : '0px'
    }"
  >
    <div 
      :class="[
        'w-5 h-5 rounded-full flex items-center justify-center text-white',
        iconClasses
      ]"
      :style="{
        backgroundColor: status === 'completed' ? 'rgba(65, 236, 35, 0.08)' : 
                        status === 'failed' ? 'rgba(227, 29, 28, 0.1)' : 
                        status === 'pending' ? '#d97706' : 
                        status === 'processing' ? '#2563eb' : '#6b7280'
      }"
    >
      <svg v-if="status === 'completed'" class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
        <path d="M10 2C5.58 2 2 5.58 2 10s3.58 8 8 8 8-3.58 8-8-3.58-8-8-8zm3.5 6L9 12.5 6.5 10l1.4-1.4L9 9.7l3.1-3.1L13.5 8z"/>
      </svg>
      <svg v-else-if="status === 'failed'" class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
        <path d="M10 2C5.58 2 2 5.58 2 10s3.58 8 8 8 8-3.58 8-8-3.58-8-8-8zm1 11H9v-2h2v2zm0-4H9V5h2v4z"/>
      </svg>
      <svg v-else-if="status === 'pending'" class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
      </svg>
      <svg v-else-if="status === 'processing'" class="w-3 h-3 text-white animate-spin" fill="currentColor" viewBox="0 0 20 20">
        <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd" />
      </svg>
    </div>
    <span class="text-white capitalize">{{ status }}</span>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  status: {
    type: String,
    required: true,
    validator: (value) => ['completed', 'failed', 'pending', 'processing'].includes(value)
  }
})

const statusClasses = computed(() => {
  const classes = {
    completed: 'text-white',
    failed: 'text-white',
    pending: 'bg-yellow-600 text-white',
    processing: 'bg-blue-600 text-white'
  }
  return classes[props.status] || 'bg-gray-600 text-white'
})

const iconClasses = computed(() => {
  const classes = {
    completed: 'border border-white',
    failed: 'border border-white',
    pending: 'bg-yellow-600 border border-white',
    processing: 'bg-blue-600 border border-white'
  }
  return classes[props.status] || 'bg-gray-600 border border-white'
})
</script>
