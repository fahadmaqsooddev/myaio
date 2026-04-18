<!-- PageDetailModal.vue -->
<template>
    <!-- Backdrop -->
    <Transition name="fade">
        <div v-if="isOpen" class="fixed inset-0 bg-black/60 z-40" @click="$emit('close')" />
    </Transition>

    <!-- Modal -->
    <Transition name="slide">
        <div v-if="isOpen"
            class="modal-root fixed right-0 top-0 h-full w-full max-w-[1500px] bg-[#0B0B1F] shadow-xl z-50 overflow-y-auto p-6">
            <div class="h-full flex flex-col gap-4">
                <!-- Tabs -->
                <div class="flex items-center justify-between">
                    <div class="flex">
                        <button @click="activeTab = 'historical'" :class="[
                            'px-6 py-3 text-md border-b-2 transition-colors font-bold',
                            activeTab === 'historical'
                                ? 'text-white border-[#B0B0B0]'
                                : 'text-slate-300 border-transparent hover:text-slate-200'
                        ]">
                            Historical Data
                        </button>
                        <!-- <button @click="activeTab = 'audit'" :class="[
                            'px-6 py-3 text-md border-b-2 transition-colors font-bold',
                            activeTab === 'audit'
                                ? 'text-white border-[#ffba18]'
                                : 'text-slate-300 border-transparent hover:text-slate-200'
                        ]">
                            On-Page Audit
                        </button> -->
                    </div>
                    <button @click="$emit('close')" class="text-slate-400 hover:text-white transition-colors">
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
                            <div class="mt-1 text-sm text-slate-300 flex items-center gap-2">
                                Search intent:
                                <span
                                    :class="['px-2 py-0.5 rounded-full text-xs font-medium text-black', intentPill.class]">
                                    {{ searchIntentLabel }}
                                </span>
                            </div>

                            <div v-if="error" class="mt-4 p-4 bg-red-500/10 border border-red-500/30 rounded-lg">
                                <p class="text-red-300 text-sm">{{ error }}</p>
                            </div>

                            <!-- top stat pills -->
                            <div class="relative mt-4 bg-[#0F1029] rounded-xl ">

                                <div class="absolute left-4 top-4 z-10 flex gap-3">
                                    <!-- Traffic -->
                                    <div
                                        class="relative bg-white/5 rounded-lg  px-4 py-3 shadow-sm flex items-start gap-2">
                                        <span class="mt-1 w-2 h-2 rounded-full" style="background:#7C3AED"></span>
                                        <div>
                                            <div class="text-xs text-slate-300">Traffic</div>
                                            <div class="flex items-baseline gap-2">
                                                <template v-if="loading">
                                                    <div class="h-5 w-16 shimmer rounded"></div>
                                                </template>
                                                <div v-else class="text-xl font-semibold text-white">{{
                                                    histMetrics.traffic.value }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Impressions -->
                                    <div
                                        class="relative bg-white/5 rounded-lg  px-4 py-3 shadow-sm flex items-start gap-2">
                                        <span class="mt-1 w-2 h-2 rounded-full" style="background:#2563EB"></span>
                                        <div>
                                            <div class="text-xs text-slate-300">Impressions</div>
                                            <div class="flex items-baseline gap-2">
                                                <template v-if="loading">
                                                    <div class="h-5 w-20 shimmer rounded"></div>
                                                </template>
                                                <div v-else class="text-xl font-semibold text-white">{{
                                                    histMetrics.impressions.value }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Avg. Position -->
                                    <div
                                        class="relative bg-white/5 rounded-lg  px-4 py-3 shadow-sm flex items-start gap-2">
                                        <span class="mt-1 w-2 h-2 rounded-full" style="background:#10B981"></span>
                                        <div>
                                            <div class="text-xs text-slate-300">Avg. Position</div>
                                            <div class="flex items-baseline gap-2">
                                                <template v-if="loading">
                                                    <div class="h-5 w-10 shimmer rounded"></div>
                                                </template>
                                                <div v-else class="text-xl font-semibold text-white">{{
                                                    histMetrics.rank.value }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Metrics + Chart card -->
                                <div class="p-4 md:p-6 mt-32">
                                    <div class="relative" ref="histWrap">
                                        <div v-if="loading" class="absolute inset-0 flex items-center justify-center">
                                            <div class="flex flex-col items-center gap-2">
                                                <div
                                                    class="animate-spin rounded-full h-8 w-8 border-b-2 border-slate-400">
                                                </div>
                                                <span class="text-slate-400 text-sm mb-10">Loading chart...</span>
                                            </div>
                                        </div>
                                        <canvas v-show="!loading" ref="histChart"></canvas>
                                    </div>
                                </div>

                            </div>

                            <!-- ====== TABLE ====== -->
                            <div class="mt-4 bg-[#0F1029] rounded-md  overflow-hidden">
                                <div class="relative w-full overflow-x-auto">
                                    <table class="w-full text-sm">
                                        <thead class="bg-[#171836] text-slate-300">
                                            <tr>
                                                <th class="px-4 py-3 text-left font-semibold">
                                                    <button class="inline-flex items-center gap-1"
                                                        @click="toggleHistSort('date')">
                                                        DATE
                                                        <span class="text-xs opacity-70">
                                                            <span v-if="histSort.key !== 'date'">⇅</span>
                                                            <span v-else>{{ histSort.dir === 'asc' ? '▲' : '▼' }}</span>
                                                        </span>
                                                    </button>
                                                </th>
                                                <th class="px-4 py-3 text-left font-semibold">
                                                    <button class="inline-flex items-center gap-1"
                                                        @click="toggleHistSort('position')">
                                                        POSITION
                                                        <span class="text-xs opacity-70">
                                                            <span v-if="histSort.key !== 'position'">⇅</span>
                                                            <span v-else>{{ histSort.dir === 'asc' ? '▲' : '▼' }}</span>
                                                        </span>
                                                    </button>
                                                </th>
                                                <th class="px-4 py-3 text-left font-semibold">
                                                    <button class="inline-flex items-center gap-1"
                                                        @click="toggleHistSort('traffic')">
                                                        TRAFFIC
                                                        <span class="text-xs opacity-70">
                                                            <span v-if="histSort.key !== 'traffic'">⇅</span>
                                                            <span v-else>{{ histSort.dir === 'asc' ? '▲' : '▼' }}</span>
                                                        </span>
                                                    </button>
                                                </th>
                                                <th class="px-4 py-3 text-left font-semibold">
                                                    <button class="inline-flex items-center gap-1"
                                                        @click="toggleHistSort('impressions')">
                                                        IMPRESSIONS
                                                        <span class="text-xs opacity-70">
                                                            <span v-if="histSort.key !== 'impressions'">⇅</span>
                                                            <span v-else>{{ histSort.dir === 'asc' ? '▲' : '▼' }}</span>
                                                        </span>
                                                    </button>
                                                </th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <!-- Shimmer rows while loading -->
                                            <template v-if="loading">
                                                <tr v-for="i in 8" :key="'shimmer-' + i"
                                                    class="border-t border-white/10">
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

                                            <!-- Real rows -->
                                            <template v-else>
                                                <tr v-for="row in histPagedRows" :key="row.dateISO"
                                                    class="border-t border-white/10 hover:bg-white/5">
                                                    <td class="px-4 py-3 text-slate-200">{{ row.dateLabel }}</td>
                                                    <td class="px-4 py-3">
                                                        <div class="flex items-center gap-2">
                                                            <svg viewBox="0 0 24 24" class="w-4 h-4"
                                                                :fill="row.position === 1 ? '#ffba18' : '#9CA3AF'">
                                                                <path
                                                                    d="M5 17h14l-1.5-8-4.5 3-3-6-3 6-4.5-3L5 17zm-1 2h16v2H4v-2z" />
                                                            </svg>
                                                            <span class="text-slate-100">{{ row.position }}</span>
                                                        </div>
                                                    </td>
                                                    <td class="px-4 py-3"><span class="text-slate-100">{{
                                                        formatInt(row.traffic) }}</span></td>
                                                    <td class="px-4 py-3"><span class="text-slate-100">{{
                                                        formatInt(row.impressions) }}</span></td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- pagination -->
                                <div
                                    class="flex items-center justify-between px-4 py-3 border-t border-white/10 bg-[#0F1029]">
                                    <div class="text-xs text-slate-400">
                                        {{ histStartIndex + 1 }}–{{ histEndIndex }} of {{ histRows.length }} results
                                        shown
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <button
                                            class="px-2 py-1 text-xs  rounded disabled:opacity-40 text-slate-200 hover:bg-white/5"
                                            :disabled="histPage === 1" @click="histPage = histPage - 1">‹</button>

                                        <button v-for="p in histVisiblePages" :key="'hp' + p"
                                            class="px-2 py-1 text-xs  rounded text-slate-200 hover:bg-white/5"
                                            :class="p === histPage ? 'bg-white/10' : ''" @click="histPage = p">{{ p
                                            }}</button>

                                        <button
                                            class="px-2 py-1 text-xs  rounded disabled:opacity-40 text-slate-200 hover:bg-white/5"
                                            :disabled="histPage === histTotalPages"
                                            @click="histPage = histPage + 1">›</button>

                                        <div class="ml-4">
                                            <select v-model.number="histPerPage"
                                                class="bg-transparent border border-white/15 rounded px-2 py-1 text-xs w-[120px] text-slate-200">
                                                <option class="bg-[#0B0B1F]" :value="10">10 / page</option>
                                                <option class="bg-[#0B0B1F]" :value="25">25 / page</option>
                                                <option class="bg-[#0B0B1F]" :value="50">50 / page</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /TABLE -->
                        </div>
                    </div>


                    <!-- =================== ON-PAGE AUDIT =================== -->
                    <div v-else-if="activeTab === 'audit'" class="space-y-4">
                        <!-- TOP: Keyword select + Run audit -->
                        <div class="p-4">
                            <div class="flex flex-wrap items-center gap-4">
                                <label class="text-sm text-slate-300 w-full sm:w-auto">Keyword</label>

                                <div class="relative">
                                    <select v-model="auditKeyword"
                                        class="appearance:none w-[280px] sm:w-[320px] rounded-md border border-white/15 bg-[#0F1029] text-sm text-slate-200 pl-3 pr-9 py-2.5 focus:outline-none focus:ring-2 focus:ring-white/10">
                                        <option disabled value="" class="bg-[#0B0B1F] text-slate-400">Search for
                                            keyword...</option>
                                        <option v-for="opt in keywordOptions" :key="opt" :value="opt"
                                            class="bg-[#0B0B1F]">{{ opt }}
                                        </option>
                                    </select>
                                    <!-- caret -->
                                    <svg class="pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"
                                        viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>

                                <button :disabled="!auditKeyword" @click="runAudit"
                                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-md text-sm font-medium text-white disabled:opacity-50"
                                    style="background:#7a9ad0">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                                        <path
                                            d="M6 2a2 2 0 00-2 2v16a2 2 0 002 2h7a2 2 0 002-2V9.5L10.5 2H6zm7 1.5L18.5 9H13V3.5z" />
                                    </svg>
                                    Run Onpage Audit
                                </button>
                            </div>
                        </div>

                        <!-- Results only after clicking the button -->
                        <template v-if="showAuditResults">
                            <!-- Selected keyword (as in screenshot) -->
                            <div class="px-1">
                                <div class="text-sm text-slate-300">
                                    <span class="mr-2">Keyword:</span>
                                    <span class="font-semibold text-white">{{ auditKeyword }}</span>
                                </div>
                                <div class="mt-1 w-48 relative">
                                    <div class="h-0.5 bg-[#f5a623] w-36"></div>
                                    <div class="h-0.5 bg-white/10 w-full -mt-0.5"></div>
                                </div>
                            </div>

                            <!-- Two-column: left (accordions) / right (tech + speed) -->
                            <div class="grid grid-cols-1 xl:grid-cols-3 gap-4">
                                <!-- ===== LEFT: Accordion cards ===== -->
                                <div class="space-y-4 xl:col-span-2">
                                    <!-- Content Score -->
                                    <div class="bg-[#0F1029] rounded-md  overflow-hidden">
                                        <button class="w-full px-4 py-3 flex items-center justify-between"
                                            @click="togglePanel('content')">
                                            <div class="flex items-center gap-2">
                                                <span class="text-red-400">
                                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                                                        <path
                                                            d="M12 2a10 10 0 100 20 10 10 0 000-20zm1 14h-2v-2h2v2zm0-4h-2V6h2v6z" />
                                                    </svg>
                                                </span>
                                                <span class="font-semibold text-slate-100">Content Score is Bad.</span>
                                                <span class="ml-2 text-xs text-slate-400">Average Content Score between
                                                    top competitors is 54.</span>
                                            </div>
                                            <div class="flex items-center gap-3">
                                                <span
                                                    class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-white/5 text-slate-100  text-sm font-semibold">{{
                                                        audit.contentScore }}</span>
                                                <svg class="w-4 h-4 text-slate-400" viewBox="0 0 20 20"
                                                    fill="currentColor">
                                                    <path fill-rule="evenodd"
                                                        d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                        </button>

                                        <div v-show="contentOpen" class="px-4 pb-4">
                                            <div class="relative h-[260px] bg-[#0F1029]">
                                                <canvas ref="contentChartEl"></canvas>
                                            </div>

                                            <!-- little legend -->
                                            <div class="mt-3 flex items-center gap-5 text-xs text-slate-300">
                                                <div class="flex items-center gap-2">
                                                    <span class="inline-block w-2.5 h-2.5 rounded-full"
                                                        style="background:#7C3AED"></span>
                                                    <span>You</span>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <span
                                                        class="inline-block w-2.5 h-2.5 rounded-full bg-slate-400/60"></span>
                                                    <span>Competitors</span>
                                                </div>
                                                <div class="flex items-center gap-2">
                                                    <span class="inline-block w-2.5 h-2.5 rounded-full"
                                                        style="background:#10B981"></span>
                                                    <span>Suggested Range</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Word Count -->
                                    <div class="bg-[#0F1029] rounded-md  overflow-hidden">
                                        <button class="w-full px-4 py-3 flex items-center justify-between"
                                            @click="togglePanel('word')">
                                            <div class="flex items-center gap-2">
                                                <span class="text-amber-400">
                                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                                                        <path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z" />
                                                    </svg>
                                                </span>
                                                <span class="font-semibold text-slate-100">Word Count is lower than
                                                    average.</span>
                                                <span class="ml-2 text-xs text-slate-400">Suggested Word Count is 921 to
                                                    2,609.</span>
                                            </div>
                                            <div class="flex items-center gap-3">
                                                <span class="text-xs text-slate-300">{{ audit.content.wordCount }}
                                                    words</span>
                                                <svg class="w-4 h-4 text-slate-400" viewBox="0 0 20 20"
                                                    fill="currentColor">
                                                    <path fill-rule="evenodd"
                                                        d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                        </button>

                                        <div v-show="wordOpen" class="px-4 pb-4">
                                            <div class="relative h-[260px]">
                                                <canvas ref="wordChartEl"></canvas>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Readability -->
                                    <div class="bg-[#0F1029] rounded-md  overflow-hidden">
                                        <button class="w-full px-4 py-3 flex items-center justify-between"
                                            @click="togglePanel('read')">
                                            <div class="flex items-center gap-2">
                                                <span class="text-sky-400">
                                                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                                                        <path
                                                            d="M12 3l9 4v10l-9 4-9-4V7l9-4zm0 2.18L6 7.5v7.99l6 2.67 6-2.67V7.5l-6-2.32z" />
                                                    </svg>
                                                </span>
                                                <span class="font-semibold text-slate-100">Readability is Good.</span>
                                                <span class="ml-2 text-xs text-slate-400">Average Readability between
                                                    top
                                                    competitors is High School-level.</span>
                                            </div>
                                            <div class="text-xs text-slate-300">{{ audit.readability.label }}</div>
                                        </button>

                                        <div v-show="readOpen" class="px-4 pb-4">
                                            <div class="relative h-[260px]">
                                                <canvas ref="readChartEl"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- ===== RIGHT: Technical Score + Page Speed ===== -->
                                <div class="space-y-4">
                                    <!-- Technical Score card -->
                                    <div class="bg-[#0F1029] rounded-md  p-4">
                                        <div class="flex items-start justify-between">
                                            <div class="flex items-center gap-2">
                                                <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                                <div class="font-semibold text-slate-100">Technical Score is Very Good.
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <div
                                                    class="w-8 h-8 rounded-full bg-green-500/10 text-green-400 border border-green-500/30 flex items-center justify-center text-sm font-bold">
                                                    {{ techScore }}
                                                </div>
                                            </div>
                                        </div>
                                        <button
                                            class="mt-3 inline-flex items-center gap-2 px-3 py-1.5 rounded-md text-xs font-semibold text-white"
                                            style="background:#1f6feb">
                                            View Issues
                                        </button>
                                    </div>

                                    <!-- Page Speed Test -->
                                    <div class="bg-[#0F1029] rounded-md ">
                                        <div
                                            class="px-4 py-3 border-b border-white/10 flex items-center justify-between">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-4 h-4 text-slate-300" viewBox="0 0 24 24"
                                                    fill="currentColor">
                                                    <path
                                                        d="M12 3a9 9 0 100 18 9 9 0 000-18zm.75 4.5v5.25l4.5 2.625-.75 1.299L11.25 13V7.5h1.5z" />
                                                </svg>
                                                <div class="font-semibold text-slate-100">Page Speed Test</div>
                                                <svg class="w-3.5 h-3.5 text-slate-400" fill="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path
                                                        d="M12 2a10 10 0 100 20 10 10 0 000-20zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z" />
                                                </svg>
                                            </div>
                                            <button class="text-slate-400 hover:text-slate-200"
                                                @click="speedCollapsed = !speedCollapsed">
                                                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd"
                                                        d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </div>

                                        <!-- Failed strips -->
                                        <div class="px-4 pt-3 space-y-2">
                                            <div
                                                class="flex items-center gap-2 text-[11px] text-red-300 bg-red-500/10 border border-red-500/30 rounded px-2 py-1">
                                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor">
                                                    <path d="M12 2 1 21h22L12 2zm1 15h-2v-2h2v2zm0-4h-2V9h2v4z" />
                                                </svg>
                                                Desktop Core Web Vitals: Failed
                                            </div>
                                            <div
                                                class="flex items-center gap-2 text-[11px] text-red-300 bg-red-500/10 border border-red-500/30 rounded px-2 py-1">
                                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor">
                                                    <path d="M12 2 1 21h22L12 2zm1 15h-2v-2h2v2zm0-4h-2V9h2v4z" />
                                                </svg>
                                                Mobile Core Web Vitals: Failed
                                            </div>
                                        </div>

                                        <div v-show="!speedCollapsed" class="px-4 pb-3">
                                            <!-- Tabs -> styled like screenshot -->
                                            <div class="mt-3">
                                                <div class="flex gap-6 border-b border-white/10">
                                                    <button class="relative pb-1 -mb-px"
                                                        :class="speedTab === 'desktop' ? 'text-white' : 'text-slate-300'"
                                                        @click="speedTab = 'desktop'">
                                                        <span class="font-medium text-sm">Desktop</span>
                                                        <span
                                                            class="relative inline-flex items-center justify-center w-5 h-5 ml-1 rounded-full bg-white/5  text-[11px] text-slate-200">
                                                            2
                                                            <span
                                                                class="absolute -top-0.5 right-0.5 w-1 h-1 rounded-full"
                                                                style="background:#f59e0b"></span>
                                                        </span>
                                                        <span v-if="speedTab === 'desktop'"
                                                            class="absolute left-0 right-0 -bottom-px h-0.5 bg-[#f59e0b]"></span>
                                                    </button>

                                                    <button class="relative pb-1 -mb-px"
                                                        :class="speedTab === 'mobile' ? 'text-white' : 'text-slate-300'"
                                                        @click="speedTab = 'mobile'">
                                                        <span class="font-medium text-sm">Mobile</span>
                                                        <span
                                                            class="relative inline-flex items-center justify-center w-5 h-5 ml-1 rounded-full bg-white/5  text-[11px] text-slate-200">
                                                            3
                                                            <span
                                                                class="absolute -top-0.5 right-0.5 w-1 h-1 rounded-full"
                                                                style="background:#ef4444"></span>
                                                        </span>
                                                        <span v-if="speedTab === 'mobile'"
                                                            class="absolute left-0 right-0 -bottom-px h-0.5 bg-[#f59e0b]"></span>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Metrics -->
                                            <div class="mt-3">
                                                <div class="grid grid-cols-2 gap-y-2 text-xs">
                                                    <div class="text-slate-300">Cumulative Layout Shift</div>
                                                    <div class="flex items-center justify-between">
                                                        <div class="text-slate-100">{{ currentSpeed.cls }}</div>
                                                        <span
                                                            class="px-2 py-0.5 rounded border text-[11px] text-slate-200"
                                                            :class="badgeClass(currentSpeed.clsStatus)">
                                                            {{ currentSpeed.clsStatus }}
                                                        </span>
                                                    </div>

                                                    <div class="text-slate-300">First Input Delay</div>
                                                    <div class="flex items-center justify-between">
                                                        <div class="text-slate-100">{{ currentSpeed.fid }}</div>
                                                        <span
                                                            class="px-2 py-0.5 rounded border text-[11px] text-slate-200"
                                                            :class="badgeClass(currentSpeed.fidStatus)">
                                                            {{ currentSpeed.fidStatus }}
                                                        </span>
                                                    </div>

                                                    <div class="text-slate-300">Largest Contentful Paint</div>
                                                    <div class="flex items-center justify-between">
                                                        <div class="text-slate-100">{{ currentSpeed.lcp }}</div>
                                                        <span
                                                            class="px-2 py-0.5 rounded border text-[11px] text-slate-200"
                                                            :class="badgeClass(currentSpeed.lcpStatus)">
                                                            {{ currentSpeed.lcpStatus }}
                                                        </span>
                                                    </div>

                                                    <div class="text-slate-300">Speed Index</div>
                                                    <div class="flex items-center justify-between">
                                                        <div class="text-slate-100">{{ currentSpeed.si }}</div>
                                                        <span
                                                            class="px-2 py-0.5 rounded border text-[11px] text-slate-200"
                                                            :class="badgeClass(currentSpeed.siStatus)">
                                                            {{ currentSpeed.siStatus }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /RIGHT -->
                            </div>

                            <!-- ======= COMPETITOR TABLE ======= -->
                            <div class=" bg-[#0F1029] rounded-md  overflow-hidden">
                                <div class="px-4 py-3 flex items-center justify-between">
                                    <div class="font-semibold text-slate-100">Performance against competitors</div>
                                    <div class="text-xs text-slate-400">SERPs Updated at: September 3, 2025 – 06:09 AM
                                    </div>
                                </div>

                                <div class="relative w-full overflow-x-auto">
                                    <table class="w-full min-w-[1200px]">
                                        <thead class="bg-[#171836] text-slate-300 text-sm">
                                            <tr>
                                                <th class="px-4 py-2 text-left">YOU VS COMPETITION</th>
                                                <th class="px-3 py-2 text-left">POS</th>
                                                <th class="px-3 py-2 text-left">DA</th>
                                                <th class="px-3 py-2 text-left">DOMAIN RATING</th>
                                                <th class="px-3 py-2 text-left">REF. DOMAINS</th>
                                                <th class="px-3 py-2 text-left">SPAM SCORE</th>
                                                <th class="px-3 py-2 text-left">LOAD TIME</th>
                                                <th class="px-3 py-2 text-left">CONTENT SCORE</th>
                                                <th class="px-3 py-2 text-left">WORDS MIS. IN TITLE</th>
                                                <th class="px-3 py-2 text-left">WORD COUNT</th>
                                                <th class="px-3 py-2 text-left">READABILITY</th>
                                                <th class="px-3 py-2 text-left">DOMAIN TRAFFIC</th>
                                            </tr>
                                        </thead>

                                        <tbody class="divide-y divide-white/10">
                                            <tr v-for="r in serpVisibleRows" :key="r.id"
                                                :class="['hover:bg-white/5', r.isYou ? 'ring-1 ring-violet-400/30 bg-violet-400/5' : '']">
                                                <td class="px-4 py-3 text-sm">
                                                    <div class="flex items-start gap-3">
                                                        <div
                                                            class="w-6 h-6 rounded bg-white/10 flex items-center justify-center text-[10px] text-slate-300">
                                                            ●</div>
                                                        <div>
                                                            <div class="flex items-center gap-2">
                                                                <a :href="r.url" target="_blank"
                                                                    class="text-white font-medium hover:underline">{{
                                                                        r.title }}</a>
                                                                <span v-if="r.isYou"
                                                                    class="text-[10px] w-[80px] px-1.5 py-0.5 rounded bg-violet-500/15 text-violet-300 border border-violet-400/30">Your
                                                                    page</span>
                                                            </div>
                                                            <div
                                                                class="text-[11px] text-slate-400 truncate max-w-[420px]">
                                                                {{ r.url }}
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>

                                                <td class="p-2 text-sm">
                                                    <Pill :value="r.pos" />
                                                </td>
                                                <td class="p-2 text-sm">-</td>
                                                <td class="p-2 text-sm">
                                                    <Pill :value="r.dr" />
                                                </td>
                                                <td class="p-2 text-sm text-slate-200">{{ r.ref || '-' }}</td>
                                                <td class="p-2 text-sm">
                                                    <Pill :value="r.spam" dot-color="#10B981" />
                                                </td>
                                                <td class="p-2 text-sm">
                                                    <Pill :value="r.load" dot-color="#10B981" />
                                                </td>
                                                <td class="p-2 text-sm">
                                                    <Score :score="r.cscore" />
                                                </td>
                                                <td class="p-2  text-sm text-slate-200">{{ r.wordsMiss ?? '-' }}</td>
                                                <td class="p-2  text-sm text-slate-200">{{ r.wc ?? '-' }}</td>
                                                <td class="p-2  text-sm text-slate-200">{{ r.readability ?? '-' }}</td>
                                                <td class="p-2  text-sm text-slate-200">{{ r.traffic ?? '-' }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- table footer -->
                                <div
                                    class="px-4 py-3 flex items-center justify-between border-t border-white/10 bg-[#0F1029]">
                                    <button
                                        class="px-2 py-1  rounded text-xs text-slate-200 disabled:opacity-40 hover:bg-white/5"
                                        :disabled="serpPage === 1" @click="serpPage--">‹</button>
                                    <div class="ml-auto flex items-center gap-1">
                                        <button v-for="n in serpTotalPages" :key="'p' + n"
                                            class="px-2 py-1  rounded text-xs text-slate-200 hover:bg-white/5"
                                            :class="serpPage === n ? 'bg-white/10' : ''" @click="serpPage = n">
                                            {{ n }}
                                        </button>
                                    </div>
                                    <button
                                        class="ml-1 px-2 py-1  rounded text-xs text-slate-200 disabled:opacity-40 hover:bg-white/5"
                                        :disabled="serpPage === serpTotalPages" @click="serpPage++">›</button>
                                </div>
                            </div>


                            <!-- ===== NEW: Topical Terms / Questions (tabbed table) ===== -->
                            <div class="mt-6 bg-[#0F1029] rounded-md  overflow-hidden">
                                <!-- header strip with helper text -->
                                <div class="px-4 py-3 border-b border-white/10">
                                    <div class="flex items-center justify-between">
                                        <div class="flex gap-6">
                                            <button class="relative pb-1 -mb-px"
                                                :class="tqTab === 'terms' ? 'text-white' : 'text-slate-300'"
                                                @click="tqTab = 'terms'">
                                                <span class="font-semibold text-sm">Topical Terms</span>
                                                <span v-if="tqTab === 'terms'"
                                                    class="absolute left-0 right-0 -bottom-px h-0.5 bg-[#f59e0b]"></span>
                                            </button>
                                            <button class="relative pb-1 -mb-px"
                                                :class="tqTab === 'questions' ? 'text-white' : 'text-slate-300'"
                                                @click="tqTab = 'questions'">
                                                <span class="font-semibold text-sm">Questions</span>
                                                <span v-if="tqTab === 'questions'"
                                                    class="absolute left-0 right-0 -bottom-px h-0.5 bg-[#f59e0b]"></span>
                                            </button>
                                        </div>

                                        <div class="hidden md:block text-sm text-slate-400">
                                            Review the list of important terms and apply presented suggestions if it
                                            makes sense.
                                        </div>
                                    </div>
                                </div>

                                <!-- TERMS table -->
                                <div v-show="tqTab === 'terms'" class="relative overflow-x-auto">
                                    <table class="w-full min-w-[760px] text-sm">
                                        <thead class="bg-[#171836] text-slate-300">
                                            <tr>
                                                <th class="px-4 py-2 text-left">TERMS</th>
                                                <th class="px-4 py-2 text-left">USAGE</th>
                                                <th class="px-4 py-2 text-left">MSV</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-white/10">
                                            <tr v-for="t in termsPaged" :key="t.term" class="hover:bg-white/5">
                                                <td class="px-4 py-2 text-slate-100">{{ t.term }}</td>
                                                <td class="px-4 py-2 text-slate-100">{{ t.usage }}</td>
                                                <td class="px-4 py-2 text-slate-100">{{ formatCompact(t.msv) }}</td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <div
                                        class="px-4 py-3 flex items-center justify-between border-t border-white/10 bg-[#0F1029]">
                                        <div class="text-xs text-slate-400">
                                            {{ termsStart + 1 }}–{{ termsEnd }} of {{ termsRows.length }} results shown
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <button
                                                class="px-2 py-1 text-xs  rounded disabled:opacity-40 text-slate-200 hover:bg-white/5"
                                                :disabled="termsPage === 1" @click="termsPage--">‹</button>
                                            <button v-for="n in termsTotal" :key="'tt' + n"
                                                class="px-2 py-1 text-xs  rounded text-slate-200 hover:bg-white/5"
                                                :class="termsPage === n ? 'bg-white/10' : ''" @click="termsPage = n">
                                                {{ n }}
                                            </button>
                                            <button
                                                class="px-2 py-1 text-xs  rounded disabled:opacity-40 text-slate-200 hover:bg-white/5"
                                                :disabled="termsPage === termsTotal" @click="termsPage++">
                                                ›
                                            </button>

                                            <div class="ml-4">
                                                <select v-model.number="termsPer"
                                                    class="bg-transparent border border-white/15 rounded px-2 py-1 text-xs w-[120px] text-slate-200">
                                                    <option class="bg-[#0B0B1F]" :value="10">10 / page</option>
                                                    <option class="bg-[#0B0B1F]" :value="25">25 / page</option>
                                                    <option class="bg-[#0B0B1F]" :value="50">50 / page</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- QUESTIONS table -->
                                <div v-show="tqTab === 'questions'" class="relative overflow-x-auto">
                                    <table class="w-full min-w-[760px] text-sm">
                                        <thead class="bg-[#171836] text-slate-300">
                                            <tr>
                                                <th class="px-4 py-2 text-left">KEYWORD</th>
                                                <th class="px-4 py-2 text-left">USAGE</th>
                                                <th class="px-4 py-2 text-left">CPC</th>
                                                <th class="px-4 py-2 text-left">SV</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-white/10">
                                            <tr v-for="q in qPaged" :key="q.keyword" class="hover:bg-white/5">
                                                <td class="px-4 py-2 text-slate-100">{{ q.keyword }}</td>
                                                <td class="px-4 py-2 text-slate-100">{{ q.usage }}</td>
                                                <td class="px-4 py-2 text-slate-100">${{ q.cpc }}</td>
                                                <td class="px-4 py-2 text-slate-100">{{ formatCompact(q.sv) }}</td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <div
                                        class="px-4 py-3 flex items-center justify-between border-t border-white/10 bg-[#0F1029]">
                                        <div class="text-xs text-slate-400">
                                            {{ qStart + 1 }}–{{ qEnd }} of {{ qRows.length }} results shown
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <button
                                                class="px-2 py-1 text-xs  rounded disabled:opacity-40 text-slate-200 hover:bg-white/5"
                                                :disabled="qPage === 1" @click="qPage--">‹</button>
                                            <button v-for="n in qTotal" :key="'qq' + n"
                                                class="px-2 py-1 text-xs  rounded text-slate-200 hover:bg-white/5"
                                                :class="qPage === n ? 'bg-white/10' : ''" @click="qPage = n">
                                                {{ n }}
                                            </button>
                                            <button
                                                class="px-2 py-1 text-xs  rounded disabled:opacity-40 text-slate-200 hover:bg-white/5"
                                                :disabled="qPage === qTotal" @click="qPage++">
                                                ›
                                            </button>

                                            <div class="ml-4">
                                                <select v-model.number="qPer"
                                                    class="bg-transparent border border-white/15 rounded px-2 py-1 text-xs w-[120px] text-slate-200">
                                                    <option class="bg-[#0B0B1F]" :value="10">10 / page</option>
                                                    <option class="bg-[#0B0B1F]" :value="25">25 / page</option>
                                                    <option class="bg-[#0B0B1F]" :value="50">50 / page</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /Topical Terms / Questions -->

                            <!-- ======= Recommended Inlinks ======= -->
                            <div class=" mt-4">
                                <div class="pt-4">
                                    <div class="text-sm font-semibold text-slate-100">Recommended Inlinks</div>
                                    <p class="text-[13px] text-slate-400 mt-1">
                                        Internal links are hyperlinks that point at (target) the same domain as the
                                        domain that the link exists on (source).
                                        They help webcrawlers navigate through your website and understand how your
                                        content interrelates. To optimize your content,
                                        include relevant internal links.
                                    </p>
                                </div>

                                <div class=" rounded-md bg-[#0F1029] p-2">
                                    <div class="px-4 py-2 flex items-center gap-3">
                                        <label class="inline-flex items-center gap-2 text-sm text-slate-300">
                                            <input type="checkbox" v-model="onlyNotLinking"
                                                class="rounded border-white/20 bg-transparent text-white focus:ring-white/20" />
                                            Show only not linking
                                        </label>
                                    </div>

                                    <div class="relative overflow-x-auto ">
                                        <table class="w-full min-w-[880px]">
                                            <thead class="bg-[#171836] text-slate-300 text-sm">
                                                <tr>
                                                    <th class="px-4 py-2 text-left w-2/3">INLINKING PAGES</th>
                                                    <th class="px-4 py-2 text-left w-1/6">IS LINKING</th>
                                                    <th class="px-4 py-2 w-8"></th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-white/10 text-sm">
                                                <tr v-for="row in inlinksVisible" :key="row.url"
                                                    class="hover:bg-white/5">
                                                    <td class="px-4 py-2">
                                                        <a :href="row.url" target="_blank"
                                                            class="text-blue-400 hover:underline">{{ row.url }}</a>
                                                    </td>
                                                    <td class="px-4 py-2">
                                                        <svg v-if="row.isLinking" class="w-4 h-4 text-green-400"
                                                            viewBox="0 0 20 20" fill="currentColor">
                                                            <path fill-rule="evenodd"
                                                                d="M16.707 5.293a1 1 0 00-1.414 0L8 12.586 4.707 9.293A1 1 0 003.293 10.707l4 4a1 1 0 001.414 0l8-8a1 1 0 000-1.414z"
                                                                clip-rule="evenodd" />
                                                        </svg>
                                                        <span v-else class="text-slate-500 text-xs">—</span>
                                                    </td>
                                                    <td class="px-4 py-2 text-right">
                                                        <button class="text-slate-400 hover:text-slate-200">
                                                            <svg class="w-4 h-4" viewBox="0 0 20 20"
                                                                fill="currentColor">
                                                                <path
                                                                    d="M6 10a2 2 0 11-4 0 2 2 0 014 0zm6 0a2 2 0 11-4 0 2 2 0 014 0zm2 2a2 2 0 100-4 2 2 0 000 4z" />
                                                            </svg>
                                                        </button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- footer / pagination -->
                                    <div
                                        class="px-4 py-3 flex items-center justify-between border-t border-white/10 bg-[#0F1029]">
                                        <div class="text-xs text-slate-400">
                                            {{ inlinksStart + 1 }} - {{ inlinksEnd }} of {{ inlinksFiltered.length }}
                                            results shown
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <button
                                                class="px-2 py-1 text-xs  rounded disabled:opacity-40 text-slate-200 hover:bg-white/5"
                                                :disabled="inlinksPage === 1" @click="inlinksPage--">‹</button>

                                            <button v-for="n in inlinksTotalPages" :key="'i' + n"
                                                class="px-2 py-1 text-xs  rounded text-slate-200 hover:bg-white/5"
                                                :class="inlinksPage === n ? 'bg-white/10' : ''"
                                                @click="inlinksPage = n">
                                                {{ n }}
                                            </button>

                                            <button
                                                class="px-2 py-1 text-xs  rounded disabled:opacity-40 text-slate-200 hover:bg-white/5"
                                                :disabled="inlinksPage === inlinksTotalPages"
                                                @click="inlinksPage++">›</button>

                                            <div class="ml-4">
                                                <select v-model.number="inlinksPer"
                                                    class="bg-transparent border border-white/15 rounded px-2 py-1 text-xs w-[120px] text-slate-200">
                                                    <option class="bg-[#0B0B1F]" :value="10">10 / page</option>
                                                    <option class="bg-[#0B0B1F]" :value="25">25 / page</option>
                                                    <option class="bg-[#0B0B1F]" :value="50">50 / page</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ======= Recommended Outlinks ======= -->
                            <div class="mt-6">
                                <div class="text-sm font-semibold text-slate-100">Recommended Outlinks</div>
                                <p class="text-[13px] text-slate-400 mt-1">
                                    Outlinks provide your content with greater authority and give webcrawlers more
                                    context as to what your content is about. To
                                    optimize your content, include relevant outlinks.
                                </p>

                                <div class="mt-2  rounded-md bg-[#0F1029] p-2">
                                    <div class="px-4 py-2 flex items-center gap-3">
                                        <label class="inline-flex items-center gap-2 text-sm text-slate-300">
                                            <input type="checkbox" v-model="outOnlyNotLinking"
                                                class="rounded border-white/20 bg-transparent text-white focus:ring-white/20" />
                                            Show only not linking
                                        </label>
                                    </div>

                                    <div class="relative overflow-x-auto">
                                        <table class="w-full min-w-[880px]">
                                            <thead class="bg-[#171836] text-slate-300 text-sm">
                                                <tr>
                                                    <th class="px-4 py-2 text-left w-2/3">OUTLINKING PAGES</th>
                                                    <th class="px-4 py-2 text-left w-1/6">IS LINKING</th>
                                                    <th class="px-4 py-2 w-8"></th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-white/10 text-sm">
                                                <tr v-for="row in outVisible" :key="row.url" class="hover:bg-white/5">
                                                    <td class="px-4 py-2">
                                                        <a :href="row.url" target="_blank"
                                                            class="text-blue-400 hover:underline">{{ row.url }}</a>
                                                    </td>
                                                    <td class="px-4 py-2">
                                                        <div class="flex items-center gap-2">
                                                            <svg v-if="row.isLinking" class="w-4 h-4 text-green-400"
                                                                viewBox="0 0 20 20" fill="currentColor">
                                                                <path fill-rule="evenodd"
                                                                    d="M16.707 5.293a1 1 0 00-1.414 0L8 12.586 4.707 9.293A1 1 0 003.293 10.707l4 4a1 1 0 001.414 0l8-8a1 1 0 000-1.414z"
                                                                    clip-rule="evenodd" />
                                                            </svg>
                                                            <svg v-else class="w-4 h-4 text-slate-500"
                                                                viewBox="0 0 24 24" fill="currentColor">
                                                                <path d="M6 18L18 6M6 6l12 12M6 6l12 12M18 6L6 18" />
                                                            </svg>
                                                            <span v-if="row.isLinking"
                                                                class="text-xs font-mono text-slate-400">&lt;{{
                                                                    row.where
                                                                }}&gt;</span>
                                                        </div>
                                                    </td>
                                                    <td class="px-4 py-2 text-right">
                                                        <button class="text-slate-400 hover:text-slate-200">
                                                            <svg class="w-4 h-4" viewBox="0 0 20 20"
                                                                fill="currentColor">
                                                                <path
                                                                    d="M6 10a2 2 0 11-4 0 2 2 0 014 0zm6 0a2 2 0 11-4 0 2 2 0 014 0zm2 2a2 2 0 100-4 2 2 0 000 4z" />
                                                            </svg>
                                                        </button>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- footer / pagination -->
                                    <div
                                        class="px-4 py-3 flex items-center justify-between border-t border-white/10 bg-[#0F1029]">
                                        <div class="text-xs text-slate-400">
                                            {{ outStart + 1 }} - {{ outEnd }} of {{ outFiltered.length }} results shown
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <button
                                                class="px-2 py-1 text-xs  rounded disabled:opacity-40 text-slate-200 hover:bg-white/5"
                                                :disabled="outPage === 1" @click="outPage--">‹</button>

                                            <button v-for="n in outTotalPages" :key="'o' + n"
                                                class="px-2 py-1 text-xs  rounded text-slate-200 hover:bg-white/5"
                                                :class="outPage === n ? 'bg-white/10' : ''" @click="outPage = n">
                                                {{ n }}
                                            </button>

                                            <button
                                                class="px-2 py-1 text-xs  rounded disabled:opacity-40 text-slate-200 hover:bg-white/5"
                                                :disabled="outPage === outTotalPages" @click="outPage++">›</button>

                                            <div class="ml-4">
                                                <select v-model.number="outPer"
                                                    class="bg-transparent border border-white/15 rounded px-2 py-1 text-xs w-[120px] text-slate-200">
                                                    <option class="bg-[#0B0B1F]" :value="10">10 / page</option>
                                                    <option class="bg-[#0B0B1F]" :value="25">25 / page</option>
                                                    <option class="bg-[#0B0B1F]" :value="50">50 / page</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ======= Recommended Common Backlinks (with dropdown showing image) ======= -->
                            <div class="mt-6">
                                <div class="text-sm font-semibold text-slate-100">Recommended Common Backlinks</div>
                                <p class="text-[13px] text-slate-400 mt-1">Common backlinks are domains that are linking
                                    to at least 4 competitors from Top 20.</p>

                                <div class="mt-2  rounded-md bg-[#0F1029] overflow-hidden">
                                    <div class="relative overflow-x-auto">
                                        <table class="w-full min-w-[880px]">
                                            <thead class="bg-[#171836] text-slate-300 text-sm">
                                                <tr>
                                                    <th class="px-4 py-2 text-left">DOMAIN</th>
                                                    <th class="px-4 py-2 text-left">DOMAIN AUTHORITY</th>
                                                    <th class="px-4 py-2 text-left">COMPETITORS WITH LINKS</th>
                                                    <th class="px-2 py-2 w-8"></th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-white/10 text-sm">
                                                <template v-for="r in backVisible" :key="r.domain">
                                                    <tr class="hover:bg-white/5">
                                                        <td class="px-4 py-2">
                                                            <a :href="`https://${r.domain}`" target="_blank"
                                                                class="text-blue-400 hover:underline">{{ r.domain }}</a>
                                                            <svg class="inline w-3 h-3 ml-1 text-slate-400"
                                                                viewBox="0 0 20 20" fill="currentColor">
                                                                <path
                                                                    d="M12.293 2.293a1 1 0 011.414 0l4 4A1 1 0 0117 8h-1V6.414l-8.293 8.293a1 1 0 01-1.414-1.414L14.586 5H13a1 1 0 110-2h-0.707z" />
                                                            </svg>
                                                        </td>
                                                        <td class="px-4 py-2">
                                                            <span
                                                                class="inline-flex items-center gap-2 px-2 py-0.5 rounded bg-white/5 text-slate-200  text-xs">
                                                                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                                                {{ r.da }}
                                                            </span>
                                                        </td>
                                                        <td class="px-4 py-2">
                                                            <span
                                                                class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-white/5 text-slate-200  text-xs">
                                                                {{ r.competitors }}
                                                            </span>
                                                        </td>
                                                        <td class="px-2 py-2 text-right">
                                                            <button class="text-slate-300 hover:text-white"
                                                                @click="r._open = !r._open"
                                                                :aria-expanded="r._open ? 'true' : 'false'"
                                                                :title="r._open ? 'Hide details' : 'Show details'">
                                                                <svg class="w-4 h-4" viewBox="0 0 20 20"
                                                                    fill="currentColor">
                                                                    <path fill-rule="evenodd"
                                                                        d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                                                                        clip-rule="evenodd" />
                                                                </svg>
                                                            </button>
                                                        </td>
                                                    </tr>

                                                    <!-- dropdown row with the attached screenshot -->
                                                    <tr v-if="r._open">
                                                        <td colspan="4" class="bg-white/5">
                                                            <div class="px-4 py-3">
                                                                <div
                                                                    class="bg-[#0F1029] p-3  rounded-md">
                                                                    <img :src="r.preview || backPreview"
                                                                        alt="Common backlinks details preview"
                                                                        class="max-w-full rounded-md " />
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </template>
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- footer / pagination -->
                                    <div
                                        class="px-4 py-3 flex items-center justify-between border-t border-white/10 bg-[#0F1029]">
                                        <div class="text-xs text-slate-400">
                                            {{ backStart + 1 }}-{{ backEnd }} of {{ backRows.length }} results shown
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <button
                                                class="px-2 py-1 text-xs  rounded disabled:opacity-40 text-slate-200 hover:bg-white/5"
                                                :disabled="backPage === 1" @click="backPage--">‹</button>

                                            <button v-for="n in backTotalPages" :key="'b' + n"
                                                class="px-2 py-1 text-xs  rounded text-slate-200 hover:bg-white/5"
                                                :class="backPage === n ? 'bg-white/10' : ''" @click="backPage = n">
                                                {{ n }}
                                            </button>

                                            <button
                                                class="px-2 py-1 text-xs  rounded disabled:opacity-40 text-slate-200 hover:bg-white/5"
                                                :disabled="backPage === backTotalPages" @click="backPage++">
                                                ›
                                            </button>

                                            <div class="ml-4">
                                                <select v-model.number="backPer"
                                                    class="bg-transparent border border-white/15 rounded px-2 py-1 text-xs w-[120px] text-slate-200">
                                                    <option class="bg-[#0B0B1F]" :value="10">10 / page</option>
                                                    <option class="bg-[#0B0B1F]" :value="25">25 / page</option>
                                                    <option class="bg-[#0B0B1F]" :value="50">50 / page</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /NEW tables -->
                        </template>
                    </div>
                    <!-- /AUDIT -->
                </div>
            </div>
        </div>
    </Transition>
</template>


<script setup>
import { ref, reactive, onMounted, onBeforeUnmount, watch, nextTick, computed } from 'vue'
import { Chart, BarElement, BarController, LineElement, PointElement, LinearScale, CategoryScale, Tooltip, Filler, Legend } from 'chart.js'
Chart.register(BarElement, BarController, LineElement, PointElement, LinearScale, CategoryScale, Tooltip, Filler, Legend)

/* draw green suggested-range band behind bars/lines */
const rangeBand = {
    id: 'rangeBand',
    beforeDraw(chart, _args, opts) {
        if (!opts) return
        const { ctx, chartArea, scales } = chart
        if (!chartArea) return
        const y = scales.y
        if (!y) return
        const min = Number(opts.min ?? 0)
        const max = Number(opts.max ?? 0)
        const top = y.getPixelForValue(max)
        const bottom = y.getPixelForValue(min)
        ctx.save()
        ctx.fillStyle = 'rgba(16,185,129,.12)'
        ctx.strokeStyle = 'rgba(16,185,129,.55)'
        ctx.lineWidth = 1
        ctx.fillRect(chartArea.left, top, chartArea.right - chartArea.left, bottom - top)
        ctx.strokeRect(chartArea.left, top, chartArea.right - chartArea.left, bottom - top)
        ctx.restore()
    }
}
Chart.register(rangeBand)

/* props / emits */
const props = defineProps({
    isOpen: { type: Boolean, default: false },
    page: { type: Object, default: null },
    detail: { type: Object, default: null },
    loading: { type: Boolean, default: false },
    error: { type: String, default: "" }
})
defineEmits(['close'])

/* tabs */
const activeTab = ref('historical')
const keyword = computed(() => props.detail ? { keyword: props.detail.keyword || '' } : null)


/* ===== AUDIT: keyword select + trigger ===== */
const keywordOptions = [
    'garage doors',
    'garage door service chicopee',
    'garage door chicopee',
    'speedy garage door',
    'speedy garage services',
    'garage repair chicopee',
    'garage door chicopee ma',
    'garage doors chicopee ma',
    'garage door repair chicopee ma',
    'best garage door repair chicopee'
]
const auditKeyword = ref('')
const showAuditResults = ref(false)
function runAudit() {
    showAuditResults.value = true
    nextTick(() => {
        if (contentOpen.value) createContentChart()
        if (wordOpen.value) createWordChart()
        if (readOpen.value) createReadChart()
    })
}
watch(activeTab, (t) => {
    if (t === 'audit') {
        showAuditResults.value = false
        auditKeyword.value = ''
    }
})

/* formatting helpers */
const formatNum = (v, d = 0) =>
    (v == null ? '-' : Number(v).toLocaleString('en-US', { minimumFractionDigits: d, maximumFractionDigits: d }))
const formatInt = (v) => new Intl.NumberFormat('en-US', { maximumFractionDigits: 0 }).format(Number(v) || 0)
const formatCompact = (n) => new Intl.NumberFormat('en', { notation: 'compact' }).format(Number(n) || 0)
const prefixed = (u) => (u?.startsWith('http') ? u : `https://${u || ''}`)

/* ---------- HISTORICAL METRICS ---------- */
const histMetrics = computed(() => {
    if (props.loading || !props.detail) {
        return {
            traffic: { value: '—' },
            impressions: { value: '—' },
            rank: { value: '—' }
        }
    }
    const s = props.detail.summary || {}
    return {
        traffic: { value: formatInt(Number(s.totalClicks || 0)) },
        impressions: { value: formatInt(Number(s.totalImpressions || 0)) },
        rank: { value: Number(s.avgPosition ?? 0).toFixed(1) }
    }
})

const histRows = computed(() => {
    const hist = props.detail?.history || []
    return hist.map(h => {
        const d = new Date(h.date)
        return {
            dateISO: h.date,
            dateLabel: d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' }),
            position: Number(h.position) || 0,
            traffic: Number(h.clicks) || 0,
            impressions: Number(h.impressions) || 0
        }
    })
})

const histVisiblePages = computed(() => {
    const pages = histTotalPages.value
    if (pages <= 5) return Array.from({ length: pages }, (_, i) => i + 1)
    const p = histPage.value
    const set = new Set([1, p - 1, p, p + 1, pages])
    return Array.from(set).filter(n => n >= 1 && n <= pages).sort((a, b) => a - b)
})


const showTip = reactive({ traffic: false, impressions: false, position: false, keywords: false })
const currentRange = computed(() => '01 June 2025 – 01 September 2025')
const previousRange = computed(() => '28 February 2025 – 31 May 2025')

/* ---------- Chart (Historical) ---------- */
const PURPLE = '#7C3AED'
const BLUE = '#2563EB'
const GREEN = '#10B981'
const AMBER = '#F59E0B'
const withAlpha = (hex, a) => {
    const m = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex)
    const r = parseInt(m[1], 16),
        g = parseInt(m[2], 16),
        b = parseInt(m[3], 16)
    return `rgba(${r},${g},${b},${a})`
}


const histSort = reactive < { key: 'date' | 'position' | 'traffic' | 'impressions', dir: 'asc' | 'desc' } > ({
    key: 'date',
    dir: 'desc'
})
function toggleHistSort(key) {
    if (histSort.key === key) {
        histSort.dir = histSort.dir === 'asc' ? 'desc' : 'asc'
    } else {
        histSort.key = key
        histSort.dir = 'asc'
    }
}

const histSorted = computed(() => {
    const arr = [...histRows.value]
    const dir = histSort.dir === 'asc' ? 1 : -1

    arr.sort((a, b) => {
        let A = a[histSort.key]
        let B = b[histSort.key]

        if (histSort.key === 'date') {
            A = new Date(a.dateISO).getTime()
            B = new Date(b.dateISO).getTime()
        }

        return ((A > B) - (A < B)) * dir
    })

    return arr
})

const histPage = ref(1)
const histPerPage = ref(10)
const histTotalPages = computed(() => Math.max(1, Math.ceil(histSorted.value.length / histPerPage.value)))
const histStartIndex = computed(() => (histPage.value - 1) * histPerPage.value)
const histEndIndex = computed(() => Math.min(histStartIndex.value + histPerPage.value, histSorted.value.length))
const histPagedRows = computed(() => histSorted.value.slice(histStartIndex.value, histEndIndex.value))


const histChart = ref(null)
let histChartInstance = null

const activeMetric = ref('traffic')
function emphasizeActiveSeries() {
    if (!histChartInstance) return
    histChartInstance.data.datasets.forEach((ds) => {
        const isActive = ds._key === activeMetric.value
        ds.borderColor = isActive ? ds._base : withAlpha(ds._base, 0.35)
        ds.borderWidth = isActive ? 2.5 : 1.5
    })
    histChartInstance.update('none')
}


function destroyHistChart() {
    if (histChartInstance) { histChartInstance.destroy(); histChartInstance = null }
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
                    display: false,
                    reverse: true,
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
watch(activeMetric, () => emphasizeActiveSeries())

/* ---------- TABLE DATA ---------- */
const rows = reactive([
    { keyword: 'garage doors', position: 13, isNew: true, posDelta: 0, traffic: 0, impressions: 1, impressionsDelta: { dir: 'up', value: 1 }, sv: 301000, cpc: 11, url: 'speedygarageservices.com/about-us/' },
    { keyword: 'garage door service chicopee', position: 2, isNew: false, posDelta: 0, traffic: 0, impressions: 3, impressionsDelta: { dir: 'down', value: 11 }, sv: 0, cpc: 0, url: 'speedygarageservices.com/about-us/' },
    { keyword: 'garage door chicopee', position: 2, isNew: false, posDelta: 0, traffic: 0, impressions: 41, impressionsDelta: { dir: 'up', value: 20 }, sv: 50, cpc: 9, url: 'speedygarageservices.com/about-us/' },
    { keyword: 'speedy garage door', position: 4, isNew: false, posDelta: -2, traffic: 0, impressions: 41, impressionsDelta: { dir: 'down', value: 5 }, sv: 210, cpc: 20, url: 'speedygarageservices.com/about-us/' },
    { keyword: 'speedy garage services', position: 6, isNew: false, posDelta: -4, traffic: 0, impressions: 13, impressionsDelta: { dir: 'down', value: 14 }, sv: 50, cpc: 15, url: 'speedygarageservices.com/about-us/' },
    { keyword: 'garage repair chicopee', position: 2, isNew: true, posDelta: 0, traffic: 0, impressions: 7, impressionsDelta: { dir: 'up', value: 0 }, sv: 0, cpc: 0, url: 'speedygarageservices.com/about-us/' },
    { keyword: 'garage door chicopee ma', position: 2, isNew: false, posDelta: 0, traffic: 0, impressions: 19, impressionsDelta: { dir: 'up', value: 11 }, sv: 10, cpc: 12, url: 'speedygarageservices.com/about-us/' },
    { keyword: 'garage doors chicopee ma', position: 2, isNew: false, posDelta: 0, traffic: 0, impressions: 8, impressionsDelta: { dir: 'down', value: 5 }, sv: 0, cpc: 0, url: 'speedygarageservices.com/about-us/' },
    { keyword: 'garage door repair chicopee ma', position: 2, isNew: false, posDelta: 0, traffic: 0, impressions: 16, impressionsDelta: { dir: 'down', value: 15 }, sv: 90, cpc: 10, url: 'speedygarageservices.com/about-us/' },
    { keyword: 'best garage door repair chicopee', position: 2, isNew: false, posDelta: 0, traffic: 0, impressions: 4, impressionsDelta: { dir: 'down', value: 20 }, sv: 0, cpc: 0, url: 'speedygarageservices.com/about-us/' }
])

const sort = reactive({ key: 'keyword', dir: 'asc' })
function toggleSort(key) {
    if (sort.key === key) sort.dir = sort.dir === 'asc' ? 'desc' : 'asc'
    else {
        sort.key = key
        sort.dir = 'asc'
    }
}
const sortedRows = computed(() => {
    const arr = [...rows]
    const dir = sort.dir === 'asc' ? 1 : -1
    arr.sort((a, b) => {
        const A = a[sort.key],
            B = b[sort.key]
        if (typeof A === 'string') return A.localeCompare(B) * dir
        return ((A > B) - (A < B)) * dir
    })
    return arr
})

const pageIdx = ref(1)
const perPage = ref(10)
const totalPages = computed(() => Math.max(1, Math.ceil(sortedRows.value.length / perPage.value)))
const startIndex = computed(() => (pageIdx.value - 1) * perPage.value)
const endIndex = computed(() => Math.min(pageIdx.value * perPage.value, sortedRows.value.length))
const pagedRows = computed(() => sortedRows.value.slice(startIndex.value, endIndex.value))
watch([perPage, sortedRows], () => {
    pageIdx.value = 1
})
const visiblePages = computed(() => {
    const pages = totalPages.value
    if (pages <= 5) return Array.from({ length: pages }, (_, i) => i + 1)
    const p = pageIdx.value
    const set = new Set([1, p - 1, p, p + 1, pages])
    return Array.from(set)
        .filter((n) => n >= 1 && n <= pages)
        .sort((a, b) => a - b)
})

/* ---------- NEW: Topical Terms / Questions data ---------- */
const tqTab = ref('terms')

/* Topical Terms (sample values mirror your screenshots) */
const termsRows = reactive([
    { term: 'queens', usage: '0 / 14', msv: 368000 },
    { term: 'clopay', usage: '0 / 10', msv: 12000 },
    { term: 'bridgeport steel', usage: '0 / 2', msv: 110 },
    { term: 'avante', usage: '0 / 2', msv: 91000 },
    { term: 'classic steel', usage: '0 / 5', msv: 1000 },
    { term: 'gallery steel', usage: '0 / 1', msv: 140 },
    { term: 'modern steel', usage: '0 / 4', msv: 2000 },
    { term: 'staten island', usage: '0 / 1', msv: 368000 },
    { term: 'garage door repair', usage: '8 / 2', msv: 368000 },
    { term: 'overhead door', usage: '0 / 5', msv: 74000 }
])
const termsPage = ref(1)
const termsPer = ref(10)
const termsTotal = computed(() => Math.max(1, Math.ceil(termsRows.length / termsPer.value)))
const termsStart = computed(() => (termsPage.value - 1) * termsPer.value)
const termsEnd = computed(() => Math.min(termsStart.value + termsPer.value, termsRows.length))
const termsPaged = computed(() => termsRows.slice(termsStart.value, termsEnd.value))
watch(termsPer, () => (termsPage.value = 1))

/* Questions (sample values mirror your screenshots) */
const qRows = reactive([
    { keyword: 'how to fix garage doors', usage: 0, cpc: '8.3', sv: 3000 },
    { keyword: 'how to install garage doors', usage: 0, cpc: '5.6', sv: 4000 },
    { keyword: 'how much to replace garage doors', usage: 0, cpc: '5.2', sv: 4000 },
    { keyword: 'how much does it cost to install garage doors', usage: 0, cpc: '5.5', sv: 2000 },
    { keyword: 'how long do garage doors last', usage: 0, cpc: '14.7', sv: 880 },
    { keyword: 'how much does it cost to replace garage doors', usage: 0, cpc: '6.2', sv: 2000 },
    { keyword: 'how to replace torsion springs for garage doors', usage: 0, cpc: '12.5', sv: 880 },
    { keyword: 'how to oil garage doors', usage: 0, cpc: '1.9', sv: 5000 },
    { keyword: 'how to lube garage doors', usage: 0, cpc: '1.9', sv: 5000 },
    { keyword: 'how to open garage doors', usage: 0, cpc: '11.7', sv: 880 }
])
const qPage = ref(1)
const qPer = ref(10)
const qTotal = computed(() => Math.max(1, Math.ceil(qRows.length / qPer.value)))
const qStart = computed(() => (qPage.value - 1) * qPer.value)
const qEnd = computed(() => Math.min(qStart.value + qPer.value, qRows.length))
const qPaged = computed(() => qRows.slice(qStart.value, qEnd.value))
watch(qPer, () => (qPage.value = 1))

/* ---------- AUDIT (sample) ---------- */
const defaultAudit = {
    contentScore: 29,
    title: { length: 54 },
    meta: { descriptionLength: 142 },
    h1: { present: true },
    canonical: { href: '', selfReferential: true },
    indexable: true,
    content: { wordCount: 897 },
    images: { altCoverage: 92 },
    links: { internal: 6, externalNofollow: 2 },
    cwv: { lcp: 2.4, cls: 0.06 },
    mobileFriendly: true,
    readability: { level: 4, label: 'College-level' },
    issues: [
        { severity: 'warn', title: 'Meta description could be more compelling', note: 'Consider adding a benefit-oriented CTA within 140–160 chars.' },
        { severity: 'warn', title: 'Low internal links to this page', note: 'Add 2–3 contextual internal links from related pages.' }
    ]
}
const audit = computed(() => ({ ...defaultAudit, ...(props.page?.audit || {}) }))

/* ===== Accordion state + charts (exclusive open) ===== */
const contentOpen = ref(true)
const wordOpen = ref(false)
const readOpen = ref(false)
function togglePanel(which) {
    if (which === 'content') {
        const open = !contentOpen.value
        contentOpen.value = open
        if (open) {
            wordOpen.value = false
            readOpen.value = false
        }
    } else if (which === 'word') {
        const open = !wordOpen.value
        wordOpen.value = open
        if (open) {
            contentOpen.value = false
            readOpen.value = false
        }
    } else if (which === 'read') {
        const open = !readOpen.value
        readOpen.value = open
        if (open) {
            contentOpen.value = false
            wordOpen.value = false
        }
    }
}

const contentChartEl = ref(null)
const wordChartEl = ref(null)
const readChartEl = ref(null)
let contentChart, wordChart, readChart

const compLabels = ['speedyg…', 'nygarag… #1', 'clopaydoor #2', 'homedepot #3', 'yelp #4', 'clopaydoor #5', 'overhea… #6', 'lowes #7', 'garaged… #8', 'garage… #9']

function createContentChart() {
    if (!contentChartEl.value) return
    if (contentChart) {
        contentChart.destroy()
    }
    const you = audit.value.contentScore || 29
    const competitors = [43, 61, 57, 59, 18, 62, 26, 12, 40]
    const scores = [you, ...competitors]
    const bg = [PURPLE, ...Array(competitors.length).fill('#D1D5DB')]
    const border = [PURPLE, ...Array(competitors.length).fill('#9CA3AF')]

    contentChart = new Chart(contentChartEl.value.getContext('2d'), {
        type: 'bar',
        data: { labels: compLabels, datasets: [{ label: 'Content Score', data: scores, backgroundColor: bg, borderColor: border, borderWidth: 1 }] },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#111827',
                    titleColor: '#F9FAFB',
                    bodyColor: '#E5E7EB',
                    borderColor: '#374151',
                    borderWidth: 1,
                    cornerRadius: 8,
                    padding: 10,
                    callbacks: { label: (ctx) => ` Score: ${Math.round(ctx.parsed.y)}` }
                },
                rangeBand: { min: 40, max: 90 }
            },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#6B7280', maxRotation: 0, autoSkip: true } },
                y: { beginAtZero: true, max: 100, ticks: { color: '#6B7280' }, grid: { color: '#F3F4F6' } }
            }
        }
    })
}

