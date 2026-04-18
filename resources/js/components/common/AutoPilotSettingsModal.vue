<template>
  <Modal :modelValue="modelValue" @update:modelValue="emitClose" size="5xl" :closable="true">
    <template #header>
      <div class="pt-6 px-1 pb-2">
        <div class="text-2xl font-bold text-gray-900 mb-1">My AIO</div>
      </div>
    </template>
    <form class="px-1 pb-0 pt-2 flex flex-col gap-6">
      <!-- Tabs Navigation -->
      <div class="tabs-header mb-4">
        <nav class="flex space-x-4" aria-label="Project creation steps">
          <button disabled v-for="(tab, index) in tabs" :key="index" @click="currentTab = index" :class="[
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
        <div class="h-full bg-blue-400" :style="{ width: `${(currentTab + 1) * 33.3}%` }"></div>
      </div>
    </div>
    <div class="tab-content">
      <div v-show="currentTab === 0" class="space-y-4 knowledge-tab-content">
        <div class="space-y-4 px-4 pt-2 pb-4">
          <div class="w-full flex flex-col sm:flex-row items-start sm:items-stretch pb-4 border-b border-gray-200">
            
            <div class="w-full sm:w-2/5 pr-10 text-left mb-4 sm:mb-0">
              <label class="font-medium text-gray-700 pt-0 block">AI Writing</label>
            </div>
            
            
            <div class="w-full sm:w-3/5 sm:pl-0">
              <div class="space-y-4">
                <div class="flex flex-col sm:flex-row items-start sm:items-center">
                  <label class="font-medium text-gray-700 block w-full sm:w-40 text-left text-sm sm:pr-4">AI Model</label>      
                  <CustomDropdown :triggerText="aiSettings.aiModel || 'Automatic Detection'" class="w-full sm:flex-1">
                    <template #content="{ close }">
                      <div class="max-h-48 overflow-y-auto">
                        <div
                        v-for="model in aiModels"
                        :key="model.value"
                        @click="selectAiModel(model, close)"
                        class="flex items-center px-4 py-2 hover:bg-gray-50 cursor-pointer"
                        >
                        <span class="text-md font-medium text-gray-900">{{ model.name }}</span>
                      </div>
                    </div>
                  </template>
                </CustomDropdown>
              </div>
              
              <!-- Language field -->
              <div class="flex flex-col sm:flex-row items-start sm:items-center">
                <label class="font-medium text-gray-700 pt-2 block w-full sm:w-40 text-left text-sm sm:pr-4">Language</label>
                <CustomDropdown :triggerText="aiSettings.language || 'Automatic Detection'" class="w-full sm:flex-1">
                  <template #content="{ close }">
                    <div class="max-h-48 overflow-y-auto">
                      <div
                      v-for="language in languages"
                      :key="language.code"
                      @click="selectLanguage(language, close)"
                      class="flex items-center px-4 py-2 hover:bg-gray-50 cursor-pointer"
                      >
                      <span class="text-md font-medium text-gray-900">{{ language.name }}</span>
                    </div>
                  </div>
                </template>
              </CustomDropdown>
            </div>
            
            <!-- Enforce branding field -->
            <div class="flex flex-col sm:flex-row items-start sm:items-center">
              
              <label class="font-medium text-gray-700 pt-2 block w-full sm:w-40 text-left  text-sm sm:pr-4">Enforce branding</label>
              <CustomDropdown :triggerText="aiSettings.enforceBranding || 'Enabled in 0 categories'" class="w-full sm:flex-1">
                <template #content="{ close }">
                  <div class="max-h-48 overflow-y-auto">
                    <div
                    v-for="branding in brandingOptions"
                    :key="branding.value"
                    @click="selectEnforceBranding(branding, close)"
                    class="flex items-center px-4 py-2 hover:bg-gray-50 cursor-pointer"
                    >
                    <span class="text-md font-medium text-gray-900">{{ branding.name }}</span>
                  </div>
                </div>
              </template>
            </CustomDropdown>
          </div>
          
          <!-- Additional AI instructions field -->
          <div class="flex flex-col sm:flex-row items-start sm:items-center">
            <!-- Adjusted label width (sm:w-40) and right padding (sm:pr-4) for spacing -->
            <label class="font-medium text-gray-700 pt-2 block w-full sm:w-40 text-left text-sm sm:pr-4">Additional AI instructions</label>
            <!-- Changed to sm:flex-1 to make the input field extend to the end of the row -->
            <textarea
            v-model="aiSettings.additionalInstructions"
            class="w-full border border-gray-300 rounded-md p-2 text-base leading-normal min-h-[5rem] box-border sm:flex-1"
            placeholder="(add max 1000 characters)"
            maxlength="1000"
            ></textarea>
          </div>
        </div>
      </div>
    </div>
    <!-- Autopilot & Quota Allowance Section -->
    <div class="flex flex-col sm:flex-row items-start sm:items-stretch pt-4 pb-4 border-b border-gray-200">
      
      <!-- Left column for the "AI Writing" heading -->
      <div class="w-full sm:w-2/5 pr-10 text-left mb-4 sm:mb-0">
        <label class="font-medium text-gray-700 pt-0 block text-base sm:text-lg">Autopilot & Quota Allowance</label>
        <p class="text-sm text-gray-600 mt-1">Adjust how much AI Generation quota you’d like to allocate for each issue type in your upcoming Autopilot process</p>
      </div>
      
      
      <!-- Right column for Autopilot and Quota Allowance fields -->
      <div class="w-full sm:w-3/5 sm:pl-0">
        <div class="space-y-4">
          <!-- Autopilot field (Toggle) -->
          <div class="flex flex-col sm:flex-row items-start sm:items-center">
            <label class="font-medium text-gray-700 pt-2 block w-full sm:w-40 text-left sm:pr-4">Autopilot</label>
            <label class="flex items-center cursor-pointer w-full sm:flex-1">
              <div class="relative">
                <input type="checkbox" v-model="autopilotSettings.enabled" class="hidden" />
                <div
                class="toggle-bg bg-gray-200 border-2 border-gray-200 h-6 w-11 rounded-full"
                :class="{ 'bg-blue-600 border-blue-600 text-blue': autopilotSettings.enabled }"
                ></div>
                <div
                class="toggle-circle absolute bg-white w-5 h-5 rounded-full shadow inset-y-0 left-0"
                :class="{ 'translate-x-full': autopilotSettings.enabled }"
                ></div>
              </div>
              <span class="ml-3 text-gray-700 font-medium">
                {{ autopilotSettings.enabled ? 'Enabled' : 'Disabled' }}
              </span>
            </label>
          </div>
          
        <div v-show="autopilotSettings.enabled">
         
          <!-- Autopilot Schedule field -->
          <div class="flex flex-col sm:flex-row items-start sm:items-center">
            <label class="font-medium text-gray-700 pt-2 block w-full sm:w-40 text-left sm:pr-4">Autopilot Schedule</label>
            <div class="flex items-center w-full sm:flex-1">
              <span class="text-gray-700 mr-2">Run every</span>
              <input
              type="number"
              v-model="autopilotSettings.scheduleDays"
              class="w-20 border border-gray-300 rounded-md p-2 text-base leading-normal box-border text-center"
              min="1"
              />
              <span class="text-gray-700 ml-2">days</span>
            </div>
          </div>
          
          <!-- AI Quota Allowance field -->
          <div class="flex flex-col sm:flex-row items-start sm:items-center">
            <label class="font-medium text-gray-700 pt-2 block w-full sm:w-40 text-left sm:pr-4">AI Quota Allowance</label>
            <div class="flex items-center w-full sm:flex-1">
              <input
              type="range"
              v-model="autopilotSettings.aiQuota"
              min="0"
              max="500"
              class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer range-sm"
              />
              <span class="ml-3 text-gray-700 font-medium whitespace-nowrap">{{ autopilotSettings.aiQuota }} / 500</span>
            </div>
          </div>
          
          <!-- Technical Fixes Section -->
          <div class="pt-4 w-full">
            <h3 class="font-semibold text-gray-800 mb-2">Technical Fixes</h3>
            <div class="space-y-3">
              <div v-for="(fix, key) in autopilotSettings.technicalFixes" :key="key" class="flex flex-col sm:flex-row items-start sm:items-center">
                <label class="font-medium text-gray-700 pt-2 block w-full sm:w-40 text-left sm:pr-4">{{ fix.label }}</label>
                <div class="flex items-center w-full sm:flex-1">
                  <input
                  type="range"
                  v-model="fix.value"
                  min="0"
                  :max="fix.max"
                  class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer range-sm"
                  />
                  <!-- Changed from span to input type="number" -->
                  <input
                  type="number"
                  v-model="fix.value"
                  :min="fix.min"
                  :max="fix.max"
                  class="ml-3 w-20 border border-gray-300 rounded-md p-2 text-base leading-normal box-border text-center"
                  />
                  <label class="flex items-center cursor-pointer ml-4">
                    <div class="relative">
                      <input type="checkbox" v-model="fix.autoDeploy" class="hidden" />
                      <div
                      class="toggle-bg bg-gray-200 border-2 border-gray-200 h-6 w-11 rounded-full"
                      :class="{ 'text-blue': fix.autoDeploy }"
                      ></div>
                      <div
                      class="toggle-circle absolute bg-white w-5 h-5 rounded-full shadow inset-y-0 left-0"
                      :class="{ 'translate-x-full': fix.autoDeploy }"
                      ></div>
                    </div>
                  </label>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Content Optimizations Section -->
          <div class="pt-4 w-full">
            <h3 class="font-semibold text-gray-800 mb-2">Content Optimizations</h3>
            <div class="space-y-3">
              <div v-for="(opt, key) in autopilotSettings.contentOptimizations" :key="key" class="flex flex-col sm:flex-row items-start sm:items-center">
                <label class="font-medium text-gray-700 pt-2 block w-full sm:w-40 text-left sm:pr-4">{{ opt.label }}</label>
                <div class="flex items-center w-full sm:flex-1">
                  <input
                  type="range"
                  v-model="opt.value"
                  min="0"
                  :max="opt.max"
                  class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer range-sm"
                  />
                  <input
                  type="number"
                  v-model="opt.value"
                  :min="opt.min"
                  :max="opt.max"
                  class="ml-3 w-20 border border-gray-300 rounded-md p-2 text-base leading-normal box-border text-center"
                  />
                  <label class="flex items-center cursor-pointer ml-4">
                    <div class="relative">
                      <input type="checkbox" v-model="opt.autoDeploy" class="hidden" />
                      <div
                      class="toggle-bg bg-gray-200 border-2 border-gray-200 h-6 w-11 rounded-full"
                      :class="{ 'text-blue': opt.autoDeploy }"
                      ></div>
                      <div
                      class="toggle-circle absolute bg-white w-5 h-5 rounded-full shadow inset-y-0 left-0"
                      :class="{ 'translate-x-full': opt.autoDeploy }"
                      ></div>
                    </div>
                  </label>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Topical Maps Section -->
          <div class="pt-4 w-full">
            <h3 class="font-semibold text-gray-800 mb-2">Topical Maps</h3>
            <div class="space-y-3">
              <div class="flex flex-col sm:flex-row items-start sm:items-center">
                <label class="font-medium text-gray-700 pt-2 block w-full sm:w-40 text-left sm:pr-4">AI Generated Articles</label>
                <div class="flex items-center w-full sm:flex-1">
                  <input
                  type="range"
                  v-model="autopilotSettings.topicalMaps.aiGeneratedArticles.value"
                  min="0"
                  :max="autopilotSettings.topicalMaps.aiGeneratedArticles.max"
                  class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer range-sm"
                  />
                  <input
                  type="number"
                  v-model="autopilotSettings.topicalMaps.aiGeneratedArticles.value"
                  :min="autopilotSettings.topicalMaps.aiGeneratedArticles.min"
                  :max="autopilotSettings.topicalMaps.aiGeneratedArticles.max"
                  class="ml-3 w-20 border border-gray-300 rounded-md p-2 text-base leading-normal box-border text-center"
                  />
                  <label class="flex items-center cursor-pointer ml-4">
                    <div class="relative">
                      <input type="checkbox" v-model="autopilotSettings.topicalMaps.aiGeneratedArticles.autoDeploy" class="hidden" />
                      <div
                      class="toggle-bg bg-gray-200 border-2 border-gray-200 h-6 w-11 rounded-full"
                      :class="{ 'text-blue': autopilotSettings.topicalMaps.aiGeneratedArticles.autoDeploy }"
                      ></div>
                      <div
                      class="toggle-circle absolute bg-white w-5 h-5 rounded-full shadow inset-y-0 left-0"
                      :class="{ 'translate-x-full': autopilotSettings.topicalMaps.aiGeneratedArticles.autoDeploy }"
                      ></div>
                    </div>
                  </label>
                </div>
              </div>
            </div>
          </div>
          
          <!-- GBP Optimization Section -->
          <div class="pt-4 w-full">
            <h3 class="font-semibold text-gray-800 mb-2">GBP Optimization</h3>
            <div class="space-y-3">
              <div v-for="(gbp, key) in autopilotSettings.gbpOptimization" :key="key" class="flex flex-col sm:flex-row items-start sm:items-center">
                <label class="font-medium text-gray-700 pt-2 block w-full sm:w-40 text-left sm:pr-4">{{ gbp.label }}</label>
                <div class="flex items-center w-full sm:flex-1">
                  <input
                  type="range"
                  v-model="gbp.value"
                  min="0"
                  :max="gbp.max"
                  class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer range-sm"
                  />
                  <input
                  type="number"
                  v-model="gbp.value"
                  :min="gbp.min"
                  :max="gbp.max"
                  class="ml-3 w-20 border border-gray-300 rounded-md p-2 text-base leading-normal box-border text-center"
                  />
                  <label class="flex items-center cursor-pointer ml-4">
                    <div class="relative">
                      <input type="checkbox" v-model="gbp.autoDeploy" class="hidden" />
                      <div
                      class="toggle-bg bg-gray-200 border-2 border-gray-200 h-6 w-11 rounded-full"
                      :class="{ 'text-blue': gbp.autoDeploy }"
                      ></div>
                      <div
                      class="toggle-circle absolute bg-white w-5 h-5 rounded-full shadow inset-y-0 left-0"
                      :class="{ 'translate-x-full': gbp.autoDeploy }"
                      ></div>
                    </div>
                  </label>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Authority Building (Hyperdrive) Section -->
          <div class="pt-4 w-full">
            <h3 class="font-semibold text-gray-800 mb-2">Authority Building (Hyperdrive)</h3>
            <div class="space-y-3">
              <div v-for="(ab, key) in autopilotSettings.authorityBuilding" :key="key" class="flex flex-col sm:flex-row items-start sm:items-center">
                <label class="font-medium text-gray-700 pt-2 block w-full sm:w-40 text-left sm:pr-4">{{ ab.label }}</label>
                <div class="flex items-center w-full sm:flex-1">
                  <input
                  type="range"
                  v-model="ab.value"
                  min="0"
                  :max="ab.max"
                  class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer range-sm"
                  />
                  <input
                  type="number"
                  v-model="ab.value"
                  :min="ab.min"
                  :max="ab.max"
                  class="ml-3 w-20 border border-gray-300 rounded-md p-2 text-base leading-normal box-border text-center"
                  />
                  <label class="flex items-center cursor-pointer ml-4">
                    <div class="relative">
                      <input type="checkbox" v-model="ab.autoDeploy" class="hidden" />
                      <div
                      class="toggle-bg bg-gray-200 border-2 border-gray-200 h-6 w-11 rounded-full"
                      :class="{ 'text-blue': ab.autoDeploy }"
                      ></div>
                      <div
                      class="toggle-circle absolute bg-white w-5 h-5 rounded-full shadow inset-y-0 left-0"
                      :class="{ 'translate-x-full': ab.autoDeploy }"
                      ></div>
                    </div>
                  </label>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Dynamic Indexing Section -->
          <div class="pt-4 w-full">
            <h3 class="font-semibold text-gray-800 mb-2">Dynamic Indexing</h3>
            <div class="space-y-3">
              <div class="flex flex-col sm:flex-row items-start sm:items-center">
                <label class="font-medium text-gray-700 pt-2 block w-full sm:w-40 text-left sm:pr-4">Automatically Index Links</label>
                <label class="flex items-center cursor-pointer w-full sm:flex-1">
                  <div class="relative">
                    <input type="checkbox" v-model="autopilotSettings.dynamicIndexing.automaticallyIndexLinks" class="hidden" />
                    <div
                    class="toggle-bg bg-gray-200 border-2 border-gray-200 h-6 w-11 rounded-full"
                    :class="{ 'text-blue': autopilotSettings.dynamicIndexing.automaticallyIndexLinks }"
                    ></div>
                    <div
                    class="toggle-circle absolute bg-white w-5 h-5 rounded-full shadow inset-y-0 left-0"
                    :class="{ 'translate-x-full': autopilotSettings.dynamicIndexing.automaticallyIndexLinks }"
                    ></div>
                  </div>
                  <span class="ml-3 text-gray-700 font-medium" :class="{ 'text-blue-600': autopilotSettings.dynamicIndexing.automaticallyIndexLinks }">
                    {{ autopilotSettings.dynamicIndexing.automaticallyIndexLinks ? 'Enabled' : 'Disabled' }}
                  </span>
                </label>
              </div>
              <div class="flex flex-col sm:flex-row items-start sm:items-center">
                <label class="font-medium text-gray-700 pt-2 block w-full sm:w-40 text-left sm:pr-4">Max Auto-Deployed Links</label>
                <div class="flex items-center w-full sm:flex-1">
                  <input
                  type="range"
                  v-model="autopilotSettings.dynamicIndexing.maxAutoDeployedLinks"
                  min="0"
                  :max="autopilotSettings.dynamicIndexing.maxAutoDeployedLinksMax"
                  class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer range-sm"
                  />
                  <input
                  type="number"
                  v-model="autopilotSettings.dynamicIndexing.maxAutoDeployedLinks"
                  class="ml-3 w-20 border border-gray-300 rounded-md p-2 text-base leading-normal box-border text-center"
                  placeholder="e.g., 500"
                  min="0"
                  :max="autopilotSettings.dynamicIndexing.maxAutoDeployedLinksMax"
                  />
                </div>
              </div>
            </div>
          </div>
          
          <!-- Info message at the bottom -->
          <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-lg flex items-center mt-6">
            <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
            </svg>
            <p class="text-sm">Up to 29,359 AI Quota points can be consumed during the next Autopilot process scheduled for July 29, 2025.</p>
          </div>
         </div>
        </div>
      </div>
    </div>
    
    <!-- Crawl Parameters Section -->
    <div class="w-full flex flex-col sm:flex-row items-start sm:items-stretch sm:pl-12 pt-4 pb-4">
      <!-- Left column for the "Crawl Parameters" heading and description -->
      <div class="w-full sm:w-2/5 pr-8 text-left mb-4 sm:mb-0">
        <label class="font-medium text-gray-700 pt-0 block text-base sm:text-lg">Crawl Parameters</label>
        <p class="text-sm text-gray-600 mt-1">Manage future site crawls effectively.</p>
      </div>
      
      <!-- Right column for Crawl Parameters fields -->
      <div class="w-full sm:w-3/5">
        <div class="space-y-4">
          <!-- User Agent field -->
          <div class="flex flex-col sm:flex-row items-start sm:items-center">
            <label class="font-medium text-gray-700 pt-2 block w-full sm:w-40 text-left sm:pr-4">User Agent</label>
            <CustomDropdown :triggerText="crawlSettings.userAgent || 'Searchchatlas'" class="w-full sm:flex-1">
              <template #content="{ close }">
                <div class="max-h-48 overflow-y-auto">
                  <div
                  v-for="agent in userAgentOptions"
                  :key="agent.value"
                  @click="selectUserAgent(agent, close)"
                  class="flex items-center px-4 py-2 hover:bg-gray-50 cursor-pointer"
                  >
                  <span class="text-md font-medium text-gray-900">{{ agent.name }}</span>
                </div>
              </div>
            </template>
          </CustomDropdown>
        </div>
        
        <!-- Crawl Frequency field -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center">
          <label class="font-medium text-gray-700 pt-2 block w-full sm:w-40 text-left sm:pr-4">Crawl Frequency</label>
          <CustomDropdown :triggerText="crawlSettings.crawlFrequency || 'Weekly'" class="w-full sm:flex-1">
            <template #content="{ close }">
              <div class="max-h-48 overflow-y-auto">
                <div
                v-for="frequency in crawlFrequencyOptions"
                :key="frequency.value"
                @click="selectCrawlFrequency(frequency, close)"
                class="flex items-center px-4 py-2 hover:bg-gray-50 cursor-pointer"
                >
                <span class="text-md font-medium text-gray-900">{{ frequency.name }}</span>
              </div>
            </div>
          </template>
        </CustomDropdown>
      </div>
      
      <!-- Pages to Crawl field -->
      <div class="flex flex-col sm:flex-row items-start sm:items-center">
        <label class="font-medium text-gray-700 pt-2 block w-full sm:w-40 text-left sm:pr-4">Pages to Crawl</label>
        <div class="flex items-center w-full sm:flex-1">
          <input
          type="range"
          v-model="crawlSettings.pagesToCrawl"
          min="0"
          max="1000"
          class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer range-sm"
          />
          <span class="ml-3 text-gray-700 font-medium whitespace-nowrap">Top</span>
          <input
          type="number"
          v-model="crawlSettings.pagesToCrawl"
          class="ml-2 w-20 border border-gray-300 rounded-md p-2 text-base leading-normal box-border text-center"
          min="0"
          max="1000"
          />
          <span class="ml-2 text-gray-700 font-medium whitespace-nowrap">pages</span>
        </div>
      </div>
      
      <!-- Crawl Speed field -->
      <div class="flex flex-col sm:flex-row items-start sm:items-center">
        <label class="font-medium text-gray-700 pt-2 block w-full sm:w-40 text-left sm:pr-4">Crawl Speed</label>
        <div class="flex items-center w-full sm:flex-1">
          <input
          type="number"
          v-model="crawlSettings.crawlSpeed"
          class="w-20 border border-gray-300 rounded-md p-2 text-base leading-normal box-border text-center"
          min="1"
          />
          <span class="ml-2 text-gray-700 font-medium">pages / second</span>
        </div>
      </div>
      
      <!-- Crawl Criteria field (Toggle) -->
      <div class="flex flex-col sm:flex-row items-start sm:items-center">
        <label class="font-medium text-gray-700 pt-2 block w-full sm:w-40 text-left sm:pr-4">Crawl Criteria</label>
        <label class="flex items-center cursor-pointer w-full sm:flex-1">
          <div class="relative">
            <input type="checkbox" v-model="crawlSettings.crawlCriteria" class="hidden" />
            <div
            class="toggle-bg bg-gray-200 border-2 border-gray-200 h-6 w-11 rounded-full"
            :class="{ 'text-blue': crawlSettings.crawlCriteria }"
            ></div>
            <div
            class="toggle-circle absolute bg-white w-5 h-5 rounded-full shadow inset-y-0 left-0"
            :class="{ 'translate-x-full': crawlSettings.crawlCriteria }"
            ></div>
          </div>
          <span class="ml-3 text-gray-700 font-medium" :class="{ 'text-blue-600': crawlSettings.crawlCriteria }">
            {{ crawlSettings.crawlCriteria ? 'Respect robots.txt' : 'Ignore robots.txt' }}
          </span>
        </label>
      </div>
      
      <!-- JS Rendering field (Toggle) -->
      <div class="flex flex-col sm:flex-row items-start sm:items-center">
        <label class="font-medium text-gray-700 pt-2 block w-full sm:w-40 text-left sm:pr-4">JS Rendering</label>
        <label class="flex items-center cursor-pointer w-full sm:flex-1">
          <div class="relative">
            <input type="checkbox" v-model="crawlSettings.jsRendering" class="hidden" />
            <div
            class="toggle-bg bg-gray-200 border-2 border-gray-200 h-6 w-11 rounded-full"
            :class="{ 'text-blue': crawlSettings.jsRendering }"
            ></div>
            <div
            class="toggle-circle absolute bg-white w-5 h-5 rounded-full shadow inset-y-0 left-0"
            :class="{ 'translate-x-full': crawlSettings.jsRendering }"
            ></div>
          </div>
          <span class="ml-3 text-gray-700 font-medium" :class="{ 'text-blue-600': crawlSettings.jsRendering }">
            {{ crawlSettings.jsRendering ? 'Enabled' : 'Disabled' }}
          </span>
        </label>
      </div>
      
      <!-- URL Exclusion conditions -->
      <div class="pt-4 w-full">
        <h3 class="font-semibold text-gray-800 mb-2 flex items-center">
          URL Exclusion conditions
          <span class="ml-2 px-2 py-1 text-xs font-medium text-blue-800 bg-blue-100 rounded-full">Beta</span>
        </h3>
        <div class="space-y-3">
          <div v-for="(condition, index) in crawlSettings.urlExclusionConditions" :key="index" class="flex flex-col space-y-2">
            <div class="flex items-center space-x-2">
              <CustomDropdown :triggerText="condition.type" class="w-32">
                <template #content="{ close }">
                  <div class="max-h-48 overflow-y-auto">
                    <div
                    v-for="typeOption in urlExclusionTypes"
                    :key="typeOption"
                    @click="selectUrlExclusionType(index, typeOption, close)"
                    class="flex items-center px-4 py-2 hover:bg-gray-50 cursor-pointer"
                    >
                    <span class="text-md font-medium text-gray-900">{{ typeOption }}</span>
                  </div>
                </div>
              </template>
            </CustomDropdown>
            <CustomDropdown :triggerText="condition.match" class="w-32">
              <template #content="{ close }">
                <div class="max-h-48 overflow-y-auto">
                  <div
                  v-for="matchOption in urlExclusionMatches"
                  :key="matchOption"
                  @click="selectUrlExclusionMatch(index, matchOption, close)"
                  class="flex items-center px-4 py-2 hover:bg-gray-50 cursor-pointer"
                  >
                  <span class="text-md font-medium text-gray-900">{{ matchOption }}</span>
                </div>
              </div>
            </template>
          </CustomDropdown>
        </div>
        <div class="flex items-center w-full space-x-2">
          <input
          type="text"
          v-model="condition.value"
          class="flex-1 border border-gray-300 rounded-md p-2 text-base leading-normal box-border"
          placeholder="Type here e.g /blog/..."
          />
          <button @click.prevent="removeUrlExclusionCondition(index)" class="p-2 text-gray-500 hover:text-red-500">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm6 0a1 1 0 11-2 0v6a1 1 0 112 0V8z" clip-rule="evenodd"></path>
            </svg>
          </button>
        </div>
      </div>
      <button @click.prevent="addUrlExclusionCondition" class="text-blue-600 hover:text-blue-800 flex items-center text-sm font-medium">
        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"></path>
        </svg>
        Add condition
      </button>
    </div>
  </div>
