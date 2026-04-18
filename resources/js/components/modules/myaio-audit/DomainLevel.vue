
<template>
  <OverlappingContentWrapper header-bg="bg-[#0B0B1F]" contentBg="bg-[#0B0B1F]">
    <template #header>
      <!-- Header Section -->
      <div class="flex w-full justify-between items-center ">
        <!-- Title + cache indicators (static stays visible) -->
        <div class="flex items-center gap-4">
          <h1 class="text-2xl font-semibold text-white urbanist-heading">Domain-level data</h1>

     

          <!-- Refresh / Clear Cache -->
          <div class="flex items-center gap-2 -mt-2">
            <button v-if="store.lastFetched"
                    @click="refreshData"
                    :disabled="store.loading"
                    class="text-white/70 hover:text-white text-sm disabled:opacity-50 flex items-center gap-1 transition-colors"
                    :title="getRefreshTooltip()">
              <svg class="w-4 h-4" :class="{ 'animate-spin': store.loading && !isInitialLoad }" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd" />
              </svg>
              <span>{{ getRefreshButtonText() }}</span>
            </button>
          </div>
        </div>

        <!-- Buttons section -->
        <div class="flex items-center gap-5">
          <!-- Export Button -->
          <button @click="exportData"
                  class="inline-flex items-center px-4 py-2 text-white font-medium rounded-md transition-colors duration-200 border !border-gray-800 bg-gray-800 hover:bg-gray-900">
            <svg class="w-4 h-4 mr-2" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg"
                 viewBox="0 0 384 512" fill="currentColor">
              <path d="M48 448L48 64c0-8.8 7.2-16 16-16l160 0 0 80c0 17.7 14.3 32 32 32l80 0 0 288c0 8.8-7.2 16-16 16L64 464c-8.8 0-16-7.2-16-16zM64 0C28.7 0 0 28.7 0 64L0 448c0 35.3 28.7 64 64 64l256 0c35.3 0 64-28.7 64-64l0-293.5c0-17-6.7-33.3-18.7-45.3L274.7 18.7C262.7 6.7 246.5 0 229.5 0L64 0zM216 232c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 102.1-31-31c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l72 72c9.4 9.4 24.6 9.4 33.9 0l72-72c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-31 31L216 232z" />
            </svg>
            <span>Export all issues</span>
          </button>
        </div>
      </div>
    </template>

    <template #content>
      <!-- Dashboard Content -->
      <div class="flex gap-6 py-6 ">
        <!-- Left Container -->
        <div class="flex flex-col gap-6 z-10 shadowpx-3 py-3 -mt-4 rounded-lg w-2/3">

          <!-- Domain Section (static shell always visible; values shimmer) -->
          <div class="flex flex-col gap-1 bg-[#131327] p-4 rounded-lg">
            <div class="flex items-center gap-2">
              <!-- Icon -->
              <div class="w-6 h-6 -mt-2 rounded overflow-hidden">
                <template v-if="store.domainData?.icon">
                  <img :src="store.domainData.icon" alt="" class="w-6 h-6 ">
                </template>
                <template v-else>
                  <div class="w-6 h-6 shimmer-skeleton rounded"></div>
                </template>
              </div>

              <!-- Title -->
              <h2 class="text-lg font-semibold text-gray-100 leading-none urbanist-heading">
                <template v-if="store.domainData?.title">
                  {{ store.domainData.title }}
                </template>
                <template v-else>
                  <span class="inline-block w-32 h-4 shimmer-skeleton rounded"></span>
                </template>
              </h2>
            </div>

            <div class="bg-[#1D1D31CC] border !border-gray-800 flex justify-between gap-6 rounded-lg p-6"
                 :class="{ 'shimmer-wave-container': !store.domainData?.canonicalUrl && !store.domainData?.httpsStatus }">
              <!-- Canonical Domain -->
              <div class="flex flex-col gap-2">
                <div class="text-sm font-medium text-gray-100">Canonical Domain</div>

                <template v-if="store.domainData?.canonicalUrl">
                  <a :href="store.domainData.canonicalUrl"
                     target="_blank" rel="noreferrer"
                     class="flex items-center text-blue-600 hover:text-blue-700 font-medium">
                    {{ store.domainData.canonicalUrl }}
                    <svg class="w-4 h-4 ml-2" viewBox="0 0 512 512" fill="currentColor">
                      <path d="M304 41c0 10.9 4.3 21.3 12 29L362.1 116 207 271c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l155-155L442.1 196c7.7 7.7 18.1 12 29 12c22.6 0 41-18.3 41-41l0-127c0-22.1-17.9-40-40-40L345 0c-22.6 0-41 18.3-41 41zm57.9 7L464 48l0 102.1L361.9 48zM72 32C32.2 32 0 64.2 0 104L0 440c0 39.8 32.2 72 72 72l336 0c35.3 0 72-32.2 72-72l0-128c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 128c0 13.3-10.7 24-24 24L72 464c-13.3 0-24-10.7-24-24l0-336c0-13.3 10.7-24 24-24l128 0c13.3 0 24-10.7 24-24s-10.7-24-24-24L72 32z" />
                    </svg>
                  </a>
                </template>
                <template v-else>
                  <div class="w-60 h-4 shimmer-skeleton rounded"></div>
                </template>
              </div>

              <!-- HTTPS Status -->
              <div class="flex flex-col gap-2">
                <div class="text-sm font-medium text-gray-100">HTTPS</div>

                <template v-if="store.domainData?.httpsStatus">
                  <div class="flex items-center">
                    <div class="w-3 h-3 rounded-full mr-2"
                         :class="store.domainData.httpsStatus.available ? 'bg-green-500' : 'bg-red-500'"></div>
                    <span class="text-sm font-medium text-gray-100">
                      {{ store.domainData.httpsStatus.text || 'Unknown' }}
                    </span>
                  </div>
                </template>
                <template v-else>
                  <div class="flex items-center gap-2">
                    <div class="w-3 h-3 shimmer-skeleton rounded-full"></div>
                    <div class="w-24 h-4 shimmer-skeleton rounded"></div>
                  </div>
                </template>
              </div>
            </div>
          </div>

          <!-- XML Sitemaps (static header; values shimmer) -->
          <div class="flex flex-col gap-1 cursor-pointer bg-[#131327] p-4 mt-1 rounded-lg">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2">
                <div class="rounded-full p-1 -mt-2"
                     :style="{ color: store.sitemapData?.iconColor, backgroundColor: store.sitemapData?.iconBg }">
                  <svg class="w-5 h-5" viewBox="0 0 576 512" fill="currentColor">
                    <path d="M208 80c0-26.5 21.5-48 48-48l64 0c26.5 0 48 21.5 48 48l0 64c0 26.5-21.5 48-48 48l-8 0 0 40 152 0c30.9 0 56 25.1 56 56l0 32 8 0c26.5 0 48 21.5 48 48l0 64c0 26.5-21.5 48-48 48l-64 0c-26.5 0-48-21.5-48-48l0-64c0-26.5 21.5-48 48-48l8 0 0-32c0-4.4-3.6-8-8-8l-152 0 0 40 8 0c26.5 0 48 21.5 48 48l0 64c0 26.5-21.5 48-48 48l-64 0c-26.5 0-48-21.5-48-48l0-64c0-26.5 21.5-48 48-48l8 0 0-32c0-30.9 25.1-56 56-56l152 0 0-40-8 0c-26.5 0-48-21.5-48-48l0-64z" />
                  </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-100 urbanist-heading">{{ store.sitemapData?.title || 'XML Sitemaps' }}</h3>
              </div>
              <button @click.stop="viewSitemaps" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                {{ store.sitemapData?.actionText || 'View' }}
              </button>
            </div>

            <div class="bg-[#1D1D31CC] border !border-gray-800 rounded p-6 grid grid-cols-3 gap-4 transition-colors"
                 :class="{ 'shimmer-wave-container': !store.sitemapData?.stats || !store.sitemapData.stats.length }">
              <div v-for="(stat, index) in (store.sitemapData?.stats && store.sitemapData.stats.length ? store.sitemapData.stats : new Array(3))"
                   :key="index" class="flex flex-col gap-1">
                <div class="text-sm font-medium text-gray-100 urbanist-heading">
                  <template v-if="store.sitemapData?.stats && store.sitemapData.stats[index]">
                    {{ stat.label }}
                  </template>
                  <template v-else>
                    <div class="h-4 shimmer-skeleton rounded w-20"></div>
                  </template>
                </div>
                <div class="text-lg font-semibold text-gray-100 urbanist-heading pl-4">
                  <template v-if="store.sitemapData?.stats && store.sitemapData.stats[index]">
                    {{ stat.value }}
                  </template>
                  <template v-else>
                    <div class="h-6 shimmer-skeleton rounded w-12"></div>
                  </template>
                </div>
              </div>
            </div>
          </div>

          <!-- Robots.txt (static header; values shimmer) -->
          <div class="flex flex-col gap-1 bg-[#131327] p-4 cursor-pointer mt-1 rounded-lg" @click="openRobotsDrawer">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2">
                <div class="rounded-full p-1 -mt-2"
                     :style="{ backgroundColor: store.robotsData?.iconBg }">
                  <svg class="w-5 h-5" viewBox="0 0 384 512"
                       :style="{ color: store.robotsData?.iconColor }"
                       fill="currentColor">
                    <path d="M192 0c-41.8 0-77.4 26.7-90.5 64L64 64C28.7 64 0 92.7 0 128L0 448c0 35.3 28.7 64 64 64l256 0c35.3 0 64-28.7 64-64l0-320c0-35.3-28.7-64-64-64l-37.5 0C269.4 26.7 233.8 0 192 0zm0 64a32 32 0 1 1 0 64 32 32 0 1 1 0-64zM72 272a24 24 0 1 1 48 0 24 24 0 1 1 -48 0zm104-16l128 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-128 0c-8.8 0-16-7.2-16-16s7.2-16 16-16zM72 368a24 24 0 1 1 48 0 24 24 0 1 1 -48 0zm88 0c0-8.8 7.2-16 16-16l128 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-128 0c-8.8 0-16-7.2-16-16z" />
                  </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-100 urbanist-heading">{{ store.robotsData?.title || 'robots.txt' }}</h3>
              </div>
              <!-- <button @click.stop="viewRobots" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                {{ store.robotsData?.actionText || 'Open' }}
              </button> -->
            </div>

            <div class="bg-[#1D1D31CC] border !border-gray-800 rounded-lg p-6 flex flex-col gap-4"
                 :class="{ 'shimmer-wave-container': !store.robotsData?.canonicalUrl && !store.robotsData?.sitemapReference && store.loading }">
              <!-- Canonical URL -->
              <div class="flex flex-col gap-2">
                <div class="text-sm font-medium text-gray-100">Canonical URL</div>
                <template v-if="store.robotsData?.canonicalUrl">
                  <a :href="store.robotsData.canonicalUrl" target="_blank" rel="noreferrer"
                     class="flex items-center text-blue-600 hover:text-blue-700 font-medium break-all">
                    {{ store.robotsData.canonicalUrl }}
                    <svg class="w-4 h-4 ml-2 flex-shrink-0" viewBox="0 0 512 512" fill="currentColor">
                      <path d="M304 41c0 10.9 4.3 21.3 12 29L362.1 116 207 271c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l155-155L442.1 196c7.7 7.7 18.1 12 29 12c22.6 0 41-18.3 41-41l0-127c0-22.1-17.9-40-40-40L345 0c-22.6 0-41 18.3-41 41zm57.9 7L464 48l0 102.1L361.9 48zM72 32C32.2 32 0 64.2 0 104L0 440c0 39.8 32.2 72 72 72l336 0c35.3 0 72-32.2 72-72l0-128c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 128c0 13.3-10.7 24-24 24L72 464c-13.3 0-24-10.7-24-24l0-336c0-13.3 10.7-24 24-24l128 0c13.3 0 24-10.7 24-24s-10.7-24-24-24L72 32z" />
                    </svg>
                  </a>
                </template>
                <template v-else>
                  <div class="w-[70%] h-4 shimmer-skeleton rounded"></div>
                </template>
              </div>

         

              <div v-if="!store.robotsData?.canonicalUrl && !store.robotsData?.sitemapReference && !store.loading"
                   class="text-gray-400 italic">
                No robots.txt data available
              </div>
            </div>
          </div>

          <!-- CrUX (Core Web Vitals) -->
          <div class="rounded-2xl p-6 shadow-sm bg-[#131327] cursor-pointer mt-1">
            <div class="flex items-center gap-3 mb-4">
              <div class="w-6 h-6 bg-blue-500 rounded-full flex items-center justify-center">
                <svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M3 3h18v2H3V3zm0 4h18v2H3V7zm0 4h18v2H3v-2z"/>
                </svg>
              </div>
              <div>
                <h3 class="text-lg font-semibold text-gray-100 urbanist-heading ">{{ store.cruxData?.title || 'Chrome User Experience Report' }}</h3>
                <div v-if="store.lastFetched" class="text-sm text-gray-500">
                  Last updated: {{ formatDate(store.lastFetched) }}
                </div>
              </div>
              <div class="ml-auto">
                <svg class="w-5 h-5 text-gray-100" viewBox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                </svg>
              </div>
            </div>

            <!-- Placeholder rows while loading -->
            <div v-if="store.loading && !store.isLoadingFromCache" class="space-y-4 shimmer-wave-container">
              <div v-for="i in 3" :key="i" class="flex items-center justify-between py-2">
                <div class="flex items-center gap-2">
                  <div class="inline-block w-24 h-4 shimmer-skeleton rounded"></div>
                  <div class="w-4 h-4 shimmer-skeleton rounded"></div>
                </div>
                <div class="flex items-center gap-4">
                  <div class="w-12 h-4 shimmer-skeleton rounded"></div>
                  <div class="w-24 h-4 shimmer-skeleton rounded"></div>
                  <div class="w-16 h-2 shimmer-skeleton rounded-full"></div>
                </div>
              </div>
            </div>

            <!-- No data -->
            <div v-else-if="!store.formattedCoreWebVitals?.length" class="text-center py-8 text-gray-100 italic urbanist-heading">
              {{ store.cruxData?.noDataMessage || 'No Core Web Vitals data' }}
            </div>

            <!-- Data -->
            <div v-else>
              <div class="space-y-4">
                <div v-for="metric in store.formattedCoreWebVitals" :key="metric.name"
                     class="flex items-center justify-between py-2 ">
                  <div class="flex items-center gap-2">
                    <span class="text-sm font-medium text-gray-100 urbanist-heading">{{ metric.name }}</span>
                    <svg class="w-4 h-4 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                      <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                  </div>
                  <div class="flex items-center gap-4">
                    <span class="text-sm font-medium text-gray-100">{{ metric.value }}</span>
                    <span class="text-sm font-medium" :class="getStatusColor(getVitalStatus(metric.type, metric.rawValue))">
                      {{ getVitalStatus(metric.type, metric.rawValue) }}
                    </span>
                    <div class="w-16 h-2 bg-gray-200 rounded-full overflow-hidden">
                      <div class="h-full w-full bg-gradient-to-r from-green-500 via-yellow-500 to-red-500"></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>

        <!-- Right Container -->
        <div class="flex flex-col gap-6 bg-[#131327] z-10 shadow px-3 py-3 rounded-lg w-1/3">
          <!-- Domain-level Issues -->
          <div class="flex flex-col">
            <div class="flex items-center justify-between mb-3">
              <h3 class="text-lg font-semibold text-gray-100 urbanist-heading">Domain-level Issues</h3>
              <span v-if="store.totalIssuesCount"
                    class="bg-gray-700 text-gray-100 text-xs font-medium px-2.5 py-0.5 rounded">
                {{ store.totalIssuesCount }} total
              </span>
            </div>

            <!-- Loading placeholders only for rows -->
            <div v-if="store.loading && !store.isLoadingFromCache" class="space-y-2 shimmer-wave-container">
              <div v-for="i in 4" :key="i"
                   class="flex items-center gap-3 p-3 border !border-gray-800 rounded bg-[#1D1D31CC]">
                <div class="w-6 h-6 rounded-full shimmer-skeleton"></div>
                <div class="flex-1 min-w-0">
                  <div class="h-4 shimmer-skeleton rounded w-24 mb-1"></div>
                  <div class="h-3 shimmer-skeleton rounded w-32"></div>
                </div>
                <div class="w-8 h-6 shimmer-skeleton rounded"></div>
              </div>
            </div>

            <div v-else-if="!store.domainIssues?.length"
                 class="text-center py-8 text-gray-500 italic">
              No issues found
            </div>

            <div v-else class="space-y-2">
            <div v-for="issue in domainIssuesDecorated" :key="issue.id"
     class="flex items-center gap-3 p-3 border !border-gray-800 cursor-pointer bg-[#1D1D31CC] rounded hover-lift"
     @click="openDrawer(issue)">
  <div class="rounded-full p-1" :style="{ backgroundColor: issue.iconBg }">
    <svg class="w-4 h-4" viewBox="0 0 512 512" :style="{ color: issue.iconColor }" fill="currentColor">
      <path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zm0-384c13.3 0 24 10.7 24 24V264c0 13.3-10.7 24-24 24s-24-10.7-24-24V152c0-13.3 10.7-24 24-24zM232 368a24 24 0 1 0 48 0 24 24 0 1 0 -48 0z" />
    </svg>
  </div>

  <div class="flex-1 min-w-0">
    <div class="text-sm font-medium text-gray-100 urbanist-heading">{{ issue.category }}</div>
    <div class="text-xs text-gray-500 truncate" :title="issue.description">
      {{ issue.description }}
    </div>
  </div>

  <!-- when fixed, the badge should be green (success) -->
   <div class="rounded py-1 px-2 text-gray-100 hover:bg-green-100 hover:text-green-500 transition-colors"
       :class="getSeverityBg(isCategoryFixed(issue.category) ? 'success' : issue.severity)">
     <span class="text-sm font-semibold">{{ isCategoryFixed(issue.category) ? 0 : issue.count }}</span>
  </div>
