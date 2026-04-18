<script setup>
import { ref, watch, nextTick, computed } from 'vue'

const props = defineProps({
  modelValue: { type: String, default: '' },
  placeholder: { type: String, default: 'Type a keyword, press Enter or comma…' },
  maxItems: { type: Number, default: 200 },
  disabled: { type: Boolean, default: false },
  bgClass: { type: String, default: 'bg-gray-800' },
  color:     { type: String, default: '' },
})
const emit = defineEmits(['update:modelValue', 'exceeded'])

const containerRef = ref(null)
const lines = ref(['']) // UI rows
const count = computed(() => lines.value.filter(s => s.trim()).length)

function syncIn(val) {
  const arr = (val || '').split(/\r?\n/).map(s => s.trim()).filter(Boolean)
  lines.value = arr.length ? arr : ['']
}
watch(() => props.modelValue, (v) => syncIn(v), { immediate: true })

function syncOut() {
    const items = lines.value.slice()
    const normalized = items.map(s => s.trim()).filter(Boolean)

    if (props.maxItems && normalized.length > props.maxItems) {
      emit('exceeded', { max: props.maxItems, count: normalized.length })
      lines.value = items.slice(0, props.maxItems)
    }

    emit('update:modelValue', normalized.join('\n'))
}

async function focusInput(idx) {
  await nextTick()
  const inputs = containerRef.value?.querySelectorAll('input')
  const el = inputs?.[idx]
  if (el) {
    const v = el.value || ''
    el.focus()
    el.setSelectionRange(v.length, v.length)
  }
}

const onInput = async (e, idx) => {
  const value = e.target.value

  // Paste: split by comma/newline/tab
  if (e.inputType === 'insertFromPaste') {
    const pasted = value.split(/,|\n|\t/).map(v => v.trim()).filter(Boolean)
    if (pasted.length) {
      lines.value.splice(idx, 1, ...pasted, '')
      syncOut()
      await focusInput(idx + pasted.length)
      return
    }
  }

  // Comma typed: split and go next
  if (value.includes(',')) {
    const parts = value.split(',').map(p => p.trim())
    lines.value[idx] = parts.shift() ?? ''
    if (parts.length) lines.value.splice(idx + 1, 0, ...parts, '')
    syncOut()
    await focusInput(idx + 1)
    return
  }

  // Regular typing
  lines.value[idx] = value
  while (lines.value.length > 1 && lines.value.at(-1) === '') lines.value.pop()
  syncOut()
}

const onKeydown = async (e, idx) => {
  // Enter to add next row
  if (e.key === 'Enter' && !e.shiftKey) {
    e.preventDefault()
    lines.value.splice(idx + 1, 0, '')
    syncOut()
    await focusInput(idx + 1)
  }

  // Backspace on empty row: merge up
  if (e.key === 'Backspace' && lines.value[idx] === '' && idx > 0) {
    e.preventDefault()
    lines.value[idx] = lines.value[idx].replace(/,$/, '')
    lines.value.splice(idx, 1)
    syncOut()
    await focusInput(idx - 1)
  }

  // Comma to next row (same as onInput split)
  if (e.key === ',') {
    e.preventDefault()
    lines.value[idx] = lines.value[idx].replace(/,$/, '').trim()
    lines.value.splice(idx + 1, 0, '')
    syncOut()
    await focusInput(idx + 1)
  }
}

const bgClassFinal = computed(() =>
  (props.bgClass && props.bgClass.trim()) ? props.bgClass : 'bg-gray-800'
)
</script>

<template>
  <div ref="containerRef" :class="[bgClassFinal, 'rounded-lg border border-purple-500 px-2 py-2']">
    <div v-for="(line, idx) in lines" :key="idx" class="flex items-center mb-1">
      <span class="text-gray-400 mr-2">{{ idx + 1 }}.</span>
      <input
        :disabled="disabled"
        type="text"
        :value="line"
        @input="e => onInput(e, idx)"
        @keydown="e => onKeydown(e, idx)"
        :style="color ? { 'color': color + '!important'} : null"
        class="flex-1 bg-transparent w-full text-white text-medium font-weight-600 border-none outline-none focus:ring-0 px-1 py-1"
        :placeholder="idx === 0 ? placeholder : ''"
        autocomplete="off"
      />
    </div>
    <div class="text-xs text-gray-400 mt-1">{{ count }} keyword{{ count === 1 ? '' : 's' }}</div>
  </div>
</template>
