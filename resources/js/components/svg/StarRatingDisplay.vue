<script setup>
import { computed } from "vue";

const props = defineProps({
  rating: {
    type: Number,
    default: 0,
    validator: (val) => val >= 0 && val <= 5
  },
  starSize: {
    type: [Number, String],
    default: 18
  },
  bgColor: {
    type: String,
    default: "#eceef1"
  },
  fillColor: {
    type: String,
    default: "#f4a340"
  }
});

// Compute star fill array
const starArray = computed(() => {
  const stars = [];
  const fullStars = Math.floor(props.rating);
  const fraction = props.rating - fullStars;

  for (let i = 1; i <= 5; i++) {
    if (i <= fullStars) {
      stars.push(1); // full
    } else if (i === fullStars + 1 && fraction > 0) {
      stars.push(fraction); // partial
    } else {
      stars.push(0); // empty
    }
  }
  return stars;
});

// Star fill clipping formula
const getStarClip = (fill) => {
  if (fill === 0) return "inset(0 100% 0 0)";
  if (fill === 1) return "inset(0 0 0 0)";
  let percent;
  if (fill < 0.5) {
    let power =
      fill < 0.11
        ? 3
        : fill < 0.21
        ? 2.1
        : fill < 0.31
        ? 1.8
        : fill < 0.41
        ? 1.5
        : 1;
    percent = (1 - Math.pow(1 - 2 * fill, power)) * 50;
  } else {
    let power =
      fill >= 0.8
        ? 3
        : fill >= 0.7
        ? 2
        : 1.3;
    percent = 50 + Math.pow(2 * fill - 1, power) * 50;
  }
  return `inset(0 ${100 - percent}% 0 0)`;
};
</script>

<template>
  <div class="flex items-center gap-0.5">
    <span
      v-for="(fill, i) in starArray"
      :key="i"
      class="relative inline-block"
      :style="{ width: starSize + 'px', height: starSize + 'px' }"
    >
      <!-- Gray star (background) -->
      <svg
        :width="starSize"
        :height="starSize"
        :fill="bgColor"
        viewBox="0 0 24 24"
        class="absolute left-0 top-0"
      >
        <polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26"/>
      </svg>
      <!-- Gold star (foreground), clip to fill -->
      <svg
        :width="starSize"
        :height="starSize"
        :fill="fillColor"
        viewBox="0 0 24 24"
        class="absolute left-0 top-0"
        :style="{ 'clip-path': getStarClip(fill) }"
      >
        <polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26"/>
      </svg>
    </span>
  </div>
</template>
