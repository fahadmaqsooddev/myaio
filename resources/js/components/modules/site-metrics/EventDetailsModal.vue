<!-- EventDetailsModal.vue -->
<template>
  <!-- Backdrop -->
  <Transition name="fade">
    <div v-if="isOpen" class="fixed inset-0 bg-black/60 z-40" @click="$emit('close')" />
  </Transition>

  <!-- Drawer -->
  <Transition name="slide">
    <div v-if="isOpen" class="fixed right-0 top-0 h-full w-full max-w-7xl bg-[#131327] shadow-xl z-50 overflow-y-auto">
      <div class="h-full flex flex-col">
        <!-- Header -->
        <div class="border-b border-white/10 p-6" v-if="event">
          <div class="flex items-center justify-between mb-2">
            <div class="flex items-center gap-4">
              <div>
                <h2 class="text-xl font-semibold text-white">{{ event.name }}</h2>
                <div class="flex flex-wrap items-center gap-2 text-sm text-slate-400">
                  <span>Created: {{ formatDate(event.event_date) }}</span>
                  <span>—</span>
                  <span>{{ formatEventType(event.event_type) }}</span>
                  <span>—</span>
                  <a :href="event.page_url" target="_blank" class="text-blue-400 hover:underline break-all">
                    {{ event.page_url }}
                  </a>
                </div>
              </div>
            </div>

            <div class="flex items-center gap-3">
              <button v-if="!hasError && !isLoading"
                class="flex items-center gap-2 text-slate-200 hover:text-white transition-colors" @click="exportChart"
                title="Export chart as PNG">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                </svg>
                Export
              </button>
              <button @click="$emit('close')" class="text-slate-400 hover:text-white transition-colors" title="Close">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
          </div>
        </div>

        <!-- Content -->
        <div class="flex-grow overflow-hidden">
          <div class="h-full overflow-y-auto">
            <div class="p-6">
              <!-- GSC Not Connected Error State -->
              <div v-if="isGscDisconnected" class="flex flex-col items-center justify-center py-20">
                <div class="w-20 h-20 bg-[#0B0B1F] rounded-full flex items-center justify-center mb-6">
                  <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                  </svg>
                </div>
                <h3 class="text-xl font-semibold text-white mb-3">Google Search Console Not Connected</h3>
                <p class="text-slate-400 text-center max-w-md mb-8 leading-relaxed">
                  To view event analytics and performance data, you need to connect your Google Search Console account
                  to this project.
                </p>
              </div>
              <div v-else-if="siteGateError" class="flex flex-col items-center justify-center py-20">
                <div class="w-20 h-20 bg-red-900/20 rounded-full flex items-center justify-center mb-6">
                  <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
                <h3 class="text-xl font-semibold text-white mb-3">Access Restricted</h3>
                <p class="text-slate-400 text-center max-w-md mb-4 leading-relaxed"> {{ siteGateError }} </p>
              </div>

              <div v-else-if="hasError" class="flex flex-col items-center justify-center py-20">
                <div class="w-20 h-20 bg-red-900/20 rounded-full flex items-center justify-center mb-6">
                  <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
                <h3 class="text-xl font-semibold text-white mb-3">Error Loading Data</h3>
                <p class="text-slate-400 text-center max-w-md mb-4 leading-relaxed">
                  We encountered an error while loading the event data.
                </p>
                <button @click="$emit('timePeriodChange', selectedTimePeriod)"
                  class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                  Try Again
                </button>
              </div>

              <!-- Normal content when GSC is connected and no error -->
              <template v-else-if="!hasError">
                <!-- Compare -->
                <div class="mb-6">
                  <select v-model="selectedTimePeriod" @change="onTimePeriodChange"
                    class="py-2 px-4 border-1 border-white/15 rounded-md text-sm text-slate-200 bg-transparent focus:outline-none focus:ring-2 focus:ring-white/10 focus:border-white/20 cursor-pointer"
                    :disabled="isLoading || isBlocked">
                    <option class="bg-[#131327] text-slate-200" value="1week">📅 Compare: 1 Week before - 1 Week after
                    </option>
                    <option class="bg-[#131327] text-slate-200" value="2week">📅 Compare: 2 Weeks before - 2 Weeks after
                    </option>
                    <option class="bg-[#131327] text-slate-200" value="1month">📅 Compare: 1 Month before - 1 Month
                      after</option>
                  </select>
                </div>

                <!-- Metric cards -->
                <div class="mb-8">
                  <!-- Skeleton while loading -->
                  <div v-if="isLoading"
                    class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 rounded-lg border-1 border-white/15 overflow-hidden">
                    <div v-for="i in 5" :key="i" class="bg-[#0B0B1F] p-4 border-r border-white/10">
                      <div class="h-4 w-28 shimmer rounded mb-3"></div>
                      <div class="h-7 w-20 shimmer rounded"></div>
                    </div>
                  </div>

                  <!-- Real cards -->
                  <div v-else
                    class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 rounded-lg border-1 border-white/10 overflow-hidden">
                    <!-- Keywords -->
                    <div class="relative bg-[#0B0B1F] p-4 border-r border-white/10"
                      @mouseenter="hoverMetric = 'keywords'" @mouseleave="hoverMetric = null">
                      <div class="flex items-center justify-between mb-2">
                        <label class="flex items-center gap-2 cursor-pointer select-none">
                          <input type="checkbox" v-model="showKeywords" class="metric-checkbox border-purple-400" />
                          <span class="text-sm text-slate-300 font-medium">Keywords</span>
                        </label>
                      </div>
                      <div class="flex items-baseline gap-2">
                        <span class="text-2xl font-semibold text-white">{{ metrics.keywords }}</span>
                        <span
                          :class="metrics.keywordsChange >= 0 ? 'text-green-400 text-xs font-medium' : 'text-red-400 text-xs font-medium'">
                          {{ metrics.keywordsChange >= 0 ? '↑' : '↓' }} {{ Math.abs(metrics.keywordsChange) }}
                        </span>
                      </div>
                      <div v-if="hoverMetric === 'keywords' && hasBeforeAfter('keywords')"
                        class="metric-tip bg-[#0B0B1F]">
                        <div class="tip-line text-slate-300"><span class="tip-label text-slate-400">Before:</span> {{
                          numbers.keywords.before }}</div>
                        <div class="tip-line text-slate-300"><span class="tip-label text-slate-400">After:</span> {{
                          numbers.keywords.after }}</div>
                        <div class="tip-line text-slate-300">
                          <span class="tip-label text-slate-400">Change:</span>
                          <span :class="metrics.keywordsChange >= 0 ? 'text-green-400' : 'text-red-400'">
                            {{ signed(metrics.keywordsChange) }}
                          </span>
                          <template v-if="numbers.keywords.percent !== null">
                            (<span :class="metrics.keywordsChange >= 0 ? 'text-green-400' : 'text-red-400'">
                              {{ signed(numbers.keywords.percent) }}%
                            </span>)
                          </template>
                        </div>
                      </div>
                    </div>

                    <!-- Avg. Position -->
                    <div class="relative bg-[#0B0B1F] p-4 border-r border-white/10" @mouseenter="hoverMetric = 'avg'"
                      @mouseleave="hoverMetric = null">
                      <div class="flex items-center justify-between mb-2">
                        <label class="flex items-center gap-2 cursor-pointer select-none">
                          <input type="checkbox" v-model="showAvgPosition" class="metric-checkbox border-orange-400" />
                          <span class="text-sm text-slate-300 font-medium">Avg. Position</span>
                        </label>
                      </div>
                      <div class="flex items-baseline gap-2">
                        <span class="text-2xl font-semibold text-white">{{ metrics.avg }}</span>
                        <span
                          :class="metrics.avgImprovement ? 'text-green-400 text-xs font-medium' : 'text-red-400 text-xs font-medium'">
                          {{ metrics.avgImprovement ? '↓' : '↑' }} {{ Math.abs(metrics.avgChange) }}
                        </span>
                      </div>
                      <div v-if="hoverMetric === 'avg' && hasBeforeAfter('avg')" class="metric-tip bg-[#0B0B1F]">
                        <div class="tip-line text-slate-300"><span class="tip-label text-slate-400">Before:</span> {{
                          numbers.avg.before }}
                        </div>
                        <div class="tip-line text-slate-300"><span class="tip-label text-slate-400">After:</span> {{
                          numbers.avg.after }}
                        </div>
                        <div class="tip-line text-slate-300">
                          <span class="tip-label text-slate-400">Change:</span>
                          <span :class="metrics.avgImprovement ? 'text-green-400' : 'text-red-400'">
                            {{ signed(metrics.avgChange) }}
                          </span>
                        </div>
                      </div>
                    </div>

                    <!-- Traffic -->
                    <div class="relative bg-[#0B0B1F] p-4 border-r border-white/10"
                      @mouseenter="hoverMetric = 'traffic'" @mouseleave="hoverMetric = null">
                      <div class="flex items-center justify-between mb-2">
                        <label class="flex items-center gap-2 cursor-pointer select-none">
                          <input type="checkbox" v-model="showTraffic" class="metric-checkbox border-blue-400" />
                          <span class="text-sm text-slate-300 font-medium">Traffic</span>
                        </label>
                      </div>
                      <div class="flex items-baseline gap-2">
                        <span class="text-2xl font-semibold text-white">{{ metrics.traffic }}</span>
                        <span
                          :class="metrics.trafficChange >= 0 ? 'text-green-400 text-xs font-medium' : 'text-red-400 text-xs font-medium'">
                          {{ metrics.trafficChange >= 0 ? '↑' : '↓' }} {{ Math.abs(metrics.trafficChange) }}
                        </span>
                      </div>
                      <div v-if="hoverMetric === 'traffic' && hasBeforeAfter('traffic')"
                        class="metric-tip bg-[#0B0B1F]">
                        <div class="tip-line text-slate-300"><span class="tip-label text-slate-400">Before:</span> {{
                          numbers.traffic.before
                        }}</div>
                        <div class="tip-line text-slate-300"><span class="tip-label text-slate-400">After:</span> {{
                          numbers.traffic.after
                        }}</div>
                        <div class="tip-line text-slate-300">
                          <span class="tip-label text-slate-400">Change:</span>
                          <span :class="metrics.trafficChange >= 0 ? 'text-green-400' : 'text-red-400'">
                            {{ signed(metrics.trafficChange) }}
                          </span>
                          <template v-if="numbers.traffic.percent !== null">
                            (<span :class="metrics.trafficChange >= 0 ? 'text-green-400' : 'text-red-400'">
                              {{ signed(numbers.traffic.percent) }}%
                            </span>)
                          </template>
                        </div>
                      </div>
                    </div>

                    <!-- Impressions -->
                    <div class="relative bg-[#0B0B1F] p-4 border-r border-white/10"
                      @mouseenter="hoverMetric = 'impressions'" @mouseleave="hoverMetric = null">
                      <div class="flex items-center justify-between mb-2">
                        <label class="flex items-center gap-2 cursor-pointer select-none">
                          <input type="checkbox" v-model="showImpressions" class="metric-checkbox border-pink-400" />
                          <span class="text-sm text-slate-300 font-medium">Impressions</span>
                        </label>
                      </div>
                      <div class="flex items-baseline gap-2">
                        <span class="text-2xl font-semibold text-white">{{ metrics.impressions }}</span>
                        <span
                          :class="metrics.impressionsChange >= 0 ? 'text-green-400 text-xs font-medium' : 'text-red-400 text-xs font-medium'">
                          {{ metrics.impressionsChange >= 0 ? '↑' : '↓' }} {{ Math.abs(metrics.impressionsChange) }}
                        </span>
                      </div>
                      <div v-if="hoverMetric === 'impressions' && hasBeforeAfter('impressions')"
                        class="metric-tip bg-[#0B0B1F]">
                        <div class="tip-line text-slate-300"><span class="tip-label text-slate-400">Before:</span> {{
                          numbers.impressions.before }}</div>
                        <div class="tip-line text-slate-300"><span class="tip-label text-slate-400">After:</span> {{
                          numbers.impressions.after }}</div>
                        <div class="tip-line text-slate-300">
                          <span class="tip-label text-slate-400">Change:</span>
                          <span :class="metrics.impressionsChange >= 0 ? 'text-green-400' : 'text-red-400'">
                            {{ signed(metrics.impressionsChange) }}
                          </span>
                          <template v-if="numbers.impressions.percent !== null">
                            (<span :class="metrics.impressionsChange >= 0 ? 'text-green-400' : 'text-red-400'">
                              {{ signed(numbers.impressions.percent) }}%
                            </span>)
                          </template>
                        </div>
                      </div>
                    </div>

                    <!-- Traffic Value (placeholder) -->
                    <div class="bg-[#0B0B1F] p-4">
                      <div class="flex items-center justify-between mb-2">
                        <label class="flex items-center gap-2 cursor-pointer select-none">
                          <input type="checkbox" v-model="showTrafficValue" class="metric-checkbox border-green-400" />
                          <span class="text-sm text-slate-300 font-medium">Traffic Value</span>
                        </label>
                      </div>
                      <div class="flex items-baseline gap-2">
                        <span class="text-2xl font-semibold text-white">0</span>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- View options -->
                <div class="flex items-center gap-6 mb-3" v-if="!isLoading">
                  <label class="inline-flex items-center gap-2 text-sm text-slate-300">
                    <input type="checkbox" v-model="showEvents" class="rounded border-1 border-white/20 bg-transparent">
                    Show all events
                  </label>
                  <label class="inline-flex items-center gap-2 text-sm text-slate-300">
                    <input type="checkbox" v-model="movingAvg" class="rounded border-1 border-white/20 bg-transparent">
                    7 Day Moving Average
                  </label>
                </div>

                <!-- Chart -->
                <div class=" mt-2">
                  <div class="relative">
                    <div v-if="isLoading" class="h-[320px] rounded-md shimmer"></div>
                    <template v-else>
                      <canvas ref="chartEl" height="320"></canvas>
                      <button class="absolute right-2 top-2 text-slate-300 hover:text-white" @click="exportChart"
                        :disabled="isBlocked" title="Download chart">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4" />
                        </svg>
                      </button>
                    </template>
                  </div>
                </div>

                <!-- Filters -->
                <div class="mt-10 mb-4 flex flex-wrap gap-3" v-if="!isLoading">
                  <input v-model="filters.keyword" type="text" placeholder="🔎 Keyword"
                    class="pl-3 pr-3 py-2 rounded-md border-1 border-white/15 bg-transparent text-sm text-slate-200 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-white/10" />
                  <select v-model="filters.position"
                    class="pl-3 pr-8 py-2 rounded-md border-1 border-white/15 bg-transparent text-sm text-slate-200 focus:outline-none focus:ring-2 focus:ring-white/10">
                    <option class="bg-[#131327] text-slate-200" value="">Position</option>
                    <option class="bg-[#131327] text-slate-200" value="top3">Top 3</option>
                    <option class="bg-[#131327] text-slate-200" value="top10">Top 10</option>
                    <option class="bg-[#131327] text-slate-200" value="11-20">11–20</option>
                    <option class="bg-[#131327] text-slate-200" value="20plus">20+</option>
                  </select>
                  <select v-model="filters.traffic"
                    class="pl-3 pr-8 py-2 rounded-md border-1 border-white/15 bg-transparent text-sm text-slate-200 focus:outline-none focus:ring-2 focus:ring-white/10">
                    <option class="bg-[#131327] text-slate-200" value="">Traffic</option>
                    <option class="bg-[#131327] text-slate-200" value="gt100">&gt; 100</option>
                    <option class="bg-[#131327] text-slate-200" value="gt1000">&gt; 1K</option>
                  </select>
                  <select v-model="filters.impressions"
                    class="pl-3 pr-8 py-2 rounded-md border-1 border-white/15 bg-transparent text-sm text-slate-200 focus:outline-none focus:ring-2 focus:ring-white/10">
                    <option class="bg-[#131327] text-slate-200" value="">Impressions</option>
                    <option class="bg-[#131327] text-slate-200" value="gt1k">&gt; 1K</option>
                    <option class="bg-[#131327] text-slate-200" value="gt10k">&gt; 10K</option>
                  </select>
                  <button @click="resetFilters"
                    class="ml-auto px-3 py-2 text-sm rounded-md border-1 border-white/15 text-slate-200 hover:bg-white/5"
                    :disabled="isBlocked">
                    Reset
                  </button>
                </div>

                <!-- Table -->
                <div class="mt-3">
                  <h3 class="text-lg font-semibold text-white mb-3">Keywords on this Page</h3>
                  <div class="border-1 border-white/10 rounded-lg overflow-hidden">
                    <div class="overflow-x-auto">
                      <table class="w-full text-sm ">
                        <thead class="text-slate-300">
                          <tr class="bg-[#131327] ">
                            <th class="px-4 py-4 text-left font-semibold whitespace-nowrap">Keyword</th>
                            <!-- <th class="px-4 py-4 text-left font-semibold whitespace-nowrap">Search Intent</th> -->
                            <!-- <th class="px-4 py-4 text-left font-semibold whitespace-nowrap">SEO Potential</th> -->
                            <th class="px-4 py-4 text-left font-semibold whitespace-nowrap">Position</th>
                            <th class="px-4 py-4 text-right font-semibold whitespace-nowrap">Traffic</th>
                            <th class="px-4 py-4 text-right font-semibold whitespace-nowrap">Impressions</th>
                            <!-- <th class="px-4 py-4 text-right font-semibold whitespace-nowrap">CPC</th> -->
                            <!-- <th class="px-4 py-4 text-right font-semibold whitespace-nowrap">Volume</th> -->
                            <!-- <th class="px-4 py-4 text-right font-semibold whitespace-nowrap">Value</th> -->
                            <!-- <th class="px-4 py-4 text-right font-semibold whitespace-nowrap">Potential Traffic</th> -->
                            <!-- <th class="px-4 py-4 text-right font-semibold whitespace-nowrap">Potential Traffic Value
                            </th> -->
                            <!-- <th class="px-4 py-4"> </th> -->
                          </tr>
                        </thead>

                        <!-- Skeleton body -->
                        <tbody v-if="isLoading">
                          <tr v-for="i in 8" :key="i" class="bg-[#0B0B1F] border-b border-white/10">
                            <td class="px-4 py-4" style="min-width:380px;">
                              <div class="h-4 w-64 shimmer rounded mb-1"></div>
                              <div class="h-3 w-48 shimmer rounded"></div>
                            </td>
                            <!-- <td class="px-4 py-4">
                              <div class="h-4 w-16 shimmer rounded"></div>
                            </td> -->
                            <!-- <td class="px-4 py-4">
                              <div class="h-9 w-9 shimmer rounded-full"></div>
                            </td> -->
                            <td class="px-4 py-4">
                              <div class="h-4 w-24 shimmer rounded"></div>
                            </td>
                            <td class="px-4 py-4 text-right">
                              <div class="h-4 w-16 shimmer rounded ml-auto"></div>
                            </td>
                            <td class="px-4 py-4 text-right">
                              <div class="h-4 w-20 shimmer rounded ml-auto"></div>
                            </td>
                            <!-- <td class="px-4 py-4 text-right">
                              <div class="h-4 w-12 shimmer rounded ml-auto"></div>
                            </td> -->
                            <!-- <td class="px-4 py-4 text-left">
                              <div class="h-4 w-12 shimmer rounded ml-auto"></div>
                            </td>
                            <td class="px-4 py-4 text-left">
                              <div class="h-4 w-12 shimmer rounded ml-auto"></div>
                            </td>
                            <td class="px-4 py-4 text-left">
                              <div class="h-4 w-16 shimmer rounded ml-auto"></div>
                            </td>
                            <td class="px-4 py-4 text-left">
                              <div class="h-4 w-24 shimmer rounded ml-auto"></div>
                            </td>
                            <td class="px-4 py-4">
                              <div class="h-8 w-16 shimmer rounded"></div>
                            </td> -->
                          </tr>
                        </tbody>

                        <!-- Real rows -->
                        <tbody v-else>
                          <tr v-for="(row, i) in paginatedRows" :key="row.keyword + i"
                            class="bg-[#0B0B1F] hover:bg-white/5">
                            <td class="px-4 py-4" style="min-width: 380px;">
                              <div class="font-medium text-sky-400 hover:underline cursor-pointer whitespace-nowrap">
                                {{ row.keyword }}
                              </div>
                              <div class="text-xs text-slate-400 whitespace-nowrap">{{ event?.page_url }}</div>
                            </td>
                            <!-- <td class="px-4 py-4 whitespace-nowrap text-slate-400">-</td>
                            <td class="px-4 py-4 whitespace-nowrap">
                              <div
                                class="inline-flex items-center justify-center w-9 h-9 rounded-full ring-2 ring-purple-500 text-purple-300 font-semibold">
                                {{ row.seoPotential ?? '—' }}
                              </div>
                            </td> -->
                            <td class="px-4 py-4 whitespace-nowrap text-slate-200">{{ row.position }}</td>
                            <td class="px-4 py-4 whitespace-nowrap text-right text-slate-200">
                              {{ formatNum(row.clicksAfter) }}
                              <span :class="row.clicksDelta >= 0 ? 'text-green-400' : 'text-red-400'">
                                {{ prettyDelta(row.clicksDelta) }}
                              </span>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-right text-slate-200">
                              {{ formatNum(row.imprAfter) }}
                              <span :class="row.imprDelta >= 0 ? 'text-green-400' : 'text-red-400'">
                                {{ prettyDelta(row.imprDelta) }}
                              </span>
                            </td>
                            <!-- <td class="px-4 py-4 whitespace-nowrap text-right text-slate-400">—</td> -->
                            <!-- <td class="px-4 py-4 whitespace-nowrap text-right text-slate-400">—</td> -->
                            <!-- <td class="px-4 py-4 whitespace-nowrap text-right text-slate-400">—</td> -->
                            <!-- <td class="px-4 py-4 whitespace-nowrap text-right text-slate-400">—</td> -->
                            <!-- <td class="px-4 py-4 whitespace-nowrap text-right text-slate-400">—</td> -->
                            <!-- <td class="px-4 py-4 whitespace-nowrap">
                              <button
                                class="px-3 py-1.5 rounded border border-white/15 text-slate-200 hover:bg-white/5">View</button>
                            </td> -->
                          </tr>
                        </tbody>
                      </table>
                    </div>

                    <div class="flex items-center justify-between px-4 py-3 bg-[#0B0B1F] text-sm text-slate-300 border-t border-white/10">
                      <div>
                        {{ isLoading ? '—' : ((currentPage - 1) * pageSize + 1) }}
                        –
                        {{ isLoading ? '—' : Math.min(currentPage * pageSize, totalItems) }}
                        • of {{ isLoading ? '—' : totalItems }} results
                      </div>
                      <div class="flex items-center gap-2" v-if="!isLoading">
                        <button class="px-2.5 py-1.5 rounded border border-white/15 hover:bg-white/5"
                          :disabled="currentPage === 1" @click="goPrev">
                          Prev
                        </button>
                        <span class="px-2 text-slate-400">Page {{ currentPage }} / {{ totalPages }}</span>
                        <button class="px-2.5 py-1.5 rounded border border-white/15 hover:bg-white/5"
                          :disabled="currentPage === totalPages" @click="goNext">
                          Next
                        </button>
                        <select
                          class="ml-3 border border-white/15 bg-transparent text-slate-200 rounded px-4 py-1 focus:outline-none focus:ring-2 focus:ring-white/10"
                          v-model.number="pageSize">
                          <option class="bg-[#131327] text-slate-200" :value="20">20 / page</option>
                          <option class="bg-[#131327] text-slate-200" :value="50">50 / page</option>
                          <option class="bg-[#131327] text-slate-200" :value="100">100 / page</option>
                        </select>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="h-6"></div>
              </template>
            </div>
          </div>
        </div>
      </div>
    </div>
  </Transition>
