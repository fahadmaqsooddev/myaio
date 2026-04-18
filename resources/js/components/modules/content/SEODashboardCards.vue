<template>
    <div class="flex min-h-screen py-4 mt-3 bg-[#131327]">
      <!-- Font Awesome CDN -->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
      
      <!-- Left Panel -->
      <div class="w-3/1 p-6 overflow-y-auto">
        <!-- Page Structure Section -->
        <div class="mb-8">
          <h2 class="text-[22px] font-semibold text-white mb-5 font-urbanist">Page Structure</h2>

          <!-- Loading shimmer -->
          <div v-if="isLoadingCompetitorPageStructure" class="space-y-4">
            <div v-for="n in 6" :key="n" class="animate-pulse bg-[#131327] border border-gray-200 rounded-lg p-4">
              <div class="flex items-start space-x-3">
                <div class="w-6 h-6 bg-gray-300 rounded"></div>
                <div class="flex-1 space-y-2">
                  <div class="h-4 bg-gray-300 rounded w-2/3"></div>
                  <div class="h-3 bg-gray-200 rounded w-1/2"></div>
                </div>
              </div>
              <div class="mt-4 h-24 bg-gray-100 rounded"></div>
            </div>
          </div>




          <!-- Error display -->
          <div v-else-if="competitorError" class="bg-[#3B0A0A] text-[#F87171] px-4 py-3 rounded-lg flex flex-col items-center space-y-2">
            <div class="flex items-center space-x-2">
              <i class="fas fa-exclamation-triangle"></i>
              <span>{{ competitorError }}</span>
            </div>
            <button
              @click="fetchCompetitorPageStructure"
              class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">
              Retry
            </button>
          </div>

          <!-- Page Structure Content -->
          <div v-else>
            <div class="space-y-4">
              <div
                v-for="(issue, index) in pageStructureIssues"
                :key="index"
                class="bg-[#19192D] rounded-lg p-4 shadow-sm"
              >
                <!-- Issue Header -->
                <div class="flex items-start justify-between mb-4">
                  <div class="flex items-start space-x-3 flex-1">
                    <div class="mt-1">
                      <i :class="[issue.iconClass, issue.iconColor]" class="text-sm"></i>
                    </div>
                    <div class="flex-1">
                      <div :class="issue.textColor" class="text-sm font-medium leading-5 mb-1">
                        {{ issue.title }}
                      </div>
                      <div class="text-xs text-white leading-4">
                        {{ issue.description }}
                      </div>
                    </div>
                  </div>
                  <div class="flex items-center space-x-2 ml-4">
                    <span class="text-xs text-white">
                      {{ formatScoreValue(getMainUrlValue(issue.metric), issue.metric) }}{{ issue.metric !== 'keyword_density' ? ' keywords' : '' }}
                    </span>
                    <button
                      @click="toggleGraph(issue.metric)"
                      class="flex items-center space-x-1 text-xs text-blue-600 hover:text-blue-800 transition-colors duration-200"
                    >
                      <span>{{ graphVisibility[issue.metric] ? 'Hide' : 'Show' }} Graph</span>
                      <i :class="graphVisibility[issue.metric] ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" class="text-xs"></i>
                    </button>
                  </div>
                </div>

                <!-- Inline Graph -->
                <div class="mb-4">
                  <transition
                    name="slide-down"
                    enter-active-class="transition-all duration-300 ease-out"
                    leave-active-class="transition-all duration-300 ease-in"
                    enter-from-class="opacity-0 transform -translate-y-4"
                    enter-to-class="opacity-100 transform translate-y-0"
                    leave-from-class="opacity-100 transform translate-y-0"
                    leave-to-class="opacity-0 transform -translate-y-4"
                  >
                    <div
                      v-show="graphVisibility[issue.metric]"
                      class="bg-[#1E1E3C] p-4 rounded-lg mt-3"
                    >
                      <!-- GRAPH -->
                      <div
                        class="relative h-64 rounded-xl overflow-hidden bg-gradient-to-b from-[#1A1A2E] to-[#0E0E1B] border border-[#2A2A50] shadow-inner"
                      >
                        <!-- Grid Lines -->
                        <div class="absolute inset-0">
                          <svg width="100%" height="100%" preserveAspectRatio="none">
                            <g stroke="#2A2A50" stroke-opacity="0.3" stroke-width="1">
                              <line
                                v-for="i in 5"
                                :key="i"
                                :y1="(i - 1) * (100 / 4) + '%'"
                                :y2="(i - 1) * (100 / 4) + '%'"
                                x1="0"
                                x2="100%"
                              />
                            </g>
                          </svg>
                        </div>

                        <!-- Suggested Range -->
                        <div
                          class="absolute left-10 right-0 bottom-8"
                          :style="getSuggestedRangeStyle(issue.metric)"
                        >
                          <div
                            class="w-full bg-[#00FFAA1A] border-t border-b border-[#00FFAA60] rounded"
                            :style="{ height: getSuggestedRangeHeight(issue.metric) + 'px', top: -getSuggestedRangeTop(issue.metric) + 'px' }"
                          ></div>
                        </div>

                        <!-- Bars -->
                        <div class="relative flex items-end justify-around h-full px-6 pb-8 pt-8">
                          <!-- 🟣 You -->
                          <div class="flex flex-col items-center group relative">
                            <div
                              class="relative w-10 rounded-t-lg bg-gradient-to-t from-[#7B3FE4] to-[#3FA9F5] shadow-[0_0_20px_#7B3FE480] transition-all duration-300 hover:scale-105"
                              :style="{ height: getBarHeightForMetric(getMainUrlValue(issue.metric), issue.metric) + 'px' }"
                            >
                              <div
                                class="absolute -top-6 left-1/2 transform -translate-x-1/2 text-xs font-semibold text-[#7B3FE4] bg-[#19192D] border border-[#2A2A50] rounded-md px-2 py-0.5 opacity-0 group-hover:opacity-100 transition-all duration-300"
                              >
                                {{ formatScoreValue(getMainUrlValue(issue.metric), issue.metric) }}
                              </div>
                            </div>
                            <span class="mt-2 text-xs text-gray-200 font-semibold italic group-hover:text-[#7B3FE4]">You</span>
                          </div>

                          <!-- ⚫ Competitors -->
                          <div
                            v-for="(competitor, compIndex) in getAllCompetitors().slice(0, 7)"
                            :key="compIndex"
                            class="flex flex-col items-center group relative"
                          >
                            <div
                              class="relative w-10 rounded-t-lg bg-gradient-to-t from-[#3E4459] to-[#6A738E] shadow-[0_0_10px_#444C6380] opacity-80 hover:opacity-100 hover:scale-105 transition-all duration-300"
                              :style="{ height: getBarHeightForMetric(getCompetitorValueForMetric(competitor, issue.metric), issue.metric) + 'px' }"
                            >
                              <div
                                class="absolute -top-6 left-1/2 transform -translate-x-1/2 text-xs font-semibold text-gray-300 bg-[#19192D] border border-[#2A2A50] rounded-md px-2 py-0.5 opacity-0 group-hover:opacity-100 transition-all duration-300"
                              >
                                {{ formatScoreValue(getCompetitorValueForMetric(competitor, issue.metric), issue.metric) }}
                              </div>
                            </div>
                            <span class="mt-2 text-xs text-gray-400 truncate w-14 text-center group-hover:text-gray-200 transition-colors duration-200">
                              {{ getCompetitorDomain(competitor.url) }}
                            </span>
                          </div>
                        </div>

                        <!-- Y-Axis Labels -->
                        <div
                          class="absolute left-2 top-4 bottom-8 flex flex-col justify-between text-[10px] text-gray-500"
                        >
                          <span>{{ getMaxValueForMetric(issue.metric) }}</span>
                          <span>{{ Math.round(getMaxValueForMetric(issue.metric) * 0.75) }}</span>
                          <span>{{ Math.round(getMaxValueForMetric(issue.metric) * 0.5) }}</span>
                          <span>{{ Math.round(getMaxValueForMetric(issue.metric) * 0.25) }}</span>
                          <span>0</span>
                        </div>

                        <!-- Legend -->
                        <div
                          class="absolute bottom-2 left-1/2 transform -translate-x-1/2 flex items-center space-x-6 text-xs text-gray-400"
                        >
                          <div class="flex items-center space-x-1">
                            <div class="w-3 h-3 rounded-full bg-gradient-to-t from-[#7B3FE4] to-[#3FA9F5]"></div>
                            <span>You</span>
                          </div>
                          <div class="flex items-center space-x-1">
                            <div class="w-3 h-3 rounded-full bg-[#6A738E]"></div>
                            <span>Competitors</span>
                          </div>
                          <div class="flex items-center space-x-1">
                            <div class="w-3 h-3 rounded-full bg-[#00FFAA60]"></div>
                            <span>Suggested Range</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </transition>
                </div>

                <!-- Issue Details -->
                <div
                  v-if="issue.details"
                  class="text-sm text-gray-200 bg-[#1E1E3C] border border-[#2A2A50] p-3 rounded-lg mt-2 shadow-[0_0_10px_rgba(0,0,0,0.4)]"
                >
                  {{ issue.details }}
                </div>
              </div>
            </div>
          </div>
        </div>

          <!-- Topical Terms Section -->
        <div class="mb-8 bg-[#131327] p-4 rounded-lg">
          <!-- Topical Terms Header -->
          <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-white">Topical Terms</h2>

            <!-- Collapse Toggle Icon -->
            <button
              @click="infoBoxExpanded = !infoBoxExpanded"
              class="text-blue-400 hover:text-blue-300 transition-colors duration-200"
            >
              <i :class="infoBoxExpanded ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"></i>
            </button>
          </div>

          <!-- Collapsible Info Box -->
          <transition name="fade">
            <div v-if="infoBoxExpanded" class="bg-[#1E1E3C] rounded-lg p-3 mb-4 shadow-sm">
              <div class="flex items-start space-x-2">
                <i class="fas fa-info-circle text-blue-400 text-sm mt-0.5"></i>
                <div class="text-sm text-blue-200 flex-1">
                  Review the list of important terms and apply presented suggestions if it makes sense.
                  <p class="mt-2 text-blue-300">
                    These terms are important for your content optimization. Including them naturally in your content
                    can improve your SEO rankings.
                  </p>
                </div>
              </div>
            </div>
          </transition>


  <!-- Tabs -->
    <div class="mb-4">
      <nav class="flex space-x-2">
        <!-- Topical Terms -->
        <button
          @click="activeTab = 'terms'"
          :class="[
            activeTab === 'terms'
              ? 'bg-[#EAEAEA] text-[#0B0B1F]'
              : 'bg-transparent text-white hover:text-white',
            'rounded-[12px] px-4 py-2 font-medium text-sm transition-all duration-200'
          ]"
        >
          Topical Terms
          <span
            class="ml-2 text-xs font-semibold"
            :class="activeTab === 'terms' ? 'text-[#0B0B1F]' : 'text-white'"
          >
            ({{ topicalTerms.length }})
          </span>
        </button>

        <!-- Questions -->
        <button
          @click="activeTab = 'questions'"
          :class="[
            activeTab === 'questions'
              ? 'bg-[#EAEAEA] text-[#0B0B1F]'
              : 'bg-transparent text-white hover:text-white',
            'rounded-[12px] px-4 py-2 font-medium text-sm transition-all duration-200'
          ]"
        >
          Questions
          <span
            class="ml-2 text-xs font-semibold"
            :class="activeTab === 'questions' ? 'text-[#0B0B1F]' : 'text-white'"
          >
            ({{ questionsData.length }})
          </span>
        </button>
      </nav>
    </div>



  <!-- ✅ TERMS TABLE -->
  <div v-if="activeTab === 'terms'" class="bg-[#131327] rounded-lg overflow-hidden">
    <!-- 🔄 Loader -->
    <div v-if="isLoadingTopicalTerms" class="flex items-center justify-center py-12">
      <div class="flex items-center space-x-2">
        <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-500"></div>
        <span class="text-white">Loading topical terms...</span>
      </div>
    </div>

    <!-- ⚠️ Timeout/Error Message -->
    <div
      v-else-if="topicalTermsTimeoutError"
      class="bg-[#3B0A0A] text-[#F87171] px-4 py-3 rounded-lg flex flex-col items-center space-y-2"
    >
      <div class="flex items-center space-x-2">
        <i class="fas fa-exclamation-triangle"></i>
        <span>{{ topicalTermsTimeoutError }}</span>
      </div>
      <button
        @click="fetchTopicalTerms"
        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm"
      >
        Retry
      </button>
    </div>

    <!-- ✅ Table + Pagination (unchanged) -->
    <div v-else>
      <table class="min-w-full text-sm">
        <!-- Table Header -->
        <thead class="bg-[#1E1E3C] text-gray-300 uppercase text-xs font-medium">
          <tr>
            <th class="px-4 py-3 text-left">TERM</th>

            <!-- USAGE -->
            <th
              class="px-4 py-3 text-right cursor-pointer select-none hover:text-white transition-colors duration-150"
              @click="sortBy('usage')"
            >
              <div class="flex items-center justify-end space-x-2">
                <span>USAGE</span>
                <span
                  class="inline-flex items-center justify-center w-6 h-6 rounded transition-all duration-150"
                  :class="sortField === 'usage' ? 'bg-[#DBDBDB]/20' : 'opacity-60'"
                >
                  <i
                    v-if="sortField === 'usage'"
                    :class="sortOrder === 'asc' ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"
                    class="text-[#DBDBDB] text-base"
                  ></i>
                  <i
                    v-else
                    class="fas fa-sort text-[#DBDBDB]/50 text-base"
                  ></i>
                </span>
              </div>
            </th>

            <!-- MSV -->
            <th
              class="px-4 py-3 text-right cursor-pointer select-none hover:text-white transition-colors duration-150"
              @click="sortBy('msv')"
            >
              <div class="flex items-center justify-end space-x-2">
                <span>MSV</span>
                <span
                  class="inline-flex items-center justify-center w-6 h-6 rounded transition-all duration-150"
                  :class="sortField === 'msv' ? 'bg-[#DBDBDB]/20' : 'opacity-60'"
                >
                  <i
                    v-if="sortField === 'msv'"
                    :class="sortOrder === 'asc' ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"
                    class="text-[#DBDBDB] text-base"
                  ></i>
                  <i
                    v-else
                    class="fas fa-sort text-[#DBDBDB]/50 text-base"
                  ></i>
                </span>
              </div>
            </th>
          </tr>
        </thead>

        <tbody class="divide-y divide-gray-800 text-gray-200">
          <tr v-for="term in paginatedTerms" :key="term.id" class="hover:bg-[#1E1E3C]">
            <td class="px-4 py-3">{{ term.term }}</td>
            <td class="px-4 py-3 text-right text-white">{{ term.usage }}</td>
            <td class="px-4 py-3 text-right text-white">{{ term.msv }}</td>
          </tr>
          <tr v-if="paginatedTerms.length === 0">
            <td colspan="3" class="px-4 py-8 text-center text-white">
              No topical terms found.
            </td>
          </tr>
        </tbody>
      </table>

      <!-- ✅ PAGINATION (unchanged) -->
      <div
        v-if="!isLoadingTopicalTerms && totalTermsCount > 0"
        class="flex items-center justify-between px-4 py-3 text-white text-sm"
      >
        <div>
          {{ (currentPage - 1) * itemsPerPage + 1 }} -
          {{ Math.min(currentPage * itemsPerPage, totalTermsCount) }}
          of {{ totalTermsCount }} results shown
        </div>

        <div class="flex items-center space-x-2">
          <button
            @click="previousPage"
            :disabled="currentPage === 1"
            class="w-8 h-8 flex items-center justify-center rounded-md text-gray-300 hover:text-white hover:bg-[#1E1E3C] disabled:opacity-40"
          >
            <i class="fas fa-chevron-left text-xs"></i>
          </button>

          <button
            v-for="page in visiblePages"
            :key="page"
            @click="goToPage(page)"
            :class="[
              'w-8 h-8 flex items-center justify-center rounded-md text-sm transition-all duration-150',
              page === currentPage
                ? 'bg-[#2563EB] text-white'
                : 'text-gray-300 hover:bg-[#1E1E3C]'
            ]"
          >
            {{ page }}
          </button>

          <button
            @click="nextPage"
            :disabled="currentPage === totalTermsPages"
            class="w-8 h-8 flex items-center justify-center rounded-md text-gray-300 hover:text-white hover:bg-[#1E1E3C] disabled:opacity-40"
          >
            <i class="fas fa-chevron-right text-xs"></i>
          </button>
        </div>
      </div>
    </div>
  </div>


  <!-- ✅ QUESTIONS TABLE -->
<div v-else-if="activeTab === 'questions'" class="bg-[#131327] rounded-lg overflow-hidden">

  <!-- 🔄 Loading -->
  <div v-if="isLoadingQuestions" class="flex items-center justify-center py-12">
    <div class="flex items-center space-x-2">
      <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-500"></div>
      <span class="text-white">Loading questions...</span>
    </div>
  </div>

  <!-- ⚠️ Timeout/Error -->
  <div
    v-else-if="questionsTimeoutError"
    class="bg-[#3B0A0A] text-[#F87171] px-4 py-3 rounded-lg flex flex-col items-center space-y-2"
  >
    <div class="flex items-center space-x-2">
      <i class="fas fa-exclamation-triangle"></i>
      <span>{{ questionsTimeoutError }}</span>
    </div>
    <button
      @click="fetchQuestions"
      class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm"
    >
      Retry
    </button>
  </div>

  <!-- Legacy Fallback Error -->
  <div v-else-if="questionsError" class="py-8 text-center">
    <div class="text-red-400 mb-2">{{ questionsError }}</div>
    <button
      @click="fetchQuestions"
      class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700"
    >
      Try Again
    </button>
  </div>

  <!-- ✅ Table -->
  <div v-else>
    <table class="min-w-full text-sm">
      <thead class="bg-[#1E1E3C] text-gray-300 uppercase">
        <tr>
          <th class="px-4 py-3 text-left text-xs font-medium">KEYWORDS</th>
          <th
            class="px-4 py-3 text-right text-xs font-medium cursor-pointer"
            @click="sortBy('usage')"
          >
            USAGE
          </th>
          <th
            class="px-4 py-3 text-right text-xs font-medium cursor-pointer"
            @click="sortBy('cpc')"
          >
            CPC
          </th>
          <th
            class="px-4 py-3 text-right text-xs font-medium cursor-pointer"
            @click="sortBy('sv')"
          >
            SV
          </th>
        </tr>
      </thead>

      <tbody class="divide-y divide-gray-800 text-gray-200">
        <tr
          v-for="q in paginatedQuestions"
          :key="q.keyword"
          class="hover:bg-[#1E1E3C]"
        >
          <td class="px-4 py-3">{{ q.question }}</td>
          <td class="px-4 py-3 text-right text-white">{{ q.usage_count }}</td>
          <td class="px-4 py-3 text-right text-white">{{ q.cpc }}</td>
          <td class="px-4 py-3 text-right text-white">{{ q.search_volume }}</td>
        </tr>
        <tr v-if="questionsData.length === 0">
          <td colspan="4" class="px-4 py-8 text-center text-white">
            No questions found for this keyword.
          </td>
        </tr>
      </tbody>
    </table>

    <!-- ✅ PAGINATION (unchanged) -->
    <div
      v-if="!isLoadingQuestions && totalQuestionsCount > 0"
      class="flex items-center justify-between px-4 py-3 text-white text-sm"
    >
      <div>
        {{ (questionsPage - 1) * itemsPerPage + 1 }} -
        {{ Math.min(questionsPage * itemsPerPage, totalQuestionsCount) }}
        of {{ totalQuestionsCount }} results shown
      </div>

      <div class="flex items-center space-x-2">
        <button
          @click="previousQuestionsPage"
          :disabled="questionsPage === 1"
          class="w-8 h-8 flex items-center justify-center rounded-md text-gray-300 hover:text-white hover:bg-[#1E1E3C] disabled:opacity-40"
        >
          <i class="fas fa-chevron-left text-xs"></i>
        </button>

        <button
          v-for="page in visibleQuestionPages"
          :key="page"
          @click="goToQuestionsPage(page)"
          :class="[
            'w-8 h-8 flex items-center justify-center rounded-md text-sm transition-all duration-150',
            page === questionsPage
              ? 'bg-[#2563EB] text-white'
              : 'text-gray-300 hover:bg-[#1E1E3C]'
          ]"
        >
          {{ page }}
        </button>

        <button
          @click="nextQuestionsPage"
          :disabled="questionsPage === totalQuestionsPages"
          class="w-8 h-8 flex items-center justify-center rounded-md text-gray-300 hover:text-white hover:bg-[#1E1E3C] disabled:opacity-40"
        >
          <i class="fas fa-chevron-right text-xs"></i>
        </button>
      </div>
    </div>
  </div>