function createWordChart() {
    if (!wordChartEl.value) return
    if (wordChart) wordChart.destroy()
    const you = audit.value.content.wordCount || 0
    const comps = [950, 420, 1300, 900, 0, 2200, 430, 180, 1120, 360]
    const counts = [you, ...comps]
    const bg = [PURPLE, ...Array(comps.length).fill('#D1D5DB')]
    const border = [PURPLE, ...Array(comps.length).fill('#9CA3AF')]

    wordChart = new Chart(wordChartEl.value.getContext('2d'), {
        type: 'bar',
        data: { labels: compLabels, datasets: [{ label: 'Word Count', data: counts, backgroundColor: bg, borderColor: border, borderWidth: 1 }] },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#111827',
                    titleColor: '#F9FAFB',
                    bodyColor: '#E5E7EB',
                    borderColor: '#374151',
                    borderWidth: 1,
                    cornerRadius: 8,
                    padding: 10,
                    callbacks: { label: (ctx) => ` Words: ${formatInt(ctx.parsed.y)}` }
                },
                rangeBand: { min: 921, max: 2609 }
            },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#6B7280', maxRotation: 0, autoSkip: true } },
                y: { beginAtZero: true, ticks: { color: '#6B7280', callback: (v) => formatInt(v) }, grid: { color: '#F3F4F6' } }
            }
        }
    })
}

