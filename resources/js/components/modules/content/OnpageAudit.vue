<template>
  <div class="min-h-screen">
    <!-- Show Dashboard when viewing audit -->
    <div v-if="showDashboard">
      <SEODashboard
        :audit-data="selectedAudit"
        @close="closeDashboard"
        @back="closeDashboard"
      />
    </div>

    <!-- Show Main Audit Tool when not viewing dashboard -->
    <div v-else>
      <!-- Header Section -->
      <div class="shadow-sm">
        <div class="px-4 md:px-6 lg:px-10 py-4">
          <div class="flex justify-between items-start">
            <!-- Left Content -->
            <div class="w-full max-w-full lg:max-w-lg">
              <h1 class="text-2xl md:text-3xl lg:text-4xl font-bold text-gray-100 mb-3">
                Onpage Audit
              </h1>
              <p class="text-sm md:text-base text-gray-400 mb-6 md:mb-8 leading-relaxed">
                Elevate your website's performance with the Onpage Audit Tool,
                the ultimate solution for a holistic SEO strategy. Analyze the
                four critical pillars of SEO—Authority, Content, Technicals, and
                Page Experience—and gain detailed insights on how to enhance
                your web page's organic visibility. Unlock the secret to
                superior rankings and start reaching your target audience
                online.
              </p>

              <!-- Form -->
              <form @submit.prevent="validateAndRunAudit" class="space-y-4 md:space-y-6">
                <!-- Keywords Multi-Select -->
                <div>
                  <MultiSelect
                    v-model="selectedKeywords"
                    placeholder="Select up to 3 keywords for your audit"
                    :max-selections="3"
                    :has-error="!!(errors.keywords || keywordError)"
                    :error-message="errors.keywords || keywordError"
                  />
                </div>

                <!-- URL and Country Selection -->
                <div class="w-full flex flex-col md:flex-row gap-2">
                  <div class="w-full md:w-1/2 flex flex-col gap-1">
                    <input
                      v-model="pageUrl"
                      type="url"
                      placeholder="Enter Page URL (e.g., https://example.com)"
                      @input="sanitizeUrl"
                      @blur="validateUrl"
                      :class="['w-full h-[48px] px-4 py-2 border rounded-lg bg-transparent text-white focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none transition-all text-sm md:text-base', 
                        (errors.pageUrl || urlError) ? 'border-red-500' : 'border-gray-300']"
                    />
                    <p v-if="errors.pageUrl || urlError" class="mt-1 text-sm text-red-500">
                      {{ errors.pageUrl || urlError }}
                    </p>
                  </div>

                  <!-- Country Selector Component -->
                  <div class="w-auto ml-3">
                    <CountrySelector
                      v-model="selectedCountry"
                      :open="showCountryDropdown"
                      @update:open="showCountryDropdown = $event"
                      @onSelect="handleCountrySelect"
                      :preferred-countries="['US', 'GB', 'CA', 'AU', 'DE', 'WW']"
                      :default-country="'WW'"
                      :enabled-flags="false"
                      :enabled-country-code="false"
                      class="w-40"
                      height-class="h-[48px]"
                    />
                  </div>
                </div>

                <!-- Submit Button and Bulk Audit Link -->
                <div class="flex items-center justify-between">
                  <button
                    type="submit"
                    :disabled="loading || !isFormValid"
                    class="bg-gradient-to-r from-[#2297FC] to-[#8448C8] opacity-100 hover:opacity-100 px-4 md:px-6 py-2 rounded-lg text-sm md:text-base font-medium transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                  >
                    <span v-if="loading" class="flex items-center gap-2">
                      <svg
                        class="animate-spin w-4 h-4"
                        fill="none"
                        viewBox="0 0 24 24"
                      >
                        <circle
                          class="opacity-25"
                          cx="12"
                          cy="12"
                          r="10"
                          stroke="currentColor"
                          stroke-width="4"
                        ></circle>
                        <path
                          class="opacity-75"
                          fill="currentColor"
                          d="m4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                        ></path>
                      </svg>
                      Running Audit...
                    </span>
                    <span v-else>Run Audit</span>
                  </button>

                  <!-- <div class="flex items-center space-x-4">
                    <button
                      type="button"
                      @click="showBulkModal = true"
                      class="flex items-center gap-2 text-blue-500 hover:text-blue-600 transition-colors"
                    >
                      <svg
                        class="w-5 h-5"
                        fill="currentColor"
                        viewBox="0 0 20 20"
                      >
                        <path
                          fill-rule="evenodd"
                          d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
                          clip-rule="evenodd"
                        />
                      </svg>
                      <span class="text-sm">Audit Pages in Bulk</span>
                    </button>
                  </div> -->
                </div>
              </form>
            </div>

            <!-- Crawler Info -->
            <!-- <div
              class="ml-4 flex items-center gap-2 text-gray-400 text-sm cursor-pointer hover:text-gray-100 transition-colors"
            >
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path
                  fill-rule="evenodd"
                  d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                  clip-rule="evenodd"
                />
              </svg>
              <span>How to Whitelist our Crawler?</span>
            </div> -->
          </div>
        </div>
      </div>

      <!-- Results Table Section -->
      <div class="px-4 md:px-6 lg:px-10 py-6 md:py-8">
        <div class="bg-[#131327] rounded-lg border-gray-900 border-t-0 overflow-hidden mb-5">

          <!-- Search Input - Inside Table Area -->
          <div class="customSearchAndSortContainer_SszDn my-3 mx-2 md:mx-4">
            <div class="searchAndSort_KfNrd" style="border: none; border-radius: 8px 8px 0 0;">
              <div class="ant-row searchAndSortInner_RqBIW flex justify-end gap-2">
            <div class="relative w-full md:w-auto">
                  <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
              </div>
              <input
                v-model="searchQuery"
                type="text"
                placeholder="Search..."
                    class="pl-8 w-full md:w-64 py-2 border border-[#515151] bg-[#131327] text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all text-sm"
                @input="filterAudits(true)"
              />
                </div>
              </div>
            </div>
          </div>

          <!-- Table -->
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y border-[#2E2F40]">
              <thead class="bg-[#18182C]">
                <tr>
                  <th class="px-3 md:px-6 py-2 text-left text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">Audit</th>
                  <th class="hidden lg:table-cell px-3 md:px-6 py-2 text-left text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">Location</th>
                  <th class="px-3 md:px-6 py-2 text-center text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">Content</th>
                  <th class="px-3 md:px-6 py-2 text-center text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">Tech</th>
                  <th class="hidden md:table-cell px-3 md:px-6 py-2 text-center text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">Status</th>
                  <th class="px-3 md:px-6 py-2 text-right text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">Actions</th>
                </tr>
              </thead>
              <tbody class="bg-[#131327] divide-y divide-gray-900">
                <tr v-for="audit in paginatedAudits" :key="audit.id" 
                    class="hover:bg-[#2A2A3C] cursor-pointer"
                    :class="{
                      'bg-red-500/5 border-l-4 border-red-500': audit.status === 'failed',
                      'bg-yellow-500/5 border-l-4 border-yellow-500': audit.status === 'pending',
                      'bg-green-500/5 border-l-4 border-green-500': recrawlingAudits.has(audit.id)
                    }"
                    @click="handleRowClick($event, audit)">
                  <!-- Audit Column -->
                  <td class="px-3 md:px-6 py-3 md:py-2">
                    <div class="space-y-1">
                      <div class="flex items-center gap-2">
                        <a :href="audit.url" target="_blank" class="text-white hover:text-white font-medium text-xs md:text-sm line-clamp-1">
                          {{ audit.keyword }}
                        </a>
        </div>
                      <div class="text-xs md:text-sm text-blue-400 line-clamp-1">{{ formatDisplayUrl(audit.url || audit.domain) }}</div>
                      <!-- Show location on mobile -->
                      <div class="lg:hidden text-xs text-gray-400 mt-1">
                        <span>{{ audit.location }}</span>
                      </div>
                      <!-- Show status on mobile -->
                      <div class="md:hidden mt-2">
                        <StatusBadge :status="audit.status || 'completed'" />
                      </div>
                    </div>
                  </td>
                  
                  <!-- Location Column (Desktop only) -->
                  <td class="hidden lg:table-cell px-3 md:px-6 py-2">
                    <div class="flex items-center gap-2">
                      <span class="text-sm text-[#FFFFFF]">{{ audit.location }}</span>
                    </div>
                  </td>
                  
                  <!-- Content Score Column -->
                  <td class="px-3 md:px-6 py-3 md:py-2 text-center">
                    <div class="inline-flex items-center justify-center">
                      <div
                        class="inline-flex items-center rounded-xl px-2 md:px-3 py-1 md:py-1.5 text-xs font-medium"
                        :style="{ background: getScoreBadge(audit.contentScore).bg }"
                      >
                        <span
                          class="w-2 md:w-2.5 h-2 md:h-2.5 rounded-full mr-1 md:mr-2"
                          :style="{ background: getScoreBadge(audit.contentScore).dot }"
                        ></span>
                        <span class="text-white">{{ audit.contentScore }}</span>
                      </div>
                    </div>
                  </td>
                  
                  <!-- Tech Score Column -->
                  <td class="px-3 md:px-6 py-3 md:py-2 text-center">
                    <div class="inline-flex items-center justify-center">
                      <div
                        class="inline-flex items-center rounded-xl px-2 md:px-3 py-1 md:py-1.5 text-xs font-medium"
                        :style="{ background: getScoreBadge(audit.techScore).bg }"
                      >
                        <span
                          class="w-2 md:w-2.5 h-2 md:h-2.5 rounded-full mr-1 md:mr-2"
                          :style="{ background: getScoreBadge(audit.techScore).dot }"
                        ></span>
                        <span class="text-white">{{ audit.techScore }}</span>
                      </div>
                    </div>
                  </td>
                  
                  <!-- Status Column (Tablet+ only) -->
                  <td class="hidden md:table-cell px-3 md:px-6 py-2 text-center">
                    <div class="flex items-center justify-center gap-1">
                      <StatusBadge :status="audit.status || 'completed'" />
                    </div>
                  </td>
                  
                  <!-- Actions Column -->
                  <td class="px-3 md:px-6 py-3 md:py-2 text-right" @click.stop>
                    <div v-if="recrawlingAudits.has(audit.id)" class="flex items-center justify-end gap-2">
                      <div class="flex items-center gap-2 text-green-600">
                        <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                          <path class="opacity-75" fill="currentColor" d="m4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span class="hidden md:inline text-sm font-medium">Recrawling...</span>
                      </div>
                    </div>
                    <div v-else class="flex items-center justify-end gap-1 md:gap-2">
                      <button @click.stop="viewAudit(audit)"
                        class="bg-[#2B82F7] hover:bg-[#2B82F7] text-white px-2 md:px-4 py-1.5 md:py-2 rounded-lg text-xs md:text-sm font-medium transition-colors"
                        :class="{ 'opacity-50 cursor-not-allowed': audit.status === 'failed' }"
                        :disabled="audit.status === 'failed'">
                        <span class="hidden md:inline">{{ audit.status === 'failed' ? 'View Details' : 'View Audit' }}</span>
                        <span class="md:hidden">View</span>
                      </button>
                      <div class="relative">
                        <button @click.stop="toggleDropdown(audit.id)"
                          class="p-1.5 md:p-2 text-gray-400 hover:text-gray-200 transition-colors">
                          <svg class="w-4 md:w-5 h-4 md:h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                            <path d="M10 4a2 2 0 100-4 2 2 0 000 4z" />
                            <path d="M10 20a2 2 0 100-4 2 2 0 000 4z" />
                          </svg>
                        </button>
                        <div :id="`dropdown-${audit.id}`" 
                             class="hidden absolute flex flex-col right-0 top-[-70px] w-40 md:w-48 bg-[#18182C] border border-gray-700 rounded-lg shadow-lg z-10">
                          <button v-if="audit.status !== 'pending'" 
                                  @click.stop="duplicateAudit(audit); toggleDropdown(audit.id)"
                                  class="w-full text-left px-3 md:px-4 py-2 text-xs md:text-sm text-green-400 hover:bg-[#2A2A3C] flex items-center gap-2">
                            <svg class="w-3 md:w-4 h-3 md:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            {{ audit.status === 'failed' ? 'Retry' : 'Recrawl' }}
                          </button>
                          <button @click.stop="deleteAudit(audit.id); toggleDropdown(audit.id)"
                                  class="w-full text-left px-3 md:px-4 py-2 text-xs md:text-sm text-red-400 hover:bg-red-500/10 flex items-center gap-2">
                            <svg class="w-3 md:w-4 h-3 md:h-4" fill="currentColor" viewBox="0 0 20 20">
                              <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                            Delete
                          </button>
                        </div>
                      </div>
                    </div>
                  </td>
                </tr>
                
                <!-- Empty State -->
                <tr v-if="paginatedAudits.length === 0">
                  <td colspan="6" class="px-6 py-12">
                    <div class="flex flex-col items-center">
                      <svg class="w-16 h-16 text-gray-600 mb-4" fill="currentColor" viewBox="0 0 64 41">
                        <g transform="translate(0 1)" fill="none" fill-rule="evenodd">
                          <ellipse class="fill-gray-700" cx="32" cy="33" rx="32" ry="7" />
                          <g class="fill-gray-600" fill-rule="nonzero">
                            <path d="M55 12.76L44.854 1.258C44.367.474 43.656 0 42.907 0H21.093c-.749 0-1.46.474-1.947 1.257L9 12.761V22h46v-9.24z" />
                            <path d="M41.613 15.931c0-1.605.994-2.93 2.227-2.931H55v18.137C55 33.26 53.68 35 52.05 35h-40.1C10.32 35 9 33.259 9 31.137V13h11.16c1.233 0 2.227 1.323 2.227 2.928v.022c0 1.605 1.005 2.901 2.237 2.901h14.752c1.232 0 2.237-1.308 2.237-2.913v-.007z" />
                          </g>
                        </g>
                      </svg>
                      <p class="text-gray-500">No data</p>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Pagination -->
          <div class="paginationContainer_tVixD">
            <div class="flex flex-col md:flex-row justify-between items-center gap-2 md:gap-0 w-full px-2 py-4">
              <!-- Total results info -->
              <span class="ant-pagination-total-text text-[#A3A4A4] text-xs text-center md:text-left">
                {{ start }}–{{ end }} of {{ filteredAudits.length }} results shown
              </span>

              <!-- Pagination controls -->
              <ul class="ant-pagination pagination_owuk8 flex items-center space-x-1" 
                  v-if="totalPages > 1">
                <!-- Previous Button -->
                <li class="ant-pagination-prev" 
                    :class="{ 'opacity-50 pointer-events-none': currentPage === 1 }">
                  <button class="ant-pagination-item-link p-1 rounded hover:bg-[#2A2A3C] text-gray-400"
                          @click="goToPage(currentPage - 1)">
                    <svg viewBox="64 64 896 896" width="14" height="14" fill="currentColor">
                      <path d="M724 218.3V141c0-6.7-7.7-10.4-12.9-6.3L260.3 486.8a31.86 31.86 0 000 50.3l450.8 352.1c5.3 4.1 12.9.4 12.9-6.3v-77.3c0-4.9-2.3-9.6-6.1-12.6l-360-281 360-281.1c3.8-3 6.1-7.7 6.1-12.6z"></path>
                    </svg>
                  </button>
                </li>

                <!-- Page Numbers -->
                <li v-for="page in visiblePages" :key="page"
                    class="ant-pagination-item cursor-pointer text-xs md:text-sm px-1.5 md:px-2 py-1 rounded"
                    :class="{
                      'bg-[#2B82F7] text-white': page === currentPage,
                      'text-gray-400 hover:bg-[#2A2A3C]': page !== currentPage,
                      'pointer-events-none': page === '...'
                    }"
                    @click="page !== '...' && goToPage(page)">
                  {{ page }}
                </li>

                <!-- Next Button -->
                <li class="ant-pagination-next"
                    :class="{ 'opacity-50 pointer-events-none': currentPage === totalPages }">
                  <button class="ant-pagination-item-link p-1 rounded hover:bg-[#2A2A3C] text-gray-400"
                          @click="goToPage(currentPage + 1)">
                    <svg viewBox="64 64 896 896" width="14" height="14" fill="currentColor">
                      <path d="M765.7 486.8L314.9 134.7A7.97 7.97 0 00302 141v77.3c0 4.9 2.3 9.6 6.1 12.6l360 281.1-360 281.1c-3.9 3-6.1 7.7-6.1 12.6V883c0 6.7 7.7 10.4 12.9 6.3l450.8-352.1a31.96 31.96 0 000-50.4z"></path>
                    </svg>
                  </button>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>

      <!-- Bulk Audit Modal -->
      <div
        v-if="showBulkModal"
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4"
      >
        <div
          class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto"
        >
          <!-- Modal Header -->
          <div class="p-6 border-b border-gray-200">
            <!-- Usage Counter -->
            <div class="mb-1">
              <div class="flex items-center gap-2 text-sm text-gray-600 mb-2">
                <span>Audits:</span>
                <span
                  class="font-bold text-green-600"
                  >{{ currentAudits }}</span
                >
                <span class="text-gray-400">/200</span>
                <svg
                  class="w-4 h-4 text-gray-400 cursor-pointer"
                  fill="currentColor"
                  viewBox="0 0 20 20"
                >
                  <path
                    fill-rule="evenodd"
                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                    clip-rule="evenodd"
                  />
                </svg>
              </div>
              <!-- Progress Bar -->
              <div class="w-full bg-gray-300 rounded-full h-1">
                <div
                  class="bg-green-500 h-2 rounded-full transition-all duration-300"
                  :style="{ width: (currentAudits / 200) * 100 + '%' }"
                ></div>
              </div>
            </div>

            <h2 class="text-2xl font-bold text-gray-900">
              Audit Pages in Bulk
            </h2>
          </div>

          <!-- Modal Body -->
          <div class="px-6 py-2 space-y-6">
            <!-- Step 1 -->
            <div>
              <div class="text-sm font-semibold text-gray-500 mb-2">STEP 1</div>
              <h3 class="text-sm font-medium text-gray-900 mb-1">
                Download and complete the template
              </h3>
              <div class="text-xs text-gray-600 mb-2">
                Make a copy of the template, fill the table and upload it to the
                form below.<br />
                <span class="font-medium"
                  >Don't forget to make the Google Sheet URL visible to anyone
                  when sharing.</span
                ><br />
                <div class="mt-2 p-2 bg-blue-50 rounded text-xs">
                  <strong>Dynamic CSV Format:</strong> First column = URL, Last column = Geolocation, Middle columns = Keywords (1-6 keywords supported).
                  <br>Example: <code>URL,Keyword1,Keyword2,Geolocation</code>
                </div>
                <div class="mt-1 p-2 bg-yellow-50 rounded text-xs">
                  <strong>Note:</strong> System automatically detects and corrects column mapping. Download latest template for best results.
                </div>
              </div>
              <button
                @click="downloadTemplate"
                class="inline-flex items-center px-4 py-2 bg-green-50 text-black border border-green-200 rounded-lg hover:bg-green-100 transition-colors"
              >
                <svg
                  class="w-5 h-5 text-green-600 mr-2"
                  fill="currentColor"
                  viewBox="0 0 20 20"
                >
                  <path
                    fill-rule="evenodd"
                    d="M3 17a1 1 0 011-1h12a1 1 0 011 1v3a1 1 0 01-1 1H4a1 1 0 01-1-1v-3zM3.293 7.707A1 1 0 014 7h3V4a1 1 0 011-1h4a1 1 0 011 1v3h3a1 1 0 01.707 1.707l-7 7a1 1 0 01-1.414 0l-7-7z"
                    clip-rule="evenodd"
                  />
                </svg>
                Get CSV template
              </button>
            </div>

            <!-- Step 2 -->
            <div>
              <div class="text-sm font-semibold text-gray-500 mb-1">STEP 2</div>
              <h3 class="text-lg font-medium text-gray-900 mb-3">
                Upload the filled template
              </h3>

              <!-- File Upload Area -->
              <div class="mb-2">
                <div
                  @drop="handleFileDrop"
                  @dragover.prevent
                  @dragenter.prevent
                  class="border-2 border-dashed border-green-300 rounded-lg p-8 text-center hover:border-green-400 transition-colors cursor-pointer"
                  :class="{ 'border-green-500 bg-green-50': dragOver }"
                  @click="$refs.fileInput.click()"
                >
                  <input
                    ref="fileInput"
                    type="file"
                    accept=".csv,.xls,.xlsx"
                    @change="handleFileSelect"
                    class="hidden"
                  />
                  <svg
                    class="w-12 h-12 text-green-500 mx-auto mb-4"
                    fill="currentColor"
                    viewBox="0 0 20 20"
                  >
                    <path
                      fill-rule="evenodd"
                      d="M3 17a1 1 0 011-1h12a1 1 0 011 1v3a1 1 0 01-1 1H4a1 1 0 01-1-1v-3zM6.293 6.707a1 1 0 010-1.414l3-3a1 1 0 011.414 0l3 3a1 1 0 01-1.414 1.414L11 5.414V13a1 1 0 11-2 0V5.414L7.707 6.707a1 1 0 01-1.414 0z"
                      clip-rule="evenodd"
                    />
                  </svg>
                  <p class="text-gray-600 mb-2">
                    Drop your file here, or
                    <span class="text-blue-600 underline">click to browse</span>
                  </p>
                  <p class="text-sm text-gray-500">
                    File format: CSV, Excel (.xls, .xlsx) (max 200 rows)
                  </p>

                  <!-- Selected File Display -->
                  <div
                    v-if="selectedFile"
                    class="mt-4 p-3 bg-gray-50 rounded-lg"
                  >
                    <div class="flex items-center justify-between">
                      <div class="flex items-center gap-2">
                        <svg
                          class="w-5 h-5 text-green-600"
                          fill="currentColor"
                          viewBox="0 0 20 20"
                        >
                          <path
                            fill-rule="evenodd"
                            d="M3 17a1 1 0 011-1h12a1 1 0 011 1v3a1 1 0 01-1 1H4a1 1 0 01-1-1v-3zM3.293 7.707A1 1 0 014 7h3V4a1 1 0 011-1h4a1 1 0 011 1v3h3a1 1 0 01.707 1.707l-7 7a1 1 0 01-1.414 0l-7-7z"
                            clip-rule="evenodd"
                          />
                        </svg>
                        <span
                          class="text-sm font-medium text-gray-700"
                          >{{ selectedFile.name }}</span
                        >
                        <span class="text-xs text-gray-500"
                          >({{ formatFileSize(selectedFile.size) }})</span
                        >
                      </div>
                      <button
                        @click.stop="selectedFile = null"
                        class="text-red-500 hover:text-red-700"
                      >
                        <svg
                          class="w-4 h-4"
                          fill="currentColor"
                          viewBox="0 0 20 20"
                        >
                          <path
                            fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd"
                          />
                        </svg>
                      </button>
                    </div>
                  </div>
                </div>
              </div>

              <!-- OR Divider -->
              <div class="flex items-center my-3">
                <hr class="flex-1 border-gray-300" />
                <span class="px-3 text-gray-500 text-sm">or</span>
                <hr class="flex-1 border-gray-300" />
              </div>

              <!-- Google Sheets URL Input -->
              <form
                @submit.prevent="handleGoogleSheetsSubmit"
                class="flex gap-2"
              >
                <input
                  v-model="googleSheetsUrl"
                  type="url"
                  placeholder="Paste Google Sheets URL"
                  :class="['flex-1 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent outline-none', 
                    bulkErrors.url ? 'border-red-500' : 'border-gray-300']"
                />
                <button
                  type="submit"
                  :disabled="bulkProcessing"
                  class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-800 disabled:bg-gray-300 disabled:cursor-not-allowed transition-colors font-medium"
                >
                  <span v-if="bulkProcessing" class="flex items-center gap-2">
                    <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                      <path class="opacity-75" fill="currentColor" d="m4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Processing...
                  </span>
                  <span v-else>UPLOAD</span>
                </button>
              </form>
              
              <!-- Error Display -->
              <div v-if="Object.keys(bulkErrors).length > 0" class="mt-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                <div class="flex items-start gap-2">
                  <svg class="w-5 h-5 text-red-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                  </svg>
                  <div>
                    <h4 class="text-sm font-medium text-red-800">Validation Errors</h4>
                    <ul class="mt-2 text-sm text-red-700 space-y-1">
                      <li v-for="(errors, field) in bulkErrors" :key="field">
                        <span class="font-medium">{{ field }}:</span>
                        <ul class="ml-4 mt-1">
                          <li v-for="error in Array.isArray(errors) ? errors : [errors]" :key="error" class="text-red-600">
                            {{ error }}
                          </li>
                        </ul>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
              
              <!-- Preview Section -->
              <div v-if="showPreview && processedData" class="mt-6">
                <div class="bg-gray-50 rounded-lg p-4">
                  <div class="flex items-center justify-between mb-4">
                    <h4 class="text-lg font-medium text-gray-900">Preview ({{ processedData.total_rows }} rows)</h4>
                    <span class="text-sm text-gray-500">Showing first 5 rows</span>
                  </div>
                  
                  <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                      <thead class="bg-gray-100">
                        <tr>
                          <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">URL</th>
                          <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Keywords</th>
                          <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Geolocation</th>
                        </tr>
                      </thead>
                      <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="row in processedData.preview" :key="row.row_number" class="hover:bg-gray-50">
                          <td class="px-3 py-2 text-sm text-gray-900 truncate max-w-xs">{{ row.url }}</td>
                          <td class="px-3 py-2 text-sm text-gray-900">
                            <div v-if="getCorrectKeywords(row)" class="space-y-1">
                              <div v-for="keyword in getCorrectKeywords(row).split(',')" :key="keyword.trim()" 
                                   class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded mr-1 mb-1">
                                {{ keyword.trim() }}
                              </div>
                            </div>
                            <span v-else class="text-gray-400">-</span>
                          </td>
                          <td class="px-3 py-2 text-sm text-gray-900">{{ getCorrectGeolocation(row) }}</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Modal Footer -->
          <div class="p-6 border-t border-gray-200 flex justify-between">
            <button
              @click="closeBulkModal"
              class="px-6 py-2 text-gray-600 hover:text-gray-800 transition-colors"
            >
              Cancel
            </button>
            <button
              @click="bulkGenerateAudits"
              :disabled="!canGenerateAudits || bulkProcessing"
              class="flex items-center gap-2 px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 disabled:bg-gray-300 disabled:cursor-not-allowed transition-colors font-medium"
            >
              <span v-if="bulkProcessing" class="flex items-center gap-2">
                <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="m4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Generating Audits...
              </span>
              <span v-else>Bulk Generate Audits</span>
              <svg v-if="!bulkProcessing" class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path
                  fill-rule="evenodd"
                  d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"
                  clip-rule="evenodd"
                />
              </svg>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import axios from 'axios'
