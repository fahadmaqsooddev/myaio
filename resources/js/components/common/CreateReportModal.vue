<template>
  <transition name="fade-modal">
    <div v-if="visible && !sheetMode" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
      <!-- Background overlay -->
      <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0  bg-opacity-75 transition-opacity" aria-hidden="true" @click="closeModal">
        </div>
        <!-- Modal panel -->
        <div
          class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-xl sm:w-full">
          <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
            <div class="create-report-modal">
              <!-- Close button -->
              <div class="absolute top-[-60px] right-[-30px] pt-4 pr-4">
                <button @click="closeModal"
                  class="bg-white rounded-md text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                  <span class="sr-only">Close</span>
                  <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                </button>
              </div>

              <!-- Tabs Navigation -->
              <div class="tabs-header mb-4">
                <nav class="flex space-x-4" aria-label="Report creation steps">
                  <button v-for="(tab, index) in tabs" :key="index" @click="currentTab = index" :class="[
                    'py-2 text-sm font-medium rounded-t-lg flex-1 text-left',
                    currentTab === index
                      ? 'text-black'
                      : 'text-gray-400 hover:text-gray-700'
                  ]">
                    <span class="text-sm font-medium">Step {{ index + 1 }}</span>
                    <br />
                    <span class="text-sm font-medium d-inline-block">{{ tab.name }}</span>
                  </button>
                </nav>
                <!-- progress bar instead of border-b -->
                <div class="w-full h-1 bg-gray-200">
                  <div class="h-full bg-blue-400" :style="{ width: `${(currentTab + 1) * 33.33}%` }"></div>
                </div>
              </div>

              <!-- Location and Date Range -->
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <!-- Location -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                  <CustomDropdown :triggerText="selectedLocation">
                    <template #content="{ close }">
                      <div class="max-h-48 overflow-y-auto">
                        <div v-for="location in locations" :key="location.code"
                          @click="selectLocation(location, close)"
                          class="flex items-center px-4 py-2 hover:bg-gray-50 cursor-pointer">
                          <span class="text-md mr-3">{{ location.flag }}</span>
                          <span class="font-medium text-gray-900">{{ location.name }}</span>
                        </div>
                      </div>
                    </template>
                  </CustomDropdown>
                </div>

                <!-- Date Range -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 mb-1">Date Range</label>
                  <CustomDropdown :triggerText="selectedDateRange">
                    <template #content="{ close }">
                      <div>
                        <div v-for="range in dateRanges" :key="range.value" @click="selectDateRange(range, close)"
                          class="px-4 py-2 hover:bg-gray-50 cursor-pointer">
                          <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="font-medium text-gray-900">{{ range.label }}</span>
                          </div>
                        </div>
                      </div>
                    </template>
                  </CustomDropdown>
                </div>
              </div>

              <!-- Info Alert -->
              <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-4">
                <div class="flex items-start gap-2">
                  <svg class="w-4 h-4 text-blue-600 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                      d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                      clip-rule="evenodd" />
                  </svg>
                  <p class="text-sm text-blue-800">Site and data availability depends on location and date range.</p>
                </div>
              </div>

              <!-- Report Integrations -->
              <div class="mb-4">
                <div class="flex items-center justify-between mb-3">
                  <h3 class="text-md font-semibold text-gray-900">Report Integrations</h3>
                  <span class="text-sm text-gray-500">Include</span>
                </div>

                <div class="space-y-3">
                  <!-- Generate AI Summary -->
                  <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                    <div class="flex items-center gap-3">
                      <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-purple-600" fill="currentColor" viewBox="0 0 24 24">
                          <path
                            d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                        </svg>
                      </div>
                      <div>
                        <h4 class="font-medium text-gray-900 text-sm">Generate AI Summary</h4>
                      </div>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                      <input v-model="formData.integrations.aiSummary" type="checkbox" class="sr-only peer">
                      <div
                        class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600">
                      </div>
                    </label>
                  </div>

                  <!-- Site Explorer -->
                  <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                    <div class="flex items-center gap-3">
                      <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                          <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z" />
                        </svg>
                      </div>
                      <div>
                        <h4 class="font-medium text-gray-900 text-sm">Site Explorer</h4>
                        <p class="text-xs text-gray-500">Select Project</p>
                      </div>
                    </div>
                    <div class="flex items-center gap-3">
                      <CustomDropdown triggerText="Select Project" v-if="formData.integrations.siteExplorer">
                        <template #content="{ close }">
                          <div class="p-2">
                            <div class="px-3 py-2 text-sm text-gray-500">No projects available</div>
                          </div>
                        </template>
                      </CustomDropdown>
                      <label class="relative inline-flex items-center cursor-pointer">
                        <input v-model="formData.integrations.siteExplorer" type="checkbox" class="sr-only peer">
                        <div
                          class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600">
                        </div>
                      </label>
                    </div>
                  </div>

                  <!-- MY AIO Seo -->
                  <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                    <div class="flex items-center gap-3">
                      <div class="w-8 h-8 bg-gray-900 rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-xs">AI</span>
                      </div>
                      <div>
                        <div class="flex items-center gap-2">
                          <h4 class="font-medium text-gray-900 text-sm">MY AIO Seo</h4>
                          <span
                            class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Beta</span>
                        </div>
                        <p class="text-xs text-gray-500">Select Project</p>
                      </div>
                    </div>
                    <div class="flex items-center gap-3">
                      <CustomDropdown triggerText="Select Project" v-if="formData.integrations.myAioSeo">
                        <template #content="{ close }">
                          <div class="p-2">
                            <div class="px-3 py-2 text-sm text-gray-500">No projects available</div>
                          </div>
                        </template>
                      </CustomDropdown>
                      <label class="relative inline-flex items-center cursor-pointer">
                        <input v-model="formData.integrations.myAioSeo" type="checkbox" class="sr-only peer">
                        <div
                          class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600">
                        </div>
                      </label>
                    </div>
                  </div>

                  <!-- Orders & Tasks -->
                  <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                    <div class="flex items-center gap-3">
                      <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-purple-600" fill="currentColor" viewBox="0 0 24 24">
                          <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                      </div>
                      <div>
                        <h4 class="font-medium text-gray-900 text-sm">Orders & Tasks</h4>
                        <p class="text-xs text-gray-500">Select Project</p>
                      </div>
                    </div>
                    <div class="flex items-center gap-3">
                      <CustomDropdown triggerText="Select Project" v-if="formData.integrations.ordersTasks">
                        <template #content="{ close }">
                          <div class="p-2">
                            <div class="px-3 py-2 text-sm text-gray-500">No projects available</div>
                          </div>
                        </template>
                      </CustomDropdown>
                      <label class="relative inline-flex items-center cursor-pointer">
                        <input v-model="formData.integrations.ordersTasks" type="checkbox" class="sr-only peer">
                        <div
                          class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600">
                        </div>
                      </label>
                    </div>
                  </div>

                  <!-- Google Analytics -->
                  <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                    <div class="flex items-center gap-3">
                      <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-orange-600" fill="currentColor" viewBox="0 0 24 24">
                          <path
                            d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                          <path
                            d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                          <path
                            d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" />
                          <path
                            d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" />
                        </svg>
                      </div>
                      <div>
                        <h4 class="font-medium text-gray-900 text-sm">Google Analytics</h4>
                        <p class="text-xs text-gray-500">Select Project</p>
                      </div>
                    </div>
                    <div class="flex items-center gap-3">
                      <CustomDropdown triggerText="Select Project" v-if="formData.integrations.googleAnalytics">
                        <template #content="{ close }">
                          <div class="p-2">
                            <div class="px-3 py-2 text-sm text-gray-500">No projects available</div>
                          </div>
                        </template>
                      </CustomDropdown>
                      <label class="relative inline-flex items-center cursor-pointer">
                        <input v-model="formData.integrations.googleAnalytics" type="checkbox" class="sr-only peer">
                        <div
                          class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600">
                        </div>
                      </label>
                    </div>
                  </div>
                </div>

                <!-- Connect Button -->
                <div class="my-4">
                  <button
                    class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors font-medium text-sm">
                    + Connect
                  </button>
                </div>
              </div>

            </div>

            <!-- Step 2: Scheduled emails -->
            <div v-show="currentTab === 1" class="space-y-4">
              <!-- Recipients Section -->
              <div class="mb-4">
                <div class="flex items-center justify-between mb-3">
                  <h3 class="text-md font-semibold text-gray-900">Recipients: {{ formData.recipients.length }}</h3>
                </div>

                <!-- Location and Date Range -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                  <!-- Location -->
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                    <CustomDropdown :triggerText="selectedLocation">
                      <template #content="{ close }">
                        <div class="max-h-48 overflow-y-auto">
                          <div v-for="location in locations" :key="location.code"
                            @click="selectLocation(location, close)"
                            class="flex items-center px-4 py-2 hover:bg-gray-50 cursor-pointer">
                            <span class="text-md mr-3">{{ location.flag }}</span>
                            <span class="font-medium text-gray-900">{{ location.name }}</span>
                          </div>
                        </div>
                      </template>
                    </CustomDropdown>
                  </div>

                  <!-- Date Range -->
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date Range</label>
                    <CustomDropdown :triggerText="selectedDateRange">
                      <template #content="{ close }">
                        <div>
                          <div v-for="range in dateRanges" :key="range.value" @click="selectDateRange(range, close)"
                            class="px-4 py-2 hover:bg-gray-50 cursor-pointer">
                            <div class="flex items-center gap-2">
                              <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                              </svg>
                              <span class="font-medium text-gray-900">{{ range.label }}</span>
                            </div>
                          </div>
                        </div>
                      </template>
                    </CustomDropdown>
                  </div>
                </div>

                <!-- Info Alert -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-4">
                  <div class="flex items-start gap-2">
                    <svg class="w-4 h-4 text-blue-600 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd"
                        d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                        clip-rule="evenodd" />
                    </svg>
                    <p class="text-sm text-blue-800">Site and data availability depends on location and date range.</p>
                  </div>
                </div>

                <!-- Report Integrations -->
                <div class="mb-4">
                  <div class="flex items-center justify-between mb-3">
                    <h3 class="text-md font-semibold text-gray-900">Report Integrations</h3>
                    <span class="text-sm text-gray-500">Include</span>
                  </div>

                  <div class="space-y-3">
                    <!-- Generate AI Summary -->
                    <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                      <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                          <svg class="w-5 h-5 text-purple-600" fill="currentColor" viewBox="0 0 24 24">
                            <path
                              d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                          </svg>
                        </div>
                        <div>
                          <h4 class="font-medium text-gray-900 text-sm">Generate AI Summary</h4>
                        </div>
                      </div>
                      <label class="relative inline-flex items-center cursor-pointer">
                        <input v-model="formData.integrations.aiSummary" type="checkbox" class="sr-only peer">
                        <div
                          class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600">
                        </div>
                      </label>
                    </div>

                    <!-- Site Explorer -->
                    <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                      <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                          <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z" />
                          </svg>
                        </div>
                        <div>
                          <h4 class="font-medium text-gray-900 text-sm">Site Explorer</h4>
                          <p class="text-xs text-gray-500">Select Project</p>
                        </div>
                      </div>
                      <div class="flex items-center gap-3">
                        <CustomDropdown triggerText="Select Project" v-if="formData.integrations.siteExplorer">
                          <template #content="{ close }">
                            <div class="p-2">
                              <div class="px-3 py-2 text-sm text-gray-500">No projects available</div>
                            </div>
                          </template>
                        </CustomDropdown>
                        <label class="relative inline-flex items-center cursor-pointer">
                          <input v-model="formData.integrations.siteExplorer" type="checkbox" class="sr-only peer">
                          <div
                            class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600">
                          </div>
                        </label>
                      </div>
                    </div>

                    <!-- MY AIO Seo -->
                    <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                      <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-gray-900 rounded-lg flex items-center justify-center">
                          <span class="text-white font-bold text-xs">AI</span>
                        </div>
                        <div>
                          <div class="flex items-center gap-2">
                            <h4 class="font-medium text-gray-900 text-sm">MY AIO Seo</h4>
                            <span
                              class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Beta</span>
                          </div>
                          <p class="text-xs text-gray-500">Select Project</p>
                        </div>
                      </div>
                      <div class="flex items-center gap-3">
                        <CustomDropdown triggerText="Select Project" v-if="formData.integrations.myAioSeo">
                          <template #content="{ close }">
                            <div class="p-2">
                              <div class="px-3 py-2 text-sm text-gray-500">No projects available</div>
                            </div>
                          </template>
                        </CustomDropdown>
                        <label class="relative inline-flex items-center cursor-pointer">
                          <input v-model="formData.integrations.myAioSeo" type="checkbox" class="sr-only peer">
                          <div
                            class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600">
                          </div>
                        </label>
                      </div>
                    </div>

                    <!-- Orders & Tasks -->
                    <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                      <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                          <svg class="w-5 h-5 text-purple-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                          </svg>
                        </div>
                        <div>
                          <h4 class="font-medium text-gray-900 text-sm">Orders & Tasks</h4>
                          <p class="text-xs text-gray-500">Select Project</p>
                        </div>
                      </div>
                      <div class="flex items-center gap-3">
                        <CustomDropdown triggerText="Select Project" v-if="formData.integrations.ordersTasks">
                          <template #content="{ close }">
                            <div class="p-2">
                              <div class="px-3 py-2 text-sm text-gray-500">No projects available</div>
                            </div>
                          </template>
                        </CustomDropdown>
                        <label class="relative inline-flex items-center cursor-pointer">
                          <input v-model="formData.integrations.ordersTasks" type="checkbox" class="sr-only peer">
                          <div
                            class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600">
                          </div>
                        </label>
                      </div>
                    </div>

                    <!-- Google Analytics -->
                    <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                      <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center">
                          <svg class="w-5 h-5 text-orange-600" fill="currentColor" viewBox="0 0 24 24">
                            <path
                              d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                            <path
                              d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                            <path
                              d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" />
                            <path
                              d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" />
                          </svg>
                        </div>
                        <div>
                          <h4 class="font-medium text-gray-900 text-sm">Google Analytics</h4>
                          <p class="text-xs text-gray-500">Select Project</p>
                        </div>
                      </div>
                      <div class="flex items-center gap-3">
                        <CustomDropdown triggerText="Select Project" v-if="formData.integrations.googleAnalytics">
                          <template #content="{ close }">
                            <div class="p-2">
                              <div class="px-3 py-2 text-sm text-gray-500">No projects available</div>
                            </div>
                          </template>
                        </CustomDropdown>
                        <label class="relative inline-flex items-center cursor-pointer">
                          <input v-model="formData.integrations.googleAnalytics" type="checkbox" class="sr-only peer">
                          <div
                            class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600">
                          </div>
                        </label>
                      </div>
                    </div>
                  </div>

                  <!-- Connect Button -->
                  <div class="my-4">
                    <button
                      class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors font-medium text-sm">
                      + Connect
                    </button>
                  </div>
                </div>

              </div>

              <!-- Step 2: Scheduled emails -->
              <div v-show="currentTab === 1" class="space-y-4">
                <!-- Recipients Section -->
                <div class="mb-4">
                  <div class="flex items-center justify-between mb-3">
                    <h3 class="text-md font-semibold text-gray-900">Recipients: {{ formData.recipients.length }}</h3>
                  </div>

                  <!-- Location and Date Range -->
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <!-- Location -->
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                      <CustomDropdown :triggerText="selectedLocation">
                        <template #content="{ close }">
                          <div class="max-h-48 overflow-y-auto">
                            <div v-for="location in locations" :key="location.code"
                              @click="selectLocation(location, close)"
                              class="flex items-center px-4 py-2 hover:bg-gray-50 cursor-pointer">
                              <span class="text-md mr-3">{{ location.flag }}</span>
                              <span class="font-medium text-gray-900">{{ location.name }}</span>
                            </div>
                          </div>
                        </template>
                      </CustomDropdown>
                    </div>

                    <!-- Date Range -->
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">Date Range</label>
                      <CustomDropdown :triggerText="selectedDateRange">
                        <template #content="{ close }">
                          <div>
                            <div v-for="range in dateRanges" :key="range.value" @click="selectDateRange(range, close)"
                              class="px-4 py-2 hover:bg-gray-50 cursor-pointer">
                              <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span class="font-medium text-gray-900">{{ range.label }}</span>
                              </div>
                            </div>
                          </div>
                        </template>
                      </CustomDropdown>
                    </div>
                  </div>

                  <!-- Info Alert -->
                  <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-4">
                    <div class="flex items-start gap-2">
                      <svg class="w-4 h-4 text-blue-600 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                          d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                          clip-rule="evenodd" />
                      </svg>
                      <p class="text-sm text-blue-800">Site and data availability depends on location and date range.</p>
                    </div>
                  </div>

                  <!-- Report Integrations -->
                  <div class="mb-4">
                    <div class="flex items-center justify-between mb-3">
                      <h3 class="text-md font-semibold text-gray-900">Report Integrations</h3>
                      <span class="text-sm text-gray-500">Include</span>
                    </div>

                    <div class="space-y-3">
                      <!-- Generate AI Summary -->
                      <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                        <div class="flex items-center gap-3">
                          <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-purple-600" fill="currentColor" viewBox="0 0 24 24">
                              <path
                                d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                            </svg>
                          </div>
                          <div>
                            <h4 class="font-medium text-gray-900 text-sm">Generate AI Summary</h4>
                          </div>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                          <input v-model="formData.integrations.aiSummary" type="checkbox" class="sr-only peer">
                          <div
                            class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600">
                          </div>
                        </label>
                      </div>

                      <!-- Site Explorer -->
                      <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                        <div class="flex items-center gap-3">
                          <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                              <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z" />
                            </svg>
                          </div>
                          <div>
                            <h4 class="font-medium text-gray-900 text-sm">Site Explorer</h4>
                            <p class="text-xs text-gray-500">Select Project</p>
                          </div>
                        </div>
                        <div class="flex items-center gap-3">
                          <CustomDropdown triggerText="Select Project" v-if="formData.integrations.siteExplorer">
                            <template #content="{ close }">
                              <div class="p-2">
                                <div class="px-3 py-2 text-sm text-gray-500">No projects available</div>
                              </div>
                            </template>
                          </CustomDropdown>
                          <label class="relative inline-flex items-center cursor-pointer">
                            <input v-model="formData.integrations.siteExplorer" type="checkbox" class="sr-only peer">
                            <div
                              class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600">
                            </div>
                          </label>
                        </div>
                      </div>

                      <!-- MY AIO Seo -->
                      <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                        <div class="flex items-center gap-3">
                          <div class="w-8 h-8 bg-gray-900 rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold text-xs">AI</span>
                          </div>
                          <div>
                            <div class="flex items-center gap-2">
                              <h4 class="font-medium text-gray-900 text-sm">MY AIO Seo</h4>
                              <span
                                class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Beta</span>
                            </div>
                            <p class="text-xs text-gray-500">Select Project</p>
                          </div>
                        </div>
                        <div class="flex items-center gap-3">
                          <CustomDropdown triggerText="Select Project" v-if="formData.integrations.myAioSeo">
                            <template #content="{ close }">
                              <div class="p-2">
                                <div class="px-3 py-2 text-sm text-gray-500">No projects available</div>
                              </div>
                            </template>
                          </CustomDropdown>
                          <label class="relative inline-flex items-center cursor-pointer">
                            <input v-model="formData.integrations.myAioSeo" type="checkbox" class="sr-only peer">
                            <div
                              class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600">
                            </div>
                          </label>
                        </div>
                      </div>

                      <!-- Orders & Tasks -->
                      <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                        <div class="flex items-center gap-3">
                          <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-purple-600" fill="currentColor" viewBox="0 0 24 24">
                              <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                          </div>
                          <div>
                            <h4 class="font-medium text-gray-900 text-sm">Orders & Tasks</h4>
                            <p class="text-xs text-gray-500">Select Project</p>
                          </div>
                        </div>
                        <div class="flex items-center gap-3">
                          <CustomDropdown triggerText="Select Project" v-if="formData.integrations.ordersTasks">
                            <template #content="{ close }">
                              <div class="p-2">
                                <div class="px-3 py-2 text-sm text-gray-500">No projects available</div>
                              </div>
                            </template>
                          </CustomDropdown>
                          <label class="relative inline-flex items-center cursor-pointer">
                            <input v-model="formData.integrations.ordersTasks" type="checkbox" class="sr-only peer">
                            <div
                              class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600">
                            </div>
                          </label>
                        </div>
                      </div>

                      <!-- Google Analytics -->
                      <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                        <div class="flex items-center gap-3">
                          <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-orange-600" fill="currentColor" viewBox="0 0 24 24">
                              <path
                                d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                              <path
                                d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                              <path
                                d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" />
                              <path
                                d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" />
                            </svg>
                          </div>
                          <div>
                            <h4 class="font-medium text-gray-900 text-sm">Google Analytics</h4>
                            <p class="text-xs text-gray-500">Select Project</p>
                          </div>
                        </div>
                        <div class="flex items-center gap-3">
                          <CustomDropdown triggerText="Select Project" v-if="formData.integrations.googleAnalytics">
                            <template #content="{ close }">
                              <div class="p-2">
                                <div class="px-3 py-2 text-sm text-gray-500">No projects available</div>
                              </div>
                            </template>
                          </CustomDropdown>
                          <label class="relative inline-flex items-center cursor-pointer">
                            <input v-model="formData.integrations.googleAnalytics" type="checkbox" class="sr-only peer">
                            <div
                              class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600">
                            </div>
                          </label>
                        </div>
                      </div>
                    </div>

                    <!-- Connect Button -->
                    <div class="mb-4">
                      <button
                        class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition-colors font-medium text-sm">
                        + Connect
                      </button>
                    </div>
                  </div>

                </div>

                <!-- Step 2: Scheduled emails -->
                <div v-show="currentTab === 1" class="space-y-4">
                  <!-- Recipients Section -->
                  <div class="mb-4">
                    <div class="flex items-center justify-between mb-3">
                      <h3 class="text-md font-semibold text-gray-900">Recipients: {{ formData.recipients.length }}</h3>
                    </div>

                    <!-- Add Recipients -->
                    <div class="space-y-2">
                      <div v-for="(recipient, index) in formData.recipients" :key="index" class="flex items-center gap-2">
                        <input v-model="formData.recipients[index]" type="email" placeholder="Enter email address"
                          class="flex-1 px-4 py-2 text-base border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-gray-900" />
                        <button @click="removeRecipient(index)"
                          class="p-2 text-gray-400 hover:text-red-600 transition-colors">
                          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                          </svg>
                        </button>
                      </div>
                    </div>

                    <!-- Info Alert -->
                    <div v-if="formData.recipients.length === 0"
                      class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-3">
                      <div class="flex items-start gap-2">
                        <svg class="w-4 h-4 text-blue-600 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                          <path fill-rule="evenodd"
                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                            clip-rule="evenodd" />
                        </svg>
                        <p class="text-sm text-blue-800">Empty recipients will be ignored.</p>
                      </div>
                    </div>

                    <!-- Add Recipient Button -->
                    <button @click="addRecipient" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                      + Add recipient
                    </button>
                  </div>

                  <!-- Email Frequency Section -->
                  <div class="mb-4">
                    <h3 class="text-md font-semibold text-gray-900 mb-3">Email Frequency</h3>
                    <div class="flex flex-wrap gap-3">
                      <label v-for="frequency in frequencies" :key="frequency.value" class="flex items-center">
                        <input v-model="formData.frequency" :value="frequency.value" type="radio" class="sr-only peer" />
                        <div
                          class="px-4 py-2 border border-gray-300 rounded-full cursor-pointer transition-colors peer-checked:bg-blue-600  peer-checked:border-blue-600 hover:border-blue-400">
                          <span class="text-sm font-medium"
                            :class="formData.frequency === frequency.value ? 'text-white' : 'text-gray-900'">
                            {{ frequency.label }}
                          </span>
                        </div>
                      </label>
                    </div>
                  </div>

                  <!-- Day Selection -->
                  <div class="mb-4">
                    <h3 class="text-md font-semibold text-gray-900 mb-3">On which day should the email be sent?</h3>
                    <CustomDropdown :triggerText="selectedDay">
                      <template #content="{ close }">
                        <div>
                          <div v-for="day in days" :key="day.value" @click="selectDay(day, close)"
                            class="px-4 py-2 hover:bg-gray-50 cursor-pointer">
                            <span class="font-medium text-gray-900">{{ day.label }}</span>
                          </div>
                        </div>
                      </template>
                    </CustomDropdown>
                  </div>

                  <!-- Dispatch Status -->
                  <div class="mb-4">
                    <h3 class="text-md font-semibold text-gray-900 mb-3">Dispatch status</h3>
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                      <div class="flex items-center">
                        <label class="relative inline-flex items-center cursor-pointer">
                          <input v-model="dispatchEnabled" type="checkbox" class="sr-only peer">
                          <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                      </div>
                      <p class="text-sm" :class="dispatchEnabled ? 'text-gray-700' : 'text-gray-400'">
                        Send email reports to <strong>{{formData.recipients.filter(r => r.trim()).length}} recipients</strong>,
                        <strong>{{ formData.frequency }}</strong> on <strong>{{ selectedDay }}</strong>.
                      </p>
                    </div>
                  </div>
                </div>

                <!-- Step 3: Report Data & Layout -->
                <div v-show="currentTab === 2" class="space-y-6">
                  <div class="text-gray-600 text-base mb-2">
                    You can change the report layout later.
                  </div>
                  <div class="flex gap-6">
                    <!-- Default Layout Card -->
                    <label
                      class="flex-1 border rounded-xl p-6 cursor-pointer transition-all duration-150 flex flex-col items-center justify-center
                      hover:shadow-md"
                      :class="reportLayout === 'default' ? 'border-blue-400 bg-blue-50 ring-2 ring-blue-300' : 'border-gray-200 bg-white'"
                    >
                      <input
                        type="radio"
                        class="sr-only"
                        value="default"
                        v-model="reportLayout"
                      />
                      <!-- Icon -->
                      <div class="mb-4">
                        <!-- Replace with your icon or SVG -->
                        <svg width="48" height="48" fill="none">
                          <rect x="8" y="12" width="32" height="24" rx="6" fill="#2563eb" fill-opacity="0.7"/>
                          <rect x="14" y="18" width="8" height="4" rx="2" fill="#fff"/>
                          <rect x="14" y="24" width="8" height="4" rx="2" fill="#fff"/>
                          <rect x="26" y="18" width="10" height="10" rx="2" fill="#93c5fd"/>
                        </svg>
                      </div>
                      <div class="font-semibold text-lg text-gray-900 mb-1">Default Layout</div>
                      <div class="text-gray-500 text-sm">View all available data</div>
                    </label>

                    <!-- Custom Layout Card -->
                    <label
                      class="flex-1 border rounded-xl p-6 cursor-pointer transition-all duration-150 flex flex-col items-center justify-center
                      hover:shadow-md"
                      :class="reportLayout === 'custom' ? 'border-blue-400 bg-blue-50 ring-2 ring-blue-300' : 'border-gray-200 bg-white'"
                    >
                      <input
                        type="radio"
                        class="sr-only"
                        value="custom"
                        v-model="reportLayout"
                      />
                      <!-- Icon -->
                      <div class="mb-4">
                        <!-- Replace with your icon or SVG -->
                        <svg width="48" height="48" fill="none">
                          <rect x="8" y="12" width="32" height="24" rx="6" fill="#2563eb" fill-opacity="0.7"/>
                          <rect x="14" y="18" width="8" height="4" rx="2" fill="#fff"/>
                          <rect x="26" y="18" width="10" height="10" rx="2" fill="#60a5fa"/>
                          <path d="M30 28l4-4" stroke="#2563eb" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                      </div>
                      <div class="font-semibold text-lg text-gray-900 mb-1">Custom Layout</div>
                      <div class="text-gray-500 text-sm">Show only the data you need</div>
                    </label>
                  </div>
                </div>
              </div>

              <!-- Footer Actions -->
              <div class="modal-footer mt-4 flex justify-between">
                <div class="flex space-x-2 justify-end w-full">
                  <Button buttonText="Cancel" :isLoading="false" loadingText="Creating..." size="sm" buttonClass="!w-full"
                    @click="closeModal" variant="secondary" />
                  <template v-if="currentTab === 0">
                    <Button buttonText="Next Step" show-icon="true" :isLoading="false" loadingText="Creating..." size="sm"
                      variant="primary" buttonClass="!w-full" @click="currentTab++" :disabled="!isFormValid" />
                  </template>
                  <template v-else-if="currentTab === 1">
                    <Button buttonText="Skip Step" :isLoading="false" loadingText="Creating..." size="sm"
                      variant="secondary" buttonClass="!w-full" @click="currentTab++" />
                    <Button buttonText="Next Step" show-icon="true" :isLoading="false" loadingText="Creating..." size="sm"
                      variant="primary" buttonClass="!w-full" @click="currentTab++" />
                  </template>
                  <template v-else>
                    <Button buttonText="Create Report" show-icon="true" :isLoading="false" loadingText="Creating..."
                      size="sm" variant="primary" buttonClass="!w-full" @click="handleCreateReport" />
                  </template>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div v-else-if="visible && sheetMode" class="fixed inset-0 z-50 flex items-center justify-center">
      <div class="bg-white rounded-lg text-left overflow-hidden shadow-xl sm:max-w-4xl w-full max-h-screen overflow-y-auto z-50">
        <!-- ...sheet mode content... -->
        <!-- (keep all sheet mode content here, unchanged) -->
      </div>
    </div>
  </transition>
