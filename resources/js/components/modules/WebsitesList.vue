<template>
  <!--list of websites and detail with pagination -->
  <div class="bg-white rounded-lg overflow-hidden mx-4 my-3">
    <div class="p-2">
      <div class="flex justify-between items-center mb-2">
        <div class="flex items-center gap-5">
          <div class="relative">
            <div class="relative w-100 border border-gray-300 rounded-md  flex items-center">
              <input type="text" placeholder="Search" v-model="localSearchQuery"
                class="border-none outline-none flex-1 text-sm h-8 px-3 text-gray-400 placeholder-gray-400 bg-transparent" />
            </div>
          </div>
          <div class="font-medium text-gray-800">
            Websites: <span class="font-bold">{{ filteredWebsites.length }}</span>
            <span v-if="incompleteInstallations.length > 0" class="text-orange-600 text-sm ml-2">
              ({{ incompleteInstallations.length }} incomplete)
            </span>
          </div>
          <div class="flex items-center gap-2">
            <button @click="$emit('refresh')"
              class="bg-blue-100 border border-blue-300 rounded-md py-1 flex items-center px-2 cursor-pointer text-xs text-blue-600 font-semibold hover:bg-blue-50"
              :disabled="isLoading">
              <svg class="w-4 h-4 mr-1" :class="{ 'animate-spin': isLoading }" viewBox="0 0 512 512">
                <path fill="currentColor"
                  d="M105.1 202.6c7.7-21.8 20.2-42.3 37.8-59.8c62.5-62.5 163.8-62.5 226.3 0L386.3 160H336c-17.7 0-32 14.3-32 32s14.3 32 32 32H463.5c0 0 0 0 0 0h.4c17.7 0 32-14.3 32-32V64c0-17.7-14.3-32-32-32s-32 14.3-32 32v51.2L414.4 97.6c-87.5-87.5-229.3-87.5-316.8 0C73.2 122 55.6 150.7 44.8 181.4c-5.9 16.7 2.9 34.9 19.5 40.8s34.9-2.9 40.8-19.5zM39 289.3c-5 1.5-9.8 4.2-13.7 8.2c-4 4-6.7 8.8-8.1 14c-.3 1.2-.6 2.5-.8 3.8c-.3 1.7-.4 3.4-.4 5.1V448c0 17.7 14.3 32 32 32s32-14.3 32-32V396.9l17.6 17.5 0 0c87.5 87.4 229.3 87.4 316.7 0c24.4-24.4 42.1-53.1 52.9-83.7c5.9-16.7-2.9-34.9-19.5-40.8s-34.9 2.9-40.8 19.5c-7.7 21.8-20.2 42.3-37.8 59.8c-62.5 62.5-163.8 62.5-226.3 0l-17.6-17.5L176 352c17.7 0 32-14.3 32-32s-14.3-32-32-32H48.4c-2.2 0-4.2 .4-6.1 1.1z" />
              </svg>
              {{ isLoading ? 'Loading...' : 'Refresh' }}
            </button>
          </div>
        </div>
        <button
          class="bg-gray-100 border border-gray-300 rounded-md py-1 flex items-center px-2 cursor-pointer text-xs text-gray-600 font-semibold hover:bg-gray-50"
          @click="$emit('show-frozen-modal')">
          <svg class="w-4 h-4" viewBox="0 0 512 512">
            <g class="fa-duotone-group">
              <path class="opacity-40" fill="currentColor"
                d="M32 128l0 288c0 35.3 28.7 64 64 64l320 0c35.3 0 64-28.7 64-64l0-288L32 128zm128 96c0-17.7 14.3-32 32-32l128 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-128 0c-17.7 0-32-14.3-32-32z">
              </path>
              <path fill="currentColor"
                d="M0 64C0 46.3 14.3 32 32 32H480c17.7 0 32 14.3 32 32V96c0 17.7-14.3 32-32 32H32C14.3 128 0 113.7 0 96V64z">
              </path>
            </g>
          </svg>
          Deep Frozen
        </button>
      </div>

      <!-- Loading State -->
      <div v-if="isLoading" class="text-center py-8">
        <div
          class="inline-flex items-center px-4 py-2 font-semibold leading-6 text-sm shadow rounded-md text-gray-500 bg-white">
          <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none"
            viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor"
              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
            </path>
          </svg>
          Loading active projects...
        </div>
      </div>

      <!-- Error State -->
      <div v-if="error && !isLoading" class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
        <div class="flex">
          <div class="flex-shrink-0">
            <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd"
                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                clip-rule="evenodd" />
            </svg>
          </div>
          <div class="ml-3">
            <h3 class="text-sm font-medium text-red-800">Error loading active projects</h3>
            <p class="mt-1 text-sm text-red-700">{{ error }}</p>
            <button @click="$emit('refresh')"
              class="mt-2 bg-red-100 hover:bg-red-200 text-red-800 text-xs px-3 py-1 rounded">
              Try Again
            </button>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-if="!isLoading && !error && filteredWebsites.length === 0" class="text-center py-8">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M19 11H5m14-7H5l2 8 2 8h8l2-8 2-8z" />
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900">No active projects found</h3>
        <p class="mt-1 text-sm text-gray-500">Get started by adding your first website project.</p>
        <div class="mt-6">
          <button @click="$emit('show-add-modal')"
            class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-purple-600 hover:bg-purple-700">
            <svg class="-ml-1 mr-2 h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd"
                d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"
                clip-rule="evenodd" />
            </svg>
            Add Website
          </button>
        </div>
      </div>

      <!-- Websites Table with Pagination -->
      <div v-if="!isLoading && !error && filteredWebsites.length > 0">
        <!-- Pagination Component -->
        <Pagination :items="filteredWebsites" :pageSize="5" :maxPages="5" :showPageSizeDropdown="true"
          :pageSizes="[5, 10, 20, 50]" arrowStyle="hover:bg-blue-100">
          <!-- Paginated Websites Table -->
          <template #default="{ paged }">
            <div class="border border-gray-200 rounded-lg overflow-hidden">
              <div class="overflow-x-auto">
                <table class="w-full border-collapse" style="min-width: 1400px;">
                  <colgroup>
                    <col style="width: 250px;">
                    <col style="width: 240px;">
                    <col style="width: 140px;">
                    <col style="width: 120px;">
                    <col style="width: 120px;">
                    <col style="width: 140px;">
                    <col style="width: 140px;">
                    <col style="width: 140px;">
                    <col style="width: 140px;">
                    <col style="width: 120px;">
                    <col style="width: 80px;">
                    <col style="width: 30px;">
                  </colgroup>
                  <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                      <th class="th-sticky">
                        <div class="header-text">PROJECT</div>
                      </th>
                      <th class="th-base">
                        <div class="header-text">MY AIO PIXEL</div>
                      </th>
                      <th class="th-base">
                        <div class="header-text">MY AIO SEO</div>
                      </th>
                      <th class="th-base">
                        <div class="header-text">MY AIO SCORE</div>
                      </th>
                      <th class="th-base">
                        <div class="header-text">FIXED ISSUES</div>
                      </th>
                      <th class="th-base">
                        <div class="header-text">HEALTHY PAGES</div>
                      </th>
                      <th class="th-base">
                        <div class="header-text">TIME SAVED</div>
                      </th>
                      <th class="th-base">
                        <div class="header-text">PAGES WITH ISSUES</div>
                      </th>
                      <th class="th-base">
                        <div class="header-text">LAST ANALYSIS</div>
                      </th>
                      <th class="th-base">
                        <div class="header-text">CONNECTED DATA</div>
                      </th>
                      <th class="p-3"></th>
                      <th class="p-3"></th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="website in paged" :key="website.id" class="tr-base">

                      <!-- PROJECT COLUMN - Always shows website info -->
                      <td class="td-sticky">
                        <div class="flex items-center gap-3 cursor-pointer">
                          <img :src="website.favicon" :alt="website.domain" class="w-6 h-6 rounded" />
                          <div class="flex flex-col w-full">
                            <div class="font-medium text-gray-800">{{ website.project_name || website.domain }}</div>
                            <div class="text-xs text-gray-500">{{ website.domain }}</div>
                          </div>
                        </div>
                      </td>

                      <!-- For incomplete installations, show message spanning all remaining columns -->
                      <td v-if="website.installationStatus && website.installationStatus.isIncomplete" colspan="11"
                        class="td-base">
                        <div class="flex items-center">
                          <span class="text-sm">
                            <span class="text-red-600">●</span>
                            <span class="text-gray-700 ml-2">Installation process was not completed.</span>
                            <button @click="$emit('continue-installation', website)"
                              class="text-blue-600 hover:text-blue-800 underline ml-1">
                              Continue installation.
                            </button>
                          </span>
                        </div>
                      </td>

                      <!-- For complete installations, show all normal columns -->
                      <template v-else>
                        <!-- MY AIO PIXEL COLUMN -->
                        <td class="td-base">
                          <div v-if="isShimmeringWebsite(website.id)" class="shimmer-container">
                            <div class="shimmer-badge"></div>
                          </div>
                          <div v-else :class="[
                            'flex justify-between items-center py-1 px-2 rounded-md mr-3',
                            website.pixelStatus.type === 'installed' ? 'bg-green-50' : 'bg-red-50'
                          ]">
                            <div class="flex items-center gap-2">
                              <svg class="w-2 h-2"
                                :class="website.pixelStatus.type === 'installed' ? 'text-green-500' : 'text-red-500'"
                                viewBox="0 0 512 512">
                                <path fill="currentColor" :d="website.pixelStatus.iconPath"></path>
                              </svg>
                              <p class="m-0 font-medium text-sm text-nowrap"
                                :class="website.pixelStatus.type === 'installed' ? 'text-green-600' : 'text-red-600'">
                                {{ website.pixelStatus.text }}
                              </p>
                            </div>
                            <button :class="[
                              'button-base',
                              website.pixelStatus.type === 'installed' ? 'bg-green-50 text-green-600' : 'bg-red-500 text-white'
                            ]">
                              <span>Scan</span>
                              <svg class="w-4 h-4"
                                :class="website.pixelStatus.type === 'installed' ? 'text-green-600' : 'text-white'"
                                viewBox="0 0 640 512">
                                <path fill="currentColor"
                                  d="M319.4 0c11.1-.3 21 7.1 23.8 17.9l79.3 303.9 27.1-57.7c9.2-19.6 29-32.2 50.7-32.2L616 232c13.3 0 24 10.7 24 24s-10.7 24-24 24l-115.7 0c-3.1 0-5.9 1.8-7.2 4.6L437.7 402.2c-4.3 9.1-13.9 14.6-23.9 13.7s-18.5-8.1-21-17.8L322.7 129.4 247.5 492.9c-2.2 10.9-11.6 18.8-22.7 19.1s-21-6.9-23.9-17.6L143.3 285.9c-1-3.5-4.1-5.9-7.7-5.9L24 280c-13.3 0-24-10.7-24-24s10.7-24 24-24l111.6 0c25.2 0 47.3 16.8 54 41.1l31 112.6L296.5 19.1C298.8 8.2 308.2 .3 319.4 0z">
                                </path>
                              </svg>
                            </button>
                          </div>
                        </td>

                        <!-- MY AIO SEO Column -->
                        <td class="td-base">
                          <div v-if="isShimmeringWebsite(website.id)" class="shimmer-container">
                            <div class="shimmer-badge"></div>
                          </div>
                          <div v-else :class="[
                            'badge-base',
                            website.seoStatus.type === 'engaged' ? 'bg-green-50 text-green-600' : 'bg-orange-50 text-orange-500 text-nowrap'
                          ]">
                            <svg class="w-2 h-2"
                              :class="website.seoStatus.type === 'engaged' ? 'text-green-500' : 'text-orange-400'"
                              viewBox="0 0 512 512">
                              <path fill="currentColor" d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512z"></path>
                            </svg>
                            {{ website.seoStatus.text }}
                          </div>
                        </td>

                        <!-- MY AIO SCORE Column -->
                        <td class="td-base">
                          <div v-if="isShimmeringWebsite(website.id)" class="shimmer-container">
                            <div class="shimmer-badge"></div>
                          </div>
                          <div v-else :class="[
                            'badge-base font-semibold',
                            website.score.type === 'good' || website.score.type === 'excellent' ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-600'
                          ]">
                            <svg class="w-2 h-2"
                              :class="website.score.type === 'good' || website.score.type === 'excellent' ? 'text-green-500' : 'text-red-500'"
                              viewBox="0 0 512 512">
                              <path fill="currentColor" d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512z"></path>
                            </svg>
                            {{ website.score.value }}
                          </div>
                        </td>

                        <!-- FIXED ISSUES Column -->
                        <td class="td-base">
                          <div v-if="isShimmeringWebsite(website.id)" class="shimmer-container">
                            <div class="shimmer-text"></div>
                          </div>
                          <div v-else class="font-medium text-gray-800">{{ website.fixedIssues }}</div>
                        </td>

                        <!-- HEALTHY PAGES Column -->
                        <td class="td-base">
                          <div v-if="isShimmeringWebsite(website.id)" class="shimmer-container">
                            <div class="shimmer-text"></div>
                          </div>
                          <div v-else class="font-medium text-gray-800">{{ website.healthyPages }}</div>
                        </td>

                        <!-- TIME SAVED Column -->
                        <td class="td-base">
                          <div v-if="isShimmeringWebsite(website.id)" class="shimmer-container">
                            <div class="shimmer-text"></div>
                          </div>
                          <div v-else class="text-gray-600 text-sm">{{ website.timeSaved }}</div>
                        </td>

                        <!-- PAGES WITH ISSUES Column -->
                        <td class="td-base">
                          <div v-if="isShimmeringWebsite(website.id)" class="shimmer-container">
                            <div class="shimmer-text"></div>
                          </div>
                          <div v-else class="font-medium text-gray-800 ml-6">{{ website.pagesWithIssues }}</div>
                        </td>

                        <!-- LAST ANALYSIS Column -->
                        <td class="td-base">
                          <div v-if="isShimmeringWebsite(website.id)" class="shimmer-container">
                            <div class="shimmer-text"></div>
                          </div>
                          <div v-else class="text-gray-600 text-sm">{{ website.lastAnalysis }}</div>
                        </td>

                        <!-- CONNECTED DATA Column -->
                        <td class="td-base">
                          <div v-if="isShimmeringWebsite(website.id)" class="shimmer-container">
                            <!-- Only show one shimmer element that represents the connection status area -->
                            <div class="shimmer-text" style="width: 68px; height: 32px;"></div>
                          </div>
                          <div v-else class="flex gap-2">
                            <div :class="[
                              'connection-icon',
                              website.connectedData.gsc ? 'bg-blue-500' : 'bg-gray-300'
                            ]">
                              <img src="/img/icon/GSC_Icon.png" width="20"
                                :class="website.connectedData.gsc ? 'opacity-100' : 'opacity-50'" />
                            </div>
                            <div :class="[
                              'connection-icon',
                              website.connectedData.store ? 'bg-blue-600' : 'bg-gray-300'
                            ]">
                              <svg class="w-4 h-4 text-white"
                                :class="website.connectedData.store ? 'opacity-100' : 'opacity-50'"
                                viewBox="0 0 576 512">
                                <path fill="currentColor"
                                  d="M547.6 103.8L490.3 13.1C485.2 5 476.1 0 466.4 0L109.6 0C99.9 0 90.8 5 85.7 13.1L28.3 103.8c-29.6 46.8-3.4 111.9 51.9 119.4c4 .5 8.1 .8 12.1 .8c26.1 0 49.3-11.4 65.2-29c15.9 17.6 39.1 29 65.2 29c26.1 0 49.3-11.4 65.2-29c15.9 17.6 39.1 29 65.2 29c26.2 0 49.3-11.4 65.2-29c16 17.6 39.1 29 65.2 29c4.1 0 8.1-.3 12.1-.8c55.5-7.4 81.8-72.5 52.1-119.4zM499.7 254.9c0 0 0 0-.1 0c-5.3 .7-10.7 1.1-16.2 1.1c-12.4 0-24.3-1.9-35.4-5.3L448 384l-320 0 0-133.4c-11.2 3.5-23.2 5.4-35.6 5.4c-5.5 0-11-.4-16.3-1.1l-.1 0c-4.1-.6-8.1-1.3-12-2.3L64 384l0 64c0 35.3 28.7 64 64 64l320 0c35.3 0 64-28.7 64-64l0-64 0-131.4c-4 1-8 1.8-12.3 2.3z">
                                </path>
                              </svg>
                            </div>
                          </div>
                        </td>

                        <!-- VIEW Button Column -->
                        <td class="text-right p-3">
                          <button v-if="!isShimmeringWebsite(website.id)" @click="$emit('open-project', website)"
                            class="bg-transparent border border-gray-300 rounded px-3 py-1 cursor-pointer text-gray-800 text-sm hover:border-blue-500 hover:text-blue-500">
                            View
                          </button>
                        </td>

                        <!-- OPTIONS Menu Column -->
                       <td class="td-base">
                          <div class="relative" v-if="!isShimmeringWebsite(website.id)">
                            <div class="cursor-pointer p-1" @click="toggleDropdown(website.id)">
                              <svg class="w-4 h-4 text-gray-600" viewBox="64 64 896 896">
                                <path fill="currentColor"
                                  d="M456 231a56 56 0 10112 0 56 56 0 10-112 0zm0 280a56 56 0 10112 0 56 56 0 10-112 0zm0 280a56 56 0 10112 0 56 56 0 10-112 0z">
                                </path>
                              </svg>
                            </div>

                            <!-- Dropdown Menu -->
                            <div v-if="openDropdownId === website.id"
                              class="absolute right-0 top-8 w-48 bg-white border border-gray-200 rounded-md shadow-lg z-50"
                              @click.stop>
                              <div class="py-1">
                                <button @click="$emit('open-site-audit', website)"
                                  class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 flex items-center gap-2">
                                  Open Site Audit
                                </button>
                                <button @click="$emit('remove-website', website)"
                                  class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 flex items-center gap-2"
                                  :disabled="website.isRemoving">
                                  <svg v-if="website.isRemoving" class="animate-spin w-4 h-4 text-red-600" fill="none"
                                    viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                      stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                      d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                    </path>
                                  </svg>
                                  {{ website.isRemoving ? 'Removing...' : (website.status === 'incomplete_installation'
                                  ? 'Remove Setup' : 'Remove') }}
                                </button>
                              </div>
                            </div>
                          </div>
                        </td>
                      </template>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </template>
        </Pagination>
      </div>
    </div>

    <!-- Click outside handler to close dropdown -->
    <div v-if="openDropdownId" @click="closeDropdown" class="fixed inset-0 z-40"></div>
  </div>
