<template>
    <div class="space-y-3">
      <label
        v-for="opt in options"
        :key="opt.value"
        class="flex items-center gap-3 text-lg"
      >
        <!-- Radio for single-select, Checkbox for multi-select -->
        <input
          v-if="!multiple"
          type="radio"
          class="h-5 w-5 text-purple-600"
          :value="opt.value"
          v-model="draftSingle"
        />
        <input
          v-else
          type="checkbox"
          class="h-5 w-5 text-purple-600"
          :value="opt.value"
          v-model="draft"
        />
        <span>{{ opt.label }}</span>
      </label>
  
      <button
        class="w-full h-12 rounded-lg bg-purple-500 text-white font-semibold"
        @click="apply"
      >
        Apply Filter
      </button>
    </div>
  </template>
  
  <script setup>
  import { ref, computed, watch } from 'vue'
  
  const props = defineProps({
    modelValue: { type: Array, default: () => [] },
    options: { type: Array, required: true },
    multiple: { type: Boolean, default: true },
  })
  
  const emit = defineEmits(['update:modelValue','applied'])
  
  const draft = ref([])
  
  watch(() => props.modelValue, (v) => {
    draft.value = Array.isArray(v) ? [...v] : []
  }, { immediate: true, deep: true })
  
  const draftSingle = computed({
    get: () => draft.value[0] ?? null,
    set: (val) => { draft.value = val ? [val] : [] }
  })
  
  function apply(){
    emit('update:modelValue', [...draft.value])
    emit('applied')
  }
  </script>
  