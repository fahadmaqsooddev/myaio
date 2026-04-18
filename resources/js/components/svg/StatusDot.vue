<script setup>
const props = defineProps({
  size: { type: Number, default: 32 }, // overall width/height
  color: { type: String, default: '#22c55e' }, // dot color (e.g. green/red)
  bgColor: { type: String, default: '#f4fcf7' }, // background color
  dotScale: { type: Number, default: 0.7 }, // relative size of dot (0-1)
});
const dotRadius = (props.size / 2) * props.dotScale;
const center = props.size / 2;
</script>

<template>
  <svg :width="size" :height="size" :viewBox="`0 0 ${size} ${size}`" fill="none">
    <!-- Rounded background -->
    <rect
      :x="0"
      :y="0"
      :width="size"
      :height="size"
      rx="size * 0.25"
      :fill="bgColor"
    />
    <!-- Colored dot -->
    <circle
      :cx="center"
      :cy="center"
      :r="dotRadius"
      :fill="color"
    />
  </svg>
</template>
