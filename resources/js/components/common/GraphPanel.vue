<template>
    <div :class="panelClass" :style="panelStyle">
      <div class="flex items-center gap-4 flex-wrap" :class="[!!!graphRadio ? 'justify-end ' : 'justify-between']">  
        <div v-if="graphRadio" class="flex items-center gap-4">
          <label
            v-for="t in graphRadio"
            :key="t?.id"
            class="flex items-center space-x-2 text-sm text-gray-200"
          >
            <input
              type="radio"
              name='graph-type'
              class="form-radio text-purple-600"
              v-model="selectedRadio"
              :value="t?.id"
            />
            <span>{{ t?.name }}</span>
          </label>
        </div>
  
        <div v-if="enablePeriodFilter" class="flex gap-3 items-center">
          <button
            v-for="p in periodOptions"
            :key="p"
            type="button"
            class="pb-1 border-b-4"
            :class="selectedPeriod === p ? 'border-[#c084fc] text-white' : 'border-transparent text-gray-300'"
            @click="selectedPeriod = p"
          >
            {{ p }}
          </button>
        </div>
      </div>

      <TimeSeriesStackedBar
        v-if="currentGraph?.type === chartTypes?.stack_bar"
        class="w-full inline-block mt-4"
        :series="filteredGraph"
        :height="height"
        :options="localOptions"
        :labels="chartLabels"
        :show-legend="showLegend"
        :monthly="monthly"
        :point-field="pointField"
      
      />
      <TimeSeriesLineChart
        v-else-if="currentGraph?.type === chartTypes?.line"
        class="w-full inline-block mt-4"
        :series="filteredGraph"
        :height="height"
        :options="localOptions"
        :labels="chartLabels"
        :point-field="pointField"
        :show-legend="showLegend"
        :span-gaps="props.spanGaps"
      />
      <div v-else class="text-gray-300 text-sm mt-6">No data to display.</div>
    </div>
  </template>
  
<script setup>
import { computed, ref, watch } from 'vue'
import TimeSeriesStackedBar from './TimeSeriesStackedBar.vue'
import TimeSeriesLineChart from './TimeSeriesLineChart.vue'
import { chartTypes, deepMerge } from '../../../utils/helper'

const props = defineProps({
    graphs: { type: [Array, Object], required: true },
    type: { type: String, default: undefined },
    fallbackType: { 
        type: String,
        default: () => chartTypes.line
    },

    enablePeriodFilter: { type: Boolean, default: true },
    //periods: { type: Array, default: () => ['1M','3M','6M','1Y','2Y','5Y'] },
    periods: { type: Array, default: () => [] },
    defaultPeriod: { type: String, default: '' },
    height: { type: Number, default: 360 },
    chartOptions: { type: Object, default: () => ({}) },
    chartLabels:  { type: Array,  default: null },
    compact: { type: Boolean, default: false },
    hideAxisLabels: { type: Boolean, default: false },
    maxWidth: { type: [String, Number], default: null },
    bgColor: { type: String, default: 'bg-[rgb(40,43,47)]' },
    showLegend: { type: Boolean, default: true },
    pointField: { type: String, default: 'data' },
    monthly: { type: Boolean, default: true },
    spanGaps: { type: Boolean, default: true},
})

const looksGrouped = computed(() =>
  Array.isArray(props.graphs) &&
  props.graphs.length > 0 &&
  Array.isArray(props.graphs[0]?.graphs)
)

const looksRecordOnly = computed(() => {
  const first = props.graphs?.[0]
  return first && 'label' in first && Array.isArray(first.data)
})

const looksSingleSeriesObject = computed(() =>
  props.graphs &&
  !Array.isArray(props.graphs) &&
  'label' in props.graphs &&
  Array.isArray(props.graphs.data)
)

const graphsList = computed(() => {
  if (looksGrouped.value) {
    const group =
      (props.type && props.graphs.find(g => g.type === props.type)) ||
      props.graphs[0]
    return group?.graphs ?? []
  }

  if (looksRecordOnly.value) {
    return [{
      id: '__single__',
      type: props.fallbackType,
      name: '',
      record: props.graphs
    }]
  }
   if (looksSingleSeriesObject.value) {
    const s = props.graphs
    return [{
      id: '__single__',
      type: s.type ?? props.fallbackType,
      name: s.name ?? s.label ?? '',
      record: [s] 
    }]
  }
  return props.graphs
})

const graphRadio = computed(() =>
  graphsList.value.length > 1
     ? graphsList.value.map(g => ({ id: g.id, name: g.name || g.id || 'Chart' }))
     : null
)

const selectedRadio = ref(null)
watch(graphsList, (list) => {
  selectedRadio.value = list?.[0]?.id ?? null
}, { immediate: true })

const currentGraph = computed(() => {
  const list = graphsList.value
  if (!list?.length) return null
  if (!graphRadio.value) return list[0]
  return list.find(g => g.id === selectedRadio.value) || list[0]
})

const periodOptions = computed(() => [...(props.periods ?? []), ''])
const selectedPeriod = ref(props.defaultPeriod || '')
watch(() => props.defaultPeriod, (newVal) => {
  if (newVal && periodOptions.value.includes(newVal)) {
    selectedPeriod.value = newVal
  }
}, { immediate: true })

const filteredGraph = ref(currentGraph.value?.record ?? [])
watch([currentGraph, selectedPeriod], ([graph, period]) => {
  if (!graph) { filteredGraph.value = []; return }

  const fmtMonth = d => {
    const m = d.getMonth() + 1
    const mm = m < 10 ? `0${m}` : `${m}`
    return `${d.getFullYear()}-${mm}-01`
  }

  const currentDate = new Date()
  const selectedDate = new Date()

  if (period?.includes('M')) {
    const month = Number(period[0]) || 0
    selectedDate.setMonth(selectedDate.getMonth() - month)
    filteredGraph.value = graph.record.map(s => ({
      ...s,
      data: s.data.filter(p =>
        new Date(p.x) >= selectedDate && new Date(p.x) <= currentDate
      )
    }))
  } else if (period?.includes('Y')) {
    const numyear = Number(period[0]) || 0
    selectedDate.setFullYear(selectedDate.getFullYear() - numyear)
    filteredGraph.value = graph.record.map(s => ({
      ...s,
      data: s.data.filter(p =>
        new Date(p.x).getFullYear() >= selectedDate.getFullYear() &&
        new Date(p.x) <= currentDate
      )
    }))
  } else {
    filteredGraph.value = graph.record
  }

  const startKey = fmtMonth(selectedDate)
  filteredGraph.value = filteredGraph.value.map(s => {
    if (!s.data.find(d => d.x === startKey)) {
      return { ...s, data: [...s.data, { x: startKey, y: 0 }] }
    }
    return s
  })
}, { immediate: true })

const panelClass = computed(() =>
  [props.bgColor, 'rounded-xl', props.compact ? 'p-1' : 'py-6 px-5'].join(' ')
)
const panelStyle = computed(() => {
  if (!props.maxWidth) return null
  const v = typeof props.maxWidth === 'number' ? `${props.maxWidth}px` : props.maxWidth
  return { maxWidth: v, width: '100%' }
})

const localOptions = computed(() => {
  if (!props.hideAxisLabels) return props.chartOptions
  return deepMerge(props.chartOptions, {
    scales: {
      x: { ticks: { display: false }, grid: { display: false }, border: { display: false } },
      y: { ticks: { display: false }, grid: { display: false }, border: { display: false } }
    }
  })
})

</script>
