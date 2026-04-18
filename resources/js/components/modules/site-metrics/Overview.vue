<template>
  <OverlappingContentWrapper header-style="pb-52 pt-1 px-5" content-style="pb-52 px-5" header-bg="bg-[#0B0B1F]" contentBg="bg-[#0B0B1F]">
    <template #header>
      <!-- Header -->
      <div class="flex flex-col gap-6 ">
        <div class="flex gap-6 items-start">
          <!-- <img :src="metrics.domainImage" alt="" class="w-24 object-cover"/> -->
          <div class="flex flex-col">
            <div class="flex text-xl font-semibold gap-3 items-center">
              <div class="flex gap-1 items-center">
              </div>
            </div>
          </div>
          <div class="flex gap-3">
              <SiteMetricsActionButton title="Share" @click="">
                <template #icon>
                  <svg aria-hidden="true" focusable="false" data-prefix="far" data-icon="link" class="w-4" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" style="margin-right: 7px;"><path fill="currentColor" d="M580.3 267.2c56.2-56.2 56.2-147.3 0-203.5C526.8 10.2 440.9 7.3 383.9 57.2l-6.1 5.4c-10 8.7-11 23.9-2.3 33.9s23.9 11 33.9 2.3l6.1-5.4c38-33.2 95.2-31.3 130.9 4.4c37.4 37.4 37.4 98.1 0 135.6L433.1 346.6c-37.4 37.4-98.2 37.4-135.6 0c-35.7-35.7-37.6-92.9-4.4-130.9l4.7-5.4c8.7-10 7.7-25.1-2.3-33.9s-25.1-7.7-33.9 2.3l-4.7 5.4c-49.8 57-46.9 142.9 6.6 196.4c56.2 56.2 147.3 56.2 203.5 0L580.3 267.2zM59.7 244.8C3.5 301 3.5 392.1 59.7 448.2c53.6 53.6 139.5 56.4 196.5 6.5l6.1-5.4c10-8.7 11-23.9 2.3-33.9s-23.9-11-33.9-2.3l-6.1 5.4c-38 33.2-95.2 31.3-130.9-4.4c-37.4-37.4-37.4-98.1 0-135.6L207 165.4c37.4-37.4 98.1-37.4 135.6 0c35.7 35.7 37.6 92.9 4.4 130.9l-5.4 6.1c-8.7 10-7.7 25.1 2.3 33.9s25.1 7.7 33.9-2.3l5.4-6.1c49.9-57 47-142.9-6.5-196.5c-56.2-56.2-147.3-56.2-203.5 0L59.7 244.8z"></path></svg>
                </template>
              </SiteMetricsActionButton>
              <SiteMetricsActionButton title="Recrawl" @click="">
                <template #icon>
                  <svg aria-hidden="true" focusable="false" data-prefix="far" data-icon="arrows-rotate" class="w-4" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" style="margin-right: 7px;"><path fill="currentColor" d="M94 187.1C120.8 124.1 183.3 80 256 80c39.7 0 77.8 15.8 105.9 43.9L414.1 176 360 176c-13.3 0-24 10.7-24 24s10.7 24 24 24l112 0c13.3 0 24-10.7 24-24l0-112c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 54.1L395.9 89.9C358.8 52.8 308.5 32 256 32C163.4 32 83.9 88.2 49.8 168.3c-5.2 12.2 .5 26.3 12.7 31.5s26.3-.5 31.5-12.7zm368 157c5.2-12.2-.4-26.3-12.6-31.5s-26.3 .4-31.5 12.6C391 388.1 328.6 432 256 432c-39.7 0-77.8-15.8-105.9-43.9L97.9 336l54.1 0c13.3 0 24-10.7 24-24s-10.7-24-24-24L40 288c-13.3 0-24 10.7-24 24l0 112c0 13.3 10.7 24 24 24s24-10.7 24-24l0-54.1 52.1 52.1C153.2 459.2 203.5 480 256 480c92.5 0 171.8-56 206-135.9z"></path></svg>
                </template>
              </SiteMetricsActionButton>
              <SiteMetricsActionButton title="Export" @click="">
                <template #icon>
                  <svg aria-hidden="true" focusable="false" data-prefix="far" data-icon="file-arrow-down" class="w-4 h-4" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" style="margin-right: 7px;"><path fill="currentColor" d="M48 448L48 64c0-8.8 7.2-16 16-16l160 0 0 80c0 17.7 14.3 32 32 32l80 0 0 288c0 8.8-7.2 16-16 16L64 464c-8.8 0-16-7.2-16-16zM64 0C28.7 0 0 28.7 0 64L0 448c0 35.3 28.7 64 64 64l256 0c35.3 0 64-28.7 64-64l0-293.5c0-17-6.7-33.3-18.7-45.3L274.7 18.7C262.7 6.7 246.5 0 229.5 0L64 0zM216 232c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 102.1-31-31c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l72 72c9.4 9.4 24.6 9.4 33.9 0l72-72c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-31 31L216 232z"></path></svg>
                </template>
              </SiteMetricsActionButton>
              <SiteMetricsActionButton title="Add to Project" @click="">
                <template #icon>
                  <svg aria-hidden="true" focusable="false" data-prefix="fal" data-icon="bookmark" class="w-4 h-4" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" color="#A3A4A4"><path fill="currentColor" d="M0 48C0 21.5 21.5 0 48 0L336 0c26.5 0 48 21.5 48 48l0 441.9c0 12.2-9.9 22.1-22.1 22.1c-4.4 0-8.6-1.3-12.3-3.7L192 403.2 34.4 508.3c-3.6 2.4-7.9 3.7-12.3 3.7C9.9 512 0 502.1 0 489.9L0 48zM48 32c-8.8 0-16 7.2-16 16l0 423.4L183.1 370.7c5.4-3.6 12.4-3.6 17.8 0L352 471.4 352 48c0-8.8-7.2-16-16-16L48 32z"></path></svg>
                </template>
              </SiteMetricsActionButton>
          </div>
        </div>

        <div class="flex  flex-wrap justify-between gap-6">
          <div class="flex flex-col p-2 gap-3 flex-[1] bg-[#16162A] rounded-lg">
            <div class="font-bold">Domain Info</div>
            <div class="flex justify-between ">
              <div class="flex flex-col gap-2 p-4 items-center bg-[#131327] rounded-lg">
                <div class="text-[rgb(163,164,164)] font-semibold text-sm capitalize">BackLinks</div>
                <div class="flex flex-col items-center" v-if="!backlinksInfoLoading ">
                  <button class="text-2xl gap-2 font-semibold hover:underline" @click="routeBackLinks">{{ formatNumber(metrics.domainInfo.backlinks.total) }}</button>
                </div>
                <div class="spinner-border text-primary mt-1" role="status" v-else>
                <span class="visually-hidden">Loading...</span>
              </div>
              </div>
               <div class="flex flex-col gap-2 p-4 items-center bg-[#131327] rounded-lg">
                <div class="text-[rgb(163,164,164)] font-semibold text-sm capitalize">REF.DOMAIN</div>
                <div class="flex flex-col items-center" v-if="!backlinksInfoLoading">
                  <button class="text-2xl gap-2 font-semibold hover:underline" @click="routeRefDomains">{{ formatNumber(metrics.domainInfo.backlinks.referringDomains) }}</button>
                </div>
                <div class="spinner-border text-primary mt-1" role="status" v-else>
                <span class="visually-hidden">Loading...</span>
              </div>
              </div>
               <div class="flex flex-col gap-2 p-4 items-center bg-[#131327] rounded-lg">
                <div class="text-[rgb(163,164,164)] font-semibold text-sm capitalize">Spam Score</div>
                <div class="flex flex-col items-center" v-if="!domainInfoLoading">
                 <button 
                  class="text-2xl gap-2 font-semibold flex items-center" 
                  disabled
                >
                  <div 
                    :class="['w-3 h-3 rounded-full']" 
                    :style="{ backgroundColor: getSpamColor(metrics.domainInfo.trustFlow.spamScore) }">
                  </div>
                  <span>{{ formatNumber(metrics.domainInfo.trustFlow.spamScore) }}</span>
                </button>
                </div>
                <div class="spinner-border text-primary mt-1" role="status" v-else>
                <span class="visually-hidden">Loading...</span>
              </div>
              </div>
           
            </div>
          </div>

    <div class="flex flex-col p-2 gap-3 flex-1 bg-[#16162A] rounded-lg">
  <div class="font-bold">Organic Search</div>
  <div class="flex justify-between">
    <!-- Keywords Card -->
    <div class="flex flex-col gap-2 p-4 items-center bg-[#131327] rounded-lg">
      <div class="text-[rgb(163,164,164)] font-semibold text-sm capitalize">Keywords</div>
      <div class="flex flex-col items-center" v-if="!keywordsLoading">
        <button class="text-2xl gap-2 font-semibold hover:underline" @click="routeToKeywords">
          {{ keywordStats.organic.keywords }}
        </button>
        <div class="text-xs whitespace-nowrap flex font-semibold">
          Top 3: <div class="text-[#34aef3] ml-0.5">{{ keywordStats.organic.top3 }}</div>
        </div>
      </div>
      <div class="spinner-border text-primary mt-1" role="status" v-else>
        <span class="visually-hidden">Loading...</span>
      </div>
    </div>

    <!-- Traffic Card -->
    <div class="flex flex-col gap-2 p-4 items-center bg-[#131327] rounded-lg">
      <div class="text-[rgb(163,164,164)] font-semibold text-sm capitalize">Traffic</div>
      <div class="flex flex-col items-center" v-if="!keywordsLoading">
        <div class="text-2xl gap-2 font-semibold hover:underline">
          {{ formatNumber(keywordStats.organic.traffic) }}
        </div>
        <div class="text-xs whitespace-nowrap flex font-semibold">per month</div>
      </div>
      <div class="spinner-border text-primary mt-1" role="status" v-else>
        <span class="visually-hidden">Loading...</span>
      </div>
    </div>
  </div>