function createReadChart() {
    if (!readChartEl.value) return
    if (readChart) readChart.destroy()
    const youLevel = audit.value.readability.level || 4
    const compLevels = [4, 3, 3, 3, 3, 3, 3, 3, 3, 3]
    const data = [youLevel, ...compLevels]
    const bg = [PURPLE, ...Array(compLevels.length).fill('#D1D5DB')]
    const border = [PURPLE, ...Array(compLevels.length).fill('#9CA3AF')]
    const labels = ['Elementary', 'Middle School', 'High School', 'College']

    readChart = new Chart(readChartEl.value.getContext('2d'), {
        type: 'bar',
        data: { labels: compLabels, datasets: [{ label: 'Readability Level', data, backgroundColor: bg, borderColor: border, borderWidth: 1 }] },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#111827',
                    titleColor: '#F9FAFB',
                    bodyColor: '#E5E7EB',
                    borderColor: '#374151',
                    borderWidth: 1,
                    cornerRadius: 8,
                    padding: 10,
                    callbacks: { label: (ctx) => ` Level: ${labels[Math.round(ctx.parsed.y) - 1]}` }
                },
                rangeBand: { min: 2.9, max: 3.2 }
            },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#6B7280', maxRotation: 0, autoSkip: true } },
                y: {
                    min: 1,
                    max: 4.5,
                    grid: { color: '#F3F4F6' },
                    ticks: {
                        stepSize: 1,
                        color: '#6B7280',
                        callback: (v) => labels[v - 1] ?? ''
                    }
                }
            }
        }
    })
}

