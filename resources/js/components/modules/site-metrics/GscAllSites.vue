<template>
  <OverlappingContentWrapper>
    <template #header>
      <div class="sm:-pt-12 sm:-mx-1 md:-mt-8 md:-mx-10 lg:-mt-12 lg:-mx-8 flex flex-col gap-6">
        <!-- Top Quota Bar -->
        <div class="w-full flex items-center gap-4 text-xs text-gray-200">
          <div class="flex gap-2 items-center">
            <span>Location quota:</span>
            <CircularProgress :score="locationProgress" :size="10" :stroke-width="1.5" />
            <span class="font-semibold text-white">{{ gscSitesList.locationQuota.used }} of {{
              gscSitesList.locationQuota.total }}</span>
          </div>
          <div class="flex gap-2 items-center">
            <div>Active Sites:</div>
            <CircularProgress :score="siteProgress" :size="10" :stroke-width="1.5" score-color="#008000"
              background-color="#eee" />
            <span class="font-semibold text-white">{{ activeSites.length }} of {{ gscSitesList.sites.length }}</span>
          </div>
        </div>
        <!-- Header -->
        <div>
          <h1 class="text-2xl font-semibold text-white">{{ gscSitesList.title }}</h1>
          <p class="text-gray-400 mt-2">{{ gscSitesList.description }}</p>
          <div class="flex gap-4 mt-6 flex-wrap">
            <button v-for="action in gscSitesList.actions" @click="Listactions[action.action]"
              class="px-5 py-2 rounded border border-gray-600 text-white bg-transparent hover:bg-gray-700 transition flex items-center gap-2  whitespace-nowrap">
              <span v-html="action.icon"></span> {{ action.label }}
            </button>
          </div>
        </div>
      </div>
    </template>
    <template #content>
      <div>
        <!-- Loading Message -->
        <div v-if="isExchangingToken" class="bg-blue-50 border border-blue-200 rounded-lg p-4 mt-28 mb-4">
          <div class="flex items-center gap-3">
            <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-blue-600"></div>
            <span class="text-blue-800">Exchanging authorization code for access tokens...</span>
          </div>
        </div>

        <!-- Loading Sites Message -->
        <div v-if="isLoadingSites" class="bg-green-50 border border-green-200 rounded-lg p-4 mt-28 mb-4">
          <div class="flex items-center gap-3">
            <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-green-600"></div>
            <span class="text-green-800">Loading GSC sites...</span>
          </div>
        </div>

        <!-- Filters Bar -->
        <div class="bg-white px-4 py-3 flex items-center gap-2 rounded-lg mt-28 shadow-sm flex-wrap">
          <input type="text" placeholder="Search..."
            class="px-3 py-2 border border-gray-200 rounded-md text-sm w-40 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors flex-shrink-0" />
          <select
            class="px-2 py-2 border border-gray-200 rounded-md text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors appearance-none cursor-pointer w-24 min-w-[140px] flex-shrink-0">
            <option>Last 1 year</option>
            <option>Last 6 months</option>
            <option>Last 3 months</option>
            <option>Last month</option>
          </select>

          <!-- Custom Worldwide Dropdown -->
          <div class="relative flex-shrink-0">
            <button @click="isWorldwideOpen = !isWorldwideOpen"
              class="px-3 py-2 border border-gray-200 rounded-md text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors cursor-pointer w-32 flex items-center justify-between"
              :class="isWorldwideOpen ? 'border-blue-500 ring-2 ring-blue-500' : 'hover:border-gray-300'">
              <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-gray-900">Worldwide</span>
              </div>
              <svg class="w-4 h-4 text-gray-400 transition-transform" :class="isWorldwideOpen ? 'rotate-180' : ''"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 9l6 6 6-6" />
              </svg>
            </button>

            <!-- Dropdown Menu -->
            <div v-if="isWorldwideOpen"
              class="absolute top-full left-0 mt-1 w-80 bg-white rounded-lg shadow-lg border border-gray-200 z-50">
              <!-- Header -->
              <div class="px-4 py-3 border-b border-gray-100">
                <div class="flex items-center justify-between">
                  <h3 class="text-sm font-medium text-gray-900">Active Locations Filter</h3>
                  <button class="text-gray-400 hover:text-gray-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                  </button>
                </div>
              </div>

              <!-- Search Input -->
              <div class="px-4 py-3 border-b border-gray-100">
                <div class="relative">
                  <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                  </svg>
                  <input type="text" placeholder="Search..."
                    class="w-full pl-10 pr-4 py-2 border border-blue-200 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    v-model="worldwideSearch" />
                </div>
              </div>

              <!-- Top Locations Section -->
              <div class="px-4 py-3 border-b border-gray-100">
                <div class="flex items-center justify-between mb-2">
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                    <span class="text-sm font-medium text-gray-900">Top Locations</span>
                  </div>
                  <button class="text-gray-400 hover:text-gray-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                  </button>
                </div>

                <!-- Worldwide Option (Selected) -->
                <div class="flex items-center justify-between p-2 rounded-md bg-purple-50 border border-purple-200">
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-sm text-gray-900">Worldwide</span>
                  </div>
                  <button class="text-gray-400 hover:text-gray-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                  </button>
                </div>
              </div>

              <!-- Other Options -->
              <div class="px-4 py-2">
                <div class="space-y-1">
                  <div class="flex items-center justify-between p-2 rounded-md hover:bg-gray-50 cursor-pointer">
                    <div class="flex items-center gap-2">
                      <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 21v-4a4 4 0 014-4h6a4 4 0 014 4v4" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                      </svg>
                      <span class="text-sm text-gray-900">United States</span>
                    </div>
                  </div>
                  <div class="flex items-center justify-between p-2 rounded-md hover:bg-gray-50 cursor-pointer">
                    <div class="flex items-center gap-2">
                      <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 21v-4a4 4 0 014-4h6a4 4 0 014 4v4" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                      </svg>
                      <span class="text-sm text-gray-900">United Kingdom</span>
                    </div>
                  </div>
                  <div class="flex items-center justify-between p-2 rounded-md hover:bg-gray-50 cursor-pointer">
                    <div class="flex items-center gap-2">
                      <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 21v-4a4 4 0 014-4h6a4 4 0 014 4v4" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                      </svg>
                      <span class="text-sm text-gray-900">Canada</span>
                    </div>
                  </div>
                  <div class="flex items-center justify-between p-2 rounded-md hover:bg-gray-50 cursor-pointer">
                    <div class="flex items-center gap-2">
                      <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 21v-4a4 4 0 014-4h6a4 4 0 014 4v4" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                      </svg>
                      <span class="text-sm text-gray-900">Australia</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <select
            class="px-2 py-2 border border-gray-200 rounded-md text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors appearance-none cursor-pointer w-24 min-w-[140px] flex-shrink-0">
            <option>Total traffic</option>
            <option>Organic traffic</option>
            <option>Paid traffic</option>
            <option>Direct traffic</option>
          </select>
          <select
            class="px-2 py-2 border border-gray-200 rounded-md text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors appearance-none cursor-pointer w-20 min-w-[140px] flex-shrink-0">
            <option>Recency</option>
            <option>Most recent</option>
            <option>Oldest first</option>
            <option>Alphabetical</option>
          </select>
          <select
            class="px-2 py-2 border border-gray-200 rounded-md text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors appearance-none cursor-pointer w-20 min-w-[140px] flex-shrink-0">
            <option>Keywords</option>
            <option>High volume</option>
            <option>Low volume</option>
            <option>Top performers</option>
          </select>
          <select
            class="px-2 py-2 border border-gray-200 rounded-md text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors appearance-none cursor-pointer w-24 min-w-[140px] flex-shrink-0">
            <option>Avg. Position</option>
            <option>Top 3</option>
            <option>Top 10</option>
            <option>Top 20</option>
          </select>
          <select
            class="px-2 py-2 border border-gray-200 rounded-md text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors appearance-none cursor-pointer w-20 min-w-[140px] flex-shrink-0">
            <option>Impressions</option>
            <option>High impressions</option>
            <option>Low impressions</option>
            <option>Growing</option>
          </select>
        </div>
        <!-- Sites List -->
        <div class="flex-1 px-8 py-6">
          <div class="flex justify-between py-2">
            <div class="text-xs text-gray-600 font-medium mb-2">Active sites: {{ activeSites.length }}</div>
            <button @click="isActiveSiteOpen = !isActiveSiteOpen"
              :class="[isActiveSiteOpen ? 'rotate-0' : 'rotate-180']">
              <svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none'
                stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'
                class='ant-collapse-arrow' style='cursor: pointer;'>
                <polyline points='18 15 12 9 6 15'></polyline>
              </svg>
            </button>
          </div>
          <div :class="['flex flex-col overflow-hidden', isActiveSiteOpen ? 'flex' : 'hidden']">
            <div v-for="site in activeSites" class="bg-white rounded-xl flex flex-col items-start shadow-sm mb-4">
              <button
                class="flex items-center rounded-t-xl p-2 w-full group hover:bg-blue-100  justify-between flex-wrap"
                @click="router.push('/dashboard/site-metrics/gsc/overview')">
                <div class="flex items-center gap-3">
                  <img :src="site.img" class="w-7 rounded" />
                  <div class="flex flex-col">
                    <div class="font-semibold text-gray-900 text-sm">{{ site.name }}</div>
                    <a :href="site.url" class="sm:text-[0.65rem] lg:text-xs">{{ site.url }}</a>
                  </div>
                  <button v-if="site.connectGA4"
                    class="bg-[#f1aa3e]/15 text-xs px-2 py-1 rounded font-medium self-end flex gap-1 items-center border-1 border-orange-100 group-hover:border-orange-200">
                    <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 16 16' fill='none'>
                      <g clip-path='url(#clip0_35891_970)'>
                        <path
                          d='M10.834 2.41663V13.4166C10.834 14.6475 11.6832 15.3333 12.584 15.3333C13.4173 15.3333 14.334 14.75 14.334 13.4166V2.49996C14.334 1.37163 13.5007 0.666626 12.584 0.666626C11.6673 0.666626 10.834 1.44413 10.834 2.41663Z'
                          fill='#F9AB00' />
                        <path
                          d='M6.25 8V13.4167C6.25 14.6475 7.09917 15.3333 8 15.3333C8.83333 15.3333 9.75 14.75 9.75 13.4167V8.08333C8.75 6.955 8.91667 6.25 8 6.25C7.08333 6.25 6.25 7.0275 6.25 8Z'
                          fill='#E37400' />
                        <path
                          d='M3.41699 15.3333C4.38349 15.3333 5.16699 14.5498 5.16699 13.5833C5.16699 12.6168 4.38349 11.8333 3.41699 11.8333C2.45049 11.8333 1.66699 12.6168 1.66699 13.5833C1.66699 14.5498 2.45049 15.3333 3.41699 15.3333Z'
                          fill='#E37400' />
                      </g>
                      <defs>
                        <clipPath id='clip0_35891_970'>
                          <rect width='16' height='16' fill='white' />
                        </clipPath>
                      </defs>
                    </svg>
                    <span>Connect Google Analytics 4</span>
                  </button>
                </div>
                <div>
                  <button v-if="site.projectOverview"
                    class="bg-gray-100 text-xs px-4 py-1 rounded group-hover:text-blue-500 group-hover:bg-transparent">Project
                    overview</button>
                </div>
              </button>
              <div class="w-full grid md:grid-cols-3 lg:grid-cols-5 gap-6 bg-gray-50">
                <div class="flex flex-col items-center p-4 gap-1 hover:bg-blue-100">
                  <div class="text-xs text-gray-600 font-medium">Total keywords</div>
                  <div class="font-bold text-lg text-gray-900">{{ site.metrics.totalKeywords || "-" }}</div>
                  <div class="w-16 h-8">
                    <ChartRenderer type="line" :data="getChartData('totalKeywords', site.metrics.totalKeywords)"
                      :options="getChartOptions()" :height="32" />
                  </div>
                </div>
                <div class="flex flex-col items-center p-4 gap-1 hover:bg-blue-100">
                  <div class="flex items-center gap-1">
                    <div class="bg-yellow-500 rounded-full w-1.5 h-1.5"></div>
                    <div class="text-xs text-gray-600 font-medium">Avg. Position</div>
                  </div>
                  <div class="font-bold text-lg text-gray-900">{{ site.metrics.avgPosition || "-" }}</div>
                  <div class="w-16 h-8">
                    <ChartRenderer type="line" :data="getChartData('avgPosition', site.metrics.avgPosition)"
                      :options="getChartOptions()" :height="32" />
                  </div>
                </div>
                <div class="flex flex-col items-center p-4 gap-1 hover:bg-blue-100">
                  <div class="flex items-center gap-1">
                    <div class="bg-orange-500 rounded-full w-1.5 h-1.5"></div>
                    <div class="text-xs text-gray-600 font-medium">Impressions</div>
                  </div>
                  <div class="font-bold text-lg text-gray-900">{{ site.metrics.impressions || "-" }}</div>
                  <div class="w-16 h-8">
                    <ChartRenderer type="line" :data="getChartData('impressions', site.metrics.impressions)"
                      :options="getChartOptions()" :height="32" />
                  </div>
                </div>
                <div class="flex flex-col items-center p-4 gap-1 hover:bg-blue-100">
                  <div class="flex items-center gap-1">
                    <div class="bg-green-500 rounded-full w-1.5 h-1.5"></div>
                    <div class="text-xs text-gray-600 font-medium">Organic Traffic</div>
                  </div>
                  <div class="font-bold text-lg text-gray-900">{{ site.metrics.organicTraffic || "-" }}</div>
                  <div class="w-16 h-8">
                    <ChartRenderer type="line" :data="getChartData('organicTraffic', site.metrics.organicTraffic)"
                      :options="getChartOptions()" :height="32" />
                  </div>
                </div>
                <div class="text-xs text-gray-600 font-medium p-4 gap-1">Active Locations</div>
              </div>
            </div>
          </div>
        </div>

        <div class="flex-1 px-8 py-6">
          <div class="flex justify-between py-2">
            <div class="text-xs text-gray-600 font-medium mb-2">Show Inactive sites</div>
            <button @click="isNotActiveSiteOpen = !isNotActiveSiteOpen"
              :class="[isNotActiveSiteOpen ? 'rotate-0' : 'rotate-180']">
              <svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none'
                stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'
                class='ant-collapse-arrow' style='cursor: pointer;'>
                <polyline points='18 15 12 9 6 15'></polyline>
              </svg>
            </button>
          </div>
          <div :class="['flex flex-col overflow-hidden', isNotActiveSiteOpen ? 'flex' : 'hidden']">
            <div v-for="site in notActiveSites" class="bg-white rounded-xl flex flex-col items-start shadow-sm mb-4">
              <button
                class="flex items-center rounded-t-xl p-2 w-full group hover:bg-blue-100  justify-between flex-wrap"
                @click="router.push('/dashboard/site-metrics/gsc/overview')">
                <div class="flex items-center gap-3">
                  <img :src="site.img" class="w-7 rounded" />
                  <div class="flex flex-col">
                    <div class="font-semibold text-gray-900 text-sm">{{ site.name }}</div>
                    <a :href="site.url" class="sm:text-[0.65rem] lg:text-xs">{{ site.url }}</a>
                  </div>
                  <button v-if="site.connectGA4"
                    class="bg-[#f1aa3e]/15 text-xs px-2 py-1 rounded font-medium self-end flex gap-1 items-center border-1 border-orange-100 group-hover:border-orange-200">
                    <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 16 16' fill='none'>
                      <g clip-path='url(#clip0_35891_970)'>
                        <path
                          d='M10.834 2.41663V13.4166C10.834 14.6475 11.6832 15.3333 12.584 15.3333C13.4173 15.3333 14.334 14.75 14.334 13.4166V2.49996C14.334 1.37163 13.5007 0.666626 12.584 0.666626C11.6673 0.666626 10.834 1.44413 10.834 2.41663Z'
                          fill='#F9AB00' />
                        <path
                          d='M6.25 8V13.4167C6.25 14.6475 7.09917 15.3333 8 15.3333C8.83333 15.3333 9.75 14.75 9.75 13.4167V8.08333C8.75 6.955 8.91667 6.25 8 6.25C7.08333 6.25 6.25 7.0275 6.25 8Z'
                          fill='#E37400' />
                        <path
                          d='M3.41699 15.3333C4.38349 15.3333 5.16699 14.5498 5.16699 13.5833C5.16699 12.6168 4.38349 11.8333 3.41699 11.8333C2.45049 11.8333 1.66699 12.6168 1.66699 13.5833C1.66699 14.5498 2.45049 15.3333 3.41699 15.3333Z'
                          fill='#E37400' />
                      </g>
                      <defs>
                        <clipPath id='clip0_35891_970'>
                          <rect width='16' height='16' fill='white' />
                        </clipPath>
                      </defs>
                    </svg>
                    <span>Connect Google Analytics 4</span>
                  </button>
                </div>
                <div>
                  <button v-if="site.projectOverview"
                    class="bg-gray-100 text-xs px-4 py-1 rounded group-hover:text-blue-500 group-hover:bg-transparent">Project
                    overview</button>
                </div>
              </button>
              <div class="w-full grid md:grid-cols-3 lg:grid-cols-5 gap-6 bg-gray-50">
                <div class="flex flex-col items-center p-4 gap-1 hover:bg-blue-100">
                  <div class="text-xs text-gray-600 font-medium">Total keywords</div>
                  <div class="font-bold text-lg text-gray-900">{{ site.metrics.totalKeywords || "-" }}</div>
                  <div class="w-16 h-8">
                    <ChartRenderer type="line" :data="getChartData('totalKeywords', site.metrics.totalKeywords)"
                      :options="getChartOptions()" :height="32" />
                  </div>
                </div>
                <div class="flex flex-col items-center p-4 gap-1 hover:bg-blue-100">
                  <div class="flex items-center gap-1">
                    <div class="bg-yellow-500 rounded-full w-1.5 h-1.5"></div>
                    <div class="text-xs text-gray-600 font-medium">Avg. Position</div>
                  </div>
                  <div class="font-bold text-lg text-gray-900">{{ site.metrics.avgPosition || "-" }}</div>
                  <div class="w-16 h-8">
                    <ChartRenderer type="line" :data="getChartData('avgPosition', site.metrics.avgPosition)"
                      :options="getChartOptions()" :height="32" />
                  </div>
                </div>
                <div class="flex flex-col items-center p-4 gap-1 hover:bg-blue-100">
                  <div class="flex items-center gap-1">
                    <div class="bg-orange-500 rounded-full w-1.5 h-1.5"></div>
                    <div class="text-xs text-gray-600 font-medium">Impressions</div>
                  </div>
                  <div class="font-bold text-lg text-gray-900">{{ site.metrics.impressions || "-" }}</div>
                  <div class="w-16 h-8">
                    <ChartRenderer type="line" :data="getChartData('impressions', site.metrics.impressions)"
                      :options="getChartOptions()" :height="32" />
                  </div>
                </div>
                <div class="flex flex-col items-center p-4 gap-1 hover:bg-blue-100">
                  <div class="flex items-center gap-1">
                    <div class="bg-green-500 rounded-full w-1.5 h-1.5"></div>
                    <div class="text-xs text-gray-600 font-medium">Organic Traffic</div>
                  </div>
                  <div class="font-bold text-lg text-gray-900">{{ site.metrics.organicTraffic || "-" }}</div>
                  <div class="w-16 h-8">
                    <ChartRenderer type="line" :data="getChartData('organicTraffic', site.metrics.organicTraffic)"
                      :options="getChartOptions()" :height="32" />
                  </div>
                </div>
                <div class="text-xs text-gray-600 font-medium p-4 gap-1">Active Locations</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </template>
  </OverlappingContentWrapper>
  <ManageSitesModal :isOpen="isManageSitesModalOpen" @close="isManageSitesModalOpen = false" />