</div>

        </div>
        
        <!-- Historical Metrics Chart with Loading State -->
        <div class="bg-[#16162A] py-6 px-5 flex flex-col  justify-between rounded-xl lg:flex-row">
          <div class="w-full inline-block">
            <div class="flex justify-between items-center flex-wrap">
              <div class="text-lg font-semibold">Historical Metrics</div>
              <div class="flex gap-3 items-center">
                <div class="flex gap-2 items-center">
                  <input 
                    type="date" 
                    v-model="dateFrom" 
                    class="px-2 py-1 text-sm bg-gray-700 text-white border border-gray-600 rounded"
                    @change="updateHistoricalData"
                  />
                  <span class="text-gray-400">to</span>
                  <input 
                    type="date" 
                    v-model="dateTo" 
                    class="px-2 py-1 text-sm bg-gray-700 text-white border border-gray-600 rounded"
                    @change="updateHistoricalData"
                  />
                </div>
              </div>
            </div>
            
            <!-- Loading state for Historical Metrics Chart -->
            <div v-if="historicalMetricsLoading" class="flex items-center justify-center h-[360px] bg-gray-700 rounded-lg mt-4">
  <div class="flex flex-col items-center gap-3">
    <div class="spinner-border text-white" role="status">
      <span class="visually-hidden">Loading...</span>
    </div>
    <span class="text-sm text-gray-300">Gathering Data... please wait</span>
  </div>
</div>

<!-- No data / Error message from API -->
<div v-else-if="historicalError" class="flex items-center justify-center h-[360px] bg-[#18182C] rounded-lg mt-4">
  <span class="text-sm text-gray-200">{{ historicalError }}</span>
</div>
            
            <!-- Chart with data -->
            <TimeSeriesLineChart v-else :series="filteredHistoricalMetric" :height="360" pointField="values"/>
         </div>
        </div>
        <!-- Keywords by Intent Section -->
<!-- Keywords by Intent Section -->
<div class="bg-[#16162A] rounded-xl p-4 mt-6">
  <div class="flex items-center gap-2 mb-4">
    <h3 class="text-lg font-semibold text-gray-100">Keywords by Intent</h3>
    <svg class="w-4 h-4 -mt-2 text-gray-100" fill="currentColor" viewBox="0 0 20 20">
      <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
    </svg>
  </div>

  <!-- Loading state for entire section -->
  <div v-if="keywordsLoading" class="flex items-center justify-center h-64 bg-[#16162A] rounded-lg">
    <div class="flex flex-col items-center gap-3">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
      <span class="text-sm text-gray-600">Loading keywords by intent... please wait</span>
    </div>
  </div>

  <!-- Content when loaded -->
  <div v-else class="flex flex-col lg:flex-row gap-8">
    <!-- Table Section -->
    <div class="flex-1">
      <table class="w-full">
        <thead>
          <tr class="text-sm text-gray-600 border-b !border-gray-800">
            <th class="text-left pb-3 font-bold text-gray-100">SEARCH INTENT</th>
            <th class="text-right pb-3 font-bold text-gray-100">TRAFFIC</th>
            <th class="text-right pb-3 font-bold text-gray-100">KEYWORDS</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="intent in intentData" :key="intent.intent" class="border-b !border-gray-800 last:border-b-0">
            <td class="py-4">
              <div class="flex items-center gap-2">
                <div :class="['w-3 h-3 rounded-full', getIntentColor(intent.intent)]"></div>
                <span class="font-medium text-gray-200">{{ intent.intent }}</span>
              </div>
            </td>
            <td class="text-right py-4 font-medium text-gray-200">{{ formatNumber(intent.traffic) }}</td>
            <td class="text-right py-4">
              <span class="text-blue-600 font-medium">{{ formatNumber(intent.keywords) }}</span>
              <span class="text-gray-200 text-sm ml-1">{{ intent.keywords_percent_str }}</span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Donut Chart Section -->
    <div class="flex justify-center items-center lg:w-80">
      <div class="relative">
        <div id="intent-pie-chart" class="w-64 h-64"></div>
      </div>
    </div>
  </div>
