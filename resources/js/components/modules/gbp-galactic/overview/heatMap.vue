<template>
  <div class="w-full flex">
    <!-- Full-width table -->
    <div class="bg-[#131327] rounded-[20px] flex flex-col overflow-x-auto flex-1 p-2"
      :style="{ width: '100%', minWidth: '220px', height: typeof height === 'number' ? height + 'px' : height }">

      <!-- Shared scroll container so header scrolls with content (vertical + horizontal) -->
      <div class="heatmap-scroll" :style="{ maxHeight: typeof bodyMax === 'number' ? bodyMax + 'px' : bodyMax }">
        <!-- Header -->
        <div class="grid px-4 pt-3 pb-3 gap-x-5 text-[#B0B0B0] font-medium text-[13px] bg-[#1A1A2E] rounded-[12px] mt-1.5 heatmap-grid">
          <div>HEATMAP KEYWORDS</div>
          <div class="text-center">AVG. RANK</div>
          <div class="text-center">LAST UPDATE</div>
          <div class="text-center">STATUS</div>
        </div>

        <!-- Body -->
        <div v-if="loading" class="flex items-center justify-center text-gray-400 text-xs py-6">
          Loading heatmap…
        </div>

        <div v-else class="px-4 pb-3 text-[14px] text-[#EDEDED] mt-2 space-y-3">
          <div v-for="r in rows" :key="r.id"
            class="grid items-center gap-x-5 py-2 heatmap-grid">
            <!-- Keyword -->
            <div class="truncate pr-2 text-[#EDEDED] " :title="r.keyword">{{ r.keyword }}</div>

            <!-- Avg. Rank -->
            <div class="flex justify-center">
              <span class="rounded-[10px] px-3 py-2 flex items-center gap-2 font-semibold" :class="avgBadgeClass(r.avgRank)">
                <span class="inline-block w-2 h-2 rounded-full" :class="avgDotClass(r.avgRank)"></span>
                {{ r.avgRank ?? '—' }}
              </span>
            </div>

            <!-- Last Update -->
            <div class="text-center text-[#EDEDED]">
              {{ formatDate(r.lastUpdate) }}
            </div>

            <!-- Status -->
            <div class="flex justify-center">
              <span class="p-2 rounded-[10px] bg-[#0B0B1F] text-[#FFFFFF] !border-1 !border-[#252539] text-[11px] font-medium capitalize" :class="statusClass(r.status)">
                {{ r.status }}
              </span>
            </div>

          </div>

          <div v-if="!rows?.length" class="py-6 text-center text-gray-400">
            No keywords yet.
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
/**
 * Props:
 * - rows: [{ id, keyword, avgRank, lastUpdate, status }]
 * - loading: Boolean
 */
const props = defineProps({
  rows: { type: Array, default: () => [] },
  loading: { type: Boolean, default: false },
  height: { type: [Number, String], default: 210 },
  bodyMax: { type: [Number, String], default: 170 },
})

/** Colors for avg rank badge */
const avgBadgeClass = (avg) => {
  if (avg == null) return 'bg-[#23262a] text-gray-300'
  if (avg <= 3) return 'bg-[#252e27] text-green-400'
  if (avg <= 10) return 'bg-[#2a2a1f] text-yellow-400'
  return 'bg-[#2b2224] text-red-400'
}
const avgDotClass = (avg) => {
  if (avg == null) return 'bg-gray-400'
  if (avg <= 3) return 'bg-green-400'
  if (avg <= 10) return 'bg-yellow-400'
  return 'bg-red-400'
}

/** Status pill */
const statusClass = (s = '') => {
  const v = String(s).toLowerCase()
  if (v === 'finished' || v === 'complete' || v === 'completed') {
    return 'bg-green-900/30 text-green-300 border border-green-700/60'
  }
  if (v === 'running' || v === 'processing') {
    return 'bg-yellow-900/30 text-yellow-300 border border-yellow-700/60'
  }
  if (v === 'queued' || v === 'pending') {
    return 'bg-blue-900/30 text-blue-300 border border-blue-700/60'
  }
  return 'bg-gray-800 text-gray-300 border border-gray-700'
}

/** Date formatting */
const formatDate = (d) => {
  if (!d) return '—'
  const dt = new Date(d.replace(' ', 'T')) // handle "YYYY-MM-DD HH:mm:ss"
  if (isNaN(dt.getTime())) return '—'
  return dt.toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' })
}
</script>

<style scoped>
/***** Make header and rows share the same scroll area *****/
.heatmap-scroll {
  overflow-y: auto;
}

/***** Responsive grid widths for keyword table *****/
.heatmap-grid {
  grid-template-columns: minmax(220px, 1fr) 110px 140px 110px;
}

@media (max-width: 1200px) {
  .heatmap-grid {
    grid-template-columns: minmax(200px, 1fr) 100px 120px 100px;
  }
}

@media (max-width: 1024px) {
  .heatmap-grid {
    grid-template-columns: minmax(180px, 1fr) 90px 110px 90px;
  }
  [style*="height:210px"] {
    height: 180px !important;
  }
}

@media (max-width: 768px) {
  /* On tablets and below, ensure readable keyword column and allow horizontal scroll if needed */
  .heatmap-grid {
    grid-template-columns: minmax(260px, 1fr) 90px 110px 90px;
  }
}

@media (max-width: 700px) {
  [style*="height:210px"] {
    height: 130px !important;
  }
  .gap-6 {
    gap: 1rem !important;
  }
  .px-4 {
    padding-left: 0.5rem !important;
    padding-right: 0.5rem !important;
  }
}
</style>
