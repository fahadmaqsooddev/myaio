<script setup>
import { computed } from 'vue';

const props = defineProps({
  score: {
    type: Number,
    default: 0,
  },
  scoreColor: {
    type: String,
    default: '#fb8c3b',
  },
  backgroundColor: {
    type: String,
    default: '#ececef',
  },
  strokeWidth: {
    type: Number,
    default: null, // null = auto
  },
  size: {
    type: Number,
    default: 36,
  },
  svgClass: {
    type: String,
    default: '',
  },
});

const center = computed(() => props.size / 2);
const radius = computed(() => (props.size - props.strokeWidth )/ 2);
const circumference = computed(() => 2 * Math.PI * radius.value);
const dashOffset = computed(() =>
  circumference.value * ((100 - Math.min(props.score, 100)) / 100)
);
const strokeWidth = computed(() => {
  // E.g. 18% of size is a good visual
  return props.strokeWidth ?? Math.max(2, Math.round(props.size * 0.18));
});
</script>

<template>
  <div  class="relative flex items-center justify-center">
    <svg
        :width="size"
        :height="size"
        :viewBox="`0 0 ${size} ${size}`"
        fill="none" 
        :class="['svgClass','cursor-pointer']"
    >
        <circle
          :cx="center"
          :cy="center"
          :r="radius"
          :stroke="backgroundColor"
          :stroke-width="strokeWidth"
          fill="none"
        />
        <circle
          :cx="center"
          :cy="center"
          :r="radius"
          :stroke="scoreColor"
          :stroke-width="strokeWidth"
          :stroke-dasharray="circumference"
          :stroke-dashoffset="dashOffset"
          stroke-linecap="round"
          :transform="`rotate(-90 ${center} ${center})`"
        />
    </svg>
    <!-- Centered slot -->
    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
      <slot></slot>
    </div>
  </div>
</template>
  