<template>
  <div class="min-h-screen">
 
    <!-- Header Container -->
    <div class="p-4 sm:p-6">
      <!-- Top Form Section -->
      <div class="flex flex-col md:flex-row md:items-center mb-6 gap-4">
        <!-- Input and Dropdown -->
        <div class="flex flex-col sm:flex-row flex-1 gap-2">
          <input
            v-model="websiteInput"
            type="text"
            placeholder="Enter new website"
            class="bg-gray-800 text-white  rounded px-3 py-2 h-10 text-xs  w-full sm:w-64"
          />
          <div class="relative w-full sm:w-32">
            <select
              v-model="selectedOption"
              class="bg-gray-800 text-white border  rounded px-3 py-2 h-10 text-xs w-full appearance-none cursor-pointer"
            >
              <option value="domain">Domain</option>
              <option value="page">Page</option>
              <option value="subdomain">Subdomain</option>
            </select>
            <!-- Dropdown Arrow -->
            <div class="absolute right-2 top-3 pointer-events-none">
              <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 320 512">
                <path d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z"/>
              </svg>
            </div>
          </div>
        </div>
        <!-- Buttons -->
        <div class="flex flex-row gap-2 mt-2 md:mt-0 md:ml-4 w-full md:w-auto">
          <button
            @click="analyze"
            class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded text-sm font-medium transition-colors w-full sm:w-auto"
          >
            Analyze
          </button>
          <button
            @click="share"
            class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded text-sm font-medium flex items-center min-w-[97px]  w-full sm:w-auto"
          >
            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 640 512">
              <path d="M579.8 267.7c56.5-56.5 56.5-148 0-204.5c-50-50-128.8-56.5-186.3-15.4l-1.6 1.1c-14.4 10.3-17.7 30.3-7.4 44.6s30.3 17.7 44.6 7.4l-1.6 1.1c32.1-22.9 76-19.3 103.8 8.6c31.5 31.5 31.5 82.5 0 114L422.3 334.8c-31.5 31.5-82.5 31.5-114 0c-27.9-27.9-31.5-71.8-8.6-103.8l1.1-1.6c10.3-14.4 6.9-34.4-7.4-44.6s-34.4-6.9-44.6 7.4l-1.1 1.6C206.5 251.2 213 330 263 380c56.5 56.5 148 56.5 204.5 0L579.8 267.7zM60.2 244.3c-56.5 56.5-56.5 148 0 204.5c50 50 128.8 56.5 186.3 15.4l1.6-1.1c-14.4 10.3 17.7 30.3 7.4 44.6s-30.3-17.7-44.6-7.4l-1.6 1.1c-32.1 22.9-76 19.3-103.8-8.6C74 372 74 321 105.5 289.5L217.7 177.2c31.5-31.5 82.5-31.5 114 0c27.9 27.9 31.5 71.8 8.6 103.9l-1.1 1.6c-10.3 14.4-6.9 34.4 7.4 44.6s34.4 6.9 44.6-7.4l1.1-1.6C433.5 260.8 427 182 377 132c-56.5-56.5-148-56.5-204.5 0L60.2 244.3z"/>
            </svg>
            Share
          </button>
        </div>
      </div>
      <!-- Divider -->
      <div class="border-t border-gray-600 mb-6"></div>
      <!-- Website Header -->
      <div class="mb-6">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
          <!-- Title with back arrow and link -->
          <div class="flex items-center">
            <svg  @click="$emit('back')"  class="w-4 h-4 cursor-pointer text-white mr-2" fill="currentColor" viewBox="0 0 24 24">
              <path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.42-1.41L7.83 13H20v-2z"/>
            </svg>
            <a
              :href="websiteUrl"
              target="_blank"
              rel="noopener noreferrer"
              class="text-blue-400 text-xl hover:text-blue-300 flex items-center"
            >
              {{ currentDomain }}
              <svg class="w-3 h-3 ml-2" fill="currentColor" viewBox="0 0 24 24">
                <path d="M19 19H5V5h7V3H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2v-7h-2v7zM14 3v2h3.59l-9.83 9.83 1.41 1.41L19 6.41V10h2V3h-7z"/>
              </svg>
            </a>
          </div>
          <!-- Refetch Button -->
          <div class="w-full sm:w-auto mt-2 sm:mt-0 flex justify-start sm:justify-end">
            <button
              @click="refetch"
              class="bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded text-sm font-medium ml-0 sm:ml-2 flex items-center w-full sm:w-auto"
            >
              <svg class="w-4 h-4 mr-1 mb-0.5" fill="currentColor" viewBox="0 0 512 512">
                <path d="M94 187.1C120.8 124.1 183.3 80 256 80c39.7 0 77.8 15.8 105.9 43.9l4.1 4.1-35.7 35.7c-6.6 6.6-10.3 15.6-10.3 25c0 19.5 15.8 35.3 35.3 35.3L472 224c13.3 0 24-10.7 24-24l0-116.7C496 63.8 480.2 48 460.7 48c-9.4 0-18.3 3.7-25 10.3L400 94.1l-4.1-4.1C358.8 52.8 308.5 32 256 32C163.4 32 83.9 88.2 49.8 168.3c-5.2 12.2 .5 26.3 12.7 31.5s26.3-.5 31.5-12.7zm368 157c5.2-12.2-.4-26.3-12.6-31.5s-26.3 .4-31.5 12.6C391 388.1 328.6 432 256 432c-39.7 0-77.8-15.8-105.9-43.9l-4.1-4.1 35.7-35.7c6.6-6.6 10.3-15.6 10.3-25c0-19.5-15.8-35.3-35.3-35.3L40 288c-13.3 0-24 10.7-24 24l0 116.7C16 448.2 31.8 464 51.3 464c9.4 0 18.3-3.7 25-10.3L112 417.9l4.1 4.1C153.2 459.2 203.5 480 256 480c92.5 0 171.8-56 206-135.9zM448 176l-62.1 0L448 113.9l0 62.1zM64 336l62.1 0L64 398.1 64 336z"/>
              </svg>
              Refetch
            </button>
          </div>
        </div>
      </div>
      <!-- Tags and Last Update -->
      <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 gap-2">
        <div class="flex items-center">
          <div class="bg-gray-700 px-3 py-1 rounded-full text-xs">
            <span class="text-gray-300">Domain-level report</span>
          </div>
        </div>
        <div class="text-gray-400 text-sm">
          Last update: {{ lastUpdate }}
        </div>
      </div>
      <!-- Website Preview -->
      <div class="flex flex-col lg:flex-row items-start gap-4 lg:gap-8" style="margin: 23px 0 5px;">
        <div class="max-w-full lg:max-w-[660px] w-full">
          <h1 class="text-xl sm:text-2xl font-bold text-white mb-2">
            {{ siteTitle }}
          </h1>
          <p class="text-gray-300 text-sm leading-relaxed">
            {{ siteDescription }}
          </p>
          <div class="max-h-40 w-full sm:w-[250px] overflow-hidden rounded border border-gray-600 mt-4 lg:mt-9 flex-shrink-0">
          <img
            :src="screenshotUrl"
            :alt="currentDomain"
            class="w-full sm:w-[250px] h-[156px] object-cover"
            loading="lazy"
          />
        </div>
        </div>
       
      </div>
    </div>
    <!-- Main Tabs Section -->
    <div class="bg-gray-100 px-2 sm:px-4 md:px-6 rounded-lg">
      <div class="rounded-lg overflow-hidden">
        <!-- Tabs Navigation -->
        <div class="border-b border-gray-200 relative overflow-x-auto">
          <nav class="flex flex-nowrap overflow-x-auto">
            <button 
              v-for="tab in tabs" 
              :key="tab.key"
              @click="activeTab = tab.key"
              :class="[
                'whitespace-nowrap px-4 py-3 text-sm font-medium border-b-2 transition-colors',
                activeTab === tab.key 
                  ? 'border-blue-500 text-blue-600 bg-blue-50' 
                  : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'
              ]"
            >
              {{ tab.name }}
            </button>
          </nav>
        </div>
        <!-- Tab Content -->
        <transition name="tab-fade" mode="out-in">
          <div class="p-2 sm:p-4 md:p-6" :key="activeTab" style="background: transparent;">
            <!-- Overview Tab -->
            <div v-if="activeTab === 'overview'" class="space-y-6">
              <!-- Metrics Row -->
              <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 sm:gap-6">
                <!-- Domain Authority -->
                <div class="space-y-2 border-r border-gray-700/10">
                  <div class="flex items-center gap-2">
                    <span class="text-sm font-medium text-gray-700 uppercase">DOMAIN AUTHORITY</span>
                    <svg class="w-4 h-4 text-gray-400 cursor-help" fill="currentColor" viewBox="0 0 448 512">
                      <path d="M96 32C43 32 0 75 0 128V384c0 53 43 96 96 96H352c53 0 96-43 96-96V128c0-53-43-96-96-96H96zM208 384c-8.8 0-16-7.2-16-16s7.2-16 16-16s16 7.2 16 16s-7.2 16-16 16zM208 352c0 8.8-7.2 16-16 16s-16-7.2-16-16V240c0-8.8 7.2-16 16-16s16 7.2 16 16V352z"/>
                    </svg>
                  </div>
                  <div style="display: flex; height: 32px;">
                    <h5 class="text-3xl font-bold text-gray-900">{{ result.da || 57 }}</h5>
                    <div class="flex items-center ml-2">
                      <div class="w-2 h-2 bg-yellow-500 rounded-full mr-1"></div>
                      <span class="text-sm text-gray-600">Average</span>
                    </div>
                  </div>
                  <span style="color: #4E5156; display: block; text-align: left; font-size: 14px;">Ahrefs Domain Rating:
                    <span class="inline-flex items-center ml-1" style="color: #F44343;">
                      <span class="w-2 h-2 rounded-full mr-1" style="background: #F44343;"></span>29
                    </span>
                  </span>
                  <span style="color: #4E5156; display: block; text-align: left; font-size: 14px;">Spam Score:
                    <span class="inline-flex items-center ml-1" style="color: #0C872F;">
                      <span class="w-2 h-2 rounded-full mr-1" style="background: #0C872F;"></span>1
                    </span>
                  </span>
                </div>
                <!-- Page Authority -->
                <div class="space-y-2 border-r border-gray-700/10">
                  <div class="flex items-center gap-2">
                    <span class="text-sm font-medium text-gray-700 uppercase">PAGE AUTHORITY</span>
                    <svg class="w-4 h-4 text-gray-400 cursor-help" fill="currentColor" viewBox="0 0 448 512">
                      <path d="M96 32C43 32 0 75 0 128V384c0 53 43 96 96 96H352c53 0 96-43 96-96V128c0-53-43-96-96-96H96zM208 384c-8.8 0-16-7.2-16-16s7.2-16 16-16s16 7.2 16 16s-7.2 16-16 16zM208 352c0 8.8-7.2 16-16 16s-16-7.2-16-16V240c0-8.8 7.2-16 16-16s16 7.2 16 16V352z"/>
                    </svg>
                  </div>
                  <div style="display: flex; height: 32px;">
                    <h5 class="text-3xl font-bold text-gray-900">{{ result.pa || 38 }}</h5>
                    <div class="flex items-center ml-2">
                      <div class="w-2 h-2 bg-green-500 rounded-full mr-1"></div>
                      <span class="text-sm text-gray-600">Good</span>
                    </div>
                  </div>
                </div>
                <!-- Linking Domains -->
                <div class="space-y-2 border-r border-gray-700/10">
                  <div class="flex items-center gap-2">
                    <span class="text-sm font-medium text-gray-700 uppercase">LINKING DOMAINS</span>
                    <svg class="w-4 h-4 text-gray-400 cursor-help" fill="currentColor" viewBox="0 0 448 512">
                      <path d="M96 32C43 32 0 75 0 128V384c0 53 43 96 96 96H352c53 0 96-43 96-96V128c0-53-43-96-96-96H96zM208 384c-8.8 0-16-7.2-16-16s7.2-16 16-16s16 7.2 16 16s-7.2 16-16 16zM208 352c0 8.8-7.2 16-16 16s-16-7.2-16-16V240c0-8.8 7.2-16 16-16s16 7.2 16 16V352z"/>
                    </svg>
                  </div>
                  <div style="display: flex; align-items: baseline;">
                    <h5 class="text-3xl font-bold text-gray-900">{{ result.linkingDomains || 496 }}</h5>
                    <div class="flex items-center ml-2" style="color: #F44343;">
                      <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 384 512" style="color: #F44343;"><path d="M169.4 470.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 370.8 224 64c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 306.7L54.6 265.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z"/></svg>5
                    </div>
                  </div>
                  <div style="font-size: 14px; font-weight: 400;"><span style="color: #2AC155;">7 new</span> in last 60 days</div>
                  <div style="font-size: 14px; font-weight: 400;"><span style="color: #F44343;">12 lost</span> in last 60 days</div>
                </div>
                <!-- Linking Pages -->
                <div class="space-y-2 border-r border-gray-700/10">
                  <div class="flex items-center gap-2">
                    <span class="text-sm font-medium text-gray-700 uppercase">LINKING PAGES</span>
                    <svg class="w-4 h-4 text-gray-400 cursor-help" fill="currentColor" viewBox="0 0 448 512">
                      <path d="M96 32C43 32 0 75 0 128V384c0 53 43 96 96 96H352c53 0 96-43 96-96V128c0-53-43-96-96-96H96zM208 384c-8.8 0-16-7.2-16-16s7.2-16 16-16s16 7.2 16 16s-7.2 16-16 16zM208 352c0 8.8-7.2 16-16 16s-16-7.2-16-16V240c0-8.8 7.2-16 16-16s16 7.2 16 16V352z"/>
                    </svg>
                  </div>
                  <div style="display: flex; align-items: baseline;">
                    <h5 class="text-3xl font-bold text-gray-900">{{ result.linkingPages || '4.2K' }}</h5>
                    <div class="flex items-center ml-2" style="color: #F44343;">
                      <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 384 512" style="color: #F44343;"><path d="M169.4 470.6c12.5 12.5 32.8 12.5 45.3 0l160-160c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L224 370.8 224 64c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 306.7L54.6 265.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l160 160z"/></svg>39
                    </div>
                  </div>
                  <div style="font-size: 14px; font-weight: 400;"><span style="color: #2AC155;">21 new</span> in last 60 days</div>
                  <div style="font-size: 14px; font-weight: 400;"><span style="color: #F44343;">60 lost</span> in last 60 days</div>
                </div>
                <!-- Dofollow Pages -->
                <div class="space-y-2 ">
                  <div class="flex items-center gap-2">
                    <span class="text-sm font-medium text-gray-700 uppercase">DOFOLLOW PAGES</span>
                    <svg class="w-4 h-4 text-gray-400 cursor-help" fill="currentColor" viewBox="0 0 448 512">
                      <path d="M96 32C43 32 0 75 0 128V384c0 53 43 96 96 96H352c53 0 96-43 96-96V128c0-53-43-96-96-96H96zM208 384c-8.8 0-16-7.2-16-16s7.2-16 16-16s16 7.2 16 16s-7.2 16-16 16zM208 352c0 8.8-7.2 16-16 16s-16-7.2-16-16V240c0-8.8 7.2-16 16-16s16 7.2 16 16V352z"/>
                    </svg>
                  </div>
                  <div style="display: flex; align-items: baseline;">
                    <h5 class="text-3xl font-bold text-gray-900">3K</h5>
                  </div>
                  <div style="font-size: 14px; font-weight: 400; color: #4E5156;">72% dofollow linking pages</div>
                  <div style="font-size: 14px; font-weight: 400; color: #4E5156;">28% nofollow linking pages</div>
                </div>
              </div>
              <!-- Authority Chart -->
              <div class="bg-white rounded-lg border p-2 sm:p-4 h-60 sm:h-72 flex items-center justify-center overflow-x-auto">
                <div ref="authorityChartRef" style="width: 100%; min-width: 320px; height: 200px; max-height: 260px;"></div>
              </div>
              <!-- Bottom Charts Grid -->
              <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
                <div class="bg-white rounded-lg border p-2 sm:p-4 overflow-x-auto">
                  <div ref="linkingDomainsChartRef" style="height: 200px; min-width: 320px; width: 100%; max-height: 260px;"></div>
                  <div class="border-t pt-4 mt-4">
                    <button class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                      View all Linking Domains
                    </button>
                  </div>
                </div>
                <div class="bg-white rounded-lg border p-2 sm:p-4 overflow-x-auto">
                  <h3 class="font-medium text-gray-900 mb-4">Top Linking Pages</h3>
                  <div class="overflow-x-auto">
                    <table class="w-full text-sm min-w-[320px]">
                      <thead>
                        <tr>
                          <th class="text-left">LINKING URL</th>
                          <th class="text-center">PA</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr v-for="page in topLinkingPages" :key="page.url">
                          <td class="text-left truncate max-w-xs">
                            <a :href="page.url" target="_blank" class="text-blue-600 hover:text-blue-800">{{ page.url.replace('https://', '') }}</a>
                          </td>
                          <td class="text-center">
                            <div class="w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center mx-auto">
                              <span class="text-xs font-medium text-orange-800">{{ page.pa }}</span>
                            </div>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                  <div class="border-t pt-4 mt-4">
                    <button class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                      View all Linking Pages
                    </button>
                  </div>
                </div>
              </div>
              <!-- Top Pages Table -->
              <div class="grid grid-cols-1 gap-4 sm:gap-6">
                <div class="bg-white rounded-lg border p-2 sm:p-4 col-span-2 overflow-x-auto">
                  <h3 class="font-medium text-gray-900 mb-4">Top Pages on this Site
                    <svg class="w-4 h-4 inline ml-1 text-gray-400 cursor-help" fill="currentColor" viewBox="0 0 448 512"><path d="M96 32C43 32 0 75 0 128V384c0 53 43 96 96 96H352c53 0 96-43 96-96V128c0-53-43-96-96-96H96zM208 384c-8.8 0-16-7.2-16-16s7.2-16 16-16s16 7.2 16 16s-7.2 16-16 16zM208 352c0 8.8-7.2 16-16 16s-16-7.2-16-16V240c0-8.8 7.2-16 16-16s16 7.2 16 16V352z"/></svg>
                  </h3>
                  <div class="overflow-x-auto">
                    <table class="w-full text-sm min-w-[320px]">
                      <thead>
                        <tr>
                          <th class="text-left">LINKING URL</th>
                          <th class="text-center">PA</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr v-for="page in topPagesOnSite" :key="page.url">
                          <td class="text-left truncate max-w-xs">
                            <a :href="page.url" target="_blank" class="text-blue-600 hover:text-blue-800">{{ page.url.replace('https://', '') }}</a>
                          </td>
                          <td class="text-center">
                            <div class="w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center mx-auto">
                              <span class="text-xs font-medium text-orange-800">{{ page.pa }}</span>
                            </div>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                  <div class="border-t pt-4 mt-4">
                    <button class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                      View all Pages
                    </button>
                  </div>
                </div>
              </div>
            </div>
            <!-- Other tab contents placeholders -->
            <div v-else-if="activeTab === 'linkingDomains'" class="space-y-6">
              <div class="bg-white rounded-lg p-4 overflow-x-auto">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Linking Domains</h3>
                <table class="w-full text-sm min-w-[700px] mt-6">
                  <thead>
                    <tr>
                      <th class="text-left px-2 py-2">LINKING DOMAIN</th>
                      <th class="text-left px-2 py-2">DA</th>
                      <th class="text-center px-2 py-2">SPAM SCORE</th>
                      <th class="text-center px-2 py-2">DOMAINS LINKING TO</th>
                      <th class="text-center px-2 py-2">DOFOLLOW</th>
                      <th class="text-center px-2 py-2">NOFOLLOW</th>
                      <th class="text-center px-2 py-2">LINKING PAGES</th>
                      <th class="text-center px-2 py-2">ACTIONS</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="row in linkingDomains" :key="row.domain">
                      <td class="text-left px-2 py-2">
                        <a :href="row.url" target="_blank" class="text-blue-600 hover:text-blue-800 flex items-center">
                          {{ row.domain }}
                          <svg class="w-3 h-3 ml-1" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19 19H5V5h7V3H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2v-7h-2v7zM14 3v2h3.59l-9.83 9.83 1.41 1.41L19 6.41V10h2V3h-7z"/>
                          </svg>
                        </a>
                      </td>
                      <td class="text-left px-2 py-2">{{ row.da }}</td>
                      <td class="text-center px-2 py-2">
                        <span class="inline-flex items-center">
                          <span class="w-2 h-2 rounded-full mr-1" :style="{background: row.spam > 20 ? '#F44343' : row.spam > 10 ? '#F1AA3E' : '#0C872F'}"></span>
                          {{ row.spam }}%
                        </span>
                      </td>
                      <td class="text-center px-2 py-2">{{ row.domainsLinkingTo }}</td>
                      <td class="text-center px-2 py-2">{{ row.dofollow }}</td>
                      <td class="text-center px-2 py-2">{{ row.nofollow }}</td>
                      <td class="text-center px-2 py-2">{{ row.linkingPages }}</td>
                      <td class="text-center px-2 py-2">
                        <button class="text-blue-600 hover:text-blue-800 text-xs font-medium border border-blue-200 rounded px-2 py-1">View</button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
            <div v-else-if="activeTab === 'linkingPages'" class="space-y-6">
              <div class="text-center py-8">
                <h3 class="text-lg font-medium text-gray-900 mb-2">Linking Pages</h3>
                <p class="text-gray-600">Content for linking pages tab</p>
              </div>
            </div>
            <div v-else-if="activeTab === 'newLostDomains'" class="space-y-6">
              <div class="text-center py-8">
                <h3 class="text-lg font-medium text-gray-900 mb-2">New/Lost Domains</h3>
                <p class="text-gray-600">Content for new/lost domains tab</p>
              </div>
            </div>
            <div v-else-if="activeTab === 'newLostPages'" class="space-y-6">
              <div class="text-center py-8">
                <h3 class="text-lg font-medium text-gray-900 mb-2">New/Lost Pages</h3>
                <p class="text-gray-600">Content for new/lost pages tab</p>
              </div>
            </div>
            <div v-else-if="activeTab === 'topPages'" class="space-y-6">
              <div class="text-center py-8">
                <h3 class="text-lg font-medium text-gray-900 mb-2">Top Pages</h3>
                <p class="text-gray-600">Content for top pages tab</p>
              </div>
            </div>
            <div v-else-if="activeTab === 'anchorTexts'" class="space-y-6">
              <div class="text-center py-8">
                <h3 class="text-lg font-medium text-gray-900 mb-2">Anchor Texts</h3>
                <p class="text-gray-600">Content for anchor texts tab</p>
              </div>
            </div>
            <div v-else-if="activeTab === 'spamLinks'" class="space-y-6">
              <div class="text-center py-8">
                <h3 class="text-lg font-medium text-gray-900 mb-2">Spam Links</h3>
                <p class="text-gray-600">Content for spam links tab</p>
              </div>
            </div>
          </div>
        </transition>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch, nextTick } from 'vue'