</div>
</div>
</div>
</div>
</div>
<!-- MY AIO Pixel Integration Section -->
<div v-show="currentTab === 1" class="space-y-0 p-4">
  
  <ul class="px-4 py-0 rounded-lg space-y-4 list-disc list-inside">
    <li>
      <span class="text-sm font-medium underline text-blue-800">Read the <a href="#" class="text-blue-600 ">Installation guide</a></span>
    </li>
    <li>
      <span class="text-sm mt-1">
        The script should be accessible on all pages of your site. This script is compatible with all
        <span class="font-bold">JavaScript frameworks and libraries</span>, as well as platforms like
        <span class="font-bold">WordPress</span> and <span class="font-bold">Shopify</span>. This can be achieved by adding it to the
        <span class="font-mono text-purple-700">&lt;head&gt;</span> tag of your template.
      </span>
    </li>
  </ul>
  
  <div class="bg-gray-50 border border-gray-200 p-4 rounded-lg mt-4">
    <div class="flex items-center space-x-4 mb-4">
      <span class="font-medium text-gray-900">Platform :</span>
      <div class="flex space-x-4">
        <span
        v-for="platformOption in platformOptions"
        :key="platformOption.value"
        @click="selectedPlatform = platformOption.value"
        :class="{
          'text-blue-600 font-semibold': selectedPlatform === platformOption.value,
          'text-gray-700 hover:text-blue-500 cursor-pointer': selectedPlatform !== platformOption.value
        }"
        class="text-sm transition-colors duration-200"
        >
        {{ platformOption.name }}
      </span>
    </div>
  </div>    
  
  <div v-if="selectedPlatform === 'wordpress'">
    <p class="font-semibold text-gray-800">
      Install our WordPress plugin at:
      <a href="https://wordpress.org/plugins/metasync/" target="_blank" class="text-blue-600 hover:underline">
        https://wordpress.org/plugins/metasync/
      </a>
    </p>
    <p class="text-sm text-gray-700">After installing our plugin, follow these steps:</p>
    <ol class="list-decimal list-inside text-sm text-gray-700 space-y-1">
      <li>Click on the Metasync plugin in the left-hand menu.</li>
      <li>Navigate to <span class="font-medium">General Settings</span>.</li>
      <li>Check the <span class="font-medium">Enable MY AIO</span> option.</li>
      <li>Paste the MY AIO UUID: <span class="font-mono text-purple-700">{{ myAioUuid }}</span></li>
    </ol>
  </div>
  
  <div v-else-if="['custom', 'shopify', 'webflow', 'wix', 'squarespace', 'clickfunnels', 'gtm'].includes(selectedPlatform)">
    <p class="font-semibold text-gray-800 mb-2">
      Installation Instructions for {{ selectedPlatform }}:
    </p>
    <p>Please embed the following script in the head section of your website:</p>
    <pre class="bg-gray-100 p-3 rounded-md mt-2 overflow-auto text-xs font-mono" v-text="customScriptDisplayCode"></pre>
  </div>
  
  <div v-else>
    <p>Instructions for {{ selectedPlatform }} will appear here.</p>
  </div>
  
  <div class="flex flex-col sm:flex-row items-center gap-3 mt-4">
    <button
    @click.prevent="copyCode"
    class="sm:w-auto bg-black text-white px-3 py-1.5 text-sm rounded-md font-medium hover:bg-gray-800 transition-colors duration-200 shadow-sm"
    >
    Copy Code
  </button> 
  <span
  @click.prevent="emailDeveloper"
  class="sm:w-auto text-gray-700 px-3 py-1.5 text-sm rounded-md font-medium hover:text-blue-600 transition-colors duration-200
                          flex items-center justify-center gap-2 cursor-pointer"
  >
  <svg class="w-4 h-4" viewBox="0 0 512 512">
    <path fill="currentColor" d="M64 112c-8.8 0-16 7.2-16 16l0 22.1L220.5 291.7c20.7 17 50.4 17 71.1 0L464 150.1l0-22.1c0-8.8-7.2-16-16-16L64 112zM48 212.2L48 384c0 8.8 7.2 16 16 16l384 0c8.8 0 16-7.2 16-16l0-171.8L322 328.8c-38.4 31.5-93.7 31.5-132 0L48 212.2zM0 128C0 92.7 28.7 64 64 64l384 0c35.3 0 64 28.7 64 64l0 256c0 35.3-28.7 64-64 64L64 448c-35.3 0-64-28.7-64-64L0 128z"/>
  </svg> 
  Email my developer 
