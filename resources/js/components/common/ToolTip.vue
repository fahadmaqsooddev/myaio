<template>
  <div class="relative inline-block group" @mouseenter="adjustPosition">
    <!-- Tooltip Icon -->
    <slot></slot>

    <!-- Tooltip Bubble -->
    <div
      ref="tooltip"
      class="absolute bottom-full left-1/2 mb-2
             hidden group-hover:flex items-center justify-center
             bg-[#151527] text-white text-sm font-medium py-1.5 px-3 rounded-lg shadow-lg
             whitespace-nowrap opacity-0 group-hover:opacity-100
             transition-all duration-300 z-30 pointer-events-none"
      :style="{
        transform: `translateX(${translateX}px)`,
      }"
    >
      {{ text }}
      <div
        class="absolute top-full w-0 h-0
               border-l-[6px] border-l-transparent border-r-[6px] border-r-transparent
               border-t-[6px] border-t-[#151527]"
        :style="{ left: `${arrowLeft}px` }"
      ></div>
    </div>
  </div>
</template>

<script setup>
import { ref, nextTick } from 'vue';

const props = defineProps({
  text: { type: String, required: true },
});

const tooltip = ref(null);
const translateX = ref(0);
const arrowLeft = ref(0);

const adjustPosition = async () => {
  await nextTick();
  const el = tooltip.value;
  if (!el) return;

  const rect = el.getBoundingClientRect();

  // Find parent metric card (it has rounded corners and background)
  // Using a safer selector — relative parent with background similar to card
  const parent = el.closest('[class*="rounded-xl"]');
  if (!parent) return;

  const parentRect = parent.getBoundingClientRect();

  // Default: center tooltip over icon
  let offset = -rect.width / 2;
  let arrowPos = rect.width / 2;

  // Check horizontal overflows
  const overflowLeft = rect.left < parentRect.left;
  const overflowRight = rect.right > parentRect.right;

  if (overflowLeft) {
    offset = -(rect.width / 2) + (parentRect.left - rect.left) + 12;
    arrowPos = 20;
  } else if (overflowRight) {
    offset = -(rect.width / 2) - (rect.right - parentRect.right) - 12;
    arrowPos = rect.width - 20;
  }

  translateX.value = offset;
  arrowLeft.value = arrowPos;
};
</script>
