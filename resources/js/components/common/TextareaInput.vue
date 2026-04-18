<script setup>
import { computed } from 'vue'

const props = defineProps({
  modelValue: { type: String, default: '' },
  rows: { type: Number, default: 6 },
  placeholder: { type: String, default: 'Type here…' },
  label: { type: String, default: '' },
  showLabel: { type: Boolean, default: false },
  disabled: { type: Boolean, default: false },
})
const emit = defineEmits(['update:modelValue'])
const onInput = (e) => emit('update:modelValue', e.target.value)
</script>

<template>
  <div class="form-group">
    <label v-if="showLabel" class="form-label">{{ label }}</label>
    <textarea
      :rows="rows"
      :placeholder="placeholder"
      :disabled="disabled"
      class="w-full bg-white text-gray-900 rounded border border-gray-300 focus:outline-none focus:ring-1 focus:ring-blue-400 px-3 py-2"
      :value="modelValue"
      @input="onInput"
    ></textarea>
  </div>
  
</template>

<style scoped>
.form-group { display:flex; flex-direction:column; }
.form-label { font-weight:600; margin-bottom:0.5rem; color:#4b5563 }
</style>