</span>
</div>
</div>





<!-- Installation Status Message -->
<div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg flex items-center mt-6">
  <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
  </svg>
  <p class="text-sm">MY AIO SEO Pixel is not Installed. <a href="#" class="text-red-600 hover:underline">How to fix</a></p>
</div>
</div>

<div v-show="currentTab === 2" class="space-y-4">
  <div class="p-6 bg-white rounded-lg shadow">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">

      <!-- Left Section: Title and Description -->
      <div class="md:w-2/3">
        <h2 class="text-xl font-semibold mb-4">Experimental Hub Access</h2>
        <p class="text-gray-600">
          Unlock cutting-edge features and stay ahead of the competition. Enable experimental tools crafted with our unique approach, designed to give you an edge.
        </p>
      </div>

      <!-- Right Section: WILDFIRE Label and Toggle -->
      <div class="md:w-1/2 flex justify-between items-center mt-4 md:mt-0">
        <div class="flex items-center flex-nowrap gap-x-12">
          <!-- WILDFIRE Label -->
          <span class="text-lg font-medium text-gray-800 whitespace-nowrap">WILDFIRE :</span>

          <!-- Toggle Switch -->
          <label class="flex items-center cursor-pointer">
            <div class="relative">
              <input type="checkbox" v-model="experimentalSettings.wildfireActive" class="hidden" />
              <div
                class="toggle-bg bg-gray-200 border-2 border-gray-200 h-6 w-11 rounded-full transition-colors duration-300"
                :class="{ 'bg-blue-600 border-blue-600': experimentalSettings.wildfireActive }"
              ></div>
              <div
                class="toggle-circle absolute bg-white w-5 h-5 rounded-full shadow inset-y-0 left-0 transition-transform duration-300"
                :class="{ 'translate-x-full': experimentalSettings.wildfireActive }"
              ></div>
            </div>
            <span class="ml-3 font-medium whitespace-nowrap" :class="experimentalSettings.wildfireActive ? 'text-blue-600' : 'text-gray-700'">
              {{ experimentalSettings.wildfireActive ? 'Active' : 'Inactive' }}
            </span>
          </label>
        </div>
      </div>

    </div>
  </div>