</div>

</div>
  
        <!-- Recommended Common Backlinks -->
        <div class="mb-8">
          <h2 class="font-urbanist text-[24px] font-semibold text-white leading-[100%]">
            Recommended Common Backlinks
          </h2>
          <p
            class="font-urbanist font-normal text-[16px] leading-[100%] text-[#9CA3AF] mb-[30px] max-w-[952px]"
          >
            Common backlinks are domains that are linking to at least 4 competitors from Top 20.
          </p>

          <div class="bg-[#19192D] rounded-xl overflow-hidden shadow-sm">
            <!-- 🔄 Loading -->
            <div
              v-if="isLoadingBacklinks"
              class="flex items-center justify-center py-12 bg-[#19192D]"
            >
              <div class="flex items-center space-x-2">
                <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-[#4B9EFF]"></div>
                <span class="text-white">Loading backlinks...</span>
              </div>
            </div>

            <!-- ⚠️ Timeout / Error -->
            <div
              v-else-if="backlinksTimeoutError"
              class="bg-[#3B0A0A] text-[#F87171] px-4 py-3 rounded-lg flex flex-col items-center space-y-2"
            >
              <div class="flex items-center space-x-2">
                <i class="fas fa-exclamation-triangle"></i>
                <span>{{ backlinksTimeoutError }}</span>
              </div>
              <button
                @click="fetchBacklinks"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm"
              >
                Retry
              </button>
            </div>

            <!-- ✅ Data Table -->
            <table v-else class="min-w-full text-left">
              <thead class="bg-[#242447] border-b border-[#2A2A50]">
                <tr>
                  <th class="px-4 py-3 text-xs font-medium text-white uppercase tracking-wider text-left">
                    DOMAIN
                  </th>
                  <th class="px-4 py-3 text-xs font-medium text-white uppercase tracking-wider text-center">
                    DOMAIN<br />AUTHORITY
                  </th>
                  <th class="px-4 py-3 text-xs font-medium text-white uppercase tracking-wider text-center">
                    COMPETITORS WITH LINKS
                  </th>
                </tr>
              </thead>

             <tbody class="divide-y divide-[#2A2A50] bg-[#19192D]">
              <template v-for="(backlink, index) in paginatedBacklinks" :key="index">
            <!-- Main domain row -->
            <tr 
              class="hover:bg-[#2A2A50] transition-colors duration-150 cursor-pointer"
              @click="toggleBacklink(index)"
            >
              <td class="px-4 py-3">
                <a
                  :href="backlink.url"
                  target="_blank"
                  class="text-[#4B9EFF] hover:text-[#79B8FF] text-sm flex items-center"
                >
                  {{ backlink.domain }}
                  <i class="fas fa-external-link-alt ml-2 text-xs"></i>
                </a>
              </td>

              <td class="px-4 py-3 text-center">
                <div class="flex items-center justify-center">
                  <div class="w-2 h-2 bg-[#4B9EFF] rounded-full mr-2"></div>
                  <span class="text-sm font-semibold text-gray-300">
                    {{ backlink.authority }}
                  </span>
                </div>
              </td>

              <td class="px-4 py-3 text-center">
                <span class="inline-flex items-center text-sm text-gray-300">
                  {{ backlink.competitorsWithLinks }}
                  <i
                    :class="openBacklinks.includes(index)
                      ? 'fas fa-chevron-up text-white ml-2'
                      : 'fas fa-chevron-down text-white ml-2'"
                  ></i>
                </span>
              </td>
            </tr>

            <!-- Expanded backlink details -->
            <tr v-if="openBacklinks.includes(index)">
              <td colspan="3" class="bg-[#1E1E3C] px-6 py-4 border-t border-[#2A2A50]">
                <div v-if="backlink.backlinks.length" class="max-h-80 overflow-y-auto rounded-md border border-[#2A2A50]">
          <table class="w-full text-sm text-gray-300">
            <thead class="sticky top-0 bg-[#242447] border-b border-[#2A2A50] z-10">
              <tr class="text-gray-400 uppercase text-xs">
                <th class="text-left py-2 px-3">BACKLINK</th>
                <th class="text-center py-2 px-3">PA</th>
                <th class="text-left py-2 px-3">COMPETITOR</th>
              </tr>
            </thead>
            <tbody>
              <tr
                v-for="(bl, blIndex) in backlink.backlinks"
                :key="blIndex"
                class="hover:bg-[#2A2A50] transition-colors"
              >
                <td class="py-2 px-3">
                  <a
                    :href="bl.backlinkUrl"
                    target="_blank"
                    class="text-[#4B9EFF] hover:text-[#79B8FF]"
                  >
                    {{ bl.backlinkUrl }}
                  </a>
                </td>
                <td class="text-center py-2 px-3 text-white font-medium">
                  {{ bl.pa }}
                </td>
                <td class="py-2 px-3">
                  <a
                    :href="'https://' + bl.competitor"
                    target="_blank"
                    class="text-[#4B9EFF] hover:text-[#79B8FF]"
                  >
                    {{ bl.competitor }}
                  </a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

              <div v-else class="text-white text-sm">
                No backlinks found for this domain.
              </div>
            </td>
          </tr>
              </template>
              </tbody>

            </table>

            <!-- Pagination -->
            <div
              v-if="!isLoadingBacklinks && backlinks.length > 0"
              class="bg-[#1E1E3C] px-4 py-3 flex items-center justify-between border-t border-[#2A2A50]"
            >
              <div class="text-sm text-white">
                {{ (currentBacklinksPage - 1) * backlinksPerPage + 1 }} -
                {{ Math.min(currentBacklinksPage * backlinksPerPage, backlinks.length) }} of
                {{ backlinks.length }} results shown
              </div>
              <div class="flex items-center space-x-2">
                <button
                  @click="previousBacklinksPage"
                  :disabled="currentBacklinksPage === 1"
                  class="w-8 h-8 flex items-center justify-center rounded border border-[#2A2A50] text-white 
                        hover:bg-[#2A2A50] disabled:opacity-40"
                >
                  <i class="fas fa-chevron-left text-xs"></i>
                </button>

                <button
                  v-for="page in backlinksTotalPages"
                  :key="page"
                  @click="currentBacklinksPage = page"
                  :class="[
                    'w-8 h-8 text-sm flex items-center justify-center rounded border transition-all duration-150',
                    page === currentBacklinksPage
                      ? 'bg-[#0B5FFF] text-white border-[#0B5FFF]'
                      : 'border-[#2A2A50] text-gray-300 hover:bg-[#2A2A50]'
                  ]"
                >
                  {{ page }}
                </button>

                <button
                  @click="nextBacklinksPage"
                  :disabled="currentBacklinksPage === backlinksTotalPages"
                  class="w-8 h-8 flex items-center justify-center rounded border border-[#2A2A50] text-white 
                        hover:bg-[#2A2A50] disabled:opacity-40"
                >
                  <i class="fas fa-chevron-right text-xs"></i>
                </button>
              </div>
            </div>
          </div>
        </div>


  
      <!-- Recommended Inlinks -->
      <div class="mb-8 bg-[#19192D] p-4 rounded-lg">
        <!-- Header -->
        <div class="flex items-center justify-between mb-3">
          <h2 class="font-urbanist text-[24px] font-semibold text-white leading-[100%]">
            Recommended Inlinks
          </h2>
        </div>

        <!-- Description -->
        <p class="font-urbanist font-normal text-[16px] leading-[100%] text-[#9CA3AF] mb-[30px] max-w-[952px]">
          Internal links are hyperlinks that point to pages within the same domain.
          They help webcrawlers understand how your content is structured and related.
          Add relevant internal links to improve SEO and navigation.
        </p>

        <!-- 🔄 Loader -->
        <div v-if="isLoadingInlinks" class="flex items-center justify-center py-12">
          <div class="flex items-center space-x-2">
            <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-500"></div>
            <span class="text-white">Loading internal links...</span>
          </div>
        </div>

        <!-- ⚠️ Timeout/Error Message -->
        <div
          v-else-if="inlinkTimeoutError"
          class="bg-[#3B0A0A] text-[#F87171] px-4 py-3 rounded-lg flex items-center space-x-2"
        >
          <i class="fas fa-exclamation-triangle"></i>
          <span>{{ inlinkTimeoutError }}</span>
        </div>

        <!-- ✅ Table -->
        <div v-else class="bg-[#19192D] rounded-lg overflow-hidden">
          <table class="min-w-full text-sm text-gray-200">
            <thead class="bg-[#242447] text-gray-300 uppercase text-xs font-medium">
              <tr>
                <th class="px-4 py-3 text-left">INLINKING PAGES</th>
                <th class="px-4 py-3 text-left">IS LINKING</th>
                <th class="px-4 py-3 text-center"></th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[#2A2A50]">
              <tr
                v-for="link in paginatedInternalLinks"
                :key="link.id"
                class="hover:bg-[#1E1E3C] transition-colors duration-150"
              >
                <td class="px-4 py-3">
                  <a
                    :href="link.url"
                    target="_blank"
                    class="text-blue-400 hover:text-blue-300 break-all"
                  >
                    {{ link.url }}
                  </a>
                </td>
                <td class="px-4 py-3">
                  <i
                    v-if="link.isLinking"
                    class="fas fa-check text-green-400 text-sm mr-2"
                  ></i>
                  <i
                    v-else
                    class="fas fa-times text-white text-sm mr-2"
                  ></i>
                </td>
                <td class="px-4 py-3 text-center relative">
                    <button
                        @click.stop="toggleMenu(link)"
                        class="menu-button text-white hover:text-gray-300 p-2 rounded"
                      >
                        <i class="fas fa-ellipsis-v"></i>
                      </button>

                      <div
                        v-if="link.showMenu"
                        class="menu-dropdown absolute right-4 mt-2 w-44 bg-[#242447] border border-[#2A2A50] rounded-lg shadow-lg z-50"
                      >
                        <button
                          @click="removeInlink(link)"
                          class="w-full text-left px-4 py-2 text-red-400 hover:bg-[#1E1E3C] hover:text-red-300 transition-colors"
                        >
                          <i class="fas fa-trash-alt mr-2"></i> Remove Suggestion
                        </button>
                      </div>
                  </td>
              </tr>

              <tr v-if="paginatedInternalLinks.length === 0">
                <td colspan="3" class="px-4 py-8 text-center text-white">
                  No internal links found.
                </td>
              </tr>
            </tbody>
          </table>

          <!-- Pagination -->
          <div
            v-if="!isLoadingInlinks"
            class="bg-[#19192D] px-4 py-3 flex items-center justify-between border-t border-[#2A2A50]"
          >
            <div class="text-sm text-white">
              {{ (inlinksCurrentPage - 1) * inlinksPerPage + 1 }} -
              {{ Math.min(inlinksCurrentPage * inlinksPerPage, filteredInternalLinks.length) }}
              of {{ filteredInternalLinks.length }} results shown
            </div>

            <div class="flex items-center space-x-2">
              <button
                @click="inlinksCurrentPage--"
                :disabled="inlinksCurrentPage === 1"
                class="px-3 py-1 text-sm rounded border border-[#2A2A50] text-gray-300 hover:bg-[#1E1E3C] disabled:opacity-50"
              >
                Prev
              </button>

              <button
                v-for="page in totalInlinkPages"
                :key="page"
                @click="inlinksCurrentPage = page"
                :class="[
                  'px-3 py-1 text-sm min-w-[32px] rounded border transition-all duration-150',
                  page === inlinksCurrentPage
                    ? 'bg-blue-600 text-white border-blue-600 shadow-sm'
                    : 'bg-transparent text-gray-300 border-[#2A2A50] hover:bg-[#1E1E3C]'
                ]"
              >
                {{ page }}
              </button>

              <button
                @click="inlinksCurrentPage++"
                :disabled="inlinksCurrentPage === totalInlinkPages"
                class="px-3 py-1 text-sm rounded border border-[#2A2A50] text-gray-300 hover:bg-[#1E1E3C] disabled:opacity-50"
              >
                Next
              </button>

              <select
                v-model="inlinksPerPage"
                class="ml-4 border border-[#2A2A50] bg-[#19192D] text-gray-300 rounded text-sm px-2 py-1 focus:ring-blue-500 focus:border-blue-500"
              >
                <option value="5">5 / page</option>
                <option value="10">10 / page</option>
                <option value="20">20 / page</option>
              </select>
            </div>
          </div>
        </div>
      </div>



      <!-- Recommended Outlinks -->
      <div class="mb-8 bg-[#19192D] p-4 rounded-lg">
        <!-- Header -->
        <div class="flex items-center justify-between mb-3">
          <h2 class="font-urbanist text-[24px] font-semibold text-white leading-[100%]">
            Recommended Outlinks
          </h2>
        </div>

        <!-- Description -->
        <p class="font-urbanist font-normal text-[16px] leading-[100%] text-[#9CA3AF] mb-[30px] max-w-[952px]">
          Outlinks provide your content with greater authority and give webcrawlers more context about your content.
          Include relevant outlinks to improve your SEO performance.
        </p>

        <!-- 🔄 Loader -->
        <div v-if="isLoadingOutlinks" class="flex items-center justify-center py-10">
          <div class="flex items-center space-x-3">
            <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
            <span class="text-gray-400">Fetching Outlinks...</span>
          </div>
        </div>

        <!-- ⚠️ Timeout or Error Message -->
        <div
          v-else-if="outlinkTimeoutError"
          class="bg-[#3B0A0A] text-[#F87171] px-4 py-3 rounded-lg flex items-center space-x-2"
        >
          <i class="fas fa-exclamation-triangle"></i>
          <span>{{ outlinkTimeoutError }}</span>
        </div>

        <!-- ✅ Outlinks Accordion -->
        <!-- ✅ Outlinks Accordion -->
        <!-- ✅ Outlinks Accordion -->
<div v-else>
  <div
    v-for="(keywordBlock, index) in processedOutlinks"
    :key="index"
    class="bg-[#19192D] rounded-lg overflow-hidden mb-4"
  >
    <!-- Accordion Header -->
    <div
      @click="toggleOutlink(index)"
      class="flex items-center justify-between px-4 py-3 cursor-pointer hover:bg-[#1E1E3C] transition-colors duration-150"
    >
      <span class="text-white font-medium text-base">
        {{ keywordBlock.term }}
      </span>

      <i
        :class="openOutlinks.includes(index) ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"
        class="text-xs text-white"
      ></i>
    </div>

    <!-- Accordion Body -->
    <transition name="fade">
      <div
        v-if="openOutlinks.includes(index)"
        class="border-t border-[#2A2A50] bg-[#19192D]"
      >
        <div class="p-4">
          <!-- Tabs -->
          <div class="mb-4">
            <nav class="flex space-x-2">
                <button
                  @click="() => { keywordBlock.activeTab = 'all'; keywordBlock.currentPage = 1 }"
                  :class="[
                    keywordBlock.activeTab === 'all'
                      ? 'bg-[#EAEAEA] text-[#0B0B1F]'
                      : 'bg-transparent text-white hover:text-white',
                    'rounded-[12px] px-4 py-2 font-medium text-sm transition-all duration-200'
                  ]"
                >
                  All
                </button>

                <button
                  @click="() => { keywordBlock.activeTab = 'linked'; keywordBlock.currentPage = 1 }"
                  :class="[
                    keywordBlock.activeTab === 'linked'
                      ? 'bg-[#EAEAEA] text-[#0B0B1F]'
                      : 'bg-transparent text-white hover:text-white',
                    'rounded-[12px] px-4 py-2 font-medium text-sm transition-all duration-200'
                  ]"
                >
                  Linked
                </button>

                <button
                  @click="() => { keywordBlock.activeTab = 'notLinked'; keywordBlock.currentPage = 1 }"
                  :class="[
                    keywordBlock.activeTab === 'notLinked'
                      ? 'bg-[#EAEAEA] text-[#0B0B1F]'
                      : 'bg-transparent text-white hover:text-white',
                    'rounded-[12px] px-4 py-2 font-medium text-sm transition-all duration-200'
                  ]"
                >
                  Not Linked
                </button>
              </nav>
          </div>

          <!-- Show only not linking -->
          <label class="flex items-center space-x-2 mb-4">
            <input
                type="checkbox"
                v-model="keywordBlock.showOnlyNotLinking"
                @change="keywordBlock.currentPage = 1"
                class="rounded border-[#2A2A50] bg-[#19192D] text-blue-500 focus:ring-blue-500"
              />
            <span class="text-sm text-gray-300">Show only not linking</span>
          </label>

          <!-- Table -->
          <table class="min-w-full text-sm text-gray-200">
            <thead class="bg-[#242447] text-gray-300 uppercase text-xs font-medium">
              <tr>
                <th class="px-4 py-3 text-left">OUTLINKING PAGES</th>
                <th class="px-4 py-3 text-left">IS LINKING</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[#2A2A50]">
             <tr
                v-for="page in paginatedPages(keywordBlock)"
                :key="page.url"
                class="hover:bg-[#1E1E3C] transition-colors duration-150 relative"
              >
                <td class="px-4 py-3">
                  <a
                    :href="page.url"
                    target="_blank"
                    class="text-blue-400 hover:text-blue-300 break-all"
                  >
                    {{ page.url }}
                  </a>
                </td>

                <td class="px-4 py-3 flex items-center justify-between">
  <div>
    <i v-if="page.isLinking" class="fas fa-check text-green-400"></i>
    <i v-else class="fas fa-times text-white"></i>
  </div>

  <!-- 3-dot menu -->
  <div class="relative">
    <button
  @click.stop="toggleMenu(page)"
  class="menu-button text-gray-300 hover:text-white p-2 rounded focus:outline-none"
>
  <i class="fas fa-ellipsis-v"></i>
</button>

<div
  v-if="page.showMenu"
  class="menu-dropdown absolute right-0 mt-2 w-44 bg-[#242447] border border-[#2A2A50] rounded-lg shadow-lg z-50"
>
  <button
    @click="removeOutlink(page, keywordBlock)"
    class="w-full text-left px-4 py-2 text-red-400 hover:bg-[#1E1E3C] hover:text-red-300 transition-colors"
  >
    <i class="fas fa-trash-alt mr-2"></i> Remove Suggestion
  </button>
</div>

  </div>
</td>

              </tr>


              <tr v-if="paginatedPages(keywordBlock).length === 0">
                <td colspan="2" class="px-4 py-8 text-center text-white">
                  No outlinks found.
                </td>
              </tr>
            </tbody>
          </table>

          <!-- Pagination -->
          <div class="bg-[#19192D] px-4 py-3 flex items-center justify-between border-t border-[#2A2A50]">
            <div class="text-sm text-white">
              {{ (keywordBlock.currentPage - 1) * keywordBlock.perPage + 1 }} -
              {{ Math.min(keywordBlock.currentPage * keywordBlock.perPage, getFilteredOutlinkPages(keywordBlock).length) }}
              of {{ getFilteredOutlinkPages(keywordBlock).length }} results shown
            </div>

            <div class="flex items-center space-x-2">
              <button
                @click="keywordBlock.currentPage--"
                :disabled="keywordBlock.currentPage === 1"
                class="px-3 py-1 text-sm rounded border border-[#2A2A50] text-gray-300 hover:bg-[#1E1E3C] disabled:opacity-50"
              >Prev</button>

              <button
                v-for="page in totalOutlinkPages(keywordBlock)"
                :key="page"
                @click="keywordBlock.currentPage = page"
                :class="[
                  'px-3 py-1 text-sm min-w-[32px] rounded border transition-all duration-150',
                  page === keywordBlock.currentPage
                    ? 'bg-blue-600 text-white border-blue-600 shadow-sm'
                    : 'bg-transparent text-gray-300 border-[#2A2A50] hover:bg-[#1E1E3C]'
                ]"
              >{{ page }}</button>

              <button
                @click="keywordBlock.currentPage++"
                :disabled="keywordBlock.currentPage === totalOutlinkPages(keywordBlock)"
                class="px-3 py-1 text-sm rounded border border-[#2A2A50] text-gray-300 hover:bg-[#1E1E3C] disabled:opacity-50"
              >Next</button>

              <select
                v-model="keywordBlock.perPage"
                class="ml-4 border border-[#2A2A50] bg-[#19192D] text-gray-300 rounded text-sm px-2 py-1 focus:ring-blue-500 focus:border-blue-500"
              >
                <option value="5">5 / page</option>
                <option value="10">10 / page</option>
                <option value="20">20 / page</option>
              </select>
            </div>
          </div>
        </div>
      </div>
    </transition>
  </div>
