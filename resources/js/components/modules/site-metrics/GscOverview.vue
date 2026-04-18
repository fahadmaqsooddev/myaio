<template class="font-sans">,
  <!-- GSC not connected hero -->
  <template v-if="!isGscConnected">
    <div class="px-10 flex flex-col gap-2 bg-[#0B0B1F]">
      <div class="relative overflow-hidden rounded-2xl border-1 border-[#2A2B4A] bg-[#131327] p-8 shadow-2xl">
        <div class="relative flex flex-col items-start justify-between gap-6">
          <div class="flex-1 flex items-start justify-between w-full">
            <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between w-full gap-6">
              <!-- Icon + heading -->
              <div class="flex items-center gap-3 mb-3">
                <div class="p-2 bg-[#2d6cca]/10 rounded-lg">
                  <svg class="w-6 h-6 text-[#2d6cca]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M11 5H6a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V9l-5-4h-4z" />
                  </svg>
                </div>
                <h2 class="text-white text-2xl font-bold">Connect your Google Search Console</h2>
              </div>

              <!-- CTA -->
              <div class="shrink-0 -gap-2">
                <button
                  class="group relative inline-flex items-center gap-2.5 px-7 py-3.5 bg-gradient-to-r from-[#2d6cca] to-[#2563eb] text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200"
                  @click="connectGSC">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M13 10V3L4 14h7v7l9-11h-7z" />
                  </svg>
                  <span>Connect Search Console</span>
                  <svg class="w-4 h-4 group-hover:translate-x-0.5 transition-transform" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                  </svg>
                </button>
              </div>
            </div>
          </div>

          <p class="text-[#A8A9C0] text-base leading-relaxed mb-6 max-w-2xl">
            Unlock performance insights by connecting GSC. Track clicks, impressions, CTR, average position,
            sitemaps health, and keyword movements—all in one place.
          </p>

          <!-- Features grid -->
          <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3 w-full">
            <div v-for="item in featuresAfterConnectGSC" :key="item"
              class="flex items-start gap-3 p-3 rounded-lg bg-white/[0.02] border-1 border-white/[0.05] hover:bg-white/[0.04] transition-colors">
              <div class="mt-0.5 p-1 bg-[#8B5CF6]/10 rounded">
                <svg class="w-4 h-4 text-[#8B5CF6]" viewBox="0 0 24 24" fill="none">
                  <path d="M20 6L9 17l-5-5" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                    stroke-linejoin="round" />
                </svg>
              </div>
              <span class="text-[#E5E6F0] text-sm font-medium mt-0.5">{{ item }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </template>

  <div v-else class="min-h-screen bg-[#0B0B1F] flex flex-col">
    <!-- Header -->
    <div class="px-4 lg:px-10 flex flex-col gap-2 bg-[#0B0B1F]">
      <div v-if="gscAccessError"
        class="p-4 mb-4 bg-red-900/20 border-1 border-red-500/30 rounded-lg flex  items-center gap-3">
        <svg class="w-5 h-5 text-red-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd"
            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 101.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
            clip-rule="evenodd" />
        </svg>
        <span class="text-red-300 text-sm flex-1">{{ gscAccessError }}</span>

      </div>
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
          <!-- <h1 class="text-xl lg:text-2xl font-semibold text-white flex items-center gap-2">
            Toppagerankers
          </h1> -->
          <!-- GSC Access Error Banner -->
          <OverviewHeader />
        </div>
        <div class="flex items-center gap-2 p-3 rounded-[14px] bg-[#151533]">
          <ToggleSwitch v-model="gscToggle" :size="18" :check-color="'bg-[#7F56D9]'" :un-check-color="'bg-[#131327]0'"
            :disabled="isTogglingGSC || isLoadingData" />
          <span class="text-[15.38px] font-medium" :class="gscToggle ? 'text-white' : 'text-white'">
            {{ gscToggle ? 'GSC is Connected' : 'GSC is Disconnected' }}
          </span>

          <!-- tiny spinner while we connect/disconnect -->
          <svg v-if="isTogglingGSC" class="animate-spin h-4 w-4 text-white ml-1" viewBox="0 0 24 24" fill="none">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z" />
          </svg>
        </div>

      </div>
      <!-- <GSCPerformanceToolBar v-model="toolbar" class="px-0" /> -->
      <!-- Country and Date Filter Section -->
      <div class="px-0 py-4 bg-[#0B0B1F] flex items-center justify-between gap-6">
        <div class="flex items-center gap-2">
          <!-- Custom Country Selector -->
          <div class="relative w-[200px] min-w-[200px] country-selector-container">
            <button @click="toggleCountryDropdown"
              class="flex items-center justify-between w-full px-4 py-2 bg-[#131327] text-white border-1 border-[#2A2A3E] rounded-lg cursor-pointer transition-colors"
              :class="{ '': isCountryDropdownOpen }">
              <div class="flex items-center gap-3">
                <img :src="`https://flagcdn.com/24x18/${selectedCountry.flag}.png`"
                  :alt="selectedCountry.name + ' flag'" width="24" height="18" class="rounded-sm" />
                <span class="text-sm font-medium">{{ selectedCountry.name }}</span>
              </div>

              <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': isCountryDropdownOpen }"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            <div v-if="isCountryDropdownOpen"
              class="absolute top-full left-0 right-0 mt-1  bg-[#131327] border-1 border-[#2A2A3E] rounded-lg shadow-lg z-50 overflow-hidden">
              <div v-for="country in countries" :key="country.code" @click="selectCountry(country)"
                class="flex items-center gap-3 px-4 py-3 cursor-pointer transition-colors hover:bg-[#0B0B1F]" :class="{
                  '': selectedCountry.code === country.code,
                  'text-white': selectedCountry.code !== country.code
                }">
                <img :src="`https://flagcdn.com/24x18/${country.flag}.png`" :alt="country.name + ' flag'" width="24"
                  height="18" class="rounded-sm" />
                <span class="text-sm text-[#FFFFFF] font-medium">{{ country.name }}</span>

                <svg v-if="selectedCountry.code === country.code" class="w-4 h-4 ml-auto text-purple-600" fill="none"
                  stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
              </div>
            </div>
          </div>

          <!-- Date Range Picker -->
          <div class="relative">
            <button @click="toggleDatePicker"
              class="flex items-center gap-2 px-4 py-2 bg-[#131327] text-white border-1 border-[#2A2A3E]  rounded-lg ">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
              <span class="text-sm">{{ formatDateRange() }}</span>
              <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': isDatePickerOpen }" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>

            <!-- Date Picker Dropdown -->
            <div v-if="isDatePickerOpen"
              class="absolute top-full right-0 mt-2 w-80 bg-[#16162A] rounded-lg shadow-lg border-1 border-[#2A2A3E] z-50">
              <div class="py-2">
                <!-- Quick Options -->
                <div class="space-y-1 mb-4">
                  <button v-for="option in dateOptions" :key="option.label" @click="selectDateOption(option)"
                    class="block w-full text-left px-4 py-3 text-sm text-white rounded hover:bg-[#0B0B1F]"
                    :class="{ '': isSelectedDateOption(option) }">
                    {{ option.label }}
                  </button>
                </div>

                <!-- Custom Range Section -->
                <div v-if="selectedDateOption === 'Custom Range'" class="border-t border-[#2A2A3E] p-4">
                  <div class="grid grid-cols-1 gap-3 mb-4">
                    <!-- Start date -->
                    <div class="relative">
                      <label class="block text-sm font-medium text-white mb-1">Start date</label>
                      <input type="date" v-model="customStartDate"
                        class="date-input w-full pr-10 px-3 py-2 border-1 border-[#242438] bg-[#16162A] rounded text-sm outline-none text-white" />
                      <!-- white calendar icon -->
                      <svg class="pointer-events-none w-4 h-4 absolute right-3 top-[43px] -translate-y-1/2"
                        viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="16" rx="3" fill="none" stroke="#ffffff" stroke-width="2" />
                        <rect x="3" y="5" width="18" height="4" rx="3" fill="#ffffff" opacity="0.18" />
                        <line x1="8" y1="3" x2="8" y2="7" stroke="#ffffff" stroke-width="2" stroke-linecap="round" />
                        <line x1="16" y1="3" x2="16" y2="7" stroke="#ffffff" stroke-width="2" stroke-linecap="round" />
                        <circle cx="8" cy="13" r="1" fill="#ffffff" />
                        <circle cx="12" cy="13" r="1" fill="#ffffff" />
                        <circle cx="16" cy="13" r="1" fill="#ffffff" />
                        <circle cx="8" cy="17" r="1" fill="#ffffff" />
                        <circle cx="12" cy="17" r="1" fill="#ffffff" />
                        <circle cx="16" cy="17" r="1" fill="#ffffff" />
                      </svg>
                    </div>

                    <!-- End date -->
                    <div class="relative">
                      <label class="block text-sm font-medium text-white mb-1">End date</label>
                      <input type="date" v-model="customEndDate"
                        class="date-input w-full pr-10 px-3 py-2 border-1 border-[#242438] bg-[#16162A] rounded text-sm outline-none text-white" />
                      <!-- white calendar icon -->
                      <svg class="pointer-events-none w-4 h-4 absolute right-3 top-[43px] -translate-y-1/2"
                        viewBox="0 0 24 24" aria-hidden="true">
                        <rect x="3" y="5" width="18" height="16" rx="3" fill="none" stroke="#ffffff" stroke-width="2" />
                        <rect x="3" y="5" width="18" height="4" rx="3" fill="#ffffff" opacity="0.18" />
                        <line x1="8" y1="3" x2="8" y2="7" stroke="#ffffff" stroke-width="2" stroke-linecap="round" />
                        <line x1="16" y1="3" x2="16" y2="7" stroke="#ffffff" stroke-width="2" stroke-linecap="round" />
                        <circle cx="8" cy="13" r="1" fill="#ffffff" />
                        <circle cx="12" cy="13" r="1" fill="#ffffff" />
                        <circle cx="16" cy="13" r="1" fill="#ffffff" />
                        <circle cx="8" cy="17" r="1" fill="#ffffff" />
                        <circle cx="12" cy="17" r="1" fill="#ffffff" />
                        <circle cx="16" cy="17" r="1" fill="#ffffff" />
                      </svg>
                    </div>
                  </div>

                  <div class="flex gap-2">
                    <button @click="applyCustomDateRange"
                      class="flex-1 bg-[#2B82F7] text-white px-4 py-2 rounded text-sm hover:bg-blue-700">
                      Apply
                    </button>
                    <button @click="cancelDatePicker"
                      class="flex-1 bg-gray-200 text-[#B0B0B0] px-4 py-2 rounded text-sm hover:bg-gray-300">
                      Cancel
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Refresh / Loader -->
        <div>
          <button v-if="!isLoadingData" @click="refreshAll"
            class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border-1 border-[#2B82F766] bg-[#16162A]"
            :aria-busy="false">
            <svg class="w-4 h-4" fill="white" stroke="white" viewBox="0 0 24 24" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4 4v6h6M20 20v-6h-6M20 9a7 7 0 00-12-4M4 15a7 7 0 0012 4" />
            </svg>
            <span class="text-sm text-white font-medium">Refresh data</span>
          </button>

          <div v-else class="flex items-center gap-2 px-3 py-2 bg-blue-500/20 border-1 border-blue-500/30 rounded-lg"
            aria-busy="true">
            <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-400"></div>
            <span class="text-white text-sm font-medium">
              {{ gscStore.hasInitialData ? 'Updating data...' : 'Loading data...' }}
            </span>
            <span v-if="lastLoadError" class="text-red-300 text-xs ml-2">{{ lastLoadError }}</span>
          </div>
        </div>

      </div>
    </div>

    <!-- Stats Bar - Responsive Grid -->
    <div class="px-4 lg:px-10  bg-[#0B0B1F]">


      <div class="grid grid-cols-2 xl:grid-cols-4 gap-2 pb-4">
        <!-- Backlink Profile  -->
        <div class="col-span-2">
          <div class="rounded-2xl bg-[#16162A] px-6 py-4">
            <div class="text-[24px] font-[600] text-white mb-4">Backlink Profile</div>

            <div class="grid grid-cols-3 w-full gap-2">
              <!-- DR -->
              <div class="rounded-xl bg-[#131327] p-4 flex flex-col gap-3 items-center justify-center">
                <span class="text-[16px] text-white mb-1">DR</span>
                <span v-if="isLoadingMetrics" class="inline-flex items-center justify-center">
                  <span
                    class="animate-spin inline-block h-5 w-5 rounded-full border-2 border-blue-300/80 border-t-transparent"></span>
                </span>
                <span v-else class="text-white text-[40px] font-semibold leading-none">
                  {{ gscStore?.metrics?.backlink_metrics?.domain_rank || '0' }}
                </span>
              </div>

              <!-- Backlinks -->
              <div class="rounded-xl bg-[#131327]  p-4 flex flex-col gap-3 items-center justify-center">
                <span class="text-[16px] text-white mb-1">Backlinks</span>
                <span v-if="isLoadingMetrics" class="inline-flex items-center justify-center">
                  <span
                    class="animate-spin inline-block h-5 w-5 rounded-full border-2 border-white/20 border-t-transparent"></span>
                </span>
                <span v-else class="text-white text-[40px] font-semibold leading-none">
                  {{ gscStore?.metrics?.backlink_metrics?.total_backlinks || '0' }}
                </span>
              </div>

              <!-- Ref Domains -->
              <div class="rounded-xl bg-[#131327]  p-4 flex flex-col gap-3 items-center justify-center">
                <span class="text-[16px] text-white mb-1">Ref Domains</span>
                <span v-if="isLoadingMetrics" class="inline-flex items-center justify-center">
                  <span
                    class="animate-spin inline-block h-5 w-5 rounded-full border-2 border-white/20 border-t-transparent"></span>
                </span>
                <span v-else class="text-white text-[40px] font-semibold leading-none">
                  {{ gscStore?.metrics?.backlink_metrics?.referring_domains || '0' }}
                </span>
              </div>
            </div>
          </div>
        </div>

        <!-- Organic Search -->
        <div class="col-span-2">
          <div class="rounded-2xl bg-[#16162A] px-6 py-4 h-full">
            <div class="text-[24px] font-[600] text-white mb-4">Organic Search</div>

            <div class="grid grid-cols-3 w-full gap-2">
              <!-- Keywords -->
              <div class="rounded-xl bg-[#131327] p-4 flex flex-col gap-3 items-center justify-center">
                <span class="text-[16px] text-white mb-1">Keywords</span>
                <span v-if="isLoadingMetrics" class="inline-flex items-center justify-center">
                  <span
                    class="animate-spin inline-block h-5 w-5 rounded-full border-2 border-white/20 border-t-transparent"></span>
                </span>
                <span v-else class="text-white text-[40px] font-semibold leading-none">
                  {{ gscStore?.metrics?.organic?.keywords || '0' }}
                </span>
              </div>

              <!-- Traffic -->
              <div class="rounded-xl bg-[#131327] p-4 flex flex-col gap-3 items-center justify-center">
                <span class="text-[16px] text-white mb-1">Traffic</span>
                <span v-if="isLoadingMetrics" class="inline-flex items-center justify-center">
                  <span
                    class="animate-spin inline-block h-5 w-5 rounded-full border-2 border-white/20 border-t-transparent"></span>
                </span>
                <span v-else class="text-white text-[40px] font-semibold leading-none">
                  {{ gscStore?.metrics?.organic?.traffic || '0' }}
                </span>
              </div>

              <!-- Impressions -->
              <div class="rounded-xl bg-[#131327] p-4 flex flex-col gap-3 items-center justify-center">
                <span class="text-[16px] text-white mb-1">Impressions</span>
                <span v-if="isLoadingMetrics" class="inline-flex items-center justify-center">
                  <span
                    class="animate-spin inline-block h-5 w-5 rounded-full border-2 border-white/20 border-t-transparent"></span>
                </span>
                <span v-else class="text-white text-[40px] font-semibold leading-none">
                  {{ gscStore?.metrics?.organic?.impressions || '0' }}
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Keywords Overview & Position Cards -->
    <div class="px-4 lg:px-10 bg-[#0B0B1F]">
      <div class="mb-4">
        <div class="w-full rounded-2xl bg-[#16162A] px-4 lg:px-6 py-4">
          <div class="text-[20px] text-white/90 mb-4 flex items-center gap-2">
            Keywords Overview in Top 100
            <svg class="w-5 h-5 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>

          <div class="grid grid-cols-2 md:grid-cols-4 xl:grid-cols-8 gap-2 lg:gap-3 w-full">
            <!-- Improved -->
            <div
              class="rounded-[16px] p-4 flex items-center justify-center flex-col gap-4 text-center bg-[#131327] to-transparent">
              <div class="text-[16px] text-white font-medium">Improved</div>
              <div class="text-white text-2xl font-semibold leading-none flex items-center justify-center gap-2">
                <span>↑</span>
                <template v-if="isLoadingMetrics">
                  <span
                    class="animate-spin inline-block h-4 w-4 rounded-full border-2 border-white/70 border-t-transparent"></span>
                </template>
                <template v-else>
                  {{ gscStore?.metrics?.positions?.improved || '0' }}
                </template>
              </div>
            </div>

            <!-- Declined -->
            <div
              class="rounded-[16px] p-4 flex items-center justify-center flex-col gap-4 text-center bg-[#131327] to-transparent">
              <div class="text-[16px] text-white font-medium mb-1">Declined</div>
              <div class="text-white text-2xl font-semibold leading-none flex items-center justify-center gap-2">
                <span>↓</span>
                <template v-if="isLoadingMetrics">
                  <span
                    class="animate-spin inline-block h-4 w-4 rounded-full border-2 border-white/70 border-t-transparent"></span>
                </template>
                <template v-else>
                  {{ gscStore?.metrics?.positions?.declined || '0' }}
                </template>
              </div>
            </div>

            <!-- Position 1 -->
            <div
              class="rounded-[16px] p-4 flex items-center justify-center flex-col gap-4 text-center bg-[#131327] to-transparent">
              <div class="text-[16px] text-white  mb-1">Position 1</div>
              <div class="text-white text-2xl font-semibold leading-none">
                <template v-if="isLoadingMetrics">
                  <span
                    class="animate-spin inline-block h-4 w-4 rounded-full border-2 border-white/70 border-t-transparent"></span>
                </template>
                <template v-else>
                  {{ gscStore?.metrics?.positions?.position_1 || '0' }}
                </template>
              </div>
            </div>

            <!-- Position 2-3 -->
            <div
              class="rounded-[16px] p-4 flex items-center justify-center flex-col gap-4 text-center bg-[#131327] to-transparent">
              <div class="text-[16px] text-white  mb-1">Position 2–3</div>
              <div class="text-white text-2xl font-semibold leading-none">
                <template v-if="isLoadingMetrics">
                  <span
                    class="animate-spin inline-block h-4 w-4 rounded-full border-2 border-white/70 border-t-transparent"></span>
                </template>
                <template v-else>
                  {{ gscStore?.metrics?.positions?.position_2_3 || '0' }}
                </template>
              </div>
            </div>

            <!-- Position 4-10 -->
            <div
              class="rounded-[16px] p-4 flex items-center justify-center flex-col gap-4 text-center bg-[#131327] to-transparent">
              <div class="text-[16px] text-white  mb-1">Position 4–10</div>
              <div class="text-white text-2xl font-semibold leading-none">
                <template v-if="isLoadingMetrics">
                  <span
                    class="animate-spin inline-block h-4 w-4 rounded-full border-2 border-white/70 border-t-transparent"></span>
                </template>
                <template v-else>
                  {{ gscStore?.metrics?.positions?.position_4_10 || '0' }}
                </template>
              </div>
            </div>

            <!-- Position 11-20 -->
            <div
              class="rounded-[16px] p-4 flex items-center justify-center flex-col gap-4 text-center bg-[#131327] to-transparent">
              <div class="text-[16px] text-white  mb-1">Position 11–20</div>
              <div class="text-white text-2xl font-semibold leading-none">
                <template v-if="isLoadingMetrics">
                  <span
                    class="animate-spin inline-block h-4 w-4 rounded-full border-2 border-white/70 border-t-transparent"></span>
                </template>
                <template v-else>
                  {{ gscStore?.metrics?.positions?.position_11_20 || '0' }}
                </template>
              </div>
            </div>

            <!-- Position 21-50 -->
            <div
              class="rounded-[16px] p-4 flex items-center justify-center flex-col gap-4 text-center bg-[#131327] to-transparent">
              <div class="text-[16px] text-white  mb-1">Position 21–50</div>
              <div class="text-white text-2xl font-semibold leading-none">
                <template v-if="isLoadingMetrics">
                  <span
                    class="animate-spin inline-block h-4 w-4 rounded-full border-2 border-white/70 border-t-transparent"></span>
                </template>
                <template v-else>
                  {{ gscStore?.metrics?.positions?.position_21_50 || '0' }}
                </template>
              </div>
            </div>

            <!-- Position 51-100 -->
            <div
              class="rounded-[16px] p-4 flex items-center justify-center flex-col gap-4 text-center bg-[#131327] to-transparent">
              <div class="text-[16px] text-white  mb-1">Position 51–100</div>
              <div class="text-white text-2xl font-semibold leading-none">
                <template v-if="isLoadingMetrics">
                  <span
                    class="animate-spin inline-block h-4 w-4 rounded-full border-2 border-white/70 border-t-transparent"></span>
                </template>
                <template v-else>
                  {{ gscStore?.metrics?.positions?.position_51_100 || '0' }}
                </template>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Chart Section (unchanged) -->
      <div class="bg-[#16162A] rounded-[16px] p-4 lg:p-8 relative ">
        <div class="flex flex-col gap-2 mb-4 lg:mb-0">
          <div class="text-[20px] text-white">Keyword Position History</div>
          <span class="text-[14px] text-[#B0B0B0]">by Total no. of Keywords over time</span>
        </div>

        <div class="overflow-x-auto">
          <div class="min-w-[500px] md:min-w-0 flex flex-col lg:flex-row gap-6">
            <div class="flex-1 relative" style="height: 400px; min-width: 350px;">
              <canvas ref="mainChart" class="w-full h-full"></canvas>

              <div v-if="isLoadingKPH"
                class="absolute inset-0 z-10 grid place-items-center bg-white/10 backdrop-blur-[2px]">
                <span
                  class="animate-spin inline-block h-10 w-10 rounded-full border-2 border-zinc-500/50 border-t-transparent"></span>
              </div>

              <div v-else-if="kphError" class="absolute inset-0 flex items-center justify-center">
                <div class="text-xs text-red-300 bg-red-900/20 border-1 border-red-700/40 rounded px-3 py-2">
                  {{ kphError }}
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>


    <!-- Rest of the content with Updated Charts -->
    <div class="bg-[#0B0B1F] flex-1 px-4 lg:px-10 py-4">
      <!-- 365 Day Running Metrics - Updated with Charts -->
      <div class="grid grid-cols-2 gap-2 mb-4">
        <!-- Search Impressions Chart -->
        <DashboardCard class="!bg-[#131327] !rounded-[16px] !border-none">
          <div class="p-4">
            <div class="flex items-center mb-4">
              <div class="text-[20px] font-medium text-white px-2 py-1 rounded">
                {{ runningDays }} DAY RUNNING SEARCH IMPRESSIONS
              </div>
              <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="h-40 relative bg-[#151529] px-3 py-4 rounded-[16px] border-1 border-[#1D1D31]">
              <canvas ref="searchImpressionsChart" class="w-full h-full"></canvas>

              <div v-if="isLoadingTimeseries"
                class="absolute inset-0 flex items-center justify-center bg-white/10 backdrop-blur-[2px]">
                <span
                  class="animate-spin inline-block h-8 w-8 rounded-full border-2 border-zinc-500/50 border-t-transparent"></span>
              </div>

              <div v-else-if="timeseriesError" class="absolute inset-0 flex items-center justify-center">
                <div class="text-xs text-red-300 bg-red-900/20 border-1 border-red-700/40 rounded px-3 py-2">
                  {{ timeseriesError }}
                </div>
              </div>
            </div>

          </div>
        </DashboardCard>

        <!-- Organic Traffic Chart -->
        <DashboardCard class="!bg-[#131327] !rounded-[16px] !border-none">
          <div class="p-4">
            <div class="flex items-center gap-2 mb-4">
              <div class="text-[20px] font-medium text-white px-2 py-1 rounded">
                {{ runningDays }} DAY RUNNING ORGANIC TRAFFIC
              </div>
              <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="h-40 relative bg-[#151529] px-3 py-4 rounded-[16px] border-1 border-[#1D1D31]">
              <canvas ref="organicTrafficChart" class="w-full h-full"></canvas>

              <!-- overlay while loading -->
              <div v-if="isLoadingTimeseries"
                class="absolute inset-0 flex items-center justify-center bg-white/10 backdrop-blur-[2px]">
                <span
                  class="animate-spin inline-block h-8 w-8 rounded-full border-2 border-zinc-500/50 border-t-transparent"></span>
              </div>

              <!-- inline error -->
              <div v-else-if="timeseriesError" class="absolute inset-0 flex items-center justify-center">
                <div class="text-xs text-red-300 bg-red-900/20 border-1 border-red-700/40 rounded px-3 py-2">
                  {{ timeseriesError }}
                </div>
              </div>
            </div>

          </div>
        </DashboardCard>

        <!-- Economic Value - Processing -->
        <!-- <DashboardCard>
          <div class="p-4">
            <div class="flex items-center gap-2 mb-4">
              <div class="text-xs font-medium text-gray-600">
                {{ runningDays }} DAY RUNNING ECONOMIC VALUE OF TRAFFIC
              </div>
              <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div class="h-32 flex flex-col items-center justify-center">
              <div class="relative mb-4">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center">
                  <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center">
                    <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center">
                      <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                      </svg>
                    </div>
                  </div>
                </div>
              </div>
              <div class="text-xs text-gray-500 text-center font-medium">
                DATA IS STILL PROCESSING...
              </div>
            </div>
          </div>
        </DashboardCard> -->
      </div>

      <!-- Keywords and Pages Section -->
      <div class="grid grid-cols-1 lg:grid-cols-1 gap-6 mb-4">
        <DashboardCard class="!bg-[#131327] !rounded-[16px] !border-none">
          <div class="p-6">
            <div class="text-[20px] font-medium text-white px-2 py-1 rounded">Organic Pages by Traffic</div>

            <!-- Loading skeleton -->
            <div v-if="trafficLoading" class="space-y-3">
              <div v-for="i in 6" :key="i" class="h-6 bg-gray-300 rounded "></div>
            </div>

            <!-- Empty state -->
            <div v-else-if="!trafficDist.length" class="flex flex-col items-center justify-center h-24 bg-transparent">
              <svg class="w-8 h-8 text-white mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 17h5l-1.405-1.147a.5.5 0 00-.708.708l2 2a.5.5 0 00.708 0l2-2a.5.5 0 00-.708-.708L5.5 11.793V3zM16.5 17a.5.5 0 00-1 0v-8.793l-1.146 1.147a.5.5 0 00-.708-.708l2-2a.5.5 0 00.708 0l2 2a.5.5 0 00-.708.708L16.5 8.207V17z" />
              </svg>
              <div class="text-xs text-white">No records found</div>
            </div>

            <!-- Data table -->
            <div v-else class="overflow-x-auto">
              <table class="min-w-full mt-2">
                <thead>
                  <tr class="bg-[#18182C]">
                    <th class="px-6 py-3 text-left text-xs font-bold text-[#B0B0B0] uppercase">Traffic Ranges</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-[#B0B0B0] uppercase">Pages</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-[#B0B0B0] uppercase">Total Traffic</th>
                  </tr>
                </thead>
                <tbody class="bg-[#151529] text-gray-400">
                  <tr v-for="(r, i) in trafficDist" :key="i" class="hover:bg-[#0B0B1F]">
                    <!-- Range -->
                    <td class="px-6 py-3 text-sm">{{ r.range }}</td>

                    <!-- Pages: number + % + blue bar -->
                    <td class="px-6 py-3">
                      <div class="flex items-center gap-3">
                        <div class="min-w-[92px]">
                          <span class="text-blue-700 font-semibold">{{ formatInt(r.pagesCount) }}</span>
                          <span class="text-gray-400 text-xs ml-1">{{ formatPercent(r.pagesPct) }}</span>
                        </div>
                        <div class="w-28 h-2 bg-gray-200 rounded">
                          <div class="h-2 rounded bg-blue-600" :style="{ width: r.pagesPct + '%' }"></div>
                        </div>
                      </div>
                    </td>

                    <!-- Total traffic: number + % + purple bar -->
                    <td class="px-6 py-3">
                      <div class="flex items-center gap-3">
                        <div class="min-w-[92px]">
                          <span class="text-gray-900 font-semibold">{{ formatInt(r.trafficTotal) }}</span>
                          <span class="text-gray-500 text-xs ml-1">{{ formatPercent(r.trafficPct) }}</span>
                        </div>
                        <div class="w-28 h-2 bg-gray-200 rounded">
                          <div class="h-2 rounded bg-blue-600" :style="{ width: r.trafficPct + '%' }"></div>
                        </div>
                      </div>
                    </td>

                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </DashboardCard>


        <!-- <DashboardCard>
          <div class="p-6 flex flex-col items-center justify-center min-h-[120px]">
            <div class="text-[12px] text-gray-500 mb-2">Top Organic Pages</div>
            <div class="flex flex-col items-center justify-center h-24">
              <svg class="w-8 h-8 text-white mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 17h5l-1.405-1.147a.5.5 0 00-.708.708l2 2a.5.5 0 00.708 0l2-2a.5.5 0 00-.708-.708L5.5 11.793V3zM16.5 17a.5.5 0 00-1 0v-8.793l-1.146 1.147a.5.5 0 00-.708-.708l2-2a.5.5 0 00.708 0l2 2a.5.5 0 00-.708.708L16.5 8.207V17z" />
              </svg>
              <div class="text-[12px] text-white">No records found</div>
            </div>
          </div>
        </DashboardCard> -->
      </div>

      <!-- Traffic Analysis Section -->
      <!-- <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <DashboardCard>
          <div class="p-6">
            <div class="text-[12px] text-gray-500 mb-4">
              Top Organic Keywords
            </div>
            <CustomeTable :headers="sitemapHeaders" :rows="sitemapRows" :loading="sitemapLoading" />
          </div>
        </DashboardCard>
      </div> -->

      <DashboardCard class="!bg-[#131327] !rounded-[16px] !border-none">
        <div class="p-6">
          <div class="text-[20px] font-medium text-white px-2 py-1 rounded">
            Google Rank Change</div>
          <div class="h-64 relative mt-4">
            <canvas ref="googleRankChart" class="w-full h-full"></canvas>

            <div v-if="isLoadingRankings"
              class="absolute inset-0 flex items-center justify-center bg-white/10 backdrop-blur-[2px]">
              <span
                class="animate-spin inline-block h-10 w-10 rounded-full border-2 border-zinc-500/50 border-t-transparent"></span>
            </div>

            <div v-else-if="rankingsError" class="absolute inset-0 flex items-center justify-center">
              <div class="text-xs text-red-300 bg-red-900/20 border-1 border-red-700/40 rounded px-3 py-2">
                {{ rankingsError }}
              </div>
            </div>
          </div>

          <div class="text-[12px] text-[#B0B0B0] mt-2 text-center">
            Get your website on the first page of Google for a higher traffic
            and revenue.
          </div>
        </div>
      </DashboardCard>

      <!-- Google Analytics Alert -->
      <!-- <div
        class="bg-yellow-50 border-1 border-yellow-200 rounded-lg p-4 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4 mb-8 mt-8">
        <div class="flex items-center gap-3">
          <svg class="w-6 h-6 text-yellow-400 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
            <path d="M12 2a10 10 0 100 20 10 10 0 000-20zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z" />
          </svg>
          <span class="text-sm text-yellow-800">Connect Google Analytics to see latest metrics. Page views,
            Conversion rate, Revenue data and much more available in 1 easy
            click.</span>
        </div>
        <Button buttonText="Connect GA Account"
          buttonClass="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded text-[12px] font-medium whitespace-nowrap" />
      </div> -->

      <!-- Sitemap Insights -->
      <DashboardCard class="!bg-[#131327] !rounded-[16px] !border-none mt-4">
        <div class="p-6">
          <div class="text-[20px] font-medium text-white px-2 py-1 rounded">Sitemap Insights</div>

          <!-- error banner -->
          <div v-if="sitemapError"
            class="mb-3 text-xs text-red-300 bg-transparent border-1 border-red-700/40 rounded px-3 py-2">
            {{ sitemapError }}
          </div>

          <!-- SHIMMER TABLE -->
          <div v-if="sitemapLoading" class="overflow-x-auto">
            <table class="min-w-full ">

              <tbody class="bg-[#131327]">
                <tr v-for="i in 6" :key="i">
                  <td class="px-6 py-3">
                    <div class="h-3 w-64 max-w-full rounded shimmer"></div>
                  </td>
                  <td class="px-6 py-3">
                    <div class="h-3 w-40 max-w-full rounded shimmer"></div>
                  </td>
                  <td class="px-6 py-3">
                    <div class="h-3 w-24 max-w-full rounded shimmer"></div>
                  </td>
                  <td class="px-6 py-3">
                    <div class="h-3 w-28 max-w-full rounded shimmer"></div>
                  </td>
                  <td class="px-6 py-3">
                    <div class="h-3 w-36 max-w-full rounded shimmer"></div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- REAL TABLE -->
          <div v-else>
            <CustomeTable :headers="sitemapHeaders" :rows="sitemapRows" :loading="false" class="" />
          </div>
        </div>
      </DashboardCard>

    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted, nextTick, onBeforeUnmount, watch, computed } from "vue";
import { Chart, registerables } from "chart.js";
import DashboardCard from "@/components/common/DashboardCard.vue";
import OverviewHeader from "../../modules/myaio-audit/Overview1/OverviewHeader.vue";
import CustomeTable from "@/components/common/CustomeTable.vue";
import ToggleSwitch from "../../common/toogleSwitch.vue";
import Button from "@/components/common/Button.vue";
import GSCPerformanceToolBar from "./GSCPerformanceToolBar.vue";
import { useGSCStore } from "@/store/useGSCStore";
import axios from 'axios'
import { useAuthStore } from '@/store/auth';
import gcpDumm from "../../../../../gsc.json";

// Add these countries data
const countries = [
  {
    name: 'United States',
    code: 'US',
    flag: 'us'
  },
  {
    name: 'Canada',
    code: 'CA',
    flag: 'ca'
  }
]

let initRunning = false;
const isLoadingMetrics = ref(false)
const isLoadingTimeseries = ref(false)
const timeseriesError = ref('')
const gscAccessError = ref('')
const authStore = useAuthStore();



// =========== toggling switch ==============//
const isTogglingGSC = ref(false)

const gscToggle = computed({
  get: () =>
    authStore.user?.gsc_connected === true ||
    authStore.user?.gsc_connected === 1,

  set: async (next) => {
    if (isTogglingGSC.value) return

    const currentlyOn =
      authStore.user?.gsc_connected === true ||
      authStore.user?.gsc_connected === 1

    if (next === currentlyOn) return

    try {
      isTogglingGSC.value = true

      if (next) {
        await connectGSC()
      } else {
        await disconnectGSC()
      }
    } finally {
      isTogglingGSC.value = false
    }
  }
})


const isGscConnected = computed(() =>
  authStore.user?.gsc_connected === true || authStore.user?.gsc_connected === 1
)

const featuresAfterConnectGSC = [
  'Clicks, Impressions & CTR Trends',
  'Average Position Tracking',
  'Top Queries & Pages Insights',
  'Country & Device Segmentation',
  'Keyword Position History (Bands)',
  'Sitemaps Health & Indexing',
  'Running 30–365 Day Metrics',
  'Organic Pages by Traffic',
  'Delta Rank Change (Daily)',
]





// Add these reactive variables
const selectedCountry = ref(countries[0])
const isCountryDropdownOpen = ref(false)
const isDatePickerOpen = ref(false)
const selectedDateOption = ref('Last Month')
const customStartDate = ref('')
const customEndDate = ref('')
const isGSCMenuOpen = ref(false)
const isLoadingData = ref(false)
const lastLoadError = ref('')
const sitemapLoading = ref(false)
const sitemapError = ref('')
const toInt = (v) => {
  const n = Number(v); return Number.isFinite(n) ? n : 0
}
const fmtDate = (iso) => {
  if (!iso) return '—'
  const d = new Date(iso)
  return isNaN(d) ? '—' : d.toLocaleString()
}
const totalSubmitted = (cd, fallback) => {
  if (Array.isArray(cd) && cd.length) {
    return cd.reduce((s, c) => s + toInt(c?.submitted), 0)
  }
  return toInt(fallback)
}
const buildIssues = (s) => {
  const parts = []
  if (s?.status) parts.push(String(s.status).toUpperCase())
  if (toInt(s?.errors) > 0) parts.push(`${s.errors} error${toInt(s.errors) === 1 ? '' : 's'}`)
  if (toInt(s?.warnings) > 0) parts.push(`${s.warnings} warning${toInt(s.warnings) === 1 ? '' : 's'}`)
  if (s?.is_pending) parts.push('pending')
  return parts.length ? parts.join(' · ') : '—'
}

const sitemapRows = computed(() =>
  (gscStore.sitemaps || []).map(item => ({
    path: item.full_path || item.sitemap || '—',
    issues: buildIssues(item),
    type: item.type || '—',
    submitted: totalSubmitted(item.contents_detail, item.discovered_pages).toLocaleString(),
    indexed: fmtDate(item.last_read),
  }))
)

// Chart instances
let dailyKeywordRows = [];


// Chart refs
const keywordCanvas = ref(null);
const trafficCanvas = ref(null);
const impressionCanvas = ref(null);
const paidCanvas = ref(null);
const adsCanvas = ref(null);
// Desktop refs
const keywordCanvasDesktop = ref(null);
const trafficCanvasDesktop = ref(null);
const impressionCanvasDesktop = ref(null);
const paidCanvasDesktop = ref(null);
const adsCanvasDesktop = ref(null);
// Main chart ref
const mainChart = ref(null);
const searchImpressionsChart = ref(null);
const organicTrafficChart = ref(null);
const googleRankChart = ref(null);

// Chart instances
let charts = {};
let mainChartInstance = null;
let searchImpressionsInstance = null;
let organicTrafficInstance = null;
let googleRankInstance = null;
const isLoadingKPH = ref(false)
const kphError = ref('')


// --- Google Rank Change (API) ---
const isLoadingRankings = ref(false)
const rankingsError = ref('')
const rankingSeries = computed(() => gscStore.rankingSeries)

const trafficLoading = ref(false)
const trafficRows = ref([])
const trafficDist = computed(() => gscStore.organicTrafficDistribution)


const refreshAll = async () => {
  if (!authStore.user?.gsc_connected) {
    console.log("GSC not connected, skipping refreshAll.");
    return;
  }
  if (isLoadingData.value) return;
  await loadAllData();
};



// --- NEW: series for Keyword Position History (KPH)
const kphSeries = ref({
  labels: [],
  highest: [],
  hyperTraffic: [],
  traffic: [],
  striking: [],
  developmental: [],
  deepTraffic: []
});

const pct = (from, to) => {
  const a = Number(from) || 0, b = Number(to) || 0;
  if (a <= 0 && b <= 0) return '0%';
  if (a <= 0) return '+∞%';
  const v = ((b - a) / a) * 100;
  const sign = v >= 0 ? '+' : '';
  return `${sign}${Math.round(v)}%`;
};



const formatPercent = (p) => {
  const v = Number(p) || 0
  return v === 0 ? '0 < 0.1%' : `${v.toFixed(1)}%`
}
const formatInt = (n) => (Number(n) || 0).toLocaleString()
const clampPct = (p) => Math.min(100, Math.max(0, Number(p) || 0))

const trafficHeaders = [
  { key: "range", label: "TRAFFIC RANGES" },
  {
    key: "pages", label: "PAGES",
    type: "bar",
    valueKey: "pagesCount",
    percentKey: "pagesPercent",
    barClass: "bg-blue-600"
  },
  {
    key: "total", label: "TOTAL TRAFFIC",
    type: "bar",
    valueKey: "trafficTotal",
    percentKey: "trafficPercent",
    barClass: "bg-purple-500"
  },
]



const dateOptions = [
  { label: 'Last Month', days: 30 },
  { label: 'Last 3 Months', days: 90 },
  { label: 'Last 6 Months', days: 180 },
  { label: 'Last 1 Year', days: 365 },
  { label: 'Custom Range', days: null }
]

// Register Chart.js components
Chart.register(...registerables);
const gscStore = useGSCStore();


const SITE_URL = authStore?.user?.project_url;
// const SITE_URL = 'https://speedygarageservices.com'


const normalizeHostname = (u) => {
  if (!u) return ''
  try {
    const url = new URL(u.includes('://') ? u : `https://${u}`)
    let host = url.hostname.toLowerCase()
    if (host.startsWith('www.')) host = host.slice(4)
    return host.replace(/\.$/, '')
  } catch {
    return String(u)
      .replace(/^https?:\/\//i, '')
      .replace(/^www\./i, '')
      .replace(/\/+$/, '')
      .toLowerCase()
  }
}

const baseLabel = (host) => host.split('.')[0]

const isSameSite = (a, b, { allowBaseLabelMatch = true } = {}) => {
  const ha = normalizeHostname(a)
  const hb = normalizeHostname(b)
  if (!ha || !hb) return false
  if (ha === hb) return true
  if (allowBaseLabelMatch && baseLabel(ha) === baseLabel(hb)) return true
  return false
}


const connectGSC = async () => {
  try {
    const token = localStorage.getItem('token')
    const { data } = await axios.get('/api/gsc/auth-url', {
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json'
      }, params: { redirect_context: 'dashboard' },
    })
    const url = data?.auth_url
    console.log('Redirecting to GSC:', url)
    if (url) {
      window.location.href = url
    }
  } catch (error) {
    console.error('Error getting GSC redirect URL:', error)
  }
}

const disconnectGSC = async () => {
  try {
    const token = localStorage.getItem('token')
    const response = await axios.post('/api/gsc/disconnect', {}, {
      headers: {
        Authorization: `Bearer ${token}`,
        'Content-Type': 'application/json',
        Accept: 'application/json'
      }
    })

    if (response.data.success) {
      authStore.updateGscConnectedStatus(false)
      console.log('GSC disconnected successfully')
    }
  } catch (error) {
    console.error('Error disconnecting GSC:', error)
  }
}

// Fetch Google Rank Change time series
const fetchRanking = async () => {
  try {
    isLoadingRankings.value = true;
    rankingsError.value = '';

    const token = localStorage.getItem('token');
    if (!token) throw new Error('Missing auth token');

    const payload = {
      site_url: SITE_URL,
      start_date: toolbar.dateRange.startDate.toISOString().split("T")[0],
      end_date: toolbar.dateRange.endDate.toISOString().split("T")[0],
      country: getCountryCode(selectedCountry.value),
    };

    const { data } = await axios.post('/api/gsc/ranking', payload, {
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: "application/json",
        "Content-Type": "application/json",
      },
    });

    const rows = Array.isArray(data?.daily_rankings) ? data.daily_rankings : [];
    if (!rows.length) throw new Error('No ranking data returned');

    const { dates, positions, deltas } = buildContinuousDailySeries(
      toolbar.dateRange.startDate,
      toolbar.dateRange.endDate,
      rows
    );

    gscStore.setRanking({ dates, positions, deltas });
    return true;
  } catch (e) {
    console.error('Ranking API error:', e);
    rankingsError.value = e?.response?.data?.message || e.message || 'We couldn’t refresh the trend right now. Please try again in a few minutes';
    return false;
  } finally {
    isLoadingRankings.value = false;
    createGoogleRankChart();
  }
};

