<template>
    <BarChart
        :height="height"
        :datasets="chartData.datasets"
        :labels="chartData.labels"
        :options="chartOptions"
        :plugins="[valueLabelPlugin]"
    />
  </template>
  
  <script setup>
  import { computed } from 'vue'
import BarChart from './BarChart.vue'
  
  const props = defineProps({
    categories: { type: Array, required: true },   // e.g. ['1-3','4-10',...]
    values:     { type: Array, required: true },   // e.g. [1,1,0,0,0,0,0]
    datasetLabel: { type: String, default: 'Position on Google SERP' },
    height: { type: Number, default: 200 },
    barColor: { type: String, default: '#7C3AED' }, // violet
    showZeroLabels: { type: Boolean, default: true },
    minFillValue: { type: Number, default: 0.2 },
    yMax: { type: Number, default: true },
    footer: { type: String, default: '' }
  })
  
  const displayValues = computed(() =>
  props.values.map(v => (v === 0 ? props.minFillValue : v))
)

  /* -------- data -------- */
  const chartData = computed(() => ({
    labels: props.categories,
    datasets: [{
      label: props.datasetLabel,
      data: displayValues.value,
      backgroundColor: props.barColor,
      borderColor: props.barColor,
      borderWidth: 0,
      borderRadius: 0,
      categoryPercentage: 0.4,
      barPercentage: 0.85
    }]
  }))
  
    const maxFromData = computed(() => {
        const m = Math.max(0, ...props.values)
        return props.yMax ?? Math.max(2, Math.ceil(m))
    })
    
  const chartOptions = computed(() => ({
    responsive: true,
    maintainAspectRatio: false,
    interaction: { mode: 'index', intersect: false },
    plugins: {
      hoverBand:{ color: 'rgba(124,58,237,0.12)' },
      legend: { display: false },
      tooltip: {
        backgroundColor: '#0b0b0b', titleColor: '#fff', bodyColor: '#fff',
        callbacks: {
            title: items => items?.[0]?.label ?? '',
            label: ctx => `${props.datasetLabel}  ${props.values[ctx.dataIndex] ?? 0}`
        }
      }
    },
    scales: {
      x: {
        title: { display: true, text: 'Position on google SERP' },
        grid: { display:false},
        ticks: { color: '#6B7280' } // gray-500
      },
      y: {
        beginAtZero: true,
        max: maxFromData.value,
        grid: { display:false},
        ticks: {
            color: '#6B7280',
            stepSize: 1,
            precision: 0,
            callback: v => `${v}`                          // shows 0, 1, 2, ...
        }
      }
    }
  }))
  const valueLabelPlugin = {
  id: 'valueLabels',
  afterDatasetsDraw(chart) {
    const { ctx } = chart
    const meta = chart.getDatasetMeta(0)
    if (!meta?.data) return

    ctx.save()
    ctx.fillStyle = props.barColor
    ctx.font = `600 14px ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial`
    ctx.textAlign = 'center'
    ctx.textBaseline = 'bottom'

    meta.data.forEach((bar, i) => {
      const v = props.values[i] ?? 0
      if (!props.showZeroLabels && v === 0) return
      ctx.fillText(String(v), bar.x, bar.y - 6)
    })

    ctx.restore()
  }
}
  </script>
  