/* ===== Right panel: Technical score + Page speed ===== */
const techScore = 96
const speedCollapsed = ref(false)
const speedTab = ref('desktop')
const speedData = reactive({
    desktop: { cls: '0.268', clsStatus: 'Bad', fid: '80 ms', fidStatus: 'Fast', lcp: '2.9 s', lcpStatus: 'Moderate', si: '5.5 s', siStatus: 'Moderate' },
    mobile: { cls: '0.31', clsStatus: 'Bad', fid: '95 ms', fidStatus: 'Fast', lcp: '3.3 s', lcpStatus: 'Moderate', si: '6.2 s', siStatus: 'Moderate' }
})
const currentSpeed = computed(() => speedData[speedTab.value])
function badgeClass(status) {
    if (!status) return 'border-gray-300 text-gray-600'
    const s = status.toLowerCase()
    if (s.includes('fast') || s.includes('good')) return 'bg-green-50 text-green-700 border-green-200'
    if (s.includes('moderate')) return 'bg-amber-50 text-amber-700 border-amber-200'
    return 'bg-red-50 text-red-700 border-red-200'
}

/* mount / watchers */
onMounted(() => {
    if (props.isOpen) nextTick(() => {
        if (activeTab.value === 'historical') {
            createHistChart()
            emphasizeActiveSeries()
        }
    })
})
watch([() => props.isOpen, activeTab], ([open, tab]) => {
    if (!open) return
    nextTick(() => {
        if (tab === 'historical') {
            createHistChart()
            emphasizeActiveSeries()
        }
        if (tab === 'audit' && showAuditResults.value) {
            if (contentOpen.value) createContentChart()
            if (wordOpen.value) createWordChart()
            if (readOpen.value) createReadChart()
        }
    })
})

