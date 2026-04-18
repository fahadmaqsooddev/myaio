<template>
  <div class="min-h-screen bg-[#0B0B1F] px-5 pt-1">
    <div class="flex flex-col gap-4">
      <!-- <SiteMetricsSearch v-model:domain="mainDomain" v-model:country="selectedHeaderCountry" :consumed="quotaUsed"
        :total="quotaTotal" @search="handleSearch" :input-editable="false" /> -->
      <!-- Backlinks Overview Section -->
      <div class="bg-[#18182C] text-white rounded-lg p-6">
        <div class="flex justify-between items-start mb-6">
          <div>
            <h2 class="text-2xl font-bold mb-2">Backlinks Analysis</h2>
            <p class="text-gray-400">Analyzing backlink profile for {{ mainDomain }}</p>
          </div>
          <div class="flex items-center space-x-2">
            <!-- <button
              class="bg-purple-600 text-white px-4 py-2 rounded-lg text-sm font-semibold flex items-center space-x-2">
              <font-awesome-icon icon="file-export" />
              <span>Export Report</span>
            </button> -->
          </div>
        </div>

        <!-- Key Metrics Cards -->
        <div class="grid grid-cols-3 gap-6">
        <div class="bg-[#202038] rounded-lg p-4">
          <!-- Actual content -->
          <div class="flex items-center justify-between" v-if="!calcloading">
            <div>
              <p class="text-sm text-gray-400">Total Backlinks</p>
              <p class="text-2xl font-bold">{{ formatNumber(stats.backlinks) }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center">
              <svg
                class="w-6 h-6 text-white"
                fill="currentColor"
                viewBox="0 0 20 20"
              >
                <path
                  fill-rule="evenodd"
                  d="M12.586 4.586a2 2 0 112.828 2.828l-3 3a2 2 0 01-2.828 0 1 1 0 00-1.414 1.414 4 4 0 005.656 0l3-3a4 4 0 00-5.656-5.656l-1.5 1.5a1 1 0 101.414 1.414l1.5-1.5zm-5 5a2 2 0 012.828 0 1 1 0 101.414-1.414 4 4 0 00-5.656 0l-3 3a4 4 0 105.656 5.656l1.5-1.5a1 1 0 10-1.414-1.414l-1.5 1.5a2 2 0 11-2.828-2.828l3-3z"
                  clip-rule="evenodd"
                />
              </svg>
            </div>
          </div>
          <div v-else class="flex items-center justify-between animate-pulse">
            <div>
              <div class="h-4 w-24 bg-gray-600 rounded mb-2"></div>
              <div class="h-6 w-16 bg-gray-600 rounded"></div>
            </div>
            <div class="w-12 h-12 bg-gray-600 rounded-lg"></div>
          </div>
        </div>


          <div class="bg-[#202038] rounded-lg p-4">
            <div class="flex items-center justify-between" v-if="!calcloading">
              <div>
                <p class="text-sm text-gray-400">Referring Domains</p>
                <p class="text-2xl font-bold">{{ formatNumber(stats.referringDomains) }}</p>
              </div>
              <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd" />
                </svg>
              </div>
            </div>
            <div v-else class="flex items-center justify-between animate-pulse">
            <div>
              <div class="h-4 w-24 bg-gray-600 rounded mb-2"></div>
              <div class="h-6 w-16 bg-gray-600 rounded"></div>
            </div>
            <div class="w-12 h-12 bg-gray-600 rounded-lg"></div>
          </div>
          </div>

          <div class="bg-[#202038] rounded-lg p-4">
            <div class="flex items-center justify-between" v-if="!calcloading">
              <div>
                <p class="text-sm text-gray-400">Referring IPs</p>
                <p class="text-2xl font-bold">{{ formatNumber(stats.referringIps) }}</p>
              </div>
              <div class="w-12 h-12 bg-orange-500 rounded-lg flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M2 5a2 2 0 012-2h12a2 2 0 012 2v2a2 2 0 01-2 2H4a2 2 0 01-2-2V5zm14 1a1 1 0 11-2 0 1 1 0 012 0zM2 13a2 2 0 012-2h12a2 2 0 012 2v2a2 2 0 01-2 2H4a2 2 0 01-2-2v-2zm14 1a1 1 0 11-2 0 1 1 0 012 0z" clip-rule="evenodd" />
                </svg>
              </div>
            </div>
              <div v-else class="flex items-center justify-between animate-pulse">
            <div>
              <div class="h-4 w-24 bg-gray-600 rounded mb-2"></div>
              <div class="h-6 w-16 bg-gray-600 rounded"></div>
            </div>
            <div class="w-12 h-12 bg-gray-600 rounded-lg"></div>
          </div>
          </div>
        </div>
      </div>
      <!-- 2. Middle Section: Time-Series Charts -->
      <div class="bg-[#18182C] text-white p-6 rounded-lg">
        <div class="flex justify-between items-center mb-4">
          <h3 class="text-lg font-semibold">January 2025 - July 2025</h3>
          <span class="text-sm text-gray-400">Weekly</span>
        </div>

        <!-- Top Chart: Line Graph -->
        <div class="mb-6">
          <div class="flex items-center gap-4 mb-4">
            <label class="flex items-center gap-2 text-sm">
              <input type="checkbox" v-model="showNewLinks"
                class="w-4 h-4 text-green-500 bg-gray-700 border-gray-600 rounded focus:ring-green-500">
              <span class="text-green-400">New Links</span>
            </label>
            <label class="flex items-center gap-2 text-sm">
              <input type="checkbox" v-model="showNewRefDomains"
                class="w-4 h-4 text-green-500 bg-gray-700 border-gray-600 rounded focus:ring-green-500">
              <span class="text-green-400">New ref. domains</span>
            </label>
            <label class="flex items-center gap-2 text-sm">
              <input type="checkbox" v-model="showLostRefDomains"
                class="w-4 h-4 text-red-500 bg-gray-700 border-gray-600 rounded focus:ring-red-500">
              <span class="text-red-400">Lost ref. domains</span>
            </label>
            <label class="flex items-center gap-2 text-sm">
              <input type="checkbox" v-model="showLostLinks"
                class="w-4 h-4 text-red-500 bg-gray-700 border-gray-600 rounded focus:ring-red-500">
              <span class="text-red-400">Lost Links</span>
            </label>
          </div>

          <!-- Line Chart Container -->
          <div class="h-80 bg-[#202038]rounded-lg p-4" v-if="!histogramLoading">
            <ChartRenderer type="line" :data="lineChartData" :options="chartOptions" :height="270" />
          </div>
           <div class="h-80 bg-gray-800 rounded-lg p-4 flex items-center justify-center" v-if="histogramLoading">
            <div class="spinner-border text-primary w-12 h-12" role="status">
              <span class="visually-hidden">Loading...</span>
            </div>
          </div>
        </div>

        <!-- Bottom Chart: Bar Graph -->
        <!-- <div>
          <div class="h-80 bg-gray-800 rounded-lg p-4">
            <ChartRenderer type="bar" :data="barChartData" :options="chartOptions" :height="200" />
          </div>
        </div> -->
      </div>
      <!-- 3. Bottom Section: Historical Totals and Link Attributes -->
      <div class="grid grid-cols-12 gap-6">
        <!-- Historical Totals -->
        <div class="bg-[#18182C] rounded-lg p-4 col-span-12">
          <p class="text-xs text-gray-400 mb-2">Historical totals</p>

          <div class="h-24" v-if="!histogramLoading">
            <ChartRenderer 
              type="line" 
              :data="historicalChartData" 
              :options="miniChartOptions" 
              :height="100" 
            />
          </div>

          <div class="h-24 flex items-center justify-center" v-else>
            <div class="spinner-border text-primary w-12 h-12" role="status">
              <span class="visually-hidden">Loading...</span>
            </div>
            </div>
          <div class="flex items-center space-x-2 mt-2 text-xs">
            <label class="flex items-center gap-1">
              <input type="checkbox" v-model="showBacklinks"
                class="w-3 h-3 text-blue-500 bg-gray-700 border-gray-600 rounded focus:ring-blue-500">
              <span class="text-blue-400">Backlinks</span>
            </label>
            <label class="flex items-center gap-1">
              <input type="checkbox" v-model="showRefDomains"
                class="w-3 h-3 text-blue-500 bg-gray-700 border-gray-600 rounded focus:ring-blue-500">
              <span class="text-gray-400">Ref. Domains</span>
            </label>
          </div>
        </div>

        <!-- Link Type -->
        <!-- <div class="bg-gray-800 rounded-lg p-4 col-span-3">
          <p class="text-xs text-gray-400 mb-2 flex items-center">
            Link Type
            <svg class="w-3 h-3 ml-1 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd"
                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                clip-rule="evenodd" />
            </svg>
          </p>
          <div class="h-24">
            <ChartRenderer type="bar" :data="linkTypeChartData" :options="horizontalBarOptions" :height="100" />
          </div>
          <div class="flex items-center space-x-2 mt-2 text-xs">
            <span class="text-blue-400">Frame</span>
            <span class="text-blue-400">Form</span>
            <span class="text-blue-400">Image</span>
            <span class="text-blue-400">Text</span>
          </div>
        </div> -->

        <!-- Link Attributes -->
        <!-- <div class="bg-gray-800 rounded-lg p-4 col-span-3">
          <p class="text-xs text-gray-400 mb-2 flex items-center">
            Link Attributes
            <svg class="w-3 h-3 ml-1 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd"
                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                clip-rule="evenodd" />
            </svg>
          </p>
          <div class="h-24">
            <ChartRenderer type="bar" :data="linkAttributesChartData" :options="horizontalBarOptions" :height="100" />
          </div>
          <div class="flex items-center space-x-2 mt-2 text-xs">
            <span class="text-orange-400">NoFollow</span>
            <span class="text-green-400">Follow</span>
          </div>
        </div> -->
      </div>
    </div>
    <div class="max-w-screen-2xl mx-auto">

      <!-- Tabs and Table -->
      <div class="bg-[#18182C] rounded-lg shadow mt-2">
        <div class="p-6 border-b">
          <div class="flex space-x-4">
            <!-- <button @click="setActiveTab('network-graph')" :class="[
              'py-2 px-4 text-sm font-medium transition-colors',
              activeTab === 'network-graph'
                ? 'text-purple-500 border-b-2 border-purple-500'
                : 'text-gray-400 hover:text-gray-300'
            ]">
              Network graph
            </button> -->
            <button @click="setActiveTab('backlinks')" :class="[
              'py-2 px-4 text-sm font-medium transition-colors',
              activeTab === 'backlinks'
                ? 'text-purple-500 border-b-2 border-purple-500'
                : 'text-gray-400 hover:text-gray-300'
            ]">
              Backlinks
            </button>
            <button @click="setActiveTab('anchors')" :class="[
              'py-2 px-4 text-sm font-medium transition-colors',
              activeTab === 'anchors'
                ? 'text-purple-500 border-b-2 border-purple-500'
                : 'text-gray-400 hover:text-gray-300'
            ]">
              Anchors
            </button>
            <button @click="setActiveTab('referring-domains')" :class="[
              'py-2 px-4 text-sm font-medium transition-colors',
              activeTab === 'referring-domains'
                ? 'text-purple-500 border-b-2 border-purple-500'
                : 'text-gray-400 hover:text-gray-300'
            ]">
              Referring domains
            </button>
            <button @click="setActiveTab('referring-ips')" :class="[
              'py-2 px-4 text-sm font-medium transition-colors',
              activeTab === 'referring-ips'
                ? 'text-purple-500 border-b-2 border-purple-500'
                : 'text-gray-400 hover:text-gray-300'
            ]">
              Referring IPs
            </button>
            <button @click="setActiveTab('indexed-pages')" :class="[
              'py-2 px-4 text-sm font-medium transition-colors',
              activeTab === 'indexed-pages'
                ? 'text-purple-500 border-b-2 border-purple-500'
                : 'text-gray-400 hover:text-gray-300'
            ]">
              Indexed pages
            </button>
            <!-- <button @click="setActiveTab('outbound-domains')" :class="[
              'py-2 px-4 text-sm font-medium transition-colors',
              activeTab === 'outbound-domains'
                ? 'text-purple-500 border-b-2 border-purple-500'
                : 'text-gray-400 hover:text-gray-300'
            ]">
              Outbound domains
            </button> -->
          </div>
        </div>
        <div class="p-6">
          <!-- Backlinks Tab Content -->
          <div v-if="showBacklinksContent">
            <!-- <div class="flex items-center space-x-2 mb-4">
              <button class="px-3 py-1.5 text-sm font-medium bg-gray-700 text-white rounded-md">All</button>
              <button class="px-3 py-1.5 text-sm font-medium text-gray-400">Active</button>
              <button class="px-3 py-1.5 text-sm font-medium text-gray-400">New</button>
              <button class="px-3 py-1.5 text-sm font-medium text-gray-400">Lost</button>
              <button class="px-3 py-1.5 text-sm font-medium text-gray-400">Follow</button>
              <button class="px-3 py-1.5 text-sm font-medium text-gray-400">Nofollow</button>
              <button class="px-3 py-1.5 text-sm font-medium text-gray-400">Sponsored</button>
              <button class="px-3 py-1.5 text-sm font-medium text-gray-400">UGC</button>
              <span class="ml-4 text-sm text-gray-400">All backlinks: 257,126</span>
            </div>
            <div class="flex items-center space-x-2 mb-4">
              <input type="text" placeholder="Page title or URL"
                class="border border-gray-700 rounded-md p-2 text-sm w-48 bg-gray-800 text-gray-200">
              <select class="border border-gray-700 rounded-md p-2 text-sm bg-gray-800 text-gray-200">
                <option>Link placement</option>
              </select>
              <select class="border border-gray-700 rounded-md p-2 text-sm bg-gray-800 text-gray-200">
                <option>Ref. page platform</option>
              </select>
              <select class="border border-gray-700 rounded-md p-2 text-sm bg-gray-800 text-gray-200">
                <option>Ref. page language</option>
              </select>
              <input type="text" placeholder="Target url"
                class="border border-gray-700 rounded-md p-2 text-sm w-48 bg-gray-800 text-gray-200">
              <select class="border border-gray-700 rounded-md p-2 text-sm bg-gray-800 text-gray-200">
                <option>More filters</option>
              </select>
              <select class="border border-gray-700 rounded-md p-2 text-sm bg-gray-800 text-gray-200">
                <option>Advanced filters</option>
              </select>
            </div> -->
            <div class="overflow-x-auto ">
              <table class="w-full text-sm">
                <thead>
                  <tr class="text-left text-xs text-gray-400 uppercase bg-[#202038]">
                    <th class="py-3 px-4 font-medium">DP</th>
                    <th class="py-3 px-4 font-medium">Source page</th>
                    <th class="py-3 px-4 font-medium">Ext links</th>
                    <th class="py-3 px-4 font-medium">Int links</th>
                    <th class="py-3 px-4 font-medium">Anchor & Target URL</th>
                    <th class="py-3 px-4 font-medium">First seen</th>
                    <th class="py-3 px-4 font-medium">Last seen</th>
                  </tr>
                </thead>
                <tbody class="bg-[#18182C]" v-if="!tableLoading">
                  <tr v-for="item in paginatedRows" :key="item.source_page + item.first_seen" class="border-b border-gray-800 hover:bg-[#202038]">
                    <td class="py-4 px-4 text-gray-300">{{ item.rank }}</td>
                    <td class="py-4 px-4 text-gray-200 w-0">
                      {{ item.anchor }}<br>
                      <a :href="item.source_page" class="text-blue-400 hover:underline" style="width: 0;">{{ item.source_page
                        }}</a><br>
                      <span class="text-xs text-gray-400">{{ item.sourceMeta }}</span>
                    </td>
                    <td class="py-4 px-4 text-gray-300">{{ item.ext_links }}</td>
                    <td class="py-4 px-4 text-gray-300">{{ item.int_links }}</td>
                    <td class="py-4 px-4 text-gray-200">
                      <a 
                        :href="item.target_url" 
                        class="text-blue-400 hover:underline text-xs block max-w-[200px] truncate"
                        :title="item.target_url"
                      >
                        {{ item.target_url }}
                      </a><br>
                      <span class="bg-gray-700 text-gray-200 text-xs px-2 py-0.5 rounded">{{ item.type }}</span>
                    </td>
                    <td class="py-4 px-4 text-xs text-gray-400">{{ formatDate(item.first_seen) }}</td>
                    <td class="py-4 px-4 text-xs text-gray-400">{{ formatDate(item.last_seen) }}</td>
                  </tr>
                </tbody>
                <tbody v-if="tableLoading" class="bg-gray-900">
                  <tr v-for="n in 10" :key="n" class="border-b border-gray-800 animate-pulse">
                    <td class="py-4 px-5">
                      <div class="h-4 w-8 bg-gray-700 rounded"></div>
                    </td>
                    <td class="py-4 px-4">
                      <div class="h-4 w-32 bg-gray-700 rounded mb-2"></div>
                      <div class="h-3 w-40 bg-gray-700 rounded mb-1"></div>
                      <div class="h-3 w-24 bg-gray-700 rounded"></div>
                    </td>
                    <td class="py-4 px-4">
                      <div class="h-4 w-10 bg-gray-700 rounded ml-auto"></div>
                    </td>
                    <td class="py-4 px-4">
                      <div class="h-4 w-10 bg-gray-700 rounded ml-auto"></div>
                    </td>
                    <td class="py-4 px-4">
                      <div class="h-4 w-48 bg-gray-700 rounded mb-2"></div>
                      <div class="h-3 w-20 bg-gray-700 rounded"></div>
                    </td>
                    <td class="py-4 px-4">
                      <div class="h-3 w-24 bg-gray-700 rounded"></div>
                    </td>
                    <td class="py-4 px-4">
                      <div class="h-3 w-24 bg-gray-700 rounded"></div>
                    </td>
                  </tr>
                </tbody>

              </table>
            </div>
              <div class="flex justify-end items-center mt-4 text-sm space-x-2">
                <button @click="firstPage" :disabled="currentPage === 1"
                  class="px-4 py-2 bg-gray-800 text-gray-200 rounded-md disabled:opacity-50">&lt;&lt;</button>

                <button @click="prevPage" :disabled="currentPage === 1"
                  class="px-4 py-2 bg-gray-800 text-gray-200 rounded-md disabled:opacity-50">Prev</button>

                <span class="px-4 py-2 text-gray-400">
                  Page {{ currentPage }} of {{ totalPages }}
                </span>

                <button @click="nextPage" :disabled="currentPage === totalPages"
                  class="px-4 py-2 bg-purple-600 text-white rounded-md disabled:opacity-50">Next</button>

                <button @click="lastPage" :disabled="currentPage === totalPages"
                  class="px-4 py-2 bg-gray-800 text-gray-200 rounded-md disabled:opacity-50">&gt;&gt;</button>
              </div>

          </div>

          <!-- Anchors Tab Content -->
          <div v-if="showAnchorsContent">
            <!-- <div class="flex justify-between items-center mb-4">
              <div class="flex items-center space-x-4">
                <span class="text-sm text-gray-400">All anchors: 5</span>
                <div class="relative">
                  <input type="text" placeholder="Filter by Anchor"
                    class="border border-gray-700 rounded-md p-2 text-sm w-64 bg-gray-800 text-gray-200 !pl-8">
                  <svg class="w-4 h-4 absolute left-2 top-2.5 text-gray-500" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                  </svg>
                </div>
              </div>
              <button class="flex items-center space-x-2 px-4 py-2 bg-gray-700 text-gray-200 rounded-md text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                  </path>
                </svg>
                <span>Export</span>
              </button>
            </div> -->
            <div class="overflow-x-auto">
              <table class="w-full text-sm">
                <thead>
                  <tr class="text-left text-xs text-gray-400 uppercase bg-[#202038]">
                    <th class="py-3 px-4 font-medium cursor-pointer hover:text-gray-300">
                      ANCHOR TEXT
                      <svg class="w-3 h-3 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                      </svg>
                    </th>
                    <th class="py-3 px-4 font-medium cursor-pointer hover:text-gray-300">
                      BACKLINKS
                      <svg class="w-3 h-3 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                      </svg>
                    </th>
                    <th class="py-3 px-4 font-medium cursor-pointer hover:text-gray-300">
                      DOMAINS
                      <svg class="w-3 h-3 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                      </svg>
                    </th>
                    <th class="py-3 px-4 font-medium cursor-pointer hover:text-gray-300">
                      FIRST SEEN
                      <svg class="w-3 h-3 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                      </svg>
                    </th>
                    <th class="py-3 px-4 font-medium cursor-pointer hover:text-gray-300">
                      LAST SEEN
                      <svg class="w-3 h-3 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                      </svg>
                    </th>
                  </tr>
                </thead>
                <tbody class="bg-[#18182C]" v-if="!isAnchorsLoading">
                  <tr v-for="(anchor, index) in paginatedAnchors" :key="index"
                    class="border-b border-gray-800 hover:bg-[#202038] transition-colors">
                    <td class="py-4 px-4 text-gray-200 max-w-xs truncate" :title="anchor.anchor">
                      {{ anchor.anchor ?? "-" }}
                    </td>
                    <td class="py-4 px-4 text-gray-300">
                      {{ anchor.backlinks_count ?? "-" }}
                    </td>
                    <td class="py-4 px-4 text-gray-300">
                      {{ anchor.ref_domains_count ?? "-" }}
                    </td>
                    <td class="py-4 px-4 text-gray-400">
                      {{ formatDate(anchor.first_seen) ?? "-" }}
                    </td>
                    <td class="py-4 px-4 text-gray-400">
                      {{ formatDate(anchor.last_seen) ?? "-" }}
                    </td>
                  </tr>
                </tbody>
                  <tbody class="bg-gray-900" v-else>
                    <tr v-for="n in 10" :key="n" class="border-b border-gray-800">
                      <td class="py-4 px-4">
                        <div class="h-4 w-32 bg-gray-700 rounded animate-pulse"></div>
                      </td>
                      <td class="py-4 px-4">
                        <div class="h-4 w-16 bg-gray-700 rounded animate-pulse"></div>
                      </td>
                      <td class="py-4 px-4">
                        <div class="h-4 w-20 bg-gray-700 rounded animate-pulse"></div>
                      </td>
                      <td class="py-4 px-4">
                        <div class="h-4 w-24 bg-gray-700 rounded animate-pulse"></div>
                      </td>
                      <td class="py-4 px-4">
                        <div class="h-4 w-24 bg-gray-700 rounded animate-pulse"></div>
                      </td>
                    </tr>
                  </tbody>
              </table>
            </div>
            <div class="flex justify-center items-center mt-4 text-sm space-x-2">
              <button @click="firstAnchorsPage" :disabled="anchorsCurrentPage === 1"
                class="px-3 py-1 bg-gray-800 text-gray-200 rounded-md disabled:opacity-50">&laquo;</button>
              <button @click="prevAnchorsPage" :disabled="anchorsCurrentPage === 1"
                class="px-3 py-1 bg-gray-800 text-gray-200 rounded-md disabled:opacity-50">Prev</button>

              <span class="px-3 py-1 text-gray-400">
                Page {{ anchorsCurrentPage }} of {{ totalAnchorPages }}
              </span>

              <button @click="nextAnchorsPage" :disabled="anchorsCurrentPage === totalAnchorPages"
                class="px-3 py-1 bg-gray-800 text-gray-200 rounded-md disabled:opacity-50">Next</button>
              <button @click="lastAnchorsPage" :disabled="anchorsCurrentPage === totalAnchorPages"
                class="px-3 py-1 bg-gray-800 text-gray-200 rounded-md disabled:opacity-50">&raquo;</button>
            </div>
          </div>

          <!-- Network Graph Tab Content -->
          <div v-if="showNetworkGraphContent" class="flex h-96">
            <!-- Main Graph Area -->
            <div class="flex-1 bg-gray-100 relative overflow-hidden">
              <!-- Top Status Bar -->
              <div class="bg-gray-200 p-3 border-b border-gray-300">
                <p class="text-sm text-gray-700">
                  typhoonsolarenergy.com has a Moderate
                  <span class="inline-flex items-center space-x-1">
                    <span class="w-3 h-3 bg-yellow-400 rounded-sm"></span>
                    <span class="w-3 h-3 bg-yellow-400 rounded-sm"></span>
                    <span class="w-3 h-3 bg-yellow-400 rounded-sm"></span>
                    <span class="w-3 h-3 bg-gray-400 rounded-sm"></span>
                  </span>
                  backlink network with 0% of relevant domains
                </p>
              </div>

              <!-- Legend -->
              <div class="absolute top-16 left-4 z-10 bg-white p-3 rounded-lg shadow-md">
                <div class="space-y-2">
                  <div class="flex items-center space-x-2">
                    <div class="w-3 h-3 bg-purple-500 rounded-full"></div>
                    <span class="text-sm text-gray-700">Main domain</span>
                  </div>
                  <div class="flex items-center space-x-2">
                    <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                    <span class="text-sm text-gray-700">0 relevant domains ?</span>
                  </div>
                  <div class="flex items-center space-x-2">
                    <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                    <span class="text-sm text-gray-700">0 domains on shared network ?</span>
                  </div>
                </div>
              </div>

              <!-- Zoom Controls -->
              <div class="absolute top-16 right-4 z-10 bg-white p-2 rounded-lg shadow-md">
                <div class="flex items-center space-x-2">
                  <button class="p-1 hover:bg-gray-100 rounded">
                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                  </button>
                  <button class="p-1 hover:bg-gray-100 rounded">
                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 12H6"></path>
                    </svg>
                  </button>
                  <button class="p-1 hover:bg-gray-100 rounded">
                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                      </path>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                  </button>
                </div>
              </div>

              <!-- Graph Grid -->
              <div class="absolute inset-0 bg-gray-100" style="background-image: 
            linear-gradient(rgba(200, 200, 200, 0.3) 1px, transparent 1px),
            linear-gradient(90deg, rgba(200, 200, 200, 0.3) 1px, transparent 1px);
            background-size: 20px 20px;">
              </div>

              <!-- Neural Network Connections -->
              <svg class="absolute inset-0 w-full h-full pointer-events-none">
                <!-- Connection lines from central node to other nodes -->
                <line x1="50%" y1="50%" x2="25%" y2="30%" stroke="#ffffff" stroke-width="2" opacity="0.8"
                  class="connection-line" />
                <line x1="50%" y1="50%" x2="75%" y2="25%" stroke="#ffffff" stroke-width="2" opacity="0.8"
                  class="connection-line" />
                <line x1="50%" y1="50%" x2="20%" y2="70%" stroke="#ffffff" stroke-width="2" opacity="0.8"
                  class="connection-line" />
                <line x1="50%" y1="50%" x2="80%" y2="75%" stroke="#ffffff" stroke-width="2" opacity="0.8"
                  class="connection-line" />
                <line x1="50%" y1="50%" x2="35%" y2="85%" stroke="#ffffff" stroke-width="2" opacity="0.8"
                  class="connection-line" />
                <line x1="50%" y1="50%" x2="65%" y2="85%" stroke="#ffffff" stroke-width="2" opacity="0.8"
                  class="connection-line" />

                <!-- Secondary connections between nodes -->
                <line x1="25%" y1="30%" x2="75%" y2="25%" stroke="#e5e7eb" stroke-width="1" opacity="0.6"
                  class="connection-line" />
                <line x1="20%" y1="70%" x2="35%" y2="85%" stroke="#e5e7eb" stroke-width="1" opacity="0.6"
                  class="connection-line" />
                <line x1="80%" y1="75%" x2="65%" y2="85%" stroke="#e5e7eb" stroke-width="1" opacity="0.6"
                  class="connection-line" />
                <line x1="25%" y1="30%" x2="20%" y2="70%" stroke="#e5e7eb" stroke-width="1" opacity="0.6"
                  class="connection-line" />
                <line x1="75%" y1="25%" x2="80%" y2="75%" stroke="#e5e7eb" stroke-width="1" opacity="0.6"
                  class="connection-line" />
              </svg>

              <!-- Central Node -->
              <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 z-20">
                <div
                  class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-lg border-2 border-gray-300 cursor-pointer transition-all duration-300 hover:scale-110 hover:shadow-xl hover:border-gray-400"
                  @click="selectNode('central')" @mouseenter="highlightConnections('central')"
                  @mouseleave="unhighlightConnections()"
                  :class="{ 'ring-4 ring-blue-300': selectedNode === 'central' }">
                  <span class="text-xs text-gray-700 font-medium text-center">typhoonsolarenergy.com</span>
                </div>
              </div>

              <!-- Connected Nodes -->
              <div class="absolute top-[30%] left-[25%] z-20">
                <div
                  class="w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-md border border-gray-300 cursor-pointer transition-all duration-300 hover:scale-125 hover:shadow-lg hover:border-gray-400"
                  @click="selectNode('A')" @mouseenter="highlightConnections('A')"
                  @mouseleave="unhighlightConnections()" :class="{ 'ring-4 ring-blue-300': selectedNode === 'A' }">
                  <span class="text-xs text-gray-700 font-bold">A</span>
                </div>
              </div>

              <div class="absolute top-[25%] left-[75%] z-20">
                <div
                  class="w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-md border border-gray-300 cursor-pointer transition-all duration-300 hover:scale-125 hover:shadow-lg hover:border-gray-400"
                  @click="selectNode('B')" @mouseenter="highlightConnections('B')"
                  @mouseleave="unhighlightConnections()" :class="{ 'ring-4 ring-blue-300': selectedNode === 'B' }">
                  <span class="text-xs text-gray-700 font-bold">B</span>
                </div>
              </div>

              <div class="absolute top-[70%] left-[20%] z-20">
                <div
                  class="w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-md border border-gray-300 cursor-pointer transition-all duration-300 hover:scale-125 hover:shadow-lg hover:border-gray-400"
                  @click="selectNode('C')" @mouseenter="highlightConnections('C')"
                  @mouseleave="unhighlightConnections()" :class="{ 'ring-4 ring-blue-300': selectedNode === 'C' }">
                  <span class="text-xs text-gray-700 font-bold">C</span>
                </div>
              </div>

              <div class="absolute top-[75%] left-[80%] z-20">
                <div
                  class="w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-md border border-gray-300 cursor-pointer transition-all duration-300 hover:scale-125 hover:shadow-lg hover:border-gray-400"
                  @click="selectNode('D')" @mouseenter="highlightConnections('D')"
                  @mouseleave="unhighlightConnections()" :class="{ 'ring-4 ring-blue-300': selectedNode === 'D' }">
                  <span class="text-xs text-gray-700 font-bold">D</span>
                </div>
              </div>

              <div class="absolute top-[85%] left-[35%] z-20">
                <div
                  class="w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-md border border-gray-300 cursor-pointer transition-all duration-300 hover:scale-125 hover:shadow-lg hover:border-gray-400"
                  @click="selectNode('E')" @mouseenter="highlightConnections('E')"
                  @mouseleave="unhighlightConnections()" :class="{ 'ring-4 ring-blue-300': selectedNode === 'E' }">
                  <span class="text-xs text-gray-700 font-bold">E</span>
                </div>
              </div>

              <div class="absolute top-[85%] left-[65%] z-20">
                <div
                  class="w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-md border border-gray-300 cursor-pointer transition-all duration-300 hover:scale-125 hover:shadow-lg hover:border-gray-400"
                  @click="selectNode('F')" @mouseenter="highlightConnections('F')"
                  @mouseleave="unhighlightConnections()" :class="{ 'ring-4 ring-blue-300': selectedNode === 'F' }">
                  <span class="text-xs text-gray-700 font-bold">F</span>
                </div>
              </div>

              <!-- Additional smaller nodes for more complex network -->
              <div class="absolute top-[40%] left-[15%] z-20">
                <div
                  class="w-6 h-6 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-300 cursor-pointer transition-all duration-300 hover:scale-125 hover:shadow-md hover:border-gray-400"
                  @click="selectNode('G')" @mouseenter="highlightConnections('G')"
                  @mouseleave="unhighlightConnections()" :class="{ 'ring-4 ring-blue-300': selectedNode === 'G' }">
                  <span class="text-xs text-gray-700 font-bold">G</span>
                </div>
              </div>

              <div class="absolute top-[60%] left-[85%] z-20">
                <div
                  class="w-6 h-6 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-300 cursor-pointer transition-all duration-300 hover:scale-125 hover:shadow-md hover:border-gray-400"
                  @click="selectNode('H')" @mouseenter="highlightConnections('H')"
                  @mouseleave="unhighlightConnections()" :class="{ 'ring-4 ring-blue-300': selectedNode === 'H' }">
                  <span class="text-xs text-gray-700 font-bold">H</span>
                </div>
              </div>

              <div class="absolute top-[15%] left-[45%] z-20">
                <div
                  class="w-6 h-6 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-300 cursor-pointer transition-all duration-300 hover:scale-125 hover:shadow-md hover:border-gray-400"
                  @click="selectNode('I')" @mouseenter="highlightConnections('I')"
                  @mouseleave="unhighlightConnections()" :class="{ 'ring-4 ring-blue-300': selectedNode === 'I' }">
                  <span class="text-xs text-gray-700 font-bold">I</span>
                </div>
              </div>

              <div class="absolute top-[90%] left-[50%] z-20">
                <div
                  class="w-6 h-6 bg-white rounded-full flex items-center justify-center shadow-sm border border-gray-300 cursor-pointer transition-all duration-300 hover:scale-125 hover:shadow-md hover:border-gray-400"
                  @click="selectNode('J')" @mouseenter="highlightConnections('J')"
                  @mouseleave="unhighlightConnections()" :class="{ 'ring-4 ring-blue-300': selectedNode === 'J' }">
                  <span class="text-xs text-gray-700 font-bold">J</span>
                </div>
              </div>

              <!-- Node Info Tooltip -->
              <div v-if="hoveredNode" class="absolute z-30 bg-white p-3 rounded-lg shadow-lg border border-gray-300"
                :style="tooltipStyle">
                <div class="text-sm font-medium text-gray-800">{{ hoveredNode.name }}</div>
                <div class="text-xs text-gray-600 mt-1">{{ hoveredNode.description }}</div>
                <div class="text-xs text-gray-500 mt-1">Connections: {{ hoveredNode.connections }}</div>
              </div>
            </div>

            <!-- Right Sidebar -->
            <div class="w-64 bg-white border-l border-gray-300">
              <div class="p-4 border-b border-gray-300">
                <div class="flex items-center justify-between">
                  <h3 class="text-sm font-medium text-gray-700">DOMAIN / CATEGORY</h3>
                  <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                  </svg>
                </div>
              </div>
              <div class="p-4">
                <div class="bg-gray-50 p-3 rounded-lg">
                  <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"></path>
                    </svg>
                    <span class="text-sm text-gray-500">No data</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Referring Domains Tab Content -->
          <div v-if="showReferringDomainsContent">
            <!-- <div class="flex items-center space-x-2 mb-4">
              <button class="px-3 py-1.5 text-sm font-medium bg-gray-700 text-white rounded-md">All</button>
              <button class="px-3 py-1.5 text-sm font-medium text-gray-400">Active</button>
              <button class="px-3 py-1.5 text-sm font-medium text-gray-400">New</button>
              <button class="px-3 py-1.5 text-sm font-medium text-gray-400">Lost</button>
              <span class="ml-4 text-sm text-gray-400">All Ref. domains: 72</span>
            </div> -->

            <!-- <div class="flex items-center space-x-2 mb-4">
              <input type="text" placeholder="Domain authority"
                class="border border-gray-700 rounded-md p-2 text-sm w-48 bg-gray-800 text-gray-200">
              <select class="border border-gray-700 rounded-md p-2 text-sm bg-gray-800 text-gray-200">
                <option>Referring domain</option>
              </select>
              <select class="border border-gray-700 rounded-md p-2 text-sm bg-gray-800 text-gray-200">
                <option>Category</option>
              </select>
              <select class="border border-gray-700 rounded-md p-2 text-sm bg-gray-800 text-gray-200">
                <option>IP</option>
              </select>
              <input type="text" placeholder="Target url"
                class="border border-gray-700 rounded-md p-2 text-sm w-48 bg-gray-800 text-gray-200">
              <select class="border border-gray-700 rounded-md p-2 text-sm bg-gray-800 text-gray-200">
                <option>Country</option>
              </select>
              <select class="border border-gray-700 rounded-md p-2 text-sm bg-gray-800 text-gray-200">
                <option>Advanced filters</option>
              </select>
              <button class="flex items-center space-x-2 px-4 py-2 bg-gray-700 text-gray-200 rounded-md text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                  </path>
                </svg>
                <span>Export</span>
              </button>
            </div> -->

            <div class="overflow-x-auto">
              <table class="w-full text-sm">
                <thead>
                  <tr class="text-left text-xs text-gray-400 uppercase bg-[#202038]">
                    <th class="py-3 px-4 font-medium cursor-pointer hover:text-gray-300">
                      AUTHORITY
                      <svg class="w-3 h-3 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                      </svg>
                    </th>
                    <th class="py-3 px-4 font-medium cursor-pointer hover:text-gray-300">
                      DOMAIN / CATEGORY
                      <svg class="w-3 h-3 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                      </svg>
                    </th>
                    <th class="py-3 px-4 font-medium cursor-pointer hover:text-gray-300">
                      BACKLINKS
                      <svg class="w-3 h-3 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                      </svg>
                    </th>
                    <!-- <th class="py-3 px-4 font-medium cursor-pointer hover:text-gray-300">
                      COUNTRY / IP
                      <svg class="w-3 h-3 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                      </svg>
                    </th> -->
                    <th class="py-3 px-4 font-medium cursor-pointer hover:text-gray-300">
                      FIRST SEEN
                      <svg class="w-3 h-3 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                      </svg>
                    </th>
                    <th class="py-3 px-4 font-medium cursor-pointer hover:text-gray-300">
                      LAST SEEN
                      <svg class="w-3 h-3 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                      </svg>
                    </th>
                  </tr>
                </thead>
                <tbody class="bg-[#18182C]" v-if="!tableLoading">
                  <tr v-for="domain in paginatedDomains" :key="domain.domain"
                    class="border-b border-gray-800 hover:bg-[#202038]">
                    <td class="py-4 px-4 text-gray-300">{{ domain.authority }}</td>
                    <td class="py-4 px-4 text-gray-200">
                      <div class="flex items-center">
                        <a :href="'https://' + domain.domain" class="text-blue-400 hover:underline">{{ domain.domain
                          }}</a>
                        <!-- <svg class="w-4 h-4 ml-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2V9a2 2 0 00-2-2H6a2 2 0 00-2-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                          </path>
                        </svg> -->
                      </div>
                      <!-- <p class="text-gray-400 text-xs">>> +-3 more</p> -->
                    </td>
                    <td class="py-4 px-4 text-gray-300">{{ domain.backlinks }}</td>
                    <!-- <td class="py-4 px-4 text-gray-300">
                      <div class="flex items-center space-x-2">
                        <span v-if="domain.country" class="text-xs bg-gray-700 px-2 py-1 rounded">{{ domain.country
                          }}</span>
                        <span>{{ domain.ip }}</span>
                      </div>
                    </td> -->
                    <td class="py-4 px-4 text-gray-400">{{ formatDate(domain.first_seen) ?? "Not Available" }}</td>
                    <td class="py-4 px-4 text-gray-400">{{ formatDate(domain.last_seen) ?? "Not Available" }}</td>
                  </tr>
                </tbody>
                <tbody v-else class="bg-gray-900">
                  <tr v-for="n in 10" :key="n" class="border-b border-gray-800 animate-pulse">
                    <!-- Authority -->
                    <td class="py-4 px-5">
                      <div class="h-4 w-10 bg-gray-700 rounded"></div>
                    </td>
                    <!-- Domain -->
                    <td class="py-4 px-4">
                      <div class="h-4 w-40 bg-gray-700 rounded"></div>
                    </td>
                    <!-- Backlinks -->
                    <td class="py-4 px-4">
                      <div class="h-4 w-16 bg-gray-700 rounded"></div>
                    </td>
                    <!-- First Seen -->
                    <td class="py-4 px-4">
                      <div class="h-3 w-28 bg-gray-700 rounded"></div>
                    </td>
                    <!-- Last Seen -->
                    <td class="py-4 px-4">
                      <div class="h-3 w-28 bg-gray-700 rounded"></div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="flex justify-end items-center mt-4 text-sm space-x-2">
              <button @click="firstDomainPage" :disabled="domainCurrentPage === 1"
                class="px-4 py-2 bg-gray-800 text-gray-200 rounded-md disabled:opacity-50">&lt;&lt;</button>

              <button @click="prevDomainPage" :disabled="domainCurrentPage === 1"
                class="px-4 py-2 bg-gray-800 text-gray-200 rounded-md disabled:opacity-50">Prev</button>

              <span class="px-4 py-2 text-gray-400">
                Page {{ domainCurrentPage }} of {{ totalDomainPages }}
              </span>

              <button @click="nextDomainPage" :disabled="domainCurrentPage === totalDomainPages"
                class="px-4 py-2 bg-purple-600 text-white rounded-md disabled:opacity-50">Next</button>

              <button @click="lastDomainPage" :disabled="domainCurrentPage === totalDomainPages"
                class="px-4 py-2 bg-gray-800 text-gray-200 rounded-md disabled:opacity-50">&gt;&gt;</button>
            </div>
          </div>

          <!-- Referring IPs Tab Content -->
          <div v-if="showReferringIPsContent">
            <!-- <div class="flex justify-between items-center mb-4">
              <div class="flex items-center space-x-4">
                <span class="text-sm text-gray-400">All Ref. IPs: 63</span>
                <div class="relative">
                  <input type="text" placeholder="Search"
                    class="border border-gray-700 rounded-md p-2 text-sm w-64 bg-gray-800 text-gray-200 !pl-8">
                  <svg class="w-4 h-4 absolute left-2.5 top-2.5 text-gray-500" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                  </svg>
                </div>
              </div>
              <button class="flex items-center space-x-2 px-4 py-2 bg-gray-700 text-gray-200 rounded-md text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                  </path>
                </svg>
                <span>Export</span>
              </button>
            </div> -->

            <div class="overflow-x-auto">
              <table class="w-full text-sm">
                <thead>
                  <tr class="text-left text-xs text-gray-400 uppercase bg-[#202038]">
                    <th class="py-3 px-4 font-medium cursor-pointer hover:text-gray-300">
                      COUNTRY / IP
                      <svg class="w-3 h-3 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                      </svg>
                    </th>
                    <th class="py-3 px-4 font-medium cursor-pointer hover:text-gray-300">
                      DOMAINS
                      <svg class="w-3 h-3 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                      </svg>
                    </th>
                    <th class="py-3 px-4 font-medium cursor-pointer hover:text-gray-300">
                      BACKLINKS
                      <svg class="w-3 h-3 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                      </svg>
                    </th>
                    <th class="py-3 px-4 font-medium cursor-pointer hover:text-gray-300">
                      FIRST SEEN
                      <svg class="w-3 h-3 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                      </svg>
                    </th>
                    <th class="py-3 px-4 font-medium cursor-pointer hover:text-gray-300">
                      LAST SEEN
                      <svg class="w-3 h-3 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                      </svg>
                    </th>
                  </tr>
                </thead>
                <tbody class="bg-[#18182C]" v-if="!referringIPSLoading">
                  <tr v-for="ip in paginatedReferringIPs" :key="ip.ip" class="border-b border-gray-800 hover:bg-[#202038]">
                    <td class="py-4 px-4 text-gray-200">
                      <div class="flex items-center space-x-2">
                        <span v-if="ip.country" class="text-xs bg-gray-700 px-2 py-1 rounded">{{ ip.country }}</span>
                        <span>{{ ip.ip }}</span>
                      </div>
                    </td>
                    <td class="py-4 px-4">
                      <a href="#" class="text-gray-400">{{ ip.referring_domains_count }}</a>
                    </td>
                    <td class="py-4 px-4 text-gray-400">
                      <a href="#" class="">{{ ip.backlinks_count }}</a>
                    </td>
                    <td class="py-4 px-4 text-gray-400">{{ formatDate(ip.first_seen) }}</td>
                    <td class="py-4 px-4 text-gray-400">{{ formatDate(ip.last_seen) }}</td>
                  </tr>
                </tbody>
                <tbody v-else>
                   <tr v-for="n in referringIPsPerPage" :key="n" class="border-b border-gray-800">
                    <td class="py-4 px-4">
                      <div class="h-4 w-24 bg-gray-700 rounded animate-pulse"></div>
                    </td>
                    <td class="py-4 px-4">
                      <div class="h-4 w-16 bg-gray-700 rounded animate-pulse"></div>
                    </td>
                    <td class="py-4 px-4">
                      <div class="h-4 w-16 bg-gray-700 rounded animate-pulse"></div>
                    </td>
                    <td class="py-4 px-4">
                      <div class="h-4 w-20 bg-gray-700 rounded animate-pulse"></div>
                    </td>
                    <td class="py-4 px-4">
                      <div class="h-4 w-20 bg-gray-700 rounded animate-pulse"></div>
                    </td>
                     </tr>
                </tbody>
              </table>
            </div>
            <div class="flex justify-end items-center mt-4 text-sm space-x-2">
              <button
                class="px-4 py-2 bg-gray-800 text-gray-200 rounded-md"
                @click="firstReferringIPsPage"
                :disabled="referringIPsCurrentPage === 1"
              >
                &lt;&lt;
              </button>
              <button
                class="px-4 py-2 bg-gray-800 text-gray-200 rounded-md"
                @click="prevReferringIPsPage"
                :disabled="referringIPsCurrentPage === 1"
              >
                Prev
              </button>
              <span class="px-4 py-2 text-gray-400">
                Page {{ referringIPsCurrentPage }} of {{ totalReferringIPPages }}
              </span>
              <button
                class="px-4 py-2 bg-purple-600 text-white rounded-md"
                @click="nextReferringIPsPage"
                :disabled="referringIPsCurrentPage === totalReferringIPPages"
              >
                Next
              </button>
              <button
                class="px-4 py-2 bg-gray-800 text-gray-200 rounded-md"
                @click="lastReferringIPsPage"
                :disabled="referringIPsCurrentPage === totalReferringIPPages"
              >
                &gt;&gt;
              </button>
            </div>

          </div>

          <!-- Indexed Pages Tab Content -->
          <div v-if="showIndexedPagesContent">
            <!-- <div class="flex justify-between items-center mb-4">
              <div class="flex items-center space-x-4">
                <span class="text-sm text-gray-400">All Indexed Pages: 2</span>
                <div class="relative">
                  <input type="text" placeholder="Search"
                    class="border border-gray-700 rounded-md p-2 text-sm w-64 bg-gray-800 text-gray-200 !pl-8">
                  <svg class="w-4 h-4 absolute left-2.5 top-2.5 text-gray-500" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                  </svg>
                </div>
              </div>
              <button class="flex items-center space-x-2 px-4 py-2 bg-gray-700 text-gray-200 rounded-md text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                  </path>
                </svg>
                <span>Export</span>
              </button>
            </div> -->

            <div class="overflow-x-auto">
              <table class="w-full text-sm">
                <thead>
                  <tr class="text-left text-xs text-gray-400 uppercase bg-[#202038]">
                    <th class="py-3 px-4 font-medium cursor-pointer hover:text-gray-300">
                      PAGE
                      <svg class="w-3 h-3 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                      </svg>
                    </th>
                    <th class="py-3 px-4 font-medium cursor-pointer hover:text-gray-300">
                      BACKLINKS
                      <svg class="w-3 h-3 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                      </svg>
                    </th>
                    <th class="py-3 px-4 font-medium cursor-pointer hover:text-gray-300">
                      DOMAINS
                      <svg class="w-3 h-3 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                      </svg>
                    </th>
                    <th class="py-3 px-4 font-medium cursor-pointer hover:text-gray-300">
                      EXTERNAL LINKS
                    </th>
                    <th class="py-3 px-4 font-medium cursor-pointer hover:text-gray-300">
                      INTERNAL LINKS
                    </th>
                    <th class="py-3 px-4 font-medium cursor-pointer hover:text-gray-300">
                      LAST SEEN
                      <svg class="w-3 h-3 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                      </svg>
                    </th>
                  </tr>
                </thead>
                <tbody class="bg-[#18182C]" v-if="!indexPageLoading">
                  <tr v-for="page in paginatedIndexPages" :key="page.url"
                    class="border-b border-gray-800 hover:bg-[#202038]">
                    <td class="py-4 px-4 text-gray-200">
                      <div class="flex items-center">
                        <a :href="page.url" class="text-blue-400 hover:underline">{{ page.url ?? "-" }}</a>
                        <svg class="w-4 h-4 ml-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                        </svg>
                      </div>
                      <div v-if="page.title" class="text-sm text-gray-400 mt-1">{{ page.title ?? "-" }}</div>
                      <div v-if="page.statusCode" class="mt-1">
                        <span class="text-xs bg-red-500 text-white px-2 py-0.5 rounded">{{ page.statusCode ?? "-" }}</span>
                      </div>
                    </td>
                    <td class="py-4 px-4">
                      <a href="#" class="text-blue-400 hover:underline cursor-pointer" @click.prevent="activeTab = 'backlinks';getSiteMatriceBackLinks(page.url)">{{ page.backlinks ?? "-" }}</a>
                    </td>
                    <td class="py-4 px-4">
                      <a href="#" class="text-blue-400 hover:underline cursor-pointer" @click.prevent="activeTab = 'referring-domains';getReferringDomain(page.url)">{{ page.referring_domains ?? "-" }}</a>
                    </td>
                    <td class="py-4 px-4 text-gray-300">{{ page.external_links ?? "-" }}</td>
                    <td class="py-4 px-4 text-gray-300">{{ page.internal_links ?? "-"}}</td>
                    <td class="py-4 px-4 text-gray-400">{{ formatDate(page.last_seen) }}</td>
                  </tr>
                </tbody>
                <tbody v-else class="bg-gray-900">
                  <tr v-for="n in 10" :key="n" class="border-b border-gray-800 animate-pulse">
                    <!-- Authority -->
                    <td class="py-4 px-5">
                      <div class="h-4 w-10 bg-gray-700 rounded"></div>
                    </td>
                    <!-- Domain -->
                    <td class="py-4 px-4">
                      <div class="h-4 w-40 bg-gray-700 rounded"></div>
                    </td>
                    <!-- Backlinks -->
                    <td class="py-4 px-4">
                      <div class="h-4 w-16 bg-gray-700 rounded"></div>
                    </td>
                    <!-- External links -->
                    <td class="py-4 px-4">
                      <div class="h-3 w-28 bg-gray-700 rounded"></div>
                    </td>
                    <!-- First Seen -->
                    <td class="py-4 px-4">
                      <div class="h-3 w-28 bg-gray-700 rounded"></div>
                    </td>
                    <!-- Last Seen -->
                    <td class="py-4 px-4">
                      <div class="h-3 w-28 bg-gray-700 rounded"></div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="flex justify-center items-center mt-4 text-sm">
              <button @click="firstIndexPage" class="px-4 py-2 bg-gray-800 text-gray-200 rounded-md">&lt;&lt;</button>
              <button @click="prevIndexPage" class="px-4 py-2 bg-gray-800 text-gray-200 rounded-md">Prev</button>
              <span class="px-4 py-2 text-gray-400">
                Page {{ indexCurrentPage }} of {{ totalIndexPages }}
              </span>
              <button @click="nextIndexPage" class="px-4 py-2 bg-gray-700 text-gray-200 rounded-md">Next</button>
              <button @click="lastIndexPage" class="px-4 py-2 bg-gray-800 text-gray-200 rounded-md">&gt;&gt;</button>
            </div>
          </div>

          <!-- Outbound Domains Tab Content -->
          <div v-if="showOutboundDomainsContent">
            <div class="flex justify-between items-center mb-4">
              <div class="flex items-center space-x-4">
                <select class="border border-gray-700 rounded-md p-2 text-sm bg-gray-800 text-gray-200">
                  <option>Authority Score</option>
                </select>
                <select class="border border-gray-700 rounded-md p-2 text-sm bg-gray-800 text-gray-200">
                  <option>Category</option>
                </select>
                <span class="text-sm text-gray-400">Outbound domains: 0</span>
              </div>
              <button class="flex items-center space-x-2 px-4 py-2 bg-gray-700 text-gray-200 rounded-md text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                  </path>
                </svg>
                <span>Export</span>
              </button>
            </div>

            <div class="overflow-x-auto">
              <table class="w-full text-sm">
                <thead>
                  <tr class="text-left text-xs text-gray-400 uppercase bg-[#202038]">
                    <th class="py-3 px-4 font-medium cursor-pointer hover:text-gray-300">
                      AS
                      <svg class="w-3 h-3 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                      </svg>
                    </th>
                    <th class="py-3 px-4 font-medium cursor-pointer hover:text-gray-300">
                      DOMAIN / CATEGORY
                      <svg class="w-3 h-3 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                      </svg>
                    </th>
                    <th class="py-3 px-4 font-medium cursor-pointer hover:text-gray-300">
                      OUTBOUND LINKS
                      <svg class="w-3 h-3 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                      </svg>
                    </th>
                    <th class="py-3 px-4 font-medium cursor-pointer hover:text-gray-300">
                      FIRST SEEN
                      <svg class="w-3 h-3 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                      </svg>
                    </th>
                    <th class="py-3 px-4 font-medium cursor-pointer hover:text-gray-300">
                      LAST SEEN
                      <svg class="w-3 h-3 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                      </svg>
                    </th>
                  </tr>
                </thead>
                <tbody class="bg-[#18182C]">
                  <!-- No data state -->
                  <tr>
                    <td colspan="5" class="py-12 text-center">
                      <div class="flex flex-col items-center">
                        <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor"
                          viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"></path>
                        </svg>
                        <span class="text-gray-400">No data</span>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="flex justify-end items-center mt-4 text-sm">
              <button class="px-4 py-2 bg-gray-400 text-gray-600 rounded-md cursor-not-allowed">Prev</button>
              <span class="px-4 py-2 text-gray-400">0-0 results</span>
              <button class="px-4 py-2 bg-gray-700 text-gray-200 rounded-md">Next Page</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed, watch } from 'vue'