</div>



</div>
</form>
<template #footer>
  <div class="flex justify-end gap-3 items-center w-full  px-8">
    
    <button @click="emitClose" class="px-6 py-2 rounded-lg bg-gray-100 text-gray-700 font-medium text-base">Cancel</button>
    <button @click="updateSettings" class="px-7 py-2 rounded-lg bg-blue-600 text-white font-semibold text-base hover:bg-blue-700 transition">Update settings</button>
    <button
    v-if="currentTab < tabs.length - 1"
    @click="nextStep"
    class="px-7 py-2 rounded-lg bg-blue-600 text-white font-semibold text-base hover:bg-blue-700 transition"
    >
    Continue
  </button>
</div>
</template>
</Modal>
</template>

<script setup>
import { ref,reactive,computed } from 'vue'
import CustomDropdown from './CustomDropdown.vue'



import Modal from './Modal.vue'
const currentTab = ref(0);

const props = defineProps({
  modelValue: Boolean,
})
const emit = defineEmits(['update:modelValue', 'update-settings']);

const modalImage=ref(null);

function emitClose() {
  emit('update:modelValue', false)
}


const aiSettings = reactive({
  aiModel: 'Automatic Detection',
  language: 'Automatic Detection',
  enforceBranding: 'Enabled in 0 categories',
  additionalInstructions: '',
});