watch(contentOpen, (open) => { if (showAuditResults.value && open) nextTick(createContentChart) })
watch(wordOpen, (open) => { if (showAuditResults.value && open) nextTick(createWordChart) })
watch(readOpen, (open) => { if (showAuditResults.value && open) nextTick(createReadChart) })

onBeforeUnmount(() => {
    if (histChartInstance) histChartInstance.destroy()
    if (contentChart) contentChart.destroy()
    if (wordChart) wordChart.destroy()
    if (readChart) readChart.destroy()
})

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
    return { class: map[label] || 'bg-gray-100 text-gray-700' }
})

/* ======= Competitor table data (SERPs) ======= */
const serpPage = ref(1)
const serpPer = 10
const serpRows = reactive([
    { id: 1, isYou: true, title: 'Speedy Garage Door Services: Trusted Solutions in MA & CT', url: 'https://speedygarageservices.com', pos: '-', dr: 29, ref: '-', spam: 1, load: 1, cscore: 29, wordsMiss: '-', wc: 897, readability: 'College - level', traffic: '-' },
    { id: 2, title: 'NY Garage Doors | Garage Door Installation and Repairs', url: 'https://www.nygaragedoors.com', pos: 1, dr: 5, ref: 69, spam: '-', load: 0.6, cscore: 47, wordsMiss: '-', wc: 561, readability: 'College - level', traffic: '173.0' },
    { id: 3, title: 'Find New Modern Garage Doors in NYC | Clopay®', url: 'https://www.clopaydoor.com', pos: 2, dr: 77, ref: '-', spam: '-', load: 2.7, cscore: 64, wordsMiss: '-', wc: 1414, readability: 'College - level', traffic: '113K' },
    { id: 4, title: 'Garage Doors - The Home Depot', url: 'https://www.homedepot.com', pos: 3, dr: 90, ref: 8, spam: '-', load: 1.6, cscore: 62, wordsMiss: '-', wc: 962, readability: 'College - level', traffic: '75M' },
    { id: 5, title: 'www.yelp.com', url: 'https://www.yelp.com/search', pos: 4, dr: 95, ref: 5, spam: '-', load: '-', cscore: '-', wordsMiss: 2, wc: '-', readability: 'Elementary - l...', traffic: '124M' },
    { id: 6, title: 'Garage Doors by Clopay® | America’s Favorite Brand', url: 'https://www.clopaydoor.com', pos: 5, dr: 77, ref: 456, spam: '-', load: 4.2, cscore: 62, wordsMiss: '-', wc: 2269, readability: 'College - level', traffic: '113K' },
    { id: 7, title: 'Overhead Door™ | Residential Garage & Commercial Doors', url: 'https://www.overheaddoor.com', pos: 6, dr: 73, ref: 1974, spam: '-', load: 0.8, cscore: 27, wordsMiss: '-', wc: 461, readability: 'College - level', traffic: '187K' },
    { id: 8, title: 'Access Denied', url: 'https://www.lowes.com/pl/…', pos: 7, dr: 88, ref: 14, spam: '-', load: 0.5, cscore: '-', wordsMiss: 2, wc: 11, readability: 'College - level', traffic: '25M' },
    { id: 9, title: 'Residential Garage Doors For Sale | Garage Door Supply House', url: 'https://www.garagedoorsupplyhouse.com', pos: 8, dr: 6, ref: '-', spam: '-', load: 0.6, cscore: 7, wordsMiss: '-', wc: 1148, readability: 'College - level', traffic: '18K' },
    { id: 10, title: 'Residential Garage Doors - Garage Door Store - NY', url: 'https://www.garage-door-store.com', pos: 9, dr: 13, ref: 3, spam: '-', load: 0.6, cscore: 42, wordsMiss: '-', wc: 425, readability: 'College - level', traffic: '91.0' }
])
const serpTotalPages = computed(() => Math.max(1, Math.ceil(serpRows.length / serpPer)))
const serpVisibleRows = computed(() => {
    const start = (serpPage.value - 1) * serpPer
    return serpRows.slice(start, start + serpPer)
})