import axios from 'axios'
import ChartRenderer from '../../common/ChartRenderer.vue'
import OverlappingContentWrapper from '../../common/OverlappingContentWrapper.vue';
import SiteMetricsSearch from './SiteMetricsSearch.vue'
import { useRoute } from "vue-router"
import { useAuthStore } from '../../../store/auth'
import { useSiteMatrics } from '../../../../js/store/siteMatrics'

const siteMatrics = useSiteMatrics();
const auth = ref(useAuthStore())
const route = useRoute()
const mainDomain = ref(auth.value.user.project_url) ?? null
const selectedHeaderCountry = ref('United States')
const quotaUsed = ref(2)
const quotaTotal = ref(500)
const showCompetitorModal = ref(false)
const referringIPSLoading = ref([])
const activeCompetitors = ref([])
const chartViewMode = ref('scatter')
const showGraph = ref(true)
const chartCanvas = ref(null)
const histogramLoading = ref(false)
const currentPage = ref(1)     
const perPage = ref(10) 
const indexPageLoading = ref(false)
const statsLoading = ref(false)
// Sample referring IPs data
const referringIPsData = ref([])
const stats = ref({})
const chart = ref([])
const rows = ref([])
const referringIPS = ref ([])
const tableLoading = ref(false)
const isAnchorsLoading = ref(false)
const calcloading = ref(false)
// Active tab state
const activeTab = ref('')