const toggleGSCMenu = () => {
  isGSCMenuOpen.value = !isGSCMenuOpen.value
}

const handleGSCMenuClickOutside = (event) => {
  if (isGSCMenuOpen.value && !event.target.closest('.relative')) {
    isGSCMenuOpen.value = false
  }
}


const fetchOrganicPagesByTraffic = async () => {
  try {
    trafficLoading.value = true;

    const token = localStorage.getItem('token');
    if (!token) throw new Error('Missing auth token');

    const payload = {
      site_url: SITE_URL,
      start_date: toolbar.dateRange.startDate.toISOString().split("T")[0],
      end_date: toolbar.dateRange.endDate.toISOString().split("T")[0],
      country: getCountryCode(selectedCountry.value),
    };

    const { data } = await axios.post('/api/gsc/organic-pages-by-traffic', payload, {
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json',
        'Content-Type': 'application/json',
      }
    });

    const mapped = (data?.distribution || []).map(d => ({
      range: d.range,
      pagesCount: d.pages_count,
      pagesPct: clampPct(d.pages_percentage),
      trafficTotal: d.total_traffic,
      trafficPct: clampPct(d.traffic_percentage),
    }));
    gscStore.setOrganicTrafficDist(mapped);
    return true;
  } catch (e) {
    console.error('organic-pages-by-traffic:', e);
    gscStore.setOrganicTrafficDist([]); // ensure reactive clear
    return false;
  } finally {
    trafficLoading.value = false;
  }
};