</template>


<script setup>
import { ref, watch, onMounted, onBeforeUnmount, computed } from 'vue'
import { useRouter } from 'vue-router'
import Chart from 'chart.js/auto'
import { useAuthStore } from '@/store/auth'
import axios from 'axios'

const router = useRouter()
const authStore = useAuthStore()
const isGscDisconnected = computed(() => !authStore?.user?.gsc_connected)

const siteGateError = ref('')
const isCheckingSite = ref(false)
const SITE_URL = authStore.user?.project_url || ''

/* ---------- PROPS ---------- */
const props = defineProps({
  isOpen: { type: Boolean, default: false },
  event: { type: Object, default: null },
  apiData: { type: Object, default: null },
  loading: { type: Boolean, default: false },
  error: { type: [String, null], default: null }
})
const emit = defineEmits(['close', 'timePeriodChange', 'edit', 'delete'])

/* ---------- UI ---------- */
const selectedTimePeriod = ref('1week')
const showEvents = ref(true)
const movingAvg = ref(true)
const showKeywords = ref(true)
const showAvgPosition = ref(true)
const showTraffic = ref(true)
const showImpressions = ref(true)
const showTrafficValue = ref(true)
const hoverMetric = ref(null)

const onTimePeriodChange = async () => {
  // gate: only emit if allowed
  if (!(await canCallApis())) return
  emit('timePeriodChange', selectedTimePeriod.value)
}
/* ---------- Loading/Error state ---------- */
const details = computed(() => (props.apiData && props.apiData.success) ? props.apiData : null)
const isLoading = computed(() => props.loading && !props.error)
const hasError = computed(() => !!props.error)

