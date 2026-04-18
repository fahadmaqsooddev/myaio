<template>
  <div class=" min-h-screen pl-2 pt-2 pr-3" :style="{background: colors.base}">
    <div class="rounded-xl text-white px-4 py-3 min-h-screen" :style="{background: colors.primary}">
      <div class="max-w-md mx-auto">
        <!-- Tab Navigation -->
        <div class="flex mb-6">
          <button
            class="flex-1 py-3 px-6 rounded-l-lg font-medium"
            :style="activeTab === 'insights' ? {background:colors.white1 , color:colors.secondary } : { color:colors.white1 , background:colors.secondary }"
            @click="activeTab = 'insights'"
          >
            Insights
          </button>
          <button
            class="flex-1 py-3 px-6 rounded-r-lg font-medium"
            :style="activeTab === 'refiners' ? {background:colors.white1 , color:colors.secondary } : { color:colors.white1 , background:colors.secondary }"
            @click="activeTab = 'refiners'"
          >
            Refiners
          </button>
        </div>

        <!-- Insights Section -->
        <div v-if="activeTab === 'insights'">
          <!-- Score Section -->
          <div class="mb-8">
            <div class="flex items-center gap-2 mb-4">
              <h2 class="text-lg font-medium">Score</h2>

              <!-- Icon with tooltip -->
              <div class="relative flex items-center group">
                <svg class="w-4 h-4 -mt-2 text-gray-100 cursor-pointer" 
                    fill="currentColor" viewBox="0 0 512 512">
                  <path d="M256 48a208 208 0 1 1 0 416 208 208 0 1 1 0-416zm0 464A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336c-13.3 0-24 10.7-24 24s10.7 24 24 24l80 0c13.3 0 24-10.7 24-24s-10.7-24-24-24l-8 0 0-88c0-13.3-10.7-24-24-24l-48 0c-13.3 0-24 10.7-24 24s10.7 24 24 24l24 0 0 64-24 0zm40-144a32 32 0 1 0 0-64 32 32 0 1 0 0 64z"/>
                </svg>

                <!-- Tooltip -->
                <div class="absolute left-20 top-full mt-2 -translate-x-1/2 w-64 
                           text-gray-100 text-sm rounded-lg shadow-lg p-3 
                            opacity-0 pointer-events-none 
                            group-hover:opacity-100 group-hover:pointer-events-auto 
                            transition-opacity duration-200 z-10"  
                      :class="[`bg-[${colors.blue}]`]"
                >
                  Content Score reflects the semantic quality and search relevance of your article 
                  across key SEO factors like hierarchy, factuality, information gain, and authority. 
                  Scores range from 1 to 100, with higher values indicating stronger alignment with 
                  ranking signals.
                </div>
              </div>
            </div>
          </div>
          <!-- Metrics Grid -->
          <div class="grid grid-cols-1 gap-4 mb-8" v-if="metrics">
            <div
              v-for="(metric, index) in metrics"
              :key="metric.name"
              class="text-center"
            >
              <!-- Metric Name with Info Icon -->
              <div class="flex items-center justify-center gap-1 mb-2">
                <h3 class="text-lg text-nowrap text-gray-300 align-middle"><b>{{ metric.name }}</b></h3>
                <svg 
                  class="w-4 h-4 -mt-2 align-middle text-gray-500 cursor-pointer hover:text-gray-400 transition-colors"
                  fill="currentColor" 
                  viewBox="0 0 512 512"
                  @click="showTooltip(metric.name)"
                >
                  <path d="M256 48a208 208 0 1 1 0 416 208 208 0 1 1 0-416zm0 464A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336c-13.3 0-24 10.7-24 24s10.7 24 24 24l80 0c13.3 0 24-10.7 24-24s-10.7-24-24-24l-8 0 0-88c0-13.3-10.7-24-24-24l-48 0c-13.3 0-24 10.7-24 24s10.7 24 24 24l24 0 0 64-24 0zm40-144a32 32 0 1 0 0-64 32 32 0 1 0 0 64z"/>
                </svg>
              </div>
              
              <!-- Score -->
              <div class="text-md font-medium mb-2">
                {{ metric.animatedScore }} / 100
              </div>
              
              <!-- Progress Bar -->
              <div class="h-1.5 w-full bg-gray-800 rounded-full overflow-hidden">
                <div
                  class="h-full rounded-full transition-all duration-1000 ease-out"
                  :style="{
                    width: metric.animatedScore + '%',
                    background: 'linear-gradient(90deg, #E10C9A 0%, #2D8AF5 100%)'
                  }"
                ></div>
              </div>

            </div>
          </div>
          <div class="grid grid-cols-1 gap-4 mb-8" v-else>
            <div
              v-for="n in 1"
              :key="n"
              class="text-center animate-pulse"
            >
              <!-- Fake Metric Name -->
              <div class="h-5 w-24 bg-gray-600 rounded mx-auto mb-2"></div>

              <!-- Fake Score -->
              <div class="h-4 w-20 bg-gray-600 rounded mx-auto mb-2"></div>

              <!-- Fake Progress Bar -->
              <div class="w-full bg-gray-700 rounded-full h-1.5">
                <div class="h-1.5 bg-gray-600 rounded-full w-1/2"></div>
              </div>
            </div>
          </div>
          <div class="structureSection_k0kgF" v-if="optimizedData">
            <div class="structureHeaderContainer_B1GkW">
              <h3 class="structureHeader_n6VTv">Structure</h3>
              <div class="navigationButtonsContainer_MC9Lp">
                <button class="navigationButton_Cj72K" aria-label="Navigate left" tabindex="0" 
                    @click="scrollLeft"
                  >
                  <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="chevron-left"
                      class="svg-inline--fa fa-chevron-left navigationIcon_BAF0h" role="img"
                      xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"
                      style="color: rgb(255, 255, 255);">
                    <path fill="currentColor"
                          d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 
                            12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 
                            246.6 86.6c12.5-12.5 12.5-32.8 
                            0-45.3s-32.8-12.5-45.3 0l-192 192z">
                    </path>
                  </svg>
                </button>

                <button class="navigationButton_Cj72K" aria-label="Navigate right" tabindex="0"  @click="scrollRight">
                  <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="chevron-right"
                      class="svg-inline--fa fa-chevron-right navigationIcon_BAF0h" role="img"
                      xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"
                      style="color: rgb(255, 255, 255);">
                    <path fill="currentColor"
                          d="M310.6 233.4c12.5 12.5 12.5 32.8 
                            0 45.3l-192 192c-12.5 12.5-32.8 
                            12.5-45.3 0s-12.5-32.8 0-45.3L242.7 
                            256 73.4 86.6c-12.5-12.5-12.5-32.8 
                            0-45.3s32.8-12.5 45.3 0l192 192z">
                    </path>
                  </svg>
                </button>
              </div>
            </div>

            <div class="structureMetrics_x1j3P" ref="metricsContainer">
              <!-- WORDS -->
              <div class="metricCard_fAQsP" :style="{ backgroundColor: colors.secondary }">
                <div class="metricWrapper_ocETT">
                  <div class="flex justify-between flex-1 gap-4 items-center">
                    <div class="metricLabel_fH_0E">WORDS</div>
                    <svg class="w-5 h-5" viewBox="0 0 24 25" fill="none">
                      <path d="M7.5 12.6797L10.5 15.6797L16.5 9.67969M22 12.6797C22 18.2025 17.5228 22.6797 12 22.6797C6.47715 22.6797 2 18.2025 2 12.6797C2 7.15684 6.47715 2.67969 12 2.67969C17.5228 2.67969 22 7.15684 22 12.6797Z" stroke="#41EC23" stroke-opacity="0.8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                  </div>
                
                  <div class="metricValueContainer_v_i5j">
                    <div class="metricValue_jchNY">
                      <span class="mainValue_ARGA8">{{ optimizedData.word_count ?? 0 }}</span>
                    </div>
                    <!-- <div class="metricRange_QIS7o">900-2500</div> -->
                  </div>
                </div>
              </div>

              <!-- HEADINGS 1 -->
              <div class="metricCard_fAQsP" :style="{ backgroundColor: colors.secondary }">
                <div class="metricWrapper_ocETT">
                  <div class="flex justify-between flex-1 gap-2 items-center">
                    <div class="metricLabel_fH_0E whitespace-nowrap">HEADINGS 1</div>
                    <svg class="w-5 h-5" viewBox="0 0 24 25" fill="none">
                      <path d="M7.5 12.6797L10.5 15.6797L16.5 9.67969M22 12.6797C22 18.2025 17.5228 22.6797 12 22.6797C6.47715 22.6797 2 18.2025 2 12.6797C2 7.15684 6.47715 2.67969 12 2.67969C17.5228 2.67969 22 7.15684 22 12.6797Z" stroke="#41EC23" stroke-opacity="0.8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                  </div>
                  <div class="metricValueContainer_v_i5j">
                    <div class="metricValue_jchNY">
                      <span class="mainValue_ARGA8">{{ optimizedData.heading1_count ?? 0 }}</span>
                    </div>
                    <!-- <div class="metricRange_QIS7o">0-1</div> -->
                  </div>
                </div>
              </div>

              <!-- HEADINGS 2 -->
              <div class="metricCard_fAQsP" :style="{ backgroundColor: colors.secondary }">
                <div class="metricWrapper_ocETT">
                  <div class="flex justify-between flex-1 gap-2 items-center">
                    <div class="metricLabel_fH_0E whitespace-nowrap">HEADINGS 2</div>
                    <svg class="w-5 h-5" viewBox="0 0 24 25" fill="none">
                      <path d="M7.5 12.6797L10.5 15.6797L16.5 9.67969M22 12.6797C22 18.2025 17.5228 22.6797 12 22.6797C6.47715 22.6797 2 18.2025 2 12.6797C2 7.15684 6.47715 2.67969 12 2.67969C17.5228 2.67969 22 7.15684 22 12.6797Z" stroke="#41EC23" stroke-opacity="0.8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                  </div>
                  <div class="metricValueContainer_v_i5j">
                    <div class="metricValue_jchNY">
                      <span class="mainValue_ARGA8">{{ optimizedData.heading2_count ?? 0 }}</span>
                    </div>
                    <!-- <div class="metricRange_QIS7o">2-20</div> -->
                  </div>
                </div>
              </div>

              <!-- PARAGRAPHS -->
              <div class="metricCard_fAQsP" :style="{ backgroundColor: colors.secondary }">
                <div class="metricWrapper_ocETT">
                  <div class="flex justify-between flex-1 gap-2 items-center">
                    <div class="metricLabel_fH_0E whitespace-nowrap">PARAGRAPHS</div>
                    <svg class="w-5 h-5" viewBox="0 0 24 25" fill="none">
                      <path d="M7.5 12.6797L10.5 15.6797L16.5 9.67969M22 12.6797C22 18.2025 17.5228 22.6797 12 22.6797C6.47715 22.6797 2 18.2025 2 12.6797C2 7.15684 6.47715 2.67969 12 2.67969C17.5228 2.67969 22 7.15684 22 12.6797Z" stroke="#41EC23" stroke-opacity="0.8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                  </div>
                  <div class="metricValueContainer_v_i5j">
                    <div class="metricValue_jchNY">
                      <span class="mainValue_ARGA8">{{ optimizedData.paragraph_count ?? 0 }}</span>
                    </div>
                    <!-- <div class="metricRange_QIS7o">5-30</div> -->
                  </div>
                </div>
              </div>

              <!-- Sentence Count -->
              <div class="metricCard_fAQsP" :style="{ backgroundColor: colors.secondary }">
                <div class="metricWrapper_ocETT">
                  <div class="flex justify-between flex-1 gap-2 items-start">
                    <div class="metricLabel_fH_0E">Sentence Count</div>
                    <svg class="w-7 h-7 -mt-1" viewBox="0 0 24 25" fill="none">
                      <path d="M16 12.6797L12 8.67969M12 8.67969L8 12.6797M12 8.67969V16.6797M22 12.6797C22 18.2025 17.5228 22.6797 12 22.6797C6.47715 22.6797 2 18.2025 2 12.6797C2 7.15684 6.47715 2.67969 12 2.67969C17.5228 2.67969 22 7.15684 22 12.6797Z" stroke="#E31D1C" stroke-opacity="0.8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                  </div>
                  <div class="metricValueContainer_v_i5j">
                    <div class="metricValue_jchNY">
                      <span class="mainValue_ARGA8">{{ optimizedData.sentence_count ?? 0 }}</span>
                    </div>
                    <!-- <div class="metricRange_QIS7o">5-30</div> -->
                  </div>
                </div>
              </div>

              <!-- INTERNAL LINKS -->
              <!-- <div class="metricCard_fAQsP" :style="{ backgroundColor: colors.secondary }">
                <div class="metricWrapper_ocETT">
                  <div class="metricLabel_fH_0E">INTERNAL LINKS</div>
                  <div class="metricValueContainer_v_i5j">
                    <div class="metricValue_jchNY">
                      <span class="mainValue_ARGA8">{{ optimizedData.internal_links ?? 0 }}</span>
                      <div class="metricStatusIcon_C2HZv" style="background: rgb(255, 133, 54);">
                        <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="arrow-down"
                            class="svg-inline--fa fa-arrow-down" role="img"
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512"
                            color="#fff" font-size="14">
                          <path fill="currentColor"
                                d="M169.4 470.6c12.5 12.5 
                                  32.8 12.5 45.3 
                                  0l160-160c12.5-12.5 
                                  12.5-32.8 0-45.3s-32.8-12.5-45.3 
                                  0L224 370.8 224 64c0-17.7-14.3-32-32-32s-32 
                                  14.3-32 32l0 306.7L54.6 
                                  265.4c-12.5-12.5-32.8-12.5-45.3 
                                  0s-12.5 32.8 0 
                                  45.3l160 160z">
                          </path>
                        </svg>
                      </div>
                    </div>
                  </div>
                </div>
              </div> -->

              <!-- EXTERNAL LINKS -->
              <!-- <div class="ipCGYc">
              <div class="metricCard_fAQsP" :style="{ backgroundColor: colors.secondary }">
                <div class="metricWrapper_ocETT">
                  <div class="metricLabel_fH_0E">EXTERNAL LINKS</div>
                  <div class="metricValueContainer_v_i5j">
                    <div class="metricValue_jchNY">
                      <span class="mainValue_ARGA8">{{ optimizedData.external_links ?? 0 }}</span>
                      <div class="metricStatusIcon_C2HZv" style="background: rgb(31, 172, 71);">
                        <svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="check"
                            class="svg-inline--fa fa-check" role="img"
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512"
                            color="#fff" font-size="14">
                          <path fill="currentColor"
                                d="M438.6 105.4c12.5 
                                  12.5 12.5 32.8 0 
                                  45.3l-256 256c-12.5 
                                  12.5-32.8 12.5-45.3 
                                  0l-128-128c-12.5-12.5-12.5-32.8 
                                  0-45.3s32.8-12.5 45.3 
                                  0L160 338.7 393.4 
                                  105.4c12.5-12.5 32.8-12.5 45.3 
                                  0z">
                          </path>
                        </svg>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              </div> -->

              <!-- LIST -->
              <div class="metricCard_fAQsP" :style="{ backgroundColor: colors.secondary }">
                <div class="metricWrapper_ocETT">
                  <div class="flex justify-between flex-1 gap-4 items-start">
                    <div class="metricLabel_fH_0E items-center">LIST</div>
                    <svg class="w-5 h-5" viewBox="0 0 22 23" fill="none">
                      <path d="M15 11.6797L11 15.6797M11 15.6797L7 11.6797M11 15.6797V7.67969M21 11.6797C21 6.15689 16.5228 1.67969 11 1.67969C5.47715 1.67969 1 6.15689 1 11.6797C1 17.2025 5.47715 21.6797 11 21.6797C16.5228 21.6797 21 17.2025 21 11.6797Z" stroke="#F3AA0F" stroke-opacity="0.8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                  </div>
                  <div class="metricValueContainer_v_i5j">
                    <div class="metricValue_jchNY">
                      <span class="mainValue_ARGA8">{{ optimizedData.list_count ?? 0 }}</span>
                    </div>
                    <!-- <div class="metricRange_QIS7o">4-71</div> -->
                  </div>
                </div>
              </div>

              <!-- TABLES -->
              <div class="metricCard_fAQsP" :style="{ backgroundColor: colors.secondary }">
                <div class="metricWrapper_ocETT">
                  <div class="flex justify-between flex-1 gap-2 items-center">
                    <div class="metricLabel_fH_0E whitespace-nowrap">TABLES</div>
                    <svg class="w-5 h-5" viewBox="0 0 24 25" fill="none">
                      <path d="M7.5 12.6797L10.5 15.6797L16.5 9.67969M22 12.6797C22 18.2025 17.5228 22.6797 12 22.6797C6.47715 22.6797 2 18.2025 2 12.6797C2 7.15684 6.47715 2.67969 12 2.67969C17.5228 2.67969 22 7.15684 22 12.6797Z" stroke="#41EC23" stroke-opacity="0.8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                  </div>
                  <div class="metricValueContainer_v_i5j">
                    <div class="metricValue_jchNY">
                      <span class="mainValue_ARGA8">{{ optimizedData.table_count ?? 0 }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="structureSection_k0kgF" v-else>
            <div class="structureHeaderContainer_B1GkW mb-4">
              <div class="h-5 w-28 rounded"><h3 class="structureHeader_n6VTv">Structure</h3></div>
            </div>

            <div class="structureMetrics_x1j3P grid grid-cols-2 gap-4">
              <div
                v-for="n in 6"
                :key="n"
                class=" bg-gray-700 rounded-lg p-4 animate-pulse"
              >
                <!-- Fake Label -->
                <div class="h-3 w-20 bg-gray-600 rounded mb-2"></div>

                <!-- Fake Value -->
                <div class="h-6 w-20 bg-gray-600 rounded mb-2"></div>

                <!-- Fake Icon -->
                <div class="h-4 w-19 bg-gray-500 rounded-full"></div>
              </div>
            </div>
          </div>
          <!-- Score Article Button -->
          <button
            @click="scoreArticle"
            :disabled="ischanges==false"
            class="w-full  text-white py-2 px-6 rounded-lg font-medium transition-all duration-200 flex items-center justify-center gap-2 mb-8"
            :style="{ 
              background: colors.blue, 
              opacity: ischanges ? 1 : 0.5
            }"

          >
            <!-- Chart Icon -->
            <svg 
              class="w-5 h-5" 
              :class="{ 'animate-spin': isScoring }"
              fill="currentColor" 
              viewBox="0 0 512 512"
            >
              <g v-if="!isScoring">
                <path d="M0 96C0 78.3 14.3 64 32 64H416c17.7 0 32 14.3 32 32s-14.3 32-32 32H32C14.3 128 0 113.7 0 96zM0 256c0-17.7 14.3-32 32-32H416c17.7 0 32 14.3 32 32s-14.3 32-32 32H32c-17.7 0-32-14.3-32-32zM448 416c0 17.7-14.3 32-32 32H32c-17.7 0-32-14.3-32-32s14.3-32 32-32H416c17.7 0 32 14.3 32 32z"/>
              </g>
              <path v-else d="M304 48a48 48 0 1 0 -96 0 48 48 0 1 0 96 0zm0 416a48 48 0 1 0 -96 0 48 48 0 1 0 96 0zM48 304a48 48 0 1 0 0-96 48 48 0 1 0 0 96zm464-48a48 48 0 1 0 -96 0 48 48 0 1 0 96 0zM142.9 437A48 48 0 1 0 75 369.1 48 48 0 1 0 142.9 437zm0-294.2A48 48 0 1 0 75 75a48 48 0 1 0 67.9 67.9zM369.1 437A48 48 0 1 0 437 369.1 48 48 0 1 0 369.1 437z"/>
            </svg>
            <span>{{ isScoring ? 'Analyzing...' : 'Score Article' }}</span>
          </button>

          <!-- Bottom Tabs Section -->
          <!-- <div class="bg-gray-800 rounded-lg px-4 mb-8">
            <div class="relative">
              <div class="flex items-center relative">
                <button 
                  @click="activeBottomTab = 'topical'"
                  :class="[
                    'flex flex-col items-start px-3 py-2 rounded-lg transition-all duration-200 relative',
                    activeBottomTab === 'topical' ? 'bg-gray-700' : 'hover:bg-gray-700'
                  ]"
                >
                  <div class="text-sm font-medium text-white mb-1">Topical Terms</div>
                  <div class="flex items-center text-xs">
                    <span class="text-white font-medium">{{ topicalTermsUsage.current }}</span>
                    <span class="text-gray-400 mx-1">/</span>
                    <span class="text-gray-400">{{ topicalTermsUsage.total }}</span>
                  </div>
                </button>

                <button 
                  @click="activeBottomTab = 'questions'"
                  :class="[
                    'flex flex-col items-start p-3 rounded-lg transition-all duration-200 ml-8 relative',
                    activeBottomTab === 'questions' ? 'bg-gray-700' : 'hover:bg-gray-700'
                  ]"
                >
                  <div class="text-sm font-medium text-white mb-1">Questions</div>
                  <div class="flex items-center text-xs">
                    <span class="text-white font-medium">{{ questionsUsage.current }}</span>
                    <span class="text-gray-400 mx-1">/</span>
                    <span class="text-gray-400">{{ questionsUsage.total }}</span>
                  </div>
                </button>

                <button 
                  @click="activeBottomTab = 'links'"
                  :class="[
                    'flex flex-col items-start p-3 rounded-lg transition-all duration-200 ml-8 relative',
                    activeBottomTab === 'links' ? 'bg-gray-700' : 'hover:bg-gray-700'
                  ]"
                >
                  <div class="text-sm font-medium text-white mb-1">Link Suggestions</div>
                  <div class="flex items-center text-xs">
                    <span class="text-white font-medium">{{ linkSuggestionsUsage.current }}</span>
                    <span class="text-gray-400 mx-1">/</span>
                    <span class="text-gray-400">{{ linkSuggestionsUsage.total }}</span>
                  </div>
                </button>

                <div 
                  class="absolute bottom-0 h-0.5 bg-green-500 transition-all duration-300 ease-out"
                  :style="underlineStyle"
                ></div>
              </div>

              <div class="mt-6">
                <div v-if="activeBottomTab === 'topical'" class="text-gray-300">
                  <h4 class="text-white font-medium mb-3">Topical Terms ({{ topicalTermsUsage.current }}/{{ topicalTermsUsage.total }})</h4>
                  <div class="grid grid-cols-2 gap-2 text-sm">
                    <div v-for="term in topicalTerms" :key="term" class="bg-gray-700 px-3 py-2 rounded">
                      {{ term }}
                    </div>
                  </div>
                </div>

                <div v-if="activeBottomTab === 'questions'" class="text-gray-300">
                  <h4 class="text-white font-medium mb-3">Questions ({{ questionsUsage.current }}/{{ questionsUsage.total }})</h4>
                  <p class="text-sm text-gray-400">No questions added yet. Consider adding relevant questions to improve content engagement.</p>
                </div>

                <div v-if="activeBottomTab === 'links'" class="text-gray-300">
                  <h4 class="text-white font-medium mb-3">Link Suggestions ({{ linkSuggestionsUsage.current }}/{{ linkSuggestionsUsage.total }})</h4>
                  <p class="text-sm text-gray-400">No link suggestions available. Internal and external links will appear here when found.</p>
                </div>
              </div>
            </div>
          </div> -->

          <!-- Competitors Section -->
          <div class="mb-6">
            <!-- Header -->
            <!-- <div class="flex justify-between items-center mb-3">
              <h4 class="text-sm font-medium text-white capitalize">Top Ranking Competitors</h4>
              <button class="text-blue-400 hover:text-blue-300 text-sm cursor-pointer transition-colors">
                Analyse Content
              </button>
            </div> -->
            <div class="rounded-xl p-4" :style="{background:colors.secondary}">
              <!-- Keyword Selector -->
              <div class="relative mb-3">
                <select 
                  v-model="selectedKeyword"
                  @change="onKeywordChange"
                  class="w-full cursor-pointer bg-[#1D1D31] text-white rounded-lg px-4 py-2 pr-10 text-sm border-none focus:ring-2 focus:ring-blue-500 focus:outline-none appearance-none"
                >
                  <option 
                    v-for="(keyword, index) in keywords" 
                    :key="index" 
                    :value="keyword"
                  >
                    {{ keyword }}
                  </option>
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none"></div>
              </div>

              <!-- Competitors List -->
                <div class="space-y-4" v-if="!isLoading">
                  <div 
                    v-for="competitor in competitors" 
                    :key="competitor.position"
                    class="flex items-center border-1 border-[#8E8E93] gap-3 p-3 rounded-lg transition-colors"
                  >
                    <!-- Competitor Icon -->
                    <div class="flex-shrink-0">
                      <img 
                        :src="competitor.favicon" 
                        :alt="competitor.name"
                        class="w-5 h-5 rounded"
                        loading="lazy"
                      />
                    </div>

                    <!-- Competitor Info -->
                    <div class="flex-1 min-w-0">
                      <a 
                        :href="competitor.url" 
                        target="_blank" 
                        rel="noreferrer"
                        class="text-blue-400 hover:text-blue-300 text-sm font-medium block truncate transition-colors"
                      >
                        {{ competitor.name }}
                      </a>
                      
                      <div class="flex items-center gap-2 mt-1 text-xs text-gray-400">
                        <span class="text-green-400 font-medium">#{{ competitor.position }}</span>
                        <span class="text-gray-500">-</span>
                        
                        <!-- Score with Progress Circle -->
                        <div class="flex items-center gap-1">
                          <span class="font-medium">{{ competitor.score }}</span>
                          
                          <!-- Mini Progress Circle -->
                          <div class="relative w-3 h-3">
                            <svg class="w-full h-full transform -rotate-90" viewBox="0 0 24 24">
                              <!-- Background circle -->
                              <circle
                                cx="12"
                                cy="12"
                                r="10"
                                stroke="#4E5156"
                                stroke-width="4"
                                fill="none"
                              />
                              <!-- Progress circle -->
                              <circle
                                cx="12"
                                cy="12"
                                r="10"
                                :stroke="getScoreColor(competitor.score)"
                                stroke-width="4"
                                fill="none"
                                stroke-linecap="round"
                                :stroke-dasharray="circumferenceSmall"
                                :stroke-dashoffset="getSmallCircleOffset(competitor.score)"
                                class="transition-all duration-300"
                              />
                            </svg>
                          </div>
                        </div>
                        
                        <span class="text-gray-500">-</span>
                        <span>{{ competitor.wordCount.toLocaleString() }} words</span>
                      </div>
                    </div>
                  </div>
                </div>
              <!-- Loader UI -->
              <div class="bg-gray-800 rounded-lg px-2 py-2" v-else>
                <div class="space-y-4">
                  <div 
                    v-for="n in 3" 
                    :key="n"
                    class="flex items-center gap-3 p-3 bg-gray-700 rounded-lg animate-pulse"
                  >
                    <!-- Fake favicon -->
                    <div class="w-5 h-5 bg-gray-600 rounded"></div>

                    <!-- Info skeleton -->
                    <div class="flex-1 min-w-0 space-y-2">
                      <!-- Title -->
                      <div class="h-3 bg-gray-600 rounded w-32"></div>

                      <!-- Meta info row -->
                      <div class="flex items-center gap-2 mt-1">
                        <div class="h-2 bg-gray-600 rounded w-10"></div>
                        <div class="h-2 bg-gray-600 rounded w-3"></div>
                        <div class="h-2 bg-gray-600 rounded w-6"></div>
                        <div class="h-2 bg-gray-600 rounded w-12"></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Refiners Section -->
        <div v-if="activeTab === 'refiners'">
          <div v-for="(refiner, idx) in refiners" :key="refiner.title" class="mb-3 rounded-lg px-4 py-3 border-1 border-[#8E8E93]">
            <div class="flex items-center justify-between ">
              <div class="flex items-center gap-3">
                <div class="bg-[rgba(31,31,51,0.70)] rounded-lg p-2">
                  <span v-html="getRefinerIcon(refiner.icon)" class="w-5 h-5"/>
                </div>
                <span class="font-medium text-white">{{ refiner.title }}</span>
              </div>
              <div class="flex items-center gap-2">
                <button
                  class="flex items-center gap-1 px-3 py-1 rounded font-medium text-sm cursor-not-allowed"
                  :class="'opacity-50 cursor-not-allowed text-white'"
                  :style="{background:colors.blue}"
                  disabled
                >
                  Apply
                </button>
                <button @click="toggleRefiner(idx)" class="focus:outline-none">
                  <svg :class="['w-4 h-4 transition-transform', { 'rotate-180': expandedRefiner === idx }]" fill="currentColor" viewBox="0 0 512 512"><path d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z"></path></svg>
                </button>
              </div>
            </div>
            <div v-if="expandedRefiner === idx" class=" -mx-3 py-3 text-gray-300">
                <p>Expanded content for {{ refiner.title }} goes here.</p>
              </div>
          </div>
        </div>
        <!-- End Refiners Section -->

        <!-- Tooltip Modal -->
        <div 
          v-if="showTooltipModal"
          class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4"
          @click="closeTooltip"
        >
          <div 
            class="bg-gray-800 rounded-lg p-6 max-w-sm w-full transform transition-all duration-200"
            @click.stop
          >
            <h3 class="text-lg font-bold text-white mb-3">{{ tooltipTitle }}</h3>
            <p class="text-gray-300 mb-4">{{ tooltipContent }}</p>
            <button
              @click="closeTooltip"
              class="w-full bg-green-500 hover:bg-green-600 text-white py-2 px-4 rounded-lg transition-colors"
            >
              Got it
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { color } from 'echarts';
import { useContentStore } from '../../../../js/store/contentGenius'
export default {
  name: 'ContentScoringDashboard',
 props: {
    countryLocation: {
      type: String,
      default: ""
    },
    keywords: {
      type: Array,
      default: () => []
    },
    dataOptimized:{
      type: Object,
      default: null
    },
    contentGeniusId:{
      type: Number,
      default: null
    },
    isChanged: {
      type: String,
      default: false
    },
    updated: {
      type: Boolean,
      default: false
    }
  },
  watch: {
    countryLocation: {
      handler(newVal, oldVal) {
        this.location = newVal;
      },
      immediate: true
    },
    keywords: {
      handler(newVal, oldVal) {
        this.targetedKeyword = newVal
        this.selectedKeyword = newVal[0]; // default
      },
      deep: true,
      immediate: true
    },
    // selectedKeyword: {
    //   handler(newVal, oldVal) {

    //       this.getKeyWordCompetiotrs(newVal, this.countryLocation);
    //       // this.saveScoreData(this.competitors ,this.optimizedData)
    //   },
    //   immediate: true // This will ensure the handler is triggered when the component is mounted
    // },
    dataOptimized: {
      immediate: true,
      handler(newVal) {
        if (!newVal) { this.optimizedData = null; this.metrics = null; this.competitors = null; this.mainScore = 0; this.isLoading = true; return; }

        this.optimizedData = newVal;
        this.mainScore = Number(newVal.factuality_score ?? 0);
        if(newVal.top_competitors?.competitors){
          this.competitors = (newVal.top_competitors?.competitors || []).map((item, i) => ({
            position: i + 1,
            name: item.title_tag || (item.url ? new URL(item.url).hostname : ''),
            url: item.url,
            favicon: item.url ? `https://www.google.com/s2/favicons?sz=16&domain_url=${item.url}` : '',
            score: Number(item.seo_score ?? 0),
            wordCount: Number(item.word_count ?? 0),
          }));
          this.isLoading = false
        }else if (this.contentStore.getkeyWordCompetitor){
          this.competitors = (this.contentStore.getkeyWordCompetitor || []).map((item, i) => ({
            position: i + 1,
            name: item.title_tag || (item.url ? new URL(item.url).hostname : ''),
            url: item.url,
            favicon: item.url ? `https://www.google.com/s2/favicons?sz=16&domain_url=${item.url}` : '',
            score: Number(item.seo_score ?? 0),
            wordCount: Number(item.word_count ?? 0),
          }));
          this.isLoading = false
        }
        
        this.metrics = [{
          name: 'Factuality',
          score: Number(newVal?.factuality_score ?? 0),
          animatedScore: 0,
          tooltip: 'Evaluates the accuracy and truthfulness of statements and claims in your content.'
        }];

        this.$nextTick(this.animateScores);

        // (optional) only save if you actually have competitors
        if (this.competitors) {
          // this.saveScoreData(this.competitors, this.optimizedData);
        }
      }
    },
    isChanged: {
      immediate: true,
      handler(newVal) {
        this.ischanges = newVal
      }},
    contentGeniusId: {
      immediate: true,
      handler(newVal) {
        this.id = newVal
      }},

      updated: {
        immediate: true,
        handler(newVal) {
         if (newVal == true){
          this.scoreArticle()
         }
        }
      }
  },
  data() {
    return {
      id: null,
      location: 79,
      ischanges: null,
      token : localStorage.getItem('token'),
      isLoading:false,
      targetedKeyword:[],
      mainScore: null,
      animatedMainScore: 0,
      contentStore : useContentStore(),
      lastScored: '24 Jul 2025, 03:54',
      isScoring: false,
      showTooltipModal: false,
      tooltipTitle: '',
      tooltipContent: '',
      activeBottomTab: 'topical',
      selectedKeyword: '',
      optimizedData: '',
      topicalTermsUsage: { current: 92, total: 250 },
      questionsUsage: { current: 0, total: 40 },
      linkSuggestionsUsage: { current: 0, total: 0 },
      topicalTerms: [
        'Content Marketing',
        'SEO Strategy',
        'Digital Marketing',
        'Brand Awareness',
        'User Experience',
        'Conversion Rate',
        'Analytics',
        'Social Media',
        'Email Marketing',
        'Lead Generation',
        'Customer Retention',
        'Market Research'
      ],
      competitors: [],
      metrics: [],
      activeTab: 'insights',
      expandedRefiner: null,
      refiners: [
        {
          icon: 'bullseye',
          title: 'Generate Hero Image',
          disabled: true,
        },
        {
          icon: 'circle-question',
          title: 'Generate FAQ',
          disabled: false,
        },
        {
          icon: 'flag-checkered',
          title: 'Generate Conclusion',
          disabled: false,
        },
        {
          icon: 'table',
          title: 'Vibe Coding Agent',
          disabled: false,
        },
      ],
      colors:{
        base:"#0B0B1F",
        primary:"#131327",
        secondary:"#18182B",
        white1:"#EAEAEA",
        blue:'#2B82F7'
      }
    }
  },
  computed: {
    circumferenceSmall() {
      return 2 * Math.PI * 10;
    },
    underlineStyle() {
      const tabWidths = { topical: 93, questions: 80, links: 120 };
      const tabPositions = { topical: 0, questions: 123, links: 233 };
      
      return {
        left: `${tabPositions[this.activeBottomTab]}px`,
        width: `${tabWidths[this.activeBottomTab]}px`
      };
    }
  },
  mounted() {
      if (!this.selectedKeyword && this.keywords.length > 0) {
    this.selectedKeyword = this.keywords[0];
  }
    this.animateScores();
  },
  methods: {
  scrollLeft() {
    this.$refs.metricsContainer.scrollBy({ left: -300, behavior: 'smooth' });
    this.checkScroll();
  },
  scrollRight() {
    this.$refs.metricsContainer.scrollBy({ left: 300, behavior: 'smooth' });
    this.checkScroll();
  },
  checkScroll() {
    const el = this.$refs.metricsContainer;
    this.isAtStart = el.scrollLeft <= 0;
    this.isAtEnd = el.scrollLeft + el.clientWidth >= el.scrollWidth;
  },
    animateScores() {
      this.animateNumber(0, this.mainScore, 2000, (value) => {
        this.animatedMainScore = Math.round(value);
      });

      this.metrics.forEach((metric, index) => {
        setTimeout(() => {
          this.animateNumber(0, metric.score, 1000, (value) => {
            metric.animatedScore = Math.round(value);
          });
        }, index * 200);
      });
    },
    animateNumber(start, end, duration, callback) {
      const startTime = performance.now();
      const animate = (currentTime) => {
        const elapsed = currentTime - startTime;
        const progress = Math.min(elapsed / duration, 1);
        
        const easeOut = 1 - Math.pow(1 - progress, 3);
        const currentValue = start + (end - start) * easeOut;
        
        callback(currentValue);
        
        if (progress < 1) {
          requestAnimationFrame(animate);
        }
      };
      requestAnimationFrame(animate);
    },
    getProgressBarColor(score) {
      if (score >= 85) return 'bg-green-500';
      if (score >= 70) return 'bg-orange-500';
      return 'bg-red-500';
    },
    getScoreColor(score) {
      if (score >= 80) return '#52d477';
      if (score >= 70) return '#bfe15e';
      if (score >= 40) return '#ff8536';
      if (score > 0) return '#f44343';
      return '#4E5156';
    },
    getSmallCircleOffset(score) {
      return this.circumferenceSmall - (score / 100) * this.circumferenceSmall;
    },
    showTooltip(metricName) {
      const metric = this.metrics.find(m => m.name === metricName);
      if (metric) {
        this.tooltipTitle = metric.name;
        this.tooltipContent = metric.tooltip;
        this.showTooltipModal = true;
      }
    },
    closeTooltip() {
      this.showTooltipModal = false;
    },
    async scoreArticle() {
      this.optimizedData = null
      this.metrics = null
      this.$emit('updateArticleScore')

      // if (this.isScoring) return;
      
      // this.isScoring = true;
      
      // await new Promise(resolve => setTimeout(resolve, 3000));
      
      // this.mainScore = Math.floor(Math.random() * 30) + 70;
      // this.metrics.forEach(metric => {
      //   metric.score = Math.floor(Math.random() * 30) + 70;
      //   metric.animatedScore = 0;
      // });
      
      // const now = new Date();
      // this.lastScored = now.toLocaleDateString('en-GB', { 
      //   day: '2-digit', 
      //   month: 'short', 
      //   year: 'numeric' 
      // }) + ', ' + now.toLocaleTimeString('en-GB', { 
      //   hour: '2-digit', 
      //   minute: '2-digit',
      //   hour12: false
      // });
      
      // this.animatedMainScore = 0;
      // this.animateScores();
      
      // this.isScoring = false;
    },
    getIndicatorX(score) {
      // Map score (0-100) to angle (180deg to 0deg)
      const angle = Math.PI - (score / 100) * Math.PI;
      const r = 70;
      return 100 + r * Math.cos(angle);
    },
    getIndicatorY(score) {
      const angle = Math.PI - (score / 100) * Math.PI;
      const r = 70;
      return 100 + r * Math.sin(angle);
    },
    getIndicatorTickX(score, r) {
      // Map score (0-100) to angle (180deg to 0deg)
      const angle = Math.PI - (score / 100) * Math.PI;
      return 100 + r * Math.cos(angle);
    },
    getIndicatorTickY(score, r) {
      const angle = Math.PI - (score / 100) * Math.PI;
      return 100 + r * Math.sin(angle);
    },
    toggleRefiner(idx) {
      this.expandedRefiner = this.expandedRefiner === idx ? null : idx;
    },
    getRefinerIcon(icon) {
      switch (icon) {
        case 'bullseye':
          return `<svg aria-hidden="true" focusable="false" data-prefix="fad" data-icon="bullseye" class="svg-inline--fa fa-bullseye" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="20" height="20"><g class="fa-duotone-group"><path class="fa-secondary" fill="currentColor" d="M112 256a144 144 0 1 0 288 0 144 144 0 1 0 -288 0zm224 0a80 80 0 1 1 -160 0 80 80 0 1 1 160 0z"></path><path class="fa-primary" fill="currentColor" d="M448 256A192 192 0 1 0 64 256a192 192 0 1 0 384 0zM0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256zm256-32a32 32 0 1 1 0 64 32 32 0 1 1 0-64z"></path></g></svg>`;
        case 'circle-question':
          return `<svg aria-hidden="true" focusable="false" data-prefix="fad" data-icon="circle-question" class="svg-inline--fa fa-circle-question" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="20" height="20"><g class="fa-duotone-group"><path class="fa-secondary" fill="currentColor" d="M0 256a256 256 0 1 0 512 0A256 256 0 1 0 0 256zm169.4-89.5c.1-.4 .3-.8 .4-1.2c7.9-22.3 29.1-37.3 52.8-37.3l58.3 0c34.9 0 63.1 28.3 63.1 63.1c0 22.6-12.1 43.5-31.7 54.8c-10.8 6.2-21.5 12.4-32.3 18.5c-.2 13-10.9 23.6-24 23.6c-13.3 0-24-10.7-24-24c0-4.5 0-9 0-13.5c0-8.7 4.6-16.6 12.1-20.8c14.8-8.5 29.6-17 44.3-25.4c2.4-1.4 4.3-3.3 5.6-5.5c.7-1.1 1.2-2.4 1.5-3.6c.2-.6 .3-1.3 .4-2c0-.3 .1-.7 .1-1s0-.7 0-1.1c0-.5 0-1-.1-1.5s-.1-1-.2-1.5c-.2-1-.5-1.9-.9-2.8c-.8-1.8-1.9-3.4-3.2-4.8c-2.7-2.7-6.5-4.4-10.7-4.4l-58.3 0c-3.4 0-6.4 2.1-7.5 5.3c-.1 .4-.3 .8-.4 1.2c-4.4 12.5-18.2 19-30.6 14.6s-19-18.2-14.6-30.6zM288 352c0 .3 0 .6 0 0z"></path><path class="fa-primary" fill="currentColor" d="M222.6 128c-23.7 0-44.8 14.9-52.8 37.3l-.4 1.2c-4.4 12.5 2.1 26.2 14.6 30.6s26.2-2.1 30.6-14.6l.4-1.2c1.1-3.2 4.2-5.3 7.5-5.3l58.3 0c8.4 0 15.1 6.8 15.1 15.1c0 5.4-2.9 10.4-7.6 13.1l-44.3 25.4c-7.5 4.3-12.1 12.2-12.1 20.8l0 13.5c0 13.3 10.7 24 24 24c13.1 0 23.8-10.5 24-23.6l32.3-18.5c19.6-11.3 31.7-32.2 31.7-54.8c0-34.9-28.3-63.1-63.1-63.1l-58.3 0zM256 384a32 32 0 1 0 0-64 32 32 0 1 0 0 64z"></path></g></svg>`;
        case 'flag-checkered':
          return `<svg aria-hidden="true" focusable="false" data-prefix="fas" data-icon="flag-checkered" class="svg-inline--fa fa-flag-checkered" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="20" height="20"><path fill="currentColor" d="M32 0C49.7 0 64 14.3 64 32l0 16 69-17.2c38.1-9.5 78.3-5.1 113.5 12.5c46.3 23.2 100.8 23.2 147.1 0l9.6-4.8C423.8 28.1 448 43.1 448 66.1l0 279.7c0 13.3-8.3 25.3-20.8 30l-34.7 13c-46.2 17.3-97.6 14.6-141.7-7.4c-37.9-19-81.3-23.7-122.5-13.4L64 384l0 96c0 17.7-14.3 32-32 32s-32-14.3-32-32l0-80 0-66L0 64 0 32C0 14.3 14.3 0 32 0zM64 187.1l64-13.9 0 65.5L64 252.6 64 318l48.8-12.2c5.1-1.3 10.1-2.4 15.2-3.3l0-63.9 38.9-8.4c8.3-1.8 16.7-2.5 25.1-2.1l0-64c13.6 .4 27.2 2.6 40.4 6.4l23.6 6.9 0 66.7-41.7-12.3c-7.3-2.1-14.8-3.4-22.3-3.8l0 71.4c21.8 1.9 43.3 6.7 64 14.4l0-69.8 22.7 6.7c13.5 4 27.3 6.4 41.3 7.4l0-64.2c-7.8-.8-15.6-2.3-23.2-4.5l-40.8-12 0-62c-13-3.8-25.8-8.8-38.2-15c-8.2-4.1-16.9-7-25.8-8.8l0 72.4c-13-.4-26 .8-38.7 3.6L128 173.2 128 98 64 114l0 73.1zM320 335.7c16.8 1.5 33.9-.7 50-6.8l14-5.2 0-71.7-7.9 1.8c-18.4 4.3-37.3 5.7-56.1 4.5l0 77.4zm64-149.4l0-70.8c-20.9 6.1-42.4 9.1-64 9.1l0 69.4c13.9 1.4 28 .5 41.7-2.6l22.3-5.2z"></path></svg>`;
        case 'table':
          return `<svg aria-hidden="true" focusable="false" data-prefix="fad" data-icon="table" class="svg-inline--fa fa-table" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="20" height="20"><g class="fa-duotone-group"><path class="fa-secondary" fill="currentColor" d="M64 256l0 64 160 0 0 96 64 0 0-96 160 0 0-64-160 0 0-96-64 0 0 96L64 256z"></path><path class="fa-primary" fill="currentColor" d="M64 160l0 256 384 0 0-256L64 160zM0 96C0 60.7 28.7 32 64 32l384 0c35.3 0 64 28.7 64 64l0 320c0 35.3-28.7 64-64 64L64 480c-35.3 0-64-28.7-64-64L0 96z"></path></g></svg>`;
        default:
          return '';
      }
    },
    onKeywordChange() {
      this.getKeyWordCompetiotrs(this.selectedKeyword, this.countryLocation) 
    },
    async saveScoreData(competitors ,optimizedData){
      const payload = {
        content_genius_id: this.id, 
        factuality_score: optimizedData?.factuality_score ?? 0,
        word_count: optimizedData?.word_count ?? 0,
        heading1_count: optimizedData?.heading1_count ?? 0,
        heading2_count: optimizedData?.heading2_count ?? 0,
        paragraph_count: optimizedData?.paragraph_count ?? 0,
        list_count: optimizedData?.list_count ?? 0,
        table_count: optimizedData?.table_count ?? 0,
        internal_links: optimizedData?.internal_links,
        external_links: optimizedData?.external_links,
        sentence_count: optimizedData?.sentence_count,
        top_competitors: {
          status: "ok",
          competitors: competitors.map(c => ({
            url: c.url,
            seo_score: c.score ?? c.seo_score ?? 0,
            word_count: c.wordCount ?? c.word_count ?? 0,
            title_tag: c.title_tag || c.name || ""
          }))
        }
      };
         await fetch(`/api/analysis-score`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Authorization': `Bearer ${this.token}` },
          body: JSON.stringify(payload)
        });
    },
    async getKeyWordCompetiotrs(keyword, location) {
      try {
        if (!keyword) return;               // guard again
        this.isLoading = true;
        this.competitors = [];

        const response = await fetch(`/api/serp`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Authorization': `Bearer ${this.token}`, },
          body: JSON.stringify({ keyword, location })
        });
        const data = await response.json();

        // accept {competitors:[...]} or {data:{competitors:[...]}}
        const list = Array.isArray(data?.competitors)
          ? data.competitors
          : Array.isArray(data?.data?.competitors)
            ? data.data.competitors
            : [];

        this.competitors = list.map((item, index) => ({
          position: index + 1,
          name: item.title_tag || (item.url ? new URL(item.url).hostname : ''),
          url: item.url,
          favicon: item.url ? `https://www.google.com/s2/favicons?sz=16&domain_url=${item.url}` : '',
          score: Number(item.seo_score ?? item.score ?? 0),
          wordCount: Number(item.word_count ?? item.wordCount ?? 0),
        }));
      } catch (error) {
        console.error('SERP fetch failed:', error);   // ← fix var name (was err)
      } finally {
        this.isLoading = false;                        // ← ALWAYS turn off loader
      }
    },
  }
}
</script>