</template>

<script setup>
import { ref, computed, onMounted, reactive } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'
import OverlappingContentWrapper from '@/components/common/OverlappingContentWrapper.vue'
import CircularProgress from '@/components/svg/CircularProgress.vue'
import ChartRenderer from '@/components/common/ChartRenderer.vue'
import ManageSitesModal from './ManageSitesModal.vue'
import { useNotificationStore } from '../../../store/notification'

const router = useRouter()

// Updated reactive variables - replaced metrics loading with sites loading
const isExchangingToken = ref(false)
const isLoadingSites = ref(false)
const tokenExchangeSuccess = ref(false)
const tokenExchangeError = ref('')
const sitesData = ref(null)
const sitesError = ref('')
const notificationStore = useNotificationStore()

// New function to load GSC sites
const loadGSCSites = async () => {
  try {
    isLoadingSites.value = true
    sitesError.value = ''

    const token = localStorage.getItem('token')

    console.log('📊 Loading GSC sites...')

    const response = await axios.get('/api/gsc/sites', {
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json'
      }
    })

    if (response.data.success) {
      sitesData.value = response.data.data
      notificationStore.success('GSC sites loaded successfully')
      updateSitesListWithRealData(response.data.data)
    } else {
      throw new Error(response.data.message || 'Failed to load GSC sites')
    }

  } catch (error) {
    console.error('❌ Error loading GSC sites:', error)
    sitesError.value = error.response?.data?.message || error.message || 'Failed to load GSC sites'
    notificationStore.error(sitesError.value)

    setTimeout(() => {
      sitesError.value = ''
    }, 10000)
  } finally {
    isLoadingSites.value = false
  }
}

