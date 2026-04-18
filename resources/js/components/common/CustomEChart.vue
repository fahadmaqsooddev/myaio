<template>
  <div ref="chartRef" :style="{ width: size + 'px', height: size + 'px' }"></div>
</template>

<script setup>
import { ref, watch, onMounted, onBeforeUnmount } from 'vue'
import * as echarts from 'echarts/core'
import { GaugeChart } from 'echarts/charts'
import { TooltipComponent } from 'echarts/components'
import { CanvasRenderer } from 'echarts/renderers'

echarts.use([GaugeChart, TooltipComponent, CanvasRenderer])

const props = defineProps({
  value: { type: Number, required: true },
  max: { type: Number, default: 100 },
  size: { type: Number, default: 60 },
  color: { type: String, default: '#4ade80' }, // green-400
  backgroundColor: { type: String, default: '#e5e7eb' } // gray-200
})

const chartRef = ref(null)
let chartInstance = null

function renderChart() {
  if (!chartInstance) {
    chartInstance = echarts.init(chartRef.value)
  }
  chartInstance.setOption({
    series: [
      {
        type: 'gauge',
        startAngle: 210,
        endAngle: -30,
        min: 0,
        max: props.max,
        progress: {
          show: true,
          width: 10,
          itemStyle: {
            color: props.color
          }
        },
        axisLine: {
          lineStyle: {
            width: 10,
            color: [[1, props.backgroundColor]]
          }
        },
        pointer: {
          show: false
        },
        splitLine: { show: false },
        axisTick: { show: false },
        axisLabel: { show: false },
        detail: {
          valueAnimation: true,
          fontSize: props.size * 0.45,
          fontWeight: 'bold',
          color: '#222',
          offsetCenter: [0, '10%'],
          formatter: '{value}'
        },
        data: [
          {
            value: props.value
          }
        ]
      }
    ]
  })
}

onMounted(() => {
  renderChart()
})

watch(() => [props.value, props.color, props.max, props.size], () => {
  if (chartInstance) {
    chartInstance.dispose()
    chartInstance = null
  }
  renderChart()
})

onBeforeUnmount(() => {
  if (chartInstance) {
    chartInstance.dispose()
    chartInstance = null
  }
})
</script> 