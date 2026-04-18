<template>
  <div class="rounded-lg shadow-lg p-6 mx-6 hover:shadow-xl transition-shadow duration-300">
    <div class="text-2xl font-bold text-white mb-4">
      Content Velocity
    </div>
    <div class="text-gray-600 leading-relaxed mb-6 max-w-4xl">
      Boost your content strategy with our Content Velocity Analyzer. We assess your site's publication frequency by analyzing the sitemap and give insights into your content trends.
    </div>
    
    <div class="bg-gray-500 rounded-lg px-4 py-2 w-[400px] mb-6">
      <div class="flex items-center justify-between">
        <label class="flex items-center cursor-pointer">
          <div class="relative">
            <input 
              type="checkbox" 
              checked 
              class="sr-only"
            />
            <div class="w-4 h-4 border-2 border-blue-500 rounded bg-blue-500 flex items-center justify-center">
              <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
              </svg>
            </div>
          </div>
          <span class="ml-3 text-white text-sm">
            https://allcitycloset.com/sitemap_index.xml
          </span>
        </label>
        
        <div class="ml-4">
          <a 
            href="https://allcitycloset.com/sitemap_index.xml" 
            target="_blank" 
            rel="noreferrer"
            class="text-gray-400 hover:text-gray-600 transition-colors duration-200"
          >
            <svg 
              class="w-4 h-4" 
              fill="currentColor" 
              viewBox="0 0 512 512"
            >
              <path d="M320 0c-17.7 0-32 14.3-32 32s14.3 32 32 32l82.7 0L201.4 265.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L448 109.3l0 82.7c0 17.7 14.3 32 32 32s32-14.3 32-32l0-160c0-17.7-14.3-32-32-32L320 0zM80 32C35.8 32 0 67.8 0 112L0 432c0 44.2 35.8 80 80 80l320 0c44.2 0 80-35.8 80-80l0-112c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 112c0 8.8-7.2 16-16 16L80 448c-8.8 0-16-7.2-16-16l0-320c0-8.8 7.2-16 16-16l112 0c17.7 0 32-14.3 32-32s-14.3-32-32-32L80 32z"></path>
            </svg>
          </a>
        </div>
      </div>
    </div>

    <!-- Publication Frequency Section -->
    <div class="bg-gray-800 rounded-lg border border-gray-700">
      <!-- Header with title and tabs -->
      <div class="flex items-center justify-between p-6 border-b border-gray-700">
        <div class="text-xl font-semibold text-white">
          Publication Frequency by Day
        </div>
        
        <!-- Tabs -->
        <div class="flex bg-gray-700 rounded-lg p-1">
          <button 
            v-for="tab in tabs" 
            :key="tab.id"
            @click="activeTab = tab.id"
            :class="[
              'px-4 py-2 text-sm font-medium rounded-md transition-all duration-200',
              activeTab === tab.id 
                ? 'bg-gray-600 text-white shadow-sm' 
                : 'text-gray-300 hover:text-white hover:bg-gray-600/50'
            ]"
          >
            {{ tab.label }}
          </button>
        </div>
      </div>
      
      <!-- Content Area -->
      <div class="p-12 flex flex-col items-center justify-center ">
        <!-- Empty State -->
        <div class="text-center">
          <!-- Empty State SVG -->
          <div class="mb-6">
            <svg 
              class="mx-auto text-gray-500" 
              width="184" 
              height="152" 
              viewBox="0 0 184 152" 
              fill="none"
            >
              <g fill="none" fill-rule="evenodd">
                <g transform="translate(24 31.67)">
                  <ellipse 
                    class="fill-gray-600" 
                    cx="67.797" 
                    cy="106.89" 
                    rx="67.797" 
                    ry="12.668"
                  />
                  <path 
                    class="fill-gray-500" 
                    d="M122.034 69.674L98.109 40.229c-1.148-1.386-2.826-2.225-4.593-2.225h-51.44c-1.766 0-3.444.839-4.592 2.225L13.56 69.674v15.383h108.475V69.674z"
                  />
                  <path 
                    class="fill-gray-600" 
                    d="M101.537 86.214L80.63 61.102c-1.001-1.207-2.507-1.867-4.048-1.867H31.724c-1.54 0-3.047.66-4.048 1.867L6.769 86.214v13.792h94.768V86.214z" 
                    transform="translate(13.56)"
                  />
                  <path 
                    class="fill-gray-700" 
                    d="M33.83 0h67.933a4 4 0 0 1 4 4v93.344a4 4 0 0 1-4 4H33.83a4 4 0 0 1-4-4V4a4 4 0 0 1 4-4z"
                  />
                  <path 
                    class="fill-gray-500" 
                    d="M42.678 9.953h50.237a2 2 0 0 1 2 2V36.91a2 2 0 0 1-2 2H42.678a2 2 0 0 1-2-2V11.953a2 2 0 0 1 2-2zM42.94 49.767h49.713a2.262 2.262 0 1 1 0 4.524H42.94a2.262 2.262 0 0 1 0-4.524zM42.94 61.53h49.713a2.262 2.262 0 1 1 0 4.525H42.94a2.262 2.262 0 0 1 0-4.525zM121.813 105.032c-.775 3.071-3.497 5.36-6.735 5.36H20.515c-3.238 0-5.96-2.29-6.734-5.36a7.309 7.309 0 0 1-.222-1.79V69.675h26.318c2.907 0 5.25 2.448 5.25 5.42v.04c0 2.971 2.37 5.37 5.277 5.37h34.785c2.907 0 5.277-2.421 5.277-5.393V75.1c0-2.972 2.343-5.426 5.25-5.426h26.318v33.569c0 .617-.077 1.216-.221 1.789z"
                  />
                </g>
                <path 
                  class="fill-gray-400" 
                  d="M149.121 33.292l-6.83 2.65a1 1 0 0 1-1.317-1.23l1.937-6.207c-2.589-2.944-4.109-6.534-4.109-10.408C138.802 8.102 148.92 0 161.402 0 173.881 0 184 8.102 184 18.097c0 9.995-10.118 18.097-22.599 18.097-4.528 0-8.744-1.066-12.28-2.902z"
                />
                <g transform="translate(149.65 15.383)">
                  <ellipse 
                    class="fill-gray-700" 
                    cx="20.654" 
                    cy="3.167" 
                    rx="2.849" 
                    ry="2.815"
                  />
                  <path 
                    class="fill-gray-700" 
                    d="M5.698 5.63H0L2.898.704zM9.259.704h4.985V5.63H9.259z"
                  />
                </g>
              </g>
            </svg>
          </div>
          
          <!-- No Data Text -->
          <div class="text-gray-400 text-lg">
            No data
          </div>
        </div>
      </div>
    </div>

    <!-- Month and Year Charts Row -->
    <div class="flex items-start gap-5 mt-6">
      <!-- Publication Frequency by Month (70% width) -->
      <div class="flex-[70] bg-gray-800 rounded-lg border border-gray-700">
        <div class="p-6 border-b border-gray-700">
          <div class="text-xl font-semibold text-white">
            Publication Frequency by Month
          </div>
        </div>
        
        <div class="p-12 flex flex-col items-center justify-center">
          <!-- Empty State -->
          <div class="text-center">
            <!-- Empty State SVG -->
            <div class="mb-6">
              <svg 
                class="mx-auto text-gray-500" 
                width="184" 
                height="152" 
                viewBox="0 0 184 152" 
                fill="none"
              >
                <g fill="none" fill-rule="evenodd">
                  <g transform="translate(24 31.67)">
                    <ellipse 
                      class="fill-gray-600" 
                      cx="67.797" 
                      cy="106.89" 
                      rx="67.797" 
                      ry="12.668"
                    />
                    <path 
                      class="fill-gray-500" 
                      d="M122.034 69.674L98.109 40.229c-1.148-1.386-2.826-2.225-4.593-2.225h-51.44c-1.766 0-3.444.839-4.592 2.225L13.56 69.674v15.383h108.475V69.674z"
                    />
                    <path 
                      class="fill-gray-600" 
                      d="M101.537 86.214L80.63 61.102c-1.001-1.207-2.507-1.867-4.048-1.867H31.724c-1.54 0-3.047.66-4.048 1.867L6.769 86.214v13.792h94.768V86.214z" 
                      transform="translate(13.56)"
                    />
                    <path 
                      class="fill-gray-700" 
                      d="M33.83 0h67.933a4 4 0 0 1 4 4v93.344a4 4 0 0 1-4 4H33.83a4 4 0 0 1-4-4V4a4 4 0 0 1 4-4z"
                    />
                    <path 
                      class="fill-gray-500" 
                      d="M42.678 9.953h50.237a2 2 0 0 1 2 2V36.91a2 2 0 0 1-2 2H42.678a2 2 0 0 1-2-2V11.953a2 2 0 0 1 2-2zM42.94 49.767h49.713a2.262 2.262 0 1 1 0 4.524H42.94a2.262 2.262 0 0 1 0-4.524zM42.94 61.53h49.713a2.262 2.262 0 1 1 0 4.525H42.94a2.262 2.262 0 0 1 0-4.525zM121.813 105.032c-.775 3.071-3.497 5.36-6.735 5.36H20.515c-3.238 0-5.96-2.29-6.734-5.36a7.309 7.309 0 0 1-.222-1.79V69.675h26.318c2.907 0 5.25 2.448 5.25 5.42v.04c0 2.971 2.37 5.37 5.277 5.37h34.785c2.907 0 5.277-2.421 5.277-5.393V75.1c0-2.972 2.343-5.426 5.25-5.426h26.318v33.569c0 .617-.077 1.216-.221 1.789z"
                    />
                  </g>
                  <path 
                    class="fill-gray-400" 
                    d="M149.121 33.292l-6.83 2.65a1 1 0 0 1-1.317-1.23l1.937-6.207c-2.589-2.944-4.109-6.534-4.109-10.408C138.802 8.102 148.92 0 161.402 0 173.881 0 184 8.102 184 18.097c0 9.995-10.118 18.097-22.599 18.097-4.528 0-8.744-1.066-12.28-2.902z"
                  />
                  <g transform="translate(149.65 15.383)">
                    <ellipse 
                      class="fill-gray-700" 
                      cx="20.654" 
                      cy="3.167" 
                      rx="2.849" 
                      ry="2.815"
                    />
                    <path 
                      class="fill-gray-700" 
                      d="M5.698 5.63H0L2.898.704zM9.259.704h4.985V5.63H9.259z"
                    />
                  </g>
                </g>
              </svg>
            </div>
            
            <!-- No Data Text -->
            <div class="text-gray-400 text-lg">
              No data
            </div>
          </div>
        </div>
      </div>

      <!-- Publication Frequency by Year (30% width, min 380px) -->
      <div class="flex-[30] min-w-[580px] bg-gray-800 rounded-lg border border-gray-700">
        <div class="p-6 border-b border-gray-700">
          <div class="text-xl font-semibold text-white">
            Publication Frequency by Year
          </div>
        </div>
        
        <div class="p-12 flex flex-col items-center justify-center">
          <!-- Empty State -->
          <div class="text-center">
            <!-- Empty State SVG -->
            <div class="mb-6">
              <svg 
                class="mx-auto text-gray-500" 
                width="184" 
                height="152" 
                viewBox="0 0 184 152" 
                fill="none"
              >
                <g fill="none" fill-rule="evenodd">
                  <g transform="translate(24 31.67)">
                    <ellipse 
                      class="fill-gray-600" 
                      cx="67.797" 
                      cy="106.89" 
                      rx="67.797" 
                      ry="12.668"
                    />
                    <path 
                      class="fill-gray-500" 
                      d="M122.034 69.674L98.109 40.229c-1.148-1.386-2.826-2.225-4.593-2.225h-51.44c-1.766 0-3.444.839-4.592 2.225L13.56 69.674v15.383h108.475V69.674z"
                    />
                    <path 
                      class="fill-gray-600" 
                      d="M101.537 86.214L80.63 61.102c-1.001-1.207-2.507-1.867-4.048-1.867H31.724c-1.54 0-3.047.66-4.048 1.867L6.769 86.214v13.792h94.768V86.214z" 
                      transform="translate(13.56)"
                    />
                    <path 
                      class="fill-gray-700" 
                      d="M33.83 0h67.933a4 4 0 0 1 4 4v93.344a4 4 0 0 1-4 4H33.83a4 4 0 0 1-4-4V4a4 4 0 0 1 4-4z"
                    />
                    <path 
                      class="fill-gray-500" 
                      d="M42.678 9.953h50.237a2 2 0 0 1 2 2V36.91a2 2 0 0 1-2 2H42.678a2 2 0 0 1-2-2V11.953a2 2 0 0 1 2-2zM42.94 49.767h49.713a2.262 2.262 0 1 1 0 4.524H42.94a2.262 2.262 0 0 1 0-4.524zM42.94 61.53h49.713a2.262 2.262 0 1 1 0 4.525H42.94a2.262 2.262 0 0 1 0-4.525zM121.813 105.032c-.775 3.071-3.497 5.36-6.735 5.36H20.515c-3.238 0-5.96-2.29-6.734-5.36a7.309 7.309 0 0 1-.222-1.79V69.675h26.318c2.907 0 5.25 2.448 5.25 5.42v.04c0 2.971 2.37 5.37 5.277 5.37h34.785c2.907 0 5.277-2.421 5.277-5.393V75.1c0-2.972 2.343-5.426 5.25-5.426h26.318v33.569c0 .617-.077 1.216-.221 1.789z"
                    />
                  </g>
                  <path 
                    class="fill-gray-400" 
                    d="M149.121 33.292l-6.83 2.65a1 1 0 0 1-1.317-1.23l1.937-6.207c-2.589-2.944-4.109-6.534-4.109-10.408C138.802 8.102 148.92 0 161.402 0 173.881 0 184 8.102 184 18.097c0 9.995-10.118 18.097-22.599 18.097-4.528 0-8.744-1.066-12.28-2.902z"
                  />
                  <g transform="translate(149.65 15.383)">
                    <ellipse 
                      class="fill-gray-700" 
                      cx="20.654" 
                      cy="3.167" 
                      rx="2.849" 
                      ry="2.815"
                    />
                    <path 
                      class="fill-gray-700" 
                      d="M5.698 5.63H0L2.898.704zM9.259.704h4.985V5.63H9.259z"
                    />
                  </g>
                </g>
              </svg>
            </div>
            
            <!-- No Data Text -->
            <div class="text-gray-400 text-lg">
              No data
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Competitor Analysis Table -->
    <div class="mt-6 bg-white rounded-lg">
      <!-- Header with legend and year picker -->
      <div class="p-6">
        <div class="flex items-center justify-between flex-wrap gap-4">
          <div class="flex items-center flex-wrap gap-4">
            <!-- Frequency Tabs -->
            <div class="flex bg-gray-200 rounded-lg p-1 gap-1">
              <button
                @click="activeFrequency = 'yearly'"
                :class="[
                  'flex items-center gap-2 px-3 py-2 text-sm font-medium rounded-md transition-all duration-200',
                  activeFrequency === 'yearly'
                    ? 'bg-white text-gray-900 shadow-sm border border-gray-300'
                    : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100'
                ]"
              >
                <div class="w-4 h-4 bg-blue-500 rounded-sm"></div>
                <span>Yearly frequency</span>
              </button>
              <button
                @click="activeFrequency = 'monthly'"
                :class="[
                  'flex items-center gap-2 px-3 py-2 text-sm font-medium rounded-md transition-all duration-200',
                  activeFrequency === 'monthly'
                    ? 'bg-white text-gray-900 shadow-sm border border-gray-300'
                    : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100'
                ]"
              >
                <div class="w-4 h-4 bg-green-500 rounded-sm"></div>
                <span>Monthly frequency</span>
              </button>
            </div>
            
            <!-- Year Picker - Ant Design Style -->
            <div class="relative" ref="containerRef">
              <div class="ant-picker">
                <div 
                  @click="toggleDropdown"
                  class="ant-picker-input flex items-center bg-white border border-gray-300 rounded px-2 py-1 hover:border-blue-400 focus-within:border-blue-500 focus-within:ring-1 focus-within:ring-blue-500 transition-colors cursor-pointer"
                >
                  <!-- Calendar Icon -->
                  <svg class="w-4 h-4 text-gray-600 mr-2" fill="currentColor" viewBox="0 0 448 512">
                    <path d="M152 24c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 40L64 64C28.7 64 0 92.7 0 128l0 16 0 48L0 448c0 35.3 28.7 64 64 64l320 0c35.3 0 64-28.7 64-64l0-256 0-48 0-16c0-35.3-28.7-64-64-64l-40 0 0-40c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 40L152 64l0-40zM48 192l352 0 0 256c0 8.8-7.2 16-16 16L64 464c-8.8 0-16-7.2-16-16l0-256z"></path>
                  </svg>
                  
                  <input 
                    placeholder=""
                    :title="selectedYear.toString()"
                    size="2"
                    autocomplete="off"
                    :value="selectedYear"
                    readonly
                    class="bg-transparent border-0 outline-none text-gray-900 text-sm flex-1 cursor-pointer pointer-events-none"
                  />
                  <span class="ant-picker-suffix ">
                    <svg 
                      aria-hidden="true"
                      focusable="false"
                      :class="['w-3 h-3 transition-transform duration-200', { 'rotate-180': isOpen }]"
                      role="img"
                      xmlns="http://www.w3.org/2000/svg"
                      viewBox="0 0 320 512"
                      color="#121212"
                      style="pointer-events: none;"
                    >
                      <path 
                        fill="currentColor" 
                        d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z"
                      />
                    </svg>
                  </span>
                </div>
              </div>

              <!-- Dropdown Menu -->
              <div 
                v-if="isOpen"
                class="absolute top-full left-0 right-0 mt-1 bg-white border border-gray-300 rounded shadow-lg z-50 max-h-48 overflow-y-auto"
              >
                <div
                  v-for="year in years"
                  :key="year"
                  @click="selectYear(year)"
                  :class="[
                    'px-3 py-2 text-sm cursor-pointer hover:bg-gray-100',
                    year === selectedYear 
                      ? 'bg-blue-50 text-blue-600 font-medium' 
                      : 'text-gray-700'
                  ]"
                >
                  {{ year }}
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead class="px-6 py-4">
            <!-- Monthly View Header -->
            <tr v-if="activeFrequency === 'monthly'" class="bg-gray-300 text-white">
              <th class="text-left py-3 font-medium w-[400px]">
                <div class="ml-5">COMPETITOR SITEMAP ({{ selectedYear }})</div>
              </th>
              <th class="text-center font-medium w-[100px]">Jan</th>
              <th class="text-center font-medium w-[100px]">Feb</th>
              <th class="text-center font-medium w-[100px]">Mar</th>
              <th class="text-center font-medium w-[100px]">Apr</th>
              <th class="text-center font-medium w-[100px]">May</th>
              <th class="text-center font-medium w-[100px]">Jun</th>
              <th class="text-center font-medium w-[100px]">Jul</th>
              <th class="text-center font-medium w-[100px]">Aug</th>
              <th class="text-center font-medium w-[100px]">Sep</th>
              <th class="text-center font-medium w-[100px]">Oct</th>
              <th class="text-center font-medium w-[100px]">Nov</th>
              <th class="text-center font-medium w-[100px]">Dec</th>
              <th class="text-center font-medium w-[100px]">Total</th>
            </tr>
            
            <!-- Yearly View Header -->
            <tr v-if="activeFrequency === 'yearly'" class="bg-gray-300 text-white">
              <th class="text-left font-medium py-3 w-[400px]">
                <div class="ml-5">COMPETITOR SITEMAP</div>
              </th>
              <th class="text-center  font-medium w-[200px]">
                {{ selectedYear }} Total
              </th>
            </tr>
          </thead>
          <tbody>
            <!-- Show competitors if any added -->
            <template v-if="addedCompetitors.length > 0">
              <tr 
                v-for="(competitor, index) in addedCompetitors" 
                :key="competitor.url"
                class="border-b border-gray-200 hover:bg-gray-50"
              >
                <td class="px-6 py-4">
                  <div class="flex items-center justify-between">
                    <div class="ml-5">
                      <div class="text-sm font-medium text-gray-900 truncate max-w-[300px]" :title="competitor.url">
                        {{ competitor.url }}
                      </div>
                    </div>
                    <button 
                      @click="removeCompetitor(index)"
                      class="text-red-400 hover:text-red-600 transition-colors ml-2"
                      title="Remove competitor"
                    >
                      <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                      </svg>
                    </button>
                  </div>
                </td>
                
                <!-- Monthly View Data for Selected Year -->
                <template v-if="activeFrequency === 'monthly'">
                  <td 
                    v-for="month in ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']"
                    :key="month"
                    class="text-center px-4 py-4"
                  >
                    <div class="bg-green-500 text-white px-2 py-1 rounded text-xs font-medium min-w-[24px] inline-block">
                      {{ getCompetitorDataForYear(competitor, selectedYear).monthlyData[month] }}
                    </div>
                  </td>
                  <td class="text-center px-4 py-4">
                    <div class="bg-green-600 text-white px-2 py-1 rounded text-xs font-bold min-w-[32px] inline-block">
                      {{ Object.values(getCompetitorDataForYear(competitor, selectedYear).monthlyData).reduce((a, b) => a + b, 0) }}
                    </div>
                  </td>
                </template>
                
                <!-- Yearly View Data for Selected Year -->
                <template v-if="activeFrequency === 'yearly'">
                  <td class="text-center px-4 py-4">
                    <div class="bg-blue-500 text-white px-3 py-2 rounded text-sm font-medium inline-block">
                      {{ getCompetitorDataForYear(competitor, selectedYear).yearlyTotal }}
                    </div>
                  </td>
                </template>
              </tr>
            </template>
            
            <!-- Empty state when no competitors -->
            <tr v-else>
              <td :colspan="activeFrequency === 'yearly' ? 2 : 14" class="px-6 py-12">
                <div class="flex flex-col items-center justify-center text-center">
                  <!-- Empty State SVG -->
                  <div class="mb-6">
                    <svg 
                      class="mx-auto text-gray-500" 
                      width="64" 
                      height="41" 
                      viewBox="0 0 64 41" 
                      fill="none"
                    >
                      <g transform="translate(0 1)" fill="none" fill-rule="evenodd">
                        <ellipse 
                          class="fill-gray-600" 
                          cx="32" 
                          cy="33" 
                          rx="32" 
                          ry="7"
                        />
                        <g fill-rule="nonzero">
                          <path 
                            class="fill-gray-500" 
                            d="M55 12.76L44.854 1.258C44.367.474 43.656 0 42.907 0H21.093c-.749 0-1.46.474-1.947 1.257L9 12.761V22h46v-9.24z"
                          />
                          <path 
                            class="fill-gray-400" 
                            d="M41.613 15.931c0-1.605.994-2.93 2.227-2.931H55v18.137C55 33.26 53.68 35 52.05 35h-40.1C10.32 35 9 33.259 9 31.137V13h11.16c1.233 0 2.227 1.323 2.227 2.928v.022c0 1.605 1.005 2.901 2.237 2.901h14.752c1.232 0 2.237-1.308 2.237-2.913v-.007z"
                          />
                        </g>
                      </g>
                    </svg>
                  </div>
                  
                  <!-- No Data Text -->
                  <div class="text-gray-400 text-lg">
                    No data
                  </div>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Add Competitor Button -->
      <div class="p-6 border-t border-gray-500">
        <button 
          @click="showAddCompetitorModal = true"
          class="text-blue-400 hover:text-blue-300 text-sm font-medium transition-colors duration-200"
        >
          + Add competitor
        </button>
      </div>
    </div>

    <!-- Add Competitor Modal -->
    <div 
      v-if="showAddCompetitorModal"
      class="fixed inset-0 z-50 flex items-center justify-center"
    >
      <!-- Backdrop -->
      <div 
        class="absolute inset-0 bg-black bg-opacity-50"
        @click="showAddCompetitorModal = false"
      ></div>
      
      <!-- Modal -->
      <div class="relative bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
        <!-- Modal Content -->
        <div class="rc-dialog-content">
          <!-- Close Button -->
          <button 
            type="button" 
            aria-label="Close" 
            class="rc-dialog-close absolute top-4 right-4 w-6 h-6 flex items-center justify-center text-gray-400 hover:text-gray-600 transition-colors"
            @click="showAddCompetitorModal = false"
          >
            <span class="rc-dialog-close-x">
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
              </svg>
            </span>
          </button>
          
          <!-- Modal Body -->
          <div class="rc-dialog-body p-6">
            <div class="text-xl font-semibold text-gray-900 mb-4">
              Add Competitor
            </div>
            
            <div class="text-gray-600 text-sm mb-4">
              Competitor URL
            </div>
            
            <!-- Select Dropdown -->
            <div class="relative mb-6" ref="competitorSelectRef">
              <div class="ant-select ant-select-single ant-select-show-arrow ant-select-show-search w-full">
                <div 
                  @click="toggleCompetitorDropdown"
                  class="ant-select-selector flex items-center bg-white border border-gray-300 rounded px-3 py-2 hover:border-blue-400 focus-within:border-blue-500 focus-within:ring-1 focus-within:ring-blue-500 transition-colors cursor-pointer"
                >
                  <span class="ant-select-selection-search flex-1">
                    <input 
                      type="search" 
                      autocomplete="off" 
                      class="ant-select-selection-search-input border-none outline-none w-full bg-transparent text-gray-900 text-sm"
                      role="combobox"
                      aria-haspopup="listbox"
                      :value="selectedCompetitor"
                      @input="selectedCompetitor = $event.target.value"
                      @focus="isCompetitorDropdownOpen = false"
                    />
                    <span 
                      v-if="!selectedCompetitor" 
                      class="ant-select-selection-placeholder absolute left-0 text-gray-400 text-sm pointer-events-none"
                    >
                      Select Competitor
                    </span>
                  </span>
                  <span class="ant-select-arrow ml-2">
                    <svg 
                      :class="['w-3 h-3 text-gray-400 transition-transform duration-200', { 'rotate-180': isCompetitorDropdownOpen }]"
                      aria-hidden="true" 
                      focusable="false" 
                      role="img" 
                      xmlns="http://www.w3.org/2000/svg" 
                      viewBox="0 0 320 512"
                    >
                      <path 
                        fill="currentColor" 
                        d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z"
                      />
                    </svg>
                  </span>
                </div>
                
                <!-- Dropdown Options -->
                <div 
                  v-if="isCompetitorDropdownOpen"
                  class="absolute top-full left-0 right-0 mt-1 bg-white border border-gray-300 rounded shadow-lg z-50 max-h-48 overflow-y-auto"
                >
                  <div
                    v-for="competitor in filteredCompetitors"
                    :key="competitor"
                    @click="selectCompetitor(competitor)"
                    class="px-3 py-2 text-sm cursor-pointer hover:bg-gray-100 text-gray-700"
                  >
                    {{ competitor }}
                  </div>
                  <div 
                    v-if="filteredCompetitors.length === 0"
                    class="px-3 py-2 text-sm text-gray-400"
                  >
                    No competitors found
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex justify-end gap-3">
              <button 
                @click="showAddCompetitorModal = false"
                class="ant-btn ant-btn-default px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded hover:bg-gray-50 hover:border-gray-400 transition-colors"
              >
                Cancel
              </button>
              <button 
                @click="addCompetitor"
                :disabled="!selectedCompetitor"
                :class="[
                  'ant-btn px-4 py-2 text-sm font-medium rounded transition-colors',
                  selectedCompetitor 
                    ? 'bg-purple-600 text-white hover:bg-purple-700 border border-purple-600' 
                    : 'bg-gray-300 text-gray-500 border border-gray-300 cursor-not-allowed'
                ]"
              >
                Add
              </button>
            </div>
          </div>
        </div>
       </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'

