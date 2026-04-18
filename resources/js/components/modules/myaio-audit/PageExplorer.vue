<template>
  <div
    class="flex-1 transition-all duration-200 overflow-hidden max-w-[85%] mx-auto mt-5"
  >
    <!-- Header -->
    <div class="text-white rounded-lg shadow-lg mb-4">
      <!-- Row Wrapper -->
      <div class="flex items-center justify-between flex-wrap gap-4">
        <!-- Left: Title / Crawled Count -->
        <div class="flex items-center gap-2">
          <!-- Show segment editor header when active -->
          <div v-if="showSegmentEditor" class="flex items-center gap-3">
            <button
              @click="closeSegmentEditor"
              class="text-white hover:text-gray-200"
            >
              <svg
                class="w-6 h-6"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M15 19l-7-7 7-7"
                />
              </svg>
            </button>
            <div class="text-xl font-semibold">Exit segment editor</div>
            <div class="text-sm opacity-90">
              Crawled {{ crawledCount }} out of {{ totalCount }}
            </div>
          </div>

          <!-- Show normal header when not active -->
          <div v-else class="flex items-center gap-2">
            <div class="text-xl font-semibold">Page Explorer</div>
            <div class="text-sm opacity-90">
              Crawled {{ crawledCount }} out of {{ totalCount }}
            </div>
          </div>
        </div>

        <!-- Right: Buttons Row -->
        <div class="flex gap-3 flex-wrap">
          <button
            v-if="!showSegmentEditor"
            @click="handleCreateSegment"
            class="flex items-center gap-2 px-4 py-2 bg-[#131327] hover:bg-white/10 text-[#FFFFFF] rounded-lg transition-all duration-200 hover:shadow-lg"
          >
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 512 512">
              <path
                d="M64 144a48 48 0 1 0 0-96 48 48 0 1 0 0 96zM192 64c-17.7 0-32 14.3-32 32s14.3 32 32 32l288 0c17.7 0 32-14.3 32-32s-14.3-32-32-32L192 64zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32l288 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-288 0zm0 160c-17.7 0-32 14.3-32 32s14.3 32 32 32l288 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-288 0zM64 464a48 48 0 1 0 0-96 48 48 0 1 0 0 96zm48-208a48 48 0 1 0 -96 0 48 48 0 1 0 96 0z"
              />
            </svg>
            <span>Create Segment</span>
          </button>

          <!-- <button
            v-if="!showSegmentEditor"
            @click="toggleButtonSelection('shareAudit')"
            :class="[
              'flex items-center gap-2 px-4 py-2 rounded-lg border transition-all duration-200 hover:shadow-lg',
              isButtonSelected('shareAudit')
                ? 'bg-green-500/20 border-green-500/50 text-white'
                : 'bg-white/10 hover:bg-white/20 text-white border-white/20',
            ]"
          >
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 640 512">
              <path
                d="M579.8 267.7c56.5-56.5 56.5-148 0-204.5c-50-50-128.8-56.5-186.3-15.4l-1.6 1.1c-14.4 10.3-17.7 30.3-7.4 44.6s30.3 17.7 44.6 7.4l1.6-1.1c32.1-22.9 76-19.3 103.8 8.6c31.5 31.5 31.5 82.5 0 114L422.3 334.8c-31.5 31.5-82.5 31.5-114 0c-27.9-27.9-31.5-71.8-8.6-103.8l1.1-1.6C206.5 251.2 213 330 263 380c56.5 56.5 148 56.5 204.5 0L579.8 267.7z"
              />
            </svg>
            <span>Share Audit</span>
          </button> -->

          <!-- <button
            @click="handleGscGa"
            :class="[
              'flex items-center gap-2 px-4 py-2 rounded-lg border transition-all duration-200 hover:shadow-lg',
              isButtonSelected('gscGa')
                ? 'bg-purple-500/20 border-purple-500/50 text-white'
                : 'bg-white/10 hover:bg-white/20 text-white border-white/20',
            ]"
          >
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 512 512">
              <path
                d="M96 320a32 32 0 1 0 0 64 32 32 0 1 0 0-64zm90.5 0L480 320c17.7 0 32 14.3 32 32s-14.3 32-32 32l-293.5 0c-13.2 37.3-48.7 64-90.5 64c-53 0-96-43-96-96s43-96 96-96c41.8 0 77.4 26.7 90.5 64zM384 160a32 32 0 1 0 64 0 32 32 0 1 0 -64 0zm-58.5-32c13.2-37.3 48.7-64 90.5-64c53 0 96 43 96 96s-43 96-96 96c-41.8 0-77.4-26.7-90.5-64L32 192c-17.7 0-32-14.3-32-32s14.3-32 32-32l293.5 0z"
              />
            </svg>
            <span>GSC/GA</span>
          </button> -->
        </div>
      </div>
    </div>

    <!-- Table Content (Right Side) -->
    <div
      class="flex-1 transition-all duration-300"
      :class="{ 'ml-0': !showSegmentEditor, 'ml-0': showSegmentEditor }"
    >
      <!-- Filters Summary -->
      <div
        v-if="hasActiveFilters"
        class="bg-gray-100 rounded-lg p-3 mb-4 flex items-center justify-between"
      >
        <div class="flex items-center gap-4 text-sm">
          <span class="font-medium text-gray-700">Active Filters:</span>
          <div
            v-if="importanceFilter[0] !== 0 || importanceFilter[1] !== 100"
            class="flex items-center gap-2"
          >
            <span class="text-gray-600">Importance:</span>
            <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded"
              >{{ importanceFilter[0] }} - {{ importanceFilter[1] }}</span
            >
          </div>
          <div
            v-if="pageHealthFilter[0] !== 0 || pageHealthFilter[1] !== 100"
            class="flex items-center gap-2"
          >
            <span class="text-gray-600">Page Health:</span>
            <span class="bg-green-100 text-green-800 px-2 py-1 rounded"
              >{{ pageHealthFilter[0] }}% - {{ pageHealthFilter[1] }}%</span
            >
          </div>
        </div>
        <button
          @click="clearAllFilters"
          class="text-sm text-red-600 hover:text-red-800 font-medium"
        >
          Clear All Filters
        </button>
      </div>
    </div>

    <!-- Table -->
    <div class="bg-[#131327] rounded-lg shadow overflow-hidden">
      <div class="overflow-x-auto">
        <table class="min-w-full table-fixed border-collapse">
          <!-- Table Header -->
          <thead class="bg-[#131327] text-[#EDEDED]">
            <tr>
              <th class="px-4 py-3 w-40">Page</th>
              <th class="px-4 py-3 w-24">Depth</th>
              <th class="px-4 py-3 w-32">Type</th>
              <th class="px-4 py-3 w-28">Importance</th>
              <th class="px-4 py-3 w-32">Page Health</th>
              <th class="px-4 py-3 w-20">HTTPS</th>
              <th class="px-4 py-3 w-28 text-center">Status</th>
              <th class="px-4 py-3 w-56">Title</th>
              <th class="px-4 py-3 w-64 whitespace-nowrap">Meta Description</th>
              <th class="px-4 py-3 w-40">H1</th>
              <th class="px-4 py-3 w-28 text-center">Indexable</th>
              <th class="px-4 py-3 w-32 tracking-wider whitespace-nowrap">
                In XML Sitemap
              </th>
              <th class="px-4 py-3 w-28 text-center">Linked</th>
              <th class="px-4 py-3 w-32 tracking-wider whitespace-nowrap">
                Incoming Links
              </th>
              <th class="px-4 py-3 w-32">Hreflang</th>
              <th class="px-4 py-3 w-40 tracking-wider whitespace-nowrap">
                Schema Types
              </th>
            </tr>

            <!-- Filter Row -->
            <tr class="bg-[#131327] text-white">
              <th class="px-4 py-2 border-b">
                <input
                  v-model="filters.page"
                  placeholder="Filter"
                  class="w-[400px] rounded p-1 text-sm bg-[#18182C]"
                />
              </th>
              <th class="px-4 py-2 border-b">
                <input
                  v-model="filters.depth"
                  placeholder="Filter"
                  class="w-full rounded p-1 text-sm bg-[#18182C]"
                />
              </th>
              <th class="px-4 py-2 border-b">
                <input
                  v-model="filters.pageType"
                  placeholder="Filter"
                  class="w-full rounded p-1 text-sm bg-[#18182C]"
                />
              </th>
              <th class="px-4 py-2 border-b text-center">
                <input
                  type="range"
                  min="0"
                  max="100"
                  v-model="filters.importance"
                  class="w-full accent-purple-600 bg-[#18182C]"
                />
              </th>
              <th class="px-4 py-2 border-b text-center">
                <input
                  type="range"
                  min="0"
                  max="100"
                  v-model="filters.pageHealth"
                  class="w-full accent-green-600 bg-[#18182C]"
                />
              </th>

              <th class="px-4 py-2 border-b relative">
                <div class="relative inline-block">
                  <!-- Trigger button -->
                  <button
                    @click.stop="toggleHttpDropdown"
                    class="w-full bg-[#18182C] text-[#EDEDED] text-sm px-3 py-1.5 rounded-md hover:bg-[#1F1F35] transition flex items-center justify-between"
                    style="border: 0.5px solid #b0b0b0"
                  >
                    <span>{{ filters.https || "HTTPS" }}</span>
                    <svg
                      class="w-4 h-4 text-gray-400 ms-2"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M19 9l-7 7-7-7"
                      />
                    </svg>
                  </button>

                  <!-- Dropdown menu -->
                  <div
                    v-if="showHttpDropdown"
                    @click.stop
                    class="absolute right-0 left-5 mt-1 w-56 rounded-xl bg-[#1A1A2E] shadow-lg p-4 border border-[#2A2A3C] z-50"
                  >
                    <div class="text-[#EDEDED] text-sm flex flex-col gap-3">
                      <label class="flex items-center gap-2 cursor-pointer">
                        <input
                          type="radio"
                          value=""
                          v-model="tempHttps"
                          class="text-[#2B82F7] focus:ring-0"
                        />
                        All
                      </label>
                      <label class="flex items-center gap-2 cursor-pointer">
                        <input
                          type="radio"
                          value="Yes"
                          v-model="tempHttps"
                          class="text-[#2B82F7] focus:ring-0"
                        />
                        Yes
                      </label>
                      <label class="flex items-center gap-2 cursor-pointer">
                        <input
                          type="radio"
                          value="No"
                          v-model="tempHttps"
                          class="text-[#2B82F7] focus:ring-0"
                        />
                        No
                      </label>
                    </div>

                    <!-- Action buttons -->
                    <div class="flex justify-end gap-2 mt-4">
                      <button
                        @click="cancelHttpsFilter"
                        class="px-3 py-1.5 rounded-md bg-[#2A2A3C] text-gray-300 hover:bg-[#33334A] text-sm"
                      >
                        Cancel
                      </button>
                      <button
                        @click="applyHttpsFilter"
                        class="px-3 py-1.5 rounded-md bg-[#2B82F7] text-white hover:bg-[#1E6BE0] text-sm"
                      >
                        Apply
                      </button>
                    </div>
                  </div>
                </div>
              </th>
              <th class="relative px-4 py-2 border-b text-left">
                <div class="relative inline-block">
                  <!-- Trigger button -->
                  <button
                    @click.stop="toggleStatusDropdown"
                    class="w-full bg-[#18182C] text-[#EDEDED] text-sm px-3 py-1.5 rounded-md hover:bg-[#1F1F35] transition flex items-center justify-between"
                    style="border: 0.5px solid #b0b0b0"
                  >
                    <span>{{
                      filters.status ? filters.status : "Status"
                    }}</span>
                    <svg
                      class="w-4 h-4 text-gray-400 ms-2"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M19 9l-7 7-7-7"
                      />
                    </svg>
                  </button>

                  <div
                    v-if="showStatusDropdown"
                    class="absolute right-0 left-5 mt-1 w-56 rounded-xl bg-[#1A1A2E] shadow-lg p-4 border border-[#2A2A3C] z-50"
                  >
                    <div
                      class="text-[#EDEDED] text-sm grid grid-cols-2 gap-y-3 gap-x-4"
                    >
                      <label class="flex items-center gap-2 cursor-pointer">
                        <input
                          type="radio"
                          value=""
                          v-model="tempStatus"
                          class="text-[#2B82F7] focus:ring-0"
                        />
                        All
                      </label>
                      <label class="flex items-center gap-2 cursor-pointer">
                        <input
                          type="radio"
                          value="200"
                          v-model="tempStatus"
                          class="text-[#2B82F7] focus:ring-0"
                        />
                        2xx
                      </label>
                      <label class="flex items-center gap-2 cursor-pointer">
                        <input
                          type="radio"
                          value="300"
                          v-model="tempStatus"
                          class="text-[#2B82F7] focus:ring-0"
                        />
                        3xx
                      </label>
                      <label class="flex items-center gap-2 cursor-pointer">
                        <input
                          type="radio"
                          value="400"
                          v-model="tempStatus"
                          class="text-[#2B82F7] focus:ring-0"
                        />
                        4xx
                      </label>
                      <label class="flex items-center gap-2 cursor-pointer">
                        <input
                          type="radio"
                          value="500"
                          v-model="tempStatus"
                          class="text-[#2B82F7] focus:ring-0"
                        />
                        5xx
                      </label>
                    </div>

                    <!-- Action buttons -->
                    <div class="flex justify-end gap-2 mt-4">
                      <button
                        @click="cancelStatusFilter"
                        class="px-3 py-1.5 rounded-md bg-[#2A2A3C] text-gray-300 hover:bg-[#33334A] text-sm"
                      >
                        Cancel
                      </button>
                      <button
                        @click="applyStatusFilter"
                        class="px-3 py-1.5 rounded-md bg-[#2B82F7] text-white hover:bg-[#1E6BE0] text-sm"
                      >
                        Apply
                      </button>
                    </div>
                  </div>
                </div>
              </th>

              <th class="px-4 py-2 border-b">
                <input
                  v-model="filters.title"
                  placeholder="Filter"
                  class="w-full rounded p-1 text-sm bg-[#18182C]"
                />
              </th>
              <th class="px-4 py-2 border-b">
                <input
                  v-model="filters.metaDescription"
                  placeholder="Filter"
                  class="w-full rounded p-1 text-sm bg-[#18182C]"
                />
              </th>
              <th class="px-4 py-2 border-b">
                <input
                  v-model="filters.h1"
                  placeholder="Filter"
                  class="w-full rounded p-1 text-sm bg-[#18182C]"
                />
              </th>
              <th class="px-4 py-2 border-b relative">
                <div class="relative inline-block">
                  <!-- Trigger button -->
                  <button
                    @click.stop="toggleIndexableDropdown"
                    class="w-full bg-[#18182C] text-[#EDEDED] text-sm px-3 py-1.5 rounded-md hover:bg-[#1F1F35] transition flex items-center justify-between"
                    style="border: 0.5px solid #b0b0b0"
                  >
                    <span>{{ filters.indexable || "Indexable" }}</span>
                    <svg
                      class="w-4 h-4 text-gray-400 ms-2"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M19 9l-7 7-7-7"
                      />
                    </svg>
                  </button>

                  <div
                    v-if="showIndexableDropdown"
                    @click.stop
                    class="absolute right-0 left-5 w-56 rounded-xl bg-[#1A1A2E] shadow-lg p-4 border border-[#2A2A3C] z-50"
                  >
                    <div class="text-[#EDEDED] text-sm gap-3">
                      <label class="flex items-center gap-2 cursor-pointer">
                        <input
                          type="radio"
                          value="Yes"
                          v-model="tempIndexable"
                          class="text-[#2B82F7] focus:ring-0"
                        />
                        Yes
                      </label>

                      <label
                        class="flex items-center gap-2 mt-3 cursor-pointer"
                      >
                        <input
                          type="radio"
                          value="No"
                          v-model="tempIndexable"
                          class="text-[#2B82F7] focus:ring-0"
                        />
                        No
                      </label>
                    </div>

                    <!-- Action buttons -->
                    <div class="flex justify-end gap-2 mt-4">
                      <button
                        @click="cancelIndexableFilter"
                        class="px-3 py-1.5 rounded-md bg-[#2A2A3C] text-gray-300 hover:bg-[#33334A] text-sm"
                      >
                        Cancel
                      </button>
                      <button
                        @click="applyIndexableFilter"
                        class="px-3 py-1.5 rounded-md bg-[#2B82F7] text-white hover:bg-[#1E6BE0] text-sm"
                      >
                        Apply
                      </button>
                    </div>
                  </div>
                </div>
              </th>
              <th class="px-4 py-2 border-b relative">
                <div class="relative inline-block">
                  <!-- Trigger Button -->
                  <button
                    @click.stop="toggleXmlDropdown"
                    class="w-[150px] bg-[#18182C] text-[#EDEDED] text-sm px-2 py-1.5 rounded-md hover:bg-[#1F1F35] transition flex items-center justify-between"
                    style="border: 0.5px solid #b0b0b0"
                  >
                    <span>{{ "In XML Sitemap" }}</span>
                    <svg
                      class="w-4 h-4 text-gray-400 ms-1"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M19 9l-7 7-7-7"
                      />
                    </svg>
                  </button>

                  <!-- Dropdown -->
                  <div
                    v-if="showXmlDropdown"
                    @click.stop
                    class="absolute right-0 left-5 w-56 rounded-xl bg-[#1A1A2E] shadow-lg p-4 border border-[#2A2A3C] z-50"
                  >
                    <div class="text-[#EDEDED] text-sm gap-3">
                      <label class="flex items-center gap-2 cursor-pointer">
                        <input
                          type="radio"
                          value=""
                          v-model="tempXml"
                          class="text-[#2B82F7] focus:ring-0"
                        />
                        All
                      </label>

                      <label
                        class="flex items-center gap-2 my-3 cursor-pointer"
                      >
                        <input
                          type="radio"
                          value="Yes"
                          v-model="tempXml"
                          class="text-[#2B82F7] focus:ring-0"
                        />
                        Yes
                      </label>

                      <label class="flex items-center gap-2 cursor-pointer">
                        <input
                          type="radio"
                          value="No"
                          v-model="tempXml"
                          class="text-[#2B82F7] focus:ring-0"
                        />
                        No
                      </label>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-end gap-2 mt-4">
                      <button
                        @click="cancelXmlFilter"
                        class="px-3 py-1.5 rounded-md bg-[#2A2A3C] text-gray-300 hover:bg-[#33334A] text-sm"
                      >
                        Cancel
                      </button>
                      <button
                        @click="applyXmlFilter"
                        class="px-3 py-1.5 rounded-md bg-[#2B82F7] text-white hover:bg-[#1E6BE0] text-sm"
                      >
                        Apply
                      </button>
                    </div>
                  </div>
                </div>
              </th>

              <th class="px-4 py-2 border-b relative">
                <div class="relative inline-block">
                  <!-- Trigger Button -->
                  <button
                    @click.stop="toggleLinkedDropdown"
                    class="w-[100px] bg-[#18182C] text-[#EDEDED] text-sm px-3 py-1.5 rounded-md hover:bg-[#1F1F35] transition flex items-center justify-between"
                    style="border: 0.5px solid #b0b0b0"
                  >
                    <span>{{ filters.linked || "Linked" }}</span>
                    <svg
                      class="w-4 h-4 text-gray-400"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M19 9l-7 7-7-7"
                      />
                    </svg>
                  </button>

                  <!-- Dropdown -->
                  <div
                    v-if="showLinkedDropdown"
                    @click.stop
                    class="absolute right-0 left-5 mt-1 w-56 rounded-xl bg-[#1A1A2E] shadow-lg p-4 border border-[#2A2A3C] z-50"
                  >
                    <div class="text-[#EDEDED] text-sm gap-3">
                      <label class="flex items-center gap-2 cursor-pointer">
                        <input
                          type="radio"
                          value=""
                          v-model="tempLinked"
                          class="text-[#2B82F7] focus:ring-0"
                        />
                        All
                      </label>

                      <label
                        class="flex items-center gap-2 my-2 cursor-pointer"
                      >
                        <input
                          type="radio"
                          value="Yes"
                          v-model="tempLinked"
                          class="text-[#2B82F7] focus:ring-0"
                        />
                        Yes
                      </label>

                      <label class="flex items-center gap-2 cursor-pointer">
                        <input
                          type="radio"
                          value="No"
                          v-model="tempLinked"
                          class="text-[#2B82F7] focus:ring-0"
                        />
                        No
                      </label>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-end gap-2 mt-4">
                      <button
                        @click="cancelLinkedFilter"
                        class="px-3 py-1.5 rounded-md bg-[#2A2A3C] text-gray-300 hover:bg-[#33334A] text-sm"
                      >
                        Cancel
                      </button>
                      <button
                        @click="applyLinkedFilter"
                        class="px-3 py-1.5 rounded-md bg-[#2B82F7] text-white hover:bg-[#1E6BE0] text-sm"
                      >
                        Apply
                      </button>
                    </div>
                  </div>
                </div>
              </th>

              <th class="px-4 py-2 border-b">
                <input
                  v-model="filters.incomingLinks"
                  placeholder="≥ links"
                  class="w-full rounded p-1 text-sm bg-[#18182C]"
                />
              </th>
              <th class="px-4 py-2 border-b">
                <input
                  v-model="filters.hreflang"
                  placeholder="Filter"
                  class="w-full rounded p-1 text-sm bg-[#18182C]"
                />
              </th>
              <th class="px-4 py-2 border-b">
                <input
                  v-model="filters.schemaTypes"
                  placeholder="Filter"
                  class="w-full rounded p-1 text-sm bg-[#18182C]"
                />
              </th>
            </tr>
          </thead>

          <!-- Table Body -->

          <tbody class="height-100">
            <tr v-if="loading">
              <td colspan="16" class="py-12">
                <div class="flex flex-col items-center justify-center my-32">
                  <AiLoader />
                  <span class="mt-4 text-sm text-gray-500">AI Processing…</span>
                </div>
              </td>
            </tr>
            <tr v-else-if="paginatedData.length === 0">
              <td colspan="16" class="py-12 text-center text-gray-500">
                <div class="flex items-center justify-center h-32">
                  No Data Found
                </div>
              </td>
            </tr>
            <tr
              v-else
              v-for="(row, index) in paginatedData"
              :key="index"
              class="hover:bg-[#2A2A3C] font-medium [&>*]:whitespace-nowrap odd:bg-[#131327] even:bg-[#18182C]"
            >
              <td
                class="px-4 py-3 whitespace-normal break-words !whitespace-normal !break-words w-[400px] max-w-[500px]"
              >
                <a
                  :href="row.pageHref || row.page || '#'"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="block text-[#2d6cca]"
                >
                  {{ row.pageText || (row.page ? stripScheme(row.page) : "") }}
                </a>
              </td>
              <td class="px-4 py-3 text-[#FFFFFF] text-center">
                {{ row.depth }}
              </td>
              <td class="px-4 py-3 text-[#FFFFFF]">{{ row.pageType }}</td>
              <td class="px-4 py-3 flex text-[#EDEDED]">
                <span
                  class="bg-[var(--chip-bg)] py-1 px-2 rounded-md flex gap-1 items-center"
                  :style="{
                    '--chip-bg': rgbToRgba(
                      importanceScoreToCSSColor(row.importance),
                      0.07
                    ),
                  }"
                >
                  <span
                    class="w-2 h-2 rounded-full"
                    :style="{
                      backgroundColor: importanceScoreToCSSColor(
                        row.importance
                      ),
                    }"
                  ></span>
                  <div>{{ row.importance }}</div>
                </span>
              </td>
              <td class="px-4 py-3 min-w-36">
                <div
                  class="w-full h-1.5 bg-[#e8e8e8] rounded-full overflow-hidden"
                  role="progressbar"
                  :aria-valuemin="0"
                  :aria-valuemax="100"
                  :aria-valuenow="row.pageHealth"
                >
                  <div
                    class="h-full rounded-full transition-[width] duration-500"
                    :style="{
                      width: row.pageHealth + '%',
                      backgroundImage:
                        'linear-gradient(90deg, #6739D6, #2D8AF5)',
                    }"
                  />
                </div>
              </td>
              <td class="px-4 py-3 text-[#FFFFFF] text-center">
                {{ row.https }}
              </td>
              <td class="px-4 py-3 text-[#FFFFFF] text-center">
                {{ row.status }}
              </td>
              <td class="px-4 py-3">
                <div class="relative group text-[#FFFFFF]">
                  <span class="line-clamp-2">{{ row.title }}</span>
                  <!-- Tooltip -->
                  <div
                    class="absolute z-10 hidden group-hover:block w-64 bg-black text-white text-md rounded p-2 left-0 top-full mt-1"
                  >
                    {{ row.title }}
                  </div>
                </div>
              </td>

              <td class="px-4 py-3 text-[#FFFFFF]">
                <div class="relative group">
                  <span class="line-clamp-2">{{ row.metaDescription }}</span>
                  <!-- Tooltip -->
                  <div
                    class="absolute z-10 hidden group-hover:block w-72 bg-black text-white text-md rounded p-2 left-0 top-full mt-1"
                  >
                    {{ row.metaDescription }}
                  </div>
                </div>
              </td>

              <td class="px-4 py-3 text-[#FFFFFF]">{{ row.h1 }}</td>
              <td
                class="px-4 py-3 flex text-[#FFFFFF] items-center justify-center"
              >
                <span
                  class="flex items-center gap-2 py-1 px-2 rounded-md"
                  :class="
                    row.indexable === 'Yes'
                      ? 'bg-green-900/20'
                      : 'bg-red-900/20'
                  "
                >
                  <span
                    class="w-3 h-3 rounded-full"
                    :class="
                      row.indexable === 'Yes' ? 'bg-green-500' : 'bg-red-500'
                    "
                  ></span>
                  <span>{{ row.indexable }}</span>
                </span>
              </td>

              <td class="px-4 py-3 text-[#FFFFFF] text-center">
                {{ row.inXmlSitemap }}
              </td>
              <td class="px-4 py-3 text-[#FFFFFF] text-center">
                {{ row.linked }}
              </td>
              <td class="px-4 py-3 text-[#FFFFFF] text-center">
                {{ row.incomingLinks }}
              </td>
              <td class="px-4 py-3 text-[#FFFFFF]">{{ row.hreflang }}</td>
              <td class="px-4 py-3 text-[#FFFFFF] text-center">
                {{ row.schemaTypes }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div
        v-if="!loading"
        class="px-4 py-3 bg-[#131327] text-sm text-[#EDEDEDCC] flex justify-between items-center"
      >
        <span
          >Showing {{ paginatedData.length }} of {{ filteredData.length }}</span
        >

        <div class="flex items-center gap-2">
          <!-- Prev button -->
          <button
            @click="goToPage(currentPage - 1)"
            :disabled="currentPage === 1"
            class="flex items-center justify-center w-9 h-9 rounded-xl bg-[#1A1A2E] text-gray-400 disabled:opacity-40 hover:bg-[#1F1F35] transition"
          >
            <span class="text-lg font-light">&lt;</span>
          </button>

          <!-- Page buttons with ellipsis -->
          <template v-for="(page, i) in visiblePages" :key="i">
            <span
              v-if="page === '...'"
              class="w-9 h-9 flex items-center justify-center text-gray-500 select-none"
            >
              ...
            </span>
            <button
              v-else
              @click="goToPage(page)"
              class="flex items-center justify-center w-9 h-9 rounded-xl text-sm font-medium transition"
              :class="[
                currentPage === page
                  ? 'bg-[#2B82F7] text-white'
                  : 'bg-[#1A1A2E] text-gray-400 hover:bg-[#1F1F35]',
              ]"
            >
              {{ page }}
            </button>
          </template>

          <!-- Next button -->
          <button
            @click="goToPage(currentPage + 1)"
            :disabled="currentPage === totalPages"
            class="flex items-center justify-center w-9 h-9 rounded-xl bg-[#1A1A2E] text-gray-400 disabled:opacity-40 hover:bg-[#1F1F35] transition"
          >
            <span class="text-lg font-light">&gt;</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>