const fetchSitemaps = async () => {
  try {
    sitemapLoading.value = true
    sitemapError.value = ''
    const token = localStorage.getItem('token')
    if (!token) throw new Error('Missing auth token')

    const { data } = await axios.post('/api/gsc/sitemaps', {
      site_url: SITE_URL
    }, {
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json',
        'Content-Type': 'application/json'
      }
    })

    const list = Array.isArray(data?.sitemaps) ? data.sitemaps : []
    const summary = data?.summary || null

    // store in Pinia
    gscStore.setSitemaps(list, summary)

    // map to table rows
    const toInt = (v) => {
      const n = Number(v); return Number.isFinite(n) ? n : 0
    }

    return true
  } catch (e) {
    console.error('sitemaps:', e)
    sitemapError.value = e?.response?.data?.message || e.message || 'We couldn’t refresh the trend right now. Please try again in a few minutes'
    sitemapRows.value = []
    return false
  } finally {
    sitemapLoading.value = false
  }
}



function buildKPHSeriesFromDaily(daily, positionsSnapshot) {
  const labels = [];
  const highest = [];
  const hyperTraffic = [];
  const traffic = [];
  const striking = [];
  const developmental = [];
  const deepTraffic = [];

  // snapshot ratio for 1 vs 2–3
  const p1 = Number(positionsSnapshot?.position_1) || 0;
  const p23 = Number(positionsSnapshot?.position_2_3) || 0;
  const totalTop3Snap = p1 + p23;
  const ratio1of3 = totalTop3Snap > 0 ? (p1 / totalTop3Snap) : 0.25; // fallback 25%

  (daily || []).forEach(row => {
    const c3 = Number(row?.distribution?.top_3) || 0; // 1..3
    const c10 = Number(row?.distribution?.top_10) || 0; // 1..10
    const c20 = Number(row?.distribution?.top_20) || 0; // 1..20
    const c50 = Number(row?.distribution?.top_50) || 0; // 1..50
    const c100 = Number(row?.distribution?.top_100) || 0; // 1..100

    const d = new Date(row.date);
    labels.push(d.toLocaleDateString('en-US', { month: 'short', day: 'numeric' }));

    const top1 = Math.round(c3 * ratio1of3);
    const top23 = Math.max(0, c3 - top1);

    const band4_10 = Math.max(0, c10 - c3);    // 4..10
    const band11_20 = Math.max(0, c20 - c10);   // 11..20
    const band21_50 = Math.max(0, c50 - c20);   // 21..50
    const band51_100 = Math.max(0, c100 - c50);  // 51..100

    highest.push(top1);
    hyperTraffic.push(top23);
    traffic.push(band4_10);
    striking.push(band11_20);
    developmental.push(band21_50);
    deepTraffic.push(band51_100);
  });

  return { labels, highest, hyperTraffic, traffic, striking, developmental, deepTraffic };
}

