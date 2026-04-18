<script setup>
const props = defineProps({
  data: { type: Object, required: true } // { country{code,name}, totals{all,desktop,mobile}, serpFeatures[] }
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
    <div class="text-sm uppercase font-semibold">Average Monthly Searches</div>
    <div class="mt-1 flex items-center gap-3">
      <img
        :src="`https://flagcdn.com/w40/${data.country.code}.png`"
        :alt="data.country.name"
        class="h-3.5 w-5 rounded-sm ring-1 ring-zinc-700"
      />
      <div class="text-3xl font-extrabold">{{ fmt(data.totals.all) }}</div>
    </div>

    <div class="mt-1 text-sm text-zinc-400 font-medium">Location: {{ data.country.name }}</div>
    <div class="mt-1 flex gap-6 text-sm text-zinc-400 font-medium">
      <div>Desktop: <span>{{ fmt(data.totals.desktop) }}</span></div>
      <div>Mobile: <span>{{ fmt(data.totals.mobile) }}</span></div>
    </div>

  
  </div>
</template>