</div>
      </div>
    </template>
    <template #content>
      <div class="flex gap-10">
        <div class="bg-[#16162A] rounded-xl w-[50%] p-3 flex flex-col gap-10 min-h-[600px]">
          <div class="flex flex-col gap-4">
            <div class="text-base font-bold text-gray-100">Organic Position Distribution</div>
            
            <!-- Shimmer loading state for SERP Position Chart -->
            <div v-if="serpPositionLoading" class="h-40 bg-[#18182C] rounded-lg relative overflow-hidden">
              <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/60 to-transparent animate-shimmer"></div>
              <div class="flex items-center justify-center h-full">
                <div class="flex flex-col items-center gap-3">
                  <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                  </div>
                  <span class="text-sm text-gray-600">Gathering data... please wait</span>
                </div>
              </div>
            </div>
            
            <!-- Chart with data -->
            <SERPPositionChartBar v-else :categories="metrics.serpPositions.categories" :values="metrics.serpPositions.values" />
          </div>
          
          <table class="min-w-full table-auto border-separate [border-spacing:0_5px]">
            <thead>
              <tr class="bg-[#18182C] text-xs font-normal text-gray-100">
                <th class="capitalize p-2 rounded-l-sm">KEYWORD</th>
                <th class="capitalize p-2">SEARCH INTENT</th>
                <th class="capitalize p-2">POS.</th>
                <th class="capitalize p-2">MSV</th>
                <th class="capitalize p-2">CPC</th>
                <th class="capitalize p-2 rounded-r-sm">TRAFFIC</th>
              </tr>
            </thead>
            <tbody class="text-xs font-light" v-if="!keywordsLoading">
              <tr v-for="data in displayKeywords" :key="data.keyword" class="hover:bg-blue-500/15 text-gray-100 border-b-1 border-[rgb(247,247,247)]">
                <td class="p-3 rounded-l-sm max-w-[150px] truncate" :title="data.keyword">{{ data.keyword }}</td>
                <td class="flex gap-1 p-3">
                  <div v-for="intent in data.searchIntentDisplay" :key="intent.letter" 
                       :class="[intent.bgClass, intent.textClass, 'p-1 rounded-sm w-6 h-6 text-center text-xs']">
                    {{ intent.letter }}
                  </div>
                </td>
                <td class="p-3">{{ data.position }}</td>
                <td class="p-3">{{ data.msv }}</td>
                <td class="p-3">${{ data.cpc }}</td>
                <td class="p-3 rounded-r-sm">{{ data.traffic }}</td>
              </tr>
            </tbody>
            <tbody v-else>
              <tr v-for="n in 5" :key="n" class="animate-pulse border-b-1 border-[rgb(247,247,247)]">
                <td class="p-3 rounded-l-sm">
                  <div class="h-4 bg-gray-200 rounded w-32"></div>
                </td>
                <td class="p-3">
                  <div class="h-4 bg-gray-200 rounded w-8"></div>
                </td>
                <td class="p-3">
                  <div class="h-4 bg-gray-200 rounded w-6"></div>
                </td>
                <td class="p-3">
                  <div class="h-4 bg-gray-200 rounded w-12"></div>
                </td>
                <td class="p-3">
                  <div class="h-4 bg-gray-200 rounded w-10"></div>
                </td>
                <td class="p-3 rounded-r-sm">
                  <div class="h-4 bg-gray-200 rounded w-8"></div>
                </td>
              </tr>
            </tbody>
          </table>
          <button 
            class="bg-[rgb(45,108,202)] hover:bg-[rgba(45,108,202,0.9)] rounded-md px-5 py-2 text-sm text-white self-start" 
            @click="routeToKeywords"
            :disabled="keywordsLoading"
          >
            View All {{ keywordStats.organic.keywords }} keywords
          </button>
        </div>
        <div class="bg-[#16162A] rounded-xl text-gray-100 w-[50%] p-3 flex flex-col gap-10 min-h-[600px]">
          <div class="flex flex-col gap-4">
            <div class="text-base font-bold ">Organic Competitors</div>
            <!-- Loading state for bubble chart -->
            <div v-if="competitorsLoading" class="flex items-center justify-center h-40 bg-[#16162A] rounded-lg">
              <div class="flex flex-col items-center gap-3">
                <div class="spinner-border text-primary" role="status">
                  <span class="visually-hidden">Loading...</span>
                </div>
                <span class="text-sm text-gray-600">Gathering data... please wait</span>
              </div>
            </div>
            <!-- Bubble chart with data -->
            <IconBubbleChart v-else :items="chartData" />
          </div>
          
          <table class="min-w-full table-auto border-separate [border-spacing:0_5px]">
            <thead>
              <tr class="bg-[#18182C] text-xs font-normal">
                <th class="capitalize p-2 rounded-l-sm">COMPETITOR</th>
                <th class="capitalize p-2">Traffic</th>
                <th class="capitalize p-2">SE KWS</th>
                <th class="capitalize p-2">COMMON KWS</th>
                <th class="capitalize p-2 rounded-r-sm">COMP LEVEL</th>
              </tr>
            </thead>
            <tbody class="text-xs font-light" v-if="!competitorsLoading">
              <tr v-for="data in metrics.competitors.data" :key="data.domain" class="hover:bg-blue-500/15">
                <td class="p-3 rounded-l-sm">
                  <a :href="data.url" class="text-blue-500 hover:underline">{{ data.domain }}</a>
                </td>
                <td class="p-3">{{ data.trafficDisplay }}</td>
                <td class="p-3">{{ data.seKwsDisplay }}</td>
                <td class="p-3">{{ data.commonKws }}</td>
                <td class="p-3 rounded-r-sm flex items-center gap-1"> 
                  <CircularProgress :score="data.compLevel*100" score-color="#1890ff" :stroke-width="4" :size="24"/>
                  <div>{{ data.compLevelDisplay }}</div>
                </td>
              </tr>
            </tbody>
            <!-- Loading state -->
            <tbody v-if="competitorsLoading">
              <tr v-for="n in 5" :key="n" class="border-b animate-pulse">
                <td class="p-3 rounded-l-sm">
                  <div class="h-4 w-32 bg-gray-200 rounded"></div>
                </td>
                <td class="p-3">
                  <div class="h-4 w-12 bg-gray-200 rounded"></div>
                </td>
                <td class="p-3">
                  <div class="h-4 w-16 bg-gray-200 rounded"></div>
                </td>
                <td class="p-3">
                  <div class="h-4 w-12 bg-gray-200 rounded"></div>
                </td>
                <td class="p-3 rounded-r-sm">
                  <div class="h-4 w-20 bg-gray-200 rounded"></div>
                </td>
              </tr>
            </tbody>
          </table>
          <button 
            class="bg-[rgb(45,108,202)] hover:bg-[rgba(45,108,202,0.9)] rounded-md px-5 py-2 text-sm text-white self-start" 
            @click="routeCompetitors"
            :disabled="competitorsLoading"
            :class="{ 'opacity-50 cursor-not-allowed': competitorsLoading }"
          >
            View All {{ metrics.competitors.totalCompetitors }} Competitors
          </button>
        </div>
      </div>
      <div>

        <!--Backlinks table-->
        <div class="bg-[#16162A] rounded-2xl shadow-sm p-4 w-full my-4">
          <!-- Header -->
          <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-semibold text-gray-100 flex items-center">
              Backlinks
              <svg class="w-4 h-4 ml-1 text-gray-100" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10 2a8 8 0 100 16 8 8 0 000-16zM9 5h2v2H9V5zm0 4h2v6H9V9z"/>
              </svg>
            </h2>
          </div>

          <!-- Table -->
          <div class="overflow-x-auto">
            <table class="min-w-full text-left border-collapse">
              <thead>
                <tr class="text-sm text-gray-100 border-b">
                  <th class="pb-2">Referring Page Title /<br>Referring Page URL</th>
                  <th class="pb-2">Anchor Text /<br>Link URL</th>
                </tr>
              </thead>
              <tbody class="text-sm text-gray-100" v-if="!backlinksTableLoading">
                <tr v-for="(row, index) in backlinksdata" :key="index" class="border-b">
                  <!-- Referring page -->
                  <td class="py-3 pr-4">
                    <div>{{ row.anchor }}</div>
                    <a :href="row.source_page" target="_blank" class="text-blue-600 hover:underline">
                      {{ row.source_page }}
                    </a>
                  </td>

                  <!-- Anchor text -->
                  <td class="py-3">
                    <div>{{ row.type }}</div>
                    <a :href="row.target_url" target="_blank" class="text-blue-600 hover:underline">
                      {{ row.target_url }}
                    </a>
                  </td>
                </tr>
              </tbody>
              <tbody v-if="backlinksTableLoading">
                <tr v-for="n in 5" :key="n" class="border-b animate-pulse">
                  <!-- Referring page loader -->
                  <td class="py-3 pr-4">
                    <div class="h-4 bg-gray-200 rounded w-48 mb-2"></div>
                    <div class="h-3 bg-gray-200 rounded w-64"></div>
                  </td>

                  <!-- Anchor text loader -->
                  <td class="py-3">
                    <div class="h-4 bg-gray-200 rounded w-28 mb-2"></div>
                    <div class="h-3 bg-gray-200 rounded w-40"></div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Button -->
          <div class="mt-4">
            <button 
            @click="routeBackLinks"
            :disabled="backlinksTableLoading"
            class="mt-3 btn btn-sm px-4 py-2 bg-[rgb(45,108,202)] hover:bg-[rgba(45,108,202,0.98)] text-white self-start text-sm font-medium"
            style="background-color: rgb(45,108,202) !important;"
            :class="{ 'opacity-50 cursor-not-allowed': backlinksTableLoading }"
          >
            View all Backlinks
          </button>
          </div>
        </div>
      </div>
      <div class="grid gap-4 w-full my-6 grid-cols-[repeat(auto-fit,minmax(320px,1fr))]">
        <!-- Top Anchors -->
        <div class="bg-[#16162A] rounded-2xl shadow-md p-4 text-gray-100 overflow-x-auto">
          <h3 class="text-lg font-semibold mb-3">Top Anchors</h3>
          <table class="w-full text-sm text-left">
            <thead>
              <tr class="border-b text-gray-100">
                <th class="pb-2">Anchor Text</th>
                <th class="pb-2 text-center"># DOMAINS</th>
                <th class="pb-2 text-center"># BACKLINKS</th>
              </tr>
            </thead>
            <tbody v-if="!isAnchorsLoading">
              <tr v-for="(row, index) in topAnchors" :key="index" class="border-b">
                <td class="py-2" :class="{ 'italic text-gray-100': row.anchor === 'Empty Anchor' }">
                  {{ row.anchor ?? "-" }}
                </td>
                <td class="text-center">{{ row.ref_domains_count ?? "-" }}</td>
                <td class="text-blue-600 text-center">{{ row.backlinks_count ?? "-" }}</td>
              </tr>
            </tbody>
            <tbody v-else>
              <tr v-for="n in 5" :key="n" class="border-b animate-pulse">
                <!-- Anchor text loader -->
                <td class="py-2">
                  <div class="h-4 w-32 bg-gray-200 rounded"></div>
                </td>

                <!-- Domains loader -->
                <td>
                  <div class="h-4 w-12 bg-gray-200 rounded"></div>
                </td>

                <!-- Backlinks loader -->
                <td>
                  <div class="h-4 w-20 bg-gray-200 rounded"></div>
                </td>
              </tr>
            </tbody>
          </table>
          <button 
            @click="routeAnchors"
            :disabled="isAnchorsLoading"
            class="mt-3 btn btn-sm px-4 py-2 bg-[rgb(45,108,202)] hover:bg-[rgba(45,108,202,0.9)]  text-white self-start text-sm font-medium"
            style="background-color: rgb(45,108,202) !important;"
            :class="{ 'opacity-50 cursor-not-allowed': isAnchorsLoading }"
          >
            View all Anchors
          </button>
        </div>

        <!-- Referring Domains -->
        <div class="bg-[#16162A] rounded-2xl shadow-md p-4 text-gray-100 overflow-x-auto">
          <h3 class="text-lg font-semibold mb-3">Referring Domains</h3>
          <table class="w-full text-sm text-left">
            <thead>
              <tr class="border-b text-gray-100">
                <th class="pb-2">Domain</th>
                <th class="pb-2 text-center"># BACKLINKS</th>
              </tr>
            </thead>
            <tbody v-if="!referringDomainsLoading">
              <tr v-for="(row, index) in referringDomains" :key="index" class="border-b">
                <td class="py-2">{{ row.domain }}</td>
                <td class="text-blue-600 text-center">{{ row.backlinks }}</td>
              </tr>
            </tbody>
            <tbody v-else>
              <tr v-for="n in 5" :key="n" class="border-b animate-pulse">
                <!-- Anchor text loader -->
                <td class="py-2">
                  <div class="h-4 w-32 bg-gray-200 rounded"></div>
                </td>

                <!-- Backlinks loader -->
                <td>
                  <div class="h-4 w-20 bg-gray-200 rounded"></div>
                </td>
              </tr>
            </tbody>
          </table>
          <button 
            @click="routeRefDomains"
            :disabled="referringDomainsLoading"
            class="mt-3 btn btn-sm px-4 py-2 bg-[rgb(45,108,202)] hover:bg-[rgba(45,108,202,0.9)] text-white self-start text-sm font-medium"
            style="background-color: rgb(45,108,202) !important;"
            :class="{ 'opacity-50 cursor-not-allowed': referringDomainsLoading }"
          >
            View all Domains
          </button>
        </div>

        <!-- Indexed Pages -->
        <div class="bg-[#16162A] rounded-2xl shadow-md p-4 text-gray-100 overflow-x-auto">
          <h3 class="text-lg font-semibold mb-3">Indexed Pages</h3>
          <table class="w-full text-sm text-left">
            <thead>
              <tr class="border-b text-gray-100">
                <th class="pb-2">Page</th>
                <th class="pb-2 text-center"># BACKLINKS</th>
              </tr>
            </thead>
            <tbody v-if="!indexPageLoading">
              <tr v-for="(row, index) in indexedPages" :key="index" class="border-b">
                <td class="py-2 truncate max-w-xs">
                  <a :href="row.page" target="_blank" class="">
                    {{ row.url ?? "-" }}
                  </a>
                </td>
                <td class="text-center">{{ row.backlinks ?? "-" }}</td>
              </tr>
            </tbody>
            <tbody v-else>
              <tr v-for="n in 5" :key="n" class="border-b animate-pulse">
                <!-- Anchor text loader -->
                <td class="py-2">
                  <div class="h-4 w-32 bg-gray-200 rounded"></div>
                </td>

                <!-- Backlinks loader -->
                <td>
                  <div class="h-4 w-20 bg-gray-200 rounded"></div>
                </td>
              </tr>
            </tbody>
          </table>
          <button 
            @click="routeIndexPages"
            :disabled="indexPageLoading"
            class="mt-3 btn btn-sm px-4 py-2 bg-[rgb(45,108,202)] hover:bg-[rgba(45,108,202,0.9)] text-white self-start text-sm font-medium"
            style="background-color: rgb(45,108,202) !important;"
            :class="{ 'opacity-50 cursor-not-allowed': indexPageLoading }"
          >
            View all Indexed Pages
          </button>
        </div>
      </div>
    </template>
  </OverlappingContentWrapper>
