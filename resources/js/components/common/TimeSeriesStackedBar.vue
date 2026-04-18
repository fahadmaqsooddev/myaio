<template>
    <BarChart
    :labels="xLabels"
    :datasets="datasets"
    :height="height"
    :options="chartOptions"
    :plugins="[hoverBandPlugin]"
  />
  </template>
  
<script setup>
import { computed } from 'vue'
import BarChart from './BarChart.vue'
import { deepMerge } from '../../../utils/helper'
  
  const props = defineProps({
    series: { type: Array, required: true },
    height: { type: Number, default: 280 },
    labels: { type: Array, default: null },   // optional precomputed labels
    showLegend: { type: Boolean, default: true },
    pointField: { type: String, default: 'data' },
    monthly: { type: Boolean, default: true },
    options: { type: Object, default: () => ({}) }
  })
  
  const toLabelMonthly = (x) => {
  const d = new Date(x)
    return isNaN(d) ? String(x)
      : d.toLocaleDateString(undefined, { month: 'short', year: 'numeric' })
  }
const toLabelDaily = (x) => {
  const d = new Date(x)
  return isNaN(d) ? String(x)
    : d.toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' })
}

function hasMultiplePerMonth(series, pointField) {
  const seen = new Map() // 'YYYY-MM' -> Set(days)
  for (const s of series) {
    for (const p of (s?.[pointField] || [])) {
      const d = new Date(p.x); if (isNaN(+d)) continue
      const ym = `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}`
      const day = d.getDate()
      if (!seen.has(ym)) seen.set(ym, new Set())
      const set = seen.get(ym); set.add(day)
      if (set.size > 1) return true
    }
  }
  return false
}

  const useMonthly = computed(() => props.monthly && !hasMultiplePerMonth(props.series, props.pointField))

  const toLabel = (x) => {
    const d = new Date(x)
    return isNaN(d)
      ? String(x)
      : d.toLocaleDateString(undefined, { month: 'short', year: 'numeric' }) // e.g., "Mar 2017"
  }
  
  function buildMonthlyLabels(series, pointField) {
    let min = Infinity, max = -Infinity
    for (const s of series) {
      const pts = s?.[pointField] || []
      for (const p of pts) {
        const t = +new Date(p.x)
        if (!isNaN(t)) { if (t < min) min = t; if (t > max) max = t }
      }
    }
    if (!isFinite(min) || !isFinite(max)) return []
    const start = new Date(min); start.setDate(1)
    const end   = new Date(max); end.setDate(1)
    const out = []
    const d = new Date(start)
    while (d <= end) { out.push(toLabel(d)); d.setMonth(d.getMonth() + 1) }
    return out
  }
  
  const xLabels = computed(() => {
    if (props.labels?.length) return props.labels
    if (!useMonthly.value) {
      const set = new Set()
      for (const s of props.series) for (const p of (s?.[props.pointField] || [])) 
        set.add(+new Date(p.x))
      return Array.from(set).sort((a,b)=>a-b).map(ts => toLabelDaily(ts))
    }
    return buildMonthlyLabels(props.series, props.pointField)
  })
  
  const datasets = computed(() =>
    props.series.map((s) => {
      const pts = s?.[props.pointField] || []
      const map = new Map(pts.map(p => [useMonthly.value ? toLabelMonthly(p.x) : toLabelDaily(p.x), p.y]))
      const color = s.color || '#60a5fa'
      return {
        label: s.label,
        data: xLabels.value.map(l => map.get(l) ?? 0),
        backgroundColor: color,
        borderColor: color,
        borderWidth: 0,
        barPercentage: 0.9,
        categoryPercentage: 0.8,
        borderRadius: 3,
        stack: s.stack || 'stack',
        hidden: !!s.hidden
      }
    })
  )
  
  const baseOptions = computed(() => ({
    responsive: true,
    maintainAspectRatio: false,
    interaction: { mode: 'index', intersect: false, axis: 'x' },
    plugins: {
        legend: {
            display: props.showLegend && props.series.length>1,
            labels: { color: '#E5E7EB', usePointStyle: true, pointStyle: 'circle', boxWidth: 8 }
        },
        tooltip: {
            backgroundColor: '#0b0b0b',
            titleColor: '#fff',
            bodyColor: '#fff',
            padding: 12,
            callbacks: {
              title: (items) => items?.[0]?.label ?? '',
              label: (ctx) => {
                  const meta = ctx.chart.getDatasetMeta(ctx.datasetIndex)
                  const v = Number(ctx.raw ?? 0)
                  if (meta.hidden || v <= 0) return null
                  return `${ctx.dataset.label}: ${v}`
              },
              footer: (items) => {
                  const i = items?.[0]?.dataIndex ?? 0
                  const chart = items?.[0]?.chart
                  if (!chart) return ''
                  let total = 0
                  chart.data.datasets.forEach((ds, idx) => {
                  const meta = chart.getDatasetMeta(idx)
                  if (meta.hidden) return
                  const v = Number(ds.data[i] ?? 0)
                  if (v > 0) total += v
                  })
                  return `Total : ${total}`
              }
            }
        }
    },
    scales: {
        x: { stacked: true, grid: { display:false }, ticks: { color: '#CBD5E1', maxRotation: 0 } },
        y: { stacked: true, grid: { color: 'rgba(148,163,184,0.12)' }, ticks: { color: '#CBD5E1' }, beginAtZero: true }
    }
}))

const hoverBandPlugin = {
  id: 'hoverBand',
  beforeDatasetsDraw(chart, _args, opts) {
    const { ctx, tooltip, chartArea, scales } = chart
    const x = scales.x
    const active = tooltip?.getActiveElements?.()
    if (!active?.length || !x) return

    const dataIndex = active[0].index // category index (month)
    // exact category edges, independent of tick auto-skip
    const left  = x.getPixelForValue(dataIndex - 0.5)
    const right = x.getPixelForValue(dataIndex + 0.5)

    // clamp to chart area
    const L = Math.max(chartArea.left, left)
    const R = Math.min(chartArea.right, right)

    ctx.save()
    ctx.fillStyle = (opts && opts.color) || 'rgba(255,255,255,0.08)'
    ctx.fillRect(L, chartArea.top, Math.max(0, R - L), chartArea.bottom - chartArea.top)
    ctx.restore()
  }
}
const chartOptions = computed(() => deepMerge(baseOptions.value, props.options))
</script>
  