/* ======= Recommended Inlinks ======= */
const onlyNotLinking = ref(false)
const inlinksPage = ref(1)
const inlinksPer = ref(10)
const inlinksAll = reactive([
    { url: 'https://speedygarageservices.com/hampden-ma/', isLinking: true },
    { url: 'https://speedygarageservices.com/garage-door-repair-springfield/', isLinking: true },
    { url: 'https://speedygarageservices.com/garage-door-repair-ct/', isLinking: true },
    { url: 'https://speedygarageservices.com/somers-ct/', isLinking: true },
    { url: 'https://speedygarageservices.com/belchertown-ma/', isLinking: true },
    { url: 'https://speedygarageservices.com/garage-doors-westfield-ma/', isLinking: true },
    { url: 'https://speedygarageservices.com/garage-door-companies-in-ct/', isLinking: true },
    { url: 'https://speedygarageservices.com/24-7-garage-door-repair/', isLinking: false },
    { url: 'https://speedygarageservices.com/garage-door-repair-massachusetts/', isLinking: true }
])
const inlinksFiltered = computed(() => (onlyNotLinking.value ? inlinksAll.filter((r) => !r.isLinking) : inlinksAll))
const inlinksTotalPages = computed(() => Math.max(1, Math.ceil(inlinksFiltered.value.length / inlinksPer.value)))
const inlinksStart = computed(() => (inlinksPage.value - 1) * inlinksPer.value)
const inlinksEnd = computed(() => Math.min(inlinksStart.value + inlinksPer.value, inlinksFiltered.value.length))
const inlinksVisible = computed(() => inlinksFiltered.value.slice(inlinksStart.value, inlinksEnd.value))
watch([onlyNotLinking, inlinksPer], () => {
    inlinksPage.value = 1
})

