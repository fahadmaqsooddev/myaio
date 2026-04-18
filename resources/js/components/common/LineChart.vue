<template>
    <ChartRenderer
      type="line"
      :height="height"
      :data="{ labels, datasets }"
      :options="mergedOptions"
      :plugins="[hoverLinePlugin]"
    />
  </template>
  
  <script setup>
  import { computed } from 'vue'
  import ChartRenderer from './ChartRenderer.vue'
  
  const props = defineProps({
    labels:   { type: Array,  required: true },
    datasets: { type: Array,  required: true },
    height:   { type: Number, default: 280 },
    showLegend: { type: Boolean, default: true },
    options:  { type: Object, default: () => ({}) },
    plugins:  { type: Array,  default: () => [] }
  })
  
  const baseOptions = computed(() => ({
    responsive: true,
    maintainAspectRatio: false,
    interaction: { mode: 'index', intersect: false },
    plugins: {
      legend: { display: props.showLegend, labels: { color: '#E5E7EB', usePointStyle: true, pointStyle: 'circle', boxWidth: 8 } },
      tooltip: {
        backgroundColor: '#0b0b0b', titleColor: '#fff', bodyColor: '#fff', padding: 12,
        callbacks: {
          title: (items) => items[0]?.label ?? '',
          label: (ctx) => `${ctx.dataset.label}: ${ctx.formattedValue}`
        }
      }
    },
    scales: {
      x: { grid: { display:false }, ticks: { color: '#CBD5E1', maxRotation: 0, autoSkip: true, maxTicksLimit: 12 } },
      y: { position: 'right', grid: { color: 'rgba(148,163,184,0.12)', drawBorder: false }, ticks: { color: '#CBD5E1' } }
    }
  }))
  
  // merge user options with sensible defaults
  const mergedOptions = computed(() => ({
    ...baseOptions.value,
    ...props.options,
    plugins: { ...(baseOptions.value.plugins || {}), ...(props.options?.plugins || {}) },
    scales:  { ...(baseOptions.value.scales  || {}), ...(props.options?.scales  || {}) }
  }))
  
  const hoverLinePlugin = {
    id: 'hoverLine',
    afterDatasetsDraw(chart) {
      const { ctx, tooltip, chartArea: { top, bottom } } = chart
      const active = tooltip?.getActiveElements?.()
      if (!active?.length) return
      const x = active[0].element.x
      ctx.save()
      ctx.setLineDash([6,6])
      ctx.strokeStyle = 'rgba(255,255,255,0.4)'
      ctx.beginPath(); ctx.moveTo(x, top); ctx.lineTo(x, bottom); ctx.stroke()
      ctx.restore()
    }
  }

  // expose props directly in template
  const labels   = computed(() => props.labels)
  const datasets = computed(() => props.datasets)
  const plugins  = computed(() => props.plugins)
  const height   = computed(() => props.height)
  </script>
   