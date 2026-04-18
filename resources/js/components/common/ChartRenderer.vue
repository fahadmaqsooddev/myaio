<template>
  <div :style="{ width: '100%' ,height: height + 'px'}">
    <canvas ref="canvasRef"></canvas>
  </div>
</template>

<script setup>
import { ref, watch, onMounted, onBeforeUnmount } from 'vue'
import {
  Chart,
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  BarElement,
  LineController,
  BarController,
  BubbleController,
  Title,
  Tooltip,
  Legend,
  Filler,
} from 'chart.js'

Chart.register(
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  BarElement,
  LineController,
  BarController,
  BubbleController,
  Title,
  Tooltip,
  Legend,
  Filler
)

const props = defineProps({
  type: { type: String, required: true }, // 'line' or 'bar', 'bubble', etc.
  data: { type: Object, required: true },
  options: { type: Object, default: () => ({}) },
  plugins: { type: Array, default: () => [] }, 
  height: { type: Number, default: 200 }
})

const canvasRef = ref(null)
let chartInstance = null

function renderChart() {
  if (chartInstance) {
    chartInstance.destroy()
    chartInstance = null
  }
  if (canvasRef.value) {
    const ctx = canvasRef.value.getContext('2d') 
    chartInstance = new Chart(ctx, {
      type: props.type,
      data: props.data,
      options: props.options,
      plugins: props.plugins  
    })
  }
}

onMounted(() => {
  renderChart()
})

watch(() => [props.type, props.data, props.options, props.height], () => {
  renderChart()
}, { deep: true })

onBeforeUnmount(() => {
  if (chartInstance) {
    chartInstance.destroy()
    chartInstance = null
  }
})
</script> 