</div>

            </div>
          </div>

          <!-- Compliant Section -->
          <div class="flex flex-col gap-1 mt-6">
            <button @click="toggleCompliant"
                    class="w-full flex items-center justify-between">
              <h3 class="text-lg font-semibold text-gray-100 urbanist-heading">Compliant</h3>
              <div class="flex items-center gap-2">
                <span v-if="store.totalCompliantCount"
                      class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">
                  {{ store.totalCompliantCount }}
                </span>
                <svg class="w-4 h-4 text-gray-100 transform transition-transform duration-200"
                     :class="{ 'rotate-180': showCompliant }"
                     viewBox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
              </div>
            </button>

            <!-- Loading placeholders -->
            <div v-if="store.loading && !store.isLoadingFromCache && showCompliant" class="space-y-4 mt-2 shimmer-wave-container">
              <div v-for="i in 3" :key="i"
                   class="flex items-start gap-3 rounded-lg py-2">
                <div class="w-6 h-6 rounded-full shimmer-skeleton mt-0.5"></div>
                <div class="flex-1 min-w-0">
                  <div class="h-4 shimmer-skeleton rounded w-32 mb-1"></div>
                  <div class="h-3 shimmer-skeleton rounded w-40"></div>
                  <div class="h-3 shimmer-skeleton rounded w-36 mt-1"></div>
                </div>
              </div>
            </div>

            <div v-else-if="showCompliant" class="space-y-4 mt-2">
              <div v-if="!store.compliantIssues?.length"
                   class="text-center py-4 text-gray-500 italic">
                No compliant items found
              </div>

              <div v-else v-for="compliant in store.compliantIssues" :key="compliant.id"
                   class="flex items-start gap-3 px-3 hover:bg-gray-700 rounded-lg cursor-pointer transition-colors py-2"
                   @click="viewCompliantDetails(compliant)">
                <div class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center mt-0.5">
                  <svg class="w-3 h-3 text-white" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                  </svg>
                </div>
                <div class="flex-1 min-w-0">
                  <div class="text-sm font-semibold text-gray-100 mb-1 urbanist-heading">{{ compliant.category }}</div>
                  <div v-if="compliant.details" class="space-y-0.5">
                    <div v-for="detail in compliant.details" :key="detail"
                         class="text-sm text-gray-500 leading-relaxed">
                      {{ detail }}
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </template>
  </OverlappingContentWrapper>

  <!-- Issues Drawer Component -->
