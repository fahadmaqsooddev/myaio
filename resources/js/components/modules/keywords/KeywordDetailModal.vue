<template>
    <!-- Backdrop -->
    <Transition name="fade" @after-enter="onAfterEnter">
        <div v-if="isOpen" class="fixed inset-0 bg-black/50 z-40" @click="$emit('close')" />
    </Transition>

    <!-- Modal -->
    <Transition name="slide">
        <div v-if="isOpen"
            class="fixed right-0 top-0 h-full w-full max-w-7xl bg-[#131327] shadow-xl z-50 overflow-y-auto p-6">
            <div class="h-full flex flex-col gap-4">
                <!-- Tabs -->
                <div class="flex items-center justify-between">
                    <div class="flex">
                        <button @click="activeTab = 'historical'" :class="[
                            'px-6 py-3 text-md border-b-2 transition-colors font-bold text-white',
                            activeTab === 'historical' ? 'border-[#B0B0B0]' : 'border-transparent hover:text-white'
                        ]">
                            Historical Data
                        </button>
                        <button @click="activeTab = 'serp'" :class="[
                            'px-6 py-3 text-md border-b-2 transition-colors font-bold text-white',
                            activeTab === 'serp' ? 'border-[#B0B0B0]' : 'border-transparent hover:text-white'
                        ]">
                            SERP Detail
                        </button>
                    </div>
                    <button @click="$emit('close')" class="text-gray-400 hover:text-black transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Content -->
                <div class="flex-1 overflow-y-auto">
                    <!-- =================== HISTORICAL =================== -->
                    <div v-if="activeTab === 'historical'" class="space-y-4">
                        <div class="flex flex-col mt-2">
                            <h2 class="text-xl font-semibold text-white">{{ keyword?.keyword || 'Keyword Details' }}
                            </h2>
                            <div v-if="error" class="mt-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                                <p class="text-red-600 text-sm">{{ error }}</p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <template v-if="loading">
                                    <div class="h-8 w-24 shimmer rounded-full"></div>
                                    <div class="h-8 w-32 shimmer rounded-full"></div>
                                </template>
                                <template v-else-if="keyword">
                                    <span v-if="detail?.currentMetrics?.cpc != null"
                                        class="inline-flex items-center px-3 py-1.5 rounded-full border-1 border-gray-800 bg-[#0B0B1F] text-[#EDEDEDCC] text-xs font-medium">
                                        CPC: <span class="ml-1 font-semibold">{{ formatUSD0(detail.currentMetrics.cpc)
                                            }}</span>
                                    </span>

                                    <span v-if="detail?.currentMetrics?.monthly_search_volume != null"
                                        class="inline-flex items-center px-3 py-1.5 rounded-full border-1 border-gray-800 bg-[#0B0B1F] text-[#EDEDEDCC] text-xs font-medium">
                                        Monthly SV: <span class="ml-1 font-semibold">{{
                                            formatInt(detail.currentMetrics.monthly_search_volume) }}</span>
                                    </span>
                                </template>
                            </div>

                            <!-- Metrics + Chart card -->
                            <div class="relative mt-4 bg-[#0B0B1F] rounded-[16px] border-1 border-gray-700">
                                <!-- Stat pills (top-left) -->


                                <!-- top-right action -->
                                <!-- <div class="absolute right-4 top-4 z-10">
                                    <button type="button"
                                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md border border-gray-300 bg-white text-sm text-white hover:bg-gray-50">
                                        Add site event
                                    </button>
                                </div> -->

                                <div class="absolute left-4 top-4 z-10 flex gap-3">
                                    <!-- Traffic -->
                                    <div
                                        class="relative bg-[#131327] rounded-lg border-1 border-gray-800 px-4 py-3 shadow-sm flex items-start gap-2">
                                        <span class="mt-1 w-2 h-2 rounded-full" style="background:#7C3AED"></span>
                                        <div>
                                            <div class="text-xs text-white">Traffic</div>
                                            <div class="flex items-baseline gap-2">
                                                <div class="text-xl font-semibold text-[#B0B0B0]">{{
                                                    histMetrics.traffic.value }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Impressions -->
                                    <div
                                        class="relative bg-[#131327] rounded-lg border-1 border-gray-800 px-4 py-3 shadow-sm flex items-start gap-2">
                                        <span class="mt-1 w-2 h-2 rounded-full" style="background:#2563EB"></span>
                                        <div>
                                            <div class="text-xs text-white">Impressions</div>
                                            <div class="flex items-baseline gap-2">
                                                <div class="text-xl font-semibold text-[#B0B0B0]">{{
                                                    histMetrics.impressions.value }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Historical Ranking -->
                                    <div
                                        class="relative bg-[#131327] rounded-lg border-1 border-gray-800 px-4 py-3 shadow-sm flex items-start gap-2">
                                        <span class="mt-1 w-2 h-2 rounded-full" style="background:#10B981"></span>
                                        <div>
                                            <div class="text-xs text-white">Avg. Position</div>
                                            <div class="flex items-baseline gap-2">
                                                <div class="text-xl font-semibold text-[#B0B0B0]">{{
                                                    histMetrics.rank.value }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Chart area (smaller height) -->
                                <div class="p-4 md:p-6 mt-32">
                                    <div class="relative" ref="histWrap">
                                        <div v-if="loading" class="absolute inset-0 flex items-center justify-center">
                                            <div class="flex flex-col items-center gap-2">
                                                <div
                                                    class="animate-spin rounded-full h-8 w-8 border-b-2 border-gray-400">
                                                </div>
                                                <span class="text-white text-sm mb-10">Loading chart...</span>
                                            </div>
                                        </div>
                                        <canvas v-show="!loading" ref="histChart"></canvas>
                                    </div>
                                </div>

                            </div>

                            <!-- ====== TABLE (static data) ====== -->
                            <div class="mt-4 bg-[#0B0B1F] rounded-xl border-1 border-gray-800 overflow-hidden">
                                <div class="relative w-full overflow-x-auto">
                                    <table class="w-full text-sm">
                                        <thead class="bg-[#19192D] text-white">
                                            <tr>
                                                <th class="px-4 py-3 text-left font-semibold">
                                                    <button class="inline-flex items-center gap-1"
                                                        @click="toggleSort('date')">
                                                        DATE
                                                        <span class="text-xs opacity-70">
                                                            <span v-if="sort.key !== 'date'">⇅</span>
                                                            <span v-else>{{ sort.dir === 'asc' ? '▲' : '▼' }}</span>
                                                        </span>
                                                    </button>
                                                </th>
                                                <th class="px-4 py-3 text-left font-semibold">
                                                    <button class="inline-flex items-center gap-1"
                                                        @click="toggleSort('position')">
                                                        POSITION
                                                        <span class="text-xs opacity-70">
                                                            <span v-if="sort.key !== 'position'">⇅</span>
                                                            <span v-else>{{ sort.dir === 'asc' ? '▲' : '▼' }}</span>
                                                        </span>
                                                    </button>
                                                </th>
                                                <th class="px-4 py-3 text-left font-semibold">
                                                    <button class="inline-flex items-center gap-1"
                                                        @click="toggleSort('traffic')">
                                                        TRAFFIC
                                                        <span class="text-xs opacity-70">
                                                            <span v-if="sort.key !== 'traffic'">⇅</span>
                                                            <span v-else>{{ sort.dir === 'asc' ? '▲' : '▼' }}</span>
                                                        </span>
                                                    </button>
                                                </th>
                                                <th class="px-4 py-3 text-left font-semibold">
                                                    <button class="inline-flex items-center gap-1"
                                                        @click="toggleSort('impressions')">
                                                        IMPRESSIONS
                                                        <span class="text-xs opacity-70">
                                                            <span v-if="sort.key !== 'impressions'">⇅</span>
                                                            <span v-else>{{ sort.dir === 'asc' ? '▲' : '▼' }}</span>
                                                        </span>
                                                    </button>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-if="loading">
                                                <tr v-for="i in 5" :key="'shimmer-' + i"
                                                    class="border-t border-gray-100">
                                                    <td class="px-4 py-3">
                                                        <div class="h-4 w-20 shimmer rounded"></div>
                                                    </td>
                                                    <td class="px-4 py-3">
                                                        <div class="h-4 w-12 shimmer rounded"></div>
                                                    </td>
                                                    <td class="px-4 py-3">
                                                        <div class="h-4 w-16 shimmer rounded"></div>
                                                    </td>
                                                    <td class="px-4 py-3">
                                                        <div class="h-4 w-20 shimmer rounded"></div>
                                                    </td>
                                                </tr>
                                            </template>

                                            <template v-else>
                                                <tr v-for="row in pagedRows" :key="row.date"
                                                    class="hover:bg-[#131327] cursor-pointer">
                                                    <td class="px-4 py-3 text-white">{{ row.date }}</td>

                                                    <td class="px-4 py-3">
                                                        <div class="flex items-center gap-2">
                                                            <svg viewBox="0 0 24 24" class="w-4 h-4"
                                                                :fill="row.position === 1 ? '#ffba18' : '#9CA3AF'">
                                                                <path
                                                                    d="M5 17h14l-1.5-8-4.5 3-3-6-3 6-4.5-3L5 17zm-1 2h16v2H4v-2z" />
                                                            </svg>
                                                            <span class="text-white">{{ row.position }}</span>
                                                        </div>
                                                    </td>

                                                    <td class="px-4 py-3">
                                                        <div class="flex items-center gap-2">
                                                            <span class="text-white">{{ row.traffic }}</span>
                                                        </div>
                                                    </td>

                                                    <td class="px-4 py-3">
                                                        <div class="flex items-center gap-2">
                                                            <span class="text-white">{{ formatInt(row.impressions)
                                                                }}</span>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </template>

                                        </tbody>
                                    </table>
                                </div>

                                <div
                                    class="flex items-center justify-between px-4 py-3 bg-[#131327]">
                                    <div class="text-xs text-white">
                                        {{ startIndex + 1 }}–{{ endIndex }} of {{ rows.length }} results shown
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <button class="px-2 py-1 text-xs border rounded disabled:opacity-40 text-white"
                                            :disabled="page === 1" @click="page = page - 1">
                                            Prev
                                        </button>

                                        <button v-for="p in visiblePages" :key="p"
                                            class="px-2 py-1 text-xs border rounded"
                                            :class="p === page ? 'text-white' : 'bg-transparent text-[#B0B0B0]'" @click="page = p">
                                            {{ p }}
                                        </button>

                                        <button class="px-2 py-1 text-xs border rounded disabled:opacity-40 text-white"
                                            :disabled="page === totalPages" @click="page = page + 1">
                                            Next
                                        </button>

                                        <div class="ml-4">
                                            <select v-model.number="perPage"
                                                class="bg-[#131327] border-1 border-gray-700 text-white rounded px-2 py-1 text-xs w-[100px]">
                                                <option :value="10">10 / page</option>
                                                <option :value="25">25 / page</option>
                                                <option :value="50">50 / page</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /TABLE -->
                        </div>
                    </div>

                    <!-- =================== SERP DETAIL (CARDS + CHART + GLOBAL SV) =================== -->
                    <div v-if="activeTab === 'serp'" class="space-y-4">
                        <div class="flex flex-col gap-1">
                            <div class="text-lg text-white font-semibold">
                                <span class="font-semibold text-white">{{ keyword?.keyword }}</span>
                            </div>
                            <div class="mt-1 text-sm text-white font-semibold flex items-center gap-2">
                                Search intent:
                                <span :class="['px-2 py-0.5 rounded-full text-xs font-medium', intentPill.class]">
                                    {{ searchIntentLabel }}
                                </span>
                            </div>
                        </div>

                        <!-- Cards -->
                        <!-- <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 mt-4">
                            <div class="bg-white rounded-xl border border-gray-200 p-4">
                                <div class="flex items-start justify-between">
                                    <div class="text-xs font-semibold text-black flex items-center gap-1">
                                        KEYWORD DIFFICULTY
                                        <div class="relative inline-block group">
                                            <span
                                                class="inline-flex items-center justify-center w-[18px] h-[18px] rounded-md bg-gray-300 text-white font-semibold shadow-sm ring-1 ring-black/5 select-none">?</span>
                                            <div
                                                class="pointer-events-none absolute left-1/2 top-6 -translate-x-1/2 z-20 whitespace-nowrap rounded-md bg-gray-900 px-2.5 py-1.5 text-xs text-white shadow-lg ring-1 ring-black/10 opacity-0 translate-y-1 scale-95 transition duration-150 group-hover:opacity-100 group-hover:translate-y-0 group-hover:scale-100">
                                                How hard it is to rank top-10 (0–100). Lower is easier.
                                                <span
                                                    class="absolute -top-1 left-1/2 -translate-x-1/2 w-2 h-2 bg-gray-900 rotate-45"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-2 flex items-start gap-4">
                                    <div class="flex-1">
                                        <div class="text-lg font-semibold text-white">{{ kd.label }}</div>
                                        <p class="text-[14px] leading-snug text-black mt-2">
                                            This keyword is somewhat competitive and harder to rank for. Websites with
                                            lower DR should consider a different
                                            keyword.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-white rounded-xl border border-gray-200 p-4">
                                <div class="text-xs font-semibold text-black flex items-center gap-1">
                                    AVERAGE MONTHLY SEARCHES
                                    <div class="relative inline-block group">
                                        <span
                                            class="inline-flex items-center justify-center w-[18px] h-[18px] rounded-md bg-gray-300 text-white font-semibold shadow-sm ring-1 ring-black/5 select-none">?</span>
                                        <div
                                            class="pointer-events-none absolute left-1/2 top-6 -translate-x-1/2 z-20 whitespace-nowrap rounded-md bg-gray-900 px-2.5 py-1.5 text-xs text-white shadow-lg ring-1 ring-black/10 opacity-0 translate-y-1 scale-95 transition duration-150 group-hover:opacity-100 group-hover:translate-y-0 group-hover:scale-100">
                                            Estimated average monthly searches in the selected location.
                                            <span
                                                class="absolute -top-1 left-1/2 -translate-x-1/2 w-2 h-2 bg-gray-900 rotate-45"></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-2">
                                    <div class="flex items-center gap-2">
                                        <img src="https://flagcdn.com/16x12/us.png" width="16" height="12" alt="US"
                                            class="rounded-sm" />
                                        <div class="text-2xl font-semibold text-white">2.4K</div>
                                    </div>
                                    <div class="text-[14px] text-black mt-2"><span
                                            class="text-white">Location:</span> United States
                                    </div>

                                    <div class="text-[13px] text-black mt-3 flex flex-col gap-2">
                                        <div class="text-white mb-1">SERP Features:</div>
                                        <div class="flex items-center gap-3 text-white">
                                            <span class="inline-flex items-center gap-1">
                                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor">
                                                    <circle cx="11" cy="11" r="7" stroke-width="2" />
                                                    <path d="M21 21l-4.3-4.3" stroke-width="2" />
                                                </svg>
                                                <span>Site links</span>
                                            </span>
                                            <span class="inline-flex items-center gap-1">
                                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor">
                                                    <path d="M12 2l7 7-7 13L5 9l7-7z" stroke-width="2" />
                                                </svg>
                                                <span>Local pack</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-white rounded-xl border border-gray-200 p-4">
                                <div class="text-xs font-semibold text-black flex items-center gap-1">
                                    TOPICAL SEARCH VOLUME
                                    <div class="relative inline-block group">
                                        <span
                                            class="inline-flex items-center justify-center w-[18px] h-[18px] rounded-md bg-gray-300 text-white font-semibold shadow-sm ring-1 ring-black/5 select-none">?</span>
                                        <div
                                            class="pointer-events-none absolute left-1/2 top-6 -translate-x-1/2 z-20 whitespace-nowrap rounded-md bg-gray-900 px-2.5 py-1.5 text-xs text-white shadow-lg ring-1 ring-black/10 opacity-0 translate-y-1 scale-95 transition duration-150 group-hover:opacity-100 group-hover:translate-y-0 group-hover:scale-100">
                                            Searches across the broader topic/cluster for this query.
                                            <span
                                                class="absolute -top-1 left-1/2 -translate-x-1/2 w-2 h-2 bg-gray-900 rotate-45"></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-2 text-2xl font-semibold text-white">0</div>

                                <div class="mt-2 text-xs font-semibold text-black flex items-center gap-1">TRAFFIC
                                    POTENTIAL <span class="text-gray-400">•</span></div>
                                <div class="text-2xl font-semibold text-white">10.7K</div>

                                <div class="text-[13px] text-white mt-2">Top ranking result:</div>
                                <a :href="topRankingUrl" target="_blank"
                                    class="text-[13px] text-blue-600 mt-2 hover:underline truncate block">
                                    {{ topRankingUrl }}
                                </a>
                            </div>

                            <div class="bg-white rounded-xl border border-gray-200 p-4 xl:col-span-1 md:col-span-2">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                    <div>
                                        <div class="text-xs font-semibold text-black flex items-center gap-1">
                                            CPC
                                            <div class="relative inline-block group">
                                                <span
                                                    class="inline-flex items-center justify-center w-[18px] h-[18px] rounded-md bg-gray-300 text-white font-semibold shadow-sm ring-1 ring-black/5 select-none">?</span>
                                                <div
                                                    class="pointer-events-none absolute left-1/2 top-6 -translate-x-1/2 z-20 whitespace-nowrap rounded-md bg-gray-900 px-2.5 py-1.5 text-xs text-white shadow-lg ring-1 ring-black/10 opacity-0 translate-y-1 scale-95 transition duration-150 group-hover:opacity-100 group-hover:translate-y-0 group-hover:scale-100">
                                                    Average cost per click advertisers pay in Google Ads (USD).
                                                    <span
                                                        class="absolute -top-1 left-1/2 -translate-x-1/2 w-2 h-2 bg-gray-900 rotate-45"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-2xl font-semibold text-white mt-1">$10</div>
                                        <div class="text-[13px] text-black mt-2">
                                            Competitive density:
                                            <span class="inline-flex items-center gap-1">
                                                <span class="inline-block w-2 h-2 rounded-full bg-green-500"></span>
                                                0.49
                                            </span>
                                        </div>
                                    </div>

                                    <div>
                                        <div class="text-xs font-semibold text-black flex items-center gap-1">
                                            PLA
                                            <div class="relative inline-block group">
                                                <span
                                                    class="inline-flex items-center justify-center w-[18px] h-[18px] rounded-md bg-gray-300 text-white font-semibold shadow-sm ring-1 ring-black/5 select-none">?</span>
                                                <div
                                                    class="pointer-events-none absolute left-1/2 top-6 -translate-x-1/2 z-20 whitespace-nowrap rounded-md bg-gray-900 px-2.5 py-1.5 text-xs text-white shadow-lg ring-1 ring-black/10 opacity-0 translate-y-1 scale-95 transition duration-150 group-hover:opacity-100 group-hover:translate-y-0 group-hover:scale-100">
                                                    Product Listing Ads (Shopping) presence for this query.
                                                    <span
                                                        class="absolute -top-1 left-1/2 -translate-x-1/2 w-2 h-2 bg-gray-900 rotate-45"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-2xl font-semibold text-white mt-1">N/A</div>
                                        <div class="text-[13px] text-white mt-2">Ads data not found</div>
                                    </div>
                                </div>
                            </div>
                        </div> -->

                        <!-- ===== Keyword Details: Historical Search Volume + Global Search Volume ===== -->
                        <div class="grid grid-cols-1 xl:grid-cols-3 gap-2">
                            <!-- <div class="xl:col-span-2 bg-white rounded-xl border border-gray-200">
                                <div class="px-4 pt-4 text-xs font-semibold text-white">HISTORICAL SEARCH VOLUME
                                </div>
                                <div class="p-4">
                                    <div class="h-[280px]">
                                        <canvas ref="serpVolumeChart"></canvas>
                                    </div>
                                </div>
                            </div> -->

                            <!-- Right: Global Search Volume list (fixed height + scroller) -->
                            <div class="bg-[#0B0B1F] rounded-xl">
                                <!-- <div class="px-4 pt-4 flex items-center justify-between">
                                    <div class="text-xs font-semibold text-white flex items-center gap-1">
                                        GLOBAL SEARCH VOLUME
                                        <div class="relative inline-block group">
                                            <svg class="w-4 h-4 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd"
                                                    d="M18 10A8 8 0 11 2 10a8 8 0 0116 0zm-8-3a1 1 0 100 2 1 1 0 000-2zm1 8a1 1 0 11-2 0v-4a1 1 0 112 0v4z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            <div
                                                class="pointer-events-none absolute left-1/2 top-6 -translate-x-1/2 z-20 whitespace-nowrap rounded-md bg-gray-900 px-2.5 py-1.5 text-xs text-white shadow-lg ring-1 ring-black/10 opacity-0 translate-y-1 scale-95 transition duration-150 group-hover:opacity-100 group-hover:translate-y-0 group-hover:scale-100">
                                                Month: {{ svMonthLabel }}
                                                <span
                                                    class="absolute -top-1 left-1/2 -translate-x-1/2 w-2 h-2 bg-gray-900 rotate-45"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div> -->

                                <!-- fixed height + scroll -->
                                <!-- <div class="mt-2 divide-y divide-gray-100 h-[280px] overflow-y-auto">
                                    <div v-for="r in globalSVRows" :key="r.key"
                                        class="relative group flex items-center justify-between px-4 py-3 transition-colors"
                                        :style="pctBgStyle(r.pct)">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-4 h-3 rounded overflow-hidden flex items-center justify-center ring-1 ring-gray-200 bg-white">
                                                <img v-if="r.flag" :src="flagUrl(r.flag)" :alt="r.name"
                                                    class="w-full h-full object-cover" />
                                                <svg v-else class="w-3.5 h-3.5 text-white" viewBox="0 0 24 24"
                                                    fill="none" stroke="currentColor">
                                                    <path d="M12 2a10 10 0 100 20 10 10 0 000-20Z" />
                                                    <path d="M2 12h20M12 2c3 3 3 17 0 20M12 2c-3 3-3 17 0 20" />
                                                </svg>
                                            </div>
                                            <div class="text-sm text-white">{{ r.name }}</div>
                                        </div>

                                        <div class="flex items-center gap-4">
                                            <div class="text-sm font-medium text-white w-12 text-right">{{ r.volume
                                                }}</div>
                                            <div class="text-xs text-white w-10 text-right">{{ r.pct }}%</div>
                                        </div>

]                                        <div
                                            class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 z-20 rounded-md bg-gray-900 px-2.5 py-1.5 text-xs text-white shadow-lg ring-1 ring-black/10 opacity-0 translate-x-2 transition duration-150 group-hover:opacity-100 group-hover:translate-x-0">
                                            {{ svMonthLabel }} • {{ r.volume.toLocaleString() }} searches
                                        </div>
                                    </div>
                                </div> -->
                            </div>
                        </div>

                        <!-- ======== KEYWORD COMPETITION SECTION ======== -->
                        <div>
                            <!-- <h3 class="text-lg font-semibold text-white">
                                Keyword Competition for "{{ keyword?.keyword || 'father and son garage door' }}"
                                <span class="relative inline-block group align-middle ml-2">
                                    <span
                                        class="inline-flex items-center justify-center w-4 h-4 rounded bg-gray-200 text-white text-[10px]">i</span>
                                    <span
                                        class="pointer-events-none absolute left-1/2 top-6 -translate-x-1/2 z-20 whitespace-nowrap rounded-md bg-gray-900 px-2.5 py-1.5 text-[11px] text-white shadow-lg ring-1 ring-black/10 opacity-0 translate-y-1 scale-95 transition duration-150 group-hover:opacity-100 group-hover:translate-y-0 group-hover:scale-100">
                                        Metrics estimated from the SERP for "garage door installation near me".
                                        <span
                                            class="absolute -top-1 left-1/2 -translate-x-1/2 w-2 h-2 bg-gray-900 rotate-45"></span>
                                    </span>
                                </span>
                            </h3>

                            <div class="mt-3 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
                                <div class="bg-white rounded-xl border border-gray-200 p-3 px-4">
                                    <div class="text-xs font-semibold text-white flex items-center gap-1">
                                        HOMEPAGES
                                        <span class="relative inline-block group">
                                            <span
                                                class="inline-flex items-center justify-center w-[16px] h-[16px] rounded bg-gray-200 text-white text-[10px]">i</span>
                                            <span
                                                class="pointer-events-none absolute left-1/2 top-6 -translate-x-1/2 z-20 whitespace-nowrap rounded-md bg-gray-900 px-2 py-1.5 text-[11px] text-white shadow-lg ring-1 ring-black/10 opacity-0 translate-y-1 scale-95 transition duration-150 group-hover:opacity-100 group-hover:translate-y-0 group-hover:scale-100">
                                                Count of results that are homepages for "garage door installation near
                                                me".
                                                <span
                                                    class="absolute -top-1 left-1/2 -translate-x-1/2 w-2 h-2 bg-gray-900 rotate-45"></span>
                                            </span>
                                        </span>
                                    </div>
                                    <div class="mt-2 text-3xl font-semibold text-white">10</div>
                                    <div class="mt-2 text-xs text-white">.gov, .edu domains: <span
                                            class="font-medium text-white">1</span></div>
                                </div>

                                <div class="bg-white rounded-xl border border-gray-200 p-3 px-4">
                                    <div class="text-xs font-semibold text-white flex items-center gap-1">
                                        MONTHLY CLICKS
                                        <span class="relative inline-block group">
                                            <span
                                                class="inline-flex items-center justify-center w-[16px] h-[16px] rounded bg-gray-200 text-white text-[10px]">i</span>
                                            <span
                                                class="pointer-events-none absolute left-1/2 top-6 -translate-x-1/2 z-20 whitespace-nowrap rounded-md bg-gray-900 px-2 py-1.5 text-[11px] text-white shadow-lg ring-1 ring-black/10 opacity-0 translate-y-1 scale-95 transition duration-150 group-hover:opacity-100 group-hover:translate-y-0 group-hover:scale-100">
                                                Estimated clicks for top position for "garage door installation near
                                                me".
                                                <span
                                                    class="absolute -top-1 left-1/2 -translate-x-1/2 w-2 h-2 bg-gray-900 rotate-45"></span>
                                            </span>
                                        </span>
                                    </div>
                                    <div class="mt-2 text-3xl font-semibold text-white">16 <span
                                            class="text-base font-normal text-white">worth $0</span></div>
                                    <div class="mt-1 text-xs text-white">For Position 1</div>
                                </div>

                                <div class="bg-white rounded-xl border border-gray-200 p-3 px-4">
                                    <div class="text-xs font-semibold text-white flex items-center gap-1">
                                        KEYWORDS IN TITLE
                                        <span class="relative inline-block group">
                                            <span
                                                class="inline-flex items-center justify-center w-[16px] h-[16px] rounded bg-gray-200 text-white text-[10px]">i</span>
                                            <span
                                                class="pointer-events-none absolute left-1/2 top-6 -translate-x-1/2 z-20 whitespace-nowrap rounded-md bg-gray-900 px-2 py-1.5 text-[11px] text-white shadow-lg ring-1 ring-black/10 opacity-0 translate-y-1 scale-95 transition duration-150 group-hover:opacity-100 group-hover:translate-y-0 group-hover:scale-100">
                                                Results with exact keyword in the title for "garage door installation
                                                near me".
                                                <span
                                                    class="absolute -top-1 left-1/2 -translate-x-1/2 w-2 h-2 bg-gray-900 rotate-45"></span>
                                            </span>
                                        </span>
                                    </div>
                                    <div class="mt-2 text-3xl font-semibold text-white">1</div>
                                    <div class="mt-2 text-xs text-white">Keywords in URL: <span
                                            class="font-medium text-white">13</span></div>
                                </div>

                                <div class="bg-white rounded-xl border border-gray-200 p-3 px-4">
                                    <div class="text-xs font-semibold text-white flex items-center gap-1">
                                        DOMAIN DIVERSITY
                                        <span class="relative inline-block group">
                                            <span
                                                class="inline-flex items-center justify-center w/[16px] h/[16px] rounded bg-gray-200 text-white text-[10px]">i</span>
                                            <span
                                                class="pointer-events-none absolute left-1/2 top-6 -translate-x-1/2 z-20 whitespace-nowrap rounded-md bg-gray-900 px-2 py-1.5 text-[11px] text-white shadow-lg ring-1 ring-black/10 opacity-0 translate-y-1 scale-95 transition duration-150 group-hover:opacity-100 group-hover:translate-y-0 group-hover:scale-100">
                                                Variety of domains ranking for "garage door installation near me".
                                                <span
                                                    class="absolute -top-1 left-1/2 -translate-x-1/2 w-2 h-2 bg-gray-900 rotate-45"></span>
                                            </span>
                                        </span>
                                    </div>
                                    <div class="mt-2 text-3xl font-semibold text-white">78</div>
                                    <div class="mt-2 text-xs text-white flex items-center gap-1">
                                        Social:
                                        <span class="inline-flex items-center gap-1 text-blue-600">
                                            <span>W</span><span>F</span><span>Y</span><span>t</span><span>P</span><span>in</span>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 bg-white rounded-xl border border-gray-200">
                                <div class="flex items-center justify-between px-4 pt-4">
                                    <div class="text-xs font-semibold text-white">HISTORICAL ORGANIC SEARCH RESULTS
                                    </div>
                                </div>
                                <div class="p-4">
                                    <div class="relative h-[260px]">
                                        <canvas ref="compChart"></canvas>
                                    </div>
                                </div>
                            </div> -->

                            <!-- SERP Overview table (static 9 rows) -->
                            <!-- SERP Overview table (with shimmer + pagination) -->
                            <div class="mt-4 bg-[#0B0B1F] rounded-xl overflow-hidden">
                                <div class="px-4 py-4 text-sm font-semibold text-white">
                                    SERP Overview for "{{ keyword?.keyword || 'keyword' }}"
                                </div>

                                <div class="overflow-x-auto">
                                    <table class="w-full text-sm">
                                        <thead>
                                            <tr class="bg-[#131327] text-white">
                                                <th class="py-3 px-6 pr-2 text-left">POS</th>
                                                <th class="py-3 px-2 text-left">PAGE / URL</th>
                                                <th class="py-3 px-2 text-right">DOMAIN<br />RATING</th>
                                                <th class="py-3 px-2 text-right">DOMAIN<br />AUTHORITY</th>
                                                <th class="py-3 px-2 text-right">BACKLINKS</th>
                                                <th class="py-3 px-2 text-right">PAGE REF<br />DOMAINS</th>
                                                <th class="py-3 pr-4 pl-2 text-right">ORGANIC<br />TRAFFIC</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <!-- SHIMMER while loading -->
                                            <template v-if="loading">
                                                <tr v-for="i in 9" :key="'serp-shimmer-' + i" class="border-t">
                                                    <td class="py-3 px-6 pr-2">
                                                        <div class="h-4 w-6 shimmer rounded"></div>
                                                    </td>
                                                    <td class="py-3 px-2">
                                                        <div class="h-4 w-64 shimmer rounded mb-1"></div>
                                                        <div class="h-3 w-40 shimmer rounded"></div>
                                                    </td>
                                                    <td class="py-3 px-2 text-right">
                                                        <div class="h-4 w-10 shimmer rounded ml-auto"></div>
                                                    </td>
                                                    <td class="py-3 px-2 text-right">
                                                        <div class="h-4 w-10 shimmer rounded ml-auto"></div>
                                                    </td>
                                                    <td class="py-3 px-2 text-right">
                                                        <div class="h-4 w-12 shimmer rounded ml-auto"></div>
                                                    </td>
                                                    <td class="py-3 px-2 text-right">
                                                        <div class="h-4 w-12 shimmer rounded ml-auto"></div>
                                                    </td>
                                                    <td class="py-3 pr-4 pl-2 text-right">
                                                        <div class="h-4 w-12 shimmer rounded ml-auto"></div>
                                                    </td>
                                                </tr>
                                            </template>

                                            <!-- EMPTY STATE -->
                                            <tr v-else-if="serpRows.length === 0" class="">
                                                <td class="py-6 px-6 text-center text-sm text-white" colspan="7">
                                                    No SERP rows found.
                                                </td>
                                            </tr>

                                            <!-- DATA ROWS -->
                                            <tr v-else v-for="r in serpPagedRows" :key="r.url || r.pos"
                                                class="border-t hover:bg-[#19192D] !text-white">
                                                <td class="py-3 px-6 pr-2 text-white">{{ r.pos }}</td>
                                                <td class="py-3 px-2 text-white">
                                                    <a :href="r.url" target="_blank" rel="noopener"
                                                        class="text-blue-700 font-medium hover:underline">
                                                        {{ r.title }}
                                                    </a>
                                                    <div class="text-white text-xs truncate">{{ r.url }}</div>
                                                </td>
                                                <td class="py-3 px-2 text-right">
                                                    <span
                                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-white">
                                                        <span
                                                            :class="r.dr.delta >= 0 ? 'text-green-600' : 'text-red-500'">•</span>{{
                                                                r.dr.value }}
                                                    </span>
                                                </td>
                                                <td class="py-3 px-2 text-right">
                                                    <span
                                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-white">
                                                        <span
                                                            :class="r.da.delta >= 0 ? 'text-green-600' : 'text-red-500'">•</span>{{
                                                                r.da.value }}
                                                    </span>
                                                </td>
                                                <td class="py-3 px-2 text-right text-white">{{ r.backlinks }}</td>
                                                <td class="py-3 px-2 text-right text-white">{{ r.refDomains }}</td>
                                                <td class="py-3 pr-4 pl-2 text-right text-white">{{ r.traffic }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Pagination footer -->
                                <div class="flex items-center justify-between px-4 py-3 bg-[#0B0B1F]">
                                    <div class="text-xs text-white">
                                        {{ serpStartIndex + 1 }}–{{ serpEndIndex }} of {{ serpRows.length }} results
                                        shown
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <button class="px-2 py-1 text-xs border rounded disabled:opacity-40 text-white"
                                            :disabled="serpPage === 1" @click="serpPage = serpPage - 1">
                                            Prev
                                        </button>

                                        <button v-for="p in serpVisiblePages" :key="'serp-pg-' + p"
                                            class="px-2 py-1 text-xs border rounded"
                                            :class="p === serpPage ? 'text-white' : 'text-[#B0B0B0]'" @click="serpPage = p">
                                            {{ p }}
                                        </button>

                                        <button class="px-2 py-1 text-xs border rounded disabled:opacity-40 text-white"
                                            :disabled="serpPage === serpTotalPages" @click="serpPage = serpPage + 1">
                                            Next
                                        </button>

                                        <div class="ml-4">
                                            <select v-model.number="serpPerPage"
                                                class="bg-[#0B0B1F] border-1 border-gray-800 text-white rounded px-2 py-1 text-xs w-[110px]">
                                                <option :value="10">10 / page</option>
                                                <option :value="25">25 / page</option>
                                                <option :value="50">50 / page</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ===== NEW BLOCK: KEYWORD VARIATIONS / RELATED KEYWORDS / QUESTIONS ===== -->
                            <!-- <div class="mt-4 bg-white rounded-xl border border-gray-200 p-4">
                                <div class="grid grid-cols-1 xl:grid-cols-2 gap-10">
                                    <div>
                                        <div class="flex items-center gap-2 text-[11px] font-semibold text-white">
                                            KEYWORD VARIATIONS
                                            <span class="relative inline-block group">
                                                <span
                                                    class="inline-flex items-center justify-center w-4 h-4 rounded bg-gray-200 text-white text-[10px]">i</span>
                                                <span
                                                    class="pointer-events-none absolute left-1/2 top-6 -translate-x-1/2 z-20 whitespace-nowrap rounded-md bg-gray-900 px-2 py-1 text-[11px] text-white shadow-lg ring-1 ring-black/10 opacity-0 translate-y-1 scale-95 transition duration-150 group-hover:opacity-100 group-hover:translate-y-0 group-hover:scale-100">Close
                                                    variants of the seed keyword.</span>
                                            </span>
                                        </div>
                                        <div class="mt-1 flex items-baseline gap-2">
                                            <div class="text-2xl font-semibold text-blue-700">{{ kwVariations.count }}
                                            </div>
                                            <div class="text-white text-sm">Total volume: {{ kwVariations.totalVol }}
                                            </div>
                                        </div>

                                        <div class="mt-3 overflow-hidden">
                                            <div
                                                class="bg-gray-50 text-gray-600 text-[11px] font-semibold grid grid-cols-12 px-3 py-2">
                                                <div class="col-span-8">QUERY</div>
                                                <div class="col-span-2 text-right">SV</div>
                                                <div class="col-span-2 text-right">CPC</div>
                                            </div>
                                            <div v-for="(r, i) in kwVariations.rows" :key="i"
                                                class="grid grid-cols-12 px-3 py-2 border-t text-sm">
                                                <div class="col-span-8">
                                                    <a href="javascript:void(0)"
                                                        class="text-blue-700 hover:underline">{{ r.query }}</a>
                                                </div>
                                                <div class="col-span-2 text-right text-white">{{ r.sv }}</div>
                                                <div class="col-span-2 text-right text-white">
                                                    {{ formatUSD2(r.cpc) }}
                                                    <span class="relative inline-block group align-middle ml-1">
                                                        <span class="text-blue-600 text-[11px] leading-none">i</span>
                                                        <span
                                                            class="pointer-events-none absolute right-0 top-4 z-20 whitespace-nowrap rounded bg-gray-900 px-2 py-1 text-[11px] text-white shadow-lg opacity-0 translate-y-1 transition group-hover:opacity-100 group-hover:translate-y-0">Estimated
                                                            Google Ads CPC</span>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <button
                                            class="mt-3 inline-flex items-center justify-center rounded-md border px-3 py-2 text-sm text-blue-700 border-blue-200 hover:bg-blue-50">
                                            View all {{ kwVariations.count }} keywords
                                        </button>
                                    </div>

                                    <div>
                                        <div class="flex items-center gap-2 text-[11px] font-semibold text-white">
                                            RELATED KEYWORDS
                                            <span class="relative inline-block group">
                                                <span
                                                    class="inline-flex items-center justify-center w-4 h-4 rounded bg-gray-200 text-white text-[10px]">i</span>
                                                <span
                                                    class="pointer-events-none absolute left-1/2 top-6 -translate-x-1/2 z-20 whitespace-nowrap rounded-md bg-gray-900 px-2 py-1 text-[11px] text-white shadow-lg ring-1 ring-black/10 opacity-0 translate-y-1 scale-95 transition duration-150 group-hover:opacity-100 group-hover:translate-y-0 group-hover:scale-100">Conceptually
                                                    similar queries.</span>
                                            </span>
                                        </div>
                                        <div class="mt-1 flex items-baseline gap-2">
                                            <div class="text-2xl font-semibold text-blue-700">{{ relatedKeywords.count
                                                }}</div>
                                            <div class="text-white text-sm">Total volume: {{ relatedKeywords.totalVol
                                                }}</div>
                                        </div>

                                        <div class="mt-3 overflow-hidden">
                                            <div
                                                class="bg-gray-50 text-gray-600 text-[11px] font-semibold grid grid-cols-12 px-3 py-2">
                                                <div class="col-span-8">QUERY</div>
                                                <div class="col-span-2 text-right">SV</div>
                                                <div class="col-span-2 text-right">CPC</div>
                                            </div>
                                            <div v-for="(r, i) in relatedKeywords.rows" :key="i"
                                                class="grid grid-cols-12 px-3 py-2 border-t text-sm">
                                                <div class="col-span-8">
                                                    <a href="javascript:void(0)"
                                                        class="text-blue-700 hover:underline">{{ r.query }}</a>
                                                </div>
                                                <div class="col-span-2 text-right text-white">{{ r.sv }}</div>
                                                <div class="col-span-2 text-right text-white">
                                                    {{ formatUSD2(r.cpc) }}
                                                    <span class="relative inline-block group align-middle ml-1">
                                                        <span class="text-blue-600 text-[11px] leading-none">i</span>
                                                        <span
                                                            class="pointer-events-none absolute right-0 top-4 z-20 whitespace-nowrap rounded bg-gray-900 px-2 py-1 text-[11px] text-white shadow-lg opacity-0 translate-y-1 transition group-hover:opacity-100 group-hover:translate-y-0">Estimated
                                                            Google Ads CPC</span>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <button
                                            class="mt-3 inline-flex items-center justify-center rounded-md border px-3 py-2 text-sm text-blue-700 border-blue-200 hover:bg-blue-50">
                                            View all {{ relatedKeywords.count }} keywords
                                        </button>
                                    </div>
                                </div>
                            </div> -->
                            <!-- /NEW BLOCK -->
                        </div>
                    </div>
                    <!-- /SERP DETAIL -->
                </div>
            </div>
        </div>
    </Transition>
</template>

<script setup>
import { ref, reactive, onMounted, onBeforeUnmount, watch, nextTick, computed } from 'vue'
import { Chart, LineElement, PointElement, LinearScale, CategoryScale, Tooltip, Filler, Legend } from 'chart.js'
Chart.register(LineElement, PointElement, LinearScale, CategoryScale, Tooltip, Filler, Legend)

/* props / emits */
const props = defineProps({
    isOpen: Boolean,
    keyword: Object,
    detail: Object,
    loading: Boolean,
    error: String,
})
defineEmits(['close'])

/* tabs */
const activeTab = ref('historical')
const serpPage = ref(1)
const serpPerPage = ref(10)
const histWrap = ref(null)
let histRO = null

/* formatting helpers */
const formatUSD0 = (v) =>
    new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD', minimumFractionDigits: 0, maximumFractionDigits: 0 }).format(
        Number(v) || 0
    )
const formatUSD2 = (v) =>
    new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD', minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(
        Number(v) || 0
    )
const formatInt = (v) => new Intl.NumberFormat('en-US', { maximumFractionDigits: 0 }).format(Number(v) || 0)

const pctBgStyle = (pct) => {
    const p = Math.max(0, Math.min(100, Number(pct) || 0))
    const fill = 'rgba(255, 251, 235, 1)'
    return {
        // 0..p% = tinted, p..100% = transparent
        backgroundImage: `linear-gradient(90deg, ${fill} 0%, ${fill} ${p}%, transparent ${p}%, transparent 100%)`
    }
}

const searchIntentLabel = computed(() => {
    const s = props.detail?.current_metrics?.search_intent ?? props.detail?.currentMetrics?.search_intent
    return s ? String(s).charAt(0).toUpperCase() + String(s).slice(1) : '---'
})

const intentPill = computed(() => {
    const label = (searchIntentLabel.value || '').toLowerCase()
    const map = {
        informational: 'bg-blue-100 text-blue-800',
        navigational: 'bg-purple-100 text-purple-800',
        commercial: 'bg-amber-100 text-amber-800',
        transactional: 'bg-green-100 text-green-800',
    }
    return { class: map[label] || 'bg-gray-100 text-white' }
})


/* ----------HISTORICAL: metric pills---------- */
const histMetrics = computed(() => {
    const summary = props.detail?.summary
    const hasHistory = !!props.detail?.history?.length

    // If only summary exists, map it directly
    if (summary && !hasHistory) {
        return {
            traffic: { value: formatInt(summary.totalClicks) },
            impressions: { value: formatInt(summary.totalImpressions) },
            rank: { value: Number(summary.avgPosition).toFixed(1) }
        }
    }

    if (!hasHistory) {
        return {
            traffic: { value: '--' },
            impressions: { value: '--' },
            rank: { value: '--' }
        }
    }

    // If we have history data, use the latest values or summary
    const history = props.detail.history
    const latestData = history[history.length - 1]

    return {
        traffic: {
            value: summary ? formatInt(summary.totalClicks) : formatInt(latestData.clicks)
        },
        impressions: {
            value: summary ? formatInt(summary.totalImpressions) : formatInt(latestData.impressions)
        },
        rank: {
            value: summary ? Number(summary.avgPosition).toFixed(1) : latestData.position.toFixed(1)
        }
    }
})

/* ---------- HISTORICAL: line chart ---------- */
const histChart = ref(null)
let histChartInstance = null

function buildHistData() {
    const start = new Date('2025-05-01')
    const end = new Date('2025-08-31')
    const labels = []
    const traffic = []
    const impressions = []
    const ranking = []

    let i = 0
    for (let d = new Date(start); d <= end; d.setDate(d.getDate() + 1)) {
        labels.push(new Intl.DateTimeFormat('en-US', { month: 'long', year: 'numeric' }).format(d))
        const s1 = Math.sin(i / 3) * 25
        const s2 = Math.cos(i / 7) * 12
        traffic.push(220 + s1 + s2)
        impressions.push(820 + s1 * 3)
        ranking.push(3 - Math.sin(i / 9) * 2)
        i++
    }
    return { labels, traffic, impressions, ranking }
}

function createHistChart() {
    if (!histChart.value || !props.detail?.series) return
    const ctx = histChart.value.getContext('2d')
    if (histChartInstance) histChartInstance.destroy()

    // API series (already mapped in your code)
    const {
        labels = [],
        clicks = [],        // Traffic
        impressions = [],   // Impressions
        position = []       // Avg. Position
    } = props.detail.series

    // Colors like the reference image
    const BLUE = '#3B82F6'  // impressions
    const PINK = '#F43F5E'  // traffic
    const GREEN = '#10B981'  // avg position

    // bounds for reversed position axis
    const posVals = position.map(n => Number(n)).filter(Number.isFinite)
    const posMin = posVals.length ? Math.min(...posVals) : 1
    const posMax = posVals.length ? Math.max(...posVals) : 20

    histChartInstance = new Chart(ctx, {
        type: 'line',
        data: {
            labels,
            datasets: [
                {
                    label: 'Traffic',
                    data: clicks,
                    yAxisID: 'y',
                    borderColor: PINK,
                    backgroundColor: 'transparent',
                    borderWidth: 2,
                    tension: 0,                 // straight segments like the image
                    pointStyle: 'circle',
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBorderWidth: 2,
                    pointBackgroundColor: PINK,
                    pointBorderColor: '#fff',
                    spanGaps: true,
                    fill: false,
                    order: 0,
                    clip: false

                },
                {
                    label: 'Impressions',
                    data: impressions,
                    yAxisID: 'y',
                    borderColor: BLUE,
                    backgroundColor: 'transparent',
                    borderWidth: 2,
                    tension: 0,
                    pointStyle: 'circle',
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBorderWidth: 2,
                    pointBackgroundColor: BLUE,
                    pointBorderColor: '#fff',
                    spanGaps: true,
                    fill: false,
                    order: 1,
                    clip: false

                },
                {
                    label: 'Avg. Position',
                    data: position,
                    yAxisID: 'y2',
                    borderColor: GREEN,
                    backgroundColor: 'transparent',
                    borderWidth: 2,
                    tension: 0,
                    pointStyle: 'circle',
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBorderWidth: 2,
                    pointBackgroundColor: GREEN,
                    pointBorderColor: '#fff',
                    spanGaps: true,
                    fill: false,
                    order: 2,
                    clip: false

                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            layout: { padding: { top: 12, right: 18, bottom: 6, left: 6 } }, plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#111827',
                    titleColor: '#F9FAFB',
                    bodyColor: '#E5E7EB',
                    borderColor: '#374151',
                    borderWidth: 1,
                    cornerRadius: 8,
                    padding: 12,
                    callbacks: {
                        title: (items) => items?.[0]?.label ?? '',
                        label: (ctx) => {
                            const v = ctx.parsed.y
                            if (ctx.dataset.label === 'Avg. Position') return ` ${ctx.dataset.label}: ${Number(v).toFixed(1)}`
                            return ` ${ctx.dataset.label}: ${Math.round(v).toLocaleString()}`
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false, drawBorder: false },
                    border: { display: false },
                    ticks: { color: '#6B7280', font: { size: 11 }, maxTicksLimit: 8, autoSkip: true },
                    offset: true,
                },
                y: {
                    grid: { display: false, drawBorder: false },
                    border: { display: false },
                    ticks: { color: '#6B7280', font: { size: 11 } },
                    display: false,

                },
                y2: {
                    type: 'linear',
                    display: false,           // hide the right axis completely
                    reverse: true,            // lower rank at the top
                    min: Math.max(1, Math.floor(posMin - 1)),
                    max: Math.ceil(posMax + 1)
                }
            },
            elements: {
                line: { capBezierPoints: false },
                point: { hitRadius: 12 }
            }
        }
    })

    requestAnimationFrame(() => histChartInstance?.resize())
}


/* ---------- TABLE (static) ---------- */
const rows = computed(() => {
    if (!props.detail?.history?.length) return []

    return props.detail.history.map((row) => {
        return {
            date: new Date(row.date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }),
            position: Math.round(row.position * 10) / 10,
            traffic: row.clicks,
            impressions: row.impressions
        }
    }).reverse()
})

const sort = reactive({ key: 'date', dir: 'desc' })
function toggleSort(key) {
    if (sort.key === key) sort.dir = sort.dir === 'asc' ? 'desc' : 'asc'
    else {
        sort.key = key
        sort.dir = 'asc'
    }
}
const sortedRows = computed(() => {
    const arr = [...rows.value]
    const dir = sort.dir === 'asc' ? 1 : -1
    arr.sort((a, b) => {
        if (sort.key === 'date') return (new Date(a.date) - new Date(b.date)) * dir
        const av = a[sort.key], bv = b[sort.key]
        return (typeof av === 'number' && typeof bv === 'number' ? (av - bv) : String(av).localeCompare(String(bv))) * dir
    })
    return arr
})

const page = ref(1)
const perPage = ref(10)
const totalPages = computed(() => Math.max(1, Math.ceil(sortedRows.value.length / perPage.value)))
const startIndex = computed(() => (page.value - 1) * perPage.value)
const endIndex = computed(() => Math.min(page.value * perPage.value, sortedRows.value.length))
const pagedRows = computed(() => sortedRows.value.slice(startIndex.value, endIndex.value))
watch([perPage, sortedRows], () => {
    page.value = 1
})
const visiblePages = computed(() => {
    const pages = totalPages.value
    if (pages <= 5) return Array.from({ length: pages }, (_, i) => i + 1)
    const p = page.value
    const set = new Set([1, p - 1, p, p + 1, pages])
    return Array.from(set).filter((n) => n >= 1 && n <= pages).sort((a, b) => a - b)
})

/* ---------- SERP: helpers ---------- */
const topRankingUrl = computed(() => props.keyword?.topPage)
const kd = reactive({ value: 17, label: 'Medium' })

/* ===== SERP: Historical Search Volume chart (tooltip shows date + volume) ===== */
const serpVolumeChart = ref(null)
let serpVolumeInstance = null
function createSerpVolumeChart() {
    if (!serpVolumeChart.value) return
    const ctx = serpVolumeChart.value.getContext('2d')
    if (serpVolumeInstance) serpVolumeInstance.destroy()

    const labels = ['Sep', 'Oct', 'Nov', 'Dec', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug']
    const data = [380, 380, 470, 380, 380, 380, 380, 380, 470, 470, 470, 580]

    const gradient = ctx.createLinearGradient(0, 0, 0, serpVolumeChart.value.height)
    gradient.addColorStop(0, 'rgba(249, 115, 22, 0.18)')
    gradient.addColorStop(1, 'rgba(249, 115, 22, 0.05)')

    serpVolumeInstance = new Chart(ctx, {
        type: 'line',
        data: {
            labels,
            datasets: [
                {
                    label: 'Search Volume',
                    data,
                    borderColor: '#fb923c',
                    backgroundColor: gradient,
                    fill: 'origin',
                    tension: 0,
                    borderWidth: 2,
                    pointRadius: 0
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: {
                    enabled: true,
                    callbacks: {
                        title: (items) => items[0].label,
                        label: (ctx) => `Search volume: ${ctx.parsed.y.toLocaleString()}`
                    }
                }
            },
            scales: {
                x: { grid: { display: false, drawBorder: false }, ticks: { color: '#6B7280', font: { size: 12 } } },
                y: {
                    min: 0,
                    max: 600,
                    ticks: { stepSize: 100, color: '#6B7280', font: { size: 12 } },
                    grid: { color: '#D1D5DB', borderDash: [4, 4], drawBorder: false }
                }
            },
            elements: { point: { radius: 0, hoverRadius: 4, hitRadius: 12 }, line: { capBezierPoints: false } }
        }
    })
}

/* ===== Competition Chart (historical organic search results) ===== */
const compChart = ref(null)
let compChartInstance = null

function renderCompTooltip(context) {
    const { chart, tooltip } = context
    let tooltipEl = chart.canvas.parentNode.querySelector('.chartjs-ext-tooltip')
    if (!tooltipEl) {
        tooltipEl = document.createElement('div')
        tooltipEl.className = 'chartjs-ext-tooltip'
        tooltipEl.style.position = 'absolute'
        tooltipEl.style.pointerEvents = 'none'
        tooltipEl.style.background = '#fff'
        tooltipEl.style.border = '1px solid #E5E7EB'
        tooltipEl.style.borderRadius = '8px'
        tooltipEl.style.boxShadow = '0 4px 14px rgba(0,0,0,0.1)'
        tooltipEl.style.padding = '8px'
        tooltipEl.style.minWidth = '220px'
        tooltipEl.style.zIndex = 30
        chart.canvas.parentNode.appendChild(tooltipEl)
    }

    if (tooltip.opacity === 0) { tooltipEl.style.opacity = 0; return }

    const title = tooltip.title?.[0] || ''
    const index = tooltip.dataPoints?.[0]?.dataIndex ?? 0
    const rows = chart.data.datasets.map((ds) => {
        const val = ds.data[index]
        if (val == null || Number.isNaN(val)) return null
        return { label: ds.label, color: ds.borderColor, value: Math.round(val) }
    }).filter(Boolean)

    const thead = `
    <div class="ext-head" style="background:#F3F4F6;border-bottom:1px solid #E5E7EB;padding:6px 8px;border-radius:6px 6px 0 0;font-weight:600;color:#111827;">
      ${title}
    </div>`
    const headerRow = `
    <div style="display:flex;justify-content:space-between;padding:6px 8px;font-size:12px;color:#6B7280;border-bottom:1px solid #E5E7EB">
      <span>URL</span><span>POSITION</span>
    </div>`
    const bodyRows = rows.map(r => `
    <div style="display:flex;justify-content:space-between;align-items:center;padding:6px 8px;border-bottom:1px solid #F3F4F6">
      <span style="display:flex;align-items:center;gap:6px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:180px;">
        <span style="width:6px;height:6px;border-radius:50%;background:${r.color}"></span>
        <span style="color:#111827">${r.label}</span>
      </span>
      <span style="color:#10B981;font-weight:600">${r.value}</span>
    </div>`).join('')

    tooltipEl.innerHTML = `${thead}${headerRow}${bodyRows}`
    const { offsetLeft: positionX, offsetTop: positionY } = chart.canvas
    tooltipEl.style.opacity = 1
    tooltipEl.style.left = positionX + tooltip.caretX + 12 + 'px'
    tooltipEl.style.top = positionY + tooltip.caretY - 20 + 'px'
}

function createCompetitionChart() {
    if (!compChart.value) return
    const ctx = compChart.value.getContext('2d')
    if (compChartInstance) compChartInstance.destroy()

    const labels = ['Sep', 'Oct', 'Nov', 'Dec', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul']
    const mk = (arr, color, label) => ({
        label,
        data: arr,
        borderColor: color,
        backgroundColor: 'transparent',
        borderWidth: 2,
        tension: 0.25,
        pointRadius: 0
    })

    compChartInstance = new Chart(ctx, {
        type: 'line',
        data: {
            labels,
            datasets: [
                mk([8, 7, 8, 8, 9, 10, 9, 8, 7, 6, 6], '#6633cc', 'fatherandsonsgarage…'),
                mk([12, 11, 12, 12, 13, 14, 13, 12, 12, 11, 10], '#d97706', 'yelp.com'),
                mk([9, 9, 9, 9, 10, 10, 10, 9, 9, 8, 8], '#2563eb', 'facebook.com'),
                mk([18, 17, 16, 16, 18, 20, 22, 19, 17, 16, 15], '#1f2937', 'angi.com'),
                mk([25, 28, 20, 14, 16, 15, 18, 19, 17, 16, 15], '#84cc16', 'mapquest.com'),
                mk([15, 16, 17, 17, 18, 20, 22, 23, 21, 19, 18], '#14b8a6', 'bbb.org'),
                mk([null, null, null, 50, 40, 80, 70, 20, 18, 16, 14], '#be123c', 'fathersongaragedoor…'),
                mk([null, null, null, 30, 45, 55, 75, 25, 22, 24, 20], '#ef4444', 'fandsdoor.com')
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    align: 'start',
                    labels: { usePointStyle: true, pointStyle: 'circle', boxWidth: 6, color: '#374151', font: { size: 11 } }
                },
                tooltip: {
                    enabled: false,
                    external: renderCompTooltip
                }
            },
            scales: {
                x: { grid: { display: false, drawBorder: false }, ticks: { color: '#6B7280', font: { size: 11 } } },
                y: {
                    position: 'right',
                    reverse: true,
                    min: 0,
                    max: 80,
                    ticks: { stepSize: 20, color: '#6B7280', font: { size: 11 } },
                    grid: { color: '#E5E7EB' }
                }
            },
            elements: { point: { radius: 0 } }
        }
    })
}

/* ===== Global Search Volume (right card) ===== */
const svMonthLabel = 'Aug 2025'
const globalSVRows = reactive([
    { key: 'us', name: 'United States', flag: 'us', volume: 480, pct: 100, emphasis: true },
    { key: 'ww', name: 'Worldwide', flag: null, volume: 480, pct: 100, emphasis: true },
    { key: 'de', name: 'Germany', flag: 'de', volume: 10, pct: 52 },
    { key: 'fr', name: 'France', flag: 'fr', volume: 10, pct: 30 },
    { key: 'in', name: 'India', flag: 'in', volume: 10, pct: 40 },
    { key: 'ca', name: 'Canada', flag: 'ca', volume: 10, pct: 2 },
    { key: 'gb', name: 'United Kingdom', flag: 'gb', volume: 10, pct: 2 },
    { key: 'au', name: 'Australia', flag: 'au', volume: 10, pct: 2 },
    { key: 'es', name: 'Spain', flag: 'es', volume: 10, pct: 2 },
    { key: 'it', name: 'Italy', flag: 'it', volume: 10, pct: 2 }
])
const flagUrl = (cc) => `https://flagcdn.com/16x12/${cc}.png`

/* SERP Overview static rows (9) */
const serpRows = computed(() => {
    const list =
        props.detail?.serp_overview ??
        props.detail?.serpOverview ??
        props.detail?.serp ??
        props.detail?.serpDetails ??
        []

    const safeTitle = (r) => {
        if (r?.title && r.title.trim()) return r.title.trim()
        if (r?.domain && r.domain.trim()) return r.domain.trim()
        try {
            return new URL(r?.url ?? '').hostname || '—'
        } catch {
            return r?.url || '—'
        }
    }

    return list.map((r) => ({
        pos: r.position,
        title: safeTitle(r),
        url: r.url,
        dr: { value: r.domain_rating ?? 0, delta: 0 },
        da: { value: r.domain_authority ?? 0, delta: 0 },
        backlinks: formatInt(r.backlinks ?? 0),
        refDomains: formatInt(r.page_ref_domains ?? 0),
        traffic: formatInt(r.organic_traffic ?? 0),
    }))
})

/* NEW: data for variations/related/questions */
const kwVariations = reactive({
    count: 11,
    totalVol: '6.3K',
    rows: [
        { query: 'garage door repair chicopee', sv: '2.4K', cpc: 9.14 },
        { query: 'garage door repair chicopee ma', sv: '2.4K', cpc: 9.14 },
        { query: 'garage door repair chicopee ma', sv: '1.3K', cpc: 20.17 },
        { query: 'garage door repair chicopee massachusetts', sv: '90', cpc: 9.54 },
        { query: 'garage door repair in chicopee', sv: '30', cpc: 15.97 }
    ]
})

const relatedKeywords = reactive({
    count: 3,
    totalVol: '5K',
    rows: [
        { query: 'garage door repair chicopee', sv: '2.4K', cpc: 10.08 },
        { query: 'garage door repair chicopee ma', sv: '2.4K', cpc: 8.23 },
        { query: 'garage door repair chicopee massachusetts', sv: '90', cpc: 6.88 }
    ]
})


const serpTotalPages = computed(() =>
    Math.max(1, Math.ceil((serpRows.value?.length || 0) / serpPerPage.value))
)

const serpStartIndex = computed(() => (serpPage.value - 1) * serpPerPage.value)
const serpEndIndex = computed(() =>
    Math.min(serpPage.value * serpPerPage.value, serpRows.value?.length || 0)
)

const serpPagedRows = computed(() =>
    (serpRows.value || []).slice(serpStartIndex.value, serpEndIndex.value)
)

const serpVisiblePages = computed(() => {
    const pages = serpTotalPages.value
    if (pages <= 5) return Array.from({ length: pages }, (_, i) => i + 1)
    const p = serpPage.value
    const set = new Set([1, p - 1, p, p + 1, pages])
    return Array.from(set).filter(n => n >= 1 && n <= pages).sort((a, b) => a - b)
})

watch([serpPerPage, () => serpRows.value?.length], () => { serpPage.value = 1 })
watch(() => props.loading, (v) => { if (v) serpPage.value = 1 })

function onAfterEnter() {
    nextTick(() => {
        if (activeTab.value === 'historical' && props.detail?.series) {
            createHistChart()
            requestAnimationFrame(() => histChartInstance?.resize())
        }
    })
}

/* lifecycle */
onMounted(() => {
    if (histWrap.value) {
        histRO = new ResizeObserver(() => histChartInstance?.resize())
        histRO.observe(histWrap.value)
    }
})

watch([() => props.isOpen, activeTab, () => props.detail], ([open, tab, detail]) => {
    if (!open) return
    nextTick(() => {
        if (tab === 'historical' && detail) createHistChart()
        else if (tab === 'serp') {
            createSerpVolumeChart()
            createCompetitionChart()
        }
        requestAnimationFrame(() => histChartInstance?.resize())
    })
})

watch(() => props.isOpen, (open, wasOpen) => {
    if (open && !wasOpen) activeTab.value = 'historical'
})


onBeforeUnmount(() => {
    if (histChartInstance) histChartInstance.destroy()
    if (serpVolumeInstance) serpVolumeInstance.destroy()
    if (compChartInstance) compChartInstance.destroy()
    if (histRO) { histRO.disconnect(); histRO = null }
})
</script>

<style scoped>
/* simple transitions */
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.25s ease;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}

.slide-enter-active,
.slide-leave-active {
    transition: transform 0.3s ease;
}

.slide-enter-from,
.slide-leave-to {
    transform: translateX(100%);
}

/* external tooltip container (competition chart) */
.chartjs-ext-tooltip {
    font-size: 12px;
}

@keyframes shimmer {
    0% {
        background-position: -200% 0;
    }

    100% {
        background-position: 200% 0;
    }
}

.shimmer {
    background: linear-gradient(90deg,
            #e5e7eb 25%,
            #f3f4f6 50%,
            #e5e7eb 75%);
    background-size: 200% 100%;
    animation: shimmer 1.5s infinite;
}
</style>