</template>
<script setup>
import { defineComponent, reactive, computed, watch, ref, onMounted, onUnmounted } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import OverlappingContentWrapper from '../../common/OverlappingContentWrapper.vue';
import TimeSeriesLineChart from '../../common/TimeSeriesLineChart.vue';
import TimeSeriesStackedBar from '../../common/TimeSeriesStackedBar.vue';
import SERPPositionChartBar from '../../common/SERPPositionChartBar.vue';
import CircularProgress from '../../svg/CircularProgress.vue';
import IconBubbleChart from '../../common/IconBubbleChart.vue';
import { useAuthStore } from '../../../store/auth'
import countriesJson from '../../assets/country.json'
import ApexCharts from 'apexcharts'
import { nextTick } from 'vue'
import { useSiteMatrics } from '../../../../js/store/siteMatrics'


// Helper function to extract clean domain from URL
const extractDomain = (url) => {
  if (!url) return ''
  
  // Remove protocol (http:// or https://)
  let domain = url.replace(/^https?:\/\//, '')
  
  // Remove www. prefix
  domain = domain.replace(/^www\./, '')
  
  // Remove trailing slash and any path
  domain = domain.split('/')[0]
  
  // Remove port if present
  domain = domain.split(':')[0]
  
  return domain.toLowerCase()
}

const pieChart = ref(null)

// Use authStore directly like pages file
const authStore = useAuthStore()
const router = useRouter()
const backlinks = ref();
const backlinksTableLoading = ref(false)
const topAnchors = ref([])
const isAnchorsLoading = ref(false)
const referringDomains = ref([])
const referringDomainsLoading = ref(false)
const indexedPages = ref([])
const indexPageLoading = ref(false)
const competitorsLoading = ref(false)
const keywordsLoading = ref(false)
const historicalError = ref(null)
const siteMatrics = useSiteMatrics();
const domainInfoLoading = ref(false);
const backlinksInfoLoading = ref(false);


// Add loading states for charts
const historicalMetricsLoading = ref(true)
const keywordPositionLoading = ref(true)
const serpPositionLoading = ref(true)

// Use authStore like pages file
const keywordSearchForm = reactive({
  domain: authStore?.user?.project_url || 'https://podium.com',
  country: { name: 'United States', iso2: 'US', dialCode: '+1', flag: '🇺🇸' },
})

const keywordStats = reactive({
  organic: {
    keywords: 0,
    traffic: 0,
    trafficCost: 0,
    top3: 0,
  }
})

const displayKeywords = ref([])
const intentData = ref([])
const totalKeywords = ref(0)

const countries = computed(()=>countriesJson.reduce((acc,word)=> {
  acc[word.name]=word.flag
  return acc
},{}))

// Helper functions from keywords page
const formatNumber = (value) => {
  if (value < 0) return 0
  const num = Number(value || 0)
  if (num >= 1000000) {
    return (num / 1000000).toFixed(1).replace('.0', '') + 'M'
  } else if (num >= 1000) {
    return (num / 1000).toFixed(1).replace('.0', '') + 'K'
  }
  return num.toString()
}

const formatSearchIntentWithColors = (intents) => {
  if (!intents) return []
  
  const intentColors = {
    'I': { bg: 'bg-blue-100', text: 'text-blue-800' },
    'C': { bg: 'bg-green-100', text: 'text-green-800' },
    'N': { bg: 'bg-purple-100', text: 'text-purple-800' },
    'T': { bg: 'bg-orange-100', text: 'text-orange-800' }
  }
  
  const intentArray = Array.isArray(intents) ? intents : [intents]
  
  return intentArray
    .filter(intent => intent)
    .map(intent => {
      const str = String(intent).toLowerCase()
      const letter = str.charAt(0).toUpperCase()
      const colors = intentColors[letter] || { bg: 'bg-gray-100', text: 'text-gray-800' }
      
      return {
        letter,
        bgClass: colors.bg,
        textClass: colors.text
      }
    })
}

const getSearchEngine = (countryCode) => {
  const map = {
    US: 'g_us', GB: 'g_uk', CA: 'g_ca', AU: 'g_au', DE: 'g_de', FR: 'g_fr', ES: 'g_es', IT: 'g_it',
    NL: 'g_nl', SE: 'g_se', DK: 'g_dk', NO: 'g_no', FI: 'g_fi', BR: 'g_br', MX: 'g_mx', AR: 'g_ar',
    IN: 'g_in', SG: 'g_sg', MY: 'g_my', TH: 'g_th', ID: 'g_id', PH: 'g_ph', VN: 'g_vn', JP: 'g_jp',
    KR: 'g_kr', TW: 'g_tw', HK: 'g_hk', CN: 'g_cn', ZA: 'g_za', EG: 'g_eg', KE: 'g_ke', NG: 'g_ng',
    RU: 'g_ru', UA: 'g_ua', PL: 'g_pl', CZ: 'g_cz', HU: 'g_hu', RO: 'g_ro', GR: 'g_gr', PT: 'g_pt',
    TR: 'g_tr', IL: 'g_il', AE: 'g_ae', SA: 'g_sa'
  }
  return map[countryCode] || 'g_us'
}

// Fetch keywords - NO LOCAL STORAGE
const fetchKeywordsForOverview = async () => {
  console.log('fetchKeywordsForOverview called')
  keywordsLoading.value = true
  serpPositionLoading.value = true
  keywordPositionLoading.value = true
  
  try {
    // Extract domain from the raw project_url before using it
    const cleanDomain = extractDomain(keywordSearchForm.domain)
    console.log('Original keywordSearchForm.domain:', keywordSearchForm.domain)
    console.log('Cleaned domain for keywords API:', cleanDomain)
    
    if (!cleanDomain) {
      console.error('No clean domain available')
      return
    }

    // Make API call - NO CACHE CHECK
    const token = localStorage.getItem('token')
    const payload = {
      domain: cleanDomain,
      se: getSearchEngine(keywordSearchForm.country?.iso2 || 'US'),
      page: 1,
      size: 50,
      user_id: authStore.user?.id 
    }

    console.log('Keywords API Payload:', payload)

    const response = await axios.post('/api/site_metrics/get_keywords', payload, {
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${token}`
      }
    })

    console.log('Keywords API Response:', response.data)

    // Update stats from API response
    if (response.data.metrics) {
      keywordStats.organic.keywords = Number(response.data.metrics.organicKeywords || 0)
      keywordStats.organic.traffic = Number(response.data.metrics.organicTraffic || 0)
      keywordStats.organic.trafficCost = Number(response.data.metrics.organicTrafficCost || 0)
      
      // Update position distribution stats
      keywordStats.organic.top3 = Number(response.data.metrics.top3 || 0)
      keywordStats.organic.top4to10 = Number(response.data.metrics['top4-10'] || 0)
      keywordStats.organic.top11to20 = Number(response.data.metrics['top11-20'] || 0)
      keywordStats.organic.top21to50 = Number(response.data.metrics['top21-50'] || 0)
      keywordStats.organic.top51to100 = Number(response.data.metrics['top51-100'] || 0)
      
      // Update keyword position chart data
      updateKeywordPositionChart(response.data.metrics)
    }

    // Update intent data from API response
    if (response.data.intent_data) {
      intentData.value = response.data.intent_data.rows || []
      totalKeywords.value = response.data.intent_data.total?.keywords || 0
      
      // Wait for DOM update then render chart
      setTimeout(() => {
        renderPieChart()
      }, 100)
    }

    // Update display keywords for the table (first 5 for overview)
    if (response.data.organic && response.data.organic.length > 0) {
      displayKeywords.value = response.data.organic.slice(0, 5).map(keyword => ({
        keyword: keyword.keyword,
        searchIntentDisplay: formatSearchIntentWithColors(keyword.intents || keyword.intent),
        position: keyword.position || '-',
        msv: formatNumber(keyword.volume || 0),
        cpc: Number(keyword.cpc || 0).toFixed(2),
        traffic: formatNumber(keyword.traffic || 0)
      }))
    }

    // Update position distribution for chart
    if (response.data.metrics) {
      metrics.serpPositions.values = [
        Number(response.data.metrics.top3 || 0),
        Number(response.data.metrics['top4-10'] || 0),
        Number(response.data.metrics['top11-20'] || 0),
        Number(response.data.metrics['top21-30'] || 0),
        Number(response.data.metrics['top31-40'] || 0),
        Number(response.data.metrics['top41-50'] || 0),
        Number(response.data.metrics['top51-100'] || 0)
      ]
    }

  } catch (err) {
    console.error('Failed to fetch keywords for overview:', err)
  } finally {
    keywordsLoading.value = false
    serpPositionLoading.value = false
    keywordPositionLoading.value = false
  }
}

const pieChartOptions = computed(() => {
  if (!intentData.value?.length) return null
  
  return {
    series: intentData.value.map(intent => parseInt(intent.keywords)),
    chart: {
      width: 280,
      type: 'donut',
    },
    labels: intentData.value.map(intent => intent.intent),
    colors: ['#a855f7', '#f97316', '#22c55e', '#ef4444'],
    legend: {
      position: 'bottom',
      fontSize: '12px'
    },
    dataLabels: {
      enabled: true,
    },
    responsive: [{
      breakpoint: 480,
      options: {
        chart: {
          width: 200
        }
      }
    }]
  }
})

const renderPieChart = async () => {
  console.log('renderPieChart called')
  
  if (!intentData.value?.length) {
    console.log('No intent data available')
    return
  }
  
  await nextTick()
  
  const chartElement = document.querySelector("#intent-pie-chart")
  
  if (!chartElement) {
    console.log('Chart element not found')
    return
  }
  
  // Destroy existing chart
  if (pieChart.value) {
    pieChart.value.destroy()
    pieChart.value = null
  }
  
  const options = pieChartOptions.value
  if (options) {
    pieChart.value = new ApexCharts(chartElement, options)
    await pieChart.value.render()
    console.log('Chart rendered successfully')
  }
}

const getIntentColor = (intent) => {
  const colors = {
    'Informational': 'bg-purple-500',
    'Navigational': 'bg-orange-500', 
    'Commercial': 'bg-green-500',
    'Transactional': 'bg-red-500'
  }
  return colors[intent] || ''
}

// Function to update keyword position chart with real data
const updateKeywordPositionChart = (metrics) => {
  const currentDate = new Date().toISOString().split('T')[0]
  
  metrics.keywordPosition = [
    {
      label: 'Top 1-3',
      color: '#fbbf24',
      data: [{ x: currentDate, y: Number(metrics.top3 || 0) }]
    },
    {
      label: 'Position 4 - 10',
      color: '#f87171',
      data: [{ x: currentDate, y: Number(metrics['top4-10'] || 0) }]
    },
    {
      label: 'Position 11 - 20',
      color: '#fb7185',
      data: [{ x: currentDate, y: Number(metrics['top11-20'] || 0) }]
    },
    {
      label: 'Position 21 - 50',
      color: '#60a5fa',
      data: [{ x: currentDate, y: Number(metrics['top21-50'] || 0) }]
    },
    {
      label: 'Position 51 - 100',
      color: '#6366f1',
      data: [{ x: currentDate, y: Number(metrics['top51-100'] || 0) }]
    }
  ]
}

// Route to keywords page
const routeToKeywords = () => {
  router.push({
    path: '/dashboard/site-metrics/keywords',
    query: {
      domain: keywordSearchForm.domain,
      country: keywordSearchForm.country.iso2,
      type: 'organic'
    }
  })
}

// Fetch historical metrics - NO LOCAL STORAGE
const loadHistoricalMetrics = async () => {
  historicalMetricsLoading.value = true
  historicalError.value = null

  try {
    const cleanDomain = extractDomain(keywordSearchForm.domain)
    const token = localStorage.getItem('token')
    const payload = {
      domain: cleanDomain,
      se: getSearchEngine(keywordSearchForm.country?.iso2 || 'US'),
      page: 1,
      size: 100,
      sort: { date: "desc" },
      filters: { 
        date_from: dateFrom.value, 
        date_to: dateTo.value 
      }
    }

    const response = await axios.post('/api/site_metrics/get_keywords_history', payload, {
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${token}`
      }
    })

    // Success path with real data
    if (response.data?.ok && response.data?.data) {
      const historicalData = response.data.data.data || []
      if (historicalData.length === 0) {
        historicalError.value = response.data?.message || 'Data not found'
        metrics.historicalMetric = []
        filteredHistoricalMetric.value = []
      } else {
        const keywordsSeries = {
          label: 'Organic Keywords',
          color: '#3b82f6',
          values: historicalData.map(item => ({ x: item.date, y: item.keywords }))
        }
        const trafficSeries = {
          label: 'Organic Traffic',
          color: '#c084fc',
          values: historicalData.map(item => ({ x: item.date, y: item.traff }))
        }
        metrics.historicalMetric = [keywordsSeries, trafficSeries]
        filteredHistoricalMetric.value = metrics.historicalMetric
      }
    } else {
      historicalError.value = response.data?.message || 'Data not found'
      metrics.historicalMetric = []
      filteredHistoricalMetric.value = []
    }
  } catch (error) {
    historicalError.value = error?.response?.data?.message || error.message || 'Failed to load data'
    metrics.historicalMetric = []
    filteredHistoricalMetric.value = []
  } finally {
    historicalMetricsLoading.value = false
  }
}