// Function to update sites list with real data from API
const updateSitesListWithRealData = (data) => {
  if (data && Array.isArray(data.sites)) {
    // Clear existing sites and replace with API data
    gscSitesList.sites = data.sites.map(site => ({
      name: site.siteUrl.replace(/https?:\/\//, '').replace(/\/$/, ''), // Clean URL for display name
      url: site.siteUrl,
      img: `https://www.google.com/s2/favicons?domain=${site.siteUrl.replace(/https?:\/\//, '')}`,
      connectGA4: true,
      metrics: {
        totalKeywords: site.metrics?.totalKeywords || "-",
        avgPosition: site.metrics?.avgPosition || "-",
        impressions: site.metrics?.impressions || "-",
        organicTraffic: site.metrics?.organicTraffic || "-",
        activeLocations: site.metrics?.activeLocations || 0,
      },
      chartData: {},
      projectOverview: false,
      status: "active", // You may want to determine this based on API data
    }))

    // Update location quota if provided
    if (data.locationQuota) {
      gscSitesList.locationQuota = data.locationQuota
    }
  }
}

const exchangeGSCToken = async (authCodeParam = null) => {
  try {
    isExchangingToken.value = true
    tokenExchangeError.value = ''

    const token = localStorage.getItem('token')
    const authCode = authCodeParam

    const response = await axios.post('/api/gsc/exchange-token', {
      code: authCode
    }, {
      headers: {
        Authorization: `Bearer ${token}`,
        'Content-Type': 'application/json',
        Accept: 'application/json'
      }
    })

    if (response.data.success && response.data.has_refresh_token) {
      notificationStore.success(response.data.message)
      tokenExchangeSuccess.value = true

      // Load GSC sites instead of metrics
      console.log('🔍 Loading GSC sites after successful token exchange')
      await loadGSCSites()

      setTimeout(() => {
        tokenExchangeSuccess.value = false
      }, 5000)
    } else {
      throw new Error(response.data.message || 'Token exchange failed or missing refresh token')
    }

  } catch (error) {
    console.error('❌ Error exchanging GSC token:', error)
    const errorMessage = error.response?.data?.message || error.message || 'Failed to exchange authorization code'
    tokenExchangeError.value = errorMessage
    notificationStore.error(errorMessage)

    setTimeout(() => {
      tokenExchangeError.value = ''
    }, 10000)
  } finally {
    isExchangingToken.value = false
  }
}

onMounted(async () => {
  const urlParams = new URLSearchParams(window.location.search)
  const code = urlParams.get('code')
  const error = urlParams.get('error')

  if (error) {
    console.log('❌ Authorization error:', error)
    tokenExchangeError.value = `Authorization failed: ${error}`
    return
  }

  if (code) {
    await exchangeGSCToken(code)

    if (tokenExchangeSuccess.value) {
      const url = new URL(window.location)
      url.searchParams.delete('code')
      window.history.replaceState({}, document.title, url.toString())
    }
  } else {
    console.log('🔍 No authorization code found in URL')
    // Optionally load sites on initial page load if token already exists
    // await loadGSCSites()
  }
})

const Listactions = {
  manageSites: () => {
    isManageSitesModalOpen.value = true
  },
  connectGSC: async () => {
    try {
      const token = localStorage.getItem('token')
      const { data } = await axios.get('/api/google/redirect', {
        headers: {
          Authorization: `Bearer ${token}`,
          Accept: 'application/json'
        }
      })
      const url = data?.url
      console.log('Redirecting to:', url)
      if (url) {
        window.location.href = url
      }
    } catch (error) {
      console.error('Error getting GSC redirect URL:', error)
    }
  },
  connectGA: () => {
    console.log('Connect GA clicked')
    // Implement GA connection logic here
  },
};

const isActiveSiteOpen = ref(true)
const isNotActiveSiteOpen = ref(false)
const isWorldwideOpen = ref(false)
const worldwideSearch = ref('')
const isManageSitesModalOpen = ref(false)
const locationProgress = computed(() => (gscSitesList.locationQuota.used / gscSitesList.locationQuota.total) * 100)
const siteProgress = computed(() => activeSites.value.length / gscSitesList.sites.length * 100)
const activeSites = computed(() => gscSitesList.sites.filter(site => site.status == 'active'))
const notActiveSites = computed(() => gscSitesList.sites.filter(site => site.status == 'not-active'))

const gscSitesList = reactive({
  title: "GSC Sites List",
  description: "See project overviews for all of your site properties in GSC Insights.",
  locationQuota: { used: 20, total: 100 },
  actions: [
    { label: "Manage Sites", action: "manageSites", icon: settingsSvg },
    { label: "Connect GSC Account", action: "connectGSC", icon: googleSvg },
    { label: "Connect GA Account", action: "connectGA", icon: googleSvg },
  ],
  filters: {
    search: "",
    timeRange: "Last 1 year",
    region: "Worldwide",
    metrics: [
      "Total traffic", "Recency", "Keywords", "Avg. Position", "Impressions"
    ],
  },
  sites: [
    {
      name: "Speedy Garage Services",
      url: "https://speedygarageservices.com",
      img: "https://www.google.com/s2/favicons?domain=speedygarageservices.com",
      connectGA4: true,
      metrics: {
        totalKeywords: 1,
        avgPosition: 1,
        impressions: 0,
        organicTraffic: 0,
        activeLocations: 0,
      },
      chartData: {
        // Add chart/graph data arrays here if needed
      },
      projectOverview: false,
      status: "active",
    },
    {
      name: "Toppagerankers",
      url: "https://www.toppagerankers.com/",
      img: "https://www.google.com/s2/favicons?domain=toppagerankers.com",
      connectGA4: true,
      metrics: {
        totalKeywords: 1,
        avgPosition: 1,
        impressions: "-",
        organicTraffic: "-",
        activeLocations: 0,
      },
      chartData: {
        // Add chart/graph data arrays here if needed
      },
      projectOverview: true,
      status: "not-active",
    }
  ],
  showInactiveSites: false
})

const settingsSvg = `
<svg viewBox='64 64 896 896' focusable='false' data-icon='setting' width='18' height='18' fill='currentColor' aria-hidden='true'>
  <path d='M924.8 625.7l-65.5-56c3.1-19 4.7-38.4 4.7-57.8s-1.6-38.8-4.7-57.8l65.5-56a32.03 32.03 0 009.3-35.2l-.9-2.6a443.74 443.74 0 00-79.7-137.9l-1.8-2.1a32.12 32.12 0 00-35.1-9.5l-81.3 28.9c-30-24.6-63.5-44-99.7-57.6l-15.7-85a32.05 32.05 0 00-25.8-25.7l-2.7-.5c-52.1-9.4-106.9-9.4-159 0l-2.7.5a32.05 32.05 0 00-25.8 25.7l-15.8 85.4a351.86 351.86 0 00-99 57.4l-81.9-29.1a32 32 0 00-35.1 9.5l-1.8 2.1a446.02 446.02 0 00-79.7 137.9l-.9 2.6c-4.5 12.5-.8 26.5 9.3 35.2l66.3 56.6c-3.1 18.8-4.6 38-4.6 57.1 0 19.2 1.5 38.4 4.6 57.1L99 625.5a32.03 32.03 0 00-9.3 35.2l.9 2.6c18.1 50.4 44.9 96.9 79.7 137.9l1.8 2.1a32.12 32.12 0 0035.1 9.5l81.9-29.1c29.8 24.5 63.1 43.9 99 57.4l15.8 85.4a32.05 32.05 0 0025.8 25.7l2.7.5a449.4 449.4 0 00159 0l2.7-.5a32.05 32.05 0 0025.8-25.7l15.7-85a350 350 0 0099.7-57.6l81.3 28.9a32 32 0 0035.1-9.5l1.8-2.1c34.8-41.1 61.6-87.5 79.7-137.9l.9-2.6c4.5-12.3.8-26.3-9.3-35zM788.3 465.9c2.5 15.1 3.8 30.6 3.8 46.1s-1.3 31-3.8 46.1l-6.6 40.1 74.7 63.9a370.03 370.03 0 01-42.6 73.6L721 702.8l-31.4 25.8c-23.9 19.6-50.5 35-79.3 45.8l-38.1 14.3-17.9 97a377.5 377.5 0 01-85 0l-17.9-97.2-37.8-14.5c-28.5-10.8-55-26.2-78.7-45.7l-31.4-25.9-93.4 33.2c-17-22.9-31.2-47.6-42.6-73.6l75.5-64.5-6.5-40c-2.4-14.9-3.7-30.3-3.7-45.5 0-15.3 1.2-30.6 3.7-45.5l6.5-40-75.5-64.5c11.3-26.1 25.6-50.7 42.6-73.6l93.4 33.2 31.4-25.9c23.7-19.5 50.2-34.9 78.7-45.7l37.9-14.3 17.9-97.2c28.1-3.2 56.8-3.2 85 0l17.9 97 38.1 14.3c28.7 10.8 55.4 26.2 79.3 45.8l31.4 25.8 92.8-32.9c17 22.9 31.2 47.6 42.6 73.6L781.8 426l6.5 39.9zM512 326c-97.2 0-176 78.8-176 176s78.8 176 176 176 176-78.8 176-176-78.8-176-176-176zm79.2 255.2A111.6 111.6 0 01512 614c-29.9 0-58-11.7-79.2-32.8A111.6 111.6 0 01400 502c0-29.9 11.7-58 32.8-79.2C454 401.6 482.1 390 512 390c29.9 0 58 11.6 79.2 32.8A111.6 111.6 0 01624 502c0 29.9-11.7 58-32.8 79.2z'></path>
</svg>
`
const googleSvg = `
<svg viewBox='64 64 896 896' focusable='false' data-icon='google' width='18' height='18' fill='currentColor' aria-hidden='true'>
  <path d='M881 442.4H519.7v148.5h206.4c-8.9 48-35.9 88.6-76.6 115.8-34.4 23-78.3 36.6-129.9 36.6-99.9 0-184.4-67.5-214.6-158.2-7.6-23-12-47.6-12-72.9s4.4-49.9 12-72.9c30.3-90.6 114.8-158.1 214.7-158.1 56.3 0 106.8 19.4 146.6 57.4l110-110.1c-66.5-62-153.2-100-256.6-100-149.9 0-279.6 86-342.7 211.4-26 51.8-40.8 110.4-40.8 172.4S151 632.8 177 684.6C240.1 810 369.8 896 519.7 896c103.6 0 190.4-34.4 253.8-93 72.5-66.8 114.4-165.2 114.4-282.1 0-27.2-2.4-53.3-6.9-78.5z'></path>
</svg>
`

const getChartData = (metricName, value) => {
  // Generate upward-sloping trend data for the last 6 months
  const labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
  let baseValue = 0;

  // Set base values based on metric type
  if (metricName === 'totalKeywords') {
    baseValue = 1;
  } else if (metricName === 'avgPosition') {
    baseValue = 1;
  } else if (metricName === 'impressions') {
    baseValue = 100;
  } else if (metricName === 'organicTraffic') {
    baseValue = 50;
  }

  // Generate upward-sloping data
  const data = labels.map((label, index) => {
    const trend = Math.floor(Math.random() * 20) + 10; // Random upward trend
    return baseValue + (index * trend);
  });

  return {
    labels: labels,
    datasets: [{
      label: metricName,
      data: data,
      borderColor: '#9CA3AF', // Light gray line
      backgroundColor: (context) => {
        const chart = context.chart;
        const { ctx, chartArea } = chart;
        if (!chartArea) {
          return null;
        }
        const gradient = ctx.createLinearGradient(0, chartArea.bottom, 0, chartArea.top);
        gradient.addColorStop(0, 'rgba(156, 163, 175, 0.1)'); // Very light gray at bottom
        gradient.addColorStop(1, 'rgba(156, 163, 175, 0.05)'); // Even lighter at top
        return gradient;
      },
      borderWidth: 1.5,
      pointRadius: 0, // No points
      pointHoverRadius: 0,
      tension: 0.3, // Slight curve
      fill: true, // Enable fill
    }]
  };
};

const getChartOptions = () => {
  return {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: {
        display: false,
      },
      tooltip: {
        enabled: false,
      }
    },
    scales: {
      x: {
        display: false,
      },
      y: {
        display: false,
      },
    },
    elements: {
      line: {
        tension: 0.3,
      },
    },
  };
};

</script>

<style scoped>
.material-icons {
  font-family: 'Material Icons';
  font-style: normal;
  font-weight: normal;
  font-size: inherit;
  line-height: 1;
  letter-spacing: normal;
  text-transform: none;
  display: inline-block;
  white-space: nowrap;
  direction: ltr;
  -webkit-font-feature-settings: 'liga';
  -webkit-font-smoothing: antialiased;
}

.height-full {
  height: 7rem;
}

.height-zero {
  height: 0;
}

.t-h {
  transition: all 0.15s;
}
</style>