import { ref, computed, onMounted, onUnmounted, nextTick } from 'vue'
import { useAuthStore } from '../../../store/auth'
import CountrySelector from '../../common/CountrySelector.vue'
import StatusBadge from '../../common/StatusBadge.vue'
import MultiSelect from '../../common/MultiSelect.vue'
import SEODashboard from './SEODashboard.vue'

// Dashboard state
const showDashboard = ref(false)
const selectedAudit = ref(null)

// Pagination state
const currentPage = ref(1)
const perPage = ref(10)

// Form data
const selectedKeywords = ref([])
const pageUrl = ref('')
const loading = ref(false)
const showCountryDropdown = ref(false)
const errors = ref({
  keywords: '',
  pageUrl: ''
})

// Validation error states
const keywordError = ref('')
const urlError = ref('')

// Bulk modal data
const showBulkModal = ref(false)
const selectedFile = ref(null)
const googleSheetsUrl = ref('')
const dragOver = ref(false)
const currentAudits = ref(0)
const bulkProcessing = ref(false)
const processedData = ref(null)
const bulkErrors = ref({})
const showPreview = ref(false)

// Selected country from the component
// Set default country to Worldwide
const selectedCountry = ref({
  name: 'United States',
  iso2: 'US',
  dialCode: '1',
  priority: 0,
  areaCodes: null
})