</div>


      </div>



      </div>
  
      <!-- Right Panel -->
      <div class="w-1/2 bg-[#19192D] p-6 overflow-y-auto">
        <!-- 🔥 Meta Tags Section -->
        <div v-if="isLoadingPageStructure" class="flex items-center justify-center py-20">
          <div class="flex items-center space-x-3">
            <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
            <span class="text-gray-600">Analyzing Meta Tags</span>
          </div>
        </div>

        <div v-else class="mb-8 bg-[#19192D] p-6 rounded-xl">
          <!-- Header -->
          <h2 class="text-[22px] font-semibold text-white mb-5 font-urbanist">
            Meta Tags
          </h2>

          <div class="space-y-3">
            <div
              v-for="(meta, index) in metaTags"
              :key="index"
              class="bg-[#19192D] rounded-xl overflow-hidden transition-all duration-200"
            >
              <!-- Header Row -->
              <div
                @click="toggleMeta(index)"
                class="flex items-center justify-between px-5 py-4 cursor-pointer hover:bg-[#1E1E3C] transition-colors duration-200"
              >
                <!-- Left: Icon + Title -->
                <div class="flex items-center space-x-3">
                  <div
                    class="flex items-center justify-center w-[24px] h-[24px] rounded-md bg-[#0B5FFF] text-white shadow-[0_0_8px_rgba(11,95,255,0.5)]"
                  >
                    <i
                      :class="openMetas.includes(index) ? 'fas fa-minus' : 'fas fa-plus'"
                      class="text-[10px] leading-none"
                    ></i>
                  </div>

                  <div class="text-[15px] font-medium text-white font-urbanist">
                    {{ meta.title }}
                  </div>
                </div>

                <!-- Right: Status Badge -->
                <div class="flex items-center space-x-2">
                  <span
                    :class="[
                      'text-xs font-medium px-3 py-[3px] rounded-full capitalize font-urbanist',
                      meta.status === 'Missing'
                        ? 'bg-[#3B0A0A] text-[#F87171]'      /* 🔴 Missing */
                        : ['Contained', 'Present', 'Indexing', 'Found', 'Self-Referential'].includes(meta.status)
                        ? 'bg-[#0C2E1E] text-[#4ADE80]'     /* 🟢 Found or valid */
                        : meta.status === 'Not contained'
                        ? 'bg-[#3B0A0A] text-[#F87171]'      /* 🔴 Still red */
                        : meta.status === 'Average'
                        ? 'bg-[#332C13] text-[#FACC15]'      /* 🟡 Info */
                        : 'bg-[#1F1F3D] text-gray-300'       /* ⚪ Default */
                    ]"
                  >
                    {{ meta.status }}
                  </span>

                  <i
                    :class="openMetas.includes(index) ? 'fas fa-chevron-up' : 'fas fa-chevron-down'"
                    class="text-xs text-white transition-transform"
                  ></i>
                </div>
              </div>

              <!-- Expanded Content -->
              <div
                v-if="openMetas.includes(index)"
                class="border-t border-[#2A2A50] p-4 bg-[#19192D]"
              >

                <!-- ✅ Message Box -->
                <div
                  v-if="meta.message"
                  :class="[
                    'rounded-lg p-3 mb-3 flex items-center space-x-2 border transition-all duration-300',
                    meta.status === 'Missing'
                      ? 'bg-[#3B0A0A] border border-[#5E1C1C]'        /* 🔴 Missing */
                      : ['Contained', 'Present', 'Indexing', 'Found', 'Self-Referential'].includes(meta.status)
                      ? 'bg-[#0E3721] border border-[#1F5130]'         /* 🟢 Found */
                      : meta.status === 'Average'
                      ? 'bg-[#332C13] border border-[#5B4A1D]'         /* 🟡 Info */
                      : 'bg-[#242447] border border-[#2A2A50]'         /* ⚪ Default */
                  ]"
                >
                  <i
                    :class="[
                      'text-xs',
                      meta.status === 'Missing'
                        ? 'fas fa-exclamation-triangle text-red-400'
                        : ['Contained', 'Present', 'Indexing', 'Found', 'Self-Referential'].includes(meta.status)
                        ? 'fas fa-check-circle text-green-400'
                        : meta.status === 'Average'
                        ? 'fas fa-info-circle text-yellow-300'
                        : 'fas fa-exclamation-triangle text-gray-400'
                    ]"
                  ></i>

                  <span
                    :class="[
                      'text-sm',
                      meta.status === 'Missing'
                        ? 'text-red-400 font-semibold'
                        : ['Contained', 'Present', 'Indexing', 'Found', 'Self-Referential'].includes(meta.status)
                        ? 'text-green-300 font-medium'
                        : meta.status === 'Average'
                        ? 'text-yellow-300 font-medium'
                        : 'text-gray-200'
                    ]"
                  >
                    {{ meta.message }}
                  </span>
                </div>

                <!-- ✅ Meta Tag Content (hide Sitemap XML if Not contained) -->
                <div
                  v-if="meta.content && !(meta.title === 'Sitemap' && meta.status === 'Not contained')"
                  class="text-sm bg-[#19192D] p-3 rounded border border-[#2A2A50] text-gray-300 max-h-60 overflow-y-auto scrollbar-thin scrollbar-thumb-[#3A3A5C] scrollbar-track-[#1E1E3C]"
                >
                  <!-- Robots.txt Lines -->
                  <div
                    v-if="meta.title === 'Robots.txt'"
                    class="space-y-1 font-mono text-sm text-gray-300"
                  >
                    <div
                      v-for="(line, lineIndex) in meta.content.split('\n')"
                      :key="lineIndex"
                    >
                      <div v-if="line.trim() === ''" class="h-2"></div>
                      <div v-else>{{ line.trim() }}</div>
                    </div>
                  </div>

                  <!-- Normal Content -->
                  <div v-else>{{ meta.content }}</div>
                </div>

                <!-- No details -->
                <div
                  v-else
                  class="text-sm text-white italic text-center py-2"
                >
                  No details available.
                </div>
              </div>
            </div>
          </div>
        </div>

  
        <!-- Rich Media & Tags Section -->
        <div v-if="isLoadingPageStructure" class="flex items-center justify-center py-20">
          <div class="flex items-center space-x-3">
            <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
            <span class="text-gray-600">Analyzing Rich Media & Tags</span>
          </div>
        </div>
        <div v-else class="mb-8 bg-[#19192D] p-6 rounded-xl">
          <h2 class="text-lg font-semibold text-white mb-4">RICH MEDIA & TAGS</h2>
          
          <div class="space-y-3">
            <div
              v-for="(media, index) in richMedia"
              :key="index"
              class="bg-[#19192D] rounded-lg"
            >
              <div 
                @click="toggleRichMedia(index)"
                class="p-4 cursor-pointer"
              >
                <div class="flex items-center justify-between mb-2">
                  <div class="flex items-center space-x-2">
                      <i
                      :class="{
                        'fas fa-heading text-white': media.title === 'Headers',
                        'fas fa-image text-white': media.title === 'Images',
                        'fas fa-video text-white': media.title === 'Videos',
                        'fas fa-window-maximize text-white': media.title === 'Iframes',
                        'fas fa-up-right-from-square text-white': media.title === 'External Links',
                        'fas fa-link text-white rotate-45': media.title === 'Internal Links',
                        'fas fa-layer-group text-white': media.title === 'Schema',
                        'fas fa-share-alt text-white': media.title === 'Social',
                        'fas fa-code text-white': media.title === 'Javascript'
                      }"
                      class="text-base"
                    ></i>
                    <span class="text-sm font-medium text-gray-900 text-white">{{ media.title }}</span>
                  </div>
                  <div class="flex items-center space-x-2">
                    <span class="text-sm text-white">{{ media.count }}</span>
                    <i :class="openRichMedia.includes(index) ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" class="text-xs text-white transition-transform"></i>
                  </div>
                </div>
                
                <div :class="media.statusBg" class="rounded p-2 flex items-center">
                  <i :class="[media.statusIconClass, media.statusColor]" class="text-xs mr-2"></i>
                  <span :class="media.statusColor" class="text-xs">{{ media.status }}</span>
                </div>
              </div>
              
              <!-- Expanded Rich Media Content -->
              <div v-if="openRichMedia.includes(index)" :class="(media.title === 'Javascript' || media.title === 'Internal Links' || media.title === 'External Links' || media.title === 'Images' || media.title === 'Schema' || media.title === 'Social') ? 'bg-[#19192D]' : 'bg-[#19192D] p-4'">
                <div class="text-sm text-gray-700" :class="(media.title === 'Images' || media.title === 'External Links' || media.title === 'Schema' || media.title === 'Social' || media.title==='headers') ? '' : 'p-4'">
                  <p class="text-white text-center"><strong>Details:</strong> {{ media.details }}</p>


                  <!-- ✅ Headers Card (Simplified like screenshot) -->
                  <!-- 🟩 Headers Card -->
                  <div
                    v-if="media.title === 'Headers'"
                    class="bg-[#19192D] mt-4 rounded-xl overflow-hidden"
                  >
                    <!-- Title + Status -->
                    <div class="flex items-center justify-between px-4 py-3 border-b border-[#2A2A50]">
                      <div class="flex items-center space-x-2">
                        <i class="fas fa-heading text-white"></i>
                        <span class="text-sm font-medium text-white">Headers</span>
                      </div>
                      <span
                        :class="[
                          'text-sm font-medium',
                          headersData.status === 'Good'
                            ? 'text-green-500'
                            : headersData.status === 'Warning'
                            ? 'text-yellow-500'
                            : 'text-red-500'
                        ]"
                      >
                        {{ headersData.status || 'Missing' }}
                      </span>
                    </div>

                    <!-- Message -->
                    <div
                      v-if="headersData.message"
                      :class="[
                        'px-4 py-3 flex items-center space-x-2 text-sm font-medium',
                        headersData.status === 'Good'
                          ? 'text-green-400 bg-green-900/20'
                          : headersData.status === 'Warning'
                          ? 'text-yellow-400 bg-yellow-900/20'
                          : 'text-red-400 bg-red-900/20'
                      ]"
                    >
                      <i
                        :class="[
                          headersData.status === 'Good'
                            ? 'fas fa-check-circle'
                            : headersData.status === 'Warning'
                            ? 'fas fa-exclamation-triangle'
                            : 'fas fa-exclamation-circle'
                        ]"
                      ></i>
                      <span>{{ headersData.message }}</span>
                    </div>
                  </div>

                  <!-- Images Section -->
                  <div
                    v-if="media.title === 'Images'"
                    class="bg-[#19192D] mt-4 rounded-xl overflow-hidden"
                  >
                    <!-- 🔴 Alert -->
                    <div class="bg-[#3A1E1E] text-[#FF6B6B] text-sm font-medium px-4 py-3 flex items-center space-x-2">
                      <i class="fas fa-exclamation-triangle text-[#FF6B6B]"></i>
                      <span>{{ imagesCount }} Images missing Alt Tags</span>
                    </div>

                    <!-- Images Table -->
                    <div class="overflow-x-auto scrollbar-thin scrollbar-thumb-[#2A2A50] scrollbar-track-[#19192D]">
                      <table class="min-w-full text-sm text-gray-200 bg-[#19192D]">
                        <thead class="bg-[#242447] text-gray-300 uppercase text-xs font-medium">
                          <tr>
                            <th class="px-4 py-3 text-left">SRC/ALT</th>
                            <th class="px-4 py-3 text-right">DIM.</th>
                          </tr>
                        </thead>

                        <tbody class="bg-[#19192D] divide-y divide-[#2A2A50]">
                          <tr
                            v-for="(image, imgIndex) in paginatedImages"
                            :key="imgIndex"
                            class="hover:bg-[#2A2A50] transition-colors duration-150"
                          >
                            <td class="px-4 py-3 flex items-center space-x-3 bg-[#19192D]">
                              <img
                                :src="image.src && image.src.startsWith('http') ? image.src : 'https://via.placeholder.com/80x80?text=No+Image'"
                                :alt="image.alt || 'No alt text'"
                                class="w-12 h-12 object-cover rounded-md bg-[#1E1E3C] border border-[#2A2A50]"
                              />
                              <div class="flex flex-col">
                                <a
                                  :href="image.src"
                                  target="_blank"
                                  class="text-[#4B9EFF] hover:text-[#79B8FF] text-xs truncate max-w-[400px]"
                                >
                                  {{ image.src }}
                                </a>
                                <span class="text-[11px] text-white italic">
                                  {{ image.alt ? image.alt : '—' }}
                                </span>
                              </div>
                            </td>
                            <td class="px-4 py-3 text-right text-sm text-gray-300 bg-[#19192D]">
                              {{ image.dimensions }}
                            </td>
                          </tr>

                          <!-- Empty State -->
                          <tr v-if="!paginatedImages.length" class="bg-[#19192D]">
                            <td colspan="2" class="px-4 py-6 text-center text-white italic">
                              No images found.
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>


                <!-- 🔵 Pagination -->
                <div
                  class="bg-[#1E1E3C] px-4 py-3 flex items-center justify-between border-t border-[#2A2A50] rounded-b-xl"
                >
                  <div class="text-sm text-white">
                    {{ (currentImagePage - 1) * imagesPerPage + 1 }} -
                    {{ Math.min(currentImagePage * imagesPerPage, imagesCount) }} of
                    {{ imagesCount }} results shown
                  </div>

                  <div class="flex items-center space-x-2">
                    <!-- Prev -->
                    <button
                      @click="previousImagePage"
                      :disabled="currentImagePage === 1"
                      class="w-8 h-8 flex items-center justify-center rounded border border-[#2A2A50] text-white 
                            hover:bg-[#2A2A50] disabled:opacity-40"
                    >
                      <i class="fas fa-chevron-left text-xs"></i>
                    </button>

                    <!-- Page Numbers -->
                    <button
                      v-for="page in imageVisiblePages"
                      :key="page"
                      @click="currentImagePage = page"
                      :class="[
                        'w-8 h-8 text-sm flex items-center justify-center rounded border transition-all duration-150',
                        page === currentImagePage
                          ? 'bg-[#0B5FFF] text-white border-[#0B5FFF] shadow-md'
                          : 'border-[#2A2A50] text-gray-300 hover:bg-[#2A2A50]'
                      ]"
                    >
                      {{ page }}
                    </button>

                    <!-- Next -->
                    <button
                      @click="nextImagePage"
                      :disabled="currentImagePage === totalImagePages"
                      class="w-8 h-8 flex items-center justify-center rounded border border-[#2A2A50] text-white 
                            hover:bg-[#2A2A50] disabled:opacity-40"
                    >
                      <i class="fas fa-chevron-right text-xs"></i>
                    </button>
                  </div>
                </div>
              </div>




                  <div class="bg-[#19192D]" v-if="media.title === 'Iframes' && iframeData.count > 0">
                    <table class="min-w-full">
                      <thead>
                        <tr>
                          <th class="px-4 py-3 text-left text-xs font-medium text-white uppercase">Iframe Source</th>
                        </tr>
                      </thead>
                      <tbody class="bg-white divide-y divide-gray-200">
                        <tr v-for="(iframe, index) in iframeData.list" :key="index" class="hover:bg-gray-50">
                          <td class="px-4 py-3 text-sm text-blue-600 break-all bg-[#19192D]">
                            <a :href="iframe.src" target="_blank">{{ iframe.src }}</a>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                </div>  
                <!-- JavaScript Section -->
                    <div
                        v-if="media.title === 'Javascript'"
                        class="bg-[#19192D] rounded-xl mt-4 overflow-hidden select-none"
                      >
                        <!-- ✅ If there are JS files -->
                        <div v-if="javascriptData.count > 0" class="px-4 py-3">
                          <div
                            class="text-xs font-medium text-white uppercase tracking-wider mb-3 pb-2 border-b border-[#2A2A50]"
                          >
                            SOURCE
                          </div>

                          <!-- JS File List -->
                          <div class="space-y-2">
                            <div
                              v-for="(jsFile, jsIndex) in paginatedJavaScript"
                              :key="jsIndex"
                              class="py-2 px-4 rounded bg-transparent"
                            >
                              <div class="flex items-start">
                                <a
                                  :href="jsFile.src"
                                  target="_blank"
                                  class="text-[#4B9EFF] hover:text-[#79B8FF] text-sm break-words"
                                  :title="jsFile.src"
                                  style="word-break: break-all; overflow-wrap: anywhere;"
                                >
                                  {{ jsFile.src }}
                                  <i class="fas fa-external-link-alt ml-1 text-xs"></i>
                                </a>
                              </div>
                            </div>
                          </div>

                          <!-- 🔵 Pagination (RIGHT-ALIGNED) -->
                          <div
                            v-if="totalJavaScriptPages > 1"
                            class="mt-4 pt-4 border-t border-[#2A2A50] flex justify-end"
                          >
                            <div class="flex items-center space-x-2 text-sm text-gray-300">
                              <span class="text-white">Page:</span>

                              <button
                                @click="previousJavaScriptPage"
                                :disabled="currentJavaScriptPage === 1"
                                class="text-white hover:text-white disabled:opacity-40"
                              >
                                <i class="fas fa-chevron-left"></i>
                              </button>

                              <button
                                v-for="page in javaScriptVisiblePages"
                                :key="page"
                                @click="currentJavaScriptPage = page"
                                :class="[ 
                                  'px-2 py-1 rounded min-w-[32px] transition-all duration-150',
                                  page === currentJavaScriptPage
                                    ? 'bg-[#0B5FFF] text-white border border-[#0B5FFF]'
                                    : 'text-gray-300 border border-[#2A2A50] hover:bg-[#2A2A50]'
                                ]"
                              >
                                {{ page }}
                              </button>

                              <button
                                @click="nextJavaScriptPage"
                                :disabled="currentJavaScriptPage === totalJavaScriptPages"
                                class="text-white hover:text-white disabled:opacity-40"
                              >
                                <i class="fas fa-chevron-right"></i>
                              </button>
                            </div>
                          </div>
                        </div>

                        <!-- ✅ If there are NO issues found -->
                        <div
                          v-else
                          class="bg-[#0E1F0E] text-green-400 text-sm font-medium rounded-lg px-4 py-3 flex items-center space-x-2 mt-2 cursor-default"
                        >
                          <i class="fas fa-check-circle text-green-400"></i>
                          <span>No issues found</span>
                        </div>
                      </div>
                      
                  <!-- 🔗 Internal Links Section -->
                 
                <div v-if="media.title === 'Internal Links'" class="bg-[#19192D] rounded-xl overflow-hidden mt-4">

                    <!-- ✅ Scrollable Table Wrapper -->
                    <div class="overflow-x-auto custom-scrollbar">
                      <div class="min-w-[700px]">
                        
                        <!-- Table Header -->
                        <div class="bg-[#242447] px-6 py-3 border-b border-[#2A2A50]">
                          <div class="grid grid-cols-4 gap-4 items-center">
                            <div class="text-xs font-medium text-white uppercase tracking-wider">LNK/ANCHOR</div>
                            <div class="text-xs font-medium text-white uppercase tracking-wider text-center">FOUND IN</div>
                            <div class="text-xs font-medium text-white uppercase tracking-wider text-center">FOL</div>
                            <div class="text-xs font-medium text-white uppercase tracking-wider text-center">STAT.</div>
                          </div>
                        </div>

                        <!-- Table Body -->
                        <div class="divide-y divide-[#2A2A50] bg-[#19192D]">
                          <div
                            v-for="(link, linkIndex) in paginatedInternalLinksRich"
                            :key="linkIndex"
                            class="px-6 py-4 hover:bg-[#2A2A50] transition-colors duration-150"
                          >
                            <div class="grid grid-cols-4 gap-4 items-center">
                              <div>
                                <div class="text-sm text-[#4B9EFF] hover:text-[#79B8FF] break-all cursor-pointer">
                                  {{ link.url }}
                                </div>
                                <div class="text-sm text-gray-300 font-medium">{{ link.anchor }}</div>
                              </div>
                              <div class="text-center text-white text-sm">{{ link.foundIn }}</div>
                              <div class="text-center text-blue-400 text-sm font-medium">{{ link.fol }}</div>
                              <div
                                class="text-center text-sm font-semibold"
                                :class="link.stat === '200' ? 'text-green-400' : 'text-orange-400'"
                              >
                                {{ link.stat }}
                              </div>
                            </div>
                          </div>
                        </div>

                      </div>
                    </div>

                    <!-- ✅ Keep Pagination OUTSIDE of the scroll area -->
                    <div
                      v-if="totalInternalLinksPagesRich > 1"
                      class="bg-[#1E1E3C] px-6 py-3 border-t border-[#2A2A50] flex items-center justify-end space-x-2 rounded-b-xl"
                    >
                      <span class="text-sm text-white">Page:</span>

                      <!-- Prev -->
                      <button
                        @click="previousInternalLinksPageRich"
                        :disabled="currentInternalLinksPageRich === 1"
                        class="w-7 h-7 flex items-center justify-center border border-[#2A2A50] text-white rounded 
                              hover:bg-[#2A2A50] disabled:opacity-40"
                      >
                        <i class="fas fa-chevron-left text-xs"></i>
                      </button>

                      <!-- Page Numbers -->
                      <template v-for="(page, i) in visibleInternalPages" :key="`page-${page}-${i}`">
                        <button
                          v-if="page !== '...'"
                          @click="currentInternalLinksPageRich = page"
                          :class="[ 
                            'w-7 h-7 text-sm flex items-center justify-center rounded border transition-all duration-150',
                            Number(page) === Number(currentInternalLinksPageRich)
                              ? 'bg-[#0B5FFF] text-white border-[#0B5FFF]'
                              : 'border-[#2A2A50] text-gray-300 hover:bg-[#2A2A50]'
                          ]"
                        >
                          {{ page }}
                        </button>

                        <span
                          v-else
                          :key="`dots-${i}`"
                          class="text-white text-xs px-1 select-none"
                        >
                          …
                        </span>
                      </template>

                      <!-- Next -->
                      <button
                        @click="nextInternalLinksPageRich"
                        :disabled="currentInternalLinksPageRich === totalInternalLinksPagesRich"
                        class="w-7 h-7 flex items-center justify-center border border-[#2A2A50] text-white rounded 
                              hover:bg-[#2A2A50] disabled:opacity-40"
                      >
                        <i class="fas fa-chevron-right text-xs"></i>
                      </button>
                    </div>
                  </div>

                  <!-- External Links Section -->
                   
                  <div v-if="media.title === 'External Links'" class="bg-[#19192D] rounded-xl overflow-hidden mt-4">

                    <!-- ✅ Scrollable Table Wrapper -->
                    <div class="overflow-x-auto custom-scrollbar">
                      <div class="min-w-[700px]">
                        
                        <!-- Table Header -->
                        <div class="bg-[#242447] px-6 py-3 border-b border-[#2A2A50]">
                          <div class="grid grid-cols-4 gap-4 items-center">
                            <div class="text-xs font-medium text-white uppercase tracking-wider">LNK/ANCHOR</div>
                            <div class="text-xs font-medium text-white uppercase tracking-wider text-center">FOUND IN</div>
                            <div class="text-xs font-medium text-white uppercase tracking-wider text-center">FOL</div>
                            <div class="text-xs font-medium text-white uppercase tracking-wider text-center">STAT.</div>
                          </div>
                        </div>

                        <!-- Table Body -->
                        <div class="divide-y divide-[#2A2A50] bg-[#19192D]">
                          <div
                            v-for="(link, linkIndex) in paginatedExternalLinks"
                            :key="linkIndex"
                            class="px-6 py-4 hover:bg-[#2A2A50] transition-colors duration-150"
                          >
                            <div class="grid grid-cols-4 gap-4 items-center">
                              <!-- Link and Anchor -->
                              <div>
                                <div class="text-sm text-[#4B9EFF] hover:text-[#79B8FF] break-all cursor-pointer">
                                  {{ link.url }}
                                </div>
                                <div class="text-sm text-gray-300 font-medium">{{ link.anchor }}</div>
                              </div>

                              <!-- Found In -->
                              <div class="text-center">
                                <span class="text-sm text-white">{{ link.found_in }}</span>
                              </div>

                              <!-- Follow Type -->
                              <div class="text-center">
                                <span
                                  class="text-sm font-medium"
                                  :class="link.follow_type === 'NF' ? 'text-red-400' : 'text-blue-400'"
                                >
                                  {{ link.follow_type }}
                                </span>
                              </div>

                              <!-- Status -->
                              <div class="text-center">
                                <span
                                  class="text-sm font-semibold"
                                  :class="link.status_code === '301' ? 'text-orange-400' : 'text-green-400'"
                                >
                                  {{ link.status_code }}
                                </span>
                              </div>
                            </div>
                          </div>
                        </div>

                        <!-- Empty State -->
                        <div
                          v-if="externalLinksData.count === 0"
                          class="px-6 py-8 text-center bg-[#19192D]"
                        >
                          <div class="text-sm text-white">
                            No external links detected on this page.
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- ✅ Pagination OUTSIDE scroll -->
                    <div
                      v-if="totalExternalLinksPages > 1"
                      class="bg-[#1E1E3C] px-6 py-3 border-t border-[#2A2A50] flex items-center justify-end space-x-3 rounded-b-xl"
                    >
                      <span class="text-sm text-white">Page:</span>

                      <!-- Prev -->
                      <button
                        @click="previousExternalLinksPage"
                        :disabled="currentExternalLinksPage === 1"
                        class="w-8 h-8 flex items-center justify-center rounded border border-[#2A2A50] text-white 
                              hover:bg-[#2A2A50] disabled:opacity-40"
                      >
                        <i class="fas fa-chevron-left text-xs"></i>
                      </button>

                      <!-- Page Numbers -->
                      <template v-if="totalExternalLinksPages > 1">
                        <button
                          v-for="page in externalLinksVisiblePages.length ? externalLinksVisiblePages : [1]"
                          :key="page"
                          @click="currentExternalLinksPage = page"
                          :class="[ 
                            'w-8 h-8 text-sm flex items-center justify-center rounded border transition-all duration-150',
                            page === currentExternalLinksPage
                              ? 'bg-[#0B5FFF] text-white border-[#0B5FFF]'
                              : 'border-[#2A2A50] text-gray-300 hover:bg-[#2A2A50]'
                          ]"
                        >
                          {{ page }}
                        </button>
                      </template>

                      <!-- Single Page -->
                      <span
                        v-else
                        class="w-8 h-8 text-sm flex items-center justify-center rounded border border-[#2A2A50] text-white"
                      >
                        1
                      </span>

                      <!-- Next -->
                      <button
                        @click="nextExternalLinksPage"
                        :disabled="currentExternalLinksPage === totalExternalLinksPages"
                        class="w-8 h-8 flex items-center justify-center rounded border border-[#2A2A50] text-white 
                              hover:bg-[#2A2A50] disabled:opacity-40"
                      >
                        <i class="fas fa-chevron-right text-xs"></i>
                      </button>
                    </div>
                  </div>

                  <!-- Videos Section -->
                  <div
                    v-if="media.title === 'Videos'"
                    class="bg-[#19192D] mt-4 rounded-xl overflow-hidden"
                  >
                    <!-- 🔵 Info Bar -->
                    <div class="bg-[#1E1E3C] text-white text-sm font-medium px-4 py-3 flex items-center space-x-2">
                      <i class="fas fa-video text-[#4B9EFF]"></i>
                      <span>{{ videosCount }} Video{{ videosCount !== 1 ? 's' : '' }} detected</span>
                    </div>

                    <!-- ✅ Show table only when videos exist -->
                    <div
                      v-if="videosCount > 0"
                      class="overflow-x-auto scrollbar-thin scrollbar-thumb-[#2A2A50] scrollbar-track-[#19192D]"
                    >
                      <table class="min-w-full text-sm text-gray-200 bg-[#19192D]">
                        <thead class="bg-[#242447] text-gray-300 uppercase text-xs font-medium">
                          <tr>
                            <th class="px-4 py-3 text-left">Title</th>
                            <th class="px-4 py-3 text-left">Source</th>
                            <th class="px-4 py-3 text-center">Issue</th>
                          </tr>
                        </thead>

                        <tbody class="divide-y divide-[#2A2A50]">
                          <tr
                            v-for="(video, index) in paginatedVideos"
                            :key="index"
                            class="hover:bg-[#2A2A50] transition-colors duration-150"
                          >
                            <td class="px-4 py-3 text-sm text-white">{{ video.title || 'Untitled' }}</td>
                            <td class="px-4 py-3 text-sm text-[#4B9EFF] break-all">
                              <a :href="video.src" target="_blank">{{ video.src }}</a>
                            </td>
                            <td class="px-4 py-3 text-center text-sm italic text-gray-400">
                              {{ video.issue || '—' }}
                            </td>
                          </tr>
                        </tbody>
                      </table>

                      <!-- Pagination -->
                      <div
                        v-if="totalVideoPages > 1"
                        class="bg-[#1E1E3C] px-4 py-3 flex items-center justify-between border-t border-[#2A2A50] rounded-b-xl"
                      >
                        <div class="text-sm text-white">
                          {{ (currentVideoPage - 1) * videosPerPage + 1 }} -
                          {{ Math.min(currentVideoPage * videosPerPage, videosCount) }} of
                          {{ videosCount }} results shown
                        </div>

                        <div class="flex items-center space-x-2">
                          <button
                            @click="previousVideoPage"
                            :disabled="currentVideoPage === 1"
                            class="w-8 h-8 flex items-center justify-center rounded border border-[#2A2A50] text-white hover:bg-[#2A2A50] disabled:opacity-40"
                          >
                            <i class="fas fa-chevron-left text-xs"></i>
                          </button>

                          <button
                            v-for="page in videoVisiblePages"
                            :key="page"
                            @click="currentVideoPage = page"
                            :class="[
                              'w-8 h-8 text-sm flex items-center justify-center rounded border transition-all duration-150',
                              page === currentVideoPage
                                ? 'bg-[#0B5FFF] text-white border-[#0B5FFF] shadow-md'
                                : 'border-[#2A2A50] text-gray-300 hover:bg-[#2A2A50]'
                            ]"
                          >
                            {{ page }}
                          </button>

                          <button
                            @click="nextVideoPage"
                            :disabled="currentVideoPage === totalVideoPages"
                            class="w-8 h-8 flex items-center justify-center rounded border border-[#2A2A50] text-white hover:bg-[#2A2A50] disabled:opacity-40"
                          >
                            <i class="fas fa-chevron-right text-xs"></i>
                          </button>
                        </div>
                      </div>
                    </div>

                    <!-- Empty state (no videos) -->
                    <div v-else class="p-6 text-center text-white italic">
                      <i class="fas fa-video-slash text-gray-500 text-lg mb-2"></i>
                      <p>No videos found on this page.</p>
                    </div>
                  </div>

                  <!-- Schema List - Only show for Schema section -->
                  <div v-if="media.title === 'Schema'" class="bg-[#19192D] rounded-xl overflow-hidden mt-4">

                    <!-- ✅ Table only shows if schema exists -->
                    <div v-if="schemaData.count > 0" class="overflow-hidden">
                      <!-- Table Header -->
                      <div class="bg-[#242447] px-6 py-3 border-b border-[#2A2A50]">
                        <div class="flex justify-between items-center">
                          <div class="text-xs font-medium text-white uppercase tracking-wider">
                            SRC / ALT
                          </div>
                          <div class="text-xs font-medium text-white uppercase tracking-wider">
                            STATUS
                          </div>
                        </div>
                      </div>

                      <!-- Table Body -->
                      <div class="divide-y divide-[#2A2A50] bg-[#19192D]">
                        <div
                          v-for="(schema, schemaIndex) in paginatedSchema"
                          :key="schemaIndex"
                          class="px-6 py-4 hover:bg-[#2A2A50] transition-colors duration-150"
                        >
                          <div class="flex justify-between items-center">
                            <div class="text-sm font-medium text-gray-200">
                              {{ schema.type }}
                            </div>
                            <div>
                              <span
                                class="inline-flex px-2 py-1 text-xs font-semibold rounded-full"
                                :class="schema.status === 'Validated'
                                  ? 'bg-green-900/40 text-green-400'
                                  : 'bg-red-900/40 text-red-400'"
                              >
                                {{ schema.status }}
                              </span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Empty State -->
                    <div v-else class="px-6 py-8 text-center bg-[#19192D]">
                      <div class="text-sm text-white">
                        No schema markup detected on this page.
                      </div>
                    </div>

                    <!-- ✅ Pagination (only if schema exists) -->
                    <div
                      v-if="schemaData.count > 0 && totalSchemaPages > 1"
                      class="bg-[#1E1E3C] px-6 py-3 border-t border-[#2A2A50] flex items-center justify-between"
                    >
                      <div class="text-sm text-white">
                        {{ ((currentSchemaPage - 1) * schemaPerPage) + 1 }} -
                        {{ Math.min(currentSchemaPage * schemaPerPage, schemaCount) }} of
                        {{ schemaCount }} schema types shown
                      </div>

                      <div class="flex items-center space-x-2">
                        <button
                          @click="previousSchemaPage"
                          :disabled="currentSchemaPage === 1"
                          class="text-white hover:text-white disabled:opacity-40"
                        >
                          <i class="fas fa-chevron-left"></i>
                        </button>

                        <div class="flex items-center space-x-1">
                          <button
                            v-for="page in schemaVisiblePages"
                            :key="page"
                            @click="currentSchemaPage = page"
                            :class="[
                              'px-3 py-1 rounded text-sm min-w-[32px] transition-all duration-150',
                              page === currentSchemaPage
                                ? 'bg-[#0B5FFF] text-white border border-[#0B5FFF]'
                                : 'border border-[#2A2A50] text-gray-300 hover:bg-[#2A2A50]'
                            ]"
                          >
                            {{ page }}
                          </button>
                        </div>

                        <span class="text-sm text-white">/ {{ totalSchemaPages }} page</span>

                        <button
                          @click="nextSchemaPage"
                          :disabled="currentSchemaPage === totalSchemaPages"
                          class="text-white hover:text-white disabled:opacity-40"
                        >
                          <i class="fas fa-chevron-right"></i>
                        </button>
                      </div>
                    </div>
                  </div>



                  <!-- Social List - Only show for Social section -->
                  <div v-if="media.title === 'Social'" class="p-4">
                      <!-- Social SRC/ALT header -->
                      <div class="text-xs font-medium text-white uppercase tracking-wider mb-3 pb-2 border-b border-[#2A2A50]">
                        SRC / ALT
                      </div>

                      <!-- Social Links List -->
                      <div class="space-y-4">
                        <div
                          v-for="(social, socialIndex) in paginatedSocial"
                          :key="socialIndex"
                          class="pb-2 border-b border-[#2A2A50] last:border-0"
                        >
                          <div class="text-sm font-medium text-white">
                            {{ social.platform }}
                          </div>
                          <a
                            :href="social.url"
                            target="_blank"
                            class="text-sm text-[#4B9EFF] hover:text-[#79B8FF] break-all"
                          >
                            {{ social.url }}
                          </a>
                        </div>
                      </div>

                      <!-- Empty State -->
                      <div v-if="socialData.count === 0" class="py-8 text-center">
                        <div class="text-sm text-white">No social media links detected on this page.</div>
                      </div>

                      <!-- ✅ Social Pagination -->
                      <div
                        v-if="totalSocialPages > 1"
                        class="mt-4 pt-4 border-t border-[#2A2A50] flex items-center justify-between text-sm"
                      >
                        <!-- Left: Pagination Info -->
                        <span class="text-white">
                          {{ ((currentSocialPage - 1) * socialPerPage) + 1 }} -
                          {{ Math.min(currentSocialPage * socialPerPage, socialCount) }}
                          of {{ socialCount }} social links shown
                        </span>

                        <!-- Right: Pagination Controls -->
                        <div class="flex items-center space-x-2">
                          <!-- Prev -->
                          <button
                            @click="previousSocialPage"
                            :disabled="currentSocialPage === 1"
                            class="w-7 h-7 flex items-center justify-center rounded border border-[#2A2A50] text-white 
                                  hover:bg-[#2A2A50] disabled:opacity-40"
                          >
                            <i class="fas fa-chevron-left text-xs"></i>
                          </button>

                          <!-- Page Numbers -->
                          <template v-for="page in socialVisiblePages" :key="page">
                            <button
                              @click="currentSocialPage = page"
                              :class="[ 
                                'w-7 h-7 flex items-center justify-center rounded text-xs border transition-all duration-150',
                                page === currentSocialPage
                                  ? 'bg-[#0B5FFF] text-white border-[#0B5FFF]'
                                  : 'border-[#2A2A50] text-gray-300 hover:bg-[#2A2A50]'
                              ]"
                            >
                              {{ page }}
                            </button>
                          </template>

                          <!-- Next -->
                          <button
                            @click="nextSocialPage"
                            :disabled="currentSocialPage === totalSocialPages"
                            class="w-7 h-7 flex items-center justify-center rounded border border-[#2A2A50] text-white 
                                  hover:bg-[#2A2A50] disabled:opacity-40"
                          >
                            <i class="fas fa-chevron-right text-xs"></i>
                          </button>
                        </div>
                      </div>
                    </div>


                  <div v-if="media.recommendations && media.title !== 'Javascript' && media.title !== 'Internal Links' && media.title === 'Images' && media.title !== 'Schema' && media.title === 'Social'" class="mt-2">
                    <p class="font-medium">Recommendations:</p>
                    <ul class="list-disc list-inside mt-1 text-xs">
                      <li v-for="rec in media.recommendations" :key="rec">{{ rec }}</li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </template>
  
  <script setup>
  import { ref,reactive,computed, watch, onMounted,toRaw } from 'vue'
  import axios from 'axios';
  
  // Reactive state
  const activeTab = ref('terms')
  const openOutlinks = ref([])
  const openMetas = ref([])
  const openRichMedia = ref([])
  const infoBoxExpanded = ref(false)
  const showOnlyNotLinking = ref(false)
  const sortField = ref('')
  const sortOrder = ref('asc')
  const currentBacklinksPage = ref(1)
  const backlinksPerPage = ref(10)  // Changed from backlinksItemsPerPage



  // Topical terms percentages
const includeLessPercentage = computed(() => {
  return topicalTermsStats.value.includeLess > 0
    ? (topicalTermsStats.value.includeLess / (topicalTermsStats.value.includeMore + topicalTermsStats.value.included + topicalTermsStats.value.includeLess)) * 100
    : 0
});

const includedPercentage = computed(() => {
  return topicalTermsStats.value.included > 0
    ? (topicalTermsStats.value.included / (topicalTermsStats.value.includeMore + topicalTermsStats.value.included + topicalTermsStats.value.includeLess)) * 100
    : 0
});

const includeMorePercentage = computed(() => {
  return topicalTermsStats.value.includeMore > 0
    ? (topicalTermsStats.value.includeMore / (topicalTermsStats.value.includeMore + topicalTermsStats.value.included + topicalTermsStats.value.includeLess)) * 100
    : 0
});

// For multiple keyword sources toggle
const hasMultipleKeywordSources = computed(() => {
  return topicalTerms.value.some(term => term.sourceKeyword && term.sourceKeyword !== 'main');
});

// Backlinks pagination
const paginatedBacklinks = computed(() => {
  const start = (currentBacklinksPage.value - 1) * backlinksPerPage.value;
  const end = currentBacklinksPage.value * backlinksPerPage.value;
  return backlinks.value.slice(start, end);
});

const backlinksTotalPages = computed(() => {
  return Math.ceil(backlinks.value.length / backlinksPerPage.value) || 1;
});




  const currentImagePage = ref(1)
  const imagesPerPage = ref(5)  // Default to 5 images per page

  // JavaScript pagination
  // JavaScript pagination
const currentJavaScriptPage = ref(1);
const javaScriptPerPage = ref(10); // 10 scripts per page

const javaScriptCount = computed(() => javascriptData.value.count || 0);

const totalJavaScriptPages = computed(() => {
  return Math.ceil(javaScriptCount.value / javaScriptPerPage.value) || 1;
});

const paginatedJavaScript = computed(() => {
  const start = (currentJavaScriptPage.value - 1) * javaScriptPerPage.value;
  const end = currentJavaScriptPage.value * javaScriptPerPage.value;
  return javascriptData.value.list.slice(start, end);
});

const javaScriptVisiblePages = computed(() => {
  const total = totalJavaScriptPages.value;
  const current = currentJavaScriptPage.value;
  let pages = [];

  if (total <= 5) {
    pages = Array.from({ length: total }, (_, i) => i + 1);
  } else {
    if (current <= 3) {
      pages = [1, 2, 3, 4, 5];
    } else if (current >= total - 2) {
      pages = [total - 4, total - 3, total - 2, total - 1, total];
    } else {
      pages = [current - 2, current - 1, current, current + 1, current + 2];
    }
  }
  return pages;
});

const nextJavaScriptPage = () => {
  if (currentJavaScriptPage.value < totalJavaScriptPages.value) {
    currentJavaScriptPage.value++;
  }
};

const previousJavaScriptPage = () => {
  if (currentJavaScriptPage.value > 1) {
    currentJavaScriptPage.value--;
  }
};


const iframeData = ref({
  count: 0,
  list: [],
  details: 'No iframes detected on this page.'
});

  // Internal Links pagination
  const currentInternalLinksPage = ref(1)
  const internalLinksPerPage = ref(5)


  // Social pagination

  // External Links pagination
  const currentExternalLinksPage = ref(1)
  const externalLinksPerPage = ref(5)


  const internalLinksRichMedia = ref([])

  const currentInternalLinksPageRich = ref(1)
  const internalLinksPerPageRich = ref(5)

  const paginatedInternalLinksRich = computed(() => {
    const start = (currentInternalLinksPageRich.value - 1) * internalLinksPerPageRich.value
    const end = currentInternalLinksPageRich.value * internalLinksPerPageRich.value
    return internalLinksRichMedia.value.slice(start, end)
  })

  const totalInternalLinksPagesRich = computed(() => {
    return Math.ceil(internalLinksRichMedia.value.length / internalLinksPerPageRich.value) || 1
  })


  // Social pagination
const currentSocialPage = ref(1);
const socialPerPage = ref(5); // default 5 per page

const socialCount = computed(() => socialData.value.count || 0);

const totalSocialPages = computed(() => {
  return Math.ceil(socialCount.value / socialPerPage.value) || 1;
});

const paginatedSocial = computed(() => {
  const start = (currentSocialPage.value - 1) * socialPerPage.value;
  const end = currentSocialPage.value * socialPerPage.value;
  return socialData.value.list.slice(start, end);
});

const socialVisiblePages = computed(() => {
  const total = totalSocialPages.value;
  const current = currentSocialPage.value;
  let pages = [];

  if (total <= 5) {
    pages = Array.from({ length: total }, (_, i) => i + 1);
  } else {
    if (current <= 3) {
      pages = [1, 2, 3, 4, 5];
    } else if (current >= total - 2) {
      pages = [total - 4, total - 3, total - 2, total - 1, total];
    } else {
      pages = [current - 2, current - 1, current, current + 1, current + 2];
    }
  }
  return pages;
});

const nextSocialPage = () => {
  if (currentSocialPage.value < totalSocialPages.value) {
    currentSocialPage.value++;
  }
};

const previousSocialPage = () => {
  if (currentSocialPage.value > 1) {
    currentSocialPage.value--;
  }
};


  

  // Default images data
const imagesData = ref({
  count: 0,
  list: [],
  missing_alt: 0,
  details: ''
});

// Images pagination


const imagesCount = computed(() => imagesData.value.count);

const totalImagePages = computed(() => {
  return Math.ceil(imagesCount.value / imagesPerPage.value) || 1;
});

const paginatedImages = computed(() => {
  const start = (currentImagePage.value - 1) * imagesPerPage.value;
  const end = currentImagePage.value * imagesPerPage.value;
  return imagesData.value.list.slice(start, end);
});

const imageVisiblePages = computed(() => {
  const total = totalImagePages.value;
  const current = currentImagePage.value;
  let pages = [];

  if (total <= 5) {
    pages = Array.from({ length: total }, (_, i) => i + 1);
  } else {
    if (current <= 3) {
      pages = [1, 2, 3, 4, 5];
    } else if (current >= total - 2) {
      pages = [total - 4, total - 3, total - 2, total - 1, total];
    } else {
      pages = [current - 2, current - 1, current, current + 1, current + 2];
    }
  }
  return pages;
});

const nextImagePage = () => {
  if (currentImagePage.value < totalImagePages.value) {
    currentImagePage.value++;
  }
};


const filteredPaginatedLinks = computed(() => {
  let links = paginatedInternalLinks.value;
  if (activeInlinkTab.value === 'linked') return links.filter(l => l.isLinking);
  if (activeInlinkTab.value === 'notLinked') return links.filter(l => !l.isLinking);
  return links;
});


const previousImagePage = () => {
  if (currentImagePage.value > 1) {
    currentImagePage.value--;
  }
};

// Handle broken image preview
const handleImageError = (event) => {
  event.target.src = "/"; // local fallback
};



 const metaTags = ref([
  { title: "Title", status: "Missing", statusColor: "text-white", alertBg: "", alertIconClass: "", message: "", content: "" },
  { title: "Meta Description", status: "Missing", statusColor: "text-white", alertBg: "", alertIconClass: "", message: "", content: "" },
  { title: "Canonical Tag", status: "Missing", statusColor: "text-white", alertBg: "", alertIconClass: "", message: "", content: "" },
  { title: "Robots Meta Tag", status: "Missing", statusColor: "text-white", alertBg: "", alertIconClass: "", message: "", content: "" },
  { title: "Robots.Txt", status: "Missing", statusColor: "text-white", alertBg: "", alertIconClass: "", message: "", content: "" },
  { title: "Sitemap", status: "Not contained", statusColor: "text-white", alertBg: "", alertIconClass: "", message: "", content: "" }
]);




// ✅ Fix for filterLink not defined
const filterLink = (link) => {
  if (activeInlinkTab.value === 'linked') return link.isLinking;
  if (activeInlinkTab.value === 'notLinked') return !link.isLinking;
  return true; // 'all'
};


const activeInlinkTab = ref('all');


  const javascriptData = ref({
    count: 0,
    list: [],
    details: 'No JavaScript files detected on this page.'
  })

  const internalLinksData = ref({
    count: 0,
    list: [],
    details: '0 internal links detected on this page.'
  })

  const schemaData = ref({
    count: 0,
    list: [],
    details: 'No schema markup detected on this page.'
  })

  const socialData = ref({
    count: 0,
    list: [],
    details: '0 social media link(s) detected on this page.'
  })

  const externalLinksData = ref({
    count: 0,
    list: [],
    details: '0 external links detected on this page.'
  })

  // Competitor analysis data
  const competitorData = ref({
    competitors: [],
    loading: false,
    error: null
  })

  // Main URL data (your site)
  const mainUrlData = ref({})

  // Page structure data for your site
  const yourPageStructure = ref({})

  const backlinks = ref([]) // Initialize with empty array
  const perPage = 10

 const props = defineProps({
    url: {
     type: String,
     required: true,
   },
   keyword: {
     type: String,
     required: true,
   },
   location:{
     type: String,
     required: true,
   },
    id: {
      type: Number,
      required: true,
    },
   refresh: 
   { 
    type: Number,
     default: 0 
   },
   selectedKeyword: {
    type: String,
    required: true
  },
  parentReady: { type: Boolean, default: false },
 });

 const processedOutlinks = ref([]);


  // Format API response into your display structure
const formatBacklinks = (apiResponse) => {
  // Ensure we have an array of domains
  const rows = Array.isArray(apiResponse?.common_domains) ? apiResponse.common_domains : []

  return rows.map((row) => {
    const domain = row.domain || ''

    return {
      // Top-level domain info
      url: domain ? `https://${domain}` : '#',
      domain,
      authority: row.domain_authority ?? 0,
      competitorsWithLinks: row.competitors_with_links ?? 0,
      linkingCompetitors: row.linking_competitors || [],
      // Backlinks array
      backlinks: (row.backlinks || []).map((bl) => ({
        backlinkUrl: bl.backlink_url || '',
        pa: bl.page_authority ?? 0, // page authority
        competitor: bl.competitor_domain || ''
      }))
    }
  })
}



  // Fetch Data
const getLocationCode = (location) => {
  switch ((location || '').toLowerCase()) {
    case 'united states':
    case 'us':
    case 'usa':
      return 2840;
    case 'canada':
    case 'ca':
      return 2124;
    default:
      return location;
  }
};

// Helper: Extract clean domain from full URL
const extractDomain = (fullUrl) => {
  try {
    const hostname = new URL(fullUrl).hostname;
    return hostname.replace(/^www\./, '');
  } catch (e) {
    return fullUrl;
  }
};


const backlinksTimeoutError = ref(null);
const fetchBacklinks = async () => {
  isLoadingBacklinks.value = true;
  backlinksTimeoutError.value = null;
  backlinks.value = [];

  const token = localStorage.getItem('token');
  const baseUrl = import.meta.env.VITE_API_BASE_URL || '/api';

  try {
    const cleanUrl = extractDomain(props.url);
    const response = await axios.post(
      `${baseUrl}/backlinks`,
      {
        url: cleanUrl,
        location_code: getLocationCode(props.location || 'United States'),
        language: 'English',
        audit_id: props.id,
      },
      { headers: { Authorization: `Bearer ${token}` } }
    );

    const data = response.data;

    // ✅ Distinguish between success, empty data, and real errors
    if (data.success) {
      const domains = data.common_domains || [];

      if (domains.length === 0) {
        // 🟢 No data, but not an error
        backlinksTimeoutError.value = data.message || 'No common backlinks found linking to 3+ competitors.';
      } else {
        // ✅ Data found
        backlinks.value = formatBacklinks(data);
      }
    } else {
      backlinksTimeoutError.value = data.error || 'Failed to fetch backlinks. Please try again.';
    }
  } catch (error) {
    console.error('Error fetching backlinks:', error);

    // Network or timeout errors
    if (error.code === 'ECONNABORTED') {
      backlinksTimeoutError.value = '⏱️ The request took too long and timed out. Please try again later.';
    } else {
      backlinksTimeoutError.value = 'Failed to fetch backlinks. Please check your connection or try again.';
    }

    backlinks.value = [];
  } finally {
    isLoadingBacklinks.value = false;
  }
};



  // Graph calculation functions
  const getYourValue = (metric) => {
    if (!yourPageStructure.value || !yourPageStructure.value[metric]) return 0;

    const data = yourPageStructure.value[metric];
    switch(metric) {
      case 'keyword_in_body':
        return data.keyword_in_body || 0;
      case 'keyword_density':
        return parseFloat(data.keyword_density) || 0;
      case 'keyword_in_h1':
        return data.keyword_in_h1 || 0;
      case 'keyword_in_headings':
        return data.keyword_in_headings || 0;
      case 'keyword_in_title':
        return data.keyword_in_title || 0;
      case 'strong_b_tags':
        return data.strong_b_tags || 0;
      default:
        return 0;
    }
  };

  const getCompetitorValue = (competitor, metric) => {
    if (!competitor.page_structure || !competitor.page_structure[metric]) return 0;

    const data = competitor.page_structure[metric];
    switch(metric) {
      case 'keyword_in_body':
        return data.keyword_in_body || 0;
      case 'keyword_density':
        return parseFloat(data.keyword_density) || 0;
      case 'keyword_in_h1':
        return data.keyword_in_h1 || 0;
      case 'keyword_in_headings':
        return data.keyword_in_headings || 0;
      case 'keyword_in_title':
        return data.keyword_in_title || 0;
      case 'strong_b_tags':
        return data.strong_b_tags || 0;
      default:
        return 0;
    }
  };

  const getMaxValue = (metric) => {
    const yourValue = getYourValue(metric);
    const competitorValues = competitorData.value.competitors.map(comp => getCompetitorValue(comp, metric));
    const allValues = [yourValue, ...competitorValues];
    const maxValue = Math.max(...allValues, getSuggestedMax(metric));
    return Math.ceil(maxValue * 1.2); // Add 20% padding
  };

  const getSuggestedMax = (metric) => {
    switch(metric) {
      case 'keyword_in_body':
        return 153; // Upper range
      case 'keyword_density':
        return 2.5;
      case 'keyword_in_h1':
        return 2;
      case 'keyword_in_headings':
        return 6;
      case 'keyword_in_title':
        return 2;
      case 'strong_b_tags':
        return 24;
      default:
        return 100;
    }
  };

  const getSuggestedMin = (metric) => {
    switch(metric) {
      case 'keyword_in_body':
        return 132; // Lower range
      case 'keyword_density':
        return 0.5;
      case 'keyword_in_h1':
        return 1;
      case 'keyword_in_headings':
        return 1;
      case 'keyword_in_title':
        return 1;
      case 'strong_b_tags':
        return 6;
      default:
        return 0;
    }
  };


  // Schema Pagination
    const currentSchemaPage = ref(1)
    const schemaPerPage = ref(5)

    const schemaCount = computed(() => schemaData.value.count || 0)

    const totalSchemaPages = computed(() => {
      return Math.ceil(schemaCount.value / schemaPerPage.value) || 1
    })

    const paginatedSchema = computed(() => {
      const start = (currentSchemaPage.value - 1) * schemaPerPage.value
      const end = currentSchemaPage.value * schemaPerPage.value
      return schemaData.value.list.slice(start, end)
    })

    const schemaVisiblePages = computed(() => {
      const total = totalSchemaPages.value
      const current = currentSchemaPage.value
      let pages = []

      if (total <= 5) {
        pages = Array.from({ length: total }, (_, i) => i + 1)
      } else {
        if (current <= 3) {
          pages = [1, 2, 3, 4, 5]
        } else if (current >= total - 2) {
          pages = [total - 4, total - 3, total - 2, total - 1, total]
        } else {
          pages = [current - 2, current - 1, current, current + 1, current + 2]
        }
      }
      return pages
    })

    const nextSchemaPage = () => {
      if (currentSchemaPage.value < totalSchemaPages.value) {
        currentSchemaPage.value++
      }
    }

    const previousSchemaPage = () => {
      if (currentSchemaPage.value > 1) {
        currentSchemaPage.value--
      }
    }

  const formatScoreValue = (value, metric) => {
    if (metric === 'keyword_density') {
      return parseFloat(value).toFixed(1) + '%';
    }
    return Math.round(value).toString();
  };

  const getMetricDisplayName = (metric) => {
    const metricNames = {
      'keyword_density': 'Keyword Density',
      'keywords_in_h1': 'Keywords in H1',
      'keywords_in_body': 'Keywords in Body',
      'keywords_in_headings': 'Keywords in Headings',
      'keywords_in_title': 'Keywords in Title',
      'strong_b_tags': 'Strong/B Tags'
    };
    return metricNames[metric] || metric.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
  };

  // Graph visibility state
  const graphVisibility = ref({
    keyword_density: false,
    keywords_in_h1: false,
    keywords_in_body: false,
    keywords_in_headings: false,
    keywords_in_title: false,
    strong_b_tags: false
  });

  // Toggle graph visibility
  const toggleGraph = (metric) => {
    graphVisibility.value[metric] = !graphVisibility.value[metric];
  };

  const getSuggestedRangeStyle = (metric) => {
    const maxValue = getMaxValue(metric);
    const minSuggested = getSuggestedMin(metric);
    const maxSuggested = getSuggestedMax(metric);

    const topPercent = ((maxValue - maxSuggested) / maxValue) * 100;
    const heightPercent = ((maxSuggested - minSuggested) / maxValue) * 100;

    return {
      top: topPercent + '%',
      height: heightPercent + '%'
    };
  };

  const getBarHeight = (value, metric) => {
    const maxValue = getMaxValue(metric);
    return Math.max((value / maxValue) * 100, 2); // Minimum 2% height for visibility
  };

  const getCompetitorDomain = (url) => {
    try {
      const domain = new URL(url).hostname;
      return domain.replace('www.', '').split('.')[0];
    } catch {
      return url.substring(0, 10);
    }
  };

  // New functions for main_url vs competitors structure
  const hasCompetitorData = () => {
    return mainUrlData.value && Object.keys(mainUrlData.value).length > 0 &&
           competitorData.value.competitors.length > 0;
  };

  const hasMainUrlData = () => {
    return mainUrlData.value && Object.keys(mainUrlData.value).length > 0;
  };

  const getMainUrlValue = (metric) => {
    // First try to get from mainUrlData
    if (mainUrlData.value && mainUrlData.value.structure && mainUrlData.value.structure[metric] !== undefined) {
        const data = mainUrlData.value.structure;
        switch(metric) {
          case 'keyword_in_body': return data.keyword_in_body || 0;
          case 'keyword_density': return parseFloat(data.keyword_density) || 0;
          case 'keyword_in_h1': return data.keyword_in_h1 || 0;
          case 'keyword_in_headings': return data.keyword_in_headings || 0;
          case 'keyword_in_title': return data.keyword_in_title || 0;
          case 'strong_b_tags': return data.strong_b_tags || 0;
          default: return 0;
        }
      }
      return 0;
  };

  const getCompetitorValueForMetric = (competitor, metric) => {
  if (!competitor.structure || competitor.structure[metric] === undefined) return 0;

  switch(metric) {
    case 'keyword_in_body':
      return competitor.structure.keyword_in_body || 0;
    case 'keyword_density':
      return parseFloat(competitor.structure.keyword_density) || 0;
    case 'keyword_in_h1':
      return competitor.structure.keyword_in_h1 || 0;
    case 'keyword_in_headings':
      return competitor.structure.keyword_in_headings || 0;
    case 'keyword_in_title':
      return competitor.structure.keyword_in_title || 0;
    case 'strong_b_tags':
      return competitor.structure.strong_b_tags || 0;
    default:
      return 0;
  }
};


  const getAllCompetitors = () => {
  return competitorData.value.competitors || [];
};



// Get unified maximum for scaling
const getMaxValueForMetric = (metric) => {
  const mainValue = getMainUrlValue(metric);
  const competitorValues = getAllCompetitors().map(
    comp => getCompetitorValueForMetric(comp, metric)
  );
  const allValues = [mainValue, ...competitorValues];
  const dataMax = Math.max(...allValues);
  const suggestedMax = getSuggestedMax(metric);
  return Math.ceil(Math.max(dataMax, suggestedMax));
};

// Consistent bar height scale (matches Y-axis)

// Suggested range height and top offset
const getBarHeightForMetric = (value, metric) => {
  const maxValue = getMaxValueForMetric(metric);
  const containerHeight = 220;
  
  // 🧠 Add 20% headroom to prevent bars from hitting the top
  const adjustedMax = maxValue * 1.2;
  
  return (value / adjustedMax) * containerHeight;
};



const getSuggestedRangeTop = (metric) => {
  const maxValue = getMaxValueForMetric(metric) * 1.2; // same headroom
  const containerHeight = 220;
  const maxSuggested = getSuggestedMax(metric);
  return ((maxValue - maxSuggested) / maxValue) * containerHeight;
};




 const internalLinks = ref([])
  const externalLinks = ref([])
   // Fetch Data

// For internal links table
const filteredInternalLinks = computed(() => {
  if (activeInlinkTab.value === 'linked')
    return internalLinks.value.filter(l => l.isLinking)
  if (activeInlinkTab.value === 'notLinked')
    return internalLinks.value.filter(l => !l.isLinking)
  return internalLinks.value
})

// For outlinks section (group all external links into one block)
const outlinks = ref([
  {
    term: props.keyword, // keyword from props
    total: externalLinks.value.length,
    linking: externalLinks.value.filter(l => l.isLinking).length,
    showOnlyNotLinking: false,
    pages: externalLinks.value, // full list
    currentPage: 1,
    perPage: 10
  }
])


const inlinksCurrentPage = ref(1)
const inlinksPerPage = ref(10)

const paginatedInternalLinks = computed(() => {
  const start = (inlinksCurrentPage.value - 1) * inlinksPerPage.value
  return filteredInternalLinks.value.slice(start, start + inlinksPerPage.value)
})

const totalInlinkPages = computed(() =>
  Math.ceil(filteredInternalLinks.value.length / inlinksPerPage.value)
)


watch(() => outlinks.value, (newOutlinks) => {
  newOutlinks.forEach(o => {
    if (o.currentPage > totalOutlinkPages(o)) {
      o.currentPage = totalOutlinkPages(o)
    }
  })
}, { deep: true })

const getFilteredOutlinkPages = (block) => {
  let pages = block.pages || [];

  // Tab-based filtering
  if (block.activeTab === "linked") {
    pages = pages.filter(p => p.isLinking);
  } else if (block.activeTab === "notLinked") {
    pages = pages.filter(p => !p.isLinking);
  }

  // Checkbox-based filtering
  if (block.showOnlyNotLinking) {
    pages = pages.filter(p => !p.isLinking);
  }

  return pages;
};



const totalOutlinkPages = (block) => {
  const filtered = getFilteredOutlinkPages(block);
  return Math.ceil(filtered.length / block.perPage) || 1;
};


const inlinkTimeoutError = ref(null)
const outlinkTimeoutError = ref(null)


// 🔹 Remove Inlink from frontend + backend API call
const removeInlink = async (link) => {
  // Close dropdown instantly
  link.showMenu = false;

  // Optimistically remove from frontend (instant UX)
  const backupLinks = [...internalLinks.value];
  internalLinks.value = internalLinks.value.filter((l) => l.id !== link.id);

  try {
    const token = localStorage.getItem('token');
    const baseUrl = import.meta.env.VITE_API_BASE_URL || '/api';

    // ✅ Backend DELETE call
    await axios.delete(`${baseUrl}/delete-inlinks/${link.id}`, {
      headers: { Authorization: `Bearer ${token}` },
    });

    console.log('✅ Inlink removed successfully.');
  } catch (error) {
    console.error('❌ Failed to delete inlink:', error);

    // Restore if backend fails
    internalLinks.value = backupLinks;
    alert('Failed to remove inlink. Please try again.');
  }
};

const toggleMenuInlink = (link) => {
  paginatedInternalLinks.value.forEach(l => (l.showMenu = false));
  link.showMenu = !link.showMenu;
};


const fetchInOutlinks = async () => {
  isLoadingInlinks.value = true
  isLoadingOutlinks.value = true
  inlinkTimeoutError.value = null
  outlinkTimeoutError.value = null

  const token = localStorage.getItem('token')
  const baseUrl = import.meta.env.VITE_API_BASE_URL || '/api'

  try {
    const { data } = await axios.post(
      `${baseUrl}/get-inoutlinks`,
      { url: props.url, audit_id: props.id },
      {
        headers: { Authorization: `Bearer ${token}` },
      }
    )

    // ✅ success path
    internalLinks.value = data.internal_links || []
    externalLinks.value = data.external_links || []

    // stop loaders
    isLoadingInlinks.value = false
    isLoadingOutlinks.value = false
  } catch (error) {
    console.error('Error fetching in/outlinks:', error)

    const timeoutMsg = '⏱️ The request took too long and timed out. Please try again later.'
    const failMsg = 'Failed to fetch internal links. Please check your connection or try again.'

    if (error.code === 'ECONNABORTED') {
      inlinkTimeoutError.value = timeoutMsg
      outlinkTimeoutError.value = timeoutMsg
    } else {
      inlinkTimeoutError.value = failMsg
      outlinkTimeoutError.value = failMsg
    }

    internalLinks.value = []
    externalLinks.value = []

    // ✅ always stop loaders on failure too
    isLoadingInlinks.value = false
    isLoadingOutlinks.value = false
  }
}

// Toggle dropdown visibility
const toggleMenu = (page) => {
  // Close all other menus first
  processedOutlinks.value.forEach(block => {
    block.pages.forEach(p => (p.showMenu = false));
  });
  page.showMenu = !page.showMenu;
};

const removeOutlink = async (page) => {
  // Immediately remove from UI (optimistic update)
  processedOutlinks.value.forEach(block => {
    block.pages = block.pages.filter(p => p.id !== page.id);
  });

  try {
    const token = localStorage.getItem('token');
    const baseUrl = import.meta.env.VITE_API_BASE_URL || '/api';
    await axios.delete(`${baseUrl}/delete-outlinks/${page.id}`, {
      headers: { Authorization: `Bearer ${token}` },
    });
    console.log('✅ Outlink removed successfully.');
  } catch (error) {
    console.error('❌ Failed to delete from backend, restoring item...');
    // Optionally restore item if API fails
  }
};



watch(externalLinks, (newLinks) => {
  outlinks.value = [
    {
      term: props.keyword,
      total: newLinks.length,
      linking: newLinks.filter(l => l.isLinking).length,
      pages: newLinks,
      currentPage: 1,
      perPage: 10,
      activeTab: "all",
      showOnlyNotLinking: false,
    },
  ];
}, { immediate: true, deep: true });



// ✅ Watch for changes in outlinks to generate keyword blocks
watch(outlinks, (newOutlinks) => {
  processedOutlinks.value = newOutlinks.flatMap((item) => {
    const keywords = item.term.split(",");
    return keywords.map((keyword) =>
      reactive({
        term: keyword.trim(),
        pages: [...toRaw(item.pages)],
        activeTab: "all",
        showOnlyNotLinking: false,
        currentPage: 1,
        perPage: 10,
      })
    );
  });
}, { immediate: true, deep: true });


// --- Pagination Logic for Internal Links ---
const visibleInternalPages = computed(() => {
  const total = totalInternalLinksPagesRich.value
  const current = currentInternalLinksPageRich.value
  const pages = []

  if (total <= 5) {
    // Always show all if <= 5 pages
    for (let i = 1; i <= total; i++) pages.push(i)
  } else {
    // Always include first page
    pages.push(1)

    if (current > 3) pages.push('...')

    const start = Math.max(2, current - 1)
    const end = Math.min(total - 1, current + 1)

    for (let i = start; i <= end; i++) pages.push(i)

    if (current < total - 2) pages.push('...')
    pages.push(total)
  }

  return pages
})


const previousInternalLinksPageRich = () => {
  if (currentInternalLinksPageRich.value > 1)
    currentInternalLinksPageRich.value--
}

const nextInternalLinksPageRich = () => {
  if (currentInternalLinksPageRich.value < totalInternalLinksPagesRich.value)
    currentInternalLinksPageRich.value++
}





  const mapPageStructureData = (pageStructure) => {
  console.log("Full PageStructure", pageStructure);
  const issues = [];

  // Helper function to determine severity and styling based on advice
  const getSeverityInfo = (advice) => {
    if (!advice) {
      return {
        severity: 'info',
        iconClass: 'fas fa-info-circle',
        iconColor: 'text-blue-500',
        textColor: 'text-blue-600'
      };
    }

    const lowerAdvice = advice.toLowerCase();

    if (lowerAdvice.includes('add') && lowerAdvice.includes('target keyword')) {
      return {
        severity: 'error',
        iconClass: 'fas fa-exclamation-circle',
        iconColor: 'text-red-500',
        textColor: 'text-red-600'
      };
    } else if (lowerAdvice.includes('use') || lowerAdvice.includes('less')) {
      return {
        severity: 'warning',
        iconClass: 'fas fa-exclamation-triangle',
        iconColor: 'text-orange-500',
        textColor: 'text-orange-600'
      };
    } else {
      return {
        severity: 'info',
        iconClass: 'fas fa-info-circle',
        iconColor: 'text-blue-500',
        textColor: 'text-blue-600'
      };
    }
  };

  let issueId = 1;

  // Map Keyword Density
  if (pageStructure.keyword_density !== undefined) {
    const severityInfo = getSeverityInfo(pageStructure.keyword_density_advice);

    issues.push({
      id: issueId++,
      ...severityInfo,
      title: pageStructure.keyword_density_advice,
      description: `Your web page has ${pageStructure.keyword_density}% keyword density.`,
      count: pageStructure.keyword_density,
      suggestion: 'Maintain keyword density between 0.1% - 0.5% for optimal SEO.',
      details: 'Proper keyword density helps search engines understand content relevance without appearing spammy.',
      metric: 'keyword_density'
    });
  }

  // Map Keyword in H1
  if (pageStructure.keyword_in_h1 !== undefined) {
    const severityInfo = getSeverityInfo(pageStructure.keyword_in_h1_advice);

    issues.push({
      id: issueId++,
      ...severityInfo,
      title: pageStructure.keyword_in_h1_advice,
      description: `Your web page has ${pageStructure.keyword_in_h1} target keyword(s) in H1, suggested count is 1.`,
      count: pageStructure.keyword_in_h1,
      suggestion: 'Include your primary target keyword in the H1 tag.',
      details: 'H1 tags are crucial for SEO as they tell search engines what the page is primarily about.',
      metric: 'keyword_in_h1'
    });
  }

  // Map Keyword in Body
  if (pageStructure.keyword_in_body !== undefined) {
    const severityInfo = getSeverityInfo(pageStructure.keyword_in_body_advice);

    issues.push({
      id: issueId++,
      ...severityInfo,
      title: pageStructure.keyword_in_body_advice,
      description: `Your web page has ${pageStructure.keyword_in_body} keyword(s) in body.`,
      count: pageStructure.keyword_in_body,
      suggestion: 'Include your primary target keyword naturally within the body content.',
      details: 'Search engines use body content to understand page relevance.',
      metric: 'keyword_in_body'
    });
  }

  // Map Keyword in Headings
  if (pageStructure.keyword_in_headings !== undefined) {
    const severityInfo = getSeverityInfo(pageStructure.keyword_in_headings_advice);

    issues.push({
      id: issueId++,
      ...severityInfo,
      title: pageStructure.keyword_in_headings_advice,
      description: `Your web page has ${pageStructure.keyword_in_headings} keyword(s) in headings.`,
      count: pageStructure.keyword_in_headings,
      suggestion: 'Use target keywords in subheadings (H2-H6).',
      details: 'Header tags help organize content and provide additional context for search engines.',
      metric: 'keyword_in_headings'
    });
  }

  // Map Keyword in Title
  if (pageStructure.keyword_in_title !== undefined) {
    const severityInfo = getSeverityInfo(pageStructure.keyword_in_title_advice);

    issues.push({
      id: issueId++,
      ...severityInfo,
      title: pageStructure.keyword_in_title_advice,
      description: `Your web page has ${pageStructure.keyword_in_title} keyword(s) in title.`,
      count: pageStructure.keyword_in_title,
      suggestion: 'Include your primary target keyword in the title.',
      details: 'The title tag is one of the most important SEO elements.',
      metric: 'keyword_in_title'
    });
  }

  // Map Strong/B tags
  if (pageStructure.strong_b_tags !== undefined) {
    const severityInfo = getSeverityInfo(pageStructure.strong_b_tags_advice);

    issues.push({
      id: issueId++,
      ...severityInfo,
      title: pageStructure.strong_b_tags_advice,
      description: `Your web page has ${pageStructure.strong_b_tags} <strong>/<b> tags.`,
      count: pageStructure.strong_b_tags,
      suggestion: 'Use <strong> or <b> tags to emphasize important keywords.',
      details: 'Bold text helps search engines identify important content and improves UX.',
      metric: 'strong_b_tags'
    });
  }

  return issues;
};




// Helper function to format search volume
const formatSearchVolume = (volume) => {
  if (volume >= 1000000) {
    return Math.round(volume / 1000000) + 'M';
  } else if (volume >= 1000) {
    return Math.round(volume / 1000) + 'K';
  }
  return volume.toString();
};

const headersData = ref([])

const richMedia = ref([
  { title: 'Headers', count: 0, status: '', statusColor: '', statusBg: '', statusIconClass: '', details: '' },
  { title: 'Images', count: 0, status: '', statusColor: '', statusBg: '', statusIconClass: '', details: '' },
  { title: 'Videos', count: 0, status: '', statusColor: '', statusBg: '', statusIconClass: '', details: '' },
  { title: 'Iframes', count: 0, status: '', statusColor: '', statusBg: '', statusIconClass: '', details: '' },
  { title: 'External Links', count: 0, status: '', statusColor: '', statusBg: '', statusIconClass: '', details: '' },
  { title: 'Internal Links', count: 0, status: '', statusColor: '', statusBg: '', statusIconClass: '', details: '' },
  { title: 'Schema', count: 0, status: '', statusColor: '', statusBg: '', statusIconClass: '', details: '' },
  { title: 'Social', count: 0, status: '', statusColor: '', statusBg: '', statusIconClass: '', details: '' },
  { title: 'Javascript', count: 0, status: '', statusColor: '', statusBg: '', statusIconClass: '', details: '' }
])



const toggleRichMedia = (index) => {
  if (openRichMedia.value.includes(index)) {
    // collapse
    openRichMedia.value = openRichMedia.value.filter(i => i !== index)
  } else {
    // expand
    openRichMedia.value.push(index)
  }
}


// External Links Pagination
const totalExternalLinksPages = computed(() => {
  return Math.ceil(externalLinksData.value.count / externalLinksPerPage.value) || 1;
});

const paginatedExternalLinks = computed(() => {
  const start = (currentExternalLinksPage.value - 1) * externalLinksPerPage.value;
  const end = currentExternalLinksPage.value * externalLinksPerPage.value;
  return externalLinksData.value.list.slice(start, end);
});

const externalLinksVisiblePages = computed(() => {
  const total = totalExternalLinksPages.value;
  const current = currentExternalLinksPage.value;
  let pages = [];

  if (total <= 5) {
    pages = Array.from({ length: total }, (_, i) => i + 1);
  } else {
    if (current <= 3) {
      pages = [1, 2, 3, 4, 5];
    } else if (current >= total - 2) {
      pages = [total - 4, total - 3, total - 2, total - 1, total];
    } else {
      pages = [current - 2, current - 1, current, current + 1, current + 2];
    }
  }
  return pages;
});

const nextExternalLinksPage = () => {
  if (currentExternalLinksPage.value < totalExternalLinksPages.value) {
    currentExternalLinksPage.value++;
  }
};

const previousExternalLinksPage = () => {
  if (currentExternalLinksPage.value > 1) {
    currentExternalLinksPage.value--;
  }
};


const paginatedPages = (block) => {
  const filtered = getFilteredOutlinkPages(block);
  const start = (block.currentPage - 1) * block.perPage;
  return filtered.slice(start, start + block.perPage);
};



// 🎥 Videos Data
const videosData = ref({
  count: 0,
  list: [],
  details: 'No videos detected on this page.'
});

// 🎥 Pagination
const currentVideoPage = ref(1);
const videosPerPage = ref(5);

const videosCount = computed(() => videosData.value.count || 0);

const totalVideoPages = computed(() => {
  return Math.ceil(videosCount.value / videosPerPage.value) || 1;
});

const paginatedVideos = computed(() => {
  const start = (currentVideoPage.value - 1) * videosPerPage.value;
  const end = currentVideoPage.value * videosPerPage.value;
  return videosData.value.list.slice(start, end);
});

const videoVisiblePages = computed(() => {
  const total = totalVideoPages.value;
  const current = currentVideoPage.value;
  let pages = [];

  if (total <= 5) pages = Array.from({ length: total }, (_, i) => i + 1);
  else if (current <= 3) pages = [1, 2, 3, 4, 5];
  else if (current >= total - 2) pages = [total - 4, total - 3, total - 2, total - 1, total];
  else pages = [current - 2, current - 1, current, current + 1, current + 2];

  return pages;
});

const nextVideoPage = () => {
  if (currentVideoPage.value < totalVideoPages.value) currentVideoPage.value++;
};
const previousVideoPage = () => {
  if (currentVideoPage.value > 1) currentVideoPage.value--;
};


const isLoadingBacklinks = ref(true)
const isLoadingInlinks = ref(true)
const isLoadingOutlinks = ref(true)
const isLoadingPageStructure = ref(true)
const pageStructureTimeoutError = ref(null)
const allKeywordCompetitors = ref({}); // ✅ cache for each keyword

const fetchPageStructure = async () => {
     try {
       isLoadingPageStructure.value = true   
      const token = localStorage.getItem('token');
      const baseUrl = import.meta.env.VITE_API_BASE_URL || '/api';

      const response = await axios.post(`${baseUrl}/meta-tags`, {
        audit_id:props.id,
        url: props.url,
        keyword: props.keyword,
        location:props.location
      }, {
        headers: {
          Authorization: `Bearer ${token}`
        }
      });

       console.log("Full Page Response Structure",response);

       // Store main URL data for competitor comparisons
       mainUrlData.value = response.data.main_url.data;
       console.log("Page Structure Data",response);
       const result_set=response.data.main_url.data;

      if (result_set) {
        console.log("Enter Into the Result Set", result_set);
        const metaData = result_set.meta || {};
        console.log("All Meta Tag", metaData);

        // Title
        updateMetaTag(0, {
          status: metaData.title_status || 'Missing',
          statusColor: metaData.title_status === 'Present' ? 'text-green-500' : 'text-red-500',
          alertBg: metaData.title_status === 'Present' ? 'bg-green-50' : 'bg-red-50',
          alertIconClass: metaData.title_status === 'Present' ? 'fas fa-check-circle' : 'fas fa-exclamation-triangle',
          message: metaData.title_status === 'Present' ? 'Title is properly set' : 'Title tag is missing',
          content: metaData.title || ''
        });

        // Meta Description
        updateMetaTag(1, {
          status: metaData.meta_description_status || 'Missing',
          statusColor: metaData.meta_description_status === 'Present' ? 'text-green-500' : 'text-red-500',
          alertBg: metaData.meta_description_status === 'Present' ? 'bg-green-50' : 'bg-red-50',
          alertIconClass: metaData.meta_description_status === 'Present' ? 'fas fa-check-circle' : 'fas fa-exclamation-triangle',
          message: metaData.meta_description_status === 'Present' ? 'Meta description is properly set' : 'Meta description is missing',
          content: metaData.meta_description || ''
        });

        // Canonical Tag
        updateMetaTag(2, {
          status: metaData.canonical_tag_status || 'Missing',
          statusColor: metaData.canonical_tag_status === 'Self-Referential' ? 'text-green-500' : 'text-red-500',
          alertBg: metaData.canonical_tag_status === 'Self-Referential' ? 'bg-green-50' : 'bg-red-50',
          alertIconClass: metaData.canonical_tag_status === 'Self-Referential' ? 'fas fa-check-circle' : 'fas fa-exclamation-triangle',
          message: metaData.canonical_tag_status === 'Self-Referential' ? 'Canonical tag is self-referential' : 'Mismatch of the URLs.',
          content: metaData.canonical_tag || ''
        });

        // Robots Meta Tag
        const robotsMetaColorMap = {
          'Indexing': 'text-green-500',
          'Noindex': 'text-yellow-500',
          'Nofollow': 'text-yellow-500',
          'Missing': 'text-red-500'
        };
        const robotsMetaBgMap = {
          'Indexing': 'bg-green-50',
          'Noindex': 'bg-yellow-50',
          'Nofollow': 'bg-yellow-50',
          'Missing': 'bg-red-50'
        };
        updateMetaTag(3, {
          status: metaData.robots_meta_tag_status || 'Missing',
          statusColor: robotsMetaColorMap[metaData.robots_meta_tag_status] || 'text-red-500',
          alertBg: robotsMetaBgMap[metaData.robots_meta_tag_status] || 'bg-red-50',
          alertIconClass: metaData.robots_meta_tag_status === 'Indexing' ? 'fas fa-check-circle' : 'fas fa-exclamation-triangle',
          message: (() => {
            switch (metaData.robots_meta_tag_status) {
              case 'Indexing':
                return 'This page is indexable by Google through the Meta Tag.';
              case 'Noindex':
                return 'This page is not indexable (noindex tag found).';
              case 'Nofollow':
                return 'Links on this page will not be followed (nofollow tag found).';
              default:
                return 'Robots meta tag missing.';
            }
          })(),
          content: metaData.robots_meta_tag || ''
        });

        // Robots.txt
        const robotsTxtColorMap = {
          'Indexing': 'text-green-500',
          'Blocked': 'text-red-500',
          'Missing': 'text-red-500'
        };
        const robotsTxtBgMap = {
          'Indexing': 'bg-green-50',
          'Blocked': 'bg-red-50',
          'Missing': 'bg-red-50'
        };
        updateMetaTag(4, {
          status: metaData.robots_txt_status || 'Missing',
          statusColor: robotsTxtColorMap[metaData.robots_txt_status] || 'text-red-500',
          alertBg: robotsTxtBgMap[metaData.robots_txt_status] || 'bg-red-50',
          alertIconClass: metaData.robots_txt_status === 'Indexing' ? 'fas fa-check-circle' : 'fas fa-exclamation-triangle',
          message: (() => {
            switch (metaData.robots_txt_status) {
              case 'Indexing':
                return 'This page is indexable by Google through the robots.txt file.';
              case 'Blocked':
                return 'This page is blocked by robots.txt.';
              default:
                return 'Robots.txt is missing.';
            }
          })(),
          content: metaData.robots_txt_url || ''
        });

        // Sitemap
        const sitemapColorMap = {
          'Contained': 'text-green-500',
          'Not contained': 'text-yellow-500',
          'Missing': 'text-red-500',
          'Corrupted': 'text-red-500'
        };
        const sitemapBgMap = {
          'Contained': 'bg-green-50',
          'Not contained': 'bg-yellow-50',
          'Missing': 'bg-red-50',
          'Corrupted': 'bg-red-50'
        };
        updateMetaTag(5, {
          status: metaData.sitemap_status || 'Missing',
          statusColor: sitemapColorMap[metaData.sitemap_status] || 'text-red-500',
          alertBg: sitemapBgMap[metaData.sitemap_status] || 'bg-red-50',
          alertIconClass: metaData.sitemap_status === 'Contained' ? 'fas fa-check-circle' : 'fas fa-exclamation-triangle',
          message: (() => {
            switch (metaData.sitemap_status) {
              case 'Contained':
                return 'Sitemap is properly configured and contains this page.';
              case 'Not contained':
                return 'Your domain has a sitemap, but this page is not included.';
              case 'Corrupted':
                return 'Sitemap is found but appears to be invalid or unreadable.';
              default:
                return 'Sitemap is not found.';
            }
          })(),
          content: metaData.sitemap_url || ''
        });
      }


      
       // Update Rich Media data
       const rm = result_set;
      
      // ✅ Handle Headers (simplified)
      if (rm.headers) {
        const header = rm.headers;

        headersData.value = {
          status: header.status || 'Missing',
          message: header.message || 'No header data found.',
          h1_count: header.h1_count || 0,
          h2_count: header.h2_count || 0,
          h3_count: header.h3_count || 0,
        };

        // choose colors dynamically based on status
        let colorClass = 'text-green-500';
        let bgClass = 'bg-green-50';
        let iconClass = 'fas fa-check-circle';

        if (header.status === 'Missing') {
          colorClass = 'text-red-500';
          bgClass = 'bg-red-50';
          iconClass = 'fas fa-exclamation-circle';
        } else if (header.status === 'Warning') {
          colorClass = 'text-yellow-500';
          bgClass = 'bg-yellow-50';
          iconClass = 'fas fa-exclamation-triangle';
        }

        // ✅ Update Rich Media card
        richMedia.value[0].count = (
          (header.h1_count || 0) +
          (header.h2_count || 0) +
          (header.h3_count || 0)
        ).toString();

        richMedia.value[0].status = header.status || 'Missing';
        richMedia.value[0].statusColor = colorClass;
        richMedia.value[0].statusBg = bgClass;
        richMedia.value[0].statusIconClass = iconClass;
        richMedia.value[0].details = header.message || 'No issues found.';
      }

         // Handle images data separately from rich_media
       if (result_set.images && Array.isArray(result_set.images)) {
        console.log("Enter Into the images set");
          const imagesList = result_set.images.map((img, index) => {
            return {
              id: index, // unique key for v-for
              src: img.src || img.URL || '',
              alt: img.alt || '',
              dimensions: img.dimensions || (img.width && img.height ? `${img.width}x${img.height}` : 'Unknown size'),
              hasAlt: !!(img.alt && img.alt.trim())
            };
          });

          const missingAltCount = imagesList.filter(img => !img.hasAlt).length;

          // ✅ Store in reactive state
          imagesData.value = {
            count: imagesList.length,
            list: imagesList,
            missing_alt: missingAltCount,
            details: missingAltCount > 0 
              ? `${missingAltCount} out of ${imagesList.length} images are missing alt text.`
              : 'All images have proper alt text.'
          };

          // ✅ Update Rich Media card
          richMedia.value[1].count = imagesList.length.toString();
          richMedia.value[1].status = missingAltCount > 0 
            ? `${missingAltCount} images missing alt tags`
            : 'No issues found';
          richMedia.value[1].statusColor = missingAltCount > 0 ? 'text-red-500' : 'text-green-500';
          richMedia.value[1].statusBg = missingAltCount > 0 ? 'bg-red-50' : 'bg-green-50';
          richMedia.value[1].statusIconClass = missingAltCount > 0 ? 'fas fa-exclamation-circle' : 'fas fa-check-circle';
          richMedia.value[1].details = imagesData.value.details;

          console.log("✅ Images Processed:", imagesData.value);
        } else {
          // No image data
          imagesData.value = {
            count: 0,
            list: [],
            missing_alt: 0,
            details: 'No images detected on this page.'
          };

          richMedia.value[1].count = '0';
          richMedia.value[1].status = 'No images found';
          richMedia.value[1].statusColor = 'text-white';
          richMedia.value[1].statusBg = 'bg-gray-50';
          richMedia.value[1].statusIconClass = 'fas fa-info-circle';
          richMedia.value[1].details = imagesData.value.details;

          console.log("⚠️ No images found in API response");
        }
      
         // ✅ External Links

         console.log("External Links",result_set.external_links)
         if (Array.isArray(result_set.external_links)) {


          externalLinksData.value = {
            count: result_set.external_links.length,
            list: result_set.external_links,
            details: `${result_set.external_links.length} external link(s) detected on this page.`
          };

          const redirectCount = result_set.external_links.filter(link => link.status_code === '301').length;
          const nofollowCount = result_set.external_links.filter(link => link.follow_type === 'NF').length;

          richMedia.value[4].count = result_set.external_links.length.toString();
          richMedia.value[4].status = redirectCount > 0 || nofollowCount > 0
            ? `${redirectCount} redirects, ${nofollowCount} nofollow`
            : 'No issues found';
          richMedia.value[4].statusColor = redirectCount > 0 || nofollowCount > 0 ? 'text-orange-500' : 'text-green-500';
          richMedia.value[4].statusBg = redirectCount > 0 || nofollowCount > 0 ? 'bg-orange-50' : 'bg-green-50';
          richMedia.value[4].statusIconClass = redirectCount > 0 || nofollowCount > 0 ? 'fas fa-exclamation-triangle' : 'fas fa-check-circle';
          richMedia.value[4].details = externalLinksData.value.details;
        } else {   
          externalLinksData.value = { count: 0, list: [], details: 'No external links detected on this page.' };
          richMedia.value[4].count = '0';
          richMedia.value[4].status = 'No external links found';
          richMedia.value[4].statusColor = 'text-white';
          richMedia.value[4].statusBg = 'bg-gray-50';
          richMedia.value[4].statusIconClass = 'fas fa-info-circle';
          richMedia.value[4].details = externalLinksData.value.details;
        }
      
        if (Array.isArray(result_set.socialLinks)) {
          let socialList = result_set.socialLinks.map((link, i) => ({
            platform: link.platform || `Social ${i+1}`,
            url: link.url || '',
            text: link.platform || link.url || 'Social link'
          }));

          socialData.value = {
            count: socialList.length,
            list: socialList,
            details: `${socialList.length} social link(s) detected on this page.`
          };

          richMedia.value[7].count = socialList.length.toString();
          richMedia.value[7].status = socialList.length > 0 ? 'No issues found' : 'No social links found';
          richMedia.value[7].statusColor = socialList.length > 0 ? 'text-green-500' : 'text-black';
          richMedia.value[7].statusBg = socialList.length > 0 ? 'bg-green-50' : 'bg-gray-50';
          richMedia.value[7].statusIconClass = socialList.length > 0 ? 'fas fa-check-circle' : 'fas fa-info-circle';
          richMedia.value[7].details = socialData.value.details;
        }



        //Javascript 
        if (result_set.javascript) {
          let javascriptList = [];

          if (Array.isArray(result_set.javascript)) {
            javascriptList = result_set.javascript
              .filter(js => js && typeof js.file_url === "string" && js.file_url.trim() !== "")
              .map((js, idx) => ({
                src: js.file_url === "inline script" ? `Inline Script #${idx + 1}` : js.file_url,
                type: js.file_url === "inline script" ? "inline" : "external"
              }));
          } else if (typeof result_set.javascript === "object") {
            javascriptList = Object.values(result_set.javascript)
              .filter(js => js && typeof js.file_url === "string" && js.file_url.trim() !== "")
              .map((js, idx) => ({
                src: js.file_url === "inline script" ? `Inline Script #${idx + 1}` : js.file_url,
                type: js.file_url === "inline script" ? "inline" : "external"
              }));
          }

          javascriptData.value = {
            count: javascriptList.length,
            list: javascriptList,
            details: `${javascriptList.length} JavaScript resource(s) detected on this page.`
          };

          richMedia.value[8].count = javascriptList.length.toString();
          richMedia.value[8].status =
            javascriptList.length > 0 ? "No issues found" : "No JavaScript files found";
          richMedia.value[8].statusColor =
            javascriptList.length > 0 ? "text-green-500" : "text-white";
          richMedia.value[8].statusBg =
            javascriptList.length > 0 ? "bg-green-50" : "bg-gray-50";
          richMedia.value[8].statusIconClass =
            javascriptList.length > 0 ? "fas fa-check-circle" : "fas fa-info-circle";
          richMedia.value[8].details = javascriptData.value.details;
        } else {
          javascriptData.value = {
            count: 0,
            list: [],
            details: "No JavaScript files detected on this page."
          };
          richMedia.value[8].count = "0";
          richMedia.value[8].status = "No JavaScript files found";
        }


        if (result_set.internal_links && (Array.isArray(result_set.internal_links) || typeof result_set.internal_links === 'object')) {
          let internalLinksList = []

          if (Array.isArray(result_set.internal_links)) {
            internalLinksList = result_set.internal_links.map((link, index) => ({
              url: link.url || (typeof link === "string" ? link : ""),
              anchor: link.anchor || `Link ${index + 1}`,
              foundIn: link.foundIn || "<body>",
              fol: link.fol || "DF",
              stat: link.stat || "200"
            }))
          } else if (typeof result_set.internal_links === "object") {
            internalLinksList = Object.values(result_set.internal_links).map((link, index) => ({
              url: link.url || "",
              anchor: link.anchor || `Link ${index + 1}`,
              foundIn: link.foundIn || "<body>",
              fol: link.fol || "DF",
              stat: link.stat || "200"
            }))
          }

          // ✅ assign to new variable
          internalLinksRichMedia.value = internalLinksList

          // keep details for summary
          internalLinksData.value = {
            count: internalLinksList.length,
            list: internalLinksList,
            details: `${internalLinksList.length} internal link(s) detected on this page.`
          }

          richMedia.value[5].count = internalLinksList.length.toString()
          richMedia.value[5].status = internalLinksList.length > 0 ? "No issues found" : "No internal links found"
          richMedia.value[5].statusColor = internalLinksList.length > 0 ? "text-green-500" : "text-white"
          richMedia.value[5].statusBg = internalLinksList.length > 0 ? "bg-green-50" : "bg-gray-50"
          richMedia.value[5].statusIconClass = internalLinksList.length > 0 ? "fas fa-check-circle" : "fas fa-info-circle"
          richMedia.value[5].details = internalLinksData.value.details
        }
         // Update Schema
        if (result_set.schema && Array.isArray(result_set.schema)) {
          let schemaList = [];

          result_set.schema.forEach((schemaJson) => {
            try {
              const parsed = JSON.parse(schemaJson);

              if (Array.isArray(parsed['@graph'])) {
                parsed['@graph'].forEach(item => {
                  schemaList.push({
                    type: item['@type'] || 'Unknown',
                    status: 'Validated'
                  });
                });
              } else if (parsed['@type']) {
                schemaList.push({
                  type: parsed['@type'],
                  status: 'Validated'
                });
              } else {
                schemaList.push({
                  type: JSON.stringify(parsed).slice(0, 50) + '…',
                  status: 'Validated'
                });
              }
            } catch (err) {
              console.error("Schema parse error:", err);
              schemaList.push({ type: 'Invalid Schema', status: 'Error' });
            }
          });

          schemaData.value = {
            count: schemaList.length,
            list: schemaList,
            details: `${schemaList.length} schema type(s) detected on this page.`
          };

          // ✅ Correct index for Schema = 6
          richMedia.value[6].count = schemaList.length.toString();
          richMedia.value[6].status = schemaList.length > 0 ? 'Validated' : 'No schema found';
          richMedia.value[6].statusColor = schemaList.length > 0 ? 'text-green-500' : 'text-white';
          richMedia.value[6].statusBg = schemaList.length > 0 ? 'bg-green-50' : 'bg-gray-50';
          richMedia.value[6].statusIconClass = schemaList.length > 0 ? 'fas fa-check-circle' : 'fas fa-info-circle';
          richMedia.value[6].details = schemaData.value.details;
        }

        // ✅ Handle Iframes
        if (result_set.iframes && Array.isArray(result_set.iframes)) {
            const iframeList = result_set.iframes.map((iframe, index) => ({
            id: iframe.id || index,
            src: iframe.src || '',   // ✅ extract only src
            issue: iframe.issue || null,
            title: iframe.title || null,
            type: 'iframe'
          }));

          iframeData.value = {
            count: iframeList.length,
            list: iframeList,
            details: `${iframeList.length} iframe(s) detected on this page.`
          };

          // Update Rich Media card (index 3 = Iframes)
          richMedia.value[3].count = iframeList.length.toString();
          richMedia.value[3].status = iframeList.length > 0 ? 'No issues found' : 'No iframes found';
          richMedia.value[3].statusColor = iframeList.length > 0 ? 'text-green-500' : 'text-black';
          richMedia.value[3].statusBg = iframeList.length > 0 ? 'bg-green-50' : 'bg-gray-50';
          richMedia.value[3].statusIconClass = iframeList.length > 0 ? 'fas fa-check-circle' : 'fas fa-info-circle';
          richMedia.value[3].details = iframeData.value.details;
        } else {
          iframeData.value = { count: 0, list: [], details: 'No iframes detected on this page.' };
          richMedia.value[3].count = '0';
          richMedia.value[3].status = 'No iframes found';
          richMedia.value[3].statusColor = 'text-black';
          richMedia.value[3].statusBg = 'bg-gray-50';
          richMedia.value[3].statusIconClass = 'fas fa-info-circle';
          richMedia.value[3].details = iframeData.value.details;
        }

        if (result_set.videos && Array.isArray(result_set.videos)) {
          videosData.value = {
            count: result_set.videos.length,
            list: result_set.videos.map(v => ({
              id: v.id,
              src: v.src,
              title: v.title,
              issue: v.issue,
            })),
            details: `${result_set.videos.length} video(s) detected on this page.`
          };

          // Update Rich Media Card
          richMedia.value[2].count = videosData.value.count.toString();
          richMedia.value[2].status = videosData.value.count > 0 ? 'No issues found' : 'No videos found';
          richMedia.value[2].statusColor = videosData.value.count > 0 ? 'text-green-500' : 'text-black';
          richMedia.value[2].statusBg = videosData.value.count > 0 ? 'bg-green-50' : 'bg-gray-50';
          richMedia.value[2].statusIconClass = videosData.value.count > 0 ? 'fas fa-check-circle' : 'fas fa-info-circle';
          richMedia.value[2].details = videosData.value.details;
        }


      

      //Handle page structure data

     } catch (error) {
       console.error('Error fetching page structure:', error);
       // Update meta tags and rich media to error state
       metaTags.value.forEach((tag, index) => {
         updateMetaTag(index, {
           status: 'Error',
           statusColor: 'text-red-500',
           alertBg: 'bg-red-50',
           alertIconClass: 'fas fa-exclamation-circle',
           message: 'Failed to fetch data',
           content: null
         });
       });

       richMedia.value.forEach(media => {
         media.status = 'Error loading data';
         media.statusColor = 'text-red-500';
         media.statusBg = 'bg-red-50';
         media.statusIconClass = 'fas fa-exclamation-circle';
       });

       // Fallback to mock images on error
       imagesData.value = {
         count: mockImages.length,
         list: mockImages,
         missing_alt: mockImages.filter(img => !img.alt).length
       };
     }finally {
        isLoadingPageStructure.value = false  // 🔥 Stop loader
      }
  };

  const updateMetaTag = (index, data) => {
    if (metaTags.value[index]) {
      Object.assign(metaTags.value[index], data);
    }
  };

  const toggleMeta = (index) => {
    if (openMetas.value.includes(index)) {
      openMetas.value = openMetas.value.filter(i => i !== index);
    } else {
      openMetas.value.push(index);
    }
  };


  const getImageSize = (src) => {
  return new Promise((resolve) => {
    const img = new Image();
    img.onload = () => resolve(`${img.width}x${img.height}`);
    img.onerror = () => resolve("Unknown size");
    img.src = src;
  });
};



const toggleOutlink = (index) => {
  if (openOutlinks.value.includes(index)) {
    openOutlinks.value = openOutlinks.value.filter((i) => i !== index);
  } else {
    openOutlinks.value.push(index);
  }
};

// 🧩 Prepare data so each keyword has its own accordion block


watch(
  outlinks,
  (newOutlinks) => {
    processedOutlinks.value = newOutlinks.flatMap((item) => {
      const keywords = item.term.split(",");
      return keywords.map((keyword) =>
        reactive({
          term: keyword.trim(),
          pages: [...toRaw(item.pages)], // make sure it’s reactive-safe
          activeTab: "all",
          showOnlyNotLinking: false,
          currentPage: 1,
          perPage: 10,
        })
      );
    });
  },
  { immediate: true, deep: true }
);



  // Data - Structured for easy API integration
 const pageStructureIssues = ref([])
  
  
  const topicalTermsStats = ref({
    includeMore: 0,
    included: 0,
    includeLess: 0
  })
  
  const topicalTerms = ref([])
  const isLoadingTopicalTerms = ref(true)



  const questionsData = ref([])
  const isLoadingQuestions = ref(true)
  const questionsError = ref(null)



function sortBy(field) {
  if (sortField.value === field) {
    sortOrder.value = sortOrder.value === 'asc' ? 'desc' : 'asc';
  } else {
    sortField.value = field;
    sortOrder.value = 'asc';
  }

  let sortFn;

  if (field === 'usage') {
    // Extract numbers from "7/12" → compare by first number, fallback to 0
    sortFn = (a, b) => {
      const aUsage = parseInt(a.usage?.split('/')[0]) || 0;
      const bUsage = parseInt(b.usage?.split('/')[0]) || 0;
      return sortOrder.value === 'asc' ? aUsage - bUsage : bUsage - aUsage;
    };
  } else if (field === 'msv') {
    // Sort numerically by MSV
    sortFn = (a, b) =>
      sortOrder.value === 'asc'
        ? (a.msv || 0) - (b.msv || 0)
        : (b.msv || 0) - (a.msv || 0);
  } else {
    // Default string-based sort (for term name)
    sortFn = (a, b) =>
      sortOrder.value === 'asc'
        ? a.term.localeCompare(b.term)
        : b.term.localeCompare(a.term);
  }

  sortedTerms.value = [...topicalTerms.value].sort(sortFn);
}


const sortedTerms = computed(() => {
  let data = [...topicalTerms.value]
  if (sortField.value) {
    data.sort((a, b) => {
      const aVal = a[sortField.value] || 0
      const bVal = b[sortField.value] || 0
      if (sortOrder.value === 'asc') return aVal > bVal ? 1 : -1
      else return aVal < bVal ? 1 : -1
    })
  }
  return data
})

const sortedQuestions = computed(() => {
  let data = [...questionsData.value]
  if (sortField.value) {
    data.sort((a, b) => {
      const aVal = a[sortField.value] || 0
      const bVal = b[sortField.value] || 0
      if (sortOrder.value === 'asc') return aVal > bVal ? 1 : -1
      else return aVal < bVal ? 1 : -1
    })
  }
  return data
})


// --- Topical Terms Pagination ---
const currentPage = ref(1);
const itemsPerPage = ref(10);
const totalTermsCount = computed(() => topicalTerms.value.length);
const totalTermsPages = computed(() =>
  Math.ceil(totalTermsCount.value / itemsPerPage.value)
);

const paginatedTerms = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value;
  const end = currentPage.value * itemsPerPage.value;
  return sortedTerms.value.slice(start, end);
});