const autopilotSettings = reactive({
  enabled: false,
  scheduleDays: 7,
  aiQuota: 0,
  technicalFixes: {
    titleTags: { label: 'Title Tags', value: 0, max: 10000, autoDeploy: false, min: 0 },
    metaDescriptions: { label: 'Meta Descriptions', value: 0, max: 10000, autoDeploy:false, min: 0 },
    metaKeywords: { label: 'Meta Keywords', value: 0, max: 10000, autoDeploy: false, min: 0 },
    missingHeadings: { label: 'Missing Headings', value: 0, max: 10000, autoDeploy: false, min: 0 },
    headingsLength: { label: 'Headings Length', value: 0, max: 10000, autoDeploy: false, min: 0 },
    openGraphs: { label: 'Open Graphs', value: 0, max: 10000, autoDeploy: false, min: 0 },
    twitterCards: { label: 'Twitter Cards', value: 0, max: 10000, autoDeploy: false, min: 0 },
    missingImageAlt: { label: 'Missing Image Alt', value: 0, max: 10000, autoDeploy: false, min: 0 },
  },
  contentOptimizations: {
    internalLinkSuggestions: { label: 'Internal Link Suggestions', value: 0, max: 1000, autoDeploy: true, min: 0 },
    semanticAnalysis: { label: 'Semantic Analysis and Knowledge Based Trust', value: 0, max: 1000, autoDeploy: false, min: 0 },
  },
  topicalMaps: {
    aiGeneratedArticles: { label: 'AI Generated Articles', value: 0, max: 100, autoDeploy: false, min: 0 },
  },
  gbpOptimization: {
    posts: { label: 'Posts', value: 0, max: 100, autoDeploy: false, min: 0 },
    questionAnswerSuggestions: { label: 'Question & Answer Suggestions', value: 0, max: 100, autoDeploy: false, min: 0 },
    unansweredReviews: { label: 'Unanswered Reviews', value: 0, max: 100, autoDeploy: false, min: 0 },
  },
  authorityBuilding: {
    cloudStacks: { label: 'Cloud Stacks', value: 0, max: 100, autoDeploy: false, min: 0 },
    pressReleaseDistribution: { label: 'Press Release Distribution', value: 0, max: 100, autoDeploy: false, min: 0 },
  },
  dynamicIndexing: {
    automaticallyIndexLinks: false,
    maxAutoDeployedLinks: 0,
    maxAutoDeployedLinksMax: 1000,
  },
});


