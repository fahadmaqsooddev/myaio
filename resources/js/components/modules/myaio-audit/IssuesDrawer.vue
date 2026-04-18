<template>
  <!-- Modal Backdrop -->
  <Transition name="fade">
    <div v-if="isOpen" 
         class="fixed inset-0 bg-black bg-opacity-50 z-40"
         @click="$emit('close')"></div>
  </Transition>

  <!-- Modal Drawer -->
  <Transition name="slide">
    <div v-if="isOpen" 
         class="fixed right-0 top-0 h-full w-full max-w-7xl bg-[#131327] shadow-xl z-50 overflow-y-auto drawer-panel">
      <div class="h-full flex flex-col">
        <!-- Header -->
        <div class="border-b !border-gray-800 p-6">
          <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-100">Sitewide Issues</h2>
            <button @click="$emit('close')" 
                    class="text-gray-100 hover:text-gray-200 transition-colors">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
        </div>

        <!-- Content Area -->
        <div class="flex-grow overflow-hidden flex">
          <!-- Left Side - Category Navigation -->
          <div class="w-1/3 border-r !border-gray-800 overflow-y-auto bg-[#131327]">
            <div class="p-4">
              <div class="space-y-3">
                <div v-for="category in categories" :key="category.id"
                     @click="selectCategory(category)"
                     class="border !border-gray-800 rounded-lg cursor-pointer transition-all duration-200 overflow-hidden"
                     :class="category.id === activeCategory?.id ? 
                       'border-blue-500 bg-[#131327] shadow-md' : 
                       'border-gray-200 bg-[#131327] hover:border-gray-300 hover:shadow-sm'">
                  
                  <!-- Category Header -->
                  <div class="p-2">
                    <div class="flex items-center gap-3">
                      <div class="rounded-full p-2" :style="{ 
  backgroundColor: getCategoryFixed(category.id) ? 'rgba(31, 172, 71, 0.1)' : category.iconBg 
}">
                         <svg class="w-5 h-5" viewBox="0 0 512 512" :style="{ 
    color: getCategoryFixed(category.id) ? 'rgb(31, 172, 71)' : category.iconColor 
  }" fill="currentColor">
                          <path d="M17.1 292c-12.9-22.3-12.9-49.7 0-72L105.4 67.1c-12.9-22.3-36.6-36-62.4-36l-176.6 0c-25.7 0-49.5 13.7-62.4 36L494.9 220c12.9 22.3 12.9 49.7 0 72L406.6 444.9c-12.9 22.3-36.6 36-62.4 36l-176.6 0c-25.7 0-49.5-13.7-62.4-36L17.1 292zM232 344c0 13.3 10.7 24 24 24s24-10.7 24-24l0-64 64 0c13.3 0 24-10.7 24-24s-10.7-24-24-24l-64 0 0-64c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 64-64 0c-13.3 0-24 10.7-24 24s10.7 24 24 24l64 0 0 64z"/>
                        </svg>
                      </div>
                      <div class="flex-1">
                        <h3 class="text-sm font-semibold text-gray-100">{{ category.title }}</h3>
                        <!-- Issue Count Indicators -->
                        <div class="flex items-center gap-3 text-xs">
                          <div v-if="category.stats.warning > 0" class="flex items-center gap-1">
                            <svg class="w-3 h-3" viewBox="0 0 512 512" fill="#FF8536">
                              <path d="M248.4 84.3c1.6-2.7 4.5-4.3 7.6-4.3s6 1.6 7.6 4.3L461.9 410c1.4 2.3 2.1 4.9 2.1 7.5c0 8-6.5 14.5-14.5 14.5l-387 0c-8 0-14.5-6.5-14.5-14.5c0-2.7 .7-5.3 2.1-7.5L248.4 84.3zm-41-25L9.1 385c-6 9.8-9.1 21-9.1 32.5C0 452 28 480 62.5 480l387 0c34.5 0 62.5-28 62.5-62.5c0-11.5-3.2-22.7-9.1-32.5L304.6 59.3C294.3 42.4 275.9 32 256 32s-38.3 10.4-48.6 27.3zM288 368a32 32 0 1 0 -64 0 32 32 0 1 0 64 0zm-8-184c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 96c0 13.3 10.7 24 24 24s24-10.7 24-24l0-96z"/>
                            </svg>
                            <span class="text-gray-50">{{ category.stats.warning }}</span>
                          </div>
                          <div v-if="category.stats.info > 0" class="flex items-center gap-1">
                            <svg class="w-3 h-3" viewBox="0 0 512 512" fill="#34AEF3">
                              <path d="M256 48a208 208 0 1 1 0 416 208 208 0 1 1 0-416zm0 464A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336c-13.3 0-24 10.7-24 24s10.7 24 24 24l80 0c13.3 0 24-10.7 24-24s-10.7-24-24-24l-8 0 0-88c0-13.3-10.7-24-24-24l-48 0c-13.3 0-24 10.7-24 24s10.7 24 24 24l24 0 0 64-24 0zm40-144a32 32 0 1 0 0-64 32 32 0 1 0 0 64z"/>
                            </svg>
                            <span class="text-gray-50">{{ category.stats.info }}</span>
                          </div>
                          <div v-if="category.stats.success > 0" class="flex items-center gap-1">
                            <svg class="w-3 h-3" viewBox="0 0 512 512" fill="#1FAC47">
                              <path d="M256 48a208 208 0 1 1 0 416 208 208 0 1 1 0-416zm0 464A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-111 111-47-47c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l64 64c9.4 9.4 24.6 9.4 33.9 0L369 209z"/>
                            </svg>
                            <span class="text-gray-50">{{ category.stats.success }}</span>
                          </div>
                        </div>
                      </div>
                      
                      <!-- Health Score Badge -->
                      <div class="flex items-center justify-center">
                        <div class="flex items-center flex-column w-10 h-10 rounded-full"
     :style="{ 
       backgroundColor: getCategoryFixed(category.id) ? 'rgba(31, 172, 71, 0.1)' : category.iconBg 
     }">
                            <svg class="w-4 h-4 mt-1" viewBox="0 0 512 512" :style="{ 
    color: getCategoryFixed(category.id) ? 'rgb(31, 172, 71)' : category.iconColor 
  }" fill="currentColor">
                            <path d="M17.1 292c-12.9-22.3-12.9-49.7 0-72L105.4 67.1c-12.9-22.3-36.6-36-62.4-36l-176.6 0c-25.7 0-49.5 13.7-62.4 36L494.9 220c12.9 22.3 12.9 49.7 0 72L406.6 444.9c-12.9 22.3-36.6 36-62.4 36l-176.6 0c-25.7 0-49.5-13.7-62.4-36L17.1 292zM232 344c0 13.3 10.7 24 24 24s24-10.7 24-24l0-64 64 0c13.3 0 24-10.7 24-24s-10.7-24-24-24l-64 0 0-64c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 64-64 0c-13.3 0-24 10.7-24 24s10.7 24 24 24l64 0 0 64z"/>
                          </svg>
                          <div class="text-sm font-bold text-white">{{ category.healthScore }}</div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Right Side - Issues Details -->
          <div class="w-2/3 bg-bg-[#131327] overflow-y-auto">
            <div v-if="activeCategory" class="h-full flex flex-col">
              <!-- Selected Category Header -->
              <div class="p-6 border-b !border-gray-800 bg-[#131327]">
                <div class="flex items-center gap-4">
                  <div class="rounded-full p-3" :style="{ 
  backgroundColor: getCategoryFixed(activeCategory.id) ? 'rgba(31, 172, 71, 0.1)' : activeCategory.iconBg 
}">
                      <svg class="w-6 h-6" viewBox="0 0 512 512" :style="{ 
    color: getCategoryFixed(activeCategory.id) ? 'rgb(31, 172, 71)' : activeCategory.iconColor 
  }" fill="currentColor">
                      <path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/>
                    </svg>
                  </div>
                  <div class="flex-1">
                    <h3 class="text-xl font-semibold text-gray-100 urbanist-heading">{{ activeCategory.title }}</h3>
                    <div class="text-sm text-gray-500 mt-1">
                      {{ activeCategory.issuesCount }} issues found and {{ activeCategory.compliantCount }} compliant
                    </div>
                  </div>
                  <div class="flex items-center gap-3">
                    <!-- Fix Button for Robots.txt -->
                    <button v-if="activeCategory.id === 'robots_txt'" 
                            @click="handleRobotsFix" 
                            :disabled="isRobotsFixing || isRobotsFixed"
                            class="px-4 py-2 text-sm font-medium rounded-lg transition-colors relative"
                            :class="[
                              isRobotsFixed ? 
                                'bg-green-600 text-white cursor-not-allowed' :
                                isRobotsFixing ?
                                  'bg-blue-600 text-white cursor-not-allowed' :
                                  'bg-blue-600 text-white hover:bg-blue-700'
                            ]">
                      <!-- Loading spinner -->
                      <svg v-if="isRobotsFixing" 
                           class="animate-spin w-4 h-4 mr-2 inline-block" 
                           viewBox="0 0 24 24" 
                           fill="none">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" class="opacity-25"></circle>
                        <path fill="currentColor" class="opacity-75" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                      </svg>
                      
                      <!-- Success checkmark for fixed -->
                      <svg v-if="isRobotsFixed && !isRobotsFixing" 
                           class="w-4 h-4 mr-2 inline-block" 
                           viewBox="0 0 20 20" 
                           fill="currentColor">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                      </svg>
                      
                      <!-- Button text -->
                      <span>
                        {{ isRobotsFixing ? 'Fixing...' : 
                           isRobotsFixed ? 'Fixed' : 'Fix' }}
                      </span>
                    </button>

                    <!-- Fix Button for Sitemap XML -->
                    <button v-if="activeCategory.id === 'sitemap_xml'" 
                            @click="handleSitemapFix" 
                            :disabled="isSitemapFixing || isSitemapFixed"
                            class="px-4 py-2 text-sm font-medium rounded-lg transition-colors relative"
                            :class="[
                              isSitemapFixed ? 
                                'bg-green-600 text-white cursor-not-allowed' :
                                isSitemapFixing ?
                                  'bg-blue-600 text-white cursor-not-allowed' :
                                  'bg-blue-600 text-white hover:bg-blue-700'
                            ]">
                      <!-- Loading spinner -->
                      <svg v-if="isSitemapFixing" 
                           class="animate-spin w-4 h-4 mr-2 inline-block" 
                           viewBox="0 0 24 24" 
                           fill="none">
                        <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" class="opacity-25"></circle>
                        <path fill="currentColor" class="opacity-75" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                      </svg>
                      
                      <!-- Success checkmark for fixed -->
                      <svg v-if="isSitemapFixed && !isSitemapFixing" 
                           class="w-4 h-4 mr-2 inline-block" 
                           viewBox="0 0 20 20" 
                           fill="currentColor">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                      </svg>
                      
                      <!-- Button text -->
                      <span>
                        {{ isSitemapFixing ? 'Fixing...' : 
                           isSitemapFixed ? 'Fixed' : 'Fix' }}
                      </span>
                    </button>
                    
                 
                  </div>
                </div>

                <!-- Progress Bar -->
                <div class="w-96 h-2 bg-gray-200 rounded-full overflow-hidden mt-2 ml-5">
                  <div class="flex h-full">
                    <div v-if="activeCategory.progressBar.warning > 0" 
                         class="bg-orange-400 transition-all duration-500" 
                         :style="{ width: activeCategory.progressBar.warning + '%' }"></div>
                    <div v-if="activeCategory.progressBar.info > 0" 
                         class="bg-blue-400 transition-all duration-500" 
                         :style="{ width: activeCategory.progressBar.info + '%' }"></div>
                    <div v-if="activeCategory.progressBar.success > 0" 
                         class="bg-green-500 transition-all duration-500" 
                         :style="{ width: activeCategory.progressBar.success + '%' }"></div>
                  </div>
                </div>
              </div>

              <!-- Issues Table Header -->
              <div class="px-6 py-2 border-b !border-gray-800 bg-[#131327]">
                <div class="flex items-center">
                  <div class="flex-1 text-md font-semibold text-gray-600 uppercase tracking-wider urbanist-heading">
                    Issue
                  </div>
                  <div class="w-26 text-md font-semibold text-gray-600 uppercase tracking-wider text-center text-nowrap urbanist-heading">
                    Health Gain
                  </div>
                  <div class="w-40 text-md font-semibold text-gray-600 uppercase tracking-wider text-right urbanist-heading">
                    Actions
                  </div>
                </div>
              </div>

              <!-- Issues List -->
              <div class="flex-1 overflow-y-auto">
                <div v-for="issue in activeCategory.issues" :key="issue.id"
                     class="flex items-center px-6 py-3 border-b !border-gray-800 hover:bg-gray-800 transition-colors cursor-pointer">
                  
                  <!-- Issue Icon and Details -->
                  <div class="flex items-start gap-4 flex-1">
                    <div class="w-5 h-5 mt-1">
                      <svg v-if="issue.severity === 'warning'" class="w-5 h-5" viewBox="0 0 512 512" fill="#FF8536">
                        <path d="M248.4 84.3c1.6-2.7 4.5-4.3 7.6-4.3s6 1.6 7.6 4.3L461.9 410c1.4 2.3 2.1 4.9 2.1 7.5c0 8-6.5 14.5-14.5 14.5l-387 0c-8 0-14.5-6.5-14.5-14.5c0-2.7 .7-5.3 2.1-7.5L248.4 84.3zm-41-25L9.1 385c-6 9.8-9.1 21-9.1 32.5C0 452 28 480 62.5 480l387 0c34.5 0 62.5-28 62.5-62.5c0-11.5-3.2-22.7-9.1-32.5L304.6 59.3C294.3 42.4 275.9 32 256 32s-38.3 10.4-48.6 27.3zM288 368a32 32 0 1 0 -64 0 32 32 0 1 0 64 0zm-8-184c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 96c0 13.3 10.7 24 24 24s24-10.7 24-24l0-96z"/>
                      </svg>
                      <svg v-else-if="issue.severity === 'info'" class="w-5 h-5" viewBox="0 0 512 512" fill="#34AEF3">
                        <path d="M256 48a208 208 0 1 1 0 416 208 208 0 1 1 0-416zm0 464A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336c-13.3 0-24 10.7-24 24s10.7 24 24 24l80 0c13.3 0 24-10.7 24-24s-10.7-24-24-24l-8 0 0-88c0-13.3-10.7-24-24-24l-48 0c-13.3 0-24 10.7-24 24s10.7 24 24 24l24 0 0 64-24 0zm40-144a32 32 0 1 0 0-64 32 32 0 1 0 0 64z"/>
                      </svg>
                      <svg v-else class="w-3 h-3" viewBox="0 0 512 512" fill="#1FAC47">
                        <path d="M256 48a208 208 0 1 1 0 416 208 208 0 1 1 0-416zm0 464A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-111 111-47-47c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l64 64c9.4 9.4 24.6 9.4 33.9 0L369 209z"/>
                      </svg>
                    </div>
                    
                    <div class="flex-1 min-w-0">
                      <div class="text-sm font-medium text-gray-100 leading-tight mb-1">{{ issue.title }}</div>
                      <div class="text-sm text-gray-500 leading-relaxed">{{ issue.description }}</div>
                    </div>
                  </div>

                  <!-- Health Gain -->
                  <div class="w-24 text-center">
                    <div v-if="issue.healthGain" class="flex items-center justify-center text-green-600 text-sm font-medium">
                      <svg class="w-3 h-3 mr-1" viewBox="0 0 448 512" fill="currentColor">
                        <path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 144L48 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l144 0 0 144c0 17.7 14.3 32 32 32s32-14.3 32-32l0-144 144 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-144 0 0-144z"/>
                      </svg>
                      {{ issue.healthGain }}
                    </div>
                    <div v-else class="text-sm text-gray-400 font-medium">-</div>
                  </div>
                  
                  <!-- Actions -->
                  <div class="w-40 flex items-center justify-end gap-3">
        <!-- Hide actions for robots.txt and sitemap_xml categories -->
        <template v-if="activeCategory?.id !== 'robots_txt' && activeCategory?.id !== 'sitemap_xml'">
                      <button @click="ignoreIssue(issue)" 
                              class="p-2 hover:bg-gray-200 rounded-lg transition-colors group"
                              title="Ignore issue">
                      
                      </button>
                      <!-- Replace the existing button in IssuesDrawer.vue with this updated version: -->

                      <button @click="handleIssueAction(issue)"
                              :disabled="issue.isFixing || issue.isFixed"
                              class="px-4 py-2 text-sm font-medium rounded-lg transition-colors relative"
                              :class="[
                                issue.isFixed ? 
                                  'bg-green-600 text-white' :
                                  issue.severity === 'success' ? 
                                    'bg-gray-100 text-gray-700 hover:bg-gray-200 border border-gray-300' : 
                                    'bg-blue-600 text-white hover:bg-blue-700',
                                (issue.isFixing || issue.isFixed) ? 'opacity-75 cursor-not-allowed' : ''
                              ]">

                        <!-- Loading spinner -->
                        <svg v-if="issue.isFixing" 
                             class="animate-spin w-4 h-4 mr-2 inline-block" 
                             viewBox="0 0 24 24" 
                             fill="none">
                          <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" class="opacity-25"></circle>
                          <path fill="currentColor" class="opacity-75" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        
                        <!-- Success checkmark for fixed issues -->
                        <svg v-if="issue.isFixed && !issue.isFixing" 
                             class="w-4 h-4 mr-2 inline-block" 
                             viewBox="0 0 20 20" 
                             fill="currentColor">
                          <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                        
                        <!-- Button text with proper priority -->
                        <span>
                      {{ issue.isFixing ? 'Fixing...' : 
                         issue.isFixed ? 'Fixed' : 
                         issue.severity === 'success' ? 'Details' : 
                         activeCategory?.id === 'domain' ? 'How to fix' : 'Fix' }}
                        </span>
                      </button>
                    </template>
 
     
                  </div>
                </div>

                <!-- Empty state if no issues -->
                <div v-if="!activeCategory.issues || activeCategory.issues.length === 0" 
                     class="flex items-center justify-center py-16 text-gray-500">
                  <div class="text-center">
                    <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" viewBox="0 0 512 512" fill="currentColor">
                      <path d="M256 48a208 208 0 1 1 0 416 208 208 0 1 1 0-416zm0 464A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-111 111-47-47c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l64 64c9.4 9.4 24.6 9.4 33.9 0L369 209z"/>
                    </svg>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">All Clear!</h3>
                    <p class="text-sm text-gray-500">No issues found in this category</p>
                  </div>
                </div>
              </div>
            </div>

            <!-- Default state when no category selected -->
            <div v-else class="flex items-center justify-center h-full text-gray-500">
              <div class="text-center">
                <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" viewBox="0 0 512 512" fill="currentColor">
                  <path d="M256 0c4.6 0 9.2 1 13.4 2.9L457.7 82.8c22 9.3 38.4 31 38.3 57.2c-.5 99.2-41.3 280.7-213.6 363.2c-16.7 8-36.1 8-52.8 0C57.3 420.7 16.5 239.2 16 140c-.1-26.2 16.3-47.9 38.3-57.2L242.7 2.9C246.8 1 251.4 0 256 0z"/>
                </svg>
                <p class="text-lg font-medium text-gray-900 mb-2">Select a Category</p>
                <p class="text-sm text-gray-500">Choose a category from the left to view detailed issues</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </Transition>