const visiblePages = computed(() => {
  const total = totalTermsPages.value;
  const current = currentPage.value;
  if (total <= 5) return Array.from({ length: total }, (_, i) => i + 1);
  if (current <= 3) return [1, 2, 3, 4, 5];
  if (current >= total - 2)
    return [total - 4, total - 3, total - 2, total - 1, total];
  return [current - 2, current - 1, current, current + 1, current + 2];
});

function nextPage() {
  if (currentPage.value < totalTermsPages.value) currentPage.value++;
}
function previousPage() {
  if (currentPage.value > 1) currentPage.value--;
}
function goToPage(page) {
  currentPage.value = page;
}


// --- Questions Pagination ---
const questionsPage = ref(1);
const questionsPerPage = ref(10);
const totalQuestionsCount = computed(() => questionsData.value.length);
const totalQuestionsPages = computed(() =>
  Math.ceil(totalQuestionsCount.value / questionsPerPage.value)
);

const paginatedQuestions = computed(() => {
  const start = (questionsPage.value - 1) * questionsPerPage.value;
  const end = questionsPage.value * questionsPerPage.value;
  return sortedQuestions.value.slice(start, end);
});

const visibleQuestionPages = computed(() => {
  const total = totalQuestionsPages.value;
  const current = questionsPage.value;
  if (total <= 5) return Array.from({ length: total }, (_, i) => i + 1);
  if (current <= 3) return [1, 2, 3, 4, 5];
  if (current >= total - 2)
    return [total - 4, total - 3, total - 2, total - 1, total];
  return [current - 2, current - 1, current, current + 1, current + 2];
});

