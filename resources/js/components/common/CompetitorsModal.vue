<script setup>
import { ref, computed, onMounted, onBeforeUnmount, nextTick, watch } from 'vue'
import CustomGoogleMap from '../common/CustomGoogleMap.vue'
import StarRatingDisplay from '../svg/StarRatingDisplay.vue';
import GoogleMapsVIew from '../modules/gbp-galactic/seoHeatmap/GoogleMapsVIew.vue';
import { useHeatmapStore } from '../../store/heatMap';
import { handleResponse } from '../../services/responseHandler';
import apiService from '../../services/apiService';
import { useNetworkStore } from "@/store/network";

const props = defineProps({
    open: { type: Boolean, default: false },
    keyword: { type: String, default: 'Best electrical services near me' },
    center: { type: Object, default: () => ({ lat: 36.6931, lng: -79.8043 }) },
    items: { type: Array, default: () => ([]) },
})
const emit = defineEmits(['close'])


// Comparison modal state
const showComparison = ref(false)
const isLoadingComparison = ref(false)
const selectedCompetitor = ref(null)
const heatmapStore = useHeatmapStore();
const report = computed(() => heatmapStore.lastCreated || {});
const heatmap = computed(() => report.value?.heatmap_data || {});
const network = useNetworkStore();
const user = JSON.parse(localStorage.getItem("user") || "{}");

const yourBusiness = computed(() => {
    const total = heatmap.value?.summary?.num_points ?? heatmap.value?.grid_point?.length ?? 0;
    const good = heatmap.value?.summary?.num_high_ranking_points ?? 0;
    const medium = heatmap.value?.summary?.num_med_ranking_points ?? 0;
    const bad = heatmap.value?.summary?.num_low_ranking_points ?? 0;
    const notRanking = Math.max(0, Number(total) - (Number(good) + Number(medium) + Number(bad)));
    return {
        name: user?.business_name ?? '',
        rating: Number(report.value?.rating ?? 0),
        reviews: Number(report.value?.reviews ?? 0),
        address: user?.business_address ?? '',
        rankings: {
            total: Number(total),
            good: Number(good),
            medium: Number(medium),
            bad: Number(bad),
            notRanking: Number(notRanking)
        },
    };
});

// Derived
const coordText = computed(() => `${props.center.lat.toFixed(4)}, ${props.center.lng.toFixed(4)}`)

// Use the point's lat/lng as the circle center (from your "point competitors" API)
const pointCenter = computed(() => {
    const lat = Number(props?.center?.lat ?? report.value?.point_latitude ?? heatmap.value?.latitude)
    const lng = Number(props?.center?.lng ?? report.value?.point_longitude ?? heatmap.value?.longitude)
    return (Number.isFinite(lat) && Number.isFinite(lng)) ? { lat, lng } : null
})

// Build competitor markers (coerce strings → numbers, drop invalids)
const markers = computed(() =>
    (props.items || [])
        .map(i => ({
            id: i.cid ?? i.id,
            lat: Number(i.latitude),
            lng: Number(i.longitude),
            rank: Number(i.rank_position ?? i.rank),
            label: String(i.rank_position ?? i.rank ?? ''),
            color: '#cf1020' // red ring look; can tweak
        }))
        .filter(m => Number.isFinite(m.lat) && Number.isFinite(m.lng))
)

const competitorMarker = ref([])
const competitorCenter = computed(() => {
    const c = selectedCompetitor.value
    const pts = (c?.grid_points || []).filter(p =>
        Number.isFinite(Number(p.latitude)) && Number.isFinite(Number(p.longitude))
    )
    if (pts.length) {
        const lat = pts.reduce((s, p) => s + Number(p.latitude), 0) / pts.length
        const lng = pts.reduce((s, p) => s + Number(p.longitude), 0) / pts.length
        return { lat, lng }
    }
    if (Number.isFinite(Number(c?.latitude)) && Number.isFinite(Number(c?.longitude))) {
        return { lat: Number(c.latitude), lng: Number(c.longitude) }
    }
    return null
})