const updateHistoricalData = () => {
  loadHistoricalMetrics()
}

onMounted(async () => {

   keywordsLoading.value = true
  indexPageLoading.value = true
  referringDomainsLoading.value = true
  backlinksTableLoading.value = true
  isAnchorsLoading.value = true
  competitorsLoading.value = true

  // Update metrics domain for competitor API using authStore
  metrics.domain = authStore?.user?.project_url || 'https://podium.com'

  // Start loading historical metrics
  loadHistoricalMetrics()

  // Call each API individually with error handling
  domainInfoLoading.value = true
  backlinksInfoLoading.value = true
  try {
    if(!siteMatrics.getBacklinkScore && !siteMatrics.getRefDomain){
      await getSiteMatriceData()
    }else{
      metrics.domainInfo.backlinks.total = siteMatrics.getBacklinkScore
      metrics.domainInfo.backlinks.referringDomains = siteMatrics.getRefDomain
    }
  } catch (error) {
    console.error('Error loading site metrics data:', error)
  }
  backlinksInfoLoading.value = false
  
  try {
    if(!siteMatrics.getSpamScore){
      await getSpamScore()
    }else{
      metrics.domainInfo.trustFlow.spamScore = siteMatrics.getSpamScore
    }
  } catch (error) {
    console.error('Error loading spam score:', error)
  }
  domainInfoLoading.value = false
  try {
    let rows = []

    if (siteMatrics.getBacklinkMetricsData.length === 0) {
      rows = await getSiteMatriceBackLinks()
    } else {
      rows = siteMatrics.getBacklinkMetricsData
    }
    const filteredRows = rows.filter(
      (row) =>
        row.anchor &&
        row.type &&
        row.target_url &&
        row.domain_from
    )

    backlinksdata.value = filteredRows
      .sort((a, b) => b.rank - a.rank)
      .slice(0, 5)

    backlinksTableLoading.value = false
  } catch (error) {
    console.error("Error loading backlinks:", error)
  }

  
try {
  let rows = []

  if (siteMatrics.getTopAnchors.length === 0) {
    rows = await getAnchorsData()
  } else {
    rows = siteMatrics.getTopAnchors
  }

  const filteredRows = rows.filter(
    (row) =>
      row.anchor &&
      row.backlinks_count != null &&
      row.ref_domains_count != null
  )

  topAnchors.value = filteredRows
    .sort((a, b) => b.backlinks_count - a.backlinks_count)
    .slice(0, 5)

  isAnchorsLoading.value = false
} catch (error) {
  console.error("Error loading anchors:", error)
}

  
try {
  let rows = []

  if (siteMatrics.getReferringDomains.length === 0) {
    rows = await getReferringDomain()
  } else {
    rows = siteMatrics.getReferringDomains
  }

  const filteredRows = rows.filter(
    (row) => row.domain && row.backlinks != null
  )

  referringDomains.value = filteredRows
    .sort((a, b) => b.authority - a.authority)
    .slice(0, 5)

  referringDomainsLoading.value = false
} catch (error) {
  console.error("Error loading referring domains:", error)
}

  
try {
  let rows = []

  if (siteMatrics.getIndexedPages.length === 0) {
    rows = await getIndexdPagesData()
  } else {
    rows = siteMatrics.getIndexedPages
  }

  const filteredRows = rows.filter(
    (row) => row.matched_page && row.backlinks != null
  )

  indexedPages.value = filteredRows
    .sort((a, b) => b.backlinks - a.backlinks)
    .slice(0, 5)

  indexPageLoading.value = false
} catch (error) {
  console.error("Error loading indexed pages:", error)
}

  
  try {
    await getCompetitorsData()
  } catch (error) {
    console.error('Error loading competitors:', error)
  }

  // Fetch keywords for overview
  try {
    console.log('About to call fetchKeywordsForOverview')
    await fetchKeywordsForOverview()
    console.log('fetchKeywordsForOverview completed')
  } catch (error) {
    console.error('Error loading keywords:', error)
    keywordsLoading.value = false 
  }
})

