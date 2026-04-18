<script setup>
import { computed } from 'vue'

const props = defineProps({
  // { score: Number(0-100), label: String, description: String }
  data: { type: Object, required: true },

  // visual controls
  size: { type: [Number, String], default: 112 }, // px or any CSS size
  strokeWidth: { type: Number, default: 12 },
  thresholds: { type: Object, default: () => ({ warn: 40, danger: 70 }) },
})

const vb = 140 // viewBox

const sizePx   = computed(() =>
  typeof props.size === 'number' ? `${props.size}px` : props.size
)
const clamped  = computed(() => Math.max(0, Math.min(100, Number(props.data?.score ?? 0))))
const R        = computed(() => vb / 2 - props.strokeWidth / 2)
const CIRC     = computed(() => 2 * Math.PI * R.value)
const progress = computed(() => (CIRC.value * clamped.value) / 100)

const ringColor = computed(() =>
  clamped.value >= props.thresholds.danger
    ? '#ef4444'
    : clamped.value >= props.thresholds.warn
    ? '#f59e0b'
    : '#22c55e'
)
</script>

<template>
  <div class="rounded-xl bg-[#131327] px-3 py-4 text-white">
    <div class="text-sm uppercase font-semibold">Keyword Difficulty</div>

    <div class="mt-3 flex gap-4">
      <!-- Gauge -->
      <div class="relative shrink-0" :style="{ width: sizePx, height: sizePx }">
        <svg :viewBox="`0 0 ${vb} ${vb}`" class="-rotate-90" :style="{ width: sizePx, height: sizePx }">
          <circle :r="R" :cx="vb/2" :cy="vb/2" class="stroke-zinc-800" :stroke-width="strokeWidth" fill="none" />
          <circle
            :r="R" :cx="vb/2" :cy="vb/2"
            class="transition-all duration-700 ease-out"
            :stroke="ringColor"
            :stroke-width="strokeWidth" fill="none"
            stroke-linecap="round"
            :stroke-dasharray="`${progress} ${CIRC - progress}`"
            role="img" :aria-label="`Keyword Difficulty ${clamped}%`"
          />
        </svg>
        <div class="absolute inset-0 grid place-items-center">
          <div class="text-center">
            <div class="text-3xl font-semibold">{{ clamped }}</div>
            <div class="text-xs uppercase tracking-wide text-zinc-400">KD</div>
          </div>
        </div>
      </div>

      <!-- Text -->
      <div class="pt-1">
        <div class="text-xl font-extrabold">{{ data.label }}</div>
        <p class="mt-1 text-sm leading-relaxed text-zinc-300">
          {{ data.description }}
        </p>
      </div>
    </div>
  </div>
</template>