<script setup>
import { ref, computed, onMounted } from "vue";
import AiLoader from "../../loader/aiLoader.vue";
import { rgbToRgba } from "../../../../utils/helper";
import { handleResponse } from "@/services/responseHandler";
import apiService from "@/services/apiService";

// 🔌 Pinia store
import { usePageExplorerStore } from "@/store/pageExplorer";

// --- Store wiring ---
const pageExplorer = usePageExplorerStore();
const showStatusDropdown = ref(false);
const showHttpDropdown = ref(false);
const tempStatus = ref("");
const tempHttps = ref("");
// Expose the same names your template already uses
const loading = computed(() => pageExplorer.loading);
const crawledCount = computed(() => pageExplorer.crawledCount);
const totalCount = computed(() => pageExplorer.totalCount);
const tableData = computed(() => pageExplorer.tableData);
const showIndexableDropdown = ref(false);
const tempIndexable = ref("");
const showLinkedDropdown = ref(false);
const tempLinked = ref("");
// --- Filters / UI state (unchanged) ---
const filterColumns = ref([]);
const importanceFilter = ref([0, 100]);
const pageHealthFilter = ref([0, 100]);
const showXmlDropdown = ref(false);
const tempXml = ref("");
const filters = ref({
  page: "",
  depth: "",
  pageType: "",
  importance: 0,
  pageHealth: 0,
  https: "",
  status: "",
  title: "",
  metaDescription: "",
  h1: "",
  indexable: "",
  inXmlSitemap: "",
  linked: "",
  incomingLinks: "",
  hreflang: "",
  schemaTypes: "",
});