function nextQuestionsPage() {
  if (questionsPage.value < totalQuestionsPages.value) questionsPage.value++;
}
function previousQuestionsPage() {
  if (questionsPage.value > 1) questionsPage.value--;
}
function goToQuestionsPage(page) {
  questionsPage.value = page;
}


const topicalTermsTimeoutError = ref(null);

const fetchTopicalTerms = async () => {
  isLoadingTopicalTerms.value = true;
  topicalTermsTimeoutError.value = null;
  topicalTerms.value = [];

  const token = localStorage.getItem("token");
  const baseUrl = import.meta.env.VITE_API_BASE_URL || "/api";

  try {
    const response = await axios.post(
      `${baseUrl}/topical-terms`,
      {
        url: props.url,
        keyword: props.keyword,
        location: props.location,
        audit_id: props.id,
        page: currentPage.value,
        per_page: itemsPerPage.value,
        competitors: 4,
        max_terms: 30,
        batch_size: 4
      },
      {
        headers: { Authorization: `Bearer ${token}` },
      }
    );

    if (response.data?.status === "success") {
      const apiData = response.data.data;

      topicalTerms.value = apiData.results.map((r, i) => ({
        id: i + 1,
        sourceKeyword: r.source_keyword,
        term: r.term,
        usage: `${r.usage_count}/${r.recommended_usage}`,
        msv: r.msv,
        targets: r.targets || [],
      }));

      totalTermsCount.value = topicalTerms.value.length;
      totalTermsPages.value = 1; // Or calculate from pagination if provided
    } else {
      topicalTermsTimeoutError.value =
        "No topical terms data received. Please try again later.";
      topicalTerms.value = [];
      totalTermsPages.value = 1;
    }
  } catch (err) {
    console.error("Error fetching topical terms:", err);

    if (err.code === "ECONNABORTED") {
      topicalTermsTimeoutError.value =
        "⏱️ The request took too long and timed out. Please try again later.";
    } else {
      topicalTermsTimeoutError.value =
        "Failed to fetch topical terms. Please check your connection or try again.";
    }

    topicalTerms.value = [];
  } finally {
    isLoadingTopicalTerms.value = false;
  }
};