// Table data
const audits = ref([])
const searchQuery = ref('')
const filteredAudits = ref([])
const recrawlingAudits = ref(new Set()) // Track which audits are being recrawled

// Pagination computed properties
const totalPages = computed(() => {
  return Math.ceil(filteredAudits.value.length / perPage.value)
})

const paginatedAudits = computed(() => {
  const start = (currentPage.value - 1) * perPage.value
  const end = start + perPage.value
  return filteredAudits.value.slice(start, end)
})

const start = computed(() => {
  if (filteredAudits.value.length === 0) return 0
  return (currentPage.value - 1) * perPage.value + 1
})

const end = computed(() => {
  if (filteredAudits.value.length === 0) return 0
  return Math.min(currentPage.value * perPage.value, filteredAudits.value.length)
})

const visiblePages = computed(() => {
  const total = totalPages.value
  const current = currentPage.value
  const delta = 1 // how many pages around the current one

  if (total <= 5) {
    // if total pages small, show all
    return Array.from({ length: total }, (_, i) => i + 1)
  }

  const pages = []
  // Always show first page
  pages.push(1)

  // Show current page and neighbors
  for (let i = Math.max(2, current - delta); i <= Math.min(total - 1, current + delta); i++) {
    pages.push(i)
  }

  // Always show last page
  if (total > 1) {
    pages.push(total)
  }

  // Add ellipsis where needed
  const result = []
  let prev = 0
  for (const page of pages) {
    if (page - prev > 1) {
      result.push('...')
    }
    result.push(page)
    prev = page
  }

  return [...new Set(result.filter(Boolean))] // remove duplicates
})

