
  
<script setup>
import { computed } from 'vue'
import ChartRenderer from './ChartRenderer.vue'
  
  const props = defineProps({
    labels:   { type: Array,  required: true },
    datasets: { type: Array,  required: true },         // Chart.js datasets[]
    height:   { type: Number, default: 280 },
    showLegend: { type: Boolean, default: true },
    options:  { type: Object, default: () => ({}) },    // extra/override options
    plugins:  { type: Array,  default: () => [] }       // any extra plugins
  })
  
  const baseOptions = computed(() => ({
    responsive: true,
    maintainAspectRatio: false,
    interaction: { mode: 'index', intersect: false, axis: 'x' },
    plugins: {
      legend: {
        display: props.showLegend,
        labels: { color: '#E5E7EB', usePointStyle: true, pointStyle: 'circle', boxWidth: 8 }
      },
      tooltip: {
        backgroundColor: '#0b0b0b',
        titleColor: '#fff',
        bodyColor: '#fff',
        padding: 12,
        callbacks: {
          title: (items) => items?.[0]?.label ?? '',
          // Hide 0 rows but preserve the title/date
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
      },
      // you can theme the band here from parent with options.plugins.hoverBand.color
      hoverBand: { color: 'rgba(255,255,255,0.08)' }
    },
    scales: {
      x: { stacked: true, grid: { display:false}, ticks: { color: '#CBD5E1', maxRotation: 0 } },
      y: { stacked: true, grid: { color: 'rgba(148,163,184,0.12)' }, ticks: { color: '#CBD5E1' }, beginAtZero: true }
    }
  }))
  
  const mergedOptions = computed(() => ({
    ...baseOptions.value,
    ...props.options,
    plugins: { ...(baseOptions.value.plugins || {}), ...(props.options?.plugins || {}) },
    scales:  { ...(baseOptions.value.scales  || {}), ...(props.options?.scales  || {}) }
  }))
  
  const hoverBandPlugin = {
  id: 'hoverBand',
  beforeDatasetsDraw(chart) {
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
    
    const color = chart?.options?.plugins?.hoverBand?.color ?? 'rgba(255,255,255,0.08)'
    ctx.save()
    ctx.fillStyle = color
    ctx.fillRect(L, chartArea.top, Math.max(0, R - L), chartArea.bottom - chartArea.top)
    ctx.restore()
  }
}

  const labels = computed(() => props.labels)
  const datasets = computed(() => props.datasets)
  const extraPlugins = computed(() => props.plugins)
  const height = computed(() => props.height)

  </script>
  

  <template>
    <ChartRenderer
      type="bar"
      :height="height"
      :data="{ labels, datasets }"
      :options="mergedOptions"
      :plugins="[hoverBandPlugin, ...extraPlugins]"
    />
  </template>