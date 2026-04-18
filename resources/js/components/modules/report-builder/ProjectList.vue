<template>
  <div class="min-h-screen bg-[#0c0f1c] text-white pb-12">
    <div class="max-w-7xl mx-auto px-6 py-6 space-y-8">
      <!-- Detail View -->
      <div v-if="selectedReport">
        <ReportDetail
          :report="selectedReport"
          :selectedCountry="selectedReport.location"
          @back="selectedReport = null"
        />
      </div>

      <!-- Main -->
      <div v-else class="space-y-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
          <!-- Left -->
          <div>
            <h1 class="text-2xl sm:text-3xl font-bold mb-2">Report Builder</h1>
            <p class="text-white/60 text-sm sm:text-base">
              Make data-driven decisions to improve your online performance with comprehensive monthly reports.
            </p>
          </div>

          <!-- Right Buttons -->
          <div class="flex items-center gap-3 sm:justify-end">
            <button
              @click="openGenerateReport"
              :disabled="isGeneratingReport"
              :class="[
                'group relative inline-flex items-center gap-2.5 px-7 py-3.5 text-white font-semibold rounded-xl shadow-lg transition-all duration-200',
                isGeneratingReport
                  ? 'bg-[#2d6cca]/70 cursor-not-allowed shadow-none'
                  : 'bg-gradient-to-r from-[#2d6cca] to-[#2563eb] hover:shadow-xl transform hover:-translate-y-0.5',
              ]"
              aria-live="polite"
              :aria-busy="isGeneratingReport ? 'true' : 'false'"
            >
              <svg
                v-if="isGeneratingReport"
                class="h-5 w-5 animate-spin text-white"
                viewBox="0 0 24 24"
                aria-hidden="true"
              >
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none" />
                <path
                  class="opacity-75"
                  fill="currentColor"
                  d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"
                />
              </svg>
              <span>{{ isGeneratingReport ? "Generating..." : "Generate Report" }}</span>
            </button>

            <button
              @click="openViewReports"
              class="group relative inline-flex items-center gap-2.5 px-7 py-3.5 bg-gradient-to-r from-[#2d6cca] to-[#2563eb] text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200"
            >
              View History
            </button>
          </div>
        </div>

        <!-- Report Analytics -->
        <div class="w-full">
          <ReportAnalysis
            title="Report Analytics"
            :stats="safeStats"
            @overview-ready="setOverviewPayload"
          />
        </div>

        <!-- ✅ 6 CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6 items-stretch">
          <!-- 1) Site Health -->
          <div class="bg-[#16162A] rounded-lg p-5 shadow-lg text-center flex flex-col items-center justify-center min-h-[190px]">
            <div class="text-gray-200 text-lg font-semibold mb-2">Site Health</div>

            <div class="w-full flex flex-col items-center gap-3">
              <div class="text-3xl font-bold leading-none">
                {{ auditStore?.recentSiteHealth || 0 }}
                <span class="text-sm text-white/60 font-normal">/1000</span>
              </div>

              <div class="w-full max-w-[260px]">
                <div class="w-full bg-gray-700 rounded-full h-2">
                  <div
                    class="h-2 rounded-full transition-all duration-300"
                    :style="{ background: 'rgb(31, 172, 71)', width: `${siteHealthPercentage}%` }"
                  />
                </div>
              </div>
            </div>

            <div class="mt-4 h-[20px] opacity-0 select-none">spacer</div>
          </div>

          <!-- 2) Backlinks -->
          <div class="bg-[#16162A] rounded-lg p-5 shadow-lg text-center flex flex-col items-center justify-center min-h-[190px]">
            <div class="text-gray-200 text-lg font-semibold mb-2">Backlinks</div>
            <div class="text-3xl font-semibold leading-none tabular-nums">
              {{ backlinksTotal }}
            </div>
            <div class="text-xs text-white/40 mt-2">total backlinks</div>
            <div class="mt-4 h-[20px] opacity-0 select-none">spacer</div>
          </div>

          <!-- 3) Ref. Domains -->
          <div class="bg-[#16162A] rounded-lg p-5 shadow-lg text-center flex flex-col items-center justify-center min-h-[190px]">
            <div class="text-gray-200 text-lg font-semibold mb-2">Ref. Domains</div>
            <div class="text-3xl font-semibold leading-none tabular-nums">
              {{ refDomainsTotal }}
            </div>
            <div class="text-xs text-white/40 mt-2">referring domains</div>
            <div class="mt-4 h-[20px] opacity-0 select-none">spacer</div>
          </div>

          <!-- 4) Authority Score -->
          <div class="bg-[#16162A] rounded-lg p-5 shadow-lg text-center flex flex-col items-center justify-center min-h-[190px]">
            <div class="text-gray-200 text-lg font-semibold mb-2">Authority Score </div>
            <div class="flex items-center justify-center gap-2 text-3xl font-semibold leading-none">
              <span :style="{ backgroundColor: getAuthorityColor(authorityScoreSafe) }"></span>
              {{ localmetrics.domainInfo.authorityScore }}
            </div>
            <div class="text-xs text-white/40 mt-2">out of 100</div>
            <div class="mt-4 h-[20px] opacity-0 select-none">Change: +0% vs last month</div>
          </div>

          <!-- 5) Spam Score -->
          <div class="bg-[#16162A] rounded-lg p-5 shadow-lg text-center flex flex-col items-center justify-center min-h-[190px]">
            <div class="text-gray-200 text-lg font-semibold mb-2">Spam Score</div>
            <div class="flex items-center justify-center gap-2 text-3xl font-semibold leading-none">
              <span class="w-3 h-3 rounded-full" :style="{ backgroundColor: getSpamColor(spamScoreVal) }"></span>
              {{ spamScoreVal }}
            </div>
            <div class="text-xs text-white/40 mt-2">out of 100</div>
            <div class="mt-4 h-[20px] opacity-0 select-none">Change: +0% vs last month</div>
          </div>

          <!-- 6) Organic Traffic -->
          <div class="bg-[#16162A] rounded-lg p-5 shadow-lg text-center flex flex-col items-center justify-center min-h-[190px]">
            <div class="text-gray-200 text-lg font-semibold mb-2">Organic Traffic</div>

            <div class="flex items-center justify-center gap-2 text-3xl font-semibold leading-none tabular-nums">
              {{ traffic.organicMonthly }}
            </div>

            <div class="text-xs text-white/40 mt-2">estimated visits / month</div>

            <div class="mt-4 flex items-center justify-center gap-2 text-sm">
              <span class="text-white/60">Change:</span>
              <span class="font-semibold" :class="traffic.changePct >= 0 ? 'text-emerald-400' : 'text-red-400'">
                {{ traffic.changePct >= 0 ? "+" : "" }}{{ traffic.changePct }}%
              </span>
              <span class="text-white/40">vs last month</span>
            </div>
          </div>
        </div>

        <!-- INDEXABILITY + CRUX ROW -->
        <div class="grid grid-cols-1 md:grid-cols-2 items-stretch gap-6">
          <!-- SITE INDEXABILITY -->
          <div class="bg-[#12122b] rounded-lg p-6 h-full">
            <h3 class="text-xl font-semibold mb-6">Site Indexability</h3>

            <div class="flex flex-col md:flex-row md:items-center gap-8">
              <div class="flex-1 flex flex-col justify-center">
                <div class="space-y-3">
                  <div
                    v-for="slice in indexabilitySlices"
                    :key="slice.label"
                    class="flex items-center gap-3 text-sm text-gray-300"
                  >
                    <span class="w-1 h-4 rounded-full" :style="{ backgroundColor: slice.color }"></span>
                    <span class="flex-1">{{ slice.label }}</span>
                    <span class="text-gray-200 font-semibold tabular-nums">{{ slice.value }}</span>
                  </div>

                  <div class="text-xs text-white/50 pt-6">
                    {{ totalPagesSafe }} total pages
                  </div>
                </div>
              </div>

              <!-- pie chart -->
              <div class="flex items-center justify-center md:justify-end shrink-0">
                <div
                  class="relative w-40 h-40 md:w-48 md:h-48 rounded-full shadow-inner overflow-hidden ring-1 ring-white/10"
                  :style="{ backgroundImage: indexabilityGradient }"
                >
                  <div
                    class="absolute inset-0 pointer-events-none"
                    style="
                      background:
                        radial-gradient(circle at 25% 12%, rgba(124, 58, 237, 0.55) 0, rgba(124, 58, 237, 0) 45%),
                        radial-gradient(circle at 68% 8%, rgba(124, 58, 237, 0.35) 0, rgba(124, 58, 237, 0) 55%),
                        radial-gradient(circle at 55% 55%, rgba(124, 58, 237, 0.22) 0, rgba(124, 58, 237, 0) 70%);
                      opacity: 0.85;
                    "
                  ></div>
                </div>
              </div>
            </div>
          </div>

          <!-- CHROME UX REPORT -->
          <div class="bg-[#12122b] rounded-2xl p-6 shadow-lg h-full">
            <div class="flex justify-between items-start mb-2">
              <div>
                <h3 class="text-xl font-semibold">Chrome User Experience Report</h3>
                <p class="text-sm text-gray-400 mt-1">Last update: {{ crux.lastUpdated }}</p>
              </div>
            </div>

            <div
              class="mt-3 px-4 py-2 rounded-full text-sm flex w-full items-center justify-center gap-2"
              :class="crux.failed ? 'bg-[#3f2b1c] text-amber-200' : 'bg-emerald-900/60 text-emerald-200'"
            >
              <span class="text-base">!</span>
              {{ crux.failed ? "Core Web Vitals Failed" : "Core Web Vitals Passed" }}
            </div>

            <div class="mt-6 space-y-5">
              <div v-for="metric in cruxMetrics" :key="metric.key" class="flex items-center gap-4">
                <div class="w-40">
                  <div class="text-gray-200 text-sm font-medium">{{ metric.label }}</div>
                  <div class="text-xs text-gray-400">{{ metric.sub }}</div>
                </div>

                <div class="w-16 text-right">
                  <div class="text-gray-100 font-semibold">{{ metric.value }}</div>
                </div>

                <div>
                  <span class="px-2 py-1 rounded-md text-xs font-semibold" :class="getCruxBadgeClass(metric.status)">
                    {{ metric.status }}
                  </span>
                </div>

                <div class="flex-1 h-2 rounded-full bg-white/10 overflow-hidden">
                  <div
                    class="h-full rounded-full"
                    :style="{
                      width: getCruxBarWidth(metric.key),
                      background: 'linear-gradient(90deg, #a855f7, #3b82f6)',
                    }"
                  ></div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Optional section -->
        <div class="mb-6">
          <h3 class="text-3xl font-bold text-white">Lincoln's Construction</h3>
          <p class="text-[#A8A8A8] m-0 p-0">7901 4th St N, St. Petersburg, FL 33702, USA</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-2 mb-2">
          <div
            v-for="item in scores"
            :key="item.label"
            class="w-full h-40 bg-[#131327] p-6 flex flex-col justify-between rounded-lg border-0"
          >
            <p class="text-gray-400 text-md mb-5">{{ item.label }}</p>
            <p class="text-white text-3xl mt-3">{{ item.value }}</p>
          </div>
        </div>

        <div class="googleBusiness mt-3 flex flex-col lg:flex-row gap-2">
          <div class="leftCard w-full lg:w-1/4">
            <GMBScoreCard :average-rating="50" :gbp-score="70" :average-rank="100" />
          </div>

          <div class="rightCard w-full lg:w-3/4">
            <div class="w-full bg-[#131327] rounded-xl p-1">
              <h2 class="text-white text-xl lg:text-2xl font-semibold m-4 lg:mb-6">
                Google Platform & Devices
              </h2>

              <div class="w-full h-[230px] rounded-2xl bg-[#131327] flex flex-col lg:flex-row px-4 lg:px-10 py-6 lg:py-8 gap-6 lg:gap-0">
                <div class="w-full lg:w-[180px] flex flex-col items-center justify-center gap-3 lg:gap-4 pb-4 lg:pb-0 lg:pr-6 text-center">
                  <span class="text-gray-400 text-base lg:text-lg">Total Views</span>
                  <span class="text-white text-3xl lg:text-4xl font-bold">2,134</span>
                </div>

                <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-x-6 lg:gap-x-16 gap-y-6 lg:gap-y-10 lg:pl-12 lg:pr-8">
                  <!-- ... your 4 blocks ... (same as you wrote) -->
                  <div>
                    <div class="flex items-baseline gap-2">
                      <span class="flex-shrink-0 w-3 h-3 rounded-full bg-purple-500"></span>
                      <p class="text-white text-sm whitespace-nowrap overflow-hidden truncate leading-tight">
                        Google Search - Desktop
                      </p>
                    </div>
                    <div class="flex items-center gap-3 mt-1">
                      <span class="text-white text-base lg:text-lg font-semibold">1,255</span>
                      <span class="text-xs px-2 py-1 rounded-md bg-[#1f2a4a] text-blue-300">63%</span>
                    </div>
                  </div>

                  <div>
                    <div class="flex items-baseline gap-2">
                      <span class="flex-shrink-0 w-3 h-3 rounded-full bg-green-500"></span>
                      <p class="text-white text-sm whitespace-nowrap overflow-hidden truncate leading-tight">
                        Google Maps - Desktop
                      </p>
                    </div>
                    <div class="flex items-center gap-3 mt-1">
                      <span class="text-white text-base lg:text-lg font-semibold">1,255</span>
                      <span class="text-xs px-2 py-1 rounded-md bg-[#1f2a4a] text-blue-300">63%</span>
                    </div>
                  </div>

                  <div>
                    <div class="flex items-baseline gap-2">
                      <span class="flex-shrink-0 w-3 h-3 rounded-full bg-red-500"></span>
                      <p class="text-white text-sm whitespace-nowrap overflow-hidden truncate leading-tight">
                        Google Maps - Mobile
                      </p>
                    </div>
                    <div class="flex items-center gap-3 mt-1">
                      <span class="text-white text-base lg:text-lg font-semibold">1,255</span>
                      <span class="text-xs px-2 py-1 rounded-md bg-[#1f2a4a] text-blue-300">63%</span>
                    </div>
                  </div>

                  <div>
                    <div class="flex items-baseline gap-2">
                      <span class="flex-shrink-0 w-3 h-3 rounded-full bg-orange-400"></span>
                      <p class="text-white text-sm whitespace-nowrap overflow-hidden truncate leading-tight">
                        Google Search - Mobile
                      </p>
                    </div>
                    <div class="flex items-center gap-3 mt-1">
                      <span class="text-white text-base lg:text-lg font-semibold">1,255</span>
                      <span class="text-xs px-2 py-1 rounded-md bg-[#1f2a4a] text-blue-300">63%</span>
                    </div>
                  </div>
                </div>

                <div class="w-full lg:w-[240px] flex items-center justify-center mt-4 lg:mt-0">
                  <WebsiteGraph :stats="graphStats" :width="200" :height="200" />
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Heatmap + Keywords Table -->
        <div class="py-2 mb-0 mt-3">
          <div class="flex flex-col lg:flex-row gap-2">
            <div class="w-full lg:w-1/4 shrink-0 h-[345px] bg-[#1a1a2e] rounded-lg overflow-hidden">
              <HeatmapKeywordView :fullscreen="false" :showRankingBox="false" height="345px" />
            </div>

            <div class="flex-1 max-w-full">
              <div class="bg-[#1a1a2e] rounded-lg overflow-hidden">
                <table class="w-full">
                  <thead>
                    <tr>
                      <th class="text-left px-6 py-3 text-sm font-medium text-gray-400 uppercase">Keyword</th>
                      <th class="text-left px-6 py-3 text-sm font-medium text-gray-400 uppercase">Average Rank</th>
                      <th class="text-left px-6 py-3 text-sm font-medium text-gray-400 uppercase">Last Update</th>
                      <th class="text-left px-6 py-3 text-sm font-medium text-gray-400 uppercase">Status</th>
                    </tr>
                  </thead>

                  <tbody>
                    <tr v-for="(row, index) in data" :key="index" class="bg-[#131327]">
                      <td class="px-6 py-3 text-white text-base">{{ row.keyword }}</td>
                      <td class="px-6 py-3">
                        <span :class="['inline-flex items-center gap-2 px-3 py-1 rounded-full text-sm font-medium', getRankBadgeColor(row.color)]">
                          <span :class="['w-2 h-2 rounded-full', getRankDotColor(row.color)]"></span>
                          {{ row.rank }}
                        </span>
                      </td>
                      <td class="px-6 py-3 text-white text-base">{{ row.date }}</td>
                      <td class="px-6 py-3">
                        <span :class="['inline-flex items-center gap-2 px-4 py-1 rounded-full text-sm font-medium', getStatusBadgeColor(row.statusColor)]">
                          <span :class="['w-2 h-2 rounded-full', getStatusDotColor(row.statusColor)]"></span>
                          {{ row.status }}
                        </span>
                      </td>
                    </tr>

                    <tr v-if="!data.length">
                      <td colspan="4" class="px-6 py-6 text-white/60 text-sm">No keywords yet.</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <!-- Trend Charts -->
        <div class="mt-3">
          <HistoricalTrendChart :chartData1="chartData1" :chartData2="chartData2" />
        </div>

        <!-- LOCATION + HOURS + SERVICE AREA -->
        <div class="mt-3 space-y-6 text-[#EDEDED]">
          <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            <section class="bg-[#131327] rounded shadow">
              <div class="px-6 pt-6 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-white">Location</h2>

                <button class="px-4 py-2 bg-blue-600 text-white rounded whitespace-nowrap">
                  <div class="flex items-center gap-2">
                    <img src="../../../../../public/images/Google/Location.svg" alt="Google" class="w-5 h-5" />
                    <span> View on Google Map</span>
                  </div>
                </button>
              </div>

              <div class="p-6 overflow-x-auto">
                <table class="min-w-full text-sm">
                  <tbody>
                    <tr>
                      <td class="py-2 text-start font-medium w-40 text-[#A8A8A8]">Street</td>
                      <td class="py-2 text-end">{{ location.street || "-" }}</td>
                    </tr>
                    <tr>
                      <td class="py-2 text-start font-medium text-[#A8A8A8]">City</td>
                      <td class="py-2 text-end">{{ location.city || "-" }}</td>
                    </tr>
                    <tr>
                      <td class="py-2 text-start font-medium text-[#A8A8A8]">State</td>
                      <td class="py-2 text-end">{{ location.state || "-" }}</td>
                    </tr>
                    <tr>
                      <td class="py-2 text-start font-medium text-[#A8A8A8]">ZIP</td>
                      <td class="py-2 text-end">{{ location.zip || "-" }}</td>
                    </tr>
                    <tr>
                      <td class="py-2 text-start font-medium text-[#A8A8A8]">Country</td>
                      <td class="py-2 text-end">{{ location.country || "-" }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </section>

            <section class="bg-[#131327] rounded shadow">
              <div class="px-6 pt-6">
                <h2 class="flex items-center gap-2 text-lg font-semibold text-white">
                  Business Hours
                  <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-[#1570EF33] text-sm text-blue-300">
                    weekly Schedule
                  </span>
                </h2>
              </div>

              <div class="p-6 overflow-x-auto">
                <table class="min-w-full text-sm">
                  <tbody>
                    <tr v-for="(hours, day) in businessHours" :key="day">
                      <td class="py-2 text-start font-medium w-40 text-[#A8A8A8]">{{ day }}</td>
                      <td class="py-2 text-end">{{ hours }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </section>

            <section class="bg-[#131327] rounded shadow">
              <div class="px-6 pt-6">
                <h2 class="text-lg font-semibold text-white">Service Area</h2>
              </div>
              <div class="p-6 overflow-x-auto">
                <table class="min-w-full text-sm text-white">
                  <tbody>
                    <tr>
                      <td class="px-4 py-2 w-56">
                        <div class="font-medium mb-3 text-[#A8A8A8]">Business type</div>
                        <div>{{ serviceArea.type || "-" }}</div>
                      </td>
                    </tr>

                    <tr>
                      <td class="px-4 py-2">
                        <div class="font-medium mb-3 text-[#A8A8A8]">Service locations</div>
                        <ul class="space-y-1 mt-1">
                          <li v-for="loc in serviceArea.locations" :key="loc">
                            <a href="#" class="text-blue-400 hover:underline" target="_blank" rel="noopener noreferrer">
                              <div class="flex items-center gap-2">
                                <img src="../../../../../public/images/Google/Location1.svg" alt="Google" class="w-5 h-5" />
                                <span>{{ loc }}</span>
                              </div>
                            </a>
                          </li>

                          <li v-if="!serviceArea.locations.length" class="text-white/60 text-sm">No service areas</li>
                        </ul>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </section>
          </div>

          <!-- Rankings -->
          <section class="bg-[#131327] rounded shadow mt-3">
            <div class="px-6 pt-6 w-50 ms-3">
              <h2 class="text-lg font-semibold">Rankings</h2>
              <p class="text-sm text-gray-400 mt-1">
                This section reports the positions (‘rankings’) that your website or business
                appears in for your important keywords. We report on your rankings in Google
                (Google Dekstop, Google Mobile, and Google Maps) and Bing.
              </p>
            </div>

            <div class="p-6 overflow-x-auto">
              <table class="min-w-full text-sm">
                <thead class="text-[#B3B3B3]">
                  <tr>
                    <th class="px-4 py-2 text-left">
                      <div class="flex items-center gap-2">
                        <img src="../../../../../public/images/Google/Location.svg" alt="Google" class="w-5 h-5" />
                        <span>Cedar Rapids, IA Australia</span>
                      </div>
                    </th>
                    <th class="px-4 py-2 text-left">
                      <div class="flex items-center gap-2">
                        <img src="../../../../../public/images/Google/google.svg" alt="Google" class="w-5 h-5" />
                        <span>Google</span>
                      </div>
                    </th>
                    <th class="px-4 py-2 text-left">
                      <div class="flex items-center gap-2">
                        <img src="../../../../../public/images/Google/google.svg" alt="Google" class="w-5 h-5" />
                        <span>Google Mobile</span>
                      </div>
                    </th>
                    <th class="px-4 py-2 text-left">
                      <div class="flex items-center gap-2">
                        <img src="../../../../../public/images/Google/GoogleSearch.svg" alt="Google" class="w-5 h-5" />
                        <span>Google Local Finder</span>
                      </div>
                    </th>
                    <th class="px-4 py-2 text-left">
                      <div class="flex items-center gap-2">
                        <img src="../../../../../public/images/Google/Bing.svg" alt="Google" class="w-5 h-5" />
                        <span>Bing</span>
                      </div>
                    </th>
                  </tr>
                </thead>

                <thead class="bg-[#18182C] text-[#B3B3B3]">
                  <tr>
                    <th class="px-4 py-2 text-left">Keyword</th>
                    <th class="px-4 py-2 text-left">Rank</th>
                    <th class="px-4 py-2 text-left">Rank</th>
                    <th class="px-4 py-2 text-left">Rank</th>
                    <th class="px-4 py-2 text-left">Rank</th>
                  </tr>
                </thead>

                <tbody>
                  <tr v-for="row in rankings" :key="row.keyword + row.googleMobile">
                    <td class="px-4 py-2">{{ row.keyword }}</td>
                    <td class="px-4 py-2">{{ row.google }}</td>
                    <td class="px-4 py-2">{{ row.googleMobile }}</td>
                    <td class="px-4 py-2">{{ row.googleLocalFinder }}</td>
                    <td class="px-4 py-2">{{ row.bing }}</td>
                  </tr>

                  <tr v-if="!rankings.length">
                    <td colspan="5" class="px-6 py-6 text-white/60 text-sm">No rankings yet.</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </section>

          <!-- Competitors -->
          <section class="bg-[#131327] rounded shadow mt-3">
            <div class="px-6 pt-6">
              <div class="flex items-center gap-3">
                <h2 class="text-lg font-semibold text-white">Competitors analysis</h2>
                <p class="inline-flex items-center px-3 py-1 rounded-md bg-[#18182C] text-sm text-gray-400 whitespace-nowrap">
                  Category: Moving Company
                </p>
              </div>
              <div class="flex items-center gap-2">
                <img src="../../../../../public/images/Google/Location.svg" alt="Google" class="w-5 h-5" />
                <span>CCedar Rapids, IA Australia</span>
              </div>
            </div>

            <div class="p-6 overflow-x-auto">
              <table class="min-w-full text-sm">
                <thead class="bg-[#18182C]">
                  <tr>
                    <th class="px-4 py-2 text-left">Rank</th>
                    <th class="px-4 py-2 text-left">Business name</th>
                    <th class="px-4 py-2 text-left">Verified</th>
                    <th class="px-4 py-2 text-left">Photos</th>
                    <th class="px-4 py-2 text-left">Review count</th>
                    <th class="px-4 py-2 text-left">Star rating</th>
                    <th class="px-4 py-2 text-left">Category</th>
                  </tr>
                </thead>

                <tbody>
                  <tr v-for="comp in competitors" :key="comp.name + comp.rank">
                    <td class="px-4 py-2">{{ comp.rank }}</td>
                    <td class="px-4 py-2">{{ comp.name }}</td>
                    <td class="px-4 py-2">
                      <span
                        :class="[
                          'px-2 py-1 rounded text-xs font-medium',
                          comp.verified === 'Verified'
                            ? 'bg-[#1570EF33] text-[#EDEDED]'
                            : 'bg-[#F0443833] text-[#EDEDED]',
                        ]"
                      >
                        {{ comp.verified }}
                      </span>
                    </td>
                    <td class="px-4 py-2">{{ comp.photos }}</td>
                    <td class="px-4 py-2">{{ comp.reviews }}</td>
                    <td class="px-4 py-2 text-[#FACC15]">{{ comp.rating }}</td>
                    <td class="px-4 py-2">{{ comp.category }}</td>
                  </tr>

                  <tr v-if="!competitors.length">
                    <td colspan="7" class="px-6 py-6 text-white/60 text-sm">No competitors yet.</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </section>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from "vue";
import { useRouter } from "vue-router";
import axios from "axios";

import ReportDetail from "./ReportDetail.vue";
import Modal from "@/components/common/Modal.vue";
import ReportAnalysis from "@/components/common/ReportAnalysis.vue";

import { useAuthStore } from "../../../store/auth";
import { useAnalyticsStore } from "../../../store/reportanalytics";
import { useAuditStore } from "@/store/useAuditStore";
import { useSiteMatrics } from "@/store/siteMatrics";

import WebsiteGraph from "../../common/WebsiteGraph.vue";
import GMBScoreCard from "../../common/GMBScoreCard.vue";
import HistoricalTrendChart from "../../common/HistoricalTrend.vue";
import HeatmapKeywordView from "../../../components/modules/gbp-galactic/seoHeatmap/HeatmapKeywordView.vue";

/* ======================
   ROUTER / STORES
====================== */
const router = useRouter();
const authStore = useAuthStore();
const analyticsStore = useAnalyticsStore();
const auditStore = useAuditStore();
const siteMatricsStore = useSiteMatrics();



const gmbDaily = reactive({
  counts: {
    BUSINESS_DIRECTION_REQUESTS: 0,
    BUSINESS_IMPRESSIONS_DESKTOP_MAPS: 0,
    BUSINESS_IMPRESSIONS_MOBILE_MAPS: 0,
    BUSINESS_IMPRESSIONS_MOBILE_SEARCH: 0,
    BUSINESS_IMPRESSIONS_DESKTOP_SEARCH: 0,
    CALL_CLICKS: 0,
    WEBSITE_CLICKS: 0,
  },
});

function getAuthToken() {
  return localStorage.getItem("token") || "";
}

function getUserIdFromLocalStorage() {
  // Adjust key name if your app stores user under a different key
  const raw = localStorage.getItem("user");
  if (!raw) return null;

  try {
    const user = JSON.parse(raw);

    // pick the correct field your app uses
    return user?.id || user?.userId || user?._id || null;
  } catch (e) {
    console.error("Invalid user JSON in localStorage:", e);
    return null;
  }
}

const gbpAccess = reactive({
  access_token: "",
  expires_in: 0,
  token_type: "Bearer",
});

async function loadGbpAccessToken() {
  const token = getAuthToken();
  const userId = getUserIdFromLocalStorage();

  if (!token) throw new Error("Missing auth token in localStorage (token)");
  if (!userId) throw new Error("Missing userId in localStorage user object");

  const { data: res } = await axios.get(`/api/gbp/get-access/${userId}`, {
    headers: {
      Authorization: `Bearer ${token}`, // ✅ bearer token from localStorage token key
      Accept: "application/json",
    },
  });

  const accessToken =
    res?.data?.access_token || res?.access_token || res?.data?.token || "";

  gbpAccess.access_token = accessToken;

  return accessToken;
}


const gmbStats = reactive({
  average_rating: 0,
  total_reviews: 0,
  unanswered_reviews: 0,
  total_posts: 0,
  total_questions: 0,
  unanswered_questions: 0,
});






function sumImpressions(c) {
  return (
    Number(c.BUSINESS_IMPRESSIONS_DESKTOP_MAPS || 0) +
    Number(c.BUSINESS_IMPRESSIONS_MOBILE_MAPS || 0) +
    Number(c.BUSINESS_IMPRESSIONS_MOBILE_SEARCH || 0) +
    Number(c.BUSINESS_IMPRESSIONS_DESKTOP_SEARCH || 0)
  );
}

async function loadGmbDailyMetrics({ locationId, startDate, endDate }) {
  try {
    const token = getAuthToken();
    const userId = getUserIdFromLocalStorage();

    if (!token) throw new Error("Missing token in localStorage");
    if (!userId) throw new Error("Missing userId in localStorage user");

    const payload = {
      user_id: userId,
      location_id: String(locationId),
      start_date: startDate,
      end_date: endDate,
    };

    const { data: res } = await axios.post(
      "/api/google/business/metrics", // <-- if your backend is /google/business/metrics, remove /api
      payload,
      {
        headers: {
          Authorization: `Bearer ${token}`,
          Accept: "application/json",
          "Content-Type": "application/json",
        },
      }
    );

    // response me "counts" object aa raha hai (Postman screenshot)
    const counts = res?.counts || res?.data?.counts || {};

    gmbDaily.counts.BUSINESS_DIRECTION_REQUESTS = Number(counts.BUSINESS_DIRECTION_REQUESTS ?? 0);
    gmbDaily.counts.BUSINESS_IMPRESSIONS_DESKTOP_MAPS = Number(counts.BUSINESS_IMPRESSIONS_DESKTOP_MAPS ?? 0);
    gmbDaily.counts.BUSINESS_IMPRESSIONS_MOBILE_MAPS = Number(counts.BUSINESS_IMPRESSIONS_MOBILE_MAPS ?? 0);
    gmbDaily.counts.BUSINESS_IMPRESSIONS_MOBILE_SEARCH = Number(counts.BUSINESS_IMPRESSIONS_MOBILE_SEARCH ?? 0);
    gmbDaily.counts.BUSINESS_IMPRESSIONS_DESKTOP_SEARCH = Number(counts.BUSINESS_IMPRESSIONS_DESKTOP_SEARCH ?? 0);
    gmbDaily.counts.CALL_CLICKS = Number(counts.CALL_CLICKS ?? 0);
    gmbDaily.counts.WEBSITE_CLICKS = Number(counts.WEBSITE_CLICKS ?? 0);

    console.log("GMB Daily Metrics counts:", gmbDaily.counts);
  } catch (err) {
    console.error("Failed to load GMB daily metrics:", err);
  }
}



/* ======================
   STATE
====================== */
const loadingAnalytics = ref(false);
const websiteUrl = ref("");
const search = ref("");
const reports = ref([]);
const urlError = ref("");
const showCreateModal = ref(false);
const showReportModal = ref(false);
const editingReport = ref(null);
const selectedReport = ref(null);
const overviewPayload = ref(null);
const isGeneratingReport = ref(false);

/* Dummy data */
const localmetrics = reactive({
  domainInfo: {
    backlinks: { total: 128450, referringDomains: 2350 },
    authorityScore: 47,
    trustFlow: { spamScore: 12 },
  },
});

const authorityScoreSafe = computed(
  () => localmetrics?.domainInfo?.authorityScore ?? 0
);




const scores = computed(() => {
  const c = gmbDaily.counts;
  return [
    { label: "Total Impressions", value: sumImpressions(c) },
    { label: "Total Call Clicks", value: c.CALL_CLICKS || 0 },
    { label: "Total Clicks", value: c.WEBSITE_CLICKS || 0 },
    { label: "Direction Request", value: c.BUSINESS_DIRECTION_REQUESTS || 0 },
    { label: "Total Reviews", value: gmbStats.total_reviews || 0 },
    { label: "Total Posts", value: gmbStats.total_posts || 0 },
  ];
});


const traffic = reactive({ organicMonthly: 45200, changePct: 12.4 });

const audit = reactive({ totalPages: 420, totalIndexed: 310, notStandard: 1 });

const crux = reactive({
  lastUpdated: "Aug 21, 2025 · 6:05 AM",
  failed: true,
  cls: "0.27 (Bad)",
  fcp: "3296 ms (Slow)",
  lcp: "5001 ms (Slow)",
});


const graphStats = ref([
  { label: "Issues Fixed", value: 26, total: 40, color: "#6739D6" },
  { label: "Optimization Score", value: 78, total: 100, color: "#7842B6" },
  { label: "Flawless Pages", value: 42, total: 60, color: "#10A760" },
]);


/* ✅ Fix WebsiteGraph safe shape */

/* ✅ Missing states (these were causing undefined errors) */
const location = reactive({
  street: "",
  city: "",
  state: "",
  zip: "",
  country: "",
});

const businessHours = reactive({
  Monday: "Closed",
  Tuesday: "Closed",
  Wednesday: "Closed",
  Thursday: "Closed",
  Friday: "Closed",
  Saturday: "Closed",
  Sunday: "Closed",
});

const serviceArea = reactive({
  type: "",
  locations: [],
});

/* keyword table */
const rankings = [
  {
    keyword: "Amara Moving & Delivery Company Iowa",
    google: "-",
    googleMobile: "7",
    googleLocalFinder: "7",
    bing: "-",
  },
  {
    keyword: "Porter Moving Company",
    google: "-",
    googleMobile: "-",
    googleLocalFinder: "-",
    bing: "7",
  },
  {
    keyword: "Amara Moving & Delivery Company Iowa",
    google: "-",
    googleMobile: "-",
    googleLocalFinder: "9",
    bing: "-",
  },
  {
    keyword: "Porter Moving Company",
    google: "-",
    googleMobile: "-",
    googleLocalFinder: "-",
    bing: "-",
  },
  {
    keyword: "Amara Moving & Delivery Company Iowa",
    google: "-",
    googleMobile: "6",
    googleLocalFinder: "12",
    bing: "5",
  },
  {
    keyword: "Porter Moving Company",
    google: "-",
    googleMobile: "-",
    googleLocalFinder: "-",
    bing: "-",
  },
];

const competitors = [
  {
    rank: "7",
    name: "Amara Moving & Delivery Company Iowa",
    verified: "Not Verified",
    photos: "14",
    reviews: "27",
    rating: "★★★★★ 4.9",
    category: "Moving Company",
  },
  {
    rank: "2",
    name: "Porter Moving Company",
    verified: "Verified",
    photos: "677",
    reviews: "1300",
    rating: "★★★★☆ 4.4",
    category: "Moving Company",
  },
  {
    rank: "7",
    name: "Amara Moving & Delivery Company Iowa",
    verified: "Not Verified",
    photos: "14",
    reviews: "27",
    rating: "★★★★★ 4.9",
    category: "Moving Company",
  },
  {
    rank: "2",
    name: "Porter Moving Company",
    verified: "Verified",
    photos: "677",
    reviews: "1300",
    rating: "★★★★☆ 4.4",
    category: "Moving Company",
  },
  {
    rank: "7",
    name: "Amara Moving & Delivery Company Iowa",
    verified: "Not Verified",
    photos: "14",
    reviews: "27",
    rating: "★★★★★ 4.9",
    category: "Moving Company",
  },
  {
    rank: "2",
    name: "Porter Moving Company",
    verified: "Verified",
    photos: "677",
    reviews: "1300",
    rating: "★★★★☆ 4.4",
    category: "Moving Company",
  },
];
const data = ref([
  {
    keyword: "Lincoln's Construction",
    rank: 100,
    color: "red",
    date: "Sep 30, 2025",
    status: "Finished",
    statusColor: "green",
  },
  {
    keyword: "Lincoln's Construction",
    rank: 2,
    color: "green",
    date: "Sep 30, 2025",
    status: "Finished",
    statusColor: "green",
  },
  {
    keyword: "Lincoln's Construction",
    rank: 100,
    color: "orange",
    date: "Sep 30, 2025",
    status: "Running",
    statusColor: "blue",
  },
  {
    keyword: "Lincoln's Construction",
    rank: 100,
    color: "green",
    date: "Sep 30, 2025",
    status: "Running",
    statusColor: "blue",
  },
  {
    keyword: "Lincoln's Construction",
    rank: 100,
    color: "green",
    date: "Sep 30, 2025",
    status: "Running",
    statusColor: "blue",
  },
]);

/* ✅ Charts (so HistoricalTrendChart never receives undefined) */
const chartData1 = ref({
  labels: ["Feb 23","May 23","Aug 23","Nov 23","Feb 24","May 24","Aug 24","Nov 24","Feb 25","May 25","Aug 25"],
  datasets: [
    {
      label: "BUSINESS IMPRESSION DESKTOP SEARCH",
      data: [950,1050,1100,1000,850,750,800,950,1150,1200,1050],
      borderColor: "#ec4899",
      backgroundColor: "#ec4899",
      visible: true,
    },
    {
      label: "WEBSITE CLICKS",
      data: [300,350,400,400,400,400,450,500,500,500,500],
      borderColor: "#3b82f6",
      backgroundColor: "#3b82f6",
      visible: true,
    },
  ],
});

const chartData2 = ref({
  labels: ["Feb 23","May 23","Aug 23","Nov 23","Feb 24","May 24","Aug 24","Nov 24","Feb 25","May 25","Aug 25"],
  datasets: [
    {
      label: "CALL CLICKS",
      data: [950,1050,1100,950,800,750,800,950,1150,1200,1050],
      borderColor: "#ec4899",
      backgroundColor: "#ec4899",
      visible: true,
    },
    {
      label: "DIRECTION REQUEST",
      data: [600,600,600,600,500,500,550,550,600,600,600],
      borderColor: "#a855f7",
      backgroundColor: "#a855f7",
      visible: true,
    },
  ],
});

/* ======================
   COMPUTEDS
====================== */
const spamScoreVal = computed(() => {
  const val = Number(siteMatricsStore.getSpamScore);
  if (val === -1 || Number.isNaN(val)) return 0;
  return val;
});

const backlinksTotal = computed(() => Number(siteMatricsStore.getBacklinkScore || 0));
const refDomainsTotal = computed(() => Number(siteMatricsStore.getRefDomain || 0));

const safeStats = computed(() => {
  const s = analyticsStore?.stats;
  return {
    total_clicks: s?.total_clicks ?? 0,
    total_impressions: s?.total_impressions ?? 0,
    avg_position: s?.avg_position ?? 0,
    ctr: s?.ctr ?? 0,
    data: Array.isArray(s?.data) ? s.data : [],
  };
});

const siteHealthPercentage = computed(() => {
  return auditStore?.recentSiteHealth ? (auditStore.recentSiteHealth / 1000) * 100 : 0;
});

const totalPagesSafe = computed(() => Number(auditStore?.totalPages || 0));
const indexedPages = computed(() => Number(auditStore?.indexPagesCount || 0));
const nonIndexedPages = computed(() => Math.max(0, totalPagesSafe.value - indexedPages.value));

const indexabilitySlices = computed(() => ([
  { label: "Indexed", value: indexedPages.value, color: "#3ba9ff" },
  { label: "Non-indexed", value: nonIndexedPages.value, color: "#2b52d0" },
]));

const indexabilityGradient = computed(() => {
  const slices = indexabilitySlices.value;
  const display = slices.map((s) => ({ ...s, w: 1 }));
  const total = display.reduce((sum, s) => sum + s.w, 0) || 1;

  let cur = 0;
  const stops = display.map((s) => {
    const start = (cur / total) * 100;
    cur += s.w;
    const end = (cur / total) * 100;
    return `${s.color} ${start}% ${end}%`;
  });

  return `conic-gradient(from -90deg, ${stops.join(", ")})`;
});

const dummyAnalytics = ref({
  stats: [
    { label: "Issues Fixed", value: 26, total: 40, color: "#6739D6" },
    { label: "Optimization Score", value: 78, total: 100, color: "#7842B6" },
    { label: "Flawless Pages", value: 42, total: 60, color: "#7842B6" },
    { label: "Issues Fixed", value: 26, total: 40, color: "#10A760" },
  ],
});

const cruxMetrics = computed(() => ([
  {
    key: "cls",
    label: "Cumulative Layout Shift",
    sub: "CLS",
    value: crux.cls,
    status: getCruxStatus(crux.cls),
  },
  {
    key: "fcp",
    label: "First Contentful Paint",
    sub: "FCP",
    value: crux.fcp,
    status: getCruxStatus(crux.fcp),
  },
  {
    key: "lcp",
    label: "Largest Contentful Paint",
    sub: "LCP",
    value: crux.lcp,
    status: getCruxStatus(crux.lcp),
  },
]));

/* ======================
   HELPERS
====================== */

const formatNumbering = (n) => Number(n ?? 0).toLocaleString();
function getSpamColor(v) {
  const val = Number(v || 0);
  return val <= 10 ? "#22c55e" : val <= 30 ? "#f59e0b" : "#ef4444";
}

function getAuthorityColor(v) {
  return v >= 70 ? "#22c55e" : v >= 40 ? "#f59e0b" : "#ef4444";
}

function getCruxStatus(str) {
  if (!str) return "Unknown";
  const match = /\(([^)]+)\)/.exec(str);
  return match ? match[1] : "Unknown";
}

function getCruxBadgeClass(status) {
  const s = (status || "").toLowerCase();
  if (s.includes("fast") || s.includes("good") || s.includes("pass"))
    return "bg-emerald-900/70 text-emerald-200";
  if (s.includes("slow") || s.includes("bad") || s.includes("fail"))
    return "bg-[#3a1f2d] text-red-200";
  return "bg-[#2f3245] text-gray-200";
}

function getCruxBarWidth(key) {
  const raw = crux?.[key];
  const val = parseFloat(raw) || 0;

  if (key === "cls") return `${Math.min(100, Math.max(5, val * 100))}%`;

  const capped = Math.min(6000, Math.max(0, val));
  return `${Math.max(5, Math.min(100, ((6000 - capped) / 6000) * 100))}%`;
}

/* ✅ Badge helpers used in Keyword table (you were calling them but not defined) */
function getRankBadgeColor(color) {
  // expected color: 'green' | 'yellow' | 'red' | 'blue' etc.
  switch ((color || "").toLowerCase()) {
    case "green":
      return "bg-emerald-900/40 text-emerald-200";
    case "yellow":
      return "bg-amber-900/40 text-amber-200";
    case "red":
      return "bg-red-900/40 text-red-200";
    default:
      return "bg-[#2f3245] text-gray-200";
  }
}
function getRankDotColor(color) {
  switch ((color || "").toLowerCase()) {
    case "green":
      return "bg-emerald-400";
    case "yellow":
      return "bg-amber-400";
    case "red":
      return "bg-red-400";
    default:
      return "bg-gray-400";
  }
}

function getStatusBadgeColor(color) {
  switch ((color || "").toLowerCase()) {
    case "green":
      return "bg-emerald-900/40 text-emerald-200";
    case "yellow":
      return "bg-amber-900/40 text-amber-200";
    case "red":
      return "bg-red-900/40 text-red-200";
    default:
      return "bg-[#2f3245] text-gray-200";
  }
}
function getStatusDotColor(color) {
  return getRankDotColor(color);
}

/* ======================
   ACTIONS
====================== */
function setOverviewPayload(payload) {
  overviewPayload.value = payload;
}

async function openGenerateReport() {
  if (isGeneratingReport.value) return;
  isGeneratingReport.value = true;
  try {
    const token = localStorage.getItem("token");

    const res = await axios.post("/api/generate-report-builder", overviewPayload.value, {
      headers: { Authorization: `Bearer ${token}`, Accept: "application/json" },
      responseType: "blob",
    });

    const blob = new Blob([res.data], { type: "application/pdf" });
    const url = window.URL.createObjectURL(blob);
    window.open(url, "_blank");
    setTimeout(() => window.URL.revokeObjectURL(url), 5000);
  } catch (e) {
    console.error("Generate failed:", e);
    alert("Generate report failed ❌");
  } finally {
    isGeneratingReport.value = false;
  }
}

function openViewReports() {
  router.push("/dashboard/report-builder/full-report");
}

function setScore(label, value) {
  const row = scores.value.find((x) => x.label === label);
  if (row) row.value = value;
}

async function loadGmbDashboardStats() {
  try {
    const appToken = getAuthToken();
    const accountId = "100581687097755678559";
    const locationId = "13272349399166167903";

    const { data: res } = await axios.get(
      `/api/google/accounts/${accountId}/locations/${locationId}/stats`,
      {
        headers: { Authorization: `Bearer ${appToken}`, Accept: "application/json" },
      }
    );

    const d = res?.data ?? {};

    gmbStats.total_reviews = Number(d.total_reviews ?? 0);
    gmbStats.total_posts   = Number(d.total_posts ?? 0);

    // ✅ Update cards
    setScore("Total Reviews", gmbStats.total_reviews);
    setScore("Total Posts", gmbStats.total_posts);

  } catch (err) {
    console.error("Failed to load GMB dashboard stats:", err);
  }
}

/* ======================
   MOUNT
====================== */
onMounted(async () => {
  loadingAnalytics.value = true;

  try {
    await analyticsStore.loadAnalytics(authStore.user?.project_id, authStore.user?.project_url);
  } catch (e) {
    console.error("Failed to load analytics:", e);
  } finally {
    loadingAnalytics.value = false;
  }
  
  await loadGbpAccessToken();
  await loadGmbDashboardStats(); // ✅ call your reviews/posts stats API here

// ✅ daily metrics call (Postman wali)
  await loadGmbDailyMetrics({
    locationId: "13272349399166167903",
    startDate: "2025-09-01",
    endDate: "2025-12-29",
  });


  try {
    const { data: res } = await axios.get("/api/seo/reports/list");
    reports.value = (res?.data || []).map((report) => ({
      ...report,
      name: report.name || "Name Example",
      location: report.location || "United States",
      dateRange: report.dateRange || "Sept - Aug 2025",
    }));
  } catch (err) {
    console.error("Failed to load reports:", err);
  }

  // ✅ You can load your other API data here (location, hours, rankings, etc.)
  // If your backend is returning 500, keep defaults so UI won't crash.
});
</script>

<style scoped>
.card {
  text-align: center;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}
</style>


