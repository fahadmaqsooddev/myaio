<template>
  <div class="bg-[#1a1a2e] rounded-lg p-6 border border-gray-700">
    <div class="flex items-center mb-3">
      <component :is="iconComponent" class="w-5 h-5 mr-2" :class="iconColor" fill="currentColor" viewBox="0 0 20 20" />
      <span class="text-gray-300 text-sm font-medium">{{ title }}</span>
    </div>
    <div class="flex items-end">
      <span class="text-4xl font-bold text-white">{{ displayScore }}</span>
      <span v-if="label" class="ml-2 px-2 py-1 rounded text-xs font-semibold" :class="badgeClass">
        {{ label }}
      </span>
    </div>
  </div>
</template>

<script setup>
import { computed, h } from 'vue'

const props = defineProps({
  title: String,
  score: {
    type: [Number, String],
    default: 0
  },
  label: String,
  iconType: {
    type: String,
    default: 'check'
  }
})

const displayScore = computed(() => {
  if (props.score === null || props.score === undefined || props.score === '') {
    return '--'
  }
  const numScore = parseFloat(props.score)
  return isNaN(numScore) ? '--' : Math.round(numScore).toString()
})

const numericScore = computed(() => {
  if (props.score === null || props.score === undefined || props.score === '') {
    return 0
  }
  return parseFloat(props.score) || 0
})

const iconColor = computed(() => {
  if (numericScore.value >= 80) return 'text-green-400'
  if (numericScore.value >= 60) return 'text-yellow-400'
  if (numericScore.value >= 40) return 'text-orange-400'
  return 'text-red-400'
})

const badgeClass = computed(() => {
  if (numericScore.value >= 80) return 'bg-green-900 text-green-300'
  if (numericScore.value >= 60) return 'bg-yellow-900 text-yellow-300'
  if (numericScore.value >= 40) return 'bg-orange-900 text-orange-300'
  return 'bg-red-900 text-red-300'
})

const iconComponent = computed(() => {
  const icons = {
    check: () => h('svg', { fill: 'currentColor', viewBox: '0 0 20 20' }, [
      h('path', {
        fillRule: 'evenodd',
        d: 'M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z',
        clipRule: 'evenodd'
      })
    ]),
    flag: () => h('svg', { fill: 'currentColor', viewBox: '0 0 20 20' }, [
      h('path', {
        fillRule: 'evenodd',
        d: 'M3 6a3 3 0 013-3h10a1 1 0 01.8 1.6L14.25 8l2.55 3.4A1 1 0 0116 13H6a1 1 0 00-1 1v3a1 1 0 11-2 0V6z',
        clipRule: 'evenodd'
      })
    ]),
    users: () => h('svg', { fill: 'currentColor', viewBox: '0 0 20 20' }, [
      h('path', {
        d: 'M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z'
      })
    ]),
    search: () => h('svg', { fill: 'currentColor', viewBox: '0 0 20 20' }, [
      h('path', {
        fillRule: 'evenodd',
        d: 'M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z',
        clipRule: 'evenodd'
      })
    ]),
    refresh: () => h('svg', { fill: 'currentColor', viewBox: '0 0 20 20' }, [
      h('path', {
        fillRule: 'evenodd',
        d: 'M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z',
        clipRule: 'evenodd'
      })
    ]),
    info: () => h('svg', { fill: 'currentColor', viewBox: '0 0 20 20' }, [
      h('path', {
        fillRule: 'evenodd',
        d: 'M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z',
        clipRule: 'evenodd'
      })
    ]),
    star: () => h('svg', { fill: 'currentColor', viewBox: '0 0 20 20' }, [
      h('path', {
        d: 'M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z'
      })
    ]),
    code: () => h('svg', { fill: 'currentColor', viewBox: '0 0 20 20' }, [
      h('path', {
        fillRule: 'evenodd',
        d: 'M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z',
        clipRule: 'evenodd'
      })
    ]),
    table: () => h('svg', { fill: 'currentColor', viewBox: '0 0 20 20' }, [
      h('path', {
        fillRule: 'evenodd',
        d: 'M2 5a2 2 0 012-2h8a2 2 0 012 2v10a2 2 0 002 2H4a2 2 0 01-2-2V5zm3 1h6v4H5V6zm6 6H5v2h6v-2z',
        clipRule: 'evenodd'
      }),
      h('path', {
        d: 'M15 7h1a2 2 0 012 2v5.5a1.5 1.5 0 01-3 0V9a1 1 0 00-1-1h-1v4.5a1.5 1.5 0 01-3 0V8a1 1 0 011-1z'
      })
    ]),
    document: () => h('svg', { fill: 'currentColor', viewBox: '0 0 20 20' }, [
      h('path', {
        d: 'M9 2a1 1 0 000 2h2a1 1 0 100-2H9z'
      }),
      h('path', {
        fillRule: 'evenodd',
        d: 'M4 5a2 2 0 012-2v1a3 3 0 003 3h2a3 3 0 003-3V3a2 2 0 012 2v6h-3.586l-.707.707A1 1 0 0011 12H9a1 1 0 00-.707.293L7.586 13H4V5z',
        clipRule: 'evenodd'
      })
    ])
  }
  
  return icons[props.iconType] || icons.check
})
</script>