/* ---------- Formatters ---------- */
const formatDate = (d) => new Date(d).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
const formatEventType = (t) => ({
  positive: 'Positive Event', negative: 'Negative Event', link_building: 'Link Building',
  software_services: 'Software & Services', speed_improvements: 'Speed Improvements',
  technical_bug: 'Technical Bug', digital_pr: 'Digital PR', metadata_optimization: 'Metadata Optimization'
})[t] || t
const signed = (n) => `${n >= 0 ? '+' : ''}${n}`
const formatNum = (n) => {
  if (n === null || n === undefined) return '—'
  if (Math.abs(n) >= 1000) return (Math.round(n / 100) / 10) + 'K'
  return String(n)
}
const prettyDelta = (n) => {
  if (!isFinite(n)) return ' ∞'
  const s = n >= 0 ? '+' : ''
  return ` ${s}${Math.abs(n)}`
}

/* ---------- Numbers / Metrics ---------- */
const numbers = computed(() => {
  const c = details.value?.comparison
  return {
    keywords: { before: c?.keywords_count?.before ?? null, after: c?.keywords_count?.after ?? null, percent: c?.keywords_count?.change_percent ?? null },
    traffic: { before: c?.traffic?.before ?? null, after: c?.traffic?.after ?? null, percent: c?.traffic?.change_percent ?? null },
    impressions: { before: c?.impressions?.before ?? null, after: c?.impressions?.after ?? null, percent: c?.impressions?.change_percent ?? null },
    avg: { before: c?.avg_position?.before ?? null, after: c?.avg_position?.after ?? null }
  }
})
const hasBeforeAfter = (k) => {
  const n = numbers.value[k]
  return n && n.before !== null && n.after !== null
}
const metrics = computed(() => {
  const c = details.value?.comparison
  return {
    keywords: c?.keywords_count?.after ?? 0,
    keywordsChange: c?.keywords_count?.change ?? 0,
    traffic: c?.traffic?.after ?? 0,
    trafficChange: c?.traffic?.change ?? 0,
    impressions: c?.impressions?.after ?? 0,
    impressionsChange: c?.impressions?.change ?? 0,
    avg: Number((c?.avg_position?.after ?? 0).toFixed(1)),
    avgChange: Number((c?.avg_position?.change ?? 0).toFixed(1)),
    avgImprovement: !!c?.avg_position?.improvement
  }
})


