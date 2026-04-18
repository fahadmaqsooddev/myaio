<script setup>
import { computed, ref } from 'vue';

const props = defineProps({
  title: { type: String, required: true },
  count: { type: Number, required: true },
  totalVolume: { type: [Number, String], required: true },
  rows: {
    type: Array,
    required: true,
  },
  link: {
    type: Object,
    default: () => ({ text: '', href: '' }),
  },
  columns: {
    type: Array,
    default: () => ([
      { key: 'query', label: 'QUERY', align: 'left' },
      { key: 'sv',    label: 'SV',    align: 'right' },
      { key: 'cpc',   label: 'CPC',   align: 'right' },
    ]),
  },
  initialRowLimit: {
    type: Number,
    default: 5,
  },
});

const INITIAL_LIMIT = props.initialRowLimit;
const BATCH_SIZE = 10; // Load 10 more keywords at a time
const visibleRowCount = ref(INITIAL_LIMIT);

const visibleCols = computed(() =>
  props.columns.filter(c => props.rows.some(r => r[c.key] !== undefined))
);

const displayedRows = computed(() => {
  return props.rows.slice(0, visibleRowCount.value);
});

// Check if there are more rows to show
const hasMoreRows = computed(() => visibleRowCount.value < props.rows.length);

// Check if we're showing all rows
const showingAll = computed(() => visibleRowCount.value >= props.rows.length);

const loadMore = () => {
  const remaining = props.rows.length - visibleRowCount.value;
  if (remaining > 0) {
    // Load next batch or all remaining if less than batch size
    visibleRowCount.value = Math.min(
      visibleRowCount.value + BATCH_SIZE,
      props.rows.length
    );
  }
};

const showLess = () => {
  visibleRowCount.value = INITIAL_LIMIT;
};

const fmtNum = (v) => {
  if (v === null || v === undefined || v === '') return '—';
  if (typeof v !== 'number') return v;
  if (v >= 1_000_000) return `${(v / 1_000_000).toFixed(v % 1_000_000 ? 1 : 0)}M`;
  if (v >= 1_000)     return `${Math.round(v / 1_000)}K`;
  return `${v}`;
};
const fmtCpc = (v) => {
  if (v === null || v === undefined || v === '') return '—';
  if (typeof v !== 'number') return v;
  return `$${v.toFixed(2)}`;
};

const cellText = (colKey, row) => {
  if (colKey === 'sv') return fmtNum(row.sv);
  if (colKey === 'cpc') return fmtCpc(row.cpc);
  return row[colKey];
};
</script>

<template>
  <div class="rounded-2xl bg-[#131327] text-white px-4 py-3 flex flex-col gap-2">
    <div class="flex flex-col gap-2 flex-1">
        <div>
        <div class="text-xs text-[#121212] font-semibold tracking-wide uppercase flex items-center gap-1">
            {{ title }}
            <svg class="inline h-3.5 w-3.5 text-zinc-300 ml-1 " viewBox="0 0 512 512">
            <path fill="currentColor" d="M256 48a208 208 0 1 1 0 416 208 208 0 1 1 0-416zm0 464A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336c-13.3 0-24 10.7-24 24s10.7 24 24 24h80c13.3 0 24-10.7 24-24s-10.7-24-24-24h-8v-88c0-13.3-10.7-24-24-24h-48c-13.3 0-24 10.7-24 24s10.7 24 24 24h24v64h-24zm40-144a32 32 0 1 0 0-64 32 32 0 1 0 0 64z"/>
            </svg>
        </div>

        <div class="mt-2 flex items-baseline gap-1.5">
            <div class="text-2xl leading-none font-bold text-white ">{{ count }}</div>
            <div class="text-sm text-white font-normal">Total volume: {{ typeof totalVolume === 'number' ? fmtNum(totalVolume) : totalVolume }}</div>
        </div>
        </div>
        <div class="overflow-y-auto  pt-2.5">
            <table class="w-full text-left text-sm">
                <thead>
                <tr class="bg-[#131327] text-white border border-[#515151] ">
                    <th v-for="(c,idx) in visibleCols"  :key="c.key"  
                    :class="[ 'py-3.5 ', c.align === 'right' ? 'text-right pr-5' : 'pl-5', idx==visibleCols.length-1 &&'rounded-r-lg' , idx==0 &&'rounded-l-lg']"
                    >
                    {{ c.label }}
                    </th>
                </tr>
                </thead>

                <tbody>
                <tr
                    v-for="(r, i) in displayedRows"
                    :key="r.query + i"
                    class="hover:bg-[#1B1B2F]"
                >
                    <td v-for="c in visibleCols" :key="c.key"
                        :class="[
                        'py-3',
                        c.align === 'right' ? 'text-right pr-5 tabular-nums text-white' : 'pl-5 whitespace-nowrap'
                        ]">
                    <!-- Query column becomes link when href provided -->
                    <template v-if="c.key === 'query'">
                        <a
                        v-if="r.href"
                        :href="r.href"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="text-[#1d4ed8] hover:underline"
                        >{{ r.query }}</a>
                        <span v-else class="text-[#1d4ed8]">{{ r.query }}</span>
                    </template>
                    <template v-else>
                        {{ cellText(c.key, r) }}
                    </template>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div v-if="hasMoreRows || visibleRowCount > INITIAL_LIMIT" class="flex items-center gap-3">
      <!-- Load More Button -->
      <button 
        v-if="hasMoreRows"
        @click="loadMore"
        class="bg-[#131327] border border-[#151515] text-white rounded-md inline-flex items-center justify-center px-5 py-2 text-[#121212] text-sm font-medium  transition-colors cursor-pointer"
      >
        Load more {{ Math.min(BATCH_SIZE, rows.length - visibleRowCount) }} keywords
      </button>
      
      <!-- Showing X of Y indicator -->
      <span class="text-sm text-zinc-500">
        Showing {{ visibleRowCount }} of {{ count }}
      </span>
      
      <!-- Show Less Button (only if we've loaded more than initial) -->
      <button 
        v-if="visibleRowCount > INITIAL_LIMIT"
        @click="showLess"
        class="text-blue-600  text-sm font-medium hover:underline cursor-pointer"
      >
        Show less
      </button>
    </div>
  </div>
</template>