<IssuesDrawer
  v-if="drawerCategories.length && isDrawerOpen"
  :key="selectedCategoryId"
  :is-open="isDrawerOpen"
  :initial-category="selectedCategoryId"
  :categories="drawerCategories"
  @close="closeDrawer"
  @issue-action="handleIssueAction"
  @ignore-issue="handleIgnoreIssue"
  @robots-fix="(p) => handleRobotsFixFromDrawer(p)"
  @sitemap-fix="(p) => handleSitemapFixFromDrawer(p)"
/>

  <!-- How to Fix Modal -->
  <HowToFixModal
    :is-open="isHowToFixModalOpen"
    :issue-title="howToFixModalData.issueTitle"
    :issue-description="howToFixModalData.issueDescription"
    :is-loading="howToFixModalData.isLoading"
    :fix-instructions="howToFixModalData.fixInstructions"
    :error="howToFixModalData.error"
    @close="closeHowToFixModal"
    @retry="retryHowToFix"
    @apply-fix="applyFix"
  />

  <!-- Sitemap Table Modal -->
  <div v-if="isSitemapTableOpen">
    <!-- Modal Backdrop -->
    <Transition name="fade">
      <div class="fixed inset-0 bg-black bg-opacity-50 z-40" @click="closeSitemapTable"></div>
    </Transition>

    <!-- Modal Drawer -->
    <Transition name="slide">
      <div class="fixed right-0 top-0 h-full w-full max-w-7xl bg-[#131327] shadow-xl z-50 overflow-y-auto">
        <div class="h-full flex flex-col">
          <!-- Header -->
          <div class="border-b !border-gray-800 p-6">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                  <svg class="w-5 h-5 text-green-600" viewBox="0 0 576 512" fill="currentColor">
                    <path d="M208 80c0-26.5 21.5-48 48-48l64 0c26.5 0 48 21.5 48 48l0 64c0 26.5-21.5 48-48 48l-8 0 0 40 152 0c30.9 0 56 25.1 56 56l0 32 8 0c26.5 0 48 21.5 48 48l0 64c0 26.5-21.5 48-48 48l-64 0c-26.5 0-48-21.5-48-48l0-64c0-26.5 21.5-48 48-48l8 0 0-32c0-4.4-3.6-8-8-8l-152 0 0 40 8 0c26.5 0 48 21.5 48 48l0 64c0 26.5-21.5 48-48 48l-64 0c-26.5 0-48-21.5-48-48l0-64c0-26.5 21.5-48 48-48l8 0 0-32c0-30.9 25.1-56 56-56l152 0 0-40-8 0c-26.5 0-48-21.5-48-48l0-64z"/>
                  </svg>
                </div>
                <h2 class="text-xl font-semibold text-gray-100 urbanist-heading">XML Sitemaps</h2>
              </div>
              <button @click="closeSitemapTable"
                      class="text-gray-100 hover:text-gray-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
          </div>

          <!-- Search Bar -->
          <div class="p-6 border-b !border-gray-800">
            <div class="relative">
              <svg class="w-4 h-4 absolute left-3 top-1/3 transform -translate-y-1/2 text-gray-400"
                   viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
              </svg>
              <input type="text"
                     v-model="sitemapSearchQuery"
                     placeholder="Search sitemaps..."
                     class="w-full pl-10 pr-4 py-2 border !border-gray-800 bg-transparent rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-100">
            </div>
          </div>

          <!-- Table Container -->
          <div class="flex-1 overflow-auto">
            <table class="w-full">
              <thead class="bg-[#0B0B1F] sticky top-0">
                <tr>
                  <th class="px-6 py-3 text-left text-md font-semibold text-gray-500 uppercase tracking-wider urbanist-heading">Sitemap</th>
                  <th class="px-6 py-3 text-left text-md font-semibold text-gray-500 uppercase tracking-wider urbanist-heading">Type</th>
                  <th class="px-6 py-3 text-left text-md font-semibold text-gray-500 uppercase tracking-wider urbanist-heading">Status</th>
                  <th class="px-6 py-3 text-left text-md font-semibold text-gray-500 uppercase tracking-wider urbanist-heading">URLs</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200">
                <!-- Loading rows -->
                <tr v-if="store.loading && !store.isLoadingFromCache">
                  <td colspan="4" class="px-6 py-4">
                    <div class="space-y-2 shimmer-wave-container">
                      <div v-for="i in 4" :key="i" class="grid grid-cols-4 gap-4">
                        <div class="h-4 shimmer-skeleton rounded w-full"></div>
                        <div class="h-4 shimmer-skeleton rounded w-24"></div>
                        <div class="h-4 shimmer-skeleton rounded w-20"></div>
                        <div class="h-4 shimmer-skeleton rounded w-16"></div>
                      </div>
                    </div>
                  </td>
                </tr>

                <!-- No results -->
                <tr v-else-if="!filteredSitemapFiles?.length">
                  <td colspan="4" class="px-6 py-8 text-center text-gray-500 italic">
                    No sitemaps found
                  </td>
                </tr>

                <!-- Data rows -->
                <tr v-else v-for="(sitemap, index) in filteredSitemapFiles" :key="sitemap.url || index"
                    class="hover:bg-gray-800 cursor-pointer transition-colors">
                  <td class="px-6 py-4">
                    <a :href="sitemap.url"
                       target="_blank"
                       rel="noreferrer"
                       class="text-blue-600 hover:text-blue-800 font-medium break-all">
                      {{ sitemap.url }}
                    </a>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-100">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                          :class="getTypeClass(sitemap.type)">
                      {{ sitemap.type || 'unknown' }}
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-100">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                      Valid
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-100">
                    {{ sitemap.url_count || 'N/A' }}
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </Transition>
  </div>

  <!-- Stale Data Notification -->
  <div v-if="isDataStale && !store.loading && store.lastFetched"
       class="fixed top-4 left-1/2 transform -translate-x-1/2 bg-yellow-100 border border-yellow-400 text-yellow-800 px-4 py-2 rounded-lg shadow-lg z-40 flex items-center gap-2">
    <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
      <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
    </svg>
    <div>
      <div class="text-sm font-medium">Data may be outdated</div>
      <div class="text-xs">Last updated {{ cacheAge }}</div>
    </div>
    <button @click="refreshData" class="ml-2 text-xs bg-yellow-200 hover:bg-yellow-300 px-2 py-1 rounded">
      Refresh
    </button>
  </div>

  <!-- Error Toast -->
  <Transition name="slide-up">
    <div v-if="store.error && !store.loading"
         class="fixed bottom-4 right-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg shadow-lg max-w-md z-50">
      <div class="flex items-center justify-between">
        <div class="flex items-center">
          <svg class="w-4 h-4 mr-2" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
          </svg>
          <span class="text-sm">{{ store.error }}</span>
        </div>
        <button @click="store.clearError()" class="ml-3 text-red-400 hover:text-red-600">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
      <button @click="retryFetch"
              class="mt-2 text-xs text-red-600 hover:text-red-800 font-medium">
        Try again
      </button>
    </div>
  </Transition>