// Network graph interactivity
const selectedNode = ref(null)
const hoveredNode = ref(null)
const tooltipStyle = ref({})

// Node data for tooltips
const nodeData = {
  central: { name: 'typhoonsolarenergy.com', description: 'Main domain', connections: 10 },
  A: { name: 'Domain A', description: 'High authority backlink', connections: 3 },
  B: { name: 'Domain B', description: 'Medium authority backlink', connections: 2 },
  C: { name: 'Domain C', description: 'Low authority backlink', connections: 1 },
  D: { name: 'Domain D', description: 'Spam backlink', connections: 1 },
  E: { name: 'Domain E', description: 'Relevant backlink', connections: 2 },
  F: { name: 'Domain F', description: 'Irrelevant backlink', connections: 1 },
  G: { name: 'Domain G', description: 'Micro backlink', connections: 1 },
  H: { name: 'Domain H', description: 'Micro backlink', connections: 1 },
  I: { name: 'Domain I', description: 'Micro backlink', connections: 1 },
  J: { name: 'Domain J', description: 'Micro backlink', connections: 1 }
}
const paginatedRows = computed(() => {
  const start = (currentPage.value - 1) * perPage.value
  const end = start + perPage.value
  return rows.value.slice(start, end)
})

const totalPages = computed(() => {
  return Math.ceil(rows.value.length / perPage.value)
})

