<template>
    <div class="space-y-3">
      <template v-if="hasBuckets">
        <div
          v-for="(bucket,idx) in buckets" :key="idx"
        >
        <button
         v-for="o in bucket" :key="o.code"
            class="block w-full text-left text-lg hover:bg-gray-100"
          :class="o.code===choice ? 'font-semibold' : ''"
          @click="selectPreset(o)"
        >
        {{ o.label }}
        </button>
        <div class="pt-3 border-t"></div>
        </div>
      </template>
  
      <!-- Custom range -->
      <div v-if="label" class="text-lg font-semibold">{{ label }}</div>
      <div class="flex gap-2">
        <input
          v-model.number="from"
          type="number"
          :min="min"
          :max="max"
          :step="step"
          :placeholder="placeholderFrom"
          class="w-full h-10 rounded-lg bg-gray-50 border px-3"
          @input="choice='custom'"
        />
        <input
          v-model.number="to"
          type="number"
          :min="min"
          :max="max"
          :step="step"
          :placeholder="placeholderTo"
          class="w-full h-10 rounded-lg bg-gray-50 border px-3"
          @input="choice='custom'"
        />
      </div>
  
      <button
        class="w-full h-11 rounded-lg text-white font-semibold transition-colors"
        :class="applyBtnClass"
        @click="apply"
      >
        {{ applyText }}
      </button>
    </div>
  </template>
  
  <script setup>
  import { ref, watch, computed } from 'vue'
  
  const props = defineProps({
    modelValue: { type: [Object, null], default: null },
    buckets: { type: Array, default: () => [] },
  
    /* UI */
    label: { type: String, default: 'Custom range' },
    placeholderFrom: { type: String, default: 'From' },
    placeholderTo:   { type: String, default: 'To' },
    applyText: { type: String, default: 'Apply Filter' },
    applyBtnClass: { type: String, default: 'bg-purple-500 hover:bg-purple-600' },
  
    /* Constraints */
    min:  { type: Number, default: undefined },
    max:  { type: Number, default: undefined },
    step: { type: Number, default: 1 },
  
    /* Behavior */
    swapIfReversed: { type: Boolean, default: true }, // if from > to, swap on apply
    applyOnPreset:  { type: Boolean, default: true }, // clicking a preset applies immediately
  })
  
  const emit = defineEmits(['update:modelValue','applied'])
  
  const hasBuckets = computed(() => Array.isArray(props.buckets) && props.buckets.length > 0)
  
  console.log("props.buckets ",props.buckets);
  
  const choice = ref(null)
  const from   = ref(null)
  const to     = ref(null)          
  
  watch(() => props.modelValue, (v) => {
    if (!v) { choice.value = hasBuckets.value ? null : 'custom'; from.value=null; to.value=null; return }
    if (hasBuckets.value) {
      const preset = props.buckets.find(b => b.from===v.from && b.to===v.to)
      if (preset) { choice.value = preset.code; from.value = preset.from; to.value = preset.to }
      else        { choice.value = 'custom';     from.value = v.from ?? null;    to.value = v.to ?? null }
    } else {
      choice.value = 'custom'
      from.value = v.from ?? null
      to.value = v.to ?? null
    }
  }, { immediate: true, deep: true })
  
  function selectPreset(o){
    choice.value = o.code
    from.value = o.from
    to.value = o.to
    if (props.applyOnPreset) apply()
  }
  
  function fmt(n){ return n==null ? '' : Number(n).toLocaleString() }
  function mkLabel(f,t){
    if (f!=null && t==null) return `${fmt(f)}+`
    if (f!=null && t!=null) return `${fmt(f)} - ${fmt(t)}`
    if (f==null && t!=null) return `≤ ${fmt(t)}`
    return ''
  }
  
  function apply(){
    let f = from.value, t = to.value
  
    // Normalize NaN → null
    if (Number.isNaN(f)) f = null
    if (Number.isNaN(t)) t = null
  
    // Swap if reversed
    if (props.swapIfReversed && f != null && t != null && f > t) [f, t] = [t, f]
  
    const next = (f != null || t != null)
      ? { from: f ?? 0, to: t ?? null, label: mkLabel(f, t) }
      : null
  
    emit('update:modelValue', next)
    emit('applied', next)
  }
  </script>
  