</template>

<script>
import OverlappingContentWrapper from '../../common/OverlappingContentWrapper.vue'
import IssuesDrawer from './IssuesDrawer.vue'
import HowToFixModal from '../../common/HowToFixModal.vue'
import { useDomainAuditStore } from '../../../store/domainAudit'
import { useAuthStore } from '@/store/auth'
import { computed } from 'vue'

export default {
  name: 'DomainAuditDashboard',
  
  components: { 
    OverlappingContentWrapper,
    IssuesDrawer,
    HowToFixModal
  },

  props: {
    domainUrl: {
      type: String,
      default: null
    },
    autoFetch: {
      type: Boolean,
      default: true
    },
    forceRefresh: {
      type: Boolean,
      default: false
    }
  },

  setup(props) {
    const store = useDomainAuditStore()
    const authStore = useAuthStore()

    const normalizeUrl = (raw) => {
      if (!raw) return ''
      let s = String(raw).trim()
      if (!/^https?:\/\//i.test(s)) s = 'https://' + s
      return s.replace(/\/+$/, '')
    }

    const domainUrlResolved = computed(() => {
      let domainUrl = null
      
      if (authStore?.user?.project_url) {
        domainUrl = authStore.user.project_url
      }
      
      if (!domainUrl && props.domainUrl) {
        domainUrl = props.domainUrl
      }
      
      if (!domainUrl && typeof window !== 'undefined') {
        domainUrl = localStorage.getItem('project_url')
      }
      
      if (!domainUrl && typeof window !== 'undefined') {
        try {
          const userStr = localStorage.getItem('user')
          if (userStr) {
            const user = JSON.parse(userStr)
            if (user?.project_url) {
              domainUrl = user.project_url
            }
          }
        } catch (e) {
          console.warn('Failed to parse user from localStorage:', e)
        }
      }
      
      if (!domainUrl) {
        domainUrl = 'https://demo2.myaiosamplewebs.com'
      }
      
      return normalizeUrl(domainUrl)
    })

    return { store, authStore, domainUrlResolved, normalizeUrl }
  },

  data() {
    return {
      showCompliant: true,
      isDrawerOpen: false,
      selectedCategoryId: 'psi_issues',
      isSitemapTableOpen: false,
      sitemapSearchQuery: '',
      showDebug: false,
      
      isHowToFixModalOpen: false,
      howToFixModalData: {
        issueTitle: '',
        issueDescription: '',
        isLoading: false,
        fixInstructions: '',
        error: ''
      },
      
      isInitialLoad: true,
      isNavigatingBack: false,
      hasAttemptedLoad: false,
      isFromCache: false,
      
      apiCallAttempts: 0,
      lastApiCallTime: null,
      debugInfo: {}
    }
  },

  computed: {
    domainIssuesDecorated() {
  const GREEN = 'rgb(31, 172, 71)'
  const GREEN_BG = 'rgba(31, 172, 71, 0.1)'

  return (this.store.domainIssues || []).map(raw => {
    const id = this.getCategoryId(raw.category)
    const fixed = this.isCategoryFixed(id)

    if (!fixed) return raw

    // When fixed → flip to “success/green”
    return {
      ...raw,
      severity: 'success',
      count: 0,
      iconColor: GREEN,
      iconBg: GREEN_BG,
      description: raw.description || 'All good',
    }
  })
},
    currentDomainUrl() {
      return this.domainUrl || this.domainUrlResolved
    },

    isLoadingApiData() {
      return this.store.loading && !this.store.isLoadingFromCache
    },

    isLoadingFromCache() {
      return this.store.isLoadingFromCache
    },

   drawerCategories() {
  if (!Array.isArray(this.store.domainIssues) || !this.store.domainIssues.length) {
    return []
  }

  const GREEN = 'rgb(31, 172, 71)'
  const GREEN_BG = 'rgba(31, 172, 71, 0.1)'

  return this.store.domainIssues.map(apiIssue => {
    const id = this.getCategoryId(apiIssue.category)
    const fixed = this.isCategoryFixed(id)

    const base = {
      id,
      title: apiIssue.category,
      iconColor: apiIssue.iconColor || '#FFFFFF',
      iconBg: apiIssue.iconBg || this.getDefaultIconBg(apiIssue.severity),
      healthScore: this.calculateHealthScore(apiIssue),
      issuesCount: this.getIssuesCount(apiIssue),
      compliantCount: this.getCompliantCount(apiIssue),
      stats: this.calculateStats(apiIssue),
      progressBar: this.calculateProgressBar(apiIssue),
      issues: this.transformDescriptionToIssues(apiIssue)
    }

    if (!fixed) return base

    // When fixed → force the whole category to “success/green”
    return {
      ...base,
      iconColor: GREEN,
      iconBg: GREEN_BG,
      healthScore: 100,
      issuesCount: 0,
      compliantCount: (apiIssue.count || 1),
      stats: { warning: 0, info: 0, success: (apiIssue.count || 1) },
      progressBar: { warning: 0, info: 0, success: 100 },
      issues: (base.issues || []).map(i => ({ ...i, severity: 'success', isFixed: true, healthGain: null }))
    }
  })
},


    filteredSitemapFiles() {
      const files = this.store.sitemapFiles || []
      const q = (this.sitemapSearchQuery || '').toLowerCase()
      if (!q) return files
      return files.filter(s => s.url?.toLowerCase().includes(q))
    },

    coreWebVitalsFailed() {
      if (!this.store.formattedCoreWebVitals?.length) return false
      return this.store.formattedCoreWebVitals.some(metric => {
        const status = this.getVitalStatus(metric.type, metric.rawValue)
        return status === 'Bad' || status === 'Poor'
      })
    },

    isDevelopment() {
      return process.env.NODE_ENV === 'development'
    },

    dataSource() {
      if (this.store.loading) return 'loading'
      if (this.store.isLoadingFromCache || this.isFromCache) return 'cache'
      if (this.store.lastFetched) return 'api'
      return 'none'
    },

    cacheAge() {
      const v = this.store.getCacheAge
      return typeof v === 'function' ? v() : v
    },

    isDataStale() {
      return this.store.isDataStale(30)
    },

    isLoading() {
      return this.isLoadingApiData
    },

    shouldShowLoadingOverlay() {
      return (this.store.loading || this.store.isLoadingFromCache) &&
             this.isInitialLoad &&
             !this.store.hasCachedData
    },

    hasDataToShow() {
      return !!(this.store.hasCachedData ||
                this.store.domainData?.title ||
                (this.store.domainIssues && this.store.domainIssues.length > 0) ||
                this.store.lastFetched)
    },

    cacheStatus() {
      return {
        hasCache: this.store.hasCachedData,
        isFromCache: this.isFromCache,
        age: this.cacheAge,
        isStale: this.isDataStale,
        source: this.dataSource,
        lastFetched: this.store.lastFetched,
        currentDomain: this.store.currentDomainUrl
      }
    }
  },

  watch: {
    isSitemapTableOpen(newVal) {
      document.body.style.overflow = newVal ? 'hidden' : 'auto'
    },

    '$route': {
      handler(to, from) {
        if (from && to.path === from.path) {
          this.handlePageRefresh()
        } else if (from) {
          this.isNavigatingBack = true
          this.handleNavigation()
        }
      },
      immediate: false
    },

    domainUrl: {
      handler(newUrl, oldUrl) {
        if (newUrl !== oldUrl && newUrl) {
          this.isInitialLoad = true
          this.hasAttemptedLoad = false
          this.loadDomainData(newUrl)
        }
      },
      immediate: false
    },

    currentDomainUrl: {
      handler(newUrl, oldUrl) {
        if (newUrl !== oldUrl && newUrl && this.hasAttemptedLoad) {
          this.loadDomainData(newUrl)
        }
      }
    },

    'store.isLoadingFromCache': {
      handler(isLoading) {
        if (!isLoading && this.store.currentDomainUrl === this.currentDomainUrl) {
          this.isFromCache = this.store.hasCachedData && this.store.lastFetched
        }
      }
    },

    'authStore.user': {
      handler(newUser, oldUser) {
        if (!oldUser && newUser?.project_url && !this.hasAttemptedLoad && this.autoFetch) {
          this.initializeComponent()
        }
      },
      deep: true
    }
  },

  async mounted() {
    console.log('=== COMPONENT MOUNTED ===')
    
    this.debugInfo = {
      mounted: {
        timestamp: new Date().toISOString(),
        domainUrl: this.domainUrl,
        currentDomainUrl: this.currentDomainUrl,
        autoFetch: this.autoFetch,
        forceRefresh: this.forceRefresh
      }
    }
    
    try {
      this.isInitialLoad = true
      this.hasAttemptedLoad = false
      
      if (!this.currentDomainUrl) {
        console.error('❌ No domain URL available')
        
        if (this.autoFetch && !this.authStore?.user?.project_url) {
          setTimeout(() => {
            if (this.currentDomainUrl && !this.hasAttemptedLoad) {
              this.initializeComponent()
            } else if (!this.hasAttemptedLoad) {
              this.showNotification('No domain URL provided', 'error')
            }
          }, 1000)
        } else {
          this.isInitialLoad = false
          this.showNotification('No domain URL provided', 'error')
        }
        return
      }

      if (!this.autoFetch) {
        this.isInitialLoad = false
        return
      }

      await this.initializeComponent()
      
      // ✅ Check for fixed issues after component is initialized
      if (this.currentDomainUrl) {
        this.checkFixedIssues()
      }
      
    } catch (error) {
      console.error('💥 Critical error in mounted:', error)
      this.handleMountError(error)
    }


    console.log('=== COMPONENT MOUNTED COMPLETE ===')
  },

  activated() {
    this.handleComponentActivation()
  },



  methods: {
    isCategoryFixed(categoryNameOrId) {
  const id = typeof categoryNameOrId === 'string'
    ? this.getCategoryId(categoryNameOrId)
    : categoryNameOrId
  return !!(this.store?.isIssueFixed && this.store.isIssueFixed(id))
},
    // ✅ Add the checkFixedIssues method
    checkFixedIssues() {
      console.log('Checking fixed issues from store:', this.store.fixedIssues)
      
      Object.keys(this.store.fixedIssues).forEach(issueId => {
        const fixInfo = this.store.getFixedIssueInfo(issueId)
        console.log(`Issue ${issueId} is fixed:`, fixInfo)
      })
    },

    normalizeCategory(name) {
    return String(name || '')
      .trim()
      .toLowerCase()
      .replace(/\s+/g, ' ');
  },

  getCategoryId(categoryName) {
    const n = this.normalizeCategory(categoryName);
    const map = {
      'psi issues': 'psi_issues',
      'robots txt': 'robots_txt',
      'domain': 'domain',
      'sitemap xml': 'sitemap_xml'
    };
    return map[n] || categoryName?.toLowerCase()?.replace(/\s+/g, '_') || 'psi_issues';
  },
    getDefaultIconBg(severity) {
      const severityBgs = {
        'error': 'rgba(244, 67, 67, 0.1)',
        'warning': 'rgba(255, 133, 54, 0.1)',
        'info': 'rgba(52, 174, 243, 0.1)',
        'success': 'rgba(31, 172, 71, 0.1)'
      }
      return severityBgs[severity] || 'rgba(107, 114, 128, 0.1)'
    },

    calculateHealthScore(apiIssue) {
      if (apiIssue.severity === 'success' || apiIssue.count === 0) {
        return 100
      }
      
      const severityWeight = {
        'error': 10,
        'warning': 20,
        'info': 40,
        'success': 100
      }
      
      const baseScore = severityWeight[apiIssue.severity] || 50
      const penalty = Math.min(apiIssue.count * 5, 50)
      
      return Math.max(baseScore - penalty, 0)
    },

    getIssuesCount(apiIssue) {
      if (apiIssue.severity === 'success') return 0
      if (Array.isArray(apiIssue.description)) return apiIssue.description.length
      return apiIssue.count || 1
    },

    getCompliantCount(apiIssue) {
      if (apiIssue.severity === 'success') return apiIssue.count || 1
      const totalItems = apiIssue.count || 1
      const issueCount = this.getIssuesCount(apiIssue)
      return Math.max(totalItems - issueCount, 0)
    },

    calculateStats(apiIssue) {
      const issuesCount = this.getIssuesCount(apiIssue)
      const compliantCount = this.getCompliantCount(apiIssue)
      
      const stats = {
        warning: 0,
        info: 0,
        success: compliantCount
      }
      
      if (apiIssue.severity === 'error' || apiIssue.severity === 'warning') {
        stats.warning = issuesCount
      } else if (apiIssue.severity === 'info') {
        stats.info = issuesCount
      }
      
      return stats
    },

    calculateProgressBar(apiIssue) {
      const issuesCount = this.getIssuesCount(apiIssue)
      const compliantCount = this.getCompliantCount(apiIssue)
      const total = issuesCount + compliantCount
      
      if (total === 0) {
        return { warning: 0, info: 0, success: 100 }
      }
      
      const successPercent = (compliantCount / total) * 100
      const issuePercent = (issuesCount / total) * 100
      
      const progressBar = {
        success: Math.round(successPercent)
      }
      
      if (apiIssue.severity === 'error' || apiIssue.severity === 'warning') {
        progressBar.warning = Math.round(issuePercent)
        progressBar.info = 0
      } else {
        progressBar.warning = 0
        progressBar.info = Math.round(issuePercent)
      }
      
      return progressBar
    },

    transformDescriptionToIssues(apiIssue) {
      if (apiIssue.severity === 'success' || apiIssue.count === 0) {
        return []
      }
      
      if (Array.isArray(apiIssue.description)) {
        return apiIssue.description.map((desc, index) => {
          const issueId = `${apiIssue.id}_${index}`
          const isFixed = this.store.isIssueFixed(issueId)
          return {
            id: issueId,
            title: desc,
            description: desc,
            severity: isFixed ? 'success' : (apiIssue.severity || 'info'),
            healthGain: this.calculateHealthGain(apiIssue.severity),
            isFixing: false,  
            isFixed: isFixed
          }
        })
      }
      
      const isFixed = this.store.isIssueFixed(apiIssue.id)
      return [{
        id: apiIssue.id,
        title: apiIssue.description,
        description: apiIssue.description,
        severity: isFixed ? 'success' : (apiIssue.severity || 'info'),
        healthGain: this.calculateHealthGain(apiIssue.severity),
        isFixing: false,
        isFixed: isFixed
      }]
    },

    calculateHealthGain(severity) {
      const healthGains = {
        'error': 25,
        'warning': 20,
        'info': 10,
        'success': 0
      }
      return healthGains[severity] || 10
    },

 async initializeComponent() {
  try {
    // ✅ Load fixed issues FIRST before anything else
    if (this.currentDomainUrl) {
      this.store.loadFixedIssuesFromStorage();
      console.log('✅ Fixed issues loaded:', this.store.fixedIssues);
    }

    if (this.forceRefresh) {
      await this.loadDomainData(this.currentDomainUrl, { forceRefresh: true })
      this.isInitialLoad = false
      this.hasAttemptedLoad = true
      return
    }

    const isSameDomain = this.store.currentDomainUrl === this.currentDomainUrl
    const hasValidCache = this.store.hasCachedData
    
    if (isSameDomain && hasValidCache) {
      this.isFromCache = true
      this.isInitialLoad = false
      this.hasAttemptedLoad = true
      
      if (this.store.isDataStale(30)) {
        this.fetchFreshDataInBackground()
      }
      return
    }

    const hasCache = await this.store.initializeFromCache(this.currentDomainUrl)
    
    if (hasCache) {
      this.isFromCache = true
      this.isInitialLoad = false
      this.hasAttemptedLoad = true
      
      await this.$nextTick()
      
      if (this.store.isDataStale(30)) {
        this.fetchFreshDataInBackground()
      }
    } else {
      await this.loadDomainData(this.currentDomainUrl)
      this.isInitialLoad = false
      this.hasAttemptedLoad = true
    }
    
  } catch (error) {
    console.error('💥 Failed to initialize component:', error)
    this.handleInitializationError(error)
  }
},

    async handlePageRefresh() {
      this.isInitialLoad = true
      this.hasAttemptedLoad = false
      this.isNavigatingBack = false
      await this.initializeComponent()
    },

    async handleNavigation() {
      if (this.store.currentDomainUrl === this.currentDomainUrl && this.store.hasCachedData) {
        this.isInitialLoad = false
        this.isFromCache = true
        return
      }
      await this.initializeComponent()
    },

    async handleComponentActivation() {
      if (!this.hasAttemptedLoad && this.currentDomainUrl && this.autoFetch) {
        await this.initializeComponent()
      }
    },

    handleMountError(error) {
      this.isInitialLoad = false
      this.hasAttemptedLoad = true
      
      if (!this.store.hasCachedData) {
        this.store.resetMappedData()
      }
      
      this.showNotification('Failed to load data. Please refresh the page.', 'error')
    },

    handleInitializationError(error) {
      this.isInitialLoad = false
      this.hasAttemptedLoad = true
      this.showNotification('Unable to load cached data. Fetching fresh data...', 'warning')
      
      setTimeout(() => {
        this.loadDomainData(this.currentDomainUrl, { forceRefresh: true })
      }, 1000)
    },

    async loadDomainData(domainUrl, options = {}) {
      if (!domainUrl) return

      this.apiCallAttempts++
      this.lastApiCallTime = new Date().toISOString()

      try {
        const result = await this.store.fetchAudit(domainUrl, options)
        
        this.isFromCache = this.store.currentDomainUrl === domainUrl && 
                          this.store.hasCachedData && 
                          !options.forceRefresh

        this.debugInfo.lastSuccessfulCall = {
          timestamp: this.lastApiCallTime,
          domainUrl,
          options,
          source: this.isFromCache ? 'cache' : 'API',
          attempt: this.apiCallAttempts
        }
        
        return result
        
      } catch (error) {
        console.error('💥 Failed to load domain data:', error)
        
        this.debugInfo.lastError = {
          timestamp: this.lastApiCallTime,
          error: error.message,
          domainUrl,
          options,
          attempt: this.apiCallAttempts
        }
        
        if (!this.store.hasCachedData) {
          this.isFromCache = false
        }
        
        this.showNotification(`Failed to load data: ${error.message}`, 'error')
        throw error
      }
    },

    async fetchFreshDataInBackground() {
      try {
        const originalStates = {
          isFromCache: this.isFromCache,
          isInitialLoad: this.isInitialLoad
        }
        
        await this.store.fetchAudit(this.currentDomainUrl, { forceRefresh: true })
        
        if (originalStates.isFromCache) {
          this.isFromCache = false
          this.showNotification('Data updated with latest information', 'info')
        }
      } catch (error) {
        console.warn('⚠️ Background fetch failed:', error)
      }
    },

    async refreshData() {
      if (!this.currentDomainUrl) return
      
      try {
        const wasFromCache = this.isFromCache
        await this.loadDomainData(this.currentDomainUrl, { forceRefresh: true })
        this.isFromCache = false
        
        const message = wasFromCache ? 'Domain level data is updated!' : 'Data refreshed successfully!'
        this.showNotification(message, 'success')
      } catch (error) {
        this.showNotification('Failed to refresh data. Please try again.', 'error')
      }
    },

    async retryFetch() {
      if (!this.currentDomainUrl) return
      
      try {
        this.store.clearError()
        await this.loadDomainData(this.currentDomainUrl, { forceRefresh: true, useCache: false })
        this.isFromCache = false
        this.showNotification('Data loaded successfully!', 'success')
      } catch (error) {
        this.showNotification('Retry failed. Please check your connection.', 'error')
      }
    },

    async forceApiCall() {
      if (!this.currentDomainUrl) {
        this.showNotification('No domain URL available', 'error')
        return
      }

      try {
        this.store.clearError()
        this.store.currentDomainUrl = null
        
        const result = await this.store.fetchAudit(this.currentDomainUrl, { 
          forceRefresh: true,
          useCache: false 
        })
        
        this.isFromCache = false
        this.showNotification('API call successful!', 'success')
        return result
      } catch (error) {
        this.showNotification(`API call failed: ${error.message}`, 'error')
        throw error
      }
    },

    clearCache() {
      if (this.currentDomainUrl) {
        try {
          this.store.clearDomainCache(this.currentDomainUrl)
          this.isFromCache = false
          this.showNotification('Cache cleared for this domain!', 'info')
        } catch (error) {
          this.showNotification('Failed to clear cache', 'error')
        }
      }
    },

    showNotification(message, type = 'info') {
      const colors = {
        success: 'bg-green-500 border-green-600',
        error: 'bg-red-500 border-red-600',
        info: 'bg-blue-500 border-blue-600',
        warning: 'bg-yellow-500 border-yellow-600'
      }
      
      const icons = {
        success: '✅',
        error: '❌',
        info: 'ℹ️',
        warning: '⚠️'
      }
      
      const notification = document.createElement('div')
      notification.className = `fixed top-4 right-4 ${colors[type]} border text-white px-4 py-3 rounded-lg shadow-lg z-50 flex items-center gap-2 max-w-md`
      notification.innerHTML = `
        <span class="font-bold">${icons[type]}</span>
        <span class="text-sm">${message}</span>
      `
      document.body.appendChild(notification)
      
      setTimeout(() => {
        if (notification.parentNode) {
          notification.remove()
        }
      }, 5000)
    },

    getVitalStatus(type, value) {
      return this.store.getVitalStatus(type, value)
    },

    getStatusColor(status) {
      const statusColors = {
        'Bad': 'text-red-600',
        'Poor': 'text-red-600',
        'Slow': 'text-red-600', 
        'Good': 'text-green-600',
        'Fast': 'text-green-600',
        'Needs Improvement': 'text-yellow-600'
      }
      return statusColors[status] || 'text-gray-600'
    },

    getTypeClass(type) {
      const typeClasses = {
        'index': 'bg-blue-100 text-blue-800',
        'urlset': 'bg-green-100 text-green-800',
        'unknown': 'bg-gray-100 text-gray-800'
      }
      return typeClasses[type] || typeClasses.unknown
    },

    getSeverityBg(severity) {
      const severityClasses = {
        'error': 'bg-red-100 text-red-700',
        'warning': 'bg-yellow-100 text-yellow-700',
        'info': 'bg-blue-100 text-blue-700',
        'success': 'bg-green-100 text-green-700'
      }
      return severityClasses[severity] || 'bg-gray-100 text-gray-700'
    },

async openDrawer(issue) {
  const id = this.getCategoryId(issue?.category)
  const exists = this.drawerCategories.some(c => c.id === id)
  this.selectedCategoryId = exists ? id : (this.drawerCategories[0]?.id ?? 'psi_issues')
  await this.$nextTick()
  this.isDrawerOpen = true
},

     closeDrawer() {
    this.isDrawerOpen = false;
  },
 openSitemapDrawer() {
    this.selectedCategoryId = 'sitemap_xml';
    this.$nextTick(() => { this.isDrawerOpen = true; });
  },

  openRobotsDrawer() {
    this.selectedCategoryId = 'robots_txt';
    this.$nextTick(() => { this.isDrawerOpen = true; });
  },

    viewSitemaps() {
      this.isSitemapTableOpen = true
    },

    closeSitemapTable() {
      this.isSitemapTableOpen = false
    },

    async handleIssueAction(payload) {
      try {
        if (payload.action === 'fix') {
          if (payload.category.id === 'domain') {
            await this.showHowToFixModal(payload)
          } else {
            await this.handleGenericFix(payload)
          }
        } else if (payload.action === 'details') {
          this.showIssueDetails(payload)
        }
      } catch (error) {
        this.showNotification(`Failed to ${payload.action} issue: ${error.message}`, 'error')
      }
    },

    async handleGenericFix(payload) {
      switch (payload.category.id) {
        case 'robots_txt':
          await this.handleRobotsFix(payload)
          break
        case 'psi_issues':
          await this.handlePsiFix(payload)
          break
        case 'domain':
          await this.handleDomainFix(payload)
          break
        default:
          this.showIssueDetails(payload)
      }
    },

    async handleRobotsFix(payload) {
      this.showNotification('Robots.txt fix not implemented yet', 'info')
    },

    async handlePsiFix(payload) {
      this.showNotification('PSI fix not implemented yet', 'info')
    },

    async handleDomainFix(payload) {
      this.setIssueFixingState(payload.issue.id, true)
      this.showNotification('Processing domain issue fix...', 'info')
      
      try {
        const domain = this.currentDomainUrl.replace(/^https?:\/\//, '').replace(/\/+$/, '')
        
        const response = await fetch('/api/issue_fix/fix_domain_issues', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Authorization': `Bearer ${this.authStore.token}`,
          },
          body: JSON.stringify({
            domain: domain,
            issue: payload.issue.title || payload.issue.description
          })
        })
        
        if (!response.ok) {
          throw new Error(`API call failed: ${response.status}`)
        }
        
        const result = await response.json()
        
        const successMessage = result.message || `${payload.issue.title} fixed successfully!`
        this.showNotification(successMessage, 'success')
        
        this.setIssueFixedState(payload.issue.id, true)
        this.updateIssueToSuccess(payload, result)
        
        return result
        
      } catch (error) {
        this.setIssueFixingState(payload.issue.id, false)
        this.showNotification(`Failed to fix ${payload.issue.title}`, 'error')
        throw error
      }
    },

    showIssueDetails(payload) {
      this.showNotification('Issue details view not implemented yet', 'info')
    },

    async showHowToFixModal(payload) {
      this.howToFixModalData = {
        issueTitle: payload.issue.title || 'Issue',
        issueDescription: payload.issue.description || '',
        isLoading: true,
        fixInstructions: '',
        error: ''
      }
      
      this.isHowToFixModalOpen = true
      
      try {
        const domain = this.currentDomainUrl.replace(/^https?:\/\//, '').replace(/\/+$/, '')
        
        const response = await fetch('/api/issue_fix/fix_domain_issues', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Authorization': `Bearer ${this.authStore.token}`,
          },
          body: JSON.stringify({
            domain: domain,
            issue: payload.issue.title || payload.issue.description
          })
        })
        
        if (!response.ok) {
          throw new Error(`API call failed: ${response.status}`)
        }
        
        const result = await response.json()
        
        this.howToFixModalData = {
          ...this.howToFixModalData,
          isLoading: false,
          fixInstructions: result.answer || 'No fix instructions available.',
          error: ''
        }
        
      } catch (error) {
        this.howToFixModalData = {
          ...this.howToFixModalData,
          isLoading: false,
          fixInstructions: '',
          error: this.getErrorMessage(error)
        }
      }
    },

    getErrorMessage(error) {
      if (error.message.includes('fetch')) {
        return 'Network error - please check your connection'
      } else if (error.message.includes('401')) {
        return 'Authentication required - please log in again'
      } else if (error.message.includes('403')) {
        return 'Permission denied'
      } else if (error.message.includes('500')) {
        return 'Server error - please try again later'
      } else if (error.message.includes('404')) {
        return 'API endpoint not found'
      }
      return 'Failed to get fix instructions. Please try again.'
    },

    closeHowToFixModal() {
      this.isHowToFixModalOpen = false
      this.howToFixModalData = {
        issueTitle: '',
        issueDescription: '',
        isLoading: false,
        fixInstructions: '',
        error: ''
      }
    },

    retryHowToFix() {
      this.howToFixModalData.isLoading = true
      this.howToFixModalData.error = ''
      this.closeHowToFixModal()
    },

    applyFix() {
      this.showNotification('Fix application not implemented yet', 'info')
      this.closeHowToFixModal()
    },

    async handleRobotsFixFromDrawer(payload) {
      try {
        const domain = this.currentDomainUrl.replace(/^https?:\/\//, '').replace(/\/+$/, '')
        
        const response = await fetch('/api/issue_fix/fix_robot_txt', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Authorization': `Bearer ${this.authStore.token}`,
          },
          body: JSON.stringify({
            domain: domain,
            content: `User-agent: *\nDisallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\nSitemap: https://${domain}/sitemaps/sitemap.xml`
          })
        })
        
        if (!response.ok) {
          throw new Error(`API call failed: ${response.status}`)
        }
        
        const result = await response.json()
        
        // ✅ Mark as fixed in store
        this.store.markIssueAsFixed('robots_txt', 'robots_api')
        
        const successMessage = result.message || 'Robots.txt fix initiated successfully!'
        this.showNotification(successMessage, 'success')
        
        if (payload.resolve) {
          payload.resolve(result)
        }
        
        return result
        
      } catch (error) {
        this.showNotification('Failed to initiate robots.txt fix', 'error')
        
        if (payload.reject) {
          payload.reject(error)
        }
        
        throw error
      }
    },

    async handleSitemapFixFromDrawer(payload) {
      try {
        const domain = this.currentDomainUrl.replace(/^https?:\/\//, '').replace(/\/+$/, '')
        
        const response = await fetch('/api/issue_fix/fix_sitemap', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Authorization': `Bearer ${this.authStore.token}`,
          },
          body: JSON.stringify({
            domain: domain
          })
        })
        
        if (!response.ok) {
          throw new Error(`API call failed: ${response.status}`)
        }
        
        const result = await response.json()
        
        // ✅ Mark as fixed in store
        this.store.markIssueAsFixed('sitemap_xml', 'sitemap_api')
        
        const successMessage = result.message || 'Sitemap XML fix initiated successfully!'
        this.showNotification(successMessage, 'success')
        
        if (payload.resolve) {
          payload.resolve(result)
        }
        
        return result
        
      } catch (error) {
        this.showNotification('Failed to initiate sitemap XML fix', 'error')
        
        if (payload.reject) {
          payload.reject(error)
        }
        
        throw error
      }
    },

    updateIssueToSuccess(payload, apiResult) {
      const categoryIndex = this.drawerCategories.findIndex(cat => cat.id === payload.category.id)
      
      if (categoryIndex !== -1) {
        const issueIndex = this.drawerCategories[categoryIndex].issues.findIndex(
          issue => issue.id === payload.issue.id
        )
        
        if (issueIndex !== -1) {
          const updatedIssue = {
            ...this.drawerCategories[categoryIndex].issues[issueIndex],
            severity: 'success',
            title: apiResult.message || 'Fixed successfully',
            description: `${apiResult.message || 'Issue resolved successfully'}${apiResult.url_count_written ? ` (${apiResult.url_count_written} URLs processed)` : ''}`,
            healthGain: null,
            isFixing: false,
            isFixed: true
          }
          
          this.drawerCategories[categoryIndex].issues[issueIndex] = updatedIssue
          this.$forceUpdate()
          this.updateCategoryStats(categoryIndex)
        }
      }
    },

    updateCategoryStats(categoryIndex) {
      const category = this.drawerCategories[categoryIndex]
      const issues = category.issues
      
      const stats = {
        warning: issues.filter(i => i.severity === 'warning').length,
        info: issues.filter(i => i.severity === 'info').length,
        success: issues.filter(i => i.severity === 'success').length
      }
      
      const total = stats.warning + stats.info + stats.success
      
      const progressBar = {
        warning: total > 0 ? Math.round((stats.warning / total) * 100) : 0,
        info: total > 0 ? Math.round((stats.info / total) * 100) : 0,
        success: total > 0 ? Math.round((stats.success / total) * 100) : 0
      }
      
      category.stats = stats
      category.progressBar = progressBar
      category.issuesCount = stats.warning + stats.info
      category.compliantCount = stats.success
      category.healthScore = this.calculateHealthScoreFromStats(stats)
    },

    setIssueFixingState(issueId, isFixing) {
      this.drawerCategories.forEach(category => {
        const issue = category.issues.find(i => i.id === issueId)
        if (issue) {
          issue.isFixing = isFixing
        }
      })
      this.$forceUpdate()
    },

    setIssueFixedState(issueId, isFixed) {
      this.drawerCategories.forEach(category => {
        const issue = category.issues.find(i => i.id === issueId)
        if (issue) {
          issue.isFixing = false
          issue.isFixed = isFixed
        }
      })
      this.$forceUpdate()
    },

    calculateHealthScoreFromStats(stats) {
      const total = stats.warning + stats.info + stats.success
      
      if (total === 0) return 100
      
      const successRate = (stats.success / total) * 100
      const warningPenalty = (stats.warning / total) * 30
      const infoPenalty = (stats.info / total) * 10
      
      return Math.max(Math.round(successRate + (100 - successRate) - warningPenalty - infoPenalty), 0)
    },

    handleIgnoreIssue(issue) {
      this.store.removeDomainIssue(issue.id)
    },

    shareAudit() {
      const shareData = {
        url: this.store.domainData?.canonicalUrl,
        title: `Domain Audit for ${this.store.domainData?.title}`,
        data: this.store.rawResponse,
        metadata: {
          cachedAt: this.store.lastFetched,
          fromCache: this.isFromCache,
          cacheAge: this.cacheAge,
          dataSource: this.dataSource,
          isStale: this.isDataStale,
          cacheStatus: this.cacheStatus,
          debugInfo: this.debugInfo
        }
      }
      console.log('Share data:', shareData)
    },

    exportData() {
      const exportData = {
        domain: this.store.domainData,
        issues: this.store.domainIssues,
        compliant: this.store.compliantIssues,
        sitemaps: this.store.sitemapFiles,
        coreWebVitals: this.store.formattedCoreWebVitals,
        metadata: {
          exportedAt: new Date().toISOString(),
          lastFetched: this.store.lastFetched,
          fromCache: this.isFromCache,
          cacheAge: this.cacheAge,
          dataSource: this.dataSource,
          isStale: this.isDataStale,
          domainUrl: this.currentDomainUrl,
          cacheStatus: this.cacheStatus,
          debugInfo: this.debugInfo,
          apiCallAttempts: this.apiCallAttempts
        }
      }
      
      const blob = new Blob([JSON.stringify(exportData, null, 2)], { type: 'application/json' })
      const url = URL.createObjectURL(blob)
      const a = document.createElement('a')
      a.href = url
      a.download = `domain-audit-${this.store.domainData?.title || 'export'}-${Date.now()}.json`
      document.body.appendChild(a)
      a.click()
      document.body.removeChild(a)
      URL.revokeObjectURL(url)
      
      this.showNotification('Audit data exported successfully!', 'success')
    },

    toggleCompliant() {
      this.showCompliant = !this.showCompliant
    },

    viewRobots() {
      if (this.store.robotsData?.canonicalUrl) {
        window.open(this.store.robotsData.canonicalUrl, '_blank')
      }
    },

    viewCompliantDetails(compliant) {
      this.$emit('compliant-selected', compliant)
    },

    formatDate(dateString) {
      if (!dateString) return 'Never'
      
      try {
        const date = new Date(dateString)
        return date.toLocaleDateString() + ' at ' + date.toLocaleTimeString()
      } catch (error) {
        return 'Invalid date'
      }
    },

    getRefreshButtonText() {
      if (this.store.loading && !this.isInitialLoad) return 'Refreshing...'
      if (this.isFromCache) return 'Recrawl'
      if (this.isDataStale) return 'Update Data'
      return 'Refresh'
    },

    getRefreshTooltip() {
      if (this.isFromCache) return 'Data loaded from cache - click to refresh from server'
      if (this.isDataStale) return 'Data may be outdated - click to get latest information'
      return 'Refresh data from server'
    },

   
  }
}
</script>