<style scoped>
@keyframes spin {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

.animate-spin {
  animation: spin 1s linear infinite;
}

.transition-all {
  transition-property: all;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
}

.transition-colors {
  transition-property: color, background-color, border-color, text-decoration-color, fill, stroke;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
}

.duration-200 { transition-duration: 200ms; }
.duration-300 { transition-duration: 300ms; }
.duration-1000 { transition-duration: 1000ms; }
.duration-2000 { transition-duration: 2000ms; }

.ease-out {
  transition-timing-function: cubic-bezier(0, 0, 0.2, 1);
}

.disabled\:bg-green-400:disabled {
  background-color: rgb(74 222 128);
}

.hover\:bg-green-600:hover {
  background-color: rgb(22 163 74);
}

.hover\:bg-gray-600:hover {
  background-color: rgb(75 85 99);
}

.hover\:bg-gray-700:hover {
  background-color: rgb(55 65 81);
}

.hover\:text-blue-300:hover {
  color: rgb(147 197 253);
}

.hover\:text-gray-400:hover {
  color: rgb(156 163 175);
}

.focus\:outline-none:focus {
  outline: 2px solid transparent;
  outline-offset: 2px;
}

.focus\:ring-2:focus {
  --tw-ring-offset-shadow: var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);
  --tw-ring-shadow: var(--tw-ring-inset) 0 0 0 calc(2px + var(--tw-ring-offset-width)) var(--tw-ring-color);
  box-shadow: var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000);
}

