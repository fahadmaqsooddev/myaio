<script setup lang="ts">
type Social = { name: string; icon: string; active: boolean };

const props = defineProps<{
  data: {
    homepages: number;
    govEduCount: number;

    monthlyClicks: number;
    worthUsd: number;
    positionText: string;

    keywordsInTitle: number;
    keywordsInUrl: number;

    domainDiversity: number;
    social: Social[];
  };
}>();

const num = new Intl.NumberFormat('en', { notation: 'compact', maximumFractionDigits: 0 });

const fmt = (v: number) => {
  // Handle non-numeric values (like "–" dash)
  if (typeof v !== 'number' || isNaN(v)) {
    return '–';
  }
  return num.format(v);
};
const money = (v: number) => {
  // Handle non-numeric values (like "–" dash)
  if (typeof v !== 'number' || isNaN(v)) {
    return '–';
  }
  return '$' + num.format(v);
};
</script>

<template>
  <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
    <!-- Homepages -->
    <div
      class="rounded-lg  bg-[#131327] text-white shadow-[0_3px_2px_rgba(0,0,0,0.02)] p-6 flex flex-col"
    >
      <div class="text-sm font-semibold uppercase tracking-wide text-white flex items-center gap-2">
        Homepages
        <svg class="h-4 w-4 text-zinc-300" viewBox="0 0 512 512" aria-hidden="true">
          <path fill="currentColor"
            d="M256 48a208 208 0 1 1 0 416 208 208 0 1 1 0-416zm0 464A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336c-13.3 0-24 10.7-24 24s10.7 24 24 24h80c13.3 0 24-10.7 24-24s-10.7-24-24-24h-8v-88c0-13.3-10.7-24-24-24h-48c-13.3 0-24 10.7-24 24s10.7 24 24 24h24v64h-24zm40-144a32 32 0 1 0 0-64 32 32 0 1 0 0 64z" />
        </svg>
      </div>
      <div class="mt-3 text-4xl font-extrabold text-white">{{ fmt(data.homepages) }}</div>
      <div class="mt-1 text-base text-white">
        .gov, .edu domains:
        <span class="font-medium text-white">{{ fmt(data.govEduCount) }}</span>
      </div>
    </div>

    <!-- Monthly Clicks -->
    <div
      class="rounded-lg  bg-[#131327] shadow-[0_3px_2px_rgba(0,0,0,0.02)] p-6 flex flex-col"
    >
      <div class="text-sm font-semibold uppercase tracking-wide text-white flex items-center gap-2">
        Monthly Clicks
        <svg class="h-4 w-4 text-zinc-300" viewBox="0 0 512 512" aria-hidden="true">
          <path fill="currentColor"
            d="M256 48a208 208 0 1 1 0 416 208 208 0 1 1 0-416zm0 464A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336c-13.3 0-24 10.7-24 24s10.7 24 24 24h80c13.3 0 24-10.7 24-24s-10.7-24-24-24h-8v-88c0-13.3-10.7-24-24-24h-48c-13.3 0-24 10.7-24 24s10.7 24 24 24h24v64h-24zm40-144a32 32 0 1 0 0-64 32 32 0 1 0 0 64z" />
        </svg>
      </div>

      <div class="mt-3 -ml-1 flex items-baseline gap-2">
        <div class="text-4xl font-extrabold text-white">{{ fmt(data.monthlyClicks) }}</div>
        <div class="text-base text-white">worth</div>
        <div class="text-4xl font-extrabold text-white">{{ money(data.worthUsd) }}</div>
      </div>
      <div class="mt-1 text-base text-white">{{ data.positionText }}</div>
    </div>

    <!-- Keywords in title -->
    <div
      class="rounded-lg  bg-[#131327] shadow-[0_3px_2px_rgba(0,0,0,0.02)] p-6  flex flex-col"
    >
      <div class="text-sm font-semibold uppercase tracking-wide text-white flex items-center gap-2">
        Keywords in Title
        <svg class="h-4 w-4 text-zinc-300" viewBox="0 0 512 512" aria-hidden="true">
          <path fill="currentColor"
            d="M256 48a208 208 0 1 1 0 416 208 208 0 1 1 0-416zm0 464A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336c-13.3 0-24 10.7-24 24s10.7 24 24 24h80c13.3 0 24-10.7 24-24s-10.7-24-24-24h-8v-88c0-13.3-10.7-24-24-24h-48c-13.3 0-24 10.7-24 24s10.7 24 24 24h24v64h-24zm40-144a32 32 0 1 0 0-64 32 32 0 1 0 0 64z" />
        </svg>
      </div>
      <div class="mt-3 text-4xl font-extrabold text-white">{{ fmt(data.keywordsInTitle) }}</div>
      <div class="mt-1 text-base text-white">
        Keywords in URL:
        <span class="font-medium text-white">{{ fmt(data.keywordsInUrl) }}</span>
      </div>
    </div>

    <!-- Domain Diversity -->
    <div
      class="rounded-lg  bg-[#131327] shadow-[0_3px_2px_rgba(0,0,0,0.02)] p-6  flex flex-col"
    >
      <div class="text-sm font-semibold uppercase tracking-wide text-white flex items-center gap-2">
        Domain Diversity
        <svg class="h-4 w-4 text-zinc-300" viewBox="0 0 512 512" aria-hidden="true">
          <path fill="currentColor"
            d="M256 48a208 208 0 1 1 0 416 208 208 0 1 1 0-416zm0 464A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336c-13.3 0-24 10.7-24 24s10.7 24 24 24h80c13.3 0 24-10.7 24-24s-10.7-24-24-24h-8v-88c0-13.3-10.7-24-24-24h-48c-13.3 0-24 10.7-24 24s10.7 24 24 24h24v64h-24zm40-144a32 32 0 1 0 0-64 32 32 0 1 0 0 64z" />
        </svg>
      </div>
      <div class="mt-3 text-4xl font-extrabold text-white">{{ fmt(data.domainDiversity) }}</div>
      <div class="mt-1 flex items-center gap-2 text-base text-white">
        <span>Social:</span>
        <span class="flex items-center gap-2">
          <img
            v-for="s in data.social"
            :key="s.name"
            :src="s.icon"
            :alt="s.name"
            class="h-5 w-5"
            :class="s.active ? '' : 'opacity-40'"
          />
        </span>
      </div>
    </div>
  </div>
</template>
