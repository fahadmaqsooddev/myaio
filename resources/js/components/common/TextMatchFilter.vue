<template>
    <div class="space-y-4">
      <div v-for="opt in options" :key="opt.value" class="space-y-2">
        <label class="flex items-center gap-3 text-lg font-semibold">
          <input
            type="radio"
            class="h-4 w-4"
            :class="accentRadioClass"
            :value="opt.value"
            v-model="mode"
          />
          <span>{{ opt.label }}</span>
        </label>
  
        <input
          v-if="opt.value === mode && opt.requiresQuery"
          v-model.trim="query"
          type="text"
          class="w-full h-12 rounded-lg bg-gray-50 border border-gray-200 px-3"
        />
      </div>
  
      <button
        class="w-full h-12 rounded-lg text-white font-semibold transition-colors"
        :class="accentBtnClass"
        @click="onApply"
      >
        Apply Filter
      </button>
    </div>
  </template>
  
  <script setup>
  import { computed,ref ,watch} from 'vue'
  
  const props = defineProps({
    modelValue: { type: Object,required: true,},
    options: {type: Array,required: true},
    accent: {type: String, default: 'purple'}
  })
  const emit = defineEmits(['update:modelValue' , 'apply'])
  
  const mode = ref((props.modelValue?.mode || props.options[0]?.value) ?? null)
  const query   = ref(props.modelValue?.query ?? '')
  

watch(() => props.modelValue, (v) => {
    mode.value = v?.mode ?? ''
    query.value   = v?.query   ?? ''
}, { deep: true })


  const accentRadioClass = computed(() => `text-${props.accent}-600`)
  const accentBtnClass   = computed(() => `bg-${props.accent}-400 hover:bg-${props.accent}-500`)
  
  function onApply() {
    const next = { mode: mode.value, query: (query.value || '').trim() }
    emit('update:modelValue', next)
    emit('apply')
  }
  </script>
  