</template>

<script>
import Pagination from '../common/Pagination.vue'

export default {
  name: 'WebsitesList',
  components: {
    Pagination
  },
  props: {
    filteredWebsites: {
      type: Array,
      required: true
    },
    incompleteInstallations: {
      type: Array,
      default: () => []
    },
    showSeoShimmer: {
      type: Boolean,
      default: false
    },
    shimmeringWebsiteIds: {
      type: Array,
      default: () => []
    },
    isLoading: {
      type: Boolean,
      default: false
    },
    error: {
      type: String,
      default: null
    },
    searchQuery: {
      type: String,
      default: ''
    },
  },
  emits: [
    'update:searchQuery',
    'refresh',
    'show-frozen-modal',
    'show-add-modal',
    'continue-installation',
    'open-project',
    'open-site-audit',
    'remove-website',
    'close-dropdown'
  ],
  data() {
    return {
      openDropdownId: null
    }
  },
  computed: {
    localSearchQuery: {
      get() {
        return this.searchQuery
      },
      set(value) {
        this.$emit('update:searchQuery', value)
      }
    }
  },
  methods: {

    toggleDropdown(websiteId) {
      if (this.openDropdownId === websiteId) {
        this.openDropdownId = null
      } else {
        this.openDropdownId = websiteId
      }
    },

    closeDropdown() {
      this.openDropdownId = null
      this.$emit('close-dropdown')
    },

    isShimmeringWebsite(websiteId) {
      return this.showSeoShimmer && this.shimmeringWebsiteIds.includes(websiteId)
    }
  }
}
</script>

