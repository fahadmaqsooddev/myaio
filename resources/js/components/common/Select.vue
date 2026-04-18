<template>
  <div>
    <label v-if="label && showLabel" :for="id" class="block text-sm font-medium text-gray-700 mb-1">{{ label }}</label>
    <select
      :id="id"
      v-bind="$attrs"
      v-model="modelValueProxy"
      :class="['w-full border border-gray-300 rounded px-3 py-2 text-gray-700 focus:outline-none', selectClass]"
      @change="$emit('change', $event)"
    >
      <slot />
    </select>
  </div>
</template>

<script setup>
import { computed, toRefs } from 'vue'
const props = defineProps({
  modelValue: [String, Number, Boolean, Object, Array],
  label: { type: String, default: '' },
  showLabel: { type: Boolean, default: true },
  id: { type: String, default: '' },
  selectClass: { type: String, default: '' }
})
const emit = defineEmits(['update:modelValue', 'change'])
const modelValueProxy = computed({
  get: () => props.modelValue,
  set: v => emit('update:modelValue', v)
})
</script>

<style scoped>
select:disabled {
  background-color: #f5f5f5;
  color: #bdbdbd;
}
</style>