// Notification system
const showNotification = (message, type = 'info') => {
  // Create notification element
  const notification = document.createElement('div')
  notification.className = `fixed top-4 right-4 z-50 px-6 py-3 rounded-lg shadow-lg transition-all duration-300 transform translate-x-full ${
    type === 'success' ? 'bg-green-500 text-white' :
    type === 'error' ? 'bg-red-500 text-white' :
    'bg-blue-500 text-white'
  }`
  notification.textContent = message

  // Add to DOM
  document.body.appendChild(notification)

  // Animate in
  setTimeout(() => {
    notification.classList.remove('translate-x-full')
  }, 100)

  // Remove after 3 seconds
  setTimeout(() => {
    notification.classList.add('translate-x-full')
    setTimeout(() => {
      if (notification.parentNode) {
        notification.parentNode.removeChild(notification)
      }
    }, 300)
  }, 3000)
}

// Validation functions for multi-select keywords
const validateKeywords = () => {
  if (selectedKeywords.value.length === 0) {
    keywordError.value = 'Please select at least one keyword'
    return false
  }
  if (selectedKeywords.value.length > 3) {
    keywordError.value = 'Please select no more than 3 keywords'
    return false
  }
  keywordError.value = ''
  return true
}

// URL validation function
const isValidUrl = (string) => {
  try {
    const url = new URL(string)
    return url.protocol === 'http:' || url.protocol === 'https:'
  } catch (_) {
    return false
  }
}

