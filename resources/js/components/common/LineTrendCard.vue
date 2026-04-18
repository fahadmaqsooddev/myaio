<template>
    <div 
        :class="['rounded-xl p-6 bg-surface-base text-white', containerClass]"
        :style="{ width: normWidth }"
    >
      <div class="mb-4 flex items-center justify-between">
        <h2 class="text-lg font-semibold">{{ title }}</h2>
        <slot name="actions" />
      </div>
  
      <ChartRenderer
        type="line"
        :height="height"
        :data="{ labels, datasets: builtDatasets }"
        :options="mergedOptions"
        :plugins="[hoverLinePlugin, glowLinePlugin, ...(extPlugins || [])]" 
      />
    </div>
  </template>
  
  <script setup>
  import { ref, onMounted, onBeforeUnmount, computed } from 'vue'
  import ChartRenderer from './ChartRenderer.vue'
  
  const BP = { md: 768, lg: 1024 }
  
  /** props */
  const props = defineProps({
    title: { type: String, default: 'Performance' },
    labels: { type: Array, required: true },

    series: { type: Array, required: true },
    height: { type: Number, default: 320 },
    showLegend: { type: Boolean, default: false },
    options: { type: Object, default: () => ({}) },
    plugins: { type: Array, default: () => [] },
    containerClass: { type: String, default: '' },
    width: { type: [Number, String, Object], default: '100%' },
  })

const vw = ref(typeof window !== 'undefined' ? window.innerWidth : BP.lg)
const onResize = () => (vw.value = window.innerWidth)

onMounted(() => window.addEventListener('resize', onResize))
onBeforeUnmount(() => window.removeEventListener('resize', onResize))

const normWidth = computed(() => {
  const w = props.width
  if (w && typeof w === 'object') {
    let chosen = w.sm ?? '100%'
    if (vw.value >= BP.md) chosen = w.md ?? chosen
    if (vw.value >= BP.lg) chosen = w.lg ?? chosen
    return typeof chosen === 'number' ? `${chosen}px` : String(chosen)
  }
  return typeof w === 'number' ? `${w}px` : String(w)
})

function formatAbbr(n) {
  const v = Number(n) || 0
  const abs = Math.abs(v)
  if (abs >= 1e9) return `${(v/1e9).toFixed(1)}b`
  if (abs >= 1e6) return `${(v/1e6).toFixed(1)}m`
  if (abs >= 1e3) return `${(v/1e3).toFixed(1)}k`
  return `${v}`
}

  /** helpers */
  function hexToRgb(hex) {
    const c = hex.replace('#','')
    const full = c.length === 3 ? c.split('').map(x => x+x).join('') : c
    const n = parseInt(full, 16)
    return { r: (n>>16)&255, g: (n>>8)&255, b: n&255 }
  }
  function rgba(hex, a) {
    const { r,g,b } = hexToRgb(hex)
    return `rgba(${r},${g},${b},${a})`
  }
  
  /** Build datasets with gradient fill + glow + ring points */
  const builtDatasets = computed(() =>
    (props.series || []).map(s => ({
      label: s.label,
      data: s.data,
      borderColor: s.color,
      backgroundColor: (ctx) => {
        const { chartArea, ctx: c } = ctx.chart
        if (!chartArea) return rgba(s.color, 0.15)
        const g = c.createLinearGradient(0, chartArea.top, 0, chartArea.bottom)
        g.addColorStop(0, rgba(s.color, 0.25))
        g.addColorStop(0.6, rgba(s.color, 0.12))
        g.addColorStop(1, rgba(s.color, 0.03))
        return g
      },
      borderWidth: 3,
      tension: 0.35,
      fill: 'origin',          // area under line
      pointRadius: 0,          // default hidden
      pointHoverRadius: 7,     // visible on hover
      pointBackgroundColor: s.color,
      pointBorderWidth: 4,
      pointBorderColor: '#0E1022', // dark ring look
      segment: {
        borderJoinStyle: 'round',
        borderCapStyle: 'round'
      },
      // custom key read by glowLinePlugin
      glow: { color: s.color, blur: 18, alpha: 0.6 }
    }))
  )
  const baseOptions = computed(() => ({
  responsive: true,
  maintainAspectRatio: false,
  interaction: { mode: 'index', intersect: false },
  plugins: {
    legend: {
      display: props.showLegend,
      labels: { color: '#E5E7EB', usePointStyle: true, pointStyle: 'circle', boxWidth: 8 }
    },
    tooltip: {
      backgroundColor: '#4B5563',
      titleColor: '#FFFFFF',
      bodyColor: '#F3F4F6',
      borderColor: 'rgba(255,255,255,0.08)',
      borderWidth: 1,
      padding: 12,
      displayColors: false,
      callbacks: {
        title: (items) => items?.[0]?.label ?? '',
        label: (ctx) => {
          const label = ctx.dataset?.label ?? ''
          const raw = ctx.raw ?? ctx.parsed?.y
          return `${label}: ${formatAbbr(raw)}`
        }
      }
    }
  },
  scales: {
    x: {
      grid:   { display: false, drawBorder: false },
      border: { display: false },
      ticks:  { color: '#CBD5E1', maxRotation: 0, autoSkip: true, maxTicksLimit: 12 },
    },
    y: {
      grid:   { color: 'rgba(148,163,184,0.12)', drawBorder: false,borderDash: [6, 6], borderDashOffset: 0, lineWidth: 1 },
      border: { display: false },
      ticks:  {
        color: '#CBD5E1',
        callback: (v) => formatAbbr(v)
      }
    }
  }
}))
  
  /** Merge user options */
  const mergedOptions = computed(() => ({
    ...baseOptions.value,
    ...props.options,
    plugins: { ...(baseOptions.value.plugins||{}), ...(props.options?.plugins||{}) },
    scales:  { ...(baseOptions.value.scales ||{}), ...(props.options?.scales ||{}) },
  }))


  /** Dashed hover vertical line (like your example) */
  const hoverLinePlugin = {
    id: 'hoverLine',
    afterDatasetsDraw(chart) {
      const { ctx, tooltip, chartArea: { top, bottom } } = chart
      const active = tooltip?.getActiveElements?.()
      if (!active?.length) return
      const x = active[0].element.x
      ctx.save()
      ctx.setLineDash([6,6])
      ctx.strokeStyle = 'rgba(255,255,255,0.35)'
      ctx.beginPath(); ctx.moveTo(x, top); ctx.lineTo(x, bottom); ctx.stroke()
      ctx.restore()
    }
  }
  
  /** Soft glow under each line stroke */
  const glowLinePlugin = {
    id: 'glowLine',
    beforeDatasetDraw(chart, args) {
      const { ctx } = chart
      const ds = chart.data.datasets[args.index]
      const glow = ds.glow
      if (!glow) return
      ctx.save()
      ctx.shadowColor = rgba(glow.color || ds.borderColor, glow.alpha ?? 0.6)
      ctx.shadowBlur = glow.blur ?? 18
      ctx.shadowOffsetY = 0
    },
    afterDatasetDraw(chart) { chart.ctx.restore() }
  }
  
  /** expose simple bindings */
  const labels = computed(() => props.labels)
  const extPlugins = computed(() => props.plugins) 
  const height  = computed(() => props.height)
  </script>
  