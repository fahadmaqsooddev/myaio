<script setup>
import { computed } from 'vue';

const props = defineProps({
  name: String,
  value: String,
  modelValue: String,
  radioColor:{type:String , default:"#7F4EAD"}
});
const emit = defineEmits(['update:modelValue']);

const checked = computed(() => props.value === props.modelValue);
console.log("radioColor ",props.radioColor);

function updateValue() {
  emit('update:modelValue', props.value);
}
</script>

<template>
  <label class="inline-flex items-center gap-2 cursor-pointer select-none">
    <span
      class="relative flex items-center justify-center w-5 h-5 rounded-full border"
      :style="checked ? `border: 3px solid ${props.radioColor}` : 'border: 2px solid #d1d5db'"
    >
      <span v-if="checked" :class='`absolute rounded-full w-5 h-5 flex items-center justify-center`'
        :style="{ backgroundColor: props.radioColor }"
      >
        <span class="rounded-full w-3 h-3 bg-white"></span>
     </span>
      <!-- Hidden real radio for accessibility and grouping -->
      <input
        type="radio"
        :name="name"
        :value="value"
        class="opacity-0 w-0 h-0 absolute"
        :checked="checked"
        @change="updateValue"
        tabindex="-1"
        aria-hidden="true"
      />
    </span>
    <span><slot /></span>
  </label>
</template>