const nextPage = () => {
  if (currentPage.value < totalPages.value) {
    currentPage.value++
  }
}

const prevPage = () => {
  if (currentPage.value > 1) {
    currentPage.value--
  }
}

const firstPage = () => {
  currentPage.value = 1
}

const lastPage = () => {
  currentPage.value = totalPages.value
}

// Missing functions referenced in template
const handleSearch = (data) => {
  console.log('Search triggered:', data)
  // Implement search logic here
}

const domainCurrentPage = ref(1)
const domainPerPage = ref(10)

const paginatedDomains = computed(() => {
  const start = (domainCurrentPage.value - 1) * domainPerPage.value
  const end = start + domainPerPage.value
  return referringDomainsData.value.slice(start, end)
})

const totalDomainPages = computed(() => {
  return Math.ceil(referringDomainsData.value.length / domainPerPage.value)
})

const nextDomainPage = () => {
  if (domainCurrentPage.value < totalDomainPages.value) {
    domainCurrentPage.value++
  }
}

const prevDomainPage = () => {
  if (domainCurrentPage.value > 1) {
    domainCurrentPage.value--
  }
}

const firstDomainPage = () => {
  domainCurrentPage.value = 1
}

const lastDomainPage = () => {
  domainCurrentPage.value = totalDomainPages.value
}

