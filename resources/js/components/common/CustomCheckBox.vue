<template>

    <label class="flex items-center cursor-pointer select-none">
      <div
        class="flex items-center justify-center outline-none transition-all duration-200 ease-linear"
        :style="{
          background:  bgColor,
          width: (size*0.7) + 'px',
          height: (size*0.7) + 'px',
          borderRadius: (size * 0.13) + 'px', // 48/14 ~ 0.29
          opacity: checked ? 1 : 0.2
        }"
        @click.stop="toggle"
        tabindex="0"
        @keydown.space.prevent="toggle"
        role="checkbox"
        :aria-checked="checked"
      >
        <svg
          v-if="checked"
          :width="svgSize"
          :height="svgSize"
          viewBox="0 0 24 24"
          fill="none"
          stroke="#fff"
          :stroke-width="strokeWidth"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <polyline points="6 13 10.5 17 18 9" />
        </svg>
      </div>
      <span
        class="transition-[font-size] font-bold"
        @click="toggle"
        :style="{
          color: effectiveTextColor,
          fontSize: labelFontSize + 'px',
          marginLeft: (size * 0.22) + 'px', // 48/12 ~ 0.22
        }"
      >{{ label }}</span>
    </label>
  </template>
  
  <script setup>
  import { text } from '@fortawesome/fontawesome-svg-core';
import { computed } from 'vue';
  
  const props = defineProps({
    modelValue: { type: Boolean, default: false },
    bgColor: { type: String, default: "#3477db" },
    textColor:{ type: String, default: "" },
    label: { type: String, default: "" },
    size: { type: Number, default: 24 }, // base size for everything
  });
  const effectiveTextColor = computed(() =>
  props.textColor ? props.textColor : props.bgColor
);
  const emits = defineEmits(["update:modelValue"]);
  const checked = computed(() => props.modelValue);
  
  const svgSize = computed(() => Math.round(props.size * 0.65));      // 65% of box
  const labelFontSize = computed(() => Math.round(props.size * 0.65)); // 65% of box
  const strokeWidth = computed(() => (props.size / 16));               // 3 for 48px box
  
  function toggle() {
    emits("update:modelValue", !props.modelValue);
  }
  </script>
  
  <style scoped>
  </style>
  