const yourMarker = computed(() =>
    (heatmap.value?.grid_points || [])
        .map(p => ({
            id: p.point_id,
            lat: Number(p.latitude),
            lng: Number(p.longitude),
            rank: Number(p.rank),
            label: String(p.rank)
        }))
        .filter(m => Number.isFinite(m.lat) && Number.isFinite(m.lng))
);
// Actions
async function handleCompare(competitor) {
    const payload = {
        keyword_id: report.value.keyword_id,
        report_id: report.value.report_id,
        run_id: heatmap.value.run_id,
        cid: competitor.cid
    }
    try {
        isLoadingComparison.value = true
        const competitorsResponse = await handleResponse(
            apiService.getCompetitorDetails(payload)
        );
        if (!competitorsResponse?.success) {
            network.setError(competitorsResponse?.error || competitorsResponse?.message, {
                headline: "Error",
                autoHideMs: 3000,
            });
            return;
        }
        const competitorData = competitorsResponse?.data?.data;
        const total = competitorData?.summary?.num_points ?? competitorData?.grid_point?.length ?? 0;
        const good = competitorData?.summary?.num_high_ranking_points ?? 0;
        const medium = competitorData?.summary?.num_med_ranking_points ?? 0;
        const bad = competitorData?.summary?.num_low_ranking_points ?? 0;
        const notRanking = Math.max(0, Number(total) - (Number(good) + Number(medium) + Number(bad)));
        selectedCompetitor.value = {
            ...competitorsResponse?.data?.data,
            ...competitor,
            rankings: {
                total: Number(total),
                good: Number(good),
                medium: Number(medium),
                bad: Number(bad),
                notRanking: Number(notRanking)
            }
        }
        selectedCompetitor.value.latitude = Number(selectedCompetitor.value.latitude ?? competitor.latitude ?? NaN);
        selectedCompetitor.value.longitude = Number(selectedCompetitor.value.longitude ?? competitor.longitude ?? NaN);
        competitorMarker.value = (selectedCompetitor.value.grid_points ?? []).map((p, idx) => ({
            id: p.point_id ?? `cpt-${idx}`,
            lat: Number(p.latitude),
            lng: Number(p.longitude),
            rank: Number(p.rank),
            label: String(p.rank)
        }))
        showComparison.value = true;
    }
    catch (e) { }
    finally {
        isLoadingComparison.value = false
    }
}

function closeComparison() {
    showComparison.value = false
    selectedCompetitor.value = null
}

// Helpers
function calculatePercentage(value, total) {
    return total ? Math.round((value / total) * 100) : 0
}

function getRankingStats(biz) {
    const b = biz && biz.rankings ? biz : { rankings: { total: 0, good: 0, medium: 0, bad: 0, notRanking: 0 } };
    const total = b.rankings.total ?? 0;
    return {
        good: { count: b.rankings.good ?? 0, percent: calculatePercentage(b.rankings.good ?? 0, total) },
        medium: { count: b.rankings.medium ?? 0, percent: calculatePercentage(b.rankings.medium ?? 0, total) },
        bad: { count: b.rankings.bad ?? 0, percent: calculatePercentage(b.rankings.bad ?? 0, total) },
        notRanking: { count: b.rankings.notRanking ?? 0, percent: calculatePercentage(b.rankings.notRanking ?? 0, total) }
    }
}

function createConicGradient(stats) {
    let gradientParts = []
    let currentAngle = 0
    const colors = {
        good: 'rgb(34 197 94)',
        medium: 'rgb(251 191 36)',
        bad: 'rgb(251 146 60)',
        notRanking: 'rgb(220 38 38)'
    }
    Object.entries(stats).forEach(([key, data]) => {
        if (data.percent > 0) {
            const end = currentAngle + (data.percent * 3.6)
            gradientParts.push(`${colors[key]} ${currentAngle}deg ${end}deg`)
            currentAngle = end
        }
    })
    return `conic-gradient(${gradientParts.join(', ')})`
}

// Keyboard
function onEsc(e) {
    if (e.key === 'Escape') {
        if (showComparison.value) closeComparison()
        else emit('close')
    }
}

onMounted(() => window.addEventListener('keydown', onEsc))
onBeforeUnmount(() => window.removeEventListener('keydown', onEsc))