// Sanitize URL input
const sanitizeUrl = (event) => {
  let value = event.target.value
  
  // Remove invalid characters that shouldn't be in URLs
  // Allow: letters, numbers, dots, slashes, hyphens, colons, question marks, equals, ampersands, percent signs, plus signs, hash
  // Remove spaces and other invalid characters
  const sanitized = value.replace(/[^a-zA-Z0-9.\/\-:?=&%+#]/g, '')
  
  if (sanitized !== value) {
    // Show error message briefly, then clear it
    urlError.value = 'Invalid characters removed from URL'
    pageUrl.value = sanitized
    
    // Clear error after a short delay to show the message
    setTimeout(() => {
      urlError.value = ''
    }, 2000)
  } else {
    // Clear error if input is valid
    urlError.value = ''
  }
}

// Validate URL input
const validateUrl = (event) => {
  let value = event.target.value.trim()
  
  if (!value) {
    urlError.value = ''
    return
  }
  
  // Auto-prepend https:// if no protocol is provided
  if (!value.startsWith('http://') && !value.startsWith('https://')) {
    if (value.includes('.') && !value.includes(' ')) {
      // Looks like a domain, prepend https://
      value = 'https://' + value
      pageUrl.value = value
      // Clear any previous errors since we auto-corrected
      urlError.value = ''
    } else {
      urlError.value = 'URL must start with http:// or https://'
      return
    }
  }
  
  // Check if it's a valid URL
  if (!isValidUrl(value)) {
    urlError.value = 'Please enter a valid URL'
    return
  }
  
  // Check URL length
  if (value.length > 1000) {
    urlError.value = 'URL is too long (maximum 1000 characters)'
    return
  }
  
  urlError.value = ''
}

// Computed property to check if form is valid
const isFormValid = computed(() => {
  // Check if keywords are valid (at least one selected and no more than 3)
  const keywordValid = selectedKeywords.value.length > 0 && selectedKeywords.value.length <= 3
  // Check if URL is valid (not empty and no errors)
  const urlValid = pageUrl.value.trim() && !urlError.value
  
  return keywordValid && urlValid
})

// Search functionality
const filterAudits = (resetPage = false) => {
  if (!searchQuery.value) {
    filteredAudits.value = audits.value
  } else {
  const query = searchQuery.value.toLowerCase()
  filteredAudits.value = audits.value.filter(audit => {
    return (
      audit.keyword.toLowerCase().includes(query) ||
      (audit.url || audit.domain).toLowerCase().includes(query) ||
      audit.location.toLowerCase().includes(query) ||
      (audit.status && audit.status.toLowerCase().includes(query))
    )
  })
  }
  // Reset to first page only when explicitly requested (e.g., when search query changes)
  if (resetPage) {
    currentPage.value = 1
  }
}

const clearSearch = () => {
  searchQuery.value = ''
  filterAudits(true)
}

// Pagination function
const goToPage = (page) => {
  if (page < 1 || page > totalPages.value) return
  currentPage.value = page
}

// Toggle dropdown function
const toggleDropdown = (id) => {
  const dropdown = document.getElementById(`dropdown-${id}`)
  if (dropdown) {
    // Close all other dropdowns first
    document.querySelectorAll('[id^="dropdown-"]').forEach(el => {
      if (el.id !== `dropdown-${id}`) {
        el.classList.add('hidden')
      }
    })
    dropdown.classList.toggle('hidden')
  }
}

// Handle row click (view audit when clicking row)
const handleRowClick = (event, audit) => {
      // Don't trigger if clicking on action buttons
  if (!event.target.closest('button') && !event.target.closest('a')) {
    viewAudit(audit)
  }
}


// Helper function for score colors
const getScoreColor = (score) => {
  if (score >= 80) return '#10b981' // green
  if (score >= 60) return '#f59e0b' // yellow
  return '#ef4444' // red
}

// Badge background and dot colors matching the design
const getScoreBadge = (score) => {
  if (score >= 80) {
    return { bg: 'rgba(4, 120, 87, 0.25)', dot: '#22c55e' } // green pill
  }
  if (score >= 40) {
    return { bg: 'rgba(120, 53, 15, 0.25)', dot: '#f59e0b' } // amber pill
  }
  if (score > 0) {
    return { bg: 'rgba(127, 29, 29, 0.25)', dot: '#ef4444' } // red pill
  }
  return { bg: 'rgba(71, 85, 105, 0.25)', dot: '#ef4444' } // zero -> muted bg with red dot
}

// Helper function for status configuration
const getStatusConfig = (status) => {
  switch (status.toLowerCase()) {
    case 'completed':
      return {
        label: 'Completed',
        classes: 'bg-green-100 text-green-800',
        dotClasses: 'bg-green-400'
      }
    case 'pending':
      return {
        label: 'Pending',
        classes: 'bg-yellow-100 text-yellow-800',
        dotClasses: 'bg-yellow-400'
      }
    case 'failed':
      return {
        label: 'Failed',
        classes: 'bg-red-100 text-red-800',
        dotClasses: 'bg-red-400'
      }
    case 'completed_with_fallback':
      return {
        label: 'Fallback',
        classes: 'bg-orange-100 text-orange-800',
        dotClasses: 'bg-orange-400'
      }
    default:
      return {
        label: 'Unknown',
        classes: 'bg-gray-100 text-gray-800',
        dotClasses: 'bg-gray-400'
      }
  }
}

// Handle country selection from the component
const handleCountrySelect = (country) => {
  selectedCountry.value = country
  console.log('Selected country:', country)
}

const validateAndRunAudit = () => {
  // Reset errors
  errors.value = {
    keywords: '',
    pageUrl: ''
  }

  let isValid = true

  // Validate keywords
  if (!validateKeywords()) {
    errors.value.keywords = keywordError.value
    isValid = false
  }

  // Validate URL
  if (!pageUrl.value) {
    errors.value.pageUrl = 'Page url is required'
    isValid = false
  } else if (!/^(https?:\/\/)?([\w-]+\.)+[\w-]{2,}(\/\S*)?$/.test(pageUrl.value)) {
    errors.value.pageUrl = 'Please enter a valid URL'
    isValid = false
  }

  // Only run audit if validation passes
  if (isValid) {
    runAudit()
  }
}

const runAudit = async () => {
  loading.value = true
  const authStore = useAuthStore()

  try {
    // Check if country is Worldwide or specific country
    const isWorldwide = selectedCountry.value?.name === 'Worldwide';
    let normalizedUrl = pageUrl.value.trim()
    if (!/^https?:\/\//i.test(normalizedUrl)) {
      normalizedUrl = 'https://' + normalizedUrl
    }
    // Prepare API request payload
    const keywordsString = selectedKeywords.value.join(', ')
    const payload = {
      url: normalizedUrl,
      pageUrl: normalizedUrl, // keep path for backend expecting pageUrl
      keyword: keywordsString || 'Page Audit',
      keywords: keywordsString, // Send keywords as string (comma-separated)
      country: selectedCountry.value?.iso2 || 'US',
      location: selectedCountry.value?.name || 'United States',
      flag: isWorldwide ? 'worldwide' : `https://flagcdn.com/24x18/${(selectedCountry.value?.iso2 || 'us').toLowerCase()}.png`,
    }

    console.log('Selected keywords array:', selectedKeywords.value)
    console.log('Keywords string for API:', keywordsString)
    console.log('Full payload:', payload)

    // Call the API endpoint
    const response = await axios.post('/api/content/run-page-audit', payload, {
      headers: {
        'Authorization': `Bearer ${authStore.token}`
      }
    })
    const auditData = response.data.data

         // Check if there's an error note (usually means fallback data was used)
     if (response.data.note) {
       console.warn('API Note:', response.data.note)
     }

         // Create the full audit object with additional data for dashboard
     const newAudit = {
       ...auditData,
       url: auditData.url || normalizedUrl,
       createdAt: new Date(),
       status: auditData.status || 'completed',
       pageTitle: `${auditData.keyword} | ${auditData.domain}`,
       pageDescription: `Professional ${auditData.keyword} with expert solutions. Contact us for optimal performance and results.`,
       metrics: {
         ...auditData.metrics,
         domainRating: Math.floor(Math.random() * 100),
         pageRefDomains: Math.floor(Math.random() * 1000),
         desktopPSI: auditData.metrics.performance,
         mobilePSI: auditData.metrics.performance
       }
     }

    // Add to the audits list
    audits.value.unshift(newAudit)

    // Update filtered audits and reset to page 1 to show the new audit
    filterAudits(true)

    // Reset form
    selectedKeywords.value = []
    pageUrl.value = ''
    showNotification('Audit recrawl completed successfully', 'success');
    console.log('Audit completed:', newAudit)
  } catch (error) {
    console.error('Audit failed:', error)
    // Show provider error (from backend pass-through) when available
    const providerError = error.response?.data?.error
    const message = error.response?.data?.message || 'Audit failed'
    const finalText = providerError ? `${message}: ${providerError}` : `${message}: ${error.message || 'Unknown error'}`
    showNotification(finalText, 'error')
  } finally {
    loading.value = false
  }
}

// Updated viewAudit function to show dashboard
const viewAudit = (audit) => {
  // For failed audits, show error details instead of full dashboard
  if (audit.status === 'failed') {
    showNotification(`Audit failed: ${audit.error_message || 'Unknown error occurred'}`, 'error')
    return
  }
  
  selectedAudit.value = {
    ...audit,
    url: audit.url || audit.domain
  }
  showDashboard.value = true
  console.log('Viewing audit:', audit)
}

// Format URL for table display (keeps path, trims protocol)
const formatDisplayUrl = (urlOrDomain) => {
  if (!urlOrDomain) return ''
  try {
    const u = new URL(urlOrDomain.startsWith('http') ? urlOrDomain : `https://${urlOrDomain}`)
    const path = u.pathname && u.pathname !== '/' ? u.pathname : ''
    return `${u.hostname}${path}`
  } catch (_) {
    return urlOrDomain
  }
}

// Function to close dashboard and return to main view
const closeDashboard = () => {
  showDashboard.value = false
  selectedAudit.value = null
}

const duplicateAudit = async (audit) => {
  console.log('Starting recrawl for audit:', audit)
  console.log('Audit ID type:', typeof audit.id, 'Value:', audit.id)
  console.log('Full audit object:', JSON.stringify(audit, null, 2))
  
  // Store current scroll position before any DOM changes
  const scrollPosition = window.scrollY
  
  // Add audit to recrawling set
  recrawlingAudits.value.add(audit.id)
  console.log('Recrawling audits set:', Array.from(recrawlingAudits.value))
  
  // Update the audit status immediately to show loading state
  const auditIndex = audits.value.findIndex(a => a.id === audit.id);
  if (auditIndex !== -1) {
    audits.value[auditIndex] = {
      ...audits.value[auditIndex],
      status: 'pending'
    };
    filterAudits();
  }
  
  const authStore = useAuthStore()

  try {
    // Prepare API request payload from the original audit
    const keywordsString = audit.keywords || audit.keyword || ''
    const payload = {
      url: audit.url,
      keyword: audit.keyword,
      keywords: keywordsString, // Send keywords as string
      country: audit.country || 'US',
      location: audit.location || 'United States',
      flag: audit.flag,
      originalAuditId: audit.id // Pass original audit ID for reference
    }
    
    console.log('Sending payload:', payload)
    console.log('originalAuditId type:', typeof payload.originalAuditId, 'Value:', payload.originalAuditId)

    // Call the API endpoint to recrawl the existing audit
    const response = await axios.post('/api/content/run-page-audit', payload, {
      headers: {
        'Authorization': `Bearer ${authStore.token}`
      }
    })
    
    const auditData = response.data.data

    // Update the existing audit in the list
    const auditIndex = audits.value.findIndex(a => a.id === audit.id);
    
    if (auditIndex !== -1) {
      // Store current scroll position before update
      const currentScroll = window.scrollY
      
      // Update the existing audit with new data
      audits.value[auditIndex] = {
        ...audit,
        ...auditData,
        url: auditData.url || audit.url,
        status: 'pending' // Set to pending while recrawling
      };
      
      // Update filtered audits
      filterAudits()
      
      // Restore scroll position after update
      setTimeout(() => {
        window.scrollTo(0, currentScroll)
      }, 50)
       
      // Poll for status updates every 2 seconds
      const auditId = audit.id;
      const statusChecker = setInterval(async () => {
        try {
          const statusResponse = await axios.get(`/api/content/audit-status/${auditId}`, {
            headers: {
              'Authorization': `Bearer ${authStore.token}`
            }
          });
          
          const updatedAudit = statusResponse.data.data;
          
          // If the status has changed from pending
          if (updatedAudit.status !== 'pending') {
            // Update the audit in our list
            const currentIndex = audits.value.findIndex(a => a.id === auditId);
            if (currentIndex !== -1) {
              // Store current scroll position before update
              const currentScroll = window.scrollY
              
              audits.value[currentIndex] = {
                ...audits.value[currentIndex],
                ...updatedAudit
              };
              filterAudits();
              
              // Restore scroll position after update
              setTimeout(() => {
                window.scrollTo(0, currentScroll)
              }, 50)
              
              // Show completion notification
              if (updatedAudit.status === 'completed') {
                showNotification('Audit recrawl completed successfully', 'success');
              } else if (updatedAudit.status === 'failed') {
                const providerError = updatedAudit.error_message
                showNotification(`Audit recrawl failed${providerError ? `: ${providerError}` : ''}`, 'error');
              } else if (updatedAudit.status === 'completed_with_fallback') {
                showNotification('Audit completed with fallback data', 'info');
              }
              
              // Stop polling
              clearInterval(statusChecker);
            }
          }
        } catch (error) {
          console.error('Error checking audit status:', error);
          clearInterval(statusChecker);
        }
      }, 2000);
    } else {
      showNotification('Could not find audit to update', 'error')
    }
    
    // Update filtered audits
    filterAudits()
    
    
  } catch (error) {
    console.error('Recrawl failed:', error)
    const providerError = error.response?.data?.error
    const message = error.response?.data?.message || 'Recrawl failed'
    const finalText = providerError ? `${message}: ${providerError}` : `${message}: ${error.message || 'Unknown error'}`
    showNotification(finalText, 'error')
    
    // Revert audit status back to its original state on error
    const auditIndex = audits.value.findIndex(a => a.id === audit.id);
    if (auditIndex !== -1) {
      // Store current scroll position before update
      const currentScroll = window.scrollY
      
      // Revert to original audit data (keeping original status)
      audits.value[auditIndex] = {
        ...audit // This restores the original audit data including original status
      };
      
      // Update filtered audits
      filterAudits()
      
      // Restore scroll position after update
      setTimeout(() => {
        window.scrollTo(0, currentScroll)
      }, 50)
    }
  } finally {
    console.log('Finishing recrawl for audit:', audit.id)
    // Remove audit from recrawling set
    recrawlingAudits.value.delete(audit.id)
    console.log('Recrawling audits set after removal:', Array.from(recrawlingAudits.value))
    
    // Restore scroll position after all DOM updates are complete
    await nextTick()
    setTimeout(() => {
      window.scrollTo(0, scrollPosition)
    }, 100)
    
    // Close dropdown after recrawl
    document.querySelectorAll('[id^="dropdown-"]').forEach(el => {
      el.classList.add('hidden')
    })
  }
}

const deleteAudit = async (id) => {
  // Find the audit to get its details for confirmation
  const auditToDelete = audits.value.find(audit => audit.id === id)

  if (!auditToDelete) {
    console.error('Audit not found for deletion')
    return
  }

  // Show confirmation dialog using SweetAlert2
  const result = await window.Swal.fire({
    title: 'Delete Audit',
    text: `Are you sure you want to delete the audit for "${auditToDelete.keyword}"? This action cannot be undone.`,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#ef4444',
    cancelButtonColor: '#6b7280',
    confirmButtonText: 'Yes, delete it',
    cancelButtonText: 'Cancel',
    customClass: {
      popup: 'swal2-custom-popup',
      title: 'swal2-custom-title',
      content: 'swal2-custom-content',
      confirmButton: 'swal2-custom-confirm-button',
      cancelButton: 'swal2-custom-cancel-button'
    }
  })

  if (result.isConfirmed) {
    try {
      const authStore = useAuthStore()
      
      // Call the API to delete the audit
      await axios.delete(`/api/content/delete-audit/${id}`, {
        headers: {
          'Authorization': `Bearer ${authStore.token}`
        }
      })
      
      // Remove from audits array after successful API call
      audits.value = audits.value.filter(audit => audit.id !== id)

      // Update filtered audits
      filterAudits()

      // Close dropdown after deletion
      document.querySelectorAll('[id^="dropdown-"]').forEach(el => {
        el.classList.add('hidden')
      })

      // Show success message
      showNotification('Audit deleted successfully', 'success')
    } catch (error) {
      console.error('Failed to delete audit:', error)
      showNotification(`Failed to delete audit: ${error.response?.data?.message || error.message || 'Unknown error'}`, 'error')
    }
  }
}

// Show failed audit details
const showFailedAuditDetails = (id) => {
  const audit = audits.value.find(a => a.id === id)
  if (audit && audit.status === 'failed') {
    const errorMessage = audit.error_message || 'Unknown error occurred'
    showNotification(`Audit failed: ${errorMessage}`, 'error')
  }
}

// Bulk modal methods
const closeBulkModal = () => {
  showBulkModal.value = false
  selectedFile.value = null
  googleSheetsUrl.value = ''
  bulkErrors.value = {}
  showPreview.value = false
}

const formatFileSize = (bytes) => {
  if (bytes === 0) return '0 Bytes'
  const k = 1024
  const sizes = ['Bytes', 'KB', 'MB', 'GB']
  const i = Math.floor(Math.log(bytes) / Math.log(k))
  return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i]
}

// Helper functions to correct data mapping issues
const getCorrectKeywords = (row) => {
  // Extract all keyword columns from the row data
  const keywordColumns = extractKeywordColumns(row)
  const result = keywordColumns.join(', ')
  return result.trim() === '' ? '-' : result
}

const getCorrectGeolocation = (row) => {
  // Always use the last column as geolocation
  return row.geolocation || 'United States'
}

const extractKeywordColumns = (row) => {
  // Get all available data from the row
  const allData = []
  
  // Add keywords field if it exists and is not empty
  if (row.keywords && row.keywords.trim() !== '') {
    allData.push(row.keywords.trim())
  }
  
  // Check if geolocation field contains keywords (indicating dynamic columns)
  if (row.geolocation && !isLikelyGeolocation(row.geolocation)) {
    // This means the geolocation field actually contains keywords
    // Split by comma and add each keyword
    const keywords = row.geolocation.split(',').map(k => k.trim()).filter(k => k !== '')
    allData.push(...keywords)
  }
  
  // Remove duplicates and filter out geolocation-like terms
  const uniqueKeywords = [...new Set(allData)].filter(keyword => !isLikelyGeolocation(keyword))
  
  return uniqueKeywords
}

const isLikelyGeolocation = (text) => {
  if (!text) return false
  const lowerText = text.toLowerCase()
  
  // Common geolocation patterns
  const geolocationPatterns = [
    'united states', 'usa', 'us', 'canada', 'united kingdom', 'uk', 'australia',
    'germany', 'france', 'spain', 'italy', 'netherlands', 'sweden', 'norway',
    'denmark', 'finland', 'poland', 'brazil', 'mexico', 'india', 'china',
    'japan', 'south korea', 'singapore', 'worldwide', 'global'
  ]
  
  return geolocationPatterns.some(pattern => lowerText.includes(pattern))
}

const canGenerateAudits = computed(() => {
  return processedData.value && processedData.value.processed_data && processedData.value.processed_data.length > 0
})

// Bulk audit methods
const downloadTemplate = async () => {
  try {
    const authStore = useAuthStore()
    const response = await axios.get('/api/content/bulk-audit-template', {
      headers: {
        'Authorization': `Bearer ${authStore.token}`
      },
      responseType: 'blob'
    })
    
    // Create download link
    const url = window.URL.createObjectURL(new Blob([response.data]))
    const link = document.createElement('a')
    link.href = url
    link.setAttribute('download', 'bulk_audit_template.csv')
    document.body.appendChild(link)
    link.click()
    link.remove()
    window.URL.revokeObjectURL(url)
    
    showNotification('Template downloaded successfully', 'success')
  } catch (error) {
    console.error('Failed to download template:', error)
    showNotification('Failed to download template', 'error')
  }
}

const processFile = async (file) => {
  bulkProcessing.value = true
  bulkErrors.value = {}
  showPreview.value = false
  
  try {
    const authStore = useAuthStore()
    const formData = new FormData()
    formData.append('file', file)
    
    const response = await axios.post('/api/content/process-bulk-file', formData, {
      headers: {
        'Authorization': `Bearer ${authStore.token}`,
        'Content-Type': 'multipart/form-data'
      }
    })
    
    processedData.value = response.data.data
    
    // Check for data mapping issues and warn user
    const hasMappingIssues = processedData.value.preview?.some(row => 
      row.geolocation && !isLikelyGeolocation(row.geolocation)
    )
    
    if (hasMappingIssues) {
      showNotification('File processed with data mapping corrections applied. Please check the preview.', 'info')
    } else {
      showNotification(`File processed successfully. ${processedData.value.total_rows} rows found.`, 'success')
    }
    
    showPreview.value = true
    
  } catch (error) {
    console.error('Failed to process file:', error)
    if (error.response?.data?.errors) {
      bulkErrors.value = error.response.data.errors
    } else {
      bulkErrors.value = { file: [error.response?.data?.message || 'Failed to process file'] }
    }
    showNotification('Failed to process file', 'error')
  } finally {
    bulkProcessing.value = false
  }
}

const handleFileSelect = (event) => {
  const files = event.target.files
  if (files.length > 0) {
    selectedFile.value = files[0]
    processFile(files[0])
  }
}

const handleFileDrop = (event) => {
  event.preventDefault()
  dragOver.value = false
  const files = event.dataTransfer.files
  if (files.length > 0) {
    selectedFile.value = files[0]
    processFile(files[0])
  }
}

const handleGoogleSheetsSubmit = async () => {
  if (!googleSheetsUrl.value.trim()) {
    bulkErrors.value = { url: ['Google Sheets URL is required'] }
    return
  }
  
  bulkProcessing.value = true
  bulkErrors.value = {}
  showPreview.value = false
  
  try {
    const authStore = useAuthStore()
    const response = await axios.post('/api/content/process-google-sheets', {
      url: googleSheetsUrl.value
    }, {
      headers: {
        'Authorization': `Bearer ${authStore.token}`
      }
    })
    
    processedData.value = response.data.data
    showPreview.value = true
    showNotification(`Google Sheet processed successfully. ${processedData.value.total_rows} rows found.`, 'success')
    
  } catch (error) {
    console.error('Failed to process Google Sheet:', error)
    if (error.response?.data?.errors) {
      bulkErrors.value = error.response.data.errors
    } else {
      bulkErrors.value = { url: [error.response?.data?.message || 'Failed to process Google Sheet'] }
    }
    showNotification('Failed to process Google Sheet', 'error')
  } finally {
    bulkProcessing.value = false
  }
}

const bulkGenerateAudits = async () => {
  if (!processedData.value || !processedData.value.processed_data) {
    showNotification('No data to process', 'error')
    return
  }
  
  bulkProcessing.value = true
  
  try {
    const authStore = useAuthStore()
    
    // Show processing notification
    showNotification(`Processing ${processedData.value.processed_data.length} audits... This may take a few minutes.`, 'info')
    
    const response = await axios.post('/api/content/generate-bulk-audits', {
      audits: processedData.value.processed_data
    }, {
      headers: {
        'Authorization': `Bearer ${authStore.token}`
      }
    })
    
    const result = response.data.data
    
    // Show detailed results
    if (result.created_count > 0 && result.failed_count === 0) {
      showNotification(`✅ Successfully processed ${result.created_count} audits with scores!`, 'success')
    } else if (result.created_count > 0 && result.failed_count > 0) {
      showNotification(`⚠️ Processed ${result.created_count} audits successfully, ${result.failed_count} failed`, 'info')
    } else if (result.failed_count > 0) {
      showNotification(`❌ Failed to process ${result.failed_count} audits`, 'error')
    }
    
    // Refresh the audits list to show new scores
    await loadAudits()
    
    // Close modal and reset
    closeBulkModal()
    
  } catch (error) {
    console.error('Failed to generate bulk audits:', error)
    if (error.response?.data?.errors) {
      bulkErrors.value = error.response.data.errors
    } else {
      showNotification(error.response?.data?.message || 'Failed to generate bulk audits', 'error')
    }
  } finally {
    bulkProcessing.value = false
  }
}

const loadAudits = async () => {
  const authStore = useAuthStore()
  try {
    const res = await axios.get('/api/content/onpage-audits', {
      headers: {
        'Authorization': `Bearer ${authStore.token}`
      }
    })
    audits.value = res.data.data
    filteredAudits.value = audits.value
  } catch (err) {
    console.error('Failed to load audits:', err)
  }
}

// Click outside to close dropdowns
const handleClickOutside = (event) => {
  if (!event.target.closest('.relative')) {
    // Close all dropdowns
    document.querySelectorAll('[id^="dropdown-"]').forEach(el => {
      el.classList.add('hidden')
    })
  }
}

// Initialize validation state
const initializeValidation = () => {
  keywordError.value = ''
  urlError.value = ''
  selectedKeywords.value = []
}

onMounted(async () => {
  initializeValidation()
  await loadAudits()
  console.log('Loaded audits data:', audits.value)
  console.log('Sample audit ID type:', typeof audits.value[0]?.id, 'Value:', audits.value[0]?.id)

  document.addEventListener('click', handleClickOutside)
})

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside)
})
</script>