<style scoped>
/* Container styling */
.container {
  max-width: 1400px;
}

/* Enhanced Shimmer Wave Effect */
@keyframes shimmer-wave {
  0% {
    background-position: -1000px 0;
  }
  100% {
    background-position: 1000px 0;
  }
}

@keyframes shimmer-diagonal {
  0% {
    transform: translateX(-100%) translateY(-100%);
  }
  100% {
    transform: translateX(100%) translateY(100%);
  }
}

/* Individual shimmer skeleton */
.shimmer-skeleton {
  background: linear-gradient(
    90deg,
    #e5e7eb 0%,
    #f3f4f6 20%,
    #e5e7eb 40%,
    #e5e7eb 100%
  );
  background-size: 1000px 100%;
  animation: shimmer-wave 2s infinite linear;
}

/* Container-wide shimmer wave effect */
.shimmer-wave-container {
  position: relative;
  overflow: hidden;
}

.shimmer-wave-container::after {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: linear-gradient(
    90deg,
    transparent 0%,
    rgba(255, 255, 255, 0.05) 20%,
    rgba(255, 255, 255, 0.1) 50%,
    rgba(255, 255, 255, 0.05) 80%,
    transparent 100%
  );
  background-size: 1000px 100%;
  animation: shimmer-wave 2.5s infinite linear;
  pointer-events: none;
}

