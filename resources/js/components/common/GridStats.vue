<template>
    <div :class="['grid', colsClass, gapClass]">
      <div v-for="(label, i) in paired.labels" :key="i">
        <p :class="labelClass">
          {{ label }}
          <i v-if="showInfoIcon" :class="iconClass"></i>
        </p>
        <p :class="valueClass">{{ paired.values[i] }}</p>
      </div>
    </div>
  </template>
  
  <script setup>
  import { computed } from 'vue'
  
  const props = defineProps({
    titles: { type: Array, required: true },
    values: { type: Array, required: true },
    gapClass: { type: String, default: 'gap-8' },
    labelClass: { type: String, default: 'text-sm text-gray-400 capitalize' },
    valueClass: { type: String, default: 'text-3xl font-semibold' },
  
    showInfoIcon: { type: Boolean, default: true },
    iconClass: { type: String, default: 'fas fa-info-circle text-xs ml-1' },
  })
  
  const colsClass = computed(() => {
    const c = Math.min(12, Math.max(1, props.titles.length))
    return `grid-cols-${c}`
  })
  
  const gapClass = computed(() => props.gapClass)
  
  const paired = computed(() => {
    const n = Math.min(props.titles.length, props.values.length)
    return {
      labels: props.titles.slice(0, n),
      values: props.values.slice(0, n),
    }
  })
  </script>
  