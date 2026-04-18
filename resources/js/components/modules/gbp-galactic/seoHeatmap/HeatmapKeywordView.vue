<template>
  <div :class="[
    'relative w-full',
    fullscreen ? 'min-h-screen max-w-screen' : 'h-full'
  ]"
   :style="{ height: typeof height === 'number' ? height + 'px' : height }">
    <!-- MAP BACKGROUND -->
    <div class="absolute inset-0 z-0">
      <CustomGoogleMap class="h-full w-full" :center-lat-lng="center" :is-interactable="true" :is-marker="false"
        :zoom="11" :show-scan-circle="true" :pixel-radius="0" :grid-enabled="false" :pin-scale="1.3"
        :markers="apiMarkers" @grid-dot-click="onGridDotClick" :scan-radius-miles="scanRadiusMiles" :circle-pad-miles="circlePadMiles"/>
    </div>

    <!-- <div class="pointer-events-none absolute inset-x-0 top-0 z-10 h-32" style="
        background: linear-gradient(
          180deg,
          rgba(255, 255, 255, 0.95) 0%,
          rgba(255, 255, 255, 0.7) 60%,
          rgba(255, 255, 255, 0) 100%
        );
      "></div> -->

    <div class="absolute z-[60] top-4 left-1/2 -translate-x-1/2 flex justify-center pointer-events-none w-[90%]">
      <div class="relative pointer-events-auto w-[90vw]">
        <!-- <div class="relative group w-full">
          <div
            class="w-full relative z-[70] bg-white backdrop-blur rounded-2xl border border-gray-200 shadow-[0_8px_28px_rgba(0,0,0,0.10)] px-3 md:px-4 py-2.5 flex items-center justify-between transition-all duration-300 group-hover:rounded-b-none group-hover:border-b-0">
            <div class="flex items-center gap-3">
              <button class="inline-flex items-center gap-1.5 text-gray-700 hover:text-gray-900 font-medium text-[12px]"
                @click="goBack">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="-mt-px">
                  <path d="M15 19l-7-7 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" />
                </svg>
                Back to Heatmap History
              </button>

              <button class="text-blue-600 hover:underline font-medium text-[12px]" @click="editHeatmap">
                Edit heatmap
              </button>
            </div>

            <div class="absolute left-1/2 -translate-x-1/2 font-semibold text-gray-900 text-[14px]">
              {{ formattedDate }}
            </div>

            <div class="flex items-center gap-1.5">
              <span class="hidden sm:block text-[12px] text-gray-600">Timerange:</span>
              <select v-model="timeRange" class="text-[12px] border border-gray-300 rounded-md px-2 py-1 bg-white">
                <option>All Time</option>
                <option>Last 30 days</option>
                <option>Last 7 days</option>
              </select>

              <div class="flex items-center gap-1">
                <button
                  class="h-7 w-7 inline-flex items-center justify-center border border-gray-300 rounded-md hover:bg-gray-50"
                  @click="goPrev" aria-label="Previous">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                    <path d="M15 19l-7-7 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                      stroke-linejoin="round" />
                  </svg>
                </button>
                <button
                  class="h-7 w-7 inline-flex items-center justify-center border border-gray-300 rounded-md hover:bg-gray-50"
                  @click="goNext" aria-label="Next">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                    <path d="M9 5l7 7-7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                      stroke-linejoin="round" />
                  </svg>
                </button>
              </div>
            </div>
          </div>

          <div
            class="flex flex-col gap-2 relative z-[65] -mt-px overflow-hidden max-h-0 opacity-0 transition-all duration-300 ease-out group-hover:max-h-96 group-hover:opacity-100 bg-white backdrop-blur rounded-b-2xl border border-t-0 border-gray-200 shadow-[0_8px_28px_rgba(0,0,0,0.10)] px-5 py-3.5">
            <div class="flex justify-end">
              <div class="text-[12px] text-gray-700">
                <div>
                  Scanned a {{ area }} square miles area with center point at
                  <span class="text-blue-600 font-medium">{{ center.lat }}</span>,
                  <span class="text-blue-600 font-medium">{{
                    center.lng
                  }}</span>
                </div>
                <div class="mt-1">
                  This heatmap is refreshed {{ refreshFrequency }}
                </div>

                <div class="mt-2.5 flex gap-3">
                  <button class="inline-flex items-center gap-1 text-blue-600 hover:underline" @click="refreshNow">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                      <path d="M20 11a8 8 0 10-1.86 5.19" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" />
                      <path d="M20 7v4h-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                    </svg>
                    <span class="text-[12px]">Refresh Now</span>
                  </button>
                  <button class="inline-flex items-center gap-1 text-blue-600 hover:underline" @click="compareDates">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                      <path d="M8 7h11M5 12h14M8 17h11" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                    </svg>
                    <span class="text-[12px]">Compare Dates</span>
                  </button>
                </div>
              </div>
            </div>

            <div>
              <div class="relative mt-1.5 w-full">
                <div class="h-[3px] bg-emerald-200 rounded w-full"></div>
                <div
                  class="absolute -top-2 left-[12%] h-4.5 w-4.5 rounded-full bg-emerald-600 border-2 border-white shadow">
                </div>
                <div
                  class="absolute -top-2 left-[60%] h-4.5 w-4.5 rounded-full bg-emerald-600 border-2 border-white shadow">
                </div>
              </div>
              <div class="flex items-center gap-5 mt-2.5 text-[10px] text-gray-700">
                <div class="text-center">
                  <div>{{ timeline[0].label }}</div>
                  <div class="text-red-500 font-semibold">NR</div>
                </div>
                <div class="text-center">
                  <div>{{ timeline[1].label }}</div>
                  <div class="text-red-500 font-semibold">NR</div>
                </div>
              </div>
            </div>
          </div>
        </div> -->

        <aside v-if="showRankingBox" class="pointer-events-auto absolute left-0 top-[calc(100%+10px)] z-[55] inline-block">
          <div class="w-[300px] sm:w-[330px] bg-white border border-gray-200 shadow-xl rounded-2xl p-4">
            <div class="flex items-start justify-between">
              <h3 class="font-semibold text-gray-900 text-sm leading-tight pr-2">
                {{ businessTitle }}
              </h3>
              <!-- <a href="#" class="text-gray-400 hover:text-gray-600" aria-label="Open in Maps">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                  <path d="M14 3h7v7m0-7L10 14" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" />
                </svg>
              </a> -->
            </div>

            <!-- <div class="flex items-center gap-1 mt-1">
              <div class="flex items-center">
                <template v-for="i in 5" :key="i">
                  <svg v-if="i <= Math.floor(rating)" class="text-amber-400" width="16" height="16" viewBox="0 0 24 24"
                    fill="currentColor">
                    <path
                      d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.62L12 2 9.19 8.62 2 9.24l5.46 4.73L5.82 21z" />
                  </svg>
                  <svg v-else class="text-amber-300" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"
                    opacity="0.5">
                    <path
                      d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.62L12 2 9.19 8.62 2 9.24l5.46 4.73L5.82 21z" />
                  </svg>
                </template>