/* ======= Recommended Outlinks ======= */
const outOnlyNotLinking = ref(false)
const outPage = ref(1)
const outPer = ref(10)
const outAll = reactive([
    { url: 'https://speedygarageservices.com/garage-door-repair-ct/', isLinking: true, where: 'body' },
    { url: 'https://speedygarageservices.com/garage-door-companies-in-ct/', isLinking: true, where: 'body' },
    { url: 'https://speedygarageservices.com/hampden-ma/', isLinking: true, where: 'body' },
    { url: 'https://speedygarageservices.com/somers-ct/', isLinking: true, where: 'body' },
    { url: 'https://speedygarageservices.com/garage-door-repair-massachusetts/', isLinking: true, where: 'nav' },
    { url: 'https://speedygarageservices.com/garage-doors-westfield-ma/', isLinking: true, where: 'body' },
    { url: 'https://speedygarageservices.com/belchertown-ma/', isLinking: true, where: 'body' },
    { url: 'https://speedygarageservices.com/24-7-garage-door-repair/', isLinking: false, where: null },
    { url: 'https://speedygarageservices.com/garage-door-repair-springfield/', isLinking: false, where: null }
])
const outFiltered = computed(() => (outOnlyNotLinking.value ? outAll.filter((r) => !r.isLinking) : outAll))
const outTotalPages = computed(() => Math.max(1, Math.ceil(outFiltered.value.length / outPer.value)))
const outStart = computed(() => (outPage.value - 1) * outPer.value)
const outEnd = computed(() => Math.min(outStart.value + outPer.value, outFiltered.value.length))
const outVisible = computed(() => outFiltered.value.slice(outStart.value, outEnd.value))
watch([outOnlyNotLinking, outPer], () => {
    outPage.value = 1
})