const updateCompetitorDisplay = (keyword) => {
  const keywordData = allKeywordCompetitors.value[keyword];
  if (!keywordData) return;

  const competitors = keywordData.competitors || [];

  competitorData.value.competitors = competitors.filter(c => c.url !== props.url);

  const yourSite = competitors.find((c) => c.url === props.url);
  mainUrlData.value = {
    url: props.url,
    structure: yourSite?.structure || {},
  };

  if (mainUrlData.value.structure) {
    pageStructureIssues.value = mapPageStructureData(mainUrlData.value.structure);
  }
};



watch(
  () => props.selectedKeyword,
  (newKeyword) => {
    console.log("🔄 Switching to keyword:", newKeyword);
    updateCompetitorDisplay(newKeyword);
  },
  { immediate: true }
);

const openBacklinks = ref([]);

const toggleBacklink = (index) => {
  if (openBacklinks.value.includes(index)) {
    openBacklinks.value = openBacklinks.value.filter(i => i !== index);
  } else {
    openBacklinks.value.push(index);
  }
};


const questionsTimeoutError = ref(null);
  // Fetch Questions data
const fetchQuestions = async () => {
  isLoadingQuestions.value = true;
  questionsError.value = null;
  questionsTimeoutError.value = null; // ⏱️ new timeout handler
  questionsData.value = [];

  const token = localStorage.getItem("token");
  const baseUrl = import.meta.env.VITE_API_BASE_URL || "/api";

  try {
    console.log("Fetching questions for:", props.url, props.keyword);

    const response = await axios.post(
      `${baseUrl}/questions`,
      {
        url: props.url,
        keyword: props.keyword,
        location_code: 2840, // US
        language_code: "en",
        page_audit_id: props.id,
      },
      {
        headers: { Authorization: `Bearer ${token}` },
      }
    );

    console.log("Questions API response:", response.data);

    if (response.data?.status === "success" && Array.isArray(response.data.data)) {
      questionsData.value = response.data.data;

      totalQuestionsPages.value = Math.ceil(
        questionsData.value.length / itemsPerPage.value
      );
    } else {
      questionsTimeoutError.value =
        "No question data received from the API. Please try again later.";
      questionsData.value = [];
      totalQuestionsPages.value = 1;
    }
  } catch (error) {
    console.error("Error fetching questions:", error);

    if (error.code === "ECONNABORTED") {
      questionsTimeoutError.value =
        "⏱️ The request took too long and timed out. Please try again later.";
    } else {
      questionsTimeoutError.value =
        "Failed to fetch questions. Please check your connection or try again.";
    }

    questionsData.value = [];
  } finally {
    isLoadingQuestions.value = false;
  }
};