const activeTab = ref('1M')
const activeFrequency = ref('yearly')
const selectedYear = ref(2025)
const showAddCompetitorModal = ref(false)
const selectedCompetitor = ref('')
const isCompetitorDropdownOpen = ref(false)
const competitorSelectRef = ref(null)
const addedCompetitors = ref([])
const isOpen = ref(false)
const containerRef = ref(null)

const tabs = [
  { id: '1M', label: '1M' },
  { id: '6M', label: '6M' },
  { id: '1Y', label: '1Y' },
  { id: '2Y', label: '2Y' },
  { id: 'All time', label: 'All time' }
]

// Generate years (current year ± 10 years)
const currentYear = new Date().getFullYear()
const years = computed(() => {
  return Array.from({ length: 21 }, (_, i) => currentYear - 10 + i)
})

// Sample competitor URLs
const competitorUrls = [
  'https://competitor1.com/sitemap.xml',
  'https://competitor2.com/sitemap.xml', 
  'https://competitor3.com/sitemap.xml',
  'https://example-competitor.com/sitemap.xml',
  'https://rival-site.com/sitemap.xml'
]

// Filter competitors based on search input
const filteredCompetitors = computed(() => {
  if (!selectedCompetitor.value) return competitorUrls
  return competitorUrls.filter(url => 
    url.toLowerCase().includes(selectedCompetitor.value.toLowerCase())
  )
})