// ECharts integration
import * as echarts from 'echarts'

const authorityChartRef = ref(null)
const linkingDomainsChartRef = ref(null)

// Dynamic chart data for linking domains
const linkingDomainsChartData = ref({
  dates: ['1 Feb 2025', '1 Mar 2025', '1 Apr 2025', '1 May 2025'],
  values: [507, 510, 498, 500]
})

const renderLinkingDomainsChart = () => {
  if (linkingDomainsChartRef.value) {
    // Dispose previous instance if exists
    if (linkingDomainsChartInstance) {
      linkingDomainsChartInstance.dispose()
    }
    linkingDomainsChartInstance = echarts.init(linkingDomainsChartRef.value)
    linkingDomainsChartInstance.setOption({
      tooltip: { trigger: 'axis' },
      xAxis: { type: 'category', data: linkingDomainsChartData.value.dates },
      yAxis: { type: 'value' },
      series: [
        { name: 'Linking Domains', type: 'bar', data: linkingDomainsChartData.value.values, color: '#2D6CCA' }
      ]
    })
    console.log('Chart rendered', linkingDomainsChartRef.value)
  } else {
    console.log('Chart ref is null')
  }
}

onMounted(async () => {
  // Authority Chart (Domain & Page Authority over time)
  if (authorityChartRef.value) {
    const chart = echarts.init(authorityChartRef.value)
    chart.setOption({
      tooltip: { trigger: 'axis' },
      legend: { data: ['Domain Authority', 'Page Authority'] },
      xAxis: { type: 'category', data: ['Jan 2024', 'Apr 2024', 'Jul 2024', 'Oct 2024', 'Jan 2025', 'Apr 2025', 'Jul 2025'] },
      yAxis: { type: 'value' },
      series: [
        { name: 'Domain Authority', type: 'line', data: [54, 55, 56, 56, 57, 57, 57], smooth: true, color: '#E15E83' },
        { name: 'Page Authority', type: 'line', data: [35, 36, 37, 37, 38, 38, 38], smooth: true, color: '#7F4EAD' }
      ]
    })
  }
  // Linking Domains Chart
  if (linkingDomainsChartRef.value) {
    const chart = echarts.init(linkingDomainsChartRef.value)
    chart.setOption({
      tooltip: { trigger: 'axis' },
      xAxis: { type: 'category', data: ['Jul 2024', 'Oct 2024', 'Jan 2025', 'Apr 2025', 'Jul 2025'] },
      yAxis: { type: 'value' },
      series: [
        { name: 'Linking Domains', type: 'bar', data: [470, 480, 490, 495, 496], color: '#2D6CCA' }
      ]
    })
  }
  if (activeTab.value === 'linkingDomains') {
    await nextTick()
    renderLinkingDomainsChart()
  }
})