// Reactive state for Crawl Parameters settings
const crawlSettings = reactive({
  userAgent: 'Searchchatlas',
  crawlFrequency: 'Weekly',
  pagesToCrawl: 0, // Set to 0
  crawlSpeed: 5,
  crawlCriteria: true,
  jsRendering: false,
  urlExclusionConditions: [
  { type: 'Exclude', match: 'all URLs that Contains', value: '' },
  ],
});

const platformOptions = ref([
{ name: 'WordPress', value: 'wordpress' },
{ name: 'Shopify', value: 'shopify' },
{ name: 'Webflow', value: 'webflow' },
{ name: 'Wix', value: 'wix' },
{ name: 'Squarespace', value: 'squarespace' },
{ name: 'Clickfunnels', value: 'clickfunnels' },
{ name: 'GTM', value: 'gtm' },
{ name: 'Custom', value: 'custom' },
]);


const aiModels = ref([
{ name: 'Automatic Detection', value: 'auto' },
{ name: 'Model A', value: 'modelA' },
{ name: 'Model B', value: 'modelB' },
]);

function updateSettings() {
  // emit('update-settings', {
    //   frequency: frequency.value,
    //   startDate: startDateType.value === 'today' ? new Date().toISOString().slice(0, 10) : futureDate.value,
    //   writingTips: writingTips.value,
    //   approval: approvalEnabled.value ? approvalType.value : null,
    // })
    emitClose()
  }
  
  
  
  
  
  const knowledgeData = reactive({
    businessLanguage: '',
    socialProfiles: {
      googleBusiness: '',
      twitter: '',
      facebook: '',
      youtube: '',
      instagram: '',
      linkedin: '',
      pinterest: '',
      crunchbase: '',
      trustpilot: '',
      googlePlay: '',
      appleStore: '',
      yelp: '',
      yellowpages: '',
      wikipedia: '',
      foursquare: '',
      bbb: '',
      tripadvisor: '',
      tiktok: '',
      dnb: '',
      youtubeUrl: '',
    }
  })
  
  
  
  const socialLinks = {
    googleBusiness: { label: 'Google Business Profile URL' },
    twitter: { label: 'Twitter URL' },
    facebook: { label: 'Facebook URL' },
    youtube: { label: 'Youtube URL' },
    instagram: { label: 'Instagram URL' },
    linkedin: { label: 'LinkedIn URL' },
    pinterest: { label: 'Pinterest URL' },
    crunchbase: { label: 'Crunchbase URL' },
    trustpilot: { label: 'Trustpilot URL' },
    googlePlay: { label: 'Google Play URL' },
    appleStore: { label: 'App Store URL' },
    yelp: { label: 'Yelp URL' },
    yellowpages: { label: 'YellowPages URL' },
    wikipedia: { label: 'Wikipedia URL' },
    foursquare: { label: 'Foursquare URL' },
    bbb: { label: 'BBB URL' },
    tripadvisor: { label: 'Tripadvisor URL' },
    tiktok: { label: 'TikTok URL' },
    dnb: { label: 'DnB URL' }
  }
  
  
  // Reactive state for MY AIO Pixel Integration
  // Reactive state for MY AIO Pixel Integration
  const myAioUuid = ref('e614ed33-894c-442f-a987-a941c5eec2c8');
  
  // Computed property to display the script code safely
  const customScriptDisplayCode = computed(() => {
    // This is the actual script string to be displayed as text
    return `<script nowrocket nitro-exclude type="text/javascript" id="sa-dynamic-optimization" data-uuid="${myAioUuid.value}" src="data:text/javascript;base64,dmFyIEhJbmljbmlwdCA9IHRyYWNraW5nLm9wZXJhdGlvbnMuSW5pdGlhbGl6ZSh7ImRhdGEiOiJkYXRhIn0pOw=="><\/script>`;
  });
  
  
  const selectedPlatform = ref('wordpress'); // Default selected platform
  
  
  // New: Data for Experimental Hub
  const experimentalSettings = reactive({
    wildfireActive: false // Default state for the toggle
  });
  
  function selectKnowledgeLanguage(language, closeDropdown) {
    knowledgeData.businessLanguage = language.code
    closeDropdown()
  }
  
  const tabs = ref([
  {
    name: 'MY AIO Settings',
    icon: 'information'
  },
  {
    name: 'MY AIO Pixel Integration',
    icon: 'information'
  },
  {
    name: 'Experimental Hub',
    icon: 'information'
  },
  
  ])
  
  
  const languages = ref([
  {
    code: 'auto',
    name: 'Automatic Detection',
    flag: '🌐'
  },
  {
    code: 'en',
    name: 'English',
    flag: '🇺🇸'
  },
  {
    code: 'es',
    name: 'Spanish',
    flag: '🇪🇸'
  },
  {
    code: 'fr',
    name: 'French',
    flag: '🇫🇷'
  },
  {
    code: 'de',
    name: 'German',
    flag: '🇩🇪'
  },
  {
    code: 'it',
    name: 'Italian',
    flag: '🇮🇹'
  },
  {
    code: 'pt',
    name: 'Portuguese',
    flag: '🇵🇹'
  },
  {
    code: 'zh',
    name: 'Chinese',
    flag: '🇨🇳'
  },
  {
    code: 'ja',
    name: 'Japanese',
    flag: '🇯🇵'
  },
  {
    code: 'ar',
    name: 'Arabic',
    flag: '🇸🇦'
  }
  ])
  
  const sites = ref([
  {
    id: 1,
    name: 'allcitycloset.com',
    url: 'https://allcitycloset.com',
    urlLabel: 'Open in MY AIO'
  },
  {
    id: 2,
    name: 'hydra-blade.com',
    url: 'https://hydra-blade.com',
    urlLabel: 'Open in MY AIO'
  },
  {
    id: 3,
    name: 'travelingtarts.com',
    url: 'https://travelingtarts.com',
    urlLabel: 'Open in MY AIO'
  },
  {
    id: 4,
    name: 'blackstone71.com',
    url: 'https://blackstone71.com',
    urlLabel: 'Open in MY AIO'
  },
  {
    id: 5,
    name: 'speedygarageservices.com',
    url: 'https://speedygarageservices.com',
    urlLabel: 'Open in MY AIO'
  }
  ])
  
  const showAddPageFields = ref(false)
  
  const pageUrl = ref('')
  const pageKeywords = ref('')
  const addedPages = ref([])
  
  
  const phonePrefixes = ref([
  { name: 'United States', code: 'US', dial_code: '+1', flag: '🇺🇸' },
  { name: 'United Kingdom', code: 'GB', dial_code: '+44', flag: '🇬🇧' },
  { name: 'Canada', code: 'CA', dial_code: '+1', flag: '🇨🇦' },
  { name: 'Germany', code: 'DE', dial_code: '+49', flag: '🇩🇪' },
  { name: 'France', code: 'FR', dial_code: '+33', flag: '🇫🇷' },
  { name: 'India', code: 'IN', dial_code: '+91', flag: '🇮🇳' },
  { name: 'Pakistan', code: 'PK', dial_code: '+92', flag: '🇵🇰' },
  { name: 'Australia', code: 'AU', dial_code: '+61', flag: '🇦🇺' },
  { name: 'China', code: 'CN', dial_code: '+86', flag: '🇨🇳' },
  { name: 'Japan', code: 'JP', dial_code: '+81', flag: '🇯🇵' },
  ])
  
  function nextStep() {
    if (currentTab.value < tabs.value.length - 1) {
      currentTab.value += 1
    }
  }
  
  
  function addPage() {
    if (!pageUrl.value || !pageKeywords.value) return
    
    addedPages.value.push({
      url: pageUrl.value,
      keyword: pageKeywords.value,
      source: 'Manual'
    })
    
    pageUrl.value = ''
    pageKeywords.value = ''
    showAddPageFields.value = false
  } 
  
  const youtubeUrls = ref([])
  
  const addField = () => {
    youtubeUrls.value.push('')
  }
  
  const removeField = (index) => {
    youtubeUrls.value.splice(index, 1)
  }
  
  
  
  const logoInput = ref(null)
  const imagesInput = ref(null)
  
  const logoPreview = ref(null)
  const images = ref([])
  
  const triggerLogoInput = () => logoInput.value.click()
  const triggerImagesInput = () => imagesInput.value.click()
  
  const handleLogoUpload = (event) => {
    const file = event.target.files[0]
    if (file && file.size <= 2 * 1024 * 1024) {
      logoPreview.value = URL.createObjectURL(file)
    } else {
      alert('Logo must be under 2MB')
    }
  }
  
  const handleImagesUpload = (event) => {
    const selected = Array.from(event.target.files)
    const valid = selected.filter(file => file.size <= 2 * 1024 * 1024)
    if (images.value.length + valid.length <= 10) {
      images.value.push(...valid.map(file => ({
        file,
        preview: URL.createObjectURL(file)
      })))
    } else {
      alert('Maximum 10 images allowed, each up to 2MB.')
    }
  }
  
  const removeLogo = () => {
    logoPreview.value = null
  }
  
  const removeImage = (index) => {
    images.value.splice(index, 1)
  }
  
  const viewImage = (src) => {
    window.open(src, '_blank')
  }
  
  
  
  const selectUserAgent = (agent, closeDropdown) => {
    crawlSettings.userAgent = agent.name;
    closeDropdown();
  };
  
  const selectCrawlFrequency = (frequency, closeDropdown) => {
    crawlSettings.crawlFrequency = frequency.name;
    closeDropdown();
  };
  
  const addUrlExclusionCondition = () => {
    crawlSettings.urlExclusionConditions.push({ type: 'Exclude', match: 'all URLs that Contains', value: '' });
  };
  
  const removeUrlExclusionCondition = (index) => {
    crawlSettings.urlExclusionConditions.splice(index, 1);
  };
  
  const selectUrlExclusionType = (index, typeOption, closeDropdown) => {
    crawlSettings.urlExclusionConditions[index].type = typeOption;
    closeDropdown();
  };
  
  const selectUrlExclusionMatch = (index, matchOption, closeDropdown) => {
    crawlSettings.urlExclusionConditions[index].match = matchOption;
    closeDropdown();
  };
  
  
  
  const copyUuid = () => {
    // Use document.execCommand('copy') for clipboard operations in iframes
    const el = document.createElement('textarea');
    el.value = myAioUuid.value;
    document.body.appendChild(el);
    el.select();
    document.execCommand('copy');
    document.body.removeChild(el);
    alert('UUID copied to clipboard!'); // Replace with a custom message box if needed
  };
  
  const copyCode = () => {
    // This function copies the actual script string, not the displayed escaped version
    const codeSnippet = customScriptDisplayCode.value; // Use the computed property
    const el = document.createElement('textarea');
    el.value = codeSnippet;
    document.body.appendChild(el);
    el.select();
    document.execCommand('copy');
    document.body.removeChild(el);
    alert('Code copied to clipboard!'); // Replace with a custom message box if needed
  };
  
  const emailDeveloper = () => {
    const subject = encodeURIComponent('MY AIO Pixel Integration UUID');
    const body = encodeURIComponent(`Please install the MY AIO Pixel on our website. The UUID is: ${myAioUuid.value}`);
    window.location.href = `mailto:?subject=${subject}&body=${body}`;
  };
  
  
  const urlExclusionTypes = ref(['Exclude', 'Include']);
  const urlExclusionMatches = ref(['all URLs that Contains', 'all URLs that Exactly Matches']);
  
</script>

<style scoped>
  .text-blue{
    background-color:green;
  }


</style>