// Reset when reopened
watch(() => props.open, (v) => {
    if (v) {
        showComparison.value = false
        isLoadingComparison.value = false
        selectedCompetitor.value = null
    }
})



// comparison heatmaps
const yourCenter = computed(() => {
    const pts = heatmap.value?.grid_points || [];
    if (!pts.length) return null;
    const lat = pts.reduce((s, p) => s + Number(p.latitude || 0), 0) / pts.length;
    const lng = pts.reduce((s, p) => s + Number(p.longitude || 0), 0) / pts.length;
    return { lat, lng };
});

// --- Avg rank & points (from store summary) ---
const avgRankValue = computed(() =>
    Number(heatmap.value?.summary?.avg_rank ?? NaN)
)
const totalPins = computed(() =>
    Number(heatmap.value?.summary?.num_points ?? (heatmap.value?.grid_points?.length ?? 0))
)

// --- Haversine (miles) + dynamic scan radius to fit all pins ---
function toRad(v) { return (v * Math.PI) / 180 }
function haversineMiles(a, b) {
    const R = 3958.7613; // miles
    const dLat = toRad(b.lat - a.lat)
    const dLng = toRad(b.lng - a.lng)
    const lat1 = toRad(a.lat), lat2 = toRad(b.lat)
    const h = Math.sin(dLat / 2) ** 2 + Math.cos(lat1) * Math.cos(lat2) * Math.sin(dLng / 2) ** 2
    return 2 * R * Math.asin(Math.sqrt(h))
}
const yourScanMiles = computed(() => {
    const center = yourCenter.value
    const pts = yourMarker.value
    if (!center || !pts?.length) return 5 // sensible fallback
    const maxMi = Math.max(...pts.map(p => haversineMiles(center, { lat: p.lat, lng: p.lng })))
    return maxMi * 1.15 || 1 // +15% padding, min 1 mile
})



const competitorAvgRank = computed(() =>
    Number(selectedCompetitor.value?.summary?.avg_rank ?? NaN)
)
const competitorTotalPins = computed(() =>
    Number(selectedCompetitor.value?.summary?.num_points ??
        (selectedCompetitor.value?.grid_points?.length ?? 0))
)

const competitorScanMiles = computed(() => {
    const center = competitorCenter.value
    const pts = competitorMarker.value
    if (!center || !pts?.length) return 5
    const maxMi = Math.max(...pts.map(p => haversineMiles(center, { lat: p.lat, lng: p.lng })))
    return maxMi * 1.15 || 1
})

</script>