watch(() => activeTab.value, async (tab) => {
  if (tab === 'linkingDomains') {
    await nextTick()
    renderLinkingDomainsChart()
  }
})
const props = defineProps({
  result: {
    type: Object,
    required: true
  }
})
// Use result prop for dynamic data, fallback to sample if not present
const websiteInput = ref(props.result.url || '')
const selectedOption = ref(props.result.type || 'domain')
const currentDomain = computed(() => props.result.url || 'speedygarageservices.com')
const websiteUrl = computed(() => `https://${currentDomain.value}`)
const lastUpdate = computed(() => (props.result.searchedOn?.date ? `${props.result.searchedOn.date}` : 'Jul 07, 2025'))
const siteTitle = computed(() => props.result.title || 'Best Garage Door Services | Speedy Garage Door Services')
const siteDescription = computed(() => props.result.description || 'Get the best garage door services with Speedy Garage Door Services. Expert repairs, installations, and maintenance for optimal performance. Contact us now!')
const screenshotUrl = computed(() => props.result.screenshotUrl || 'https://storage.googleapis.com/backlink-tool-screenshots/speedygarageservices-1747961355.9167776.png')

const activeTab = ref('overview')
const tabs = ref([
  { key: 'overview', name: 'Overview' },
  { key: 'linkingDomains', name: 'Linking Domains' },
  { key: 'linkingPages', name: 'Linking Pages' },
  { key: 'newLostDomains', name: 'New/Lost Domains' },
  { key: 'newLostPages', name: 'New/Lost Pages' },
  { key: 'topPages', name: 'Top Pages' },
  { key: 'anchorTexts', name: 'Anchor Texts' },
  { key: 'spamLinks', name: 'Spam Links' }
])
const topLinkingPages = ref([
  { url: 'https://google.com/url?q=https%3A%2F%2Fspeedygarageservices.com%2F', pa: 55 },
  { url: 'https://google.com/url?sa=t&url=https%3A%2F%2Fspeedygarageservices.com%2F', pa: 55 },
  { url: 'https://toefl.co.vu/2015/08/choose-online-educational-course-for.html', pa: 55 },
  { url: 'https://speedygarageservices.com/', pa: 38 },
  { url: 'https://speedygarageservices.com/cheap-garage-door-repairs/', pa: 35 }
])
const topPagesOnSite = ref([
  { url: 'https://speedygarageservices.com/', pa: 55 },
  { url: 'https://speedygarageservices.com/garage-door-installation/', pa: 50 },
  { url: 'https://speedygarageservices.com/garage-door-repair/', pa: 48 },
  { url: 'https://speedygarageservices.com/garage-door-maintenance/', pa: 45 },
  { url: 'https://speedygarageservices.com/garage-door-spring-replacement/', pa: 42 }
])
const analyze = () => {
  if (websiteInput.value.trim()) {
    // Here you would typically make an API call to analyze the website
    // For now, just log
    // Optionally emit an event to parent
    // this.$emit('analyze', websiteInput.value, selectedOption.value)
    // For demo, update currentDomain
    // currentDomain.value = websiteInput.value.trim().replace(/^https?:\/\/(www\.)?/, '')
    // ...
  }
}
const share = () => {
  // Implement sharing functionality
}
const refetch = () => {
  // Implement refetch functionality
}

// Linking Domains Table Data (dynamic, ready for API)
const linkingDomains = ref([
  {
    domain: 'google.com',
    url: 'https://www.google.com',
    da: 100,
    spam: 8,
    domainsLinkingTo: '14.8M',
    dofollow: 3,
    nofollow: 0,
    linkingPages: 5,
  },
  {
    domain: 'youtube.com',
    url: 'https://youtube.com',
    da: 100,
    spam: 7,
    domainsLinkingTo: '27.3M',
    dofollow: 1,
    nofollow: 0,
    linkingPages: 2,
  },
])
</script>

<style scoped>
select {
  background-image: none;
}
select::-ms-expand {
  display: none;
}
</style> 