function updateLegendFromSeries(series) {
  const first = 0, last = Math.max(0, (series.labels || []).length - 1)
    ;[
      'highest', 'hyperTraffic', 'traffic', 'striking', 'developmental', 'deepTraffic'
    ].forEach(key => {
      const arr = series[key] || []
      const firstVal = arr[first] ?? 0
      const lastVal = arr[last] ?? 0
      const item = legendItems.find(l => l.key === key)
      if (item) {
        item.value = String(lastVal)
        item.change = pct(firstVal, lastVal)
      }
    })
}


const fetchDailyKeywordDistribution = async () => {
  isLoadingKPH.value = true
  kphError.value = ''
  try {
    const token = localStorage.getItem('token')
    if (!token) throw new Error('Missing auth token')

    const payload = {
      site_url: SITE_URL,
      start_date: toolbar.dateRange.startDate.toISOString().split("T")[0],
      end_date: toolbar.dateRange.endDate.toISOString().split("T")[0],
      country: getCountryCode(selectedCountry.value),
    }

    const { data } = await axios.post('/api/gsc/daily-keyword-distribution', payload, {
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json',
        'Content-Type': 'application/json'
      }
    })

    const daily = Array.isArray(data?.daily_distribution) ? data.daily_distribution : []
    gscStore.setDailyKeywordDistribution(daily)

    const series = buildKPHSeriesFromDaily(daily, gscStore?.metrics?.positions)
    kphSeries.value = series
    updateLegendFromSeries(series)

    dailyKeywordRows = daily
    createMainChart()
    return true
  } catch (e) {
    console.error('daily-keyword-distribution:', e)
    kphError.value = e?.response?.data?.message || e.message || 'We couldn’t refresh the trend right now. Please try again in a few minutes'
    // Clear series and update the chart so the UI reflects empty state
    dailyKeywordRows = []
    kphSeries.value = { labels: [], highest: [], hyperTraffic: [], traffic: [], striking: [], developmental: [], deepTraffic: [] }
    createMainChart()
    return false
  } finally {
    isLoadingKPH.value = false
  }
}