/* Multi-layer wave effect for special containers */
.shimmer-wave-container::before {
  content: '';
  position: absolute;
  top: -50%;
  left: -50%;
  width: 200%;
  height: 200%;
  background: linear-gradient(
    45deg,
    transparent 30%,
    rgba(255, 255, 255, 0.03) 50%,
    transparent 70%
  );
  animation: shimmer-diagonal 3s infinite;
  pointer-events: none;
}

/* Staggered animations for wave effect */
.shimmer-wave-container .shimmer-skeleton:nth-child(1) { animation-delay: 0s; }
.shimmer-wave-container .shimmer-skeleton:nth-child(2) { animation-delay: 0.1s; }
.shimmer-wave-container .shimmer-skeleton:nth-child(3) { animation-delay: 0.2s; }
.shimmer-wave-container .shimmer-skeleton:nth-child(4) { animation-delay: 0.3s; }
.shimmer-wave-container .shimmer-skeleton:nth-child(5) { animation-delay: 0.4s; }

/* Hover lift effect */
.hover-lift {
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.hover-lift:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

/* Animations */
@keyframes spin {
  to {
    transform: rotate(360deg);
  }
}

.animate-spin {
  animation: spin 1s linear infinite;
}

/* Pulse animation */
@keyframes pulse {
  0%, 100% {
    opacity: 1;
  }
  50% {
    opacity: 0.5;
  }
}

.animate-pulse {
  animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

/* Transitions */
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from, .fade-leave-to {
  opacity: 0;
}

.slide-enter-active, .slide-leave-active {
  transition: transform 0.4s ease-out;
}

.slide-enter-from, .slide-leave-to {
  transform: translateX(100%);
}

.slide-up-enter-active, .slide-up-leave-active {
  transition: transform 0.3s ease-out;
}

.slide-up-enter-from, .slide-up-leave-to {
  transform: translateY(100%);
}

/* Custom styles */
.break-all {
  word-break: break-all;
}

.hover\:bg-gray-50:hover {
  background-color: #f9fafb;
}

.hover\:text-blue-700:hover {
  color: #1d4ed8;
}

.transform {
  transform: rotate(0deg);
}

.rotate-180 {
  transform: rotate(180deg);
}

.transition-transform {
  transition: transform 0.2s ease-in-out;
}

.transition-colors {
  transition-property: color, background-color, border-color, text-decoration-color, fill, stroke;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
  transition-duration: 150ms;
}

/* Custom scrollbar */
.overflow-auto::-webkit-scrollbar {
  width: 6px;
}

.overflow-auto::-webkit-scrollbar-track {
  background: #f1f5f9;
  border-radius: 3px;
}

.overflow-auto::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 3px;
}

.overflow-auto::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}