// --- helpers to clean strings (optional but nice) ---
const decodeHtml = (s = "") => {
  const el = document.createElement("textarea");
  el.innerHTML = s;
  return el.value;
};
const tidy = (s = "") => decodeHtml(String(s).replace(/\s+/g, " ").trim());
const stripScheme = (u = "") =>
  String(u)
    .replace(/^(https?:)?\/\//i, "") // drop http(s)://
    .replace(/^www\./i, "") // <- remove if you want; delete this line if not
    .replace(/\/$/, "");
const mapEntry = (e) => {
  const indexableYes =
    e.indexable === "1" || e.indexable === 1 || e.indexable === true
      ? "Yes"
      : "No";
  const inXml = e.inXmlSitemap ?? e.in_sitemap; // support either key
  const inXmlYes = inXml === "Yes" || inXml === 1 ? "Yes" : "No";

  let hreflang = "N/A";
  try {
    const h =
      typeof e.hreflang === "string" ? JSON.parse(e.hreflang) : e.hreflang;
    hreflang = h?.message ?? "N/A";
  } catch {
    hreflang = e.hreflang ?? "N/A";
  }
  const pageHref = e.page_url || "";
  const pageText = stripScheme(pageHref);

  return {
    pageHref,
    pageText,
    depth: e.depth ?? "—",
    pageType: e.page_category || e.type || "Unknown",
    importance: Number(e.importance ?? 0),
    pageHealth: Number(e.page_health ?? 0),
    https: e.https === "Yes" ? "Yes" : "No",
    status: e.status_code?.toString?.() || "N/A",
    title: tidy(e.title || "N/A"),
    metaDescription: tidy(e.meta_description || "N/A"),
    h1: tidy(e.h1 || "N/A"),
    indexable: indexableYes,
    inXmlSitemap: inXmlYes,
    linked: e.linked || "No",
    incomingLinks: (e.incomingLinks ?? "0").toString(),
    hreflang,
    schemaTypes: Array.isArray(e.schemaTypes)
      ? e.schemaTypes.join(", ")
      : e.schemaTypes || "N/A",
  };
};

// --- Fetch here, save in store ---
async function fetchPageExplorer() {
  // Resolve project URL from localStorage (same as your original pattern)
  const user = JSON.parse(localStorage.getItem("user") || "{}");
  const projectUrl = user?.project_url;
  const projectId = user?.project_id;
  if (!projectUrl) {
    pageExplorer.setError("Missing project URL");
    return;
  }

  pageExplorer.setLoading(true);
  pageExplorer.setError(null);

  try {
    await new Promise((resolve) => setTimeout(resolve, 5000));

    const res = await handleResponse(apiService.fetchPageExplorer(projectId));

    if (res.success) {
      const list = Array.isArray(res.data?.data)
        ? res.data.data.map(mapEntry)
        : [];

      const count = res.data?.source?.count ?? list.length;
      pageExplorer.setData(list, count);
    }
  } finally {
    pageExplorer.setLoading(false);
  }
}

// --- Filtering logic (unchanged) ---
const filteredData = computed(() => {
  return tableData.value.filter((row) => {
    return (
      (row.page || "")
        .toLowerCase()
        .includes(filters.value.page.toLowerCase()) &&
      (row.depth || "").toString().includes(filters.value.depth) &&
      (row.pageType || "")
        .toLowerCase()
        .includes(filters.value.pageType.toLowerCase()) &&
      (row.importance || 0) >= filters.value.importance &&
      (row.pageHealth || 0) >= filters.value.pageHealth &&
      (filters.value.https === "" || row.https === filters.value.https) &&
      (row.status || "")
        .toLowerCase()
        .includes(filters.value.status.toLowerCase()) &&
      (row.title || "")
        .toLowerCase()
        .includes(filters.value.title.toLowerCase()) &&
      (row.metaDescription || "")
        .toLowerCase()
        .includes(filters.value.metaDescription.toLowerCase()) &&
      (row.h1 || "").toLowerCase().includes(filters.value.h1.toLowerCase()) &&
      (filters.value.indexable === "" ||
        row.indexable === filters.value.indexable) &&
      (filters.value.inXmlSitemap === "" ||
        row.inXmlSitemap === filters.value.inXmlSitemap) &&
      (filters.value.linked === "" || row.linked === filters.value.linked) &&
      (filters.value.incomingLinks === "" ||
        parseInt(row.incomingLinks, 10) >=
          parseInt(filters.value.incomingLinks || 0, 10)) &&
      (row.hreflang || "")
        .toLowerCase()
        .includes(filters.value.hreflang.toLowerCase()) &&
      (row.schemaTypes || "")
        .toLowerCase()
        .includes(filters.value.schemaTypes.toLowerCase())
    );
  });
});
function toggleXmlDropdown() {
  showXmlDropdown.value = !showXmlDropdown.value;
  showStatusDropdown.value = false;
  showHttpDropdown.value = false;
  showIndexableDropdown.value = false;
  showLinkedDropdown.value = false;
}

// Apply filter
function applyXmlFilter() {
  filters.value.inXmlSitemap = tempXml.value;
  showXmlDropdown.value = false;
  // Optional: fetchPageExplorer(); // if server-side filtering
}

// Cancel filter
function cancelXmlFilter() {
  tempXml.value = filters.value.inXmlSitemap;
  showXmlDropdown.value = false;
}
const visiblePages = computed(() => {
  const total = totalPages.value;
  const current = currentPage.value;
  const delta = 2;
  const range = [];
  const rangeWithDots = [];
  let last;

  for (let i = 1; i <= total; i++) {
    if (
      i === 1 ||
      i === total ||
      (i >= current - delta && i <= current + delta)
    ) {
      range.push(i);
    }
  }

  for (let i of range) {
    if (last) {
      if (i - last === 2) rangeWithDots.push(last + 1);
      else if (i - last > 2) rangeWithDots.push("...");
    }
    rangeWithDots.push(i);
    last = i;
  }

  return rangeWithDots;
});

// --- Pagination (unchanged) ---
const currentPage = ref(1);
const rowsPerPage = ref(20);

const paginatedData = computed(() => {
  const start = (currentPage.value - 1) * rowsPerPage.value;
  const end = start + rowsPerPage.value;
  return filteredData.value.slice(start, end);
});

const totalPages = computed(() => {
  return Math.ceil(filteredData.value.length / rowsPerPage.value);
});

const goToPage = (page) => {
  if (page >= 1 && page <= totalPages.value) {
    currentPage.value = page;
  }
};

// --- Active filter chips (unchanged) ---
const hasActiveFilters = computed(() => {
  return (
    importanceFilter.value[0] !== 0 ||
    importanceFilter.value[1] !== 100 ||
    pageHealthFilter.value[0] !== 0 ||
    pageHealthFilter.value[1] !== 100
  );
});

const updateImportanceFilter = () => {
  if (importanceFilter.value[0] > importanceFilter.value[1]) {
    importanceFilter.value = [
      importanceFilter.value[1],
      importanceFilter.value[0],
    ];
  }
};

const updatePageHealthFilter = () => {
  if (pageHealthFilter.value[0] > pageHealthFilter.value[1]) {
    pageHealthFilter.value = [
      pageHealthFilter.value[1],
      pageHealthFilter.value[0],
    ];
  }
};

const clearAllFilters = () => {
  importanceFilter.value = [0, 100];
  pageHealthFilter.value = [0, 100];
};
function applyHttpsFilter() {
  filters.value.https = tempHttps.value;
  showHttpDropdown.value = false;
}

// cancel filter
function cancelHttpsFilter() {
  tempHttps.value = filters.value.https;
  showHttpDropdown.value = false;
}
const applyStatusFilter = () => {
  filters.value.status = tempStatus.value; // apply the selected status
  showStatusDropdown.value = false;
};

const cancelStatusFilter = () => {
  tempStatus.value = filters.value.status; // revert temp selection
  showStatusDropdown.value = false;
};
const handleClickOutside = (event) => {
  const dropdown = document.querySelector(".status-dropdown");
  if (dropdown && !dropdown.contains(event.target)) {
    showStatusDropdown.value = false;
  }
};
function toggleHttpDropdown() {
  showHttpDropdown.value = !showHttpDropdown.value;
  showXmlDropdown.value = false;
  showStatusDropdown.value = false;
  showIndexableDropdown.value = false;
  showLinkedDropdown.value = false;
}
function toggleIndexableDropdown() {
  showIndexableDropdown.value = !showIndexableDropdown.value;
  showXmlDropdown.value = false;
  showStatusDropdown.value = false;
  showHttpDropdown.value = false;
  showLinkedDropdown.value = false;
}

// Apply filter
function applyIndexableFilter() {
  filters.value.indexable = tempIndexable.value;
  showIndexableDropdown.value = false;
}
function cancelIndexableFilter() {
  tempIndexable.value = filters.value.indexable;
  showIndexableDropdown.value = false;
}

function toggleLinkedDropdown() {
  showLinkedDropdown.value = !showLinkedDropdown.value;
  showXmlDropdown.value = false;
  showStatusDropdown.value = false;
  showHttpDropdown.value = false;
  showIndexableDropdown.value = false;
}
function toggleStatusDropdown() {
  showStatusDropdown.value = !showStatusDropdown.value;
  showXmlDropdown.value = false;
  showHttpDropdown.value = false;
  showIndexableDropdown.value = false;
  showLinkedDropdown.value = false;
}
// Apply filter
function applyLinkedFilter() {
  filters.value.linked = tempLinked.value;
  showLinkedDropdown.value = false;
  // Optional: fetchPageExplorer(); // if you fetch from API
}

// Cancel filter
function cancelLinkedFilter() {
  tempLinked.value = filters.value.linked;
  showLinkedDropdown.value = false;
}

// --- UI handlers (unchanged) ---
const getHealthColorClass = (health) => {
  if (health >= 90) return "bg-green-500";
  if (health >= 70) return "bg-yellow-500";
  return "bg-red-500";
};

const showGoogleIntegrationModal = ref(false);
const showColumnsManagerModal = ref(false);
const showSegmentEditor = ref(false);

const handleCreateSegment = () => {
  showSegmentEditor.value = true;
};
const closeSegmentEditor = () => {
  showSegmentEditor.value = false;
};
const handleShareAudit = () => {
  console.log("Share Audit clicked");
};

// Track selected buttons
const selectedButtons = ref(new Set());
// Track selected color in segment editor
const selectedColor = ref("blue");
const toggleButtonSelection = (buttonName) => {
  if (selectedButtons.value.has(buttonName)) {
    selectedButtons.value.delete(buttonName);
  } else {
    selectedButtons.value.add(buttonName);
  }
};
const isButtonSelected = (buttonName) => selectedButtons.value.has(buttonName);
const selectColor = (color) => (selectedColor.value = color);

function handleGscGa() {
  showGoogleIntegrationModal.value = true;
}
function handleGoogleModalClose() {
  showGoogleIntegrationModal.value = false;
}
function handleGoogleModalConfirm() {
  showGoogleIntegrationModal.value = false;
}
function handleManageColumns() {
  showColumnsManagerModal.value = true;
}
function handleColumnsModalClose() {
  showColumnsManagerModal.value = false;
}
const handleExport = () => console.log("Export clicked");
const handleViewRow = (row) => console.log("View row:", row);

// --- Color helpers (unchanged) ---
const lerp = (a, b, t) => a + (b - a) * t;
function scoreToRGB(
  score,
  stops = [
    { score: 100, rgb: [237, 237, 237] },
    { score: 67, rgb: [43, 130, 247] },
    { score: 33, rgb: [255, 152, 0] },
    { score: 0, rgb: [255, 76, 76] },
  ]
) {
  const s = Math.max(0, Math.min(100, score));
  let i = 0;
  while (i < stops.length - 1 && s < stops[i + 1].score) i++;
  const a = stops[i];
  const b = stops[i + 1] || stops[i];
  const span = a.score - b.score || 1;
  const t = (a.score - s) / span;
  const r = Math.round(lerp(a.rgb[0], b.rgb[0], t));
  const g = Math.round(lerp(a.rgb[1], b.rgb[1], t));
  const bch = Math.round(lerp(a.rgb[2], b.rgb[2], t));
  return { r, g, b: bch };
}
function importanceScoreToCSSColor(score) {
  const { r, g, b } = scoreToRGB(score);
  return `rgb(${r},${g},${b})`;
}
function indexableScoreToCSSColor(score) {
  console.log(score, "=-------=-=0-0-0-s-pd");

  const { r, g, b } = scoreToRGB(score, [
    { score: 100, rgb: [0, 255, 0] },
    { score: 0, rgb: [255, 0, 0] },
    { score: 1, rgb: [255, 0, 0] },
  ]);
  return `rgb(${r},${g},${b})`;
}

onMounted(async () => {
  const hasCache = pageExplorer.loadFromCache();
  document.addEventListener("click", handleClickOutside);
  document.addEventListener("click", () => {
    showHttpDropdown.value = false;
  });
  if (pageExplorer.shouldFetch()) {
    await fetchPageExplorer();
  } else {
    console.log("✅ Using cached data, no API call");
  }
});
</script>

<style scoped>
/* Custom scrollbar for horizontal scroll */
.overflow-x-auto::-webkit-scrollbar {
  height: 8px;
}

.overflow-x-auto::-webkit-scrollbar-track {
  background: #f1f1f1;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
  background: #c1c1c1;
  border-radius: 4px;
}

.overflow-x-auto::-webkit-scrollbar-thumb:hover {
  background: #a1a1a1;
}

/* Ensure fixed columns stay in place */
.sticky {
  position: sticky;
}

/* Custom range slider styles */
.slider-thumb-purple::-webkit-slider-thumb {
  appearance: none;
  height: 16px;
  width: 16px;
  border-radius: 50%;
  background: #8b5cf6;
  cursor: pointer;
  border: 2px solid #ffffff;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}

.slider-thumb-purple::-moz-range-thumb {
  height: 16px;
  width: 16px;
  border-radius: 50%;
  background: #8b5cf6;
  cursor: pointer;
  border: 2px solid #ffffff;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}

.slider-thumb-green::-webkit-slider-thumb {
  appearance: none;
  height: 16px;
  width: 16px;
  border-radius: 50%;
  background: #10b981;
  cursor: pointer;
  border: 2px solid #ffffff;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}

.slider-thumb-green::-moz-range-thumb {
  height: 16px;
  width: 16px;
  border-radius: 50%;
  background: #10b981;
  cursor: pointer;
  border: 2px solid #ffffff;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}

/* Remove default styling for range inputs */
input[type="range"] {
  background: transparent;
}

input[type="range"]::-webkit-slider-track {
  background: transparent;
}

input[type="range"]::-moz-range-track {
  background: transparent;
}

/* Slide left transition for segment editor */
.slide-left-enter-active,
.slide-left-leave-active {
  transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.slide-left-enter-from,
.slide-left-leave-to {
  transform: translateX(-100%);
}

.slide-left-enter-to,
.slide-left-leave-from {
  transform: translateX(0);
}
</style>