// --- URL normalizers (tolerate trailing slash, protocol, www, and stray quotes) ---
function _clean(u) {
  return String(u || '').trim().replace(/^"+|"+$/g, '');
}
function norm(u) {
  try {
    const url = new URL(_clean(u));
    const host = url.hostname.replace(/^www\./, '').toLowerCase();
    const path = url.pathname.endsWith('/') ? url.pathname : url.pathname + '/';
    return `${url.protocol}//${host}${path}`;
  } catch {
    return _clean(u)
      .replace(/^https?:\/\//i, '')
      .replace(/^www\./, '')
      .toLowerCase()
      .replace(/\/?$/, '/');
  }
}
function hostOf(u) {
  try {
    return new URL(_clean(u)).hostname.replace(/^www\./, '').toLowerCase();
  } catch {
    return _clean(u)
      .replace(/^https?:\/\//i, '')
      .replace(/^www\./, '')
      .toLowerCase()
      .split('/')[0];
  }
}


// ---- NEW: gate functions ----
async function ensureSiteAllowed() {
  siteGateError.value = ''
  if (!authStore.user?.gsc_connected) return false
  isCheckingSite.value = true
  try {
    const token = authStore.token || localStorage.getItem('token')
    const { data } = await axios.get('/api/gsc/sites', {
      headers: { Accept: 'application/json', Authorization: `Bearer ${token}` },
    })
    const ok = data?.success === true
    const sites = Array.isArray(data?.sites) ? data.sites : []
    const match =
      ok &&
      SITE_URL &&
      sites.some((s) => {
        const a = norm(s.url);
        const b = norm(SITE_URL);
        return a === b || hostOf(a) === hostOf(b);
      });
    if (!match) {
      siteGateError.value =
        'You do not have access to this site in Google Search Console. Please ensure the site is verified and you have the necessary permissions.'
    }
    return !!match
  } catch (e) {
    siteGateError.value =
      'Something went wrong while checking your connected sites. Please try again.'
    return false
  } finally {
    isCheckingSite.value = false
  }
}

async function canCallApis() {
  if (!authStore.user?.gsc_connected) return false
  const allowed = await ensureSiteAllowed()
  return allowed
}

// block flag (handy for UI disabling)
const isBlocked = computed(() => isGscDisconnected.value || !!siteGateError.value)


/* ---------- Chart mapping ---------- */
const labels = ref([])
const dataKeywords = ref([])
const dataAvgPosition = ref([])
const dataTraffic = ref([])
const dataImpressions = ref([])
const dataValue = ref([])

function movingAverage(arr, n = 7) {
  const out = []; for (let i = 0; i < arr.length; i++) { const s = Math.max(0, i - n + 1); const slice = arr.slice(s, i + 1); out.push(+((slice.reduce((a, b) => a + b, 0) / slice.length).toFixed(2))); } return out
}
const series = computed(() => ({
  labels: labels.value,
  keywords: movingAvg.value ? movingAverage(dataKeywords.value) : dataKeywords.value,
  avg: movingAvg.value ? movingAverage(dataAvgPosition.value) : dataAvgPosition.value,
  traffic: movingAvg.value ? movingAverage(dataTraffic.value) : dataTraffic.value,
  impressions: movingAvg.value ? movingAverage(dataImpressions.value) : dataImpressions.value,
  value: movingAvg.value ? movingAverage(dataValue.value) : dataValue.value
}))
function hydrateFromApi() {
  const d = details.value
  if (!d) return
  const trend = d.daily_trend ?? []
  labels.value = trend.map(t => new Date(t.date).toLocaleDateString('en-US', { month: 'short', day: 'numeric' }))
  dataTraffic.value = trend.map(t => t.clicks ?? 0)
  dataImpressions.value = trend.map(t => t.impressions ?? 0)
  dataAvgPosition.value = trend.map(t => t.position ?? 0)
  const kw = d.comparison?.keywords_count?.after ?? 0
  dataKeywords.value = Array(trend.length).fill(kw)
  dataValue.value = Array(trend.length).fill(0)
}

/* ---------- Chart.js ---------- */
const chartEl = ref(null)
let chart = null
const plotBg = {
  id: 'plotBg',
  beforeDraw(c) {
    const { ctx, chartArea } = c
    if (!chartArea) return
    ctx.save()
    ctx.fillStyle = '#d1d5db'
    ctx.fillRect(chartArea.left, chartArea.top, chartArea.right - chartArea.left, chartArea.bottom - chartArea.top)
    ctx.restore()
  }
}
function externalTooltip(ctx) {
  const { chart, tooltip } = ctx
  let el = chart.canvas.parentNode.querySelector('.custom-tooltip')
  if (!el) {
    el = document.createElement('div')
    Object.assign(el.style, {
      position: 'absolute', pointerEvents: 'none', background: '#111827', color: '#e5e7eb',
      borderRadius: '6px', padding: '8px 10px', fontSize: '12px', boxShadow: '0 10px 15px -3px rgba(0,0,0,.1)'
    })
    el.className = 'custom-tooltip'
    chart.canvas.parentNode.appendChild(el)
  }
  if (tooltip.opacity === 0) { el.style.opacity = 0; return }
  const idx = tooltip.dataPoints?.[0]?.dataIndex ?? 0
  const s = series.value
  const title = tooltip.title?.[0] ?? ''
  el.innerHTML = `
    <div class="font-semibold" style="color:#fff">${title}</div>
    <div>Keywords: ${s.keywords[idx]}</div>
    <div>Avg. Position: ${s.avg[idx]}</div>
    <div>Traffic: ${s.traffic[idx]}</div>
    <div>Impressions: ${s.impressions[idx]}</div>
    <div>Traffic Value: ${s.value[idx]}</div>
  `
  const { offsetLeft: left, offsetTop: top } = chart.canvas
  el.style.opacity = 1
  el.style.left = left + tooltip.caretX + 8 + 'px'
  el.style.top = top + tooltip.caretY + 8 + 'px'
}
function makeChart() {
  if (!chartEl.value) return
  destroyChart()
  const s = series.value
  chart = new Chart(chartEl.value.getContext('2d'), {
    type: 'line',
    data: {
      labels: s.labels,
      datasets: [
        { label: 'Keywords', data: s.keywords, borderColor: '#7c3aed', backgroundColor: '##0B0B1F', borderWidth: 2, pointRadius: 0, tension: 0.2, hidden: !showKeywords.value },
        { label: 'Avg. Position', data: s.avg, borderColor: '#f97316', backgroundColor: '#f97316', borderWidth: 2, pointRadius: 0, tension: 0.2, hidden: !showAvgPosition.value },
        { label: 'Traffic', data: s.traffic, borderColor: '#2563eb', backgroundColor: '#2563eb', borderWidth: 2, pointRadius: 0, tension: 0.2, hidden: !showTraffic.value },
        { label: 'Impressions', data: s.impressions, borderColor: '#db2777', backgroundColor: '#db2777', borderWidth: 2, pointRadius: 0, tension: 0.2, hidden: !showImpressions.value },
        { label: 'Traffic Value', data: s.value, fill: false, borderColor: '#16a34a', backgroundColor: '#16a34a', borderWidth: 2, pointRadius: 0, tension: 0.0, hidden: !showTrafficValue.value },
        ...(showEvents.value ? [{
          type: 'scatter', label: 'Events',
          data: s.labels.length ? [{ x: s.labels[Math.floor(s.labels.length / 2)], y: s.impressions[Math.floor(s.labels.length / 2)] }] : [],
          showLine: false, borderColor: '#111827', backgroundColor: '#111827', pointStyle: 'triangle', pointRadius: 6
        }] : [])
      ]
    },
    options: {
      responsive: true, maintainAspectRatio: false,
      plugins: { legend: { display: false }, tooltip: { enabled: false, external: externalTooltip }, plotBg: {} },
      interaction: { intersect: false, mode: 'nearest' },
      scales: {   
        x: { grid: { display: false }, ticks: { color: '#374151' } },
        y: { beginAtZero: true, grid: { display: false }, ticks: { color: '#374151' } }
      }
    },
    plugins: [plotBg]
  })
}
function destroyChart() { if (chart) { chart.destroy(); chart = null } }
function exportChart() { if (!chart) return; const a = document.createElement('a'); a.href = chart.toBase64Image('image/png', 1); a.download = 'chart.png'; a.click() }

/* ---------- Table mapping ---------- */
const filters = ref({ keyword: '', position: '', traffic: '', impressions: '', cpc: '' })
const tableRows = computed(() => {
  const d = details.value
  if (!d) return []
  const beforeByKw = Object.fromEntries((d.comparison?.top_keywords_before || []).map(k => [k.keyword, k]))
  const afterArr = d.comparison?.top_keywords_after || []
  return afterArr.map(a => {
    const b = beforeByKw[a.keyword]
    const posBefore = b ? Number(b.position).toFixed(1) : '—'
    const posAfter = a.position != null ? Number(a.position).toFixed(1) : '—'
    return {
      keyword: a.keyword,
      seoPotential: null,
      position: `${posBefore} → ${posAfter}`,
      clicksAfter: a.clicks ?? 0,
      clicksDelta: (a.clicks ?? 0) - (b?.clicks ?? 0),
      imprAfter: a.impressions ?? 0,
      imprDelta: (a.impressions ?? 0) - (b?.impressions ?? 0)
    }
  })
})
const filteredRows = computed(() => {
  return tableRows.value.filter(r => {
    if (filters.value.keyword && !r.keyword.toLowerCase().includes(filters.value.keyword.toLowerCase())) return false
    if (filters.value.position) {
      const current = parseFloat((r.position.split('→')[1] || '').trim())
      if (filters.value.position === 'top3' && !(current <= 3)) return false
      if (filters.value.position === 'top10' && !(current <= 10)) return false
      if (filters.value.position === '11-20' && !(current >= 11 && current <= 20)) return false
      if (filters.value.position === '20plus' && !(current > 20)) return false
    }
    if (filters.value.traffic === 'gt100' && !(r.clicksAfter > 100)) return false
    if (filters.value.traffic === 'gt1000' && !(r.clicksAfter > 1000)) return false
    if (filters.value.impressions === 'gt1k' && !(r.imprAfter > 1000)) return false
    if (filters.value.impressions === 'gt10k' && !(r.imprAfter > 10000)) return false
    return true
  })
})
function resetFilters() { filters.value = { keyword: '', position: '', traffic: '', impressions: '', cpc: '' } }

const currentPage = ref(1)
const pageSize = ref(20)
const totalItems = computed(() => filteredRows.value.length)
const totalPages = computed(() => Math.max(1, Math.ceil(totalItems.value / pageSize.value)))
const paginatedRows = computed(() => {
  const start = (currentPage.value - 1) * pageSize.value
  return filteredRows.value.slice(start, start + pageSize.value)
})
function goPrev() { if (currentPage.value > 1) currentPage.value-- }
function goNext() { if (currentPage.value < totalPages.value) currentPage.value++ }
watch([filteredRows, () => pageSize.value], () => { currentPage.value = 1 })

/* ---------- Lifecycle ---------- */
const build = () => {
  if (hasError.value) {
    destroyChart();
    return;
  }
  if (!isLoading.value && details.value) {
    hydrateFromApi();
    requestAnimationFrame(makeChart);
  } else {
    destroyChart();
  }
};
watch([() => props.apiData, () => props.loading, () => props.error], build, { immediate: true });
onMounted(async () => {
  if (props.isOpen && authStore.user?.gsc_connected) {
    await ensureSiteAllowed()
  }
  build()
})
onBeforeUnmount(destroyChart)

watch(() => props.isOpen, async (open) => {
  if (open && authStore.user?.gsc_connected) {
    await ensureSiteAllowed()
    if (siteGateError.value) destroyChart()
  }
})
</script>

<style scoped>
/* transitions */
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

/* shimmer skeleton */
.shimmer {
  position: relative;
  overflow: hidden;
  background-color: #e5e7eb;
}

.shimmer::after {
  content: "";
  position: absolute;
  inset: 0;
  transform: translateX(-100%);
  background-image: linear-gradient(90deg, rgba(229, 231, 235, 0) 0, rgba(255, 255, 255, .65) 50%, rgba(229, 231, 235, 0) 100%);
  animation: shimmer 1.2s infinite;
}

@keyframes shimmer {
  100% {
    transform: translateX(100%);
  }
}

/* colored checkboxes */
.metric-checkbox {
  appearance: none;
  width: 16px;
  height: 16px;
  border-width: 2px;
  border-radius: 4px;
  display: inline-block;
  position: relative;
}

.metric-checkbox:checked {
  background-color: currentColor;
  border-color: currentColor;
}

.metric-checkbox.border-purple-600 {
  color: #7c3aed;
}

.metric-checkbox.border-orange-500 {
  color: #f97316;
}

.metric-checkbox.border-blue-600 {
  color: #2563eb;
}

.metric-checkbox.border-pink-600 {
  color: #db2777;
}

.metric-checkbox.border-green-600 {
  color: #16a34a;
}

.metric-checkbox:checked::after {
  content: "";
  position: absolute;
  left: 4px;
  top: 0px;
  width: 4px;
  height: 8px;
  border: solid #fff;
  border-width: 0 2px 2px 0;
  transform: rotate(45deg);
}

/* metric tooltip */
.metric-tip {
  position: absolute;
  right: 12px;
  top: 12px;
  z-index: 10;
  background: #111827;
  color: #e5e7eb;
  padding: 10px 12px;
  border-radius: 8px;
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, .2);
  width: max-content;
  max-width: 260px;
  font-size: 12px;
}

.tip-line {
  margin: 2px 0
}

.tip-label {
  color: #9ca3af;
  margin-right: 6px
}
</style>