const competitorPageStructure = ref([]);
const isLoadingCompetitorPageStructure = ref(false);
const competitorError = ref(null);

const fetchCompetitorPageStructure = async () => {
  try {
    isLoadingCompetitorPageStructure.value = true;
    competitorError.value = null;

    const token = localStorage.getItem("token");
    const baseUrl = import.meta.env.VITE_API_BASE_URL || "/api";

    const response = await axios.post(
      `${baseUrl}/content/page-structure-competitors`,
      {
        keyword: props.keyword,
        url: props.url,
        location: props.location,
        audit_id: props.id,
      },
      { headers: { Authorization: `Bearer ${token}` } }
    );

    console.log("✅ Competitor Data Fetched Once:", response.data);

    if (response.data.status === "success" && Array.isArray(response.data.data)) {
      // Store all keyword data in cache
      response.data.data.forEach((item) => {
        allKeywordCompetitors.value[item.keyword] = item;
      });

      // ✅ Set default (first keyword)
      const firstKeyword = response.data.data[0].keyword;
      updateCompetitorDisplay(firstKeyword);
    } else {
      competitorError.value = "No competitor data found.";
    }
  } catch (error) {
    console.error("Error fetching competitor page structure:", error);
    competitorError.value = "Failed to load data. Please check your connection or try again.";
    competitorPageStructure.value = [];
  }
 finally {
    isLoadingCompetitorPageStructure.value = false;
  }
};