const toggleDropdown = () => {
  isOpen.value = !isOpen.value
}

const selectYear = (year) => {
  selectedYear.value = year
  isOpen.value = false
}

const toggleCompetitorDropdown = () => {
  isCompetitorDropdownOpen.value = !isCompetitorDropdownOpen.value
}

const selectCompetitor = (competitor) => {
  selectedCompetitor.value = competitor
  isCompetitorDropdownOpen.value = false
}

const addCompetitor = () => {
  if (selectedCompetitor.value) {
    // Generate sample data for the competitor
    const newCompetitor = {
      url: selectedCompetitor.value,
      data: {}
    }
    
    // Generate data for multiple years
    for (let year = 2020; year <= 2030; year++) {
      // Generate monthly data first
      const monthlyData = {
        Jan: Math.floor(Math.random() * 20) + 5,
        Feb: Math.floor(Math.random() * 20) + 5,
        Mar: Math.floor(Math.random() * 20) + 5,
        Apr: Math.floor(Math.random() * 20) + 5,
        May: Math.floor(Math.random() * 20) + 5,
        Jun: Math.floor(Math.random() * 20) + 5,
        Jul: Math.floor(Math.random() * 20) + 5,
        Aug: Math.floor(Math.random() * 20) + 5,
        Sep: Math.floor(Math.random() * 20) + 5,
        Oct: Math.floor(Math.random() * 20) + 5,
        Nov: Math.floor(Math.random() * 20) + 5,
        Dec: Math.floor(Math.random() * 20) + 5
      }
      
      // Calculate yearly total as sum of monthly data
      const yearlyTotal = Object.values(monthlyData).reduce((sum, value) => sum + value, 0)
      
      newCompetitor.data[year] = {
        monthlyData,
        yearlyTotal
      }
    }
    
    addedCompetitors.value.push(newCompetitor)
    
    // Reset and close modal
    selectedCompetitor.value = ''
    showAddCompetitorModal.value = false
  }
}

const removeCompetitor = (index) => {
  addedCompetitors.value.splice(index, 1)
}

// Get data for selected year
const getCompetitorDataForYear = (competitor, year) => {
  return competitor.data[year] || {
    monthlyData: {
      Jan: 0, Feb: 0, Mar: 0, Apr: 0, May: 0, Jun: 0,
      Jul: 0, Aug: 0, Sep: 0, Oct: 0, Nov: 0, Dec: 0
    },
    yearlyTotal: 0
  }
}

// Close dropdown when clicking outside
const handleClickOutside = (event) => {
  if (containerRef.value && !containerRef.value.contains(event.target)) {
    isOpen.value = false
  }
  if (competitorSelectRef.value && !competitorSelectRef.value.contains(event.target)) {
    isCompetitorDropdownOpen.value = false
  }
}

onMounted(() => {
  document.addEventListener('mousedown', handleClickOutside)
})

onUnmounted(() => {
  document.removeEventListener('mousedown', handleClickOutside)
})
</script>