<style scoped>
.button-base {
  display: flex;
  align-items: center;
  gap: 0.25rem;
  border: none;
  border-radius: 0.25rem;
  padding: 0.25rem 0.5rem;
  cursor: pointer;
  font-size: 0.75rem;
  font-weight: 500;
}

.badge-base {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0 0.5rem;
  border-radius: 0.375rem;
  font-size: 0.875rem;
  font-weight: 500;
  width: fit-content;
}

.connection-icon {
  width: 2rem;
  height: 2rem;
  border-radius: 0.25rem;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
}

.header-text {
  font-weight: 600;
  font-size: 0.75rem;
  color: #4b5563;
  letter-spacing: 0.05em;
}

.th-base {
  padding: 0.25rem 0.75rem;
  text-align: left;
}

.th-sticky {
  position: sticky;
  left: 0;
  background-color: #f9fafb;
  z-index: 10;
  text-align: left;
  border-right: 1px solid #e5e7eb;
  padding: 0.25rem 0.75rem;
  border-color: #e5e7eb;
}

.tr-base {
  border-bottom: 1px solid #e5e7eb;
}

.tr-base:hover {
  background-color: #f9fafb;
}

.shimmer-row {
  position: relative;
  overflow: hidden;
}



.td-base {
  padding: 0.75rem;
  text-align: left;
}

.td-sticky {
  position: sticky;
  left: 0;
  background-color: white;
  z-index: 10;
  padding: 0.75rem;
  text-align: left;
  border-right: 1px solid #e5e7eb;
}

.td-sticky:hover {
  background-color: #f9fafb;
}

/* Shimmer Animation */
.shimmer-container {
  position: relative;
  overflow: hidden;
}

.shimmer-badge,
.shimmer-text,
.shimmer-button,
.shimmer-icon,
.shimmer-dots {
  background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
  background-size: 200% 100%;
  animation: shimmer 1.5s infinite;
  border-radius: 4px;
}

.shimmer-badge {
  width: 80px;
  height: 24px;
}

.shimmer-text {
  width: 40px;
  height: 16px;
}

.shimmer-button {
  width: 50px;
  height: 28px;
}

.shimmer-icon {
  width: 32px;
  height: 32px;
}

.shimmer-dots {
  width: 16px;
  height: 16px;
  border-radius: 50%;
}

@keyframes shimmer {
  0% {
    background-position: -200% 0;
  }

  100% {
    background-position: 200% 0;
  }
}
</style>