<style scoped>
/* Country Selector Dark Theme Overrides */
:deep(.country-selector .selector-display) {
  background: #1f2937;
  border-color: #374151;
  color: #ffffff;
}

:deep(.country-selector .selector-display:hover) {
  background: #111827;
  border-color: #4b5563;
}

:deep(.country-selector .dropdown) {
  background: #1f2937;
  border-color: #374151;
}

:deep(.country-selector .search-input) {
  background: #111827;
  border-color: #374151;
  color: #ffffff;
}

:deep(.country-selector .search-input::placeholder) {
  color: #9ca3af;
}

:deep(.country-selector .country-option) {
  color: #e5e7eb;
}

:deep(.country-selector .country-option:hover) {
  background-color: #4b5563;
  color: #ffffff;
}

:deep(.country-selector .country-option.preferred) {
  background-color: #374151;
  border-color: #4b5563;
}

:deep(.country-selector .country-option .dial-code) {
  color: #9ca3af;
}

:deep(.country-selector .country-option:hover .dial-code) {
  color: #d1d5db;
}

/* Responsive Country Selector */
.country-selector-responsive {
  width: 100% !important;
}

/* Custom styles for better visual appeal */
.ant-progress-circle {
  transition: all 0.3s ease;
}

/* Dropdown animations */
.relative > div {
  animation: fadeIn 0.2s ease-out;
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }

  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Focus styles */
.focus\:ring-2:focus {
  box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.5);
}

.focus\:ring-green-500:focus {
  box-shadow: 0 0 0 2px rgba(34, 197, 94, 0.5);
}

/* Pagination styles */
.paginationContainer_tVixD {
  background: #131327;
  border-top: 1px solid #2E2F40;
}

.ant-pagination-item-link {
  color: #A3A4A4;
}

.ant-pagination-item-link:hover {
  color: #FFFFFF;
}

/* Table row transition */
tbody tr {
  transition: background-color 0.15s ease;
}

/* Text truncation utilities */
.line-clamp-1 {
  overflow: hidden;
  display: -webkit-box;
  -webkit-box-orient: vertical;
  -webkit-line-clamp: 1;
  line-clamp: 1;
}

/* Responsive table adjustments */
@media (max-width: 768px) {
  .overflow-x-auto {
    -webkit-overflow-scrolling: touch;
  }
}

/* Ensure modal is properly sized on smaller screens */
@media (max-width: 640px) {
  .fixed.inset-0 > div {
    margin: 1rem;
    max-width: calc(100vw - 2rem);
  }
}
</style>
