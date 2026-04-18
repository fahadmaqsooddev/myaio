<!-- components/WebsitePillarBars.vue -->
<template>
    <div :class="['rounded-xl p-6 bg-surface-base text-white', containerClass]">
      <!-- Header -->
      <div class="mb-8">
        <div class="flex items-center justify-between">
          <h2 :class="['text-lg font-semibold', titleClass]">{{ title }}</h2>
        </div>
        <div v-if="subTitle" class="text-text-muted text-xs mt-1">{{ subTitle }}</div>
      </div>
  
      <div class="flex items-end gap-8 flex-wrap ">
        <!-- Left: labels + thin progress -->
        <div class="flex flex-col gap-6 min-w-[220px] flex-1">
          <div v-for="(row, i) in painted" :key="i" class="flex flex-col gap-2">
            <div class="flex items-center gap-2">
              <span class="text-sm text-white/90">{{ row.label }}</span>
              <span class="text-sm font-semibold text-white/90">{{ row.value }}%</span>
            </div>
            <div class="h-2 w-full rounded-full" :style="{ background: trackColor }">
              <div
                class="h-2 rounded-full"
                :style="{
                  width: row.value + '%',
                  background: row.lineGradient,
                  boxShadow: row.lineShadow
                }"
              />
            </div>
          </div>
        </div>
  
        <!-- Right: pillars -->
        <div class="flex justify-evenly gap-8 flex-1">
          <div
            v-for="(row, i) in painted"
            :key="'pillar-' + i"
            class="relative w-4"
            :style="{ height: areaHeight + 'px' }"
          >
            <!-- Track -->
            <div
              class="absolute inset-0 rounded-full"
              :style="{ background: trackGradient }"
            />
            <!-- Fill -->
            <div
              class="absolute bottom-0 left-0 right-0 rounded-full"
              :style="{
                height: Math.max(minFillPx, Math.round((row.value/100) * areaHeight)) + 'px',
                background: row.pillarGradient,
                boxShadow: row.pillarShadow
              }"
            />
          </div>
        </div>
      </div>
    </div>
  </template>
  
  <script setup>
  // Simple visual pillars (no Chart.js). Values are 0-100.
  import { computed } from 'vue'
  
  const props = defineProps({
    title: { type: String, default: 'Website Analytics' },
    subTitle: { type: String, default: '' },
    // [{ label, value (0-100), color? }]
    series: { type: Array, default: () => [] },
  
    // style hooks
    containerClass: { type: String, default: '' },
    titleClass: { type: String, default: '' },
  
    // layout
    areaHeight: { type: Number, default: 220 },   // pillar drawing height (px)
    minFillPx:   { type: Number, default: 10 },   // show something even for 0%
  
    // theme colors (cycled if not provided per item)
    themeColors: {
      type: Array,
      default: () => ['#6739D6', '#2B82F7', '#E10C9A', '#3B82F6']
    },
  
    // surfaces
    surfaceInner: { type: String, default: '#18182C' }, // inner bg
    surfaceHover: { type: String, default: '#1B1B2F' }, // hover-ish for tracks
  })
  
  // utils
  function hexToRgb(hex) {
    const c = hex.replace('#', '')
    const full = c.length === 3 ? c.split('').map(x => x + x).join('') : c
    const n = parseInt(full, 16)
    return { r: (n >> 16) & 255, g: (n >> 8) & 255, b: n & 255 }
  }
  function rgba(hex, a) {
    const { r, g, b } = hexToRgb(hex)
    return `rgba(${r}, ${g}, ${b}, ${a})`
  }
  function tint(hex, t = 0.2) {
    const { r, g, b } = hexToRgb(hex)
    const nr = Math.round(r + (255 - r) * t)
    const ng = Math.round(g + (255 - g) * t)
    const nb = Math.round(b + (255 - b) * t)
    return `#${((1 << 24) + (nr << 16) + (ng << 8) + nb).toString(16).slice(1)}`
  }
  function shade(hex, t = 0.2) {
    const { r, g, b } = hexToRgb(hex)
    const nr = Math.round(r * (1 - t))
    const ng = Math.round(g * (1 - t))
    const nb = Math.round(b * (1 - t))
    return `#${((1 << 24) + (nr << 16) + (ng << 8) + nb).toString(16).slice(1)}`
  }
  
  // tracks
  const trackColor = computed(() => `linear-gradient(180deg, ${props.surfaceHover}, ${props.surfaceInner})`)
  const trackGradient = computed(() => `linear-gradient(180deg, ${props.surfaceHover}, ${props.surfaceInner})`)
  
  // prepare painted rows with gradients + shadows
  const painted = computed(() => {
    return (props.series || []).map((s, i) => {
      const base = s.color || props.themeColors[i % props.themeColors.length]
      const gTop = tint(base, 0.25)
      const gBot = shade(base, 0.15)
  
      return {
        ...s,
        value: Math.max(0, Math.min(100, Number(s.value) || 0)),
        color: base,
        // left thin line
        lineGradient: `linear-gradient(90deg, ${gTop}, ${base})`,
        lineShadow: `0 0 8px ${rgba(base, 0.45)}`,
        // pillar fill
        pillarGradient: `linear-gradient(180deg, ${gTop}, ${base}, ${gBot})`,
        pillarShadow: `0 8px 22px ${rgba(base, 0.35)}, 0 2px 6px ${rgba(base, 0.25)}`
      }
    })
  })
  </script>
  
  <style scoped>
  /* crisp corners for tracks/pillars */
  </style>
  