const indexCurrentPage = ref(1)
const indexPerPage = ref(10)

const paginatedIndexPages = computed(() => {
  const start = (indexCurrentPage.value - 1) * indexPerPage.value
  const end = start + indexPerPage.value
  return indexedPagesData.value.slice(start, end)
})

const totalIndexPages = computed(() => {
  return Math.ceil(indexedPagesData.value.length / indexPerPage.value)
})

const nextIndexPage = () => {
  if (indexCurrentPage.value < totalIndexPages.value) {
    indexCurrentPage.value++
  }
}

const prevIndexPage = () => {
  if (indexCurrentPage.value > 1) {
    indexCurrentPage.value--
  }
}

const firstIndexPage = () => {
  indexCurrentPage.value = 1
}

const lastIndexPage = () => {
  indexCurrentPage.value = totalIndexPages.value
}

// Anchors pagination state
const anchorsCurrentPage = ref(1)
const anchorsPerPage = ref(10)

// Paginated Anchors
const paginatedAnchors = computed(() => {
  const start = (anchorsCurrentPage.value - 1) * anchorsPerPage.value
  const end = start + anchorsPerPage.value
  return anchorsData.value.slice(start, end)
})

// Total pages
const totalAnchorPages = computed(() => {
  return Math.ceil(anchorsData.value.length / anchorsPerPage.value)
})

