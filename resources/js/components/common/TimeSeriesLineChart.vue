<script setup>
import { computed } from 'vue'
import LineChart from './LineChart.vue'
import { deepMerge } from '../../../utils/helper'
const props = defineProps({
  series: { type: Array, required: true },
  height: { type: Number, default: 280 },
  labels: { type: Array, default: null },
  showLegend: { type: Boolean, default: true },
  pointField: { type: String, default: 'data' } ,
  options: { type: Object, default: () => ({}) },
  spanGaps: { type: Boolean, default: true},
})
// monthly vs daily label helpers
const toLabelMonthly = (x) => {
  const d = new Date(x)
  return isNaN(d) ? String(x)
    : d.toLocaleDateString(undefined, { month: 'short', year: 'numeric' })
}
const toLabelDaily = (x) => {
  const d = new Date(x)
  return isNaN(d) ? String(x)
    : d.toLocaleDateString(undefined, { day: '2-digit', month: 'short', year: 'numeric' })
}

// detect if any month has >1 point (across all series)
function hasMultiplePerMonth(series, pointField) {
  const seen = new Map() // 'YYYY-MM' -> count
  for (const s of series) {
    const pts = Array.isArray(s[pointField]) ? s[pointField] : []
    for (const p of pts) {
      const d = new Date(p.x); if (isNaN(+d)) continue
      const ym = `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}`
      seen.set(ym, (seen.get(ym) || 0) + 1)
      if (seen.get(ym) > 1) return true
    }
  }
  return false
}
const useMonthly = computed(() => !hasMultiplePerMonth(props.series, props.pointField))

// build x-axis labels from all series
const xLabels = computed(() => {
  if (props.labels?.length) return props.labels
  const set = new Set()
  for (const s of props.series) {
    const pts = Array.isArray(s[props.pointField]) ? s[props.pointField] : []
    for (const p of pts) set.add(+new Date(p.x))
  }
  return Array.from(set)
    .sort((a, b) => a - b)
    .map(ts => (useMonthly.value ? toLabelMonthly(ts) : toLabelDaily(ts)))
})

// datasets
const datasets = computed(() =>
  props.series.map((s) => {
    const pts = Array.isArray(s[props.pointField]) ? s[props.pointField] : []
    const map = new Map(
      pts.map(p => [
        useMonthly.value ? toLabelMonthly(p.x) : toLabelDaily(p.x),
        p.y
      ])
    )
    const color = s.color || '#60a5fa'

    const seriesData = xLabels.value.map(l => (map.has(l) ? map.get(l) : null))
    if (seriesData.length) {
      if (seriesData[0] == null) seriesData[0] = 0      // fill start if missing
      if (seriesData[seriesData.length - 1] == null)    // fill end if missing
        seriesData[seriesData.length - 1] = 0
    }

    return {
      label: s.label,
      data: seriesData,
      borderColor: color,
      backgroundColor: color,
      pointRadius: 0,
      pointHoverRadius: 3,
      tension: 0.35,
      fill: !!s.fill,
      yAxisID: s.yAxisID || 'y',
      spanGaps: props.spanGaps
    }
  })
)

const baseOptions = computed(() => ({
    responsive: true,
    maintainAspectRatio: false,
    interaction: { mode: 'index', intersect: false },
    plugins: {
      legend: { display: props.showLegend && props.series.length>1, labels: { color: '#E5E7EB', usePointStyle: true, pointStyle: 'circle', boxWidth: 8 } },
      tooltip: {
        backgroundColor: '#0b0b0b', titleColor: '#fff', bodyColor: '#fff', padding: 12,
        callbacks: {
          title: (items) => items[0]?.label ?? '',
          label: (ctx) => `${ctx.dataset.label}: ${ctx.formattedValue}`
        }
      }
    },
    scales: {
      x: { grid: { display:false}, ticks: { color: '#CBD5E1', maxRotation: 0, autoSkip: true, maxTicksLimit: 12 } },
      y: { beginAtZero: true, position: 'right', grid: { color: 'rgba(148,163,184,0.12)', drawBorder: false }, ticks: { color: '#CBD5E1' } },
    }
  }))
  const chartOptions = computed(() => deepMerge(baseOptions.value, props.options))
</script>

<template>
   <LineChart
    :labels="xLabels"
    :datasets="datasets"
    :height="height"
    :options="chartOptions"
  />
</template>