.focus\:ring-blue-500:focus {
  --tw-ring-color: rgb(59 130 246);
}

.structureMetrics_x1j3P {
    display: flex;
    gap: 16px;
    overflow-x: auto;
    scroll-behavior: smooth;
    padding: 10px 0;
  }

  .structureMetrics_x1j3P::-webkit-scrollbar {
    display: none; /* Hide scrollbar (optional) */
  }


  .navigationButton_Cj72K[disabled] {
    opacity: 0.5;
    cursor: not-allowed;
  }

/* Sidebar common text styles */
.sidebar_MONaR article,
.sidebar_MONaR h1,
.sidebar_MONaR h2,
.sidebar_MONaR h3,
.sidebar_MONaR h4,
.sidebar_MONaR h5,
.sidebar_MONaR h6,
.sidebar_MONaR div,
.sidebar_MONaR span,
.sidebar_MONaR p {
    color: #fff;
}

/* Structure section */
.structureSection_k0kgF {
    margin-bottom: 20px;
    padding: 0;
}

.structureHeaderContainer_B1GkW {
    align-items: center;
    display: flex;
    justify-content: space-between;
    margin-bottom: 16px;
}

.structureMetrics_x1j3P {
    display: flex;
    gap: 16px;
    overflow-x: auto;
    position: relative;
    scrollbar-color: rgba(0, 0, 0, 0) rgba(0, 0, 0, 0);
    scrollbar-width: thin;
}