onUnmounted(() => {
  if (pieChart.value) {
    pieChart.value.destroy()
  }
})

const backlinksdata = ref([]);

// All API functions use authStore
const getSiteMatriceData = async () => {
  const token = localStorage.getItem('token');
  
  const cleanDomain = extractDomain(authStore?.user?.project_url)
  console.log('Original project_url:', authStore?.user?.project_url)
  console.log('Cleaned domain for backlinks-summary API:', cleanDomain)
  
  const response = await fetch('/api/site-metrics/backlinks-summary', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${token}`
    },
    body: JSON.stringify({domain: cleanDomain})
  });

  const data = await response.json();
  backlinks.value = data.data
  metrics.domainInfo.backlinks.total = backlinks.value.backlinks
  metrics.domainInfo.backlinks.referringDomains = backlinks.value.referring_domains
  siteMatrics.setBacklinkScore(metrics.domainInfo.backlinks.total);
  siteMatrics.setRefDomain(metrics.domainInfo.backlinks.referringDomains);
  return backlinks.value
}

const getSpamScore = async () => {
  const token = localStorage.getItem('token');
  
  const cleanDomain = extractDomain(authStore?.user?.project_url)
  
  const response = await fetch('/api/get-spam-score', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${token}`
    },
    body: JSON.stringify({domain: cleanDomain}) 
  });

  const data = await response.json();
  metrics.domainInfo.trustFlow.spamScore = data.spam_score
  siteMatrics.setSpamScore(data.spam_score);

}

// Fetch competitors - NO LOCAL STORAGE
const getCompetitorsData = async () => {
  competitorsLoading.value = true
  
  try {
    const cleanDomain = extractDomain(metrics.domain)
    console.log('Original metrics.domain:', metrics.domain)
    console.log('Cleaned domain for competitors API:', cleanDomain)
    
    if (!cleanDomain) {
      console.error('No clean domain available for competitors')
      return
    }

    // Make API call - NO CACHE CHECK
    const token = localStorage.getItem('token')
    const payload = {
      domain: cleanDomain,
      se: getSearchEngine(metrics.country?.iso2 || 'US'),
      size: 100,
      page: 1,
      debug: false,
     user_id: authStore.user?.id
    }

    console.log('Competitors API Payload:', payload)

    const res = await axios.post('/api/site_metrics/competitors', payload, {
      headers: { 'Content-Type': 'application/json', Authorization: `Bearer ${token}` }
    })
    
    console.log('Competitors API Response:', res.data)
    
    const competitors = res.data?.organic?.competitors || []
    
    // Update metrics with the raw data (first 5 for overview)
    metrics.competitors.data = competitors.slice(0, 5).map(competitor => ({
      domain: competitor.domain,
      url: `https://${competitor.domain}`,
      traffic: competitor.traffic || 0,
      trafficDisplay: formatNumber(competitor.traffic || 0),
      seKws: competitor.se_keywords || 0,
      seKwsDisplay: formatNumber(competitor.se_keywords || 0),
      commonKws: competitor.common_keywords || 0,
      compLevel: (competitor.competition_level || 0) / 100,
      compLevelDisplay: `${Math.round(competitor.competition_level || 0)}%`
    }))
    
    metrics.competitors.totalCompetitors = competitors.length
    
  } catch (error) {
    console.error('Error fetching competitors:', error)
  } finally {
    competitorsLoading.value = false
  }
}

