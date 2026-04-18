<script setup>
import { computed } from 'vue';
import GraphPanel from '../../../common/GraphPanel.vue';

const props = defineProps({
  details: {
    type: Object,
    required: true 
  }
});

const fmt = (n) => {
  // Handle non-numeric values (like "–" dash)
  if (typeof n !== 'number' || isNaN(n)) {
    return '–';
  }
  return Intl.NumberFormat("en", { notation: "compact", maximumFractionDigits: 1 }).format(n);
};

const rows = computed(() => {
  const base = props.details.countries ?? [];
  // Find United States entry by ISO code or name
  const us = base.find(
    (r) => (r.code && r.code.toLowerCase() === 'us') || r.name === 'United States'
  );
  if (!us) return [];
  // Show only United States and normalize percent to 100
  return [{ ...us, percent: 100 }];
});

const searchVolumeTheme = {
  plugins: {
    legend: {
      labels: {
        color: '#6b7280',     // legend label color
        usePointStyle: true,
        boxWidth: 8
      }
    },
    tooltip: {
      backgroundColor: '#fff',
      titleColor: '#6b7280',
      bodyColor: '#6b7280',
      borderColor: 'rgba(0,0,0,0.08)',
      borderWidth: 1,
      cornerRadius: 8,
      displayColors: false,
      padding: 10
    }
  },
  scales: {
    x: {
      ticks:  { color: '#6b7280' },
    },
    y: {
      ticks: {
        color: '#6b7280',
        callback(value) {
          const v = Number(value);
          if (v >= 1000000) return `${v/1000000}M`;
          if (v >= 1000)     return `${Math.round(v/1000)}K`;
          return `${v}`;
        }
      },
      grid:   { color: 'rgba(148,163,184,0.35)', borderDash: [6,6], drawTicks: false },
      border: { display: false }
    }
  }
}

</script>

<template>
  <section>
    <h2 class="text-xl font-semibold text-white">Keyword Details</h2>
    <div class="mt-4 flex flex-col lg:flex-row gap-4 max-h-[30rem]">
        <!-- Left: Historical Search Volume -->
        <div class=" lg:flex-[8] p-3 bg-[#131327] text-white rounded-lg shadow">
            <div class="text-sm font-semibold tracking-wide text-white">HISTORICAL SEARCH VOLUME</div>
            <GraphPanel
                :graphs="details.graphs"
                :height="360"
                :enable-period-filter="false"
                bgColor="bg-transparent"
                :chart-options="searchVolumeTheme"

            />
        </div>

        <!-- Right: Global Search Volume table -->
        <div class="lg:flex-[4] bg-[#131327] text-white rounded-lg shadow-[0_3px_2px_rgba(0,0,0,0.02)] p-3  overflow-y-auto">
            <!-- title + info icon -->
            <div class="flex items-center gap-2 text-[15px] font-semibold text-white">United States search volume</div>
            <!-- list -->
            <div class="mt-4 ">
                <ul class="space-y-1.5">
                    <li
                    v-for="r in rows"
                    :key="r.name"
                    :value="r.percent"
                    class="relative flex items-center justify-between px-5 py-3.5 border-b last:border-b-0 border-zinc-200/80"
                    >
                        <div
                            class="absolute inset-y-0 left-0 bg-[rgba(255,133,54,.1490196078)]"
                            :style="{ width: (r.percent ?? 0) + '%' }"
                            aria-hidden="true"
                        ></div>
                        <div class="relative z-[1] flex items-center gap-2 text-[14px] text-white">
                            <img
                                :src="`https://flagcdn.com/w40/${r.code}.png`"
                                :alt="r.name"
                                class="h-4 w-3 rounded-[2px] object-contain ring-1 ring-zinc-200"
                            />
                            <span class="font-medium">{{ r.name }}</span>
                        </div>
                        <div class="relative z-[1] flex items-baseline gap-3">
                            <div class="text-[14px] font-semibold text-white tabular-nums">
                            {{ fmt(r.volume) }}
                            </div>
                            <div class="text-[12px] text-zinc-500 tabular-nums">
                            {{ r.percent }}%
                            </div>
                        </div>
                    </li>

                </ul>
            </div>
        </div>
    </div>
  </section>
</template>