/* Metric cards */
.metricCard_fAQsP {
    align-items: flex-start;
    /* background: #121212; */
    border-radius: 12px;
    display: flex;
    flex: 1;
    justify-content: center;
    min-height: 80px;
    min-width: 130px;
    overflow: hidden;
    text-align: center;

}

.metricWrapper_ocETT {
    align-items: flex-start;
    display: flex;
    flex-direction: column;
    gap: 12px;
    justify-content: center;
    padding: 8px 16px;
}

.metricLabel_fH_0E {
    color: #a3a4a4;
    font-size: 12px;
    font-weight: 500;
    letter-spacing: .5px;
    line-height: 14px;
    text-transform: uppercase;
}

.metricValueContainer_v_i5j {
    align-items: center;
    display: flex;
    flex-direction: column;
    gap: 4px;
    justify-content: center;
}

.metricValue_jchNY {
    align-items: center;
    display: flex;
    gap: 6px;
    justify-content: center;
}

.metricStatusIcon_C2HZv {
    align-items: center;
    border-radius: 99px;
    display: flex;
    height: 18px;
    justify-content: center;
    width: 18px;
}

/* Navigation buttons */
.navigationButton_Cj72K {
    align-items: center;
    background: rgba(0, 0, 0, 0);
    border: 1px solid #4e5156;
    border-radius: 742.11px;
    cursor: pointer;
    display: flex;
    gap: 5.94px;
    height: 26px;
    justify-content: center;
    padding: 7.43px;
    transition: all .2s ease;
    width: 26px;
}

.navigationButtonsContainer_MC9Lp {
    align-items: center;
    bottom: 6px;
    display: flex;
    gap: 10px;
    position: relative;
}

/* Scrollable container */
.ipCGYc {
    overflow-y: auto;
    height: 100%;
    padding-right: 5px;
}

</style> 