<template>
    <!-- Main Competitors Modal -->
    <div v-if="open && !showComparison" class="fixed inset-0 z-[200]">
        <div class="absolute inset-0 bg-black/50" @click="emit('close')"></div>

        <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2
               w-[850px]  xl:w-[1200px] h-[720px] bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="flex items-start justify-between px-6 pt-5 pb-3">
                <h2 class="text-xl font-semibold text-gray-900">
                    Competitor's positions for <span class="italic">"{{ keyword }}"</span>
                </h2>
                <button class="p-2 rounded-full hover:bg-gray-100" @click="emit('close')" aria-label="Close">✕</button>
            </div>

            <div class="px-6 text-[13px] text-gray-600">
                Results from location <span class="text-blue-600 font-medium">{{ coordText }}</span>.
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6 p-4 md:p-6 h-[calc(100%-102px)]">
                <!-- Left list -->
                <div class="h-full overflow-y-auto pr-2 space-y-3">
                    <div v-for="biz in items" :key="biz.cid || biz.id || biz.rank_position"
                        class="flex items-start gap-3 p-3 rounded-xl border border-gray-200 shadow-sm">
                        <div class="shrink-0">
                            <div
                                class="w-6 h-6 rounded-full bg-emerald-500 text-white text-xs font-bold flex items-center justify-center">
                                {{ biz.rank_position ?? biz.rank }} </div>
                        </div>
                        <div class="flex-1 space-y-1 min-w-0">
                            <div class="text-[15px] font-medium text-blue-500 truncate"> {{ biz.business_name ??
                                biz.name }}
                                <a class="ml-2 text-xs text-gray-400 hover:text-gray-600" :href="biz?.profile_url"
                                    target="_blank" rel="noreferrer">
                                    View on maps
                                </a>
                            </div>
                            <!-- <div class="text-[12px] text-gray-600">{{ biz.addr }}</div> -->
                            <!-- <div class="mt-1 text-[12px] text-amber-500 flex  items-center gap-2">
                                <span class=" font-bold ">{{ biz.review_rating }}</span>
                                <StarRatingDisplay :rating="biz.review_rating" />
                                <span class="text-gray-500"> ({{ biz.num_reviews || '-' }})</span>
                            </div> -->
                        </div>
                        <button v-if="!biz.is_customer_business"
                            class="px-3 py-1.5 text-[12px] rounded-md border border-gray-300 hover:bg-gray-50"
                            @click="handleCompare(biz)">
                            Compare
                        </button>
                        <span v-else class="px-2 py-1 text-[12px] rounded-md bg-gray-100 text-gray-600">
                            You / Own business
                        </span>
                    </div>
                </div>

                <!-- Right map -->
                <div class="h-64 md:h-full w-full">
                    <GoogleMapsVIew class="w-full h-full rounded-xl" :address="''"
                        :center-lat-lng="pointCenter || { lat: center.lat, lng: center.lng }" :is-interactable="true"
                        :is-marker="false" :show-scan-circle="false" :pixel-radius="300" :zoom="7" :pin-scale="1"
                        :grid-spacing-px="60" :markers="markers" />
                </div>
            </div>
        </div>
    </div>

    <!-- Comparison Modal -->
    <div v-if="showComparison" class="fixed inset-0 z-[250]">
        <div class="absolute inset-0 bg-black/60" @click="closeComparison"></div>

        <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2
               w-[850px] xl:w-[1200px] h-[820px] bg-white rounded-2xl shadow-2xl overflow-y-auto">
            <!-- Header -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <div class="flex items-center gap-4">
                    <button class="flex items-center mt-1 text-sm gap-2 text-gray-600 hover:text-gray-900"
                        @click="closeComparison">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                            <path d="M15 19l-7-7 7-7" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                        Back to competitors
                    </button>
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between gap-3 mt-3 px-6">
                    <h2 class="text-xl font-semibold text-gray-900">
                        Local SEO Showdown for "{{ keyword }}"
                    </h2>
                    <!-- <div class="flex gap-3">
                        <button
                            class="px-4 py-2 text-sm bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 flex items-center gap-2">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                <path d="M8 7v8m0 0l-4-4m4 4l4-4M16 17v-8m0 0l-4 4m4-4l4 4" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" />
                            </svg>
                            Share Report
                        </button>
                        <button
                            class="px-4 py-2 text-sm bg-gray-900 text-white rounded-lg hover:bg-gray-800 flex items-center gap-2">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                <path d="M12 2v9l4-4M8 7l4 4M3 12v7a2 2 0 002 2h14a2 2 0 002-2v-7" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" />
                            </svg>
                            Get PDF
                        </button>
                    </div> -->
                </div>
            </div>

            <div class="text-xs text-gray-600 border-b border-gray-100 px-6">
                Direct comparison between you and the selected competitor, in terms of Google search placement
                within the selected geographic area, using the specified search query.
            </div>

            <!-- Loading -->
            <div v-if="isLoadingComparison" class="flex items-center justify-center h-[calc(100%-140px)]">
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 mb-4">
                        <svg class="animate-spin" width="64" height="64" viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="12" r="10" stroke="#e5e7eb" stroke-width="3" />
                            <path d="M12 2a10 10 0 019.54 7" stroke="#3b82f6" stroke-width="3" stroke-linecap="round" />
                        </svg>
                    </div>
                    <div class="text-gray-600 font-medium">Loading competitor heatmap...</div>
                </div>
            </div>

            <!-- Comparison Content -->
            <div v-else class="grid grid-cols-2 gap-6 p-6 h-[calc(100%-120px)]">

                <!-- Your Business - Map with Overlay -->
                <div class="relative h-full rounded-xl overflow-hidden border border-gray-200 shadow-lg">
                    <GoogleMapsVIew class="absolute inset-0 w-full h-full" :address="''"
                        :center-lat-lng="yourCenter || pointCenter" :is-interactable="true" :is-marker="false"
                        :show-scan-circle="false" :grid-enabled="false" :pixel-radius="300" :zoom="9.5" :pin-scale="1.3"
                        :markers="yourMarker" />

                    <div class="absolute top-1 left-2 z-10 pointer-events-none">
                        <div
                            class="bg-white/85 backdrop-blur-md rounded-xl p-4 shadow-lg pointer-events-auto max-w-[350px]">
                            <div class="flex items-start justify-between">
                                <div>
                                    <h3 class="font-semibold text-gray-900 text-lg">{{ yourBusiness.name }}</h3>
                                    <span
                                        class="inline-flex px-2 py-0.5 bg-gray-100 text-gray-700 text-xs font-medium rounded">Own
                                        Business</span>
                                    <!-- <div class="flex items-center gap-2 mt-1">
                                        <span
                                            class="inline-flex px-2 py-0.5 bg-blue-100 text-blue-700 text-xs font-medium rounded">You</span>
                                        <div class="flex items-center gap-1">
                                            <span class="text-amber-400 text-sm">⭐</span>
                                            <span class="text-sm font-medium">{{ yourBusiness.rating }}</span>
                                            <span class="text-sm text-gray-500">({{ yourBusiness.reviews }})</span>
                                        </div>
                                    </div> -->
                                </div>
                            </div>

                            <div class="flex items-center gap-4">
                                <ul class="space-y-1.5 text-xs">
                                    <li class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                        <span class="text-gray-600">Good - {{ getRankingStats(yourBusiness)?.good?.count
                                        }} pins</span>
                                        <span class="text-gray-500">({{ getRankingStats(yourBusiness)?.good.percent
                                        }}%)</span>
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-yellow-400"></span>
                                        <span class="text-gray-600">Medium - {{
                                            getRankingStats(yourBusiness)?.medium.count }} pins</span>
                                        <span class="text-gray-500">({{ getRankingStats(yourBusiness)?.medium.percent
                                        }}%)</span>
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-orange-400"></span>
                                        <span class="text-gray-600">Bad - {{ getRankingStats(yourBusiness)?.bad.count }}
                                            pins</span>
                                        <span class="text-gray-500">({{ getRankingStats(yourBusiness)?.bad.percent
                                        }}%)</span>
                                    </li>
                                    <!-- <li class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-red-600"></span>
                                        <span class="text-gray-600">Not ranking - {{
                                            getRankingStats(yourBusiness)?.notRanking.count }} pins</span>
                                        <span class="text-gray-500">({{
                                            getRankingStats(yourBusiness)?.notRanking.percent
                                            }}%)</span>
                                    </li> -->
                                </ul>

                                <div class="relative w-28 h-28 rounded-full shrink-0"
                                    :style="{ background: 'conic-gradient(#F97316 0 360deg)' }">
                                    <div
                                        class="absolute inset-3 bg-white rounded-full flex items-center justify-center">
                                        <div class="text-center leading-tight">
                                            <div class="text-[10px] text-gray-500">Avg Rank</div>
                                            <div class="text-lg font-semibold text-gray-900">
                                                {{ Number.isFinite(avgRankValue) ? avgRankValue.toFixed(1) : '—' }}
                                            </div>
                                            <div class="text-[10px] text-gray-500">Pts: {{ totalPins }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>


                <!-- Competitor - Map with Overlay -->
                <div class="relative h-full rounded-xl overflow-hidden border border-gray-200 shadow-lg">
                    <GoogleMapsVIew v-if="competitorCenter" class="absolute inset-0 w-full h-full" :address="''"
                        :center-lat-lng="competitorCenter" :is-interactable="true" :is-marker="false"
                        :show-scan-circle="false" :grid-enabled="false" :pixel-radius="300"
                        :scan-radius-miles="competitorScanMiles" :zoom="9.5" :pin-scale="1.3"
                        :markers="competitorMarker" />
                    <div v-else class="p-4 text-sm text-gray-500">No competitor location yet…</div>

                    <div class="absolute top-1 left-2 z-10 pointer-events-none">
                        <div
                            class="bg-white/85 backdrop-blur-md rounded-xl p-4 shadow-lg pointer-events-auto max-w-[300px]">
                            <div class="flex items-start justify-between mb-3">
                                <div>
                                    <h3 class="font-semibold text-gray-900 text-lg">
                                        {{ selectedCompetitor?.business_name ?? selectedCompetitor?.name ?? '—' }}
                                    </h3>
                                    <div class="flex items-center gap-2 mt-1">
                                        <span
                                            class="inline-flex px-2 py-0.5 bg-gray-100 text-gray-700 text-xs font-medium rounded">Competitor</span>

                                        <!-- <div class="flex items-center gap-1">
                                            <span class="text-amber-400 text-sm">⭐</span>
                                            <span class="text-sm font-medium">{{ selectedCompetitor?.review_rating || 0
                                                }}</span>
                                            <span class="text-sm text-gray-500">({{ selectedCompetitor?.num_reviews || 0
                                                }})</span>
                                        </div> -->
                                    </div>
                                    <div class="text-xs text-gray-500 mt-0.5">{{ selectedCompetitor?.address }}</div>
                                </div>
                            </div>

                            <div class="flex items-center gap-4">
                                <ul class="space-y-1.5 text-xs">
                                    <li class="flex items-center gap-2">
                                        <span class="text-gray-600">
                                            Average rank - {{ Number.isFinite(competitorAvgRank) ?
                                                competitorAvgRank.toFixed(1) :
                                                '—' }}

                                        </span>
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <span class="text-gray-600">
                                            Total Num Points - {{ competitorTotalPins }}

                                        </span>
                                    </li>
                                    <!-- <li class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                        <span class="text-gray-600">
                                            Good - {{ getRankingStats(selectedCompetitor || yourBusiness).good.count }}
                                            pins
                                        </span>
                                        <span class="text-gray-500">
                                            ({{ getRankingStats(selectedCompetitor || yourBusiness).good.percent }}%)
                                        </span>
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-yellow-400"></span>
                                        <span class="text-gray-600">
                                            Medium - {{ getRankingStats(selectedCompetitor || yourBusiness).medium.count
                                            }} pins
                                        </span>
                                        <span class="text-gray-500">
                                            ({{ getRankingStats(selectedCompetitor || yourBusiness).medium.percent }}%)
                                        </span>
                                    </li>
                                    <li class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-orange-400"></span>
                                        <span class="text-gray-600">
                                            Bad - {{ getRankingStats(selectedCompetitor || yourBusiness).bad.count }}
                                            pins
                                        </span>
                                        <span class="text-gray-500">
                                            ({{ getRankingStats(selectedCompetitor || yourBusiness).bad.percent }}%)
                                        </span>
                                    </li> -->
                                    <!-- <li class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-red-600"></span>
                                        <span class="text-gray-600">
                                            Not ranking - {{ getRankingStats(selectedCompetitor ||
                                                yourBusiness).notRanking.count }} pins
                                        </span>
                                        <span class="text-gray-500">
                                            ({{ getRankingStats(selectedCompetitor || yourBusiness).notRanking.percent
                                            }}%)
                                        </span>
                                    </li> -->
                                </ul>

                                <!-- <div class="relative w-28 h-28 rounded-full shrink-0"
                                    :style="{ background: 'conic-gradient(#F97316 0 360deg)' }">
                                    <div
                                        class="absolute inset-3 bg-white rounded-full flex items-center justify-center">
                                        <div class="text-center leading-tight">
                                            <div class="text-[10px] text-gray-500">Avg Rank</div>
                                            <div class="text-lg font-semibold text-gray-900">
                                                {{ Number.isFinite(competitorAvgRank) ? competitorAvgRank.toFixed(1) :
                                                    '—' }}
                                            </div>
                                            <div class="text-[10px] text-gray-500">Pts: {{ competitorTotalPins }}</div>
                                        </div>
                                    </div>
                                </div> -->
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>
</template>

<style scoped>
.animate-spin {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from {
        transform: rotate(0deg);
    }

    to {
        transform: rotate(360deg);
    }
}
</style>