const getSuggestedRangeHeight = (metric) => {
  const maxValue = getMaxValueForMetric(metric);
  const minSuggested = getSuggestedMin(metric);
  const maxSuggested = getSuggestedMax(metric);
  const containerHeight = 220;
  return ((maxSuggested - minSuggested) / maxValue) * containerHeight;
};

const handleClickOutside = (event) => {
  const menuButtons = document.querySelectorAll('.menu-button, .menu-dropdown');

  // Check if click happened inside any menu or its button
  let clickedInside = false;
  menuButtons.forEach(el => {
    if (el.contains(event.target)) {
      clickedInside = true;
    }
  });

  // If clicked outside — close all dropdowns
  if (!clickedInside) {
    internalLinks.value.forEach(l => (l.showMenu = false));
    processedOutlinks.value.forEach(block =>
      block.pages.forEach(p => (p.showMenu = false))
    );
  }
};

  // Fetch data on component mount
onMounted(async () => {

  // fetchInOutlinks();
  // fetchCompetitorPageStructure();
  // fetchPageStructure();
  // fetchTopicalTerms();
  // fetchQuestions();
  // fetchBacklinks();
 

})

const emit = defineEmits(['child-done'])

watch(
  () => [props.parentReady, props.refresh],
  async ([ready]) => {
    if (!ready) {
      isLoadingInlinks.value = true;
      isLoadingOutlinks.value = true;
      isLoadingBacklinks.value = true;
      isLoadingPageStructure.value = true;
      isLoadingTopicalTerms.value = true;
      isLoadingQuestions.value = true;
      isLoadingCompetitorPageStructure.value = true;
      return;
    }

    // reset state
    isLoadingInlinks.value = true;
    isLoadingOutlinks.value = true;
    isLoadingBacklinks.value = true;
    isLoadingPageStructure.value = true;
    isLoadingTopicalTerms.value = true;
    isLoadingQuestions.value = true;
    isLoadingCompetitorPageStructure.value = true;

    internalLinks.value = [];
    externalLinks.value = [];
    outlinks.value = [];
    backlinks.value = [];
    imagesData.value = { count: 0, list: [], missing_alt: 0, details: '' };
    externalLinksData.value = { count: 0, list: [], details: '' };
    socialData.value = { count: 0, list: [], details: '' };
    javascriptData.value = { count: 0, list: [], details: '' };
    iframeData.value = { count: 0, list: [], details: '' };
    schemaData.value = { count: 0, list: [], details: '' };
    competitorData.value = { competitors: [], loading: true, error: null };
    topicalTerms.value = [];
    questionsData.value = [];

    // ✅ wait all card APIs
    // ✅ 1) First batch (2 APIs)
    await Promise.allSettled([
      fetchInOutlinks(),
      fetchPageStructure(),
    ]);

    // ✅ 2) Second batch (next 2 APIs)
    await Promise.allSettled([
      fetchTopicalTerms(),
      fetchQuestions(),
    ]);

    // ✅ 3) Third batch (last 2 APIs)
    await Promise.allSettled([
      fetchCompetitorPageStructure(),
      fetchBacklinks(),
    ]);

    isLoadingInlinks.value = false;
    isLoadingOutlinks.value = false;
    isLoadingBacklinks.value = false;
    isLoadingPageStructure.value = false;
    isLoadingTopicalTerms.value = false;
    isLoadingQuestions.value = false;
    isLoadingCompetitorPageStructure.value = false;


    emit("child-done"); // ✅ parent ko signal
  },
  { immediate: true }
);


</script>

<style scoped>

h2 {
  font-family: 'Urbanist', sans-serif;
}

.w-24.h-24 {
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: #f9fafb; /* light gray */
}

/* Pagination container */
.pagination {
  display: flex;
  justify-content: center;
  margin-top: 1rem;
}

/* Pagination buttons */
.pagination button,
.pagination a {
  background-color: #f4f4f4; /* default background */
  border: 1px solid #ccc;
  color: #333; /* text color */
  padding: 8px 14px;
  margin: 0 4px;
  border-radius: 6px;
  cursor: pointer;
  transition: all 0.3s ease;
}

/* Hover effect */
.pagination button:hover,
.pagination a:hover {
  background-color: #007bff; /* hover color */
  color: white;
}

/* Active page button */
.pagination .active {
  background-color: #007bff; /* active background */
  color: white;
  font-weight: bold;
  border-color: #007bff;
}

/* Disabled state (Prev/Next when unavailable) */
.pagination button:disabled {
  background-color: #e0e0e0;
  color: #888;
  cursor: not-allowed;
}


</style>