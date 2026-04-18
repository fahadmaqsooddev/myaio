<script setup>
const props = defineProps({
  cpc: { type: Object, required: true }, // { value, competitiveDensity, paidClicksPct, bars }
  pla: { type: Object, required: true }  // { totalAds }
});

const squares = Array.from({ length: props.cpc.bars }).map((_, i) => i);
</script>

<template>
  <div class="rounded-xl bg-[#131327] p-4 text-white">
    <div class="flex items-start justify-between gap-6 flex-wrap">
      <!-- CPC -->
      <div class="min-w-[240px] flex-1">
        <div class="text-sm uppercase font-semibold">CPC</div>
        <div class="flex items-center gap-3">
          <div class="text-3xl font-semibold">${{ cpc.value }}</div>
          <div class="h-1.5 w-28 overflow-hidden rounded bg-zinc-800">
            <div class="h-full w-1/2 bg-sky-500"></div>
          </div>
        </div>

        <div class="mt-2 text-sm text-zinc-300 font-bold">
          <span>Competitive density:</span>
          <span class="ml-1 text-emerald-400">•</span>
          {{ cpc.competitiveDensity }}
        </div>
        <div class="text-zinc-300 text-sm font-bold">
          <span>Paid clicks:</span>
          <span class="ml-1 text-sky-400">•</span>
          {{ cpc.paidClicksPct }}%
        </div>
      </div>

      <!-- PLA -->
      <div class="">
        <div class="flex flex-wrap gap-1">
          <span
            v-for="i in squares"
            :key="i"
            class="h-5 w-1 rounded bg-sky-500"
          />
        </div>
        <div class="text-sm uppercase font-semibold">PLA</div>
        <div class="text-3xl font-semibold">{{ pla.totalAds }}</div>
        <div class="text-sm text-zinc-300 mt-1">
          Total ads: {{ pla.totalAds }}
          <button class="rounded px-2 text-base text-sky-400 hover:underline">view</button>
        </div>
      </div>
    </div>
  </div>
</template>