// Update your loadAllData function:
const loadAllData = async () => {
  isLoadingData.value = true;
  gscStore.setLoading(true);
  lastLoadError.value = '';
  gscAccessError.value = '';

  try {
    // First, check GSC sites access
    const sitesResponse = await fetch('/api/gsc/sites', {
      method: 'GET',
      headers: {
        'Authorization': `Bearer ${authStore.token}`,
        'Content-Type': 'application/json'
      }
    });

    const sitesData = await sitesResponse.json();

    // Check if API call was successful
    if (!sitesData.success) {
      gscAccessError.value = 'Failed to verify Google Search Console access. Please try again.';
      isLoadingData.value = false;
      gscStore.setLoading(false);
      return;
    }

    // Check if user's project URL matches any of the GSC sites
    const userProjectUrl = authStore.user.project_url;
    const hasAccess = Array.isArray(sitesData.sites) && sitesData.sites.some(
      site => isSameSite(site.url, userProjectUrl, { allowBaseLabelMatch: true })
    );


    if (!hasAccess) {
      gscAccessError.value = 'You do not have access to this site in Google Search Console. Please ensure the site is verified and you have the necessary permissions.';
      isLoadingData.value = false;
      gscStore.setLoading(false);
      return;
    }

    const toBool = p => p.then(() => true).catch(() => false);
    const results = await Promise.all([
      toBool(fetchMetrics()),
      toBool(fetchRanking()),
      toBool(fetchOrganicPagesByTraffic()),
      toBool(fetchSitemaps()),
      toBool(fetchMetricsTimeseries()),
      toBool(fetchDailyKeywordDistribution()),
    ]);

    const allOk = results.every(Boolean);
    if (!allOk) {
      lastLoadError.value = 'Some data failed to load. Please try again.';
    }

  } catch (error) {
    console.error('Error checking GSC access:', error);
    gscAccessError.value = 'Failed to verify Google Search Console access. Please check your connection and try again.';
  } finally {
    isLoadingData.value = false;
    gscStore.setLoading(false);
  }
};