// Navigation actions
const nextAnchorsPage = () => {
  if (anchorsCurrentPage.value < totalAnchorPages.value) {
    anchorsCurrentPage.value++
  }
}

const prevAnchorsPage = () => {
  if (anchorsCurrentPage.value > 1) {
    anchorsCurrentPage.value--
  }
}

const firstAnchorsPage = () => {
  anchorsCurrentPage.value = 1
}

const lastAnchorsPage = () => {
  anchorsCurrentPage.value = totalAnchorPages.value
}


const referringIPsCurrentPage = ref(1)
const referringIPsPerPage = ref(10)

// Paginated Referring IPs
const paginatedReferringIPs = computed(() => {
  const start = (referringIPsCurrentPage.value - 1) * referringIPsPerPage.value
  const end = start + referringIPsPerPage.value
  return referringIPsData.value.slice(start, end)
})

// Total pages
const totalReferringIPPages = computed(() => {
  return Math.ceil(referringIPsData.value.length / referringIPsPerPage.value)
})

// Navigation actions
const nextReferringIPsPage = () => {
  if (referringIPsCurrentPage.value < totalReferringIPPages.value) {
    referringIPsCurrentPage.value++
  }
}

const prevReferringIPsPage = () => {
  if (referringIPsCurrentPage.value > 1) {
    referringIPsCurrentPage.value--
  }
}