</template>

<script>
import CustomDropdown from './CustomDropdown.vue'
import Button from './Button.vue'

export default {
  name: 'CreateReportModal',
  components: {
    CustomDropdown,
    Button
  },
  props: {
    visible: {
      type: Boolean,
      default: false
    },
    initialUrl: {
      type: String,
      default: ''
    },
    sheetMode: {
      type: Boolean,
      default: false
    }
  },
  emits: ['close', 'create-report'],
  data() {
    return {
      currentTab: 0,
      tabs: [
        {
          name: 'Integrations',
          icon: 'information'
        },
        {
          name: 'Scheduled emails',
          icon: 'information'
        },
        {
          name: 'Report Data & Layout',
          icon: 'information'
        }
      ],
      formData: {
        url: '',
        location: 'US',
        dateRange: 'last_1_month',
        integrations: {
          aiSummary: false,
          siteExplorer: false,
          myAioSeo: false,
          ordersTasks: false,
          googleAnalytics: false,
          googleAds: false,
          localSeo: false,
          gbp: false,
          keywordRankTracking: false
        },
        recipients: [],
        frequency: 'weekly',
        day: 'monday'
      },
      urlError: '',
      urlMatches: null,
      selectedLocation: '🇺🇸 United States',
      selectedDateRange: 'Last 1 Month',
      selectedDay: 'Monday',
      frequencies: [
        { value: 'weekly', label: 'Weekly' },
        { value: 'monthly', label: 'Monthly' },
        { value: 'quarterly', label: 'Quarterly' }
      ],
      days: [
        { value: 'monday', label: 'Monday' },
        { value: 'tuesday', label: 'Tuesday' },
        { value: 'wednesday', label: 'Wednesday' },
        { value: 'thursday', label: 'Thursday' },
        { value: 'friday', label: 'Friday' },
        { value: 'saturday', label: 'Saturday' },
        { value: 'sunday', label: 'Sunday' }
      ],
      locations: [
        { code: 'US', name: 'United States', flag: '🇺🇸' },
        { code: 'CA', name: 'Canada', flag: '🇨🇦' },
        { code: 'GB', name: 'United Kingdom', flag: '🇬🇧' },
        { code: 'AU', name: 'Australia', flag: '🇦🇺' },
        { code: 'DE', name: 'Germany', flag: '🇩🇪' },
        { code: 'FR', name: 'France', flag: '🇫🇷' },
        { code: 'ES', name: 'Spain', flag: '🇪🇸' },
        { code: 'IT', name: 'Italy', flag: '🇮🇹' }
      ],
      dateRanges: [
        { value: 'last_1_month', label: 'Last 1 Month' },
        { value: 'last_3_months', label: 'Last 3 Months' },
        { value: 'last_6_months', label: 'Last 6 Months' },
        { value: 'last_12_months', label: 'Last 12 Months' },
        { value: 'custom', label: 'Custom Range' }
      ],
      dispatchEnabled: true,
      reportLayout: 'custom',
    }
  },
  computed: {
    isFormValid() {
      return this.formData.url && !this.urlError && this.urlMatches !== 0
    }
  },
  watch: {
    visible(newVal) {
      if (newVal && this.initialUrl) {
        this.formData.url = this.initialUrl
        this.validateUrl()
      }
    },
    initialUrl(newVal) {
      if (newVal && this.visible) {
        this.formData.url = newVal
        this.validateUrl()
      }
    }
  },
  methods: {
    validateUrl() {
      this.urlError = ''
      this.urlMatches = null

      if (!this.formData.url) {
        return
      }

      // Basic URL validation
      const urlPattern = /^(https?:\/\/)?([\da-z\.-]+)\.([a-z\.]{2,6})([\/\w \.-]*)*\/?$/

      if (!urlPattern.test(this.formData.url)) {
        this.urlError = 'Please enter a valid URL'
        this.urlMatches = 0
        return
      }

      // Ensure URL has protocol
      if (!this.formData.url.startsWith('http://') && !this.formData.url.startsWith('https://')) {
        this.formData.url = 'https://' + this.formData.url
      }

      // Simulate checking for matches (in real app, this would be an API call)
      this.urlMatches = Math.floor(Math.random() * 100) + 1
    },

    selectLocation(location, closeDropdown) {
      this.selectedLocation = `${location.flag} ${location.name}`
      this.formData.location = location.code
      closeDropdown()
    },

    selectDateRange(range, closeDropdown) {
      this.selectedDateRange = range.label
      this.formData.dateRange = range.value
      closeDropdown()
    },

    selectDay(day, closeDropdown) {
      this.selectedDay = day.label
      this.formData.day = day.value
      closeDropdown()
    },

    addRecipient() {
      this.formData.recipients.push('')
    },

    removeRecipient(index) {
      this.formData.recipients.splice(index, 1)
    },

    handleCreateReport() {
      // Emit the form data to parent
      this.$emit('create-report', this.formData)
      this.closeModal()
    },

    closeModal() {
      // Reset form
      this.currentTab = 0
      this.formData.url = ''
      this.formData.recipients = []
      this.formData.frequency = 'weekly'
      this.formData.day = 'monday'
      this.urlError = ''
      this.urlMatches = null
      this.selectedLocation = '🇺🇸 United States'
      this.selectedDateRange = 'Last 1 Month'
      this.selectedDay = 'Monday'
      this.dispatchEnabled = true // Reset dispatchEnabled
      this.reportLayout = 'custom' // Reset reportLayout

      // Reset integrations
      Object.keys(this.formData.integrations).forEach(key => {
        this.formData.integrations[key] = false
      })

      this.$emit('close')
    }
  }
}
</script>