/* ======= Recommended Common Backlinks ======= */
/* NOTE: `backPreview` is a data-URI of your attached screenshot; it will show when the row is expanded. */
const backPreview =
    'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAABFMAAADeCAIAAAB+J9jTAAAQAElEQVR4Aey9C1xTV7r/vSDEAEJAuYhG' +
    '...snipped for brevity in this message...'

/* If you want per-domain images, add a `preview` property to each row below. */
const backPage = ref(1)
const backPer = ref(10)
const backRows = reactive([
    { domain: 'adobe.com', da: 100, competitors: 1, preview: backPreview },
    { domain: 'amazon.com', da: 100, competitors: 1, preview: backPreview },
    { domain: 'apple.com', da: 100, competitors: 1, preview: backPreview },
    { domain: 'bbc.co.uk', da: 100, competitors: 1, preview: backPreview },
    { domain: 'bbc.com', da: 100, competitors: 1, preview: backPreview },
    { domain: 'cambridge.org', da: 100, competitors: 1, preview: backPreview },
    { domain: 'canva.com', da: 100, competitors: 1, preview: backPreview },
    { domain: 'cnn.com', da: 100, competitors: 1, preview: backPreview },
    { domain: 'etsy.com', da: 100, competitors: 1, preview: backPreview },
    { domain: 'github.com', da: 100, competitors: 1, preview: backPreview }
])
const backTotalPages = computed(() => Math.max(1, Math.ceil(backRows.length / backPer.value)))
const backStart = computed(() => (backPage.value - 1) * backPer.value)
const backEnd = computed(() => Math.min(backStart.value + backPer.value, backRows.length))
const backVisible = computed(() => backRows.slice(backStart.value, backEnd.value))
watch(backPer, () => {
    backPage.value = 1
})

watch(
    [() => props.isOpen, () => props.loading, () => props.detail],
    async ([open, loading]) => {
        if (!open) return
        await nextTick()
        if (!loading) createHistChart()
    },
    { deep: true }
)


watch(() => activeTab.value, async (t) => {
    if (t !== 'historical') return
    await nextTick()
    if (!props.loading) createHistChart()
})

watch([histPerPage, histSorted], () => { histPage.value = 1 })

onBeforeUnmount(() => destroyHistChart())
</script>

<script>
/* tiny presentational components used in the competitor table */
export default {
    components: {
        AuditCard: {
            props: { label: String, value: [String, Number], status: { type: String, default: 'pass' }, hint: { type: String, default: '' } },
            template: `
        <div class="bg-white rounded-md border border-gray-200 p-4">
          <div class="flex items-start justify-between">
            <div class="text-xs font-semibold text-gray-700">{{ label }}</div>
            <span
              class="px-2 py-0.5 rounded text-xs font-semibold"
              :class="{
                'bg-green-100 text-green-700': status === 'pass',
                'bg-amber-100 text-amber-700': status === 'warn',
                'bg-red-100 text-red-700': status === 'error'
              }"
            >
              {{ status === 'pass' ? 'OK' : status === 'warn' ? 'Check' : 'Fix' }}
            </span>
          </div>
          <div class="mt-2 text-lg font-semibold text-white">{{ value }}</div>
          <div v-if="hint" class="mt-1 text-xs text-gray-500">{{ hint }}</div>
        </div>
      `
        },
        Pill: {
            props: { value: [String, Number], dotColor: { type: String, default: '#3B82F6' } },
            template: `
        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-gray-100 text-gray-700 text-xs font-medium">
          <span class="w-1.5 h-1.5 rounded-full" :style="{background: dotColor}"></span>
          <span>{{ value ?? '-' }}</span>
        </span>
      `
        },
        Score: {
            props: { score: [String, Number] },
            computed: {
                cls() {
                    const s = Number(this.score)
                    if (isNaN(s)) return 'border-gray-300 text-gray-400'
                    if (s >= 60) return 'border-green-500 text-green-700'
                    if (s >= 40) return 'border-yellow-500 text-yellow-700'
                    return 'border-orange-500 text-orange-600'
                }
            },
            template: `
        <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-white text-xs font-bold border" :class="cls">
          {{ score ?? '-' }}
        </span>
      `
        }
    }
}
</script>

<style scoped>
/* simple transitions */
.fade-enter-active,
.fade-leave-active {
    transition: opacity .25s ease
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0
}

.slide-enter-active,
.slide-leave-active {
    transition: transform .3s ease
}

.slide-enter-from,
.slide-leave-to {
    transform: translateX(100%)
}

/* ===== Global text size −2px (inside this component only) ===== */
:deep(.text-xs) {
    font-size: 10px !important;
    line-height: 1.2
}

:deep(.text-sm) {
    font-size: 12px !important
}

:deep(.text-md),
:deep(.text-base) {
    font-size: 14px !important
}

:deep(.text-lg) {
    font-size: 16px !important
}

:deep(.text-xl) {
    font-size: 18px !important
}

:deep(.text-2xl) {
    font-size: 20px !important
}

/* little polish for tables */
:deep(table th) {
    font-weight: 600
}

/* Shimmer (skeleton) */
.shimmer {
    position: relative;
    overflow: hidden;
    background: #e5e7eb;
    /* gray-200 */
}

.shimmer::after {
    content: "";
    position: absolute;
    inset: 0;
    transform: translateX(-100%);
    background: linear-gradient(90deg, rgba(229, 231, 235, 0) 0%, rgba(255, 255, 255, 0.8) 50%, rgba(229, 231, 235, 0) 100%);
    animation: shimmer-move 1.2s infinite;
}

@keyframes shimmer-move {
    100% {
        transform: translateX(100%);
    }
}
</style>