const firstReferringIPsPage = () => {
  referringIPsCurrentPage.value = 1
}

const lastReferringIPsPage = () => {
  referringIPsCurrentPage.value = totalReferringIPPages.value
}
const getDomain = (comp) => {
  return comp.domain || comp
}

const editCompetitor = (comp) => {
  console.log('Edit competitor:', comp)
  // Implement edit logic here
}

const switchChartView = (mode) => {
  chartViewMode.value = mode
  console.log('Switched to chart view:', mode)
}

// Node interaction functions
const selectNode = (nodeId) => {
  selectedNode.value = selectedNode.value === nodeId ? null : nodeId
  console.log('Selected node:', nodeId)
}

const getSiteMatriceBackLinks = async (domainUrl = null) => {
  if(domainUrl){
    rows.value
    setActiveTab("backlinks")
  }
  tableLoading.value = true;
  const token = localStorage.getItem('token');
  const response = await fetch('/api/site-metrics/backlink', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${token}`
    },
    body: JSON.stringify({domain: domainUrl ?? auth.value?.user?.project_url})
  });

    const data = await response.json();
    rows.value = data.rows 
    tableLoading.value = false
    return rows.value
}

const getIndexdPagesData = async () => {
    indexPageLoading.value = true;
  const token = localStorage.getItem('token');
  const response = await fetch('/api/site-metrics/index-pages', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${token}`
    },
    body: JSON.stringify({domain: auth.value?.user?.project_url})
  });

    const data = await response.json();
    indexedPagesData.value = data.data.results
    indexPageLoading.value = false
    return indexedPagesData.value
}

const getReferringDomain = async (domainUrl = null) => {
   tableLoading.value = true;
  const token = localStorage.getItem('token');
  const response = await fetch('/api/site-metrics/referring-domains', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${token}`
    },
    body: JSON.stringify({domain: domainUrl ?? auth.value?.user?.project_url})
  });

    const data = await response.json();
    referringDomainsData.value = data.data
    tableLoading.value = false
    return referringDomainsData.value
}

const getReferringIPS = async () => {
   referringIPSLoading.value = true;
  const token = localStorage.getItem('token');
  const response = await fetch('/api/site-matrix/referring-networks', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${token}`
    },
    body: JSON.stringify({domain: auth.value?.user?.project_url})
  });

    const data = await response.json();
    referringIPsData.value = data.data.ips
    siteMatrics.setReferringIps(data.data.ips)
    referringIPSLoading.value = false
    return data.data.ips
}

const getAnchorsData = async () => {
  isAnchorsLoading.value = true;
  const token = localStorage.getItem('token');
  const response = await fetch('/api/site-matrix/anchors', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${token}`
    },
    body: JSON.stringify({domain: auth.value?.user?.project_url})
  });

    const data = await response.json();
    anchorsData.value = data.data.anchors
    isAnchorsLoading.value = false
    return anchorsData.value
}

const formatDate = (dateString) => {
  if (!dateString) return "-";
  const date = new Date(dateString);
  if (isNaN(date.getTime())) return "-";
  return date.toLocaleDateString("en-US", {
    year: "numeric",
    month: "short",
    day: "numeric",
    hour: "2-digit",
    minute: "2-digit",
  });
};

const highlightConnections = (nodeId) => {
  hoveredNode.value = nodeData[nodeId]
  // Position tooltip near the node
  const nodePositions = {
    central: { x: '50%', y: '50%' },
    A: { x: '25%', y: '30%' },
    B: { x: '75%', y: '25%' },
    C: { x: '20%', y: '70%' },
    D: { x: '80%', y: '75%' },
    E: { x: '35%', y: '85%' },
    F: { x: '65%', y: '85%' },
    G: { x: '15%', y: '40%' },
    H: { x: '85%', y: '60%' },
    I: { x: '45%', y: '15%' },
    J: { x: '50%', y: '90%' }
  }

  const pos = nodePositions[nodeId]
  tooltipStyle.value = {
    left: pos.x,
    top: pos.y,
    transform: 'translate(-50%, -100%)',
    marginTop: '-10px'
  }
}

const unhighlightConnections = () => {
  hoveredNode.value = null
}

const getBackLiksHistogramData = async() => {
  statsLoading.value = true
  const token = localStorage.getItem('token');
  const response = await fetch('/api/site-metrics/backlink-trends', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${token}`
    },
    body: JSON.stringify({domain: auth.value?.user?.project_url})
  });

  const data = await response.json();
  statsLoading.value = false
  return data  
}

  const getSiteMatriceDataCalcData = async () =>{
    calcloading.value = true
  const token = localStorage.getItem('token');
  const response = await fetch('/api/site-metrics/backlinks-summary', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Authorization': `Bearer ${token}`
    },
    body: JSON.stringify({domain: auth.value?.user?.project_url})
  });
    const data = await response.json();
    stats.value.backlinks = data.data.backlinks
    stats.value.referringDomains = data.data.referring_domains
    stats.value.referringIps = data.data.referring_ips
    siteMatrics.setRefIpScore(data.data.referring_ips)
    calcloading.value = false
  }
// Chart visibility toggles
const showNewLinks = ref(true)
const showNewRefDomains = ref(true)
const showLostRefDomains = ref(false)
const showLostLinks = ref(false)
const showBacklinks = ref(true)
const showRefDomains = ref(true)

// Sample anchors data
const anchorsData = ref([])

// Sample referring domains data
const referringDomainsData = ref([])


// Computed properties for tab content visibility
const showBacklinksContent = computed(() => activeTab.value === 'backlinks')
const showAnchorsContent = computed(() => activeTab.value === 'anchors')
const showNetworkGraphContent = computed(() => activeTab.value === 'network-graph')
const showReferringDomainsContent = computed(() => activeTab.value === 'referring-domains')
const showReferringIPsContent = computed(() => activeTab.value === 'referring-ips')
const showIndexedPagesContent = computed(() => activeTab.value === 'indexed-pages')
const showOutboundDomainsContent = computed(() => activeTab.value === 'outbound-domains')

// Tab click handler
const setActiveTab = (tab) => {
  activeTab.value = tab
}

watch(
  () => activeTab.value,
  (newTab) => {
    if (newTab === "referring-domains") {
      if(!referringDomainsData.value.length){
        if(siteMatrics.getReferringDomains.length == 0){
          getReferringDomain()
        }else{
          referringDomainsData.value = siteMatrics.getReferringDomains
        }
      }else{
        return referringDomainsData.value
      }
    }
  },
  { immediate: true }
)

watch(
  () => activeTab.value,
  (newTab) => {
    if (newTab === "backlinks") {
      if(!rows.value.length){
        if(siteMatrics.getBacklinkMetricsData.length == 0){
          getSiteMatriceBackLinks()
        }else{
          rows.value = siteMatrics.getBacklinkMetricsData
        }
      }else{
        return rows.value
      }
    }
  },
  { immediate: true }
)

watch(
  () => activeTab.value,
  (newTab) => {
    if (newTab === "indexed-pages") {
      if(!indexedPagesData.value.length){
        if(siteMatrics.getIndexedPages.length == 0){
          getIndexdPagesData()
        }else{
          indexedPagesData.value = siteMatrics.getIndexedPages
        }
      }else{
        return indexedPagesData.value
      }
    }
  },
  { immediate: true }
)

watch(
  () => activeTab.value,
  (newTab) => {
    if (newTab === "anchors") {
      if(!anchorsData.value.length){
        if(siteMatrics.getTopAnchors.length == 0){
          getAnchorsData()
        }else{
          anchorsData.value = siteMatrics.getTopAnchors
        }
      }else{
        return anchorsData.value
      }
    }
  },
  { immediate: true }
)

watch(
  () => activeTab.value,
  (newTab) => {
    if (newTab === "referring-ips") {
      if(!referringIPsData.value.length){
        if(siteMatrics.getReferringIPS.length == 0){
          getReferringIPS()
        }else{
            referringIPsData.value = siteMatrics.getReferringIPS
            referringIPSLoading.value = false;
        }
      }else{
        return referringIPsData.value
      }
    }
  },
  { immediate: true }
)
const timeLabels = ref([])
const historicalTimeLabels = ref([])
const newLinksData = ref([])
const newRefDomainsData = ref([])
const lostRefDomainsData = ref([])
const lostLinksData = ref([])
// const timeLabels = ref([])

// Computed line chart data that responds to checkbox toggles
const lineChartData = computed(() => {
const datasets = []
  if (showNewLinks.value) {
    datasets.push({
      label: 'New Links',
      data: newLinksData.value,
      borderColor: '#22C55E',
      backgroundColor: 'rgba(34, 197, 94, 0.2)',
      fill: true,
      tension: 0.4,
      pointBackgroundColor: '#22C55E',
      pointBorderColor: '#ffffff',
      pointBorderWidth: 2,
      pointRadius: 4
    })
  }

  if (showNewRefDomains.value) {
    datasets.push({
      label: 'New ref. domains',
      data: newRefDomainsData.value,
      borderColor: '#16A34A',
      backgroundColor: 'rgba(22, 163, 74, 0.2)',
      fill: true,
      tension: 0.4,
      pointBackgroundColor: '#16A34A',
      pointBorderColor: '#ffffff',
      pointBorderWidth: 2,
      pointRadius: 4
    })
  }

  if (showLostRefDomains.value) {
    datasets.push({
      label: 'Lost ref. domains',
      data: lostRefDomainsData.value,
      borderColor: '#EF4444',
      backgroundColor: 'rgba(239, 68, 68, 0.2)',
      fill: false,
      tension: 0.4,
      pointBackgroundColor: '#EF4444',
      pointBorderColor: '#ffffff',
      pointBorderWidth: 2,
      pointRadius: 4
    })
  }

  if (showLostLinks.value) {
    datasets.push({
      label: 'Lost Links',
      data: lostLinksData.value,
      borderColor: '#DC2626',
      backgroundColor: 'rgba(220, 38, 38, 0.2)',
      fill: false,
      tension: 0.4,
      pointBackgroundColor: '#DC2626',
      pointBorderColor: '#ffffff',
      pointBorderWidth: 2,
      pointRadius: 4
    })
  }

  return {
    labels: timeLabels.value,
    datasets
  }
})