const fetchMetricsTimeseries = async () => {
  isLoadingTimeseries.value = true
  timeseriesError.value = ''
  try {
    const token = localStorage.getItem('token');
    if (!token) throw new Error('Missing auth token');

    const payload = {
      site_url: SITE_URL,
      start_date: toolbar.dateRange.startDate.toISOString().split("T")[0],
      end_date: toolbar.dateRange.endDate.toISOString().split("T")[0],
      country: getCountryCode(selectedCountry.value),
    };

    const { data } = await axios.post('/api/gsc/metrics-timeseries', payload, {
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: 'application/json',
        'Content-Type': 'application/json'
      }
    });

    const dailyData = Array.isArray(data?.daily_data) ? data.daily_data : [];
    gscStore.setMetricsTimeseries(dailyData);

    createSearchImpressionsChart();
    createOrganicTrafficChart();

    return true;
  } catch (e) {
    console.error('metrics-timeseries error:', e);
    gscStore.setMetricsTimeseries([]);
    timeseriesError.value = e?.response?.data?.message || e.message || 'We couldn’t refresh the trend right now. Please try again in a few minutes';
    return false;
  } finally {
    isLoadingTimeseries.value = false;
  }
};

// Country selection functions
const toggleCountryDropdown = () => {
  isCountryDropdownOpen.value = !isCountryDropdownOpen.value
}

const selectCountry = (country) => {
  selectedCountry.value = country
  isCountryDropdownOpen.value = false
  loadAllData()
}


watch(() => gscStore.metrics, (newMetrics) => {
  if (newMetrics) {
    nextTick(() => {
      initializeCharts()
    })
  }
}, { deep: true })

watch(() => rankingSeries.value, () => {
  createGoogleRankChart()
}, { deep: true })

// Date picker functions
const toggleDatePicker = () => {
  isDatePickerOpen.value = !isDatePickerOpen.value
}

const selectDateOption = (option) => {
  if (option.label === 'Custom Range') {
    selectedDateOption.value = 'Custom Range'
  } else {
    selectedDateOption.value = option.label
    const endDate = new Date()
    const startDate = new Date()
    startDate.setDate(startDate.getDate() - option.days)

    toolbar.dateRange.startDate = startDate
    toolbar.dateRange.endDate = endDate
    toolbar.dateRange.option = option.label

    isDatePickerOpen.value = false
    loadAllData()
  }
}

const isSelectedDateOption = (option) => {
  return selectedDateOption.value === option.label
}

const formatDateRange = () => {
  if (selectedDateOption.value === 'Custom Range') {
    return `${customStartDate.value} - ${customEndDate.value}`
  }
  return selectedDateOption.value
}

const applyCustomDateRange = () => {
  if (customStartDate.value && customEndDate.value) {
    toolbar.dateRange.startDate = new Date(customStartDate.value)
    toolbar.dateRange.endDate = new Date(customEndDate.value)
    toolbar.dateRange.option = 'Custom Range'
    isDatePickerOpen.value = false
    loadAllData()
  }
}

const cancelDatePicker = () => {
  isDatePickerOpen.value = false
}

// Click outside handlers
const handleCountryClickOutside = (event) => {
  if (isCountryDropdownOpen.value && !event.target.closest('.country-selector-container')) {
    isCountryDropdownOpen.value = false
  }
}

const handleDateClickOutside = (event) => {
  if (isDatePickerOpen.value && !event.target.closest('.relative')) {
    isDatePickerOpen.value = false
  }
}

const getCountryCode = (country) => {
  const countryMap = {
    'US': 'usa',
    'CA': 'can'
  }
  return countryMap[country?.code] || 'usa'
}

const toolbar = reactive({
  location: "Worldwide",
  dateRange: {
    endDate: new Date(),
    startDate: new Date(Date.now() - 30 * 24 * 60 * 60 * 1000),
    option: "Last Month",
  },
  isShare: false,
})



// API Fetch function
const fetchMetrics = async () => {
  isLoadingMetrics.value = true;
  try {
    const payload = {
      site_url: SITE_URL,
      start_date: toolbar.dateRange.startDate.toISOString().split("T")[0],
      end_date: toolbar.dateRange.endDate.toISOString().split("T")[0],
      country: getCountryCode(selectedCountry.value),
    };

    const token = localStorage.getItem("token");
    if (!token) throw new Error("No token found in localStorage");

    const response = await axios.post("/api/gsc/metrics", payload, {
      headers: {
        Authorization: `Bearer ${token}`,
        Accept: "application/json",
        "Content-Type": "application/json",
      },
    });

    if (response.data?.data) {
      gscStore.setMetrics(response.data.data);
      gscStore.setError(null);
      return true;
    }
    return false;
  } catch (err) {
    console.error("GSC API error:", err);
    gscStore.setError(err.message);
    if (!gscStore.hasInitialData) {
      const data = gcpDumm;
      if (data?.data) gscStore.setMetrics(data.data);
    }
    return false;
  } finally {
    isLoadingMetrics.value = false;
  }
};



// Legend data
const legendItems = reactive([
  { key: "highest", label: "Highest Rank", sublabel: "Position 1", color: "#F59E0B", value: "0", change: "+0%", visible: true },
  { key: "hyperTraffic", label: "Hyper Traffic", sublabel: "Position 2 - 3", color: "#F97316", value: "0", change: "+0%", visible: true },
  { key: "traffic", label: "Traffic", sublabel: "Position 4 - 10", color: "#EF4444", value: "0", change: "+0%", visible: true },
  { key: "striking", label: "Striking Distance", sublabel: "Position 11 - 20 (page 2)", color: "#EC4899", value: "0", change: "+0%", visible: true },
  { key: "developmental", label: "Developmental", sublabel: "Position 21 - 50 (page 3 - 5)", color: "#8B5CF6", value: "0", change: "+0%", visible: true },
  { key: "deepTraffic", label: "Deep Traffic", sublabel: "Position 51 - 100 (page 6 - 10)", color: "#3B82F6", value: "0", change: "+0%", visible: true },
]);


// Generate sample data for different timeframes
const generateChartData = (days) => {
  const labels = [];
  const data = {
    highest: [],
    hyperTraffic: [],
    traffic: [],
    striking: [],
    developmental: [],
    deepTraffic: [],
  };

  for (let i = days; i >= 0; i--) {
    const date = new Date();
    date.setDate(date.getDate() - i);
    labels.push(
      date.toLocaleDateString("en-US", { month: "short", day: "numeric" })
    );

    // Generate cumulative data that builds up over time
    const timeProgress = (days - i) / days;
    data.highest.push(Math.floor(timeProgress * 39 + Math.random() * 5));
    data.hyperTraffic.push(Math.floor(timeProgress * 25 + Math.random() * 3));
    data.traffic.push(Math.floor(timeProgress * 117 + Math.random() * 10));
    data.striking.push(Math.floor(timeProgress * 92 + Math.random() * 8));
    data.developmental.push(
      Math.floor(timeProgress * 229 + Math.random() * 15)
    );
    data.deepTraffic.push(Math.floor(timeProgress * 358 + Math.random() * 20));
  }

  return { labels, data };
};


// Sample data for charts
const generateSampleData = () => {
  return Array.from({ length: 30 }, (_, i) => ({
    date: `Day ${i + 1}`,
    value: Math.floor(Math.random() * 100) + 20,
  }));
};

const chartData = {
  keywords: generateSampleData(),
  traffic: generateSampleData(),
  impressions: generateSampleData(),
  paid: generateSampleData(),
  ads: generateSampleData(),
};



