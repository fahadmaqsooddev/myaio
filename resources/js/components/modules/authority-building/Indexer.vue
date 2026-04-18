<template>
  <div class="flex-grow transition-all duration-200 overflow-hidden">
    <!-- Header Container -->
    <div class="header-container px-4 py-4 max-w-3xl min-h-[350px]">
      <div class="header-content">
        <div class="flex items-center mb-2">
          <h1 class="text-2xl font-bold text-white">URL Indexer</h1>
        </div>
        <p class="text-gray-300 text-base leading-relaxed mb-4">
          Submit your URLs and get them indexed quickly—no more waiting for
          search engines to find your pages. Whether it's a new blog, landing
          page, or site update, our powerful tool ensures faster crawling and
          improved rankings. Maximize your SEO impact with instant, hassle-free
          indexing.
        </p>
        <button @click="openIndexModal"
          class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium flex items-center gap-2 transition-colors">
          Index URLs
          <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 448 512">
            <path
              d="M440.6 273.4c4.7-4.5 7.4-10.8 7.4-17.4s-2.7-12.8-7.4-17.4l-176-168c-9.6-9.2-24.8-8.8-33.9 .8s-8.8 24.8 .8 33.9L364.1 232 24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l340.1 0L231.4 406.6c-9.6 9.2-9.9 24.3-.8 33.9s24.3 9.9 33.9 .8l176-168z" />
          </svg>
        </button>
        <p class="text-white text-base font-medium mt-3">
          Analyze Batches: {{ batches.length }}
        </p>
      </div>
    </div>

    <div class="bg-gray-400">
      <!-- Table Container -->
      <div class="table-container rounded-lg overflow-hidden py-4 px-8">
        <!-- Filters Section -->
        <div class="px-2 py-2 mx-auto bg-gray-100">
          <div class="flex justify-between items-center gap-3 flex-wrap">
            <div class="flex items-center gap-4">
              <!-- Status Filter -->
              <div class="relative">
                <button @click="toggleDropdown('status')"
                  class="flex items-center gap-2 bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                  <span>Status</span>
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 320 512">
                    <path
                      d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z" />
                  </svg>
                </button>
                <div v-if="dropdowns.status"
                  class="absolute top-full left-0 mt-2 bg-gray-800 rounded-lg shadow-lg py-2 min-w-[150px] z-10">
                  <button v-for="status in statusOptions" :key="status" @click="selectFilter('status', status)"
                    class="block w-full text-left px-4 py-2 text-white hover:bg-gray-700">
                    {{ status }}
                  </button>
                </div>
              </div>

              <!-- Batch Filter -->
              <div class="relative">
                <button @click="toggleDropdown('batch')"
                  class="flex items-center gap-2 bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                  <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 512 512">
                    <path
                      d="M384 208A176 176 0 1 0 32 208a176 176 0 1 0 352 0zM343.3 366C307 397.2 259.7 416 208 416C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208c0 51.7-18.8 99-50 135.3L507.3 484.7c6.2 6.2 6.2 16.4 0 22.6s-16.4 6.2-22.6 0L343.3 366z" />
                  </svg>
                  <span>Batch</span>
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 320 512">
                    <path
                      d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z" />
                  </svg>
                </button>
                <div v-if="dropdowns.batch"
                  class="absolute top-full left-0 mt-2 bg-gray-800 rounded-lg shadow-lg py-2 min-w-[150px] z-10">
                  <button v-for="batch in batchOptions" :key="batch" @click="selectFilter('batch', batch)"
                    class="block w-full text-left px-4 py-2 text-white hover:bg-gray-700">
                    {{ batch }}
                  </button>
                </div>
              </div>

              <!-- Indexed Links Filter -->
              <div class="relative">
                <button @click="toggleDropdown('indexed')"
                  class="flex items-center gap-2 bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                  <span>Indexed links</span>
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 320 512">
                    <path
                      d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z" />
                  </svg>
                </button>
              </div>

              <!-- Submitted Links Filter -->
              <div class="relative">
                <button @click="toggleDropdown('submitted')"
                  class="flex items-center gap-2 bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                  <span>Submitted links</span>
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 320 512">
                    <path
                      d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z" />
                  </svg>
                </button>
              </div>
            </div>

            <!-- Date Filter -->
            <div class="relative">
              <button @click="toggleDropdown('date')"
                class="flex items-center gap-2 bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 448 512">
                  <path
                    d="M152 24c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 40L64 64C28.7 64 0 92.7 0 128l0 16 0 48L0 448c0 35.3 28.7 64 64 64l320 0c35.3 0 64-28.7 64-64l0-256 0-48 0-16c0-35.3-28.7-64-64-64l-40 0 0-40c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 40L152 64l0-40zM48 192l352 0 0 256c0 8.8-7.2 16-16 16L64 464c-8.8 0-16-7.2-16-16l0-256z" />
                </svg>
                <span>{{ selectedDateRange }}</span>
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 320 512">
                  <path
                    d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z" />
                </svg>
              </button>
              <div v-if="dropdowns.date"
                class="absolute top-full right-0 mt-2 bg-gray-800 rounded-lg shadow-lg py-2 min-w-[150px] z-10">
                <button v-for="range in dateRanges" :key="range" @click="selectFilter('date', range)"
                  class="block w-full text-left px-4 py-2 text-white hover:bg-gray-700">
                  {{ range }}
                </button>
              </div>
            </div>
          </div>
        </div>

        <div v-if="filteredBatches.length === 0" class="no-data-container">
          <div class="flex flex-col items-center justify-center py-16 px-4 bg-white">
            <div class="text-gray-400 mb-4">
              <svg class="w-16 h-16 mx-auto" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                  d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zm0 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V8zm0 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1v-2z"
                  clip-rule="evenodd" />
              </svg>
            </div>
            <h3 class="text-gray-800 text-lg font-medium mb-2">
              No Data Available
            </h3>
            <p class="text-gray-600 text-center">
              No URL batches found. Click "Index URLs" to submit your first
              batch.
            </p>
            <button @click="openIndexModal"
              class="mt-4 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
              Index URLs
            </button>
          </div>
        </div>

        <div v-else class="overflow-x-auto">
          <table class="w-full min-w-[800px] bg-white">
            <thead class="bg-gray-50">
              <tr>
                <th class="text-left px-4 py-3 text-sm font-medium text-gray-900 w-32">
                  <button @click="sortBy('status')" class="flex items-center gap-2 hover:text-gray-700">
                    STATUS
                    <div class="flex flex-col">
                      <svg class="w-3 h-3" :class="getSortClass('status', 'asc')" fill="currentColor"
                        viewBox="0 0 1024 1024">
                        <path
                          d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z" />
                      </svg>
                      <svg class="w-3 h-3" :class="getSortClass('status', 'desc')" fill="currentColor"
                        viewBox="0 0 1024 1024">
                        <path
                          d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z" />
                      </svg>
                    </div>
                  </button>
                </th>
                <th class="text-left px-4 py-3 text-sm font-medium text-gray-900">
                  <button @click="sortBy('batch')" class="flex items-center gap-2 hover:text-gray-700">
                    BATCH
                    <div class="flex flex-col">
                      <svg class="w-3 h-3" :class="getSortClass('batch', 'asc')" fill="currentColor"
                        viewBox="0 0 1024 1024">
                        <path
                          d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z" />
                      </svg>
                      <svg class="w-3 h-3" :class="getSortClass('batch', 'desc')" fill="currentColor"
                        viewBox="0 0 1024 1024">
                        <path
                          d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z" />
                      </svg>
                    </div>
                  </button>
                </th>
                <th class="text-right px-4 py-3 text-sm font-medium text-gray-900 w-24">
                  <button @click="sortBy('indexedLinks')" class="flex items-center gap-2 hover:text-gray-700 ml-auto">
                    <span>INDEXED<br />LINKS</span>
                    <div class="flex flex-col">
                      <svg class="w-3 h-3" :class="getSortClass('indexedLinks', 'asc')" fill="currentColor"
                        viewBox="0 0 1024 1024">
                        <path
                          d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z" />
                      </svg>
                      <svg class="w-3 h-3" :class="getSortClass('indexedLinks', 'desc')" fill="currentColor"
                        viewBox="0 0 1024 1024">
                        <path
                          d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z" />
                      </svg>
                    </div>
                  </button>
                </th>
                <th class="text-right px-4 py-3 text-sm font-medium text-gray-900 w-32">
                  <button @click="sortBy('submittedLinks')" class="flex items-center gap-2 hover:text-gray-700 ml-auto">
                    <span>SUBMITTED<br />LINKS</span>
                    <div class="flex flex-col">
                      <svg class="w-3 h-3" :class="getSortClass('submittedLinks', 'asc')" fill="currentColor"
                        viewBox="0 0 1024 1024">
                        <path
                          d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z" />
                      </svg>
                      <svg class="w-3 h-3" :class="getSortClass('submittedLinks', 'desc')" fill="currentColor"
                        viewBox="0 0 1024 1024">
                        <path
                          d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z" />
                      </svg>
                    </div>
                  </button>
                </th>
                <th class="text-right px-4 py-3 text-sm font-medium text-gray-900 w-40">
                  <button @click="sortBy('submittedOn')" class="flex items-center gap-2 hover:text-gray-700 ml-auto">
                    SUBMITTED ON
                    <div class="flex flex-col">
                      <svg class="w-3 h-3" :class="getSortClass('submittedOn', 'asc')" fill="currentColor"
                        viewBox="0 0 1024 1024">
                        <path
                          d="M858.9 689L530.5 308.2c-9.4-10.9-27.5-10.9-37 0L165.1 689c-12.2 14.2-1.2 35 18.5 35h656.8c19.7 0 30.7-20.8 18.5-35z" />
                      </svg>
                      <svg class="w-3 h-3" :class="getSortClass('submittedOn', 'desc')" fill="currentColor"
                        viewBox="0 0 1024 1024">
                        <path
                          d="M840.4 300H183.6c-19.7 0-30.7 20.8-18.5 35l328.4 380.8c9.4 10.9 27.5 10.9 37 0L858.9 335c12.2-14.2 1.2-35-18.5-35z" />
                      </svg>
                    </div>
                  </button>
                </th>
                <th class="text-left px-4 py-3 text-sm font-medium text-gray-900 w-56">
                  ACTIONS
                </th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="batch in paginatedBatches" :key="batch.id" class="hover:bg-gray-50 transition-colors">
                <td class="p-4">
                  <div class="flex items-center gap-2 px-3 py-1 rounded-full text-sm font-medium"
                    :class="getStatusStyle(batch.status)">
                    <svg v-if="batch.status === 'Submitted'" class="w-4 h-4" fill="currentColor" viewBox="0 0 448 512">
                      <path
                        d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z" />
                    </svg>
                    <svg v-else-if="batch.status === 'Processing'" class="w-4 h-4 animate-spin" fill="currentColor"
                      viewBox="0 0 512 512">
                      <path
                        d="M304 48a48 48 0 1 0 -96 0 48 48 0 1 0 96 0zm0 416a48 48 0 1 0 -96 0 48 48 0 1 0 96 0zM48 304a48 48 0 1 0 0-96 48 48 0 1 0 0 96zm464-48a48 48 0 1 0 -96 0 48 48 0 1 0 96 0zM142.9 437A48 48 0 1 0 75 369.1 48 48 0 1 0 142.9 437zm0-294.2A48 48 0 1 0 75 75a48 48 0 1 0 67.9 67.9zM369.1 437A48 48 0 1 0 437 369.1 48 48 0 1 0 369.1 437z" />
                    </svg>
                    <span>{{ batch.status }}</span>
                  </div>
                </td>
                <td class="p-4">
                  <div class="max-w-xs truncate text-gray-900">
                    {{ batch.batch }}
                  </div>
                </td>
                <td class="p-4 text-right">
                  <div class="text-gray-900">
                    {{ batch.indexedLinks }}
                    <span class="text-gray-500">({{ batch.indexedPercentage }}%)</span>
                  </div>
                </td>
                <td class="p-4 text-right">
                  <div class="text-gray-900">{{ batch.submittedLinks }}</div>
                </td>
                <td class="p-4 text-right">
                  <div class="text-gray-900">{{ batch.submittedOn }}</div>
                </td>
                <td class="p-4">
                  <div class="flex items-center gap-2">
                    <button @click="viewBatch(batch)"
                      class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                      View
                    </button>
                    <button @click="downloadReport(batch)" :disabled="batch.indexedLinks === 0"
                      class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-colors text-nowrap"
                      :class="batch.indexedLinks === 0
                        ? 'bg-gray-300 text-gray-500 cursor-not-allowed'
                        : 'bg-gray-600 hover:bg-gray-700 text-white'
                        ">
                      <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 384 512">
                        <path
                          d="M48 448L48 64c0-8.8 7.2-16 16-16l160 0 0 80c0 17.7 14.3 32 32 32l80 0 0 288c0 8.8-7.2 16-16 16L64 464c-8.8 0-16-7.2-16-16zM64 0C28.7 0 0 28.7 0 64L0 448c0 35.3 28.7 64 64 64l256 0c35.3 0 64-28.7 64-64l0-293.5c0-17-6.7-33.3-18.7-45.3L274.7 18.7C262.7 6.7 246.5 0 229.5 0L64 0zM216 232c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 102.1-31-31c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l72 72c9.4 9.4 24.6 9.4 33.9 0l72-72c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-31 31L216 232z" />
                      </svg>
                      Get report
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="filteredBatches.length > itemsPerPage"
          class="flex items-center justify-between p-4 bg-white border-t border-gray-200">
          <div class="text-gray-600 text-sm">
            Showing {{ (currentPage - 1) * itemsPerPage + 1 }} to
            {{
              Math.min(currentPage * itemsPerPage, filteredBatches.length)
            }}
            of {{ filteredBatches.length }} entries
          </div>
          <div class="flex items-center gap-2">
            <button @click="currentPage--" :disabled="currentPage === 1"
              class="px-3 py-1 rounded bg-gray-200 text-gray-700 disabled:bg-gray-100 disabled:text-gray-400 hover:bg-gray-300 transition-colors">
              Previous
            </button>
            <span class="px-3 py-1 text-gray-700">{{ currentPage }} / {{ totalPages }}</span>
            <button @click="currentPage++" :disabled="currentPage === totalPages"
              class="px-3 py-1 rounded bg-gray-200 text-gray-700 disabled:bg-gray-100 disabled:text-gray-400 hover:bg-gray-300 transition-colors">
              Next
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal -->
  <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-auto">
      <!-- Modal Header -->
      <div class="flex items-center justify-between p-6 border-b border-gray-200">
        <div>
          <div class="flex items-center gap-2 mb-2">
            <span class="text-black text-sm">Consumed Quota:</span>
            <div class="w-4 h-4 rounded-full border-2 border-gray-300 relative">
              <div class="absolute inset-0 rounded-full bg-green-500" style="width: 0%; height: 100%"></div>
            </div>
            <span class="text-black text-sm">0 of 10</span>
          </div>
          <h2 class="text-xl font-semibold text-black">
            Submit URLs for Indexation
          </h2>
          <p class="text-gray-600 text-sm mt-1">
            Provide your website, business location, and a brief description.
            This helps the AI tailor campaigns that reflect your brand and
            audience.
          </p>
        </div>
        <button @click="closeModal" class="text-white bg-gray-800 hover:bg-gray-700 rounded-full p-2 transition-colors">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 384 512">
            <path
              d="M345 137c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-119 119L73 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l119 119L39 375c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l119-119L311 409c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-119-119L345 137z" />
          </svg>
        </button>
      </div>

      <!-- Modal Body -->
      <form @submit.prevent="submitForm" class="p-6">
        <!-- Batch Name Field -->
        <div class="mb-6">
          <label for="batchName" class="block text-sm font-medium text-black mb-2">
            Batch name <span class="text-red-500">*</span>
          </label>
          <input id="batchName" v-model="batchName" type="text" placeholder="Enter batch name" required
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" />
        </div>

        <!-- URLs Field -->
        <div class="mb-6">
          <label for="urls" class="block text-sm font-medium text-black mb-2">
            URLs (one per line) <span class="text-red-500">*</span>
          </label>
          <div class="relative bg-white border border-gray-300 rounded-lg">
            <div class="flex">
              <!-- Line Numbers -->
              <div class="bg-gray-50 px-3 py-2 border-r border-gray-300 select-none">
                <div class="text-gray-500 text-sm font-mono leading-6">1</div>
              </div>
              <!-- Textarea -->
              <textarea id="urls" v-model="urls" rows="10" required placeholder=""
                class="flex-1 px-3 py-2 resize-none focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono text-sm leading-6"
                style="min-height: 240px"></textarea>
            </div>
          </div>
        </div>

        <!-- Modal Footer -->
        <div class="flex items-center justify-end gap-3">
          <button type="button" @click="closeModal"
            class="px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
            Cancel
          </button>
          <button type="submit" :disabled="!batchName || !urls"
            class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium transition-colors disabled:bg-gray-300 disabled:cursor-not-allowed flex items-center gap-2">
            Submit
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 448 512">
              <path
                d="M440.6 273.4c4.7-4.5 7.4-10.8 7.4-17.4s-2.7-12.8-7.4-17.4l-176-168c-9.6-9.2-24.8-8.8-33.9 .8s-8.8 24.8 .8 33.9L364.1 232 24 232c-13.3 0-24 10.7-24 24s10.7 24 24 24l340.1 0L231.4 406.6c-9.6 9.2-9.9 24.3-.8 33.9s24.3 9.9 33.9 .8l176-168z" />
            </svg>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Batch Detail View - Fixed positioning to respect sidebar/header -->
  <div v-if="showBatchDetail && selectedBatch" class="fixed bg-white z-50 overflow-auto"
    style="top: 80px; left: 80px; right: 0; bottom: 0">
    <!-- Header -->
    <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
      <div class="flex items-center justify-between mb-4">
        <button @click="closeBatchDetail" class="flex items-center text-gray-600 hover:text-gray-800 transition-colors">
          <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 448 512">
            <path
              d="M7.4 273.4C2.7 268.8 0 262.6 0 256s2.7-12.8 7.4-17.4l176-168c9.6-9.2 24.8-8.8 33.9 .8s8.8 24.8-.8 33.9L83.9 232 424 232c13.3 0 24 10.7 24 24s-10.7 24-24 24L83.9 280 216.6 406.6c9.6 9.2 9.9 24.3 .8 33.9s-24.3 9.9-33.9 .8l-176-168z" />
          </svg>
          Go Back
        </button>
        <div class="flex items-center gap-4">
          <h1 class="text-xl font-semibold text-gray-900">
            {{ selectedBatch.batch }}
          </h1>
          <button :disabled="selectedBatch.indexedLinks === 0"
            class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-colors" :class="selectedBatch.indexedLinks === 0
              ? 'bg-gray-300 text-gray-500 cursor-not-allowed'
              : 'bg-gray-600 hover:bg-gray-700 text-white'
              ">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 384 512">
              <path
                d="M48 448L48 64c0-8.8 7.2-16 16-16l160 0 0 80c0 17.7 14.3 32 32 32l80 0 0 288c0 8.8-7.2 16-16 16L64 464c-8.8 0-16-7.2-16-16zM64 0C28.7 0 0 28.7 0 64L0 448c0 35.3 28.7 64 64 64l256 0c35.3 0 64-28.7 64-64l0-293.5c0-17-6.7-33.3-18.7-45.3L274.7 18.7C262.7 6.7 246.5 0 229.5 0L64 0zM216 232c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 102.1-31-31c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l72 72c9.4 9.4 24.6 9.4 33.9 0l72-72c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-31 31L216 232z" />
            </svg>
            Download Report
          </button>
        </div>
      </div>

      <!-- Stats Grid -->
      <div class="grid grid-cols-5 gap-6">
        <div class="text-center">
          <div class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">
            SUBMITTED ON
          </div>
          <div class="text-sm font-semibold text-gray-900">
            {{ selectedBatch.submittedOn }}
          </div>
        </div>
        <div class="text-center">
          <div class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">
            STATUS
          </div>
          <div class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-medium"
            :class="getStatusStyle(selectedBatch.status)">
            {{ selectedBatch.status }}
          </div>
        </div>
        <div class="text-center">
          <div class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">
            TOTAL LINKS
          </div>
          <div class="text-sm font-semibold text-gray-900">
            {{ selectedBatch.submittedLinks }}
          </div>
        </div>
        <div class="text-center">
          <div class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">
            INDEXED
          </div>
          <div class="text-sm font-semibold text-gray-900">
            {{ selectedBatch.indexedLinks }}
          </div>
        </div>
        <div class="text-center">
          <div class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">
            NOT INDEXED
          </div>
          <div class="text-sm font-semibold text-gray-900">
            {{ selectedBatch.submittedLinks - selectedBatch.indexedLinks }}
          </div>
        </div>
      </div>

      <!-- Info Banner -->
      <div class="mt-4 flex items-center gap-2 text-sm text-blue-600 bg-blue-50 px-3 py-2 rounded-lg">
        <svg class="w-4 h-4 text-blue-500" fill="currentColor" viewBox="0 0 512 512">
          <path
            d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336l24 0 0-64-24 0c-13.3 0-24-10.7-24-24s10.7-24 24-24l48 0c13.3 0 24 10.7 24 24l0 88 8 0c13.3 0 24 10.7 24 24s-10.7 24-24 24l-80 0c-13.3 0-24-10.7-24-24s10.7-24 24-24zm40-208a32 32 0 1 1 0 64 32 32 0 1 1 0-64z" />
        </svg>
        <span>The first indexing status will appear after 96 hours of the
          request</span>
      </div>
    </div>

    <!-- Content -->
    <div class="p-6">
      <!-- Chart Placeholder -->
      <div class="bg-gray-50 rounded-lg h-60 mb-6 flex items-center justify-center text-gray-500">
        <div class="text-center">
          <svg class="w-12 h-12 mx-auto mb-2 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
            <path d="M3 13h2v8H3v-8zm4-8h2v16H7V5zm4 4h2v12h-2V9zm4-2h2v14h-2V7zm4-4h2v18h-2V3z" />
          </svg>
          <p>Indexing Progress Chart</p>
        </div>
      </div>

      <!-- Filters and Search -->
      <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-4">
          <div class="relative">
            <select v-model="urlStatusFilter"
              class="appearance-none bg-white border border-gray-300 rounded-lg px-4 py-2 pr-8 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
              <option v-for="status in urlStatusOptions" :key="status" :value="status">
                {{ status }}
              </option>
            </select>
            <svg class="w-4 h-4 absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400" fill="currentColor"
              viewBox="0 0 320 512">
              <path
                d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z" />
            </svg>
          </div>
          <div class="relative">
            <svg class="w-4 h-4 absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400" fill="currentColor"
              viewBox="0 0 512 512">
              <path
                d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z" />
            </svg>
            <input v-model="urlSearchTerm" type="text" placeholder="URL"
              class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" />
          </div>
        </div>
      </div>

      <!-- URLs Table -->
      <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
        <table class="w-full">
          <thead class="bg-gray-50">
            <tr>
              <th class="text-left px-4 py-3 text-sm font-medium text-gray-900 w-32">
                STATUS
              </th>
              <th class="text-left px-4 py-3 text-sm font-medium text-gray-900">
                URL
              </th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr v-for="url in filteredUrls" :key="url.id" class="hover:bg-gray-50">
              <td class="px-4 py-3">
                <div class="flex items-center gap-2 px-3 py-1 rounded-full text-xs font-medium w-fit" :class="url.status === 'Indexed'
                  ? 'bg-green-100 text-green-800'
                  : 'bg-gray-100 text-gray-800'
                  ">
                  <svg v-if="url.status === 'Indexed'" class="w-3 h-3" fill="currentColor" viewBox="0 0 448 512">
                    <path
                      d="M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z" />
                  </svg>
                  {{ url.status }}
                </div>
              </td>
              <td class="px-4 py-3">
                <div class="max-w-md truncate text-sm text-gray-900">
                  {{ url.url }}
                </div>
              </td>
            </tr>
            <tr v-if="filteredUrls.length === 0">
              <td colspan="2" class="px-4 py-8 text-center text-gray-500">
                No URLs found
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: "URLIndexer",
  data() {
    return {
      batches: [],
      dropdowns: {
        status: false,
        batch: false,
        indexed: false,
        submitted: false,
        date: false,
      },
      filters: {
        status: "",
        batch: "",
        date: "",
      },
      sortField: "",
      sortDirection: "asc",
      currentPage: 1,
      itemsPerPage: 10,
      selectedDateRange: "Last 1 month",
      statusOptions: ["All", "Submitted", "Processing", "Completed", "Failed"],
      dateRanges: [
        "Last 1 month",
        "Last 3 months",
        "Last 6 months",
        "Last year",
      ],
      showModal: false,
      batchName: "",
      urls: "",
      showBatchDetail: false,
      selectedBatch: null,
      urlSearchTerm: "",
      urlStatusFilter: "All",
    };
  },
  computed: {
    batchOptions() {
      return ["All", ...new Set(this.batches.map((b) => b.batch))];
    },
    filteredBatches() {
      let filtered = [...this.batches];

      if (this.filters.status && this.filters.status !== "All") {
        filtered = filtered.filter(
          (batch) => batch.status === this.filters.status
        );
      }

      if (this.filters.batch && this.filters.batch !== "All") {
        filtered = filtered.filter(
          (batch) => batch.batch === this.filters.batch
        );
      }

      if (this.sortField) {
        filtered.sort((a, b) => {
          let aVal = a[this.sortField];
          let bVal = b[this.sortField];

          if (this.sortDirection === "asc") {
            return aVal > bVal ? 1 : -1;
          } else {
            return aVal < bVal ? 1 : -1;
          }
        });
      }

      return filtered;
    },
    paginatedBatches() {
      const start = (this.currentPage - 1) * this.itemsPerPage;
      const end = start + this.itemsPerPage;
      return this.filteredBatches.slice(start, end);
    },
    totalPages() {
      return Math.ceil(this.filteredBatches.length / this.itemsPerPage);
    },
    filteredUrls() {
      if (!this.selectedBatch) return [];

      let filtered = [...this.selectedBatch.urls];

      // Filter by status
      if (this.urlStatusFilter && this.urlStatusFilter !== "All") {
        filtered = filtered.filter(
          (url) => url.status === this.urlStatusFilter
        );
      }

      // Filter by search term
      if (this.urlSearchTerm) {
        filtered = filtered.filter((url) =>
          url.url.toLowerCase().includes(this.urlSearchTerm.toLowerCase())
        );
      }

      return filtered;
    },
    urlStatusOptions() {
      if (!this.selectedBatch) return ["All"];
      const statuses = [
        ...new Set(this.selectedBatch.urls.map((url) => url.status)),
      ];
      return ["All", ...statuses];
    },
  },
  methods: {
    async loadIndexerData() {
      try {
        const resp = await axios.get("/api/authority-building/indexer");
        this.batches = resp.data.data.batches;
      } catch (err) {
        console.error("Failed to load URL indexer data:", err);
      }
    },

    toggleDropdown(dropdown) {
      // Close all dropdowns
      Object.keys(this.dropdowns).forEach((key) => {
        this.dropdowns[key] = false;
      });
      // Open the clicked dropdown
      this.dropdowns[dropdown] = true;
    },
    selectFilter(type, value) {
      if (type === "date") {
        this.selectedDateRange = value;
      } else {
        this.filters[type] = value;
      }
      this.dropdowns[type] = false;
      this.currentPage = 1;
    },
    sortBy(field) {
      if (this.sortField === field) {
        this.sortDirection = this.sortDirection === "asc" ? "desc" : "asc";
      } else {
        this.sortField = field;
        this.sortDirection = "asc";
      }
    },
    getSortClass(field, direction) {
      if (this.sortField === field && this.sortDirection === direction) {
        return "text-blue-600";
      }
      return "text-gray-400";
    },
    getStatusStyle(status) {
      switch (status) {
        case "Submitted":
          return "bg-green-100 text-green-800";
        case "Processing":
          return "bg-yellow-100 text-yellow-800";
        case "Completed":
          return "bg-blue-100 text-blue-800";
        case "Failed":
          return "bg-red-100 text-red-800";
        default:
          return "bg-gray-100 text-gray-800";
      }
    },
    openIndexModal() {
      this.showModal = true;
    },
    closeModal() {
      this.showModal = false;
    },
    submitForm() {
      if (!this.batchName || !this.urls) {
        return;
      }

      // Count URLs by splitting on newlines and filtering out empty lines
      const urlCount = this.urls.split("\n").filter((url) => url.trim()).length;

      // Create new batch object
      const newBatch = {
        id: this.batches.length + 1,
        status: "Submitted",
        batch: this.batchName,
        indexedLinks: 0,
        submittedLinks: urlCount,
        submittedOn: new Date().toLocaleDateString("en-US", {
          year: "numeric",
          month: "short",
          day: "2-digit",
        }),
        indexedPercentage: 0,
      };

      // Add to batches array
      this.batches.push(newBatch);

      // Reset form and close modal
      this.batchName = "";
      this.urls = "";
      this.closeModal();
    },
    viewBatch(batch) {
      this.selectedBatch = batch;      
      this.showBatchDetail = true;
      document.body.style.overflow = "hidden";
    },

    // generateUrlsForBatch(batch) {
    //   // Generate sample URLs based on batch data
    //   const urls = [];
    //   for (let i = 0; i < batch.submittedLinks; i++) {
    //     urls.push({
    //       id: i + 1,
    //       url: `https://example.com/${batch.batch}/page-${i + 1}`,
    //       status: i < batch.indexedLinks ? "Indexed" : "Submitted",
    //     });
    //   }
    //   return urls;
    // },
    closeBatchDetail() {
      this.showBatchDetail = false;
      this.selectedBatch = null;
      this.urlSearchTerm = "";
      this.urlStatusFilter = "All";
      // Restore background scrolling
      document.body.style.overflow = "auto";
    },
    downloadReport(batch) {
      if (batch.indexedLinks > 0) {
        alert(`Downloading report for batch: ${batch.batch}`);
      }
    },
  },
  mounted() {
    this.loadIndexerData();

    // Close dropdowns when clicking outside
    document.addEventListener("click", (e) => {
      if (!e.target.closest(".relative")) {
        Object.keys(this.dropdowns).forEach((key) => {
          this.dropdowns[key] = false;
        });
      }
    });
  },
};
</script>

<style scoped>
@media (max-width: 768px) {
  .filters-wrapper .flex {
    flex-direction: column;
    align-items: stretch;
  }

  .filters-wrapper .flex>div {
    width: 100%;
  }

  .table-container {
    overflow-x: auto;
  }
}
</style>