// Computed bar chart data that responds to checkbox toggles
const barChartData = computed(() => {
  const datasets = []

  if (showNewLinks.value) {
    datasets.push({
      label: 'New Links',
      data: newLinksData,
      backgroundColor: '#22C55E',
      borderColor: '#16A34A',
      borderWidth: 1,
      borderRadius: 4
    })
  }

  if (showNewRefDomains.value) {
    datasets.push({
      label: 'New ref. domains',
      data: newRefDomainsData,
      backgroundColor: '#16A34A',
      borderColor: '#15803D',
      borderWidth: 1,
      borderRadius: 4
    })
  }

  return {
    labels: timeLabels,
    datasets
  }
})

// Computed historical chart data that responds to checkbox toggles
const historicalChartData = computed(() => {
  const datasets = []

  if (showBacklinks.value) {
    datasets.push({
      label: 'Backlinks',
      data: sumLinksData.value,
      borderColor: '#3B82F6',
      backgroundColor: 'rgba(59, 130, 246, 0.1)',
      fill: false,
      tension: 0.4,
      pointRadius: 0
    })
  }

  if (showRefDomains.value) {
    datasets.push({
      label: 'Ref. Domains',
      data: sumDomainsData.value,
      borderColor: '#93C5FD',
      backgroundColor: 'rgba(147, 197, 253, 0.1)',
      fill: false,
      tension: 0.4,
      pointRadius: 0
    })
  }

  return {
    labels: historicalTimeLabels.value,
    datasets
  }
})

const sumLinksData = computed(() =>
  newLinksData.value.map((val, idx) => val + (lostLinksData.value[idx] || 0))
)

const sumDomainsData = computed(() =>
  newRefDomainsData.value.map((val, idx) => val + (lostRefDomainsData.value[idx] || 0))
)

const linkTypeChartData = {
  labels: ['Frame', 'Form', 'Image', 'Text'],
  datasets: [
    {
      label: 'Count',
      data: [2, 1, 3, 71],
      backgroundColor: ['#3B82F6', '#3B82F6', '#3B82F6', '#3B82F6'],
      borderColor: ['#2563EB', '#2563EB', '#2563EB', '#2563EB'],
      borderWidth: 1,
      borderRadius: 4
    }
  ]
}

const linkAttributesChartData = {
  labels: ['NoFollow', 'Follow'],
  datasets: [
    {
      label: 'Count',
      data: [70, 75],
      backgroundColor: ['#F59E0B', '#22C55E'],
      borderColor: ['#D97706', '#16A34A'],
      borderWidth: 1,
      borderRadius: 4
    }
  ]
}

const chartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: {
      display: false
    },
    tooltip: {
      enabled: true, // ✅ make sure tooltips are active
      backgroundColor: '#1F2937',
      titleColor: '#F9FAFB',
      bodyColor: '#F9FAFB',
      borderColor: '#374151',
      borderWidth: 1,
      cornerRadius: 8,
      displayColors: true,
      mode: 'nearest',
      intersect: false,
      callbacks: {
        // show dataset label + value
        label: function (context) {
          return `${context.dataset.label}: ${context.formattedValue}`;
        }
      }
    }
  },
  scales: {
    x: {
      grid: {
        color: '#374151',
        drawBorder: false
      },
      ticks: {
        color: '#9CA3AF',
        font: {
          size: 11
        }
      }
    },
    y: {
      grid: {
        color: '#374151',
        drawBorder: false
      },
      ticks: {
        color: '#9CA3AF',
        font: {
          size: 11
        },
        maxTicksLimit: 8
      },
      beginAtZero: true,
      max: 200
    }
  },
  elements: {
    point: {
      hoverRadius: 6
    }
  }
};


const miniChartOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: {
    legend: {
      display: false
    },
    tooltip: {
      enabled: true,
      mode: 'nearest',
      intersect: false,
      callbacks: {
        label: function(context) {
          return `${context.dataset.label}: ${context.formattedValue}`
        }
      }
    }
  },
  scales: {
    x: {
      display: true 
    },
    y: {
      display: true,  
      ticks: {
        color: '#9CA3AF', 
        font: {
          size: 10
        }
      },
      grid: {
        drawTicks: true,
        color: '#374151'
      }
    }
  },
  elements: {
    point: {
      radius: 0
    }
  }
}


const horizontalBarOptions = {
  responsive: true,
  maintainAspectRatio: false,
  indexAxis: 'y',
  plugins: {
    legend: {
      display: false
    },
    tooltip: {
      backgroundColor: '#1F2937',
      titleColor: '#F9FAFB',
      bodyColor: '#F9FAFB',
      borderColor: '#374151',
      borderWidth: 1,
      cornerRadius: 8
    }
  },
  scales: {
    x: {
      display: false
    },
    y: {
      display: false
    }
  }
}

const testData = {
  labels: ['A', 'B', 'C'],
  datasets: [
    {
      label: 'Test',
      data: [1, 2, 3],
      backgroundColor: 'red',
      borderColor: 'black'
    }
  ]
}

const routeTabMap = {
  "/dashboard/site-metrics/backlinks": "backlinks",
  "/dashboard/site-metrics/ref-domains": "referring-domains",
  "/dashboard/site-metrics/anchors" : "anchors",
  "/dashboard/site-metrics/index-pages" : "indexed-pages"
}

watch(
  () => route.path,
  (newPath) => {
    if (routeTabMap[newPath]) {
      activeTab.value = routeTabMap[newPath]
    }
  },
  { immediate: true }
)

onMounted(async () => {
  try {
    histogramLoading.value = true
    statsLoading.value = true
    if(siteMatrics.getBacklinkScore && siteMatrics.getRefDomain && siteMatrics.getRefIpScore){
      stats.value.backlinks = siteMatrics.getBacklinkScore
      stats.value.referringDomains = siteMatrics.getRefDomain
      stats.value.referringIps = siteMatrics.getRefIpScore
      statsLoading.value = false
    }else{
      await getSiteMatriceDataCalcData()
    }
    histogramLoading.value = true;
    let HistogramData = null  // <-- declare here

    if (
      !siteMatrics.getNewLinks &&
      !siteMatrics.getNewRef &&
      !siteMatrics.getNewRef &&
      !siteMatrics.getLostRefDomainsData &&
      !siteMatrics.getLostLinksData
    ) {
      HistogramData = await getBackLiksHistogramData()
      newLinksData.value = HistogramData.data.periods.map(p => p.new_links)
      newRefDomainsData.value = HistogramData.data.periods.map(p => p.new_ref_domains)
      lostRefDomainsData.value = HistogramData.data.periods.map(p => p.lost_ref_domains)
      lostLinksData.value = HistogramData.data.periods.map(p => p.lost_links)

      siteMatrics.setNewLinks(newLinksData.value)
      siteMatrics.setNewRefDomain(newRefDomainsData.value)
      siteMatrics.setLostRefDomainsData(lostRefDomainsData.value)
      siteMatrics.setLostLinksData(lostLinksData.value)
    } else {
      newLinksData.value = siteMatrics.getNewLinks
      newRefDomainsData.value = siteMatrics.getNewRef
      lostRefDomainsData.value = siteMatrics.getLostRefDomainsData
      lostLinksData.value = siteMatrics.getLostLinksData

      HistogramData = { data: { periods: siteMatrics.getNewLinks.map((_, i) => ({ start: new Date().toISOString() })) } }  
      // fake object only to keep formatter happy (replace with real stored dates if available)

      histogramLoading.value = false
    }
    
    // Formatter for "Jan 27 2025"
    const formatter = new Intl.DateTimeFormat('en-US', {
      month: 'short',
      day: '2-digit',
      year: 'numeric'
    })

    const HitoricalChartDateFromatter = new Intl.DateTimeFormat('en-US', {
      month: 'short',
      day: '2-digit',
      // year: 'numeric'
    })
    timeLabels.value = HistogramData.data.periods.map(p => {
      const date = new Date(p.start)
      return formatter.format(date)
    })

    historicalTimeLabels.value = HistogramData.data.periods.map(p => {
      const date = new Date(p.start)
      return HitoricalChartDateFromatter.format(date)
    })

    histogramLoading.value = false

    const ov = await axios.get('/api/site-metrics/backlinks/stats')
    stats.value = {
      backlinks: ov.data.stats.backlinks,
      referringDomains: ov.data.stats.referringDomains,
      referringIps: ov.data.stats.referringIps
    }
    chart.value = ov.data.chart
    const ls = await axios.get('/api/site-metrics/backlinks/list')
    rows.value = ls.data.data.map(item => ({
      dp: item.dp,
      sourceTitle: item.source.pageTitle,
      sourceUrl: item.source.url,
      sourceMeta: item.source.meta,
      extLinks: item.extLinks,
      intLinks: item.intLinks,
      targetUrl: item.target.url,
      anchorType: item.target.anchorType,
      firstSeen: item.firstSeen,
      lastSeen: item.lastSeen
    }))
  } catch (e) {
    console.error(e)
  }
})
const formatNumber = (value) => {
  const num = Number(value || 0)
  if (num >= 1000000) {
    return (num / 1000000).toFixed(1).replace('.0', '') + 'M'
  } else if (num >= 1000) {
    return (num / 1000).toFixed(1).replace('.0', '') + 'K'
  }
  return num.toString()
}
// Sample indexed pages data
const indexedPagesData = ref([])
</script>