// Bubble chart data computed property
const chartData = computed(() => {
  if (!metrics.competitors.data?.length) return []
  return metrics.competitors.data.slice(0, 6).map(competitor => ({
    website: competitor.url,
    organic_keywords: competitor.seKws,
    organic_traffic: competitor.traffic,
    common_keywords: competitor.commonKws,
    traffic_cost: competitor.traffic_cost || 0,
    iconUrl: `https://www.google.com/s2/favicons?domain=${competitor.domain}&sz=64`
  }))
})

const getFlag = (name) => {
  return countries.value[name] ?? ""
}

const getSpamColor = (value) => {
  return value > 60 ? 'red' : value > 30 ? 'yellow' : 'green'  
}

const routeBackLinks = () => {
  router.push('/dashboard/site-metrics/backlinks')
}

const routeAnchors = () => {
  router.push('/dashboard/site-metrics/anchors')
}

const routeIndexPages = () => {
  router.push('/dashboard/site-metrics/index-pages')
}

const routeCompetitors = () => {
  router.push({
    path: '/dashboard/site-metrics/competitors',
    query: {
      domain: metrics.domain,
      country: metrics.country.iso2,
      use_db: 1,
      refresh: 1
    }
  })
}

const routeRefDomains = () => {
  router.push('/dashboard/site-metrics/ref-domains')
}

const SiteMetricsActionButton = defineComponent({
  name: 'SiteMetricsActionButton',
  props: { title: { type: String, required: true } },
  emits: ['click'],
  template: `
    <button
      class="relative border rounded-md py-2 px-3 flex justify-center items-center gap-1 bg-[rgba(78,81,86,0.1)] group hover:bg-[rgba(232,232,232,0.18)] text-sm font-normal border-[rgba(232,232,232,0.1)] whitespace-nowrap"
      @click="$emit('click')"
    >
      <slot name="icon"></slot>
      <span>{{ title }}</span>
    </button>
  `,
})

// Use authStore consistently
const metrics = reactive({
  domain: authStore?.user?.project_url || 'https://podium.com',
  country: {name: 'United States', iso2: 'US', dialCode: '+1', flag: '🇺🇸'},
  queryType: "Domain",
  used: 122,
  quota: 500,
  stats: {
    competitors: '',
    keywords: '',
    traffic: '',
    trafficCost: ''
  },
  title: computed(() => {
    const domain = extractDomain(authStore?.user?.project_url)
    return ` ${domain}`
  }),
  domainInfo: {
    domainPower: { score: 19, dr: 73, da: 15, isNew: true },
    urlRating: 40,
    backlinks: {
      total: "",
      referringDomains: "",
    },
    trustFlow: { score: 27, citationFlow: 40, spamScore: "" }
  },
  organic: {
    keywords: { total: 2, top3: 1 },
    traffic: { perMonth: 15 }
  },
  countryDistribution: [
    { label: "United States", code: "US", kws: 35, traffic: 885 },
    { label: "Canada", code: "CA", kws: 4, traffic: 38 },
    { label: "United Kingdom", code: "GB", kws: 2, traffic: 27 },
    { label: "Australia", code: "AU", kws: 2, traffic: 15 },
    { label: "Others", code: "OTHER", kws: 8, traffic: 8 }
  ],
  historicalMetric: [],
  keywordPosition: [
    { label: 'Top 3', color: '#fbbf24', data: [{ x: '2025-11-01', y: 2 }, { x: '2025-12-01', y: 2 }] },
    { label: 'Position 4 - 10', color: '#f87171', data: [{ x: '2012-10-01', y: 1 }, { x: '2025-11-01', y: 1 }, { x: '2025-12-01', y: 1 }] },
    { label: 'Position 11 - 20', color: '#fb7185', data: [{ x: '2025-11-01', y: 1 }, { x: '2025-12-01', y: 1 }] },
    { label: 'Position 21 - 50', color: '#60a5fa', data: [{ x: '2025-10-01', y: 1 }, { x: '2025-11-01', y: 1 }] },
    { label: 'Position 51 - 100', color: '#6366f1', data: [{ x: '2025-10-01', y: 1 }] },
    { label: 'SERP Features', color: '#a855f7', data: [{ x: '2025-12-01', y: 2 }] }
  ],
  serpFeature: [
    { label: 'Knowledge Panel', value: 10, total: 20 },
    { label: 'Feature Video', value: 3, total: 4 },
    { label: 'Feature Snippet', value: 1, total: 1 },
    { label: 'Image', value: 2, total: 3 },
    { label: 'Video Carousel', value: 3, total: 3 },
    { label: 'People Also Ask', value: 1, total: 10 },
    { label: 'FAQs', value: 4, total: 8 },
    { label: 'Local Pack', value: 3, total: 4 },
    { label: 'Top Stories', value: 0, total: 2 },
    { label: 'Image Pack', value: 0, total: 4 },
    { label: 'AI Overview', value: 1, total: 4 },
    { label: 'Sitelinks', value: 1, total: 2 },
    { label: 'Reviews', value: 5, total: 10 },
    { label: 'Videos', value: 2, total: 8 },
  ],
  serpPositions: {
    categories: ['1-3', '4-10', '11-20', '21-30', '31-40', '41-50', '51-100'],
    values: [1, 1, 0, 0, 0, 0, 0]
  },
  competitors: {
    totalCompetitors: 0,
    data: []
  }
})

const filteredHistoricalMetric = ref(metrics.historicalMetric)

// Date range variables
const dateFrom = ref('2024-01-15')
const dateTo = ref('2025-06-04')

const worldWideKws = computed(() => metrics.countryDistribution.reduce((acc, word) => acc += word.kws, 0))
const worldWideTraffic = computed(() => metrics.countryDistribution.reduce((acc, word) => acc += word.traffic, 0))

const handleSearch = ({ domain, country, queryType }) => {
  // Do your API call here
}

const domainTypeOptions = ['Domain', 'Subdomain', 'URL', 'Prefix'];

const getSiteMatriceBackLinks = async () => {
  backlinksTableLoading.value = true
  const token = localStorage.getItem('token');
  
  const cleanDomain = extractDomain(authStore?.user?.project_url)
  console.log('Cleaned domain for backlinks API:', cleanDomain)
  
  const response = await fetch('/api/site-metrics/backlink', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${token}`
    },
    body: JSON.stringify({ domain: cleanDomain })
  });

  const data = await response.json();
  // backlinksdata.value = data.rows
  // .sort((a, b) => b.rank - a.rank)
  // .slice(0, 5);
  backlinksTableLoading.value = false
  siteMatrics.setBacklinkMetricsData(data.rows)
  return data.rows;
};

const getAnchorsData = async () => {
  isAnchorsLoading.value = true;
  const token = localStorage.getItem('token');
  
  const cleanDomain = extractDomain(authStore?.user?.project_url)
  console.log('Cleaned domain for anchors API:', cleanDomain)
  
  const response = await fetch('/api/site-matrix/anchors', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${token}`
    },
    body: JSON.stringify({ domain: cleanDomain })
  });

  const data = await response.json();
  // topAnchors.value = data.data.anchors
  //   .sort((a, b) => b.backlinks_count - a.backlinks_count)
  //   .slice(0, 5);
  siteMatrics.setTopAnchors(data.data.anchors)
  isAnchorsLoading.value = false
  return data.data.anchors
}