<style scoped>
.create-report-modal {
  position: relative;
}

.form-group {
  @apply mb-4 w-full;
}

.form-group-row {
  @apply flex flex-row gap-2;
}

.form-group-inner-left {
  @apply w-1/3;
}

.form-group-inner-right {
  @apply w-full;
}

.form-label {
  @apply block text-sm font-medium text-gray-700 mb-1;
}

.form-input,
.form-textarea,
.form-select {
  @apply mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-600 focus:ring focus:ring-blue-600 focus:ring-opacity-50;
}

.btn {
  @apply px-4 py-2 rounded-md text-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-2;
}

.btn-primary {
  @apply bg-blue-600 text-white hover:bg-blue-700 focus:ring-blue-500;
}

.btn-secondary {
  @apply bg-gray-200 text-gray-700 hover:bg-gray-300 focus:ring-gray-500;
}

.btn-success {
  @apply bg-green-600 text-white hover:bg-green-700 focus:ring-green-500;
}

/* Toggle switch styles are handled by Tailwind classes */
.slide-sheet-enter-active, .slide-sheet-leave-active {
  transition: transform 0.4s cubic-bezier(.4,0,.2,1), opacity 0.4s;
}
.slide-sheet-enter-from {
  transform: translateX(-100%);
  opacity: 0;
}
.slide-sheet-enter-to {
  transform: translateX(0);
  opacity: 1;
}
.slide-sheet-leave-from {
  transform: translateX(0);
  opacity: 1;
}
.slide-sheet-leave-to {
  transform: translateX(-100%);
  opacity: 0;
}
.fade-modal-enter-active, .fade-modal-leave-active {
  transition: opacity 0.3s;
}
.fade-modal-enter-from, .fade-modal-leave-to {
  opacity: 0;
}
.fade-modal-enter-to, .fade-modal-leave-from {
  opacity: 1;
}
</style>