</div>
<span class="text-xs text-gray-600">({{ reviewsCount }})</span>
</div> -->

            <!-- <select v-model="selectedKeyword"
              class="w-full text-sm border border-gray-300 rounded-md px-3 py-1.5 bg-white">
              <option v-for="k in keywords" :key="k" :value="k">{{ k }}</option>
            </select> -->

            <div class="mt-2">
              <div class="text-[11px] text-gray-500">Keyword Ranking Score</div>

              <div class="flex items-center gap-4 mt-2">
                <div class="flex-1">
                  <!-- <div class="text-md font-semibold text-red-600 leading-tight">
                    {{ notRankingPct }}% Not Ranking
                  </div> -->

                  <ul class="mt-2 space-y-1 text-[12px] text-gray-700">
                    <li class="flex items-center gap-2 text-xs">
                      <span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span>
                      Good - {{ goodPins }} pins ({{ goodPct }}%)
                    </li>
                    <li class="flex items-center gap-2 text-xs">
                      <span class="inline-block w-2 h-2 rounded-full bg-amber-500"></span>
                      Medium - {{ medPins }} pins ({{ medPct }}%)
                    </li>
                    <li class="flex items-center gap-2 text-xs">
                      <span class="inline-block w-2 h-2 rounded-full bg-orange-500"></span>
                      Bad - {{ badPins }} pins ({{ badPct }}%)
                    </li>
                    <!-- <li class="flex items-center gap-2 text-xs">
                      <span class="inline-block w-2 h-2 rounded-full bg-red-600"></span>
                      Not ranking - {{ notRanking }} pins ({{ notRankingPct }}%)
                    </li> -->
                  </ul>

                </div>

                <div class="shrink-0 relative w-28 h-28 rounded-full" :style="pieStyle">
                  <div class="absolute inset-3 bg-white rounded-full flex items-center justify-center">
                    <div class="text-center leading-tight">
                      <div class="text-[10px] text-gray-500">Avg Rank</div>
                      <div class="text-lg font-semibold text-gray-900">{{ avgRank }}</div>
                      <div class="text-[10px] text-gray-500">Pts: {{ totalPins }}</div>
                    </div>
                  </div>
                </div>

              </div>
            </div>

            <!-- <div class="mt-3 flex items-center gap-2">
              <button
                class="flex items-center gap-1.5 px-3 py-1.5 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50 text-sm">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                  <path d="M4 12v7a1 1 0 001 1h14a1 1 0 001-1v-7M16 6l-4-4-4 4M12 2v14" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                Share
              </button>
              <button
                class="flex items-center gap-1.5 px-3 py-1.5 rounded-md bg-gray-900 text-white hover:bg-gray-800 text-sm">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                  <path d="M14 2H6a2 2 0 00-2 2v16l4-4h10a2 2 0 002-2V8l-6-6z" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                Get PDF
              </button>
            </div> -->

            <!-- <div class="mt-2 text-[11px] text-gray-500">
              Click on heatmap pins to view Google Results
            </div> -->
          </div>
        </aside>
        <!-- ====== /SUMMARY CARD ====== -->
      </div>
      <!-- /relative anchor -->
    </div>
  </div>

  <CompetitorsModal :open="modalOpen" :center="modalCenter" :items="modalData" :keyword="currentKeyword"
    @close="modalOpen = false" />
