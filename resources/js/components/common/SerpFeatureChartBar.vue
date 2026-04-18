<template>
    <BarChart
    :labels="labels"
    :datasets="datasets"
    :height="height"
    :options="chartOptions"
    />
  </template>
<script setup>
import { computed } from 'vue'
import BarChart from './BarChart.vue'

const props = defineProps({
  items: { type: Array, required: true },
  height: { type: Number, default: 280 },
  barColor: { type: String, default: '#4F67B5' },
  iconSize: { type: Number, default: 22 },   // px
  iconGap:  { type: Number, default: 6 },    // gap from chart area to icons
  iconColor: { type: String, default: '#A8AFB9' }
})
  
  const labels = computed(() => props.items.map(i => i.label))
  const datasets = computed(() => [{
    label: 'Share',
    data: props.items.map(i => {
      const v = Number(i?.value ?? 0), t = Number(i?.total ?? 0)
      return t > 0 ? v / t : 0
    }),
    backgroundColor: props.barColor,
    borderColor: props.barColor,
    borderWidth: 0,
    borderRadius: 3,
    categoryPercentage: 0.7,
    barPercentage: 0.9
  }])
  const chartOptions = computed(() => ({
    responsive: true,
    maintainAspectRatio: false,
    layout: { padding: { bottom: props.iconSize + props.iconGap + 10 } },
    interaction: { mode: 'index', intersect: false, axis: 'x' },
    plugins: {
      legend: { display: false },
      tooltip: {
        backgroundColor: '#0b0b0b', titleColor: '#fff', bodyColor: '#fff', padding: 12,
        callbacks: {
          title: (items) => labels.value[items?.[0]?.dataIndex || 0] ?? '',
          label: (ctx) => {
            const i = ctx.dataIndex
            const pct = Math.round((Number(ctx.raw || 0) * 1000)) / 10
            const v = props.items[i]?.value ?? 0
            return `${labels.value[i]}  ${v}  ${pct}%`
          },
          footer: (items) => {
            const i = items?.[0]?.dataIndex ?? 0
            const total = Number(props.items[i]?.total ?? props.items[i]?.value ?? 0)
            return `Total  ${total}  100%`
          }
        }
      },
      hoverBand: { color: 'rgba(255,255,255,0.12)' } // can be themed from parent if needed
    },
    scales: {

      x: { grid: { display: false }, ticks: { display: false }},
      y: {
        beginAtZero: true, suggestedMax: 0.5,
        ticks: { stepSize: 0.1, color: '#A8AFB9', callback: v => `${Math.round(v * 100)}%` },
        grid: { color: 'rgba(148,163,184,0.15)', borderDash: [3,4] }
      }
    }
  }))
  
// comment svg as label config
// const iconImages = []
// watchEffect(() => {
//   iconImages.length = 0
//   for (const it of props.items) {
//     const img = new Image()
//     img.crossOrigin = 'anonymous'
//     if (it.svg) {
//       let raw = it.svg.trim()
//       if (raw.startsWith('<svg')) {
//         raw = raw.replace(
//           /<svg([^>]*?)>/,
//           (m, attrs) =>
//             `<svg${attrs} style="color:${props.iconColor};" >`
//         )
//       }
//       img.src = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(raw)
//     }
//     img.onerror = () => console.warn('Icon failed to load', it.label)

//     iconImages.push(img)
//   }
// })


  // comment svg as label config
  // const svgTicksPlugin = {
  //     id: 'svgTicks',
  //     _cache: new Map(),

  //     afterDraw(chart) {
  //         const { ctx, chartArea, scales, data, options } = chart
  //         const x = scales.x
  //         if (!x) return

  //         const N = data?.labels?.length ?? 0
  //         const sizePad = (chart.options.layout?.padding?.bottom || 0) - 4 - props.iconGap
  //         const iconSize = Math.min(props.iconSize, Math.max(8, sizePad))
  //         const y = chartArea.bottom + props.iconGap

  //         const color = options?.plugins?.svgTicks?.color ?? props.iconColor

  //         ctx.save()
  //         for (let i = 0; i < N; i++) {
  //         const img = iconImages[i]
  //         if (!img) continue
  //         if (!img.complete) { img.onload = () => chart.draw(); continue }

  //         // ---- tint the image using an offscreen canvas (cached) ----
  //         const key = `${img.src}@${iconSize}@${color}`
  //         let tinted = svgTicksPlugin._cache.get(key)

  //         if (!tinted) {
  //             const off = document.createElement('canvas')
  //             off.width = iconSize
  //             off.height = iconSize
  //             const octx = off.getContext('2d')
  //             // draw the original
  //             octx.clearRect(0, 0, iconSize, iconSize)
  //             octx.drawImage(img, 0, 0, iconSize, iconSize)
  //             // keep only the alpha shape and fill with color
  //             octx.globalCompositeOperation = 'source-in'
  //             octx.fillStyle = color
  //             octx.fillRect(0, 0, iconSize, iconSize)

  //             tinted = off
  //             svgTicksPlugin._cache.set(key, tinted)
  //         }

  //         const cx = x.getPixelForValue(i)
  //         ctx.drawImage(tinted, cx - iconSize / 2, y, iconSize, iconSize)
  //         }
  //         ctx.restore()
  //     }
  // }
  </script>
  