/* Link styling */
a {
  text-decoration: none;
}

a:hover {
  text-decoration: none;
}

/* Loading overlay z-index management */
.z-50 {
  z-index: 50;
}

.z-40 {
  z-index: 40;
}

.z-10 {
  z-index: 10;
}

/* Shadow effects */
.shadow-lg {
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
}

.shadow-xl {
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

.shadow-sm {
  box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
}

/* Responsive design */
@media (max-width: 1024px) {
  .px-20 {
    padding-left: 1rem;
    padding-right: 1rem;
  }

  .flex {
    flex-direction: column;
  }
  
  .w-2\/3 {
    width: 100%;
  }
  
  .w-1\/3 {
    width: 100%;
  }
}

@media (max-width: 768px) {
  .grid-cols-3 {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
  
  .gap-6 {
    gap: 1rem;
  }
  
  .max-w-7xl {
    max-width: 95vw;
  }
  
  .px-6 {
    padding-left: 1rem;
    padding-right: 1rem;
  }
}

@media (max-width: 640px) {
  .grid-cols-3 {
    grid-template-columns: repeat(1, minmax(0, 1fr));
  }
  
  .text-2xl {
    font-size: 1.25rem;
    line-height: 1.75rem;
  }
  
  .px-20 {
    padding-left: 0.5rem;
    padding-right: 0.5rem;
  }
}

/* Focus states for accessibility */
button:focus {
  outline: 2px solid #3b82f6;
  outline-offset: 2px;
}

input:focus {
  outline: 2px solid #3b82f6;
  outline-offset: 2px;
}

/* Disabled states */
.disabled\:opacity-50:disabled {
  opacity: 0.5;
}

/* Hover states */
.hover\:bg-black:hover {
  background-color: #000000;
}

.hover\:bg-gray-100:hover {
  background-color: #f3f4f6;
}

.hover\:text-white:hover {
  color: #ffffff;
}

/* Button transitions */
button {
  transition: all 0.2s ease-in-out;
}

/* Card hover effects */
.hover\:shadow-md:hover {
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
}

/* Notification positioning */
.fixed {
  position: fixed;
}

.top-4 {
  top: 1rem;
}

.right-4 {
  right: 1rem;
}

.bottom-4 {
  bottom: 1rem;
}

.left-4 {
  left: 1rem;
}

/* Border radius consistency */
.rounded {
  border-radius: 0.375rem;
}

.rounded-lg {
  border-radius: 0.5rem;
}

.rounded-xl {
  border-radius: 0.75rem;
}

.rounded-2xl {
  border-radius: 1rem;
}

.rounded-full {
  border-radius: 9999px;
}

/* Text truncation */
.truncate {
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

/* Flex utilities */
.flex-shrink-0 {
  flex-shrink: 0;
}

.flex-1 {
  flex: 1 1 0%;
}

.min-w-0 {
  min-width: 0px;
}

/* Grid utilities */
.grid-cols-1 {
  grid-template-columns: repeat(1, minmax(0, 1fr));
}

.grid-cols-2 {
  grid-template-columns: repeat(2, minmax(0, 1fr));
}

.grid-cols-3 {
  grid-template-columns: repeat(3, minmax(0, 1fr));
}

/* Position utilities */
.absolute {
  position: absolute;
}

.relative {
  position: relative;
}

.sticky {
  position: sticky;
}

/* Background opacity */
.bg-opacity-50 {
  background-color: rgba(0, 0, 0, 0.5);
}

/* White space */
.whitespace-nowrap {
  white-space: nowrap;
}

/* Letter spacing */
.tracking-wider {
  letter-spacing: 0.05em;
}

/* Line height */
.leading-none {
  line-height: 1;
}

.leading-tight {
  line-height: 1.25;
}

.leading-relaxed {
  line-height: 1.625;
}

/* Font weights */
.font-medium {
  font-weight: 500;
}

.font-semibold {
  font-weight: 600;
}

.font-bold {
  font-weight: 700;
}

/* Text transforms */
.uppercase {
  text-transform: uppercase;
}

.italic {
  font-style: italic;
}
</style>