</template>

<script setup>
import { ref, computed, watch, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";
import CustomGoogleMap from "./GoogleMapsVIew.vue";
import CompetitorsModal from "../../../common/CompetitorsModal.vue";
import { useHeatmapStore } from "../../../../store/heatMap";
import { handleResponse } from "../../../../services/responseHandler";
import apiService from "../../../../services/apiService";
import { useNetworkStore } from "@/store/network";
import { useBusinessStore } from "../../../../store/useBusinessStore";
import { useAuthStore } from "@/store/auth";


const props = defineProps({
  fullscreen: {
    type: Boolean,
    default: true, // keep old behavior
  },
    showRankingBox: {
    type: Boolean,
    default: true, // show by default
  },
    height: {
    type: [String, Number],
    default: "520px", // default height
  },
    heatmapId: {
    type: [String, Number],
    default: null,
  },
})

// Store setup
const router = useRouter();
const route = useRoute();
const heatmapStore = useHeatmapStore();
const network = useNetworkStore();
// Base UI State
const modalOpen = ref(false);
const modalCenter = ref({});
const modalData = ref([])
// Use latest report only
const report = computed(() => heatmapStore.lastCreated || {});

const heatmap = computed(() => report.value?.heatmap_data || {});
const summary = computed(() => heatmap.value?.summary || {});
const gridPoints = computed(() => heatmap.value?.grid_points || []);
const gridUrl = computed(() => heatmap.value?.grid_url || null);
const currentKeyword = computed(() => report.value?.keyword || "");
const keywords = computed(() => [currentKeyword.value]);
const selectedKeyword = ref("");

// Business details
const user = JSON.parse(localStorage.getItem("user") || "{}");
const businessAddress = user?.business_address;
const businessStore = useBusinessStore();
const authStore = useAuthStore();


watch(currentKeyword, (v) => {
  selectedKeyword.value = v;
}, { immediate: true });


const firstBusiness = computed(() => {
  return (businessStore.businesses && businessStore.businesses[0]) || {};
});

const displayedBusinessName = computed(() =>
  firstBusiness.value.title ||
  "—"
);


const businessTitle = displayedBusinessName;
const rating = ref(0);
const reviewsCount = ref(0);

// Derived Calculations
const totalPins = computed(() => summary.value.num_points || gridPoints.value.length || 0);
const goodPins = computed(() => summary.value.num_high_ranking_points || 0);
const medPins = computed(() => summary.value.num_med_ranking_points || 0);
const badPins = computed(() => summary.value.num_low_ranking_points || 0);
const notRanking = computed(() =>
  Math.max(0, totalPins.value - (goodPins.value + medPins.value + badPins.value))
);
const pct = (n) => (totalPins.value ? Math.round((n / totalPins.value) * 100) : 0);
const notRankingPct = computed(() => pct(notRanking.value));

const gaugeStyle = computed(() => ({
  background: `conic-gradient(rgb(220 38 38) ${notRankingPct.value * 3.6
    }deg, rgb(229 231 235) 0)`,
}));

const center = computed(() => {
  const pts = gridPoints.value
  if (!pts?.length) return { lat: 36.6094, lng: -79.7441 }

  let minLat = +Infinity, maxLat = -Infinity
  let minLng = +Infinity, maxLng = -Infinity
  for (const p of pts) {
    if (p.latitude < minLat) minLat = p.latitude
    if (p.latitude > maxLat) maxLat = p.latitude
    if (p.longitude < minLng) minLng = p.longitude
    if (p.longitude > maxLng) maxLng = p.longitude
  }

  return {
    lat: (minLat + maxLat) / 2,
    lng: (minLng + maxLng) / 2,
  }
})


const apiMarkers = computed(() =>
  gridPoints.value.map((p) => ({
    id: p.point_id,
    lat: p.latitude,
    lng: p.longitude,
    rank: p.rank,
  }))
);

// Average rank straight from summary
const avgRank = computed(() => {
  const v = summary.value?.avg_rank;
  return typeof v === "number" && isFinite(v) ? v.toFixed(1) : "—";
});

const goodPct = computed(() => pct(goodPins.value));
const medPct = computed(() => pct(medPins.value));
const badPct = computed(() => pct(badPins.value));

const pieStyle = computed(() => {
  const g = goodPct.value * 3.6;
  const m = medPct.value * 3.6;
  const b = badPct.value * 3.6;
  const nr = notRankingPct.value * 3.6;

  const gEnd = g;
  const mEnd = g + m;
  const bEnd = g + m + b;
  const nrEnd = g + m + b + nr;

  return {
    background: `conic-gradient(
      #10B981 0deg ${gEnd}deg,
      #F59E0B ${gEnd}deg ${mEnd}deg,
      #F97316 ${mEnd}deg ${bEnd}deg,
      #DC2626 ${bEnd}deg ${nrEnd}deg
    )`,
  };
});


// Static UI
const area = 1256.64;
const refreshFrequency = ref("Monthly");
const timeRange = ref("All Time");
const formattedDate = computed(() => formatWithOrdinal(new Date()));
const timeline = ref([
  {
    label: formatWithOrdinal(
      new Date(new Date().setMonth(new Date().getMonth() - 1))
    ),
  },
  { label: formatWithOrdinal(new Date()) },
]);
function formatWithOrdinal(d) {
  const day = d.getDate();
  const v = day % 100;
  const suffix =
    v > 10 && v < 20
      ? "th"
      : ["th", "st", "nd", "rd"][Math.min(day % 10, 4)] || "th";
  const month = d.toLocaleString("en-US", { month: "short" });
  const year = d.getFullYear();
  return `${day}${suffix} ${month} ${year}`;
}


// Events
async function onGridDotClick({ lat, lng, point_id }) {
  const payload = {
    keyword_id: report.value.keyword_id,
    report_id: report.value.report_id,
    run_id: heatmap.value.run_id,
    point_id
  }
  try {
    const pointCompetitorsResponse = await handleResponse(
      apiService.getPointCompetitors(payload)
    );
    if (!pointCompetitorsResponse?.success) {
      network.setError(pointCompetitorsResponse?.error || pointCompetitorsResponse?.message, {
        headline: "Error",
        autoHideMs: 3000,
      });
      return;
    }
    modalData.value = pointCompetitorsResponse?.data?.data?.competitors
    modalCenter.value = { lat, lng };
    modalOpen.value = true;
  }
  catch (err) {

  }
  finally {

  }
}
function goBack() {
  router.back();
}
function editHeatmap() { }
function goPrev() { }
function goNext() { }
function refreshNow() { }
function compareDates() { }

onMounted(async () => {
  businessStore.loadFromCache();

  if (props.heatmapId) {
    await loadHeatmapById(props.heatmapId);
    return;
  }

  const runId = route.params?.id;
  if (runId) {
    await loadHeatmapById(runId);
  }
  console.log("Route param runId:", runId);
  if (!runId) return;

  try {
    const res = await handleResponse(apiService.getHeatMapReport(String(runId)));
    if (!res?.success) {
      network.setError(res?.message || "Failed to fetch heatmap.", {
        headline: "Load error",
        autoHideMs: 3000,
      });
      return;
    }

    const data = res?.data?.data || {};

    console.log("Fetched heatmap report data:", data);

    heatmapStore.addReport(data, {
      report_id: data?.heatmap_data?.run_id || data?.run_id || null,
      business_name: user?.business_name || "—",
      lastScan:
        data?.heatmap_data?.end_date ||
        data?.heatmap_data?.start_date ||
        new Date().toISOString().slice(0, 10),
      settings: `${data?.grid_size || ""}, ${data?.grid_spacing || ""}`,
      tracking_id: String(runId),
    });
  } catch (e) {
    network.setError("Unable to load run details.", {
      headline: "Network error",
      autoHideMs: 3000,
    });
  }
});


const gridSizeN = computed(() => {
  const raw = report.value?.grid_size || '3x3'
  const n = parseInt(String(raw).split('x')[0], 10)
  return Number.isFinite(n) ? n : 3
})

const gridSpacingMi = computed(() => {
  const raw = report.value?.grid_spacing || '3mi'
  const m = parseFloat(String(raw).replace(/mi/i, ''))
  return Number.isFinite(m) ? m : 1
})

const baseRadiusMi = computed(() => {
  const halfSpan = ((gridSizeN.value - 1) / 2) * gridSpacingMi.value
  return halfSpan * Math.SQRT2
})

const circlePadMiles = computed(() => {
  const pctPad = baseRadiusMi.value * 0.22  
  const minPad = gridSpacingMi.value * 0.4     
  return Math.max(pctPad, minPad)
})

const scanRadiusMiles = computed(() => baseRadiusMi.value) 


async function loadHeatmapById(runId) {
  if (!runId) {
    return;
  }

  try {
    const res = await handleResponse(apiService.getHeatMapReport(String(runId)));
    if (!res?.success) {
      network.setError(res?.message || "Failed to fetch heatmap.", {
        headline: "Load error",
        autoHideMs: 3000,
      });
      return;
    }

    const data = res?.data?.data || {};

    heatmapStore.addReport(data, {
      report_id: data?.heatmap_data?.run_id || data?.run_id || null,
      business_name: user?.business_name || "—",
      lastScan:
        data?.heatmap_data?.end_date ||
        data?.heatmap_data?.start_date ||
        new Date().toISOString().slice(0, 10),
      settings: `${data?.grid_size || ""}, ${data?.grid_spacing || ""}`,
      tracking_id: String(runId),
    });
  } catch (e) {
    console.error("Failed to load heatmap:", e);
    network.setError("Unable to load heatmap details.", {
      headline: "Network error",
      autoHideMs: 3000,
    });
  } finally {
    isLoadingHeatmap.value = false;
  }
}

watch(() => props.heatmapId, (newId) => {
  if (newId) {
    loadHeatmapById(newId);
  }
}, { immediate: true });
</script>


<style scoped>
/* no extra styles needed */
</style>
