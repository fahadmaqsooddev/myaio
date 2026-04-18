<script setup>
const props = defineProps({
  data: { type: Object, required: true }, // { searchVolume, trafficPotential }
  topLink: { type: String, default: "" }
});
const fmt = (n) => {
  // Handle non-numeric values (like "–" dash)
  if (typeof n !== 'number' || isNaN(n)) {
    return '–';
  }
  return Intl.NumberFormat("en", { notation: "compact", maximumFractionDigits: 1 }).format(n);
};
</script>

<template>
  <div class="rounded-xl bg-[#131327] p-4 text-white">
      <div class="text-sm uppercase font-semibold">Topical Search Volume</div>
    <div class=" text-3xl font-semibold">{{ fmt(data.searchVolume) }}</div>

    <div class="mt-3 text-sm uppercase font-semibold">Traffic Potential</div>
    <div class="text-3xl font-semibold">{{ fmt(data.trafficPotential) }}</div>

    <div class="mt-3 text-xs text-zinc-400 font-medium uppercase">Top ranking result :</div>
    <a v-if="data.topLink" :href="data.topLink" target="_blank" class="text-blue-400 underline">
      {{ data.topTitle || data.topLink }}
    </a>
  </div>
</template>
