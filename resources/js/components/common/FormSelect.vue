<template>
  <div>
    <label v-if="label" :for="id" class="block text-white text-md font-medium mb-2">{{ label }}</label>
    <select
      :id="id"
      :value="modelValue"
      @change="$emit('update:modelValue', $event.target.value)"
      :class="[
        'w-full input-field px-4 py-[11px] bg-gray-900/80 border border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200',
        modelValue === '' ? 'text-placeholder' : 'text-selected'
      ]"
      style="background-color: rgba(17, 24, 39, 0.8) !important"
    >
      <option v-if="placeholder" value="">{{ placeholder }}</option>
      <option v-for="option in options" :key="option.value" :value="option.value">
        {{ option.label }}
      </option>
    </select>
  </div>
</template>

<script>
export default {
  name: "FormSelect",
  props: {
    modelValue: { type: String, default: "" },
    id: { type: String, default: "" },
    label: { type: String, default: "" },
    placeholder: { type: String, default: "" },
    options: { type: Array, default: () => [] },
  },
  emits: ["update:modelValue"],
}
</script>

<style scoped>
select.text-placeholder {
  color: rgb(156, 163, 175) !important;
}
select.text-selected {
  color: white !important;
}
</style>