// Create Search Impressions Chart
const createSearchImpressionsChart = () => {
  if (!searchImpressionsChart.value) return;

  const ctx = searchImpressionsChart.value.getContext("2d");
  if (searchImpressionsInstance) {
    searchImpressionsInstance.destroy();
  }

  const timeseriesData = gscStore.timeseriesData;
  const labels = timeseriesData.map(d => new Date(d.date));
  const impressions = timeseriesData.map(d => d.impressions || 0);

  searchImpressionsInstance = new Chart(ctx, {
    type: "line",
    data: {
      labels,
      datasets: [
        {
          data: impressions,
          borderColor: "#ff6b5a",
          backgroundColor: "transparent",
          borderWidth: 2,
          fill: false,
          tension: 0.1,
          pointRadius: 0,
          pointHoverRadius: 4,
          pointHoverBackgroundColor: "#ff6b5a",
          pointHoverBorderColor: "#ffffff",
          pointHoverBorderWidth: 2,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: {
        mode: "index",
        intersect: false,
      },
      plugins: {
        legend: {
          display: false,
        },
        tooltip: {
          enabled: true,
          mode: "index",
          intersect: false,
          backgroundColor: "#1f2937",
          titleColor: "#ffffff",
          bodyColor: "#ffffff",
          borderColor: "#374151",
          borderWidth: 1,
          cornerRadius: 8,
          padding: 12,
          displayColors: false,
          callbacks: {
            title: function (context) {
              const date = labels[context[0].dataIndex];
              return date.toLocaleDateString("en-GB", {
                day: "numeric",
                month: "short",
                year: "numeric",
              });
            },
            label: function (context) {
              return `Search Impressions: ${context.parsed.y.toLocaleString()}`;
            },
          },
        },
      },
      scales: {
        x: {
          display: false,
        },
        y: {
          display: true,
          position: "left",
          ticks: {
            callback: function (value) {
              if (value >= 1000) {
                return value / 1000 + "K";
              }
              return value;
            },
            font: {
              size: 10,
            },
            color: "#6b7280",
          },
          grid: {
            display: false,
          },
          border: {
            display: false,
          },
        },
      },
    },
  });
};

// ---- DAILY helpers (fills gaps with 0 on the Δ series) ----
const dayISO = d => (d instanceof Date ? d : new Date(d)).toISOString().slice(0, 10)

const buildContinuousDailySeries = (startDate, endDate, rows) => {
  const posMap = new Map(rows.map(r => [r.date, Number(r.position)]))

  const dates = []
  const positions = []
  const deltas = []

  const start = new Date(startDate)
  const end = new Date(endDate)

  let lastKnownPos = null
  let first = true

  for (let d = new Date(start); d <= end; d.setDate(d.getDate() + 1)) {
    const key = dayISO(d)
    const pos = posMap.has(key) ? posMap.get(key) : null

    dates.push(new Date(d))
    positions.push(pos)

    if (first) {
      deltas.push(0)
      if (pos !== null) lastKnownPos = pos
      first = false
      continue
    }

    if (pos === null) {
      deltas.push(0)
    } else {
      if (lastKnownPos === null) {
        deltas.push(0)
      } else {
        deltas.push(Number((lastKnownPos - pos).toFixed(1)))
      }
      lastKnownPos = pos
    }
  }

  return { dates, positions, deltas }
}

// ---- Google Rank Change (DAILY data, 12 month labels, gaps at 0) ----
const createGoogleRankChart = () => {
  if (!googleRankChart.value) return
  const ctx = googleRankChart.value.getContext("2d")
  if (googleRankInstance) googleRankInstance.destroy()

  const useApi = (rankingSeries.value?.deltas?.length || 0) > 1
  const labels = useApi ? rankingSeries.value.dates : (() => {
    const arr = []; const end = new Date(); const start = new Date(); start.setFullYear(end.getFullYear() - 1)
    for (let d = new Date(start); d <= end; d.setDate(d.getDate() + 1)) arr.push(new Date(d))
    return arr
  })()
  const values = useApi ? rankingSeries.value.deltas : labels.map(() => 0)

  const absMax = Math.max(10, ...values.map(v => Math.abs(v)))
  const pad = Math.ceil(absMax * 0.2)
  const yMax = absMax + pad
  const yMin = -yMax

  const zeroLinePlugin = {
    id: 'zeroLine',
    afterDraw(chart) {
      const { ctx, chartArea, scales: { y } } = chart
      const yZero = y.getPixelForValue(0)
      ctx.save()
      ctx.strokeStyle = 'rgba(156,163,175,0.35)'
      ctx.setLineDash([4, 4])
      ctx.beginPath()
      ctx.moveTo(chartArea.left, yZero)
      ctx.lineTo(chartArea.right, yZero)
      ctx.stroke()
      ctx.restore()
    }
  }

  googleRankInstance = new Chart(ctx, {
    type: "line",
    data: {
      labels,
      datasets: [{
        label: "Δ Rank vs previous day",
        data: values,
        fill: true,
        tension: 0.25,
        borderWidth: 2,
        pointRadius: 0,
        pointHoverRadius: 3,
        segment: {
          borderColor: c => (c.p0.parsed.y >= 0 && c.p1.parsed.y >= 0) ? "#16a34a" : "#ef4444",
          backgroundColor: c => (c.p0.parsed.y >= 0 && c.p1.parsed.y >= 0) ? "rgba(22,163,74,0.12)" : "rgba(239,68,68,0.12)",
        },
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: { mode: "nearest", intersect: false },
      animation: false,
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            title: (items) => {
              const d = items[0].label instanceof Date ? items[0].label : new Date(items[0].label)
              return d.toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' })
            },
            label: (ctx) => {
              const v = ctx.parsed.y
              const sign = v > 0 ? '+' : ''
              return `Δ Rank: ${sign}${v} (positive = improvement)`
            },
            afterLabel: (ctx) => {
              if (!useApi) return ''
              const i = ctx.dataIndex
              const pos = rankingSeries.value.positions?.[i]
              return pos === null ? 'No data' : `Position: ${pos.toFixed(1)}`
            }
          }
        }
      },
      scales: {
        x: {
          type: 'category',
          grid: { display: false }, border: { display: false },
          ticks: {
            callback: function (_v, i) {
              const raw = this.chart.data.labels[i]
              const d = raw instanceof Date ? raw : new Date(raw)
              return d.getDate() === 1
                ? d.toLocaleString('en-US', { month: 'long' })
                : ''
            },
            autoSkip: false,
            maxRotation: 0,
            color: '#9ca3af',
            font: { size: 10 },
          },
        },
        y: {
          min: yMin, max: yMax, beginAtZero: true,
          grid: { color: "rgba(156,163,175,0.12)", drawBorder: false },
          border: { display: false },
          ticks: {
            callback: v => (v > 0 ? `+${v}` : `${v}`),
            color: '#9ca3af', font: { size: 10 },
          },
        },
      },
    },
    plugins: [zeroLinePlugin],
  })
}

const createOrganicTrafficChart = () => {
  if (!organicTrafficChart.value) return;

  const ctx = organicTrafficChart.value.getContext("2d");
  if (organicTrafficInstance) {
    organicTrafficInstance.destroy();
  }

  const timeseriesData = gscStore.timeseriesData;
  const labels = timeseriesData.map(d => new Date(d.date));
  const clicks = timeseriesData.map(d => d.clicks || 0); // Using clicks as organic traffic

  organicTrafficInstance = new Chart(ctx, {
    type: "line",
    data: {
      labels,
      datasets: [
        {
          data: clicks,
          borderColor: "#0891b2",
          backgroundColor: "rgba(8, 145, 178, 0.1)",
          borderWidth: 2,
          fill: true,
          tension: 0.1,
          pointRadius: 0,
          pointHoverRadius: 4,
          pointHoverBackgroundColor: "#0891b2",
          pointHoverBorderColor: "#ffffff",
          pointHoverBorderWidth: 2,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      interaction: {
        mode: "index",
        intersect: false,
      },
      plugins: {
        legend: {
          display: false,
        },
        tooltip: {
          enabled: true,
          backgroundColor: "#1f2937",
          titleColor: "#ffffff",
          bodyColor: "#ffffff",
          borderColor: "#374151",
          borderWidth: 1,
          cornerRadius: 8,
          padding: 12,
          displayColors: false,
          callbacks: {
            title: function (context) {
              const date = labels[context[0].dataIndex];
              return date.toLocaleDateString("en-GB", {
                day: "numeric",
                month: "short",
                year: "numeric",
              });
            },
            label: function (context) {
              return `Organic Traffic (Clicks): ${context.parsed.y.toLocaleString()}`;
            },
          },
        },
      },
      scales: {
        x: {
          display: false,
        },
        y: {
          display: true,
          position: "left",
          min: 0,
          ticks: {
            stepSize: 5,
            font: {
              size: 10,
            },
            color: "#6b7280",
          },
          grid: {
            display: false,
          },
          border: {
            display: false,
          },
        },
      },
    },
  });
};

// Create main chart
const createMainChart = () => {
  if (!mainChart.value) return;

  // If we don't have rows yet, don't destroy the existing chart; just bail.
  if (!Array.isArray(dailyKeywordRows) || dailyKeywordRows.length === 0) {
    return;
  }

  // Build labels & series from cache
  const labels = [];
  const p1 = [], p23 = [], p4_10 = [], p11_20 = [], p21_50 = [], p51_100 = [];

  dailyKeywordRows.forEach(item => {
    const [y, m, d] = (item.date || '').split('-').map(Number);
    const date = isFinite(y) && isFinite(m) && isFinite(d) ? new Date(y, m - 1, d) : new Date(item.date);
    labels.push(date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' }));

    const dist = item.distribution || {};
    p1.push(Number(dist.position_1) || 0);
    p23.push(Number(dist.position_2_3) || 0);
    p4_10.push(Number(dist.position_4_10) || 0);
    p11_20.push(Number(dist.position_11_20) || 0);
    p21_50.push(Number(dist.position_21_50) || 0);
    p51_100.push(Number(dist.position_51_100) || 0);
  });

  // Respect your existing legend order/labels/colors/visibility
  const order = [
    { key: 'deepTraffic', data: p51_100, label: 'Deep Traffic' },
    { key: 'developmental', data: p21_50, label: 'Developmental' },
    { key: 'striking', data: p11_20, label: 'Striking Distance' },
    { key: 'traffic', data: p4_10, label: 'Traffic' },
    { key: 'hyperTraffic', data: p23, label: 'Hyper Traffic' },
    { key: 'highest', data: p1, label: 'Highest Rank' },
  ];
  const visibleKeys = new Set(legendItems.filter(i => i.visible).map(i => i.key));
  const datasets = order
    .filter(d => visibleKeys.has(d.key))
    .map(d => {
      const color = (legendItems.find(l => l.key === d.key)?.color) || '#3B82F6';
      return {
        label: d.label,
        data: d.data,
        backgroundColor: color + '66',
        borderColor: color,
        borderWidth: 1,
        fill: true,
        tension: 0.15,
        pointRadius: 0,
        pointHoverRadius: 3,
      };
    });

  // Tooltip—no banned words; show date + per-position counts
  const tooltip = {
    backgroundColor: "#111827",
    titleColor: "#F9FAFB",
    bodyColor: "#E5E7EB",
    borderColor: "#374151",
    borderWidth: 1,
    cornerRadius: 8,
    padding: 12,
    callbacks: {
      title: (items) => {
        const idx = items?.[0]?.dataIndex ?? 0;
        const raw = dailyKeywordRows[idx];
        if (!raw) return '';
        const [y, m, d] = (raw.date || '').split('-').map(Number);
        const dd = isFinite(y) && isFinite(m) && isFinite(d) ? new Date(y, m - 1, d) : new Date(raw.date);
        return dd.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
      },
      afterTitle: (items) => {
        const idx = items?.[0]?.dataIndex ?? 0;
        const raw = dailyKeywordRows[idx];
        return raw ? `Total Keywords: ${raw.total_keywords ?? 0}` : '';
      },
      label: () => null, // suppress dataset labels
      afterBody: (items) => {
        const idx = items?.[0]?.dataIndex ?? 0;
        const raw = dailyKeywordRows[idx];
        const d = raw?.distribution || {};
        return [
          `Position 1: ${d.position_1 ?? 0}`,
          `Position 2-3: ${d.position_2_3 ?? 0}`,
          `Position 4-10: ${d.position_4_10 ?? 0}`,
          `Position 11-20: ${d.position_11_20 ?? 0}`,
          `Position 21-50: ${d.position_21_50 ?? 0}`,
          `Position 51-100: ${d.position_51_100 ?? 0}`,
        ];
      }
    }
  };

  if (!mainChartInstance) {
    const ctx = mainChart.value.getContext("2d");
    mainChartInstance = new Chart(ctx, {
      type: "line",
      data: { labels, datasets },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: "index", intersect: false },
        plugins: { legend: { display: false }, tooltip },
        scales: {
          x: { grid: { color: "#374151", drawBorder: false }, ticks: { color: "#9CA3AF", font: { size: 10 }, maxTicksLimit: 10 } },
          y: { beginAtZero: true, grid: { color: "#374151", drawBorder: false }, ticks: { color: "#9CA3AF", font: { size: 10 } } }
        },
        elements: { point: { radius: 0, hoverRadius: 4 } },
      },
    });
  } else {
    // non-destructive update
    mainChartInstance.options.plugins.tooltip = tooltip;
    mainChartInstance.data.labels = labels;
    mainChartInstance.data.datasets = datasets;
    mainChartInstance.update('none'); // no animation; avoids flicker
  }
};


// Toggle legend item
const toggleLegend = (key) => {
  const item = legendItems.find((item) => item.key === key);
  if (item) {
    item.visible = !item.visible;
    createMainChart();
  }
};

// Create chart function for mini charts
const createChart = (canvas, data, color = "#3B82F6") => {
  if (!canvas) return null;

  const existing =
    typeof Chart.getChart === "function"
      ? Chart.getChart(canvas)
      : null;
  if (existing) existing.destroy();

  const ctx = canvas.getContext("2d");
  return new Chart(ctx, {
    type: "line",
    data: {
      labels: data.map((d) => d.date),
      datasets: [
        {
          data: data.map((d) => d.value),
          borderColor: color,
          backgroundColor: color + "20",
          fill: true,
          tension: 0.4,
          pointRadius: 0,
          pointHoverRadius: 3,
          borderWidth: 2,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: { x: { display: false }, y: { display: false } },
      plugins: { legend: { display: false }, tooltip: { enabled: false } },
      elements: { point: { radius: 0 } },
    },
  });
};


// Initialize charts
const initializeCharts = async () => {
  if (initRunning) return;
  initRunning = true;
  try {
    await nextTick();

    // Mobile
    if (keywordCanvas.value) {
      if (charts.keywords) charts.keywords.destroy();
      charts.keywords = createChart(keywordCanvas.value, chartData.keywords, "#8B5CF6");
    }
    if (trafficCanvas.value) {
      if (charts.traffic) charts.traffic.destroy();
      charts.traffic = createChart(trafficCanvas.value, chartData.traffic, "#06B6D4");
    }
    if (impressionCanvas.value) {
      if (charts.impressions) charts.impressions.destroy();
      charts.impressions = createChart(impressionCanvas.value, chartData.impressions, "#F97316");
    }
    if (paidCanvas.value) {
      if (charts.paid) charts.paid.destroy();
      charts.paid = createChart(paidCanvas.value, chartData.paid, "#F59E0B");
    }
    if (adsCanvas.value) {
      if (charts.ads) charts.ads.destroy();
      charts.ads = createChart(adsCanvas.value, chartData.ads, "#EF4444");
    }

    // Desktop
    if (keywordCanvasDesktop.value) {
      if (charts.keywordsDesktop) charts.keywordsDesktop.destroy();
      charts.keywordsDesktop = createChart(keywordCanvasDesktop.value, chartData.keywords, "#8B5CF6");
    }
    if (trafficCanvasDesktop.value) {
      if (charts.trafficDesktop) charts.trafficDesktop.destroy();
      charts.trafficDesktop = createChart(trafficCanvasDesktop.value, chartData.traffic, "#06B6D4");
    }
    if (impressionCanvasDesktop.value) {
      if (charts.impressionsDesktop) charts.impressionsDesktop.destroy();
      charts.impressionsDesktop = createChart(impressionCanvasDesktop.value, chartData.impressions, "#F97316");
    }
    if (paidCanvasDesktop.value) {
      if (charts.paidDesktop) charts.paidDesktop.destroy();
      charts.paidDesktop = createChart(paidCanvasDesktop.value, chartData.paid, "#F59E0B");
    }
    if (adsCanvasDesktop.value) {
      if (charts.adsDesktop) charts.adsDesktop.destroy();
      charts.adsDesktop = createChart(adsCanvasDesktop.value, chartData.ads, "#EF4444");
    }

    if ((dailyKeywordRows && dailyKeywordRows.length) || (gscStore.dailyKeywordDistribution?.length)) {
      if (!dailyKeywordRows.length) dailyKeywordRows = gscStore.dailyKeywordDistribution || [];
      createMainChart();
    } createSearchImpressionsChart();
    createOrganicTrafficChart();
    createGoogleRankChart();
  } finally {
    initRunning = false;
  }
};

// Days between start & end (exclusive of start), min 1 day
const runningDays = computed(() => {
  const s = toolbar?.dateRange?.startDate instanceof Date
    ? toolbar.dateRange.startDate
    : new Date(toolbar?.dateRange?.startDate)
  const e = toolbar?.dateRange?.endDate instanceof Date
    ? toolbar.dateRange.endDate
    : new Date(toolbar?.dateRange?.endDate)

  if (isNaN(s) || isNaN(e)) return 1

  const sUTC = Date.UTC(s.getFullYear(), s.getMonth(), s.getDate())
  const eUTC = Date.UTC(e.getFullYear(), e.getMonth(), e.getDate())
  const diff = Math.floor((eUTC - sUTC) / 86400000)
  return Math.max(1, diff)
})



// In your Vue component
onMounted(async () => {

  gscToggle.value = !!authStore.user?.gsc_connected

  const urlParams = new URLSearchParams(window.location.search);
  const success = urlParams.get('success');

  if (success === 'connected') {
    authStore.updateGscConnectedStatus(true);
    console.log("GSC connected status set to true!");

    urlParams.delete('success');

    const newUrl = window.location.pathname + (urlParams.toString() ? '?' + urlParams.toString() : '');
    window.history.replaceState(null, '', newUrl);
  }

  document.addEventListener('click', handleGSCMenuClickOutside)

  const hasCache = gscStore.loadFromCache()

  if (hasCache) {
    const cachedDaily = gscStore.dailyKeywordDistribution
    if (cachedDaily?.length) {
      const series = buildKPHSeriesFromDaily(cachedDaily, gscStore?.metrics?.positions)
      kphSeries.value = series
      updateLegendFromSeries(series)
      dailyKeywordRows = cachedDaily
      createMainChart()
    }
    await initializeCharts()
    if (gscStore.metricsTimeseries?.length) {
      createSearchImpressionsChart();
      createOrganicTrafficChart();
    }
  }
  else {
    try {
      if (authStore.user?.gsc_connected) {
        await loadAllData();
      } else {
        console.log("GSC not connected, skipping loadAllData.");
      }
      await initializeCharts();
    } catch (error) {
      console.error("Error fetching fresh metrics:", error);
    }
  }
})

onBeforeUnmount(() => {
  document.removeEventListener('click', handleCountryClickOutside)
  document.removeEventListener('click', handleDateClickOutside)
  document.removeEventListener('click', handleGSCMenuClickOutside)

  Object.values(charts).forEach(c => c?.destroy?.());
  charts = {};

  mainChartInstance?.destroy?.();
  mainChartInstance = null;

  searchImpressionsInstance?.destroy?.();
  searchImpressionsInstance = null;

  organicTrafficInstance?.destroy?.();
  organicTrafficInstance = null;

  googleRankInstance?.destroy?.();
  googleRankInstance = null;
});



const sitemapHeaders = [
  { key: "path", label: "SITEMAP PATH" },
  // { key: "issues", label: "ISSUES" },
  { key: "type", label: "TYPE" },
  { key: "submitted", label: "PAGES SUBMITTED" },
  { key: "indexed", label: "LAST TIME GOOGLE INDEXED" },
];


</script>

<style scoped>
.material-icons {
  font-family: "Material Icons";
  font-style: normal;
  font-weight: normal;
  font-size: inherit;
  line-height: 1;
  letter-spacing: normal;
  text-transform: none;
  display: inline-block;
  white-space: nowrap;
  direction: ltr;
  -webkit-font-feature-settings: "liga";
  -webkit-font-smoothing: antialiased;
}

.shimmer {
  position: relative;
  overflow: hidden;
  background-color: #e5e7eb;
  /* gray-200 */
}

.shimmer::after {
  content: "";
  position: absolute;
  inset: 0;
  transform: translateX(-100%);
  background-image: linear-gradient(90deg,
      rgba(255, 255, 255, 0) 0%,
      rgba(255, 255, 255, .6) 50%,
      rgba(255, 255, 255, 0) 100%);
  animation: shimmer-slide 1.2s infinite;
}


.date-input::-webkit-calendar-picker-indicator {
  opacity: 0;
  /* invisible, still clickable */
  cursor: pointer;
}

/* Remove extra inner padding on some browsers */
.date-input::-webkit-datetime-edit,
.date-input::-webkit-inner-spin-button,
.date-input::-webkit-clear-button {
  color: inherit;
}

/* Firefox: make sure the text stays visible on dark bg */
.date-input {
  color-scheme: dark;
}

@keyframes shimmer-slide {
  100% {
    transform: translateX(100%);
  }
}
</style>