const getReferringDomain = async () => {
  referringDomainsLoading.value = true;
  const token = localStorage.getItem('token');
  
  const cleanDomain = extractDomain(authStore?.user?.project_url)
  console.log('Cleaned domain for referring domains API:', cleanDomain)
  
  const response = await fetch('/api/site-metrics/referring-domains', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${token}`
    },
    body: JSON.stringify({ domain: cleanDomain })
  });

  const data = await response.json();
  // referringDomains.value = data.data
  //   .sort((a, b) => b.backlinks - a.backlinks)
  //   .slice(0, 5);
  siteMatrics.setReferringDomains(data.data)

  referringDomainsLoading.value = false
  return data.data
}

const getIndexdPagesData = async () => {
  indexPageLoading.value = true;
  const token = localStorage.getItem('token');
  
  const cleanDomain = extractDomain(authStore?.user?.project_url)
  console.log('Cleaned domain for indexed pages API:', cleanDomain)
  
  const response = await fetch('/api/site-metrics/index-pages', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${token}`
    },
    body: JSON.stringify({ domain: cleanDomain })
  });

  const data = await response.json();
  siteMatrics.setIndexedPages(data.data.results)
  indexPageLoading.value = false
  return data.data.results
}

watch(intentData, (newData) => {
  if (newData?.length > 0) {
    setTimeout(() => {
      renderPieChart()
    }, 100)
  }
}, { deep: true })
</script>

<style scoped>
/* Existing styles */
.spinner-border {
  display: inline-block;
  width: 1.5rem;
  height: 1.5rem;
  vertical-align: text-bottom;
  border: 0.25em solid currentColor;
  border-right-color: transparent;
  border-radius: 50%;
  animation: spinner-border 0.75s linear infinite;
}

@keyframes spinner-border {
  to {
    transform: rotate(360deg);
  }
}

.visually-hidden {
  position: absolute !important;
  width: 1px !important;
  height: 1px !important;
  padding: 0 !important;
  margin: -1px !important;
  overflow: hidden !important;
  clip: rect(0, 0, 0, 0) !important;
  white-space: nowrap !important;
  border: 0 !important;
}

.btn {
  display: inline-block;
  font-weight: 400;
  line-height: 1.5;
  color: #212529;
  text-align: center;
  text-decoration: none;
  vertical-align: middle;
  cursor: pointer;
  border: 1px solid transparent;
  border-radius: 0.375rem;
  transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.btn:hover {
  color: #212529;
}

.btn:focus {
  outline: 0;
  box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

.btn:disabled {
  pointer-events: none;
  opacity: 0.65;
}

.btn-sm {
  padding: 0.25rem 0.5rem;
  font-size: 0.875rem;
  border-radius: 0.25rem;
}

@keyframes shimmer {
  0% {
    transform: translateX(-100%);
  }
  100% {
    transform: translateX(100%);
  }
}

.animate-shimmer {
  animation: shimmer 2s infinite;
}

:deep(.apexcharts-legend-text) {
  color: white !important;
}

/* ========================================
   TABLET RESPONSIVE STYLES (768px - 1024px)
   ======================================== */

/* Tablet Portrait (768px - 900px) */
@media (max-width: 1024px) {
  /* Header action buttons - stack on smaller tablets */
  .flex.gap-3 {
    flex-wrap: wrap;
  }

  /* Domain Info & Organic Search cards - stack vertically */
  .flex.flex-wrap.justify-between.gap-6 {
    flex-direction: column;
  }

  .flex.flex-wrap.justify-between.gap-6 > div {
    width: 100% !important;
    flex: none !important;
  }

  /* Stats cards within Domain Info - adjust spacing */
  .flex.justify-between > .flex.flex-col {
    flex: 1;
    min-width: 0;
  }

  /* Historical chart date inputs */
  .flex.gap-2.items-center input[type="date"] {
    font-size: 0.75rem;
    padding: 0.375rem 0.5rem;
  }

  /* Keywords by Intent section */
  .flex.flex-col.lg\:flex-row.gap-8 {
    flex-direction: column !important;
  }

  .flex.flex-col.lg\:flex-row.gap-8 > .lg\:w-80 {
    width: 100% !important;
    max-width: 300px;
    margin: 0 auto;
  }

  /* Two-column layout for keywords and competitors */
  .flex.gap-10 {
    flex-direction: column;
    gap: 1.5rem;
  }

  .flex.gap-10 > div {
    width: 100% !important;
  }

  /* Tables - make scrollable horizontally if needed */
  table {
    font-size: 0.75rem;
  }

  table th,
  table td {
    padding: 0.5rem !important;
  }

  /* Reduce chart heights for tablets */
  .h-40 {
    height: 8rem !important;
  }

  /* Bubble chart adjustments */
  #intent-pie-chart {
    width: 240px !important;
    height: 240px !important;
  }

  /* Bottom grid - 2 columns on tablet */
  .grid.gap-4.grid-cols-\[repeat\(auto-fit\,minmax\(320px\,1fr\)\)\] {
    grid-template-columns: repeat(2, 1fr) !important;
  }

  /* Button text sizing */
  button {
    font-size: 0.875rem;
  }
}

/* Tablet Portrait Small (768px - 820px) */
@media (max-width: 820px) {
  /* Header section - reduce padding */
  .flex.flex-col.gap-6 {
    gap: 1rem;
  }

  /* Action buttons - smaller on narrow tablets */
  .flex.gap-3 button {
    padding: 0.5rem 0.75rem;
    font-size: 0.75rem;
  }

  .flex.gap-3 button svg {
    width: 0.875rem;
    height: 0.875rem;
  }

  /* Stats cards - tighter spacing */
  .flex.flex-col.gap-2.p-4 {
    padding: 0.75rem !important;
    gap: 0.5rem !important;
  }

  .text-2xl {
    font-size: 1.25rem !important;
  }

  /* Table even more compact */
  table {
    font-size: 0.7rem;
  }

  table th,
  table td {
    padding: 0.375rem !important;
  }

  /* Truncate long text in tables */
  table td {
    max-width: 120px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }

  /* Bottom grid - single column on narrow tablets */
  .grid.gap-4.grid-cols-\[repeat\(auto-fit\,minmax\(320px\,1fr\)\)\] {
    grid-template-columns: 1fr !important;
  }

  /* Pie chart smaller */
  #intent-pie-chart {
    width: 200px !important;
    height: 200px !important;
  }
}

/* Landscape tablet optimizations */
@media (min-width: 768px) and (max-width: 1024px) and (orientation: landscape) {
  /* Keep two-column layout for main content */
  .flex.gap-10 {
    flex-direction: row;
    gap: 1rem;
  }

  .flex.gap-10 > div {
    width: 50% !important;
  }

  /* Keep 3-column grid at bottom */
  .grid.gap-4.grid-cols-\[repeat\(auto-fit\,minmax\(320px\,1fr\)\)\] {
    grid-template-columns: repeat(3, 1fr) !important;
  }
}

/* Specific tablet breakpoints */
@media (max-width: 900px) {
  /* Domain info stats - stack vertically on medium tablets */
  .flex.justify-between > .flex.flex-col {
    width: 100%;
    margin-bottom: 0.5rem;
  }
}

/* iPad Mini and similar (768px width) */
@media (max-width: 768px) {
  /* Ensure full width usage */
  .flex.flex-col.gap-6 {
    padding: 0 1rem;
  }

  /* Historical metrics chart - reduce height */
  .h-\[360px\] {
    height: 280px !important;
  }

  /* Date range inputs - stack vertically */
  .flex.gap-2.items-center {
    flex-direction: column;
    align-items: flex-start;
    gap: 0.5rem;
  }

  .flex.gap-2.items-center input[type="date"] {
    width: 100%;
  }
}

/* Handle very wide tablets (1024px) */
@media (min-width: 1024px) and (max-width: 1200px) {
  /* Keep layout but reduce spacing slightly */
  .flex.gap-10 {
    gap: 2rem;
  }

  .grid.gap-4 {
    gap: 1rem;
  }
}

/* Horizontal scrolling for tables on small tablets */
@media (max-width: 900px) {
  .overflow-x-auto {
    -webkit-overflow-scrolling: touch;
  }

  table {
    min-width: 600px;
  }
}

/* Touch-friendly targets for tablets */
@media (hover: none) and (pointer: coarse) {
  button,
  a {
    min-height: 44px;
    min-width: 44px;
  }

  table tr {
    cursor: pointer;
  }
}
</style>