</template>

<script>
import { useDomainAuditStore } from '../../../store/domainAudit'

export default {
  name: 'IssuesDrawer',
  props: {
    isOpen: {
      type: Boolean,
      default: false
    },
    initialCategory: {
      type: String,
      default: 'psi_issues'
    },
    categories: {
      type: Array,
      default: () => []
    }
  },
  emits: ['close', 'issue-action', 'ignore-issue', 'ignore-all', 'robots-fix', 'sitemap-fix'],
  
  setup() {
    const store = useDomainAuditStore()
    return { store }
  },
  
  data() {
    return {
      activeCategory: null,
      issuesState: {},
      // Remove local fixed states - use store instead
         isRobotsFixing: false,
    isSitemapFixing: false,
    }
  },
  
computed: {
  isRobotsFixed() {
    return this.store?.isIssueFixed('robots_txt')
  },
  
  isSitemapFixed() {
    return this.store?.isIssueFixed('sitemap_xml')
  }
},
  
 watch: {
  // open/close → set active cat from prop
  isOpen(newVal) {
    if (newVal) {
      this.activeCategory =
        this.categories.find(cat => cat.id === this.initialCategory) ||
        this.categories[0] ||
        null
      document.body.style.overflow = 'hidden'
    } else {
      document.body.style.overflow = 'auto'
    }
  },

  // parent changes initialCategory while open → follow it
  initialCategory(newVal) {
    if (newVal && this.isOpen) {
      this.activeCategory =
        this.categories.find(cat => cat.id === newVal) ||
        this.categories[0] ||
        null
    }
  },

  // categories array updated while open → re-select the intended one
  categories: {
    handler(newCategories) {
      if (this.isOpen && newCategories.length > 0) {
        this.activeCategory =
          newCategories.find(cat => cat.id === this.initialCategory) ||
          newCategories[0] ||
          null
      }
    },
    immediate: true
  },

  // keep your domain watcher too — just in the same object
  'store.currentDomainUrl'(newDomain, oldDomain) {
    if (newDomain && newDomain !== oldDomain) {
      this.store.loadFixedIssuesFromStorage()
      console.log('Domain changed, reloaded fixed issues for:', newDomain)
    }
  }
},


  
  methods: {
    selectCategory(category) {
      this.activeCategory = category;
    },

    handleIssueAction(issue) {
      this.$emit('issue-action', {
        action: issue.severity === 'success' ? 'details' : 'fix',
        issue: issue,
        category: this.activeCategory
      });
    },

    ignoreIssue(issue) {
      this.$emit('ignore-issue', {
        issue: issue,
        category: this.activeCategory
      });
    },

  getCategoryFixed(categoryId) {
    // Check if the specific category has been fixed
    if (categoryId === 'robots_txt') {
      return this.isRobotsFixed
    }
    if (categoryId === 'sitemap_xml') {
      return this.isSitemapFixed
    }
    
    return false
  },
  
   async handleRobotsFix() {
  console.log('Handling robots.txt fix in drawer...')
  
  if (this.isRobotsFixed) {
    console.log('Robots.txt already fixed, ignoring request')
    return
  }
  
  this.isRobotsFixing = true
  
  try {
    await new Promise((resolve, reject) => {
      this.$emit('robots-fix', {
        category: this.activeCategory,
        resolve,
        reject
      })
    })
    
    // Mark as fixed in the store (this automatically saves to localStorage)
    this.store.markIssueAsFixed('robots_txt', 'robots_api')
    console.log('Robots fix completed successfully')
    
  } catch (error) {
    console.error('Robots.txt fix failed:', error)
    throw error
  } finally {
    this.isRobotsFixing = false
  }
},
    
async handleSitemapFix() {
  console.log('Handling sitemap XML fix in drawer...')
  
  if (this.isSitemapFixed) {
    console.log('Sitemap XML already fixed, ignoring request')
    return
  }
  
  this.isSitemapFixing = true
  
  try {
    await new Promise((resolve, reject) => {
      this.$emit('sitemap-fix', {
        category: this.activeCategory,
        resolve,
        reject
      })
    })
    
    // Mark as fixed in the store (this automatically saves to localStorage)
    this.store.markIssueAsFixed('sitemap_xml', 'sitemap_api')
    console.log('Sitemap fix completed successfully')
    
  } catch (error) {
    console.error('Sitemap XML fix failed:', error)
    throw error
  } finally {
    this.isSitemapFixing = false
  }
}
  },
  mounted() {
  document.body.style.overflow = 'hidden';
  
  // Load fixed issues from localStorage when component mounts
  if (this.store && this.store.currentDomainUrl) {
    this.store.loadFixedIssuesFromStorage();
    console.log('Loaded fixed issues from storage');
  }
  
  if (this.categories.length > 0 && !this.activeCategory) {
    this.selectCategory(this.categories[0]);
  }
},
  beforeUnmount() {
    document.body.style.overflow = 'auto';
  }
}
</script>

<style scoped>
/* Transition styles */
.fade-enter-active, .fade-leave-active {
  transition: opacity 600ms ease;
}

.fade-enter-from, .fade-leave-to {
  opacity: 0;
}

/* Drawer panel positioning */
.drawer-panel {
  transform: translateX(0);
}

/* Slide animation - SEPARATE enter and leave for better control */
.slide-enter-active {
  transition: transform 800ms cubic-bezier(0.16, 1, 0.3, 1);
}

.slide-leave-active {
  transition: transform 500ms cubic-bezier(0.4, 0, 1, 1);
}

.slide-enter-from {
  transform: translateX(100%);
}

.slide-leave-to {
  transform: translateX(100%);
}

/* Force hardware acceleration for smoother animations */
.drawer-panel {
  will-change: transform;
  backface-visibility: hidden;
  transform: translate3d(0, 0, 0);
}

/* Custom scrollbar */
.overflow-y-auto::-webkit-scrollbar {
  width: 6px;
}

.overflow-y-auto::-webkit-scrollbar-track {
  background: #f1f5f9;
  border-radius: 3px;
}

.overflow-y-auto::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 3px;
}

.overflow-y-auto::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}

/* Responsive adjustments */
@media (max-width: 1200px) {
  .max-w-7xl {
    max-width: 90%;
  }
}

@media (max-width: 768px) {
  .max-w-7xl {
    max-width: 95%;
  }
  
  .w-1\/3 {
    width: 40%;
  }
  
  .w-2\/3 {
    width: 60%;
  }
}
</style>