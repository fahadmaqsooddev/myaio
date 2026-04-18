<template>
  <div class="relative inline-block" ref="rootRef">
    <button
      type="button"
      class="relative h-10 pl-9 rounded-md border-1 pr-8 border-gray-300 text-sm font-medium text-gray-100 focus:outline-none"
      :class="[props.selectorStyle ]"
      @click="toggle"
    >
      <!-- calendar icon -->
      <svg class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4" viewBox="0 0 448 512" aria-hidden="true">
        <path fill="currentColor"
          d="M152 24c0-13.3-10.7-24-24-24s-24 10.7-24 24V64H64C28.7 64 0 92.7 0 128v320c0 35.3 28.7 64 64 64h320c35.3 0 64-28.7 64-64V128c0-35.3-28.7-64-64-64h-40V24c0-13.3-10.7-24-24-24s-24 10.7-24 24V64H152V24zM48 192h352v256c0 8.8-7.2 16-16 16H64c-8.8 0-16-7.2-16-16V192z"/>
      </svg>

      <div v-if="modelValue" class="inline-flex gap-1">
        <span>{{ formatMonth(modelValue) }}</span>
      </div>

      <!-- caret when empty -->
      <svg class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 h-4 w-4"
           viewBox="0 0 320 512" aria-hidden="true">
        <path fill="currentColor" d="M31.3 192l128 128 128-128H31.3z"/>
      </svg>
    </button>

    <!-- panel -->
    <div
      v-if="open"
      class="absolute z-20 mt-2 w-64 max-h-64 overflow-auto rounded-xl bg-white shadow-xl ring-1 ring-black/5 p-2"
      :class="props.optionsStyle"
      @click.stop
    >
      <button
        v-for="opt in months"
        :key="opt.date.toISOString()"
        type="button"
        class="w-full text-left px-3 py-2 rounded hover:bg-gray-100"
        :class="isSameMonth(opt.date, modelValue) ? 'font-semibold' : ''"
        @click="select(opt.date)"
      >
        {{ opt.label }}
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'

const props = defineProps({
  modelValue: { type: Date, default: null },
  startYear:  { type: Number, default: 2012 },
  endDate:    { type: Date,   default: () => new Date() },
  autopickCurrent: { type: Boolean, default: true },
  selectorStyle: { type: String, default: '' },
  optionsStyle:  { type: String, default: '' },
})

const emit = defineEmits(['update:modelValue', 'change'])

const rootRef = ref(null)
const open = ref(false)

const monthNames = [
  'January','February','March','April','May','June',
  'July','August','September','October','November','December'
]
function formatMonth(d) {
  if (!d) return ''
  return `${monthNames[d.getMonth()]} ${d.getFullYear()}`
}

function toMonthStart(d) {
  return new Date(d.getFullYear(), d.getMonth(), 1)
}

function isSameMonth(a, b) {
  if (!a || !b) return false
  return a.getFullYear() === b.getFullYear() && a.getMonth() === b.getMonth()
}

const months = computed(() => {
  const list = []
  const startY = props.startYear
  const startM = 0
  const end = props.endDate

  for (let year = end.getFullYear(); year >= startY; year--) {
    const mStart = (year === startY) ? startM : 0
    const mEnd   = (year === end.getFullYear()) ? end.getMonth() : 11
    for (let m = mEnd; m >= mStart; m--) {
      const date = new Date(year, m, 1) // month start
      list.push({ date, label: `${monthNames[m]} ${year}` })
    }
  }
  return list
})

function toggle(){ open.value = !open.value }

function select(date) {
  const monthStart = toMonthStart(date)
  emit('update:modelValue', monthStart)
  emit('change', monthStart)
  open.value = false
}

function handleDocClick(e){
  if (rootRef.value && !rootRef.value.contains(e.target)) open.value = false
}

onMounted(() => {
  document.addEventListener('click', handleDocClick)

  // Auto-pick the latest month if requested and empty
  if (!props.modelValue && props.autopickCurrent && months.value.length) {
    const latest = months.value[0].date
    emit('update:modelValue', latest)
    emit('change', latest)
  }
})

onBeforeUnmount(() => {
  document.removeEventListener('click', handleDocClick)
})

</script>
