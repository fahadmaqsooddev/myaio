<!-- QAsManagement.vue -->
<template>
  <OverlappingContentWrapper header-bg="bg-[#0B0B1F]" content-bg="bg-[#0B0B1F]" padding-bottom="pb-40">
    <template #header>

      <div class="flex justify-between">
        <LocationOverviewWrapper :title="firstBusiness.title || QAInfo.business.name"
          :address="formatBusinessAddress(firstBusiness)" :is-verified="true"
          :maps-uri="firstBusiness?.metadata?.mapsUri" />




        <!-- Action Buttons Row -->
        <div class="flex justify-end w-full h-fit">
          <button @click="openGenerateQAsModal"
            class="bg-blue-500 hover:bg-blue-600 text-white font-[500] px-4 py-3 rounded-[14px] transition flex items-center gap-2 text-[15px]">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
              <path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
            </svg>
            Generate Q&As
          </button>
          <!-- <AutomationToggle v-model:is-on="QAInfo.settings.autoPost" v-model:setting-on="showAutomateModal"
              title="Automated Q&As" class="px-4 py-3" /> -->
        </div>


      </div>

      <!-- Q&A Stats -->
      <div class="rounded-2xl bg-[#131327] px-[24px] py-4 h-[150px] w-[240px] shadow-sm">
        <!-- Posted Stats -->
        <div class="text-gray-400 text-[16px] flex flex-col justify-between h-full w-full">
          <div class="text-gray-400 text-[16px] normal-case font-[400]">Posted</div>
          <div class="text-white text-[34px] font-semibold">{{ QAInfo.stats.posted }}</div>
        </div>

        <!-- Scheduled Stats -->
        <!-- <div class="flex flex-col">
              <div class="text-white text-medium font-bold uppercase tracking-wider">SCHEDULED (for the AI
                Automation)</div>
              <div class="text-white text-3xl font-extrabold">{{ QAInfo.stats.scheduled }}</div>
            </div> -->
      </div>
    </template>
    <template #content>
      <!-- Q&As Table -->
      <div class="">

        <div
          class="flex flex-wrap gap-3 items-center justify-between rounded-tr-[24px] rounded-tl-[24px] bg-[#131327] shadow-sm">


          <div class="flex flex-wrap items-center gap-3 mt-4 px-4">
            <h2 class="text-white text-[18px] font-[600]">Total FAQ's</h2>
          </div>


          <div class="flex items-center gap-2 px-4 mt-2">
            <div class="relative flex-1  max-w-md">
              <input v-model="searchTerm" type="text" placeholder="Search..."
                class="pl-10 pr-4 py-2  bg-[#131327] border-1 border-[#252539] rounded-[10px] text-[#707083] text-[15px] outline-none min-w-[200px] placeholder:text-[15px] placeholder:text-[#707083]" />
              <svg class="w-4 h-4 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="m21 21-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
              </svg>
            </div>

            <select v-model="dateFilter" class="px-3 py-2.5 bg-[#1C1C30] border-none rounded-[10px]
                     text-white text-[15px] outline-none w-fit
                     appearance-none">
              <option value="">Date</option>
              <option value="today">Today</option>
              <option value="week">This Week</option>
              <option value="month">This Month</option>
            </select>
            <button @click="refreshQAs" :disabled="isRefreshing"
              class="text-white bg-[#1C1C30] px-4 py-2.5 font-medium flex items-center rounded-[10px] gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
              <svg :class="{ 'animate-spin': isRefreshing }" class="w-4 h-4" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
              </svg>
              {{ isRefreshing ? 'Refreshing...' : 'Refresh' }}
            </button>
            <!-- <button
                  @click="exportQAs"
                  :disabled="filteredQAs.length === 0"
                  class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  Export
                </button> -->
          </div>

          <!-- Table -->
          <div class="overflow-x-auto">
            <table class="w-full">
              <thead class="bg-[#18182C] text-[#B0B0B0] uppercase text-xs font-semibold">
                <tr>
                  <th class="px-6 py-4 text-left w-[250px]">Business</th>
                  <th class="px-6 py-4 text-left w-[350px]">Question</th>
                  <th class="px-6 py-4 text-left w-[400px]">Answer</th>
                  <th class="px-6 py-4 text-left w-[150px]">Created By</th>
                  <th class="px-6 py-4 text-left w-[180px]">Date</th>
                </tr>
              </thead>
              <tbody class="text-sm">
                <!-- Loading Shimmer Rows -->
                <template v-if="isLoading || isRefreshing">
                  <tr v-for="n in 5" :key="`shimmer-${n}`" class="border-b border-gray-200 bg-transparent">
                    <td class="px-6 py-6">
                      <div class="space-y-3">
                        <div class="h-4 bg-gray-200 rounded animate-pulse"></div>
                        <div class="h-3 bg-gray-150 rounded animate-pulse w-3/4"></div>
                      </div>
                    </td>
                    <td class="px-6 py-6">
                      <div class="space-y-2">
                        <div class="h-4 bg-gray-200 rounded animate-pulse"></div>
                        <div class="h-4 bg-gray-150 rounded animate-pulse w-5/6"></div>
                      </div>
                    </td>
                    <td class="px-6 py-6">
                      <div class="space-y-2">
                        <div class="h-4 bg-gray-200 rounded animate-pulse"></div>
                        <div class="h-4 bg-gray-150 rounded animate-pulse w-4/5"></div>
                        <div class="h-4 bg-gray-150 rounded animate-pulse w-2/3"></div>
                      </div>
                    </td>
                    <td class="px-6 py-6">
                      <div class="h-4 bg-gray-200 rounded animate-pulse w-20"></div>
                    </td>
                    <td class="px-6 py-6">
                      <div class="space-y-1">
                        <div class="h-4 bg-gray-200 rounded animate-pulse w-24"></div>
                        <div class="h-3 bg-gray-150 rounded animate-pulse w-16"></div>
                      </div>
                    </td>
                  </tr>
                </template>

                <!-- Error State Row -->
                <template v-else-if="error && !(isLoading || isRefreshing)">
                  <tr>
                    <td colspan="5" class="px-6 py-12 text-center bg-transparent">
                      <div class="flex flex-col items-center">
                        <svg class="w-12 h-12 text-yellow-500 mb-4" fill="none" stroke="currentColor"
                          viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z">
                          </path>
                        </svg>
                        <p class="text-white mb-4">{{ error }}</p>
                        <button @click="refreshQAs"
                          class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-md">
                          Try Again
                        </button>
                      </div>
                    </td>
                  </tr>
                </template>

                <!-- Actual Data Rows -->
                <template v-else>
                  <tr v-for="(qa, index) in paginatedQAs" :key="qa.id || index" class=" bg-[#18182C]">
                    <!-- Business Column -->
                    <td class="px-6 py-6 align-top">
                      <div>
                        <div class="font-medium text-white truncate">{{ qa.business }}</div>
                        <div class="text-gray-500 text-xs mt-1">{{ qa.businessAddress }}</div>
                      </div>
                    </td>

                    <!-- Question Column -->
                    <td class="px-6 py-6 align-top">
                      <div class="text-white">{{ qa.question }}</div>
                    </td>

                    <!-- Answer Column -->
                    <td class="px-6 py-6 align-top">
                      <!-- Editing Mode -->
                      <div v-if="editingAnswer === qa.id">
                        <div class="text-xs font-medium text-white mb-2 uppercase tracking-wider">ANSWER</div>

                        <!-- Show ANSWER textarea by default -->
                        <textarea v-if="aiInstructionFor !== qa.id" v-model="editingAnswerText"
                          class="w-full bg-transparent text-white border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                          rows="4" placeholder="Write your answer here..."></textarea>

                        <!-- When user clicks 'Generate with AI', swap to INSTRUCTION textarea -->
                        <textarea v-else v-model="aiInstructionText"
                          class="w-full bg-transparent text-white border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                          rows="4"
                          placeholder="(Optional): Give me some instructions to generate the answer..."></textarea>

                        <div class="flex gap-2 mt-3">
                          <button @click="saveAnswer(qa.id)"
                            :disabled="!editingAnswerText.trim() || savingAnswer === qa.id || aiGenerating === qa.id"
                            class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm font-medium disabled:opacity-50 disabled:cursor-not-allowed">
                            {{ savingAnswer === qa.id ? 'Saving...' : 'Save' }}
                          </button>

                          <button @click="onGenerateAI(qa.id)" :disabled="aiGenerating === qa.id" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm font-medium
                                      disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                            <svg v-if="aiGenerating === qa.id" class="w-4 h-4 animate-spin" fill="none"
                              viewBox="0 0 24 24">
                              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4" />
                              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 
                                          3.042 1.135 5.824 3 7.938l3-2.647z" />
                            </svg>
                            <span>
                              {{ aiGenerating === qa.id
                                ? 'Generating...'
                                : (aiInstructionFor === qa.id ? 'Generate answer' : 'Generate with AI') }}
                            </span>
                          </button>

                          <button @click="cancelEditAnswer"
                            class="bg-gray-600 hover:bg-gray-700 text-white px-2 py-1 rounded">
                            <svg width="14" height="14" fill="none" viewBox="0 0 24 24">
                              <path stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                          </button>
                        </div>

                      </div>

                      <!-- Display Mode with Answer -->
                      <div v-else-if="qa.answer" class="flex items-start gap-2">
                        <div class="flex-1">
                          <div class="text-white">{{ qa.answer }}</div>
                        </div>
                        <div class="flex gap-1 mt-1">
                          <button @click="editAnswer(qa.id, qa.answer)" class="text-gray-400 hover:text-gray-600">
                            <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                              <path stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                            </svg>
                          </button>
                        </div>
                      </div>

                      <!-- Display Mode without Answer -->
                      <div v-else class="flex gap-2">
                        <button @click="startWriteAnswer(qa.id)"
                          class="bg-gray-600 hover:bg-gray-500 text-white px-3 py-1 rounded text-sm font-medium flex items-center gap-1">
                          <svg width="14" height="14" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                              d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                          </svg>
                          Write your answer
                        </button>
                        <!-- <button 
                          @click="handleAIGenerate(qa.id)"
                          class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm font-medium flex items-center gap-1"
                        >
                          <svg width="14" height="14" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.091 3.09Z" />
                          </svg>
                          AI Generate
                        </button> -->
                      </div>
                    </td>

                    <!-- Created By Column -->
                    <td class="px-6 py-6 text-white  align-top">{{ qa.createdBy }}</td>

                    <!-- Date Column -->
                    <td class="px-6 py-6  align-top">
                      <div class="text-white">
                        <div>Created on {{ qa.date }}</div>
                      </div>
                    </td>
                  </tr>

                  <!-- Empty State -->
                  <tr v-if="!isLoading && paginatedQAs.length === 0">
                    <td colspan="5" class="px-6 py-12 text-center text-white bg-transparent">
                      <div class="flex flex-col items-center">
                        <svg class="w-12 h-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                          </path>
                        </svg>
                        <h3 class="text-lg font-medium text-white mb-2">No Q&As Found</h3>
                        <p class="text-white mb-4">
                          <!-- {{ searchTerm || dateFilter ? 'Try adjusting your filters' : 'Start by generating some Q&A for your business' }} -->
                        </p>
                        <button v-if="!searchTerm && !dateFilter" @click="openGenerateQAsModal"
                          class="bg-[#2864d6] hover:bg-[#1e4fb3] text-white font-medium px-4 py-2 rounded-md">
                          Generate Q&As
                        </button>
                      </div>
                    </td>
                  </tr>
                </template>
              </tbody>
            </table>
          </div>

          <!-- Pagination -->
          <div class="flex items-center justify-between px-6 py-4 w-full bg-transparent">
            <div class="text-sm text-white">
              {{ startIndex }}-{{ endIndex }} of {{ filteredQAs.length }} results shown
            </div>
            <div class="flex items-center gap-2">
              <button :disabled="currentPage === 1" @click="currentPage--"
                class="px-2 py-1 text-white hover:text-white disabled:opacity-50 disabled:cursor-not-allowed">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                  <path stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    d="m15 18-6-6 6-6" />
                </svg>
              </button>
              <span class="px-3 py-1 bg-blue-600 text-white rounded text-sm">{{ currentPage }}</span>
              <button :disabled="currentPage === totalPages" @click="currentPage++"
                class="px-2 py-1 text-white hover:text-white disabled:opacity-50 disabled:cursor-not-allowed">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                  <path stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    d="m9 18 6-6-6-6" />
                </svg>
              </button>
              <select v-model="itemsPerPage"
                class="ml-4 bg-white border border-gray-300 text-gray-500 px-4 py-1 rounded text-sm">
                <option value="10">10 / page</option>
                <option value="25">25 / page</option>
                <option value="50">50 / page</option>
              </select>
            </div>
          </div>
        </div>
      </div>

    </template>
  </OverlappingContentWrapper>

  <!-- Generate Q&As Modal -->
  <GenerateQAsModal v-if="showGenerateQAsModal" @close="closeGenerateQAsModal" @generate="handleGenerateQAs" />
  <!-- Automate GBP Q&As Modal -->
  <AutomateQAsModal v-if="showAutomateModal" @close="closeAutomateModal" @update="handleAutomateUpdate" />
</template>

<script setup>
import { reactive, ref, computed, onMounted, watch } from 'vue'
import GenerateQAsModal from './GenerateQAsModal.vue'
import AutomateQAsModal from './AutomateQAsModal.vue'
import OverlappingContentWrapper from '../../../common/OverlappingContentWrapper.vue'
import LocationOverviewWrapper from '../../../common/LocationOverviewWrapper.vue'
import AutomationToggle from '../../../common/AutomationToggle.vue'
import { useBusinessStore } from '../../../../store/useBusinessStore'
import { useAuthStore } from '@/store/auth';


const businessStore = useBusinessStore()
const firstBusiness = computed(() => {
  if (businessStore.businesses.length > 0) {
    return businessStore.businesses[0]
  }
  return {}
})

const authStore = useAuthStore();

// API Configuration
const GBP_API_BASE_URL = 'https://mybusinessqanda.googleapis.com/v1'

// Reactive state
const isLoading = ref(false)
const isRefreshing = ref(false)
const error = ref(null)

const aiInstructionFor = ref(null)
const aiInstructionText = ref('')
const aiGenerating = ref(null)

// Editing states
const editingAnswer = ref(null)
const editingAnswerText = ref('')

const savingAnswer = ref(null)

// Search and filter states
const searchTerm = ref('')
const dateFilter = ref('')


// Pagination states
const currentPage = ref(1)
const itemsPerPage = ref(10)


// (kept for completeness, no longer used in template)
function toggleAIInstruction(qaId) {
  if (aiInstructionFor.value === qaId) {
    aiInstructionFor.value = null
    aiInstructionText.value = ''
  } else {
    aiInstructionFor.value = qaId
    aiInstructionText.value = ''
  }
}

async function submitAIInstruction(qaId) {
  const qa = QAInfo.qa.find(q => q.id === qaId)
  if (!qa) return
  const instructions = (aiInstructionText.value || '').trim()

  try {
    aiGenerating.value = qaId
    const token = localStorage.getItem('token')
    const payload = {
      type: 'question_answer',
      profile_id: authStore.user.profile_id,
      question: qa.question,
      answer_instructions: instructions
    }

    const res = await fetch('/api/gmb/generate-content', {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify(payload)
    })

    if (!res.ok) {
      console.error('Generate content failed:', res.status, await res.text().catch(() => ''))
      return
    }

    const data = await res.json()
    const aiAnswer =
      (Array.isArray(data?.answers) && data.answers.length ? data.answers[0] : null) ||
      data?.content ||
      ''

    editingAnswerText.value = aiAnswer

    aiInstructionFor.value = null
    aiInstructionText.value = ''
  } catch (e) {
    console.error('Error generating content:', e)
  } finally {
    aiGenerating.value = null
  }
}

// NEW: single handler for the one Generate button
function onGenerateAI(qaId) {
  if (aiInstructionFor.value === qaId) {
    submitAIInstruction(qaId)
  } else {
    // First click -> switch to instruction mode (swap textarea)
    aiInstructionFor.value = qaId
    aiInstructionText.value = ''
  }
}

function formatBusinessAddress(business) {
  if (!business || !business.storefrontAddress) return authStore?.user.business_address
  const addr = business.storefrontAddress
  const parts = []
  if (addr.addressLines && addr.addressLines.length > 0) parts.push(...addr.addressLines)
  if (addr.locality) parts.push(addr.locality)
  if (addr.administrativeArea) parts.push(addr.administrativeArea)
  if (addr.postalCode) parts.push(addr.postalCode)
  if (addr.regionCode) parts.push(addr.regionCode)
  return parts.length > 0 ? parts.join(', ') : '---'
}
function formatDate(dateString) {
  if (!dateString) return 'N/A'
  return new Date(dateString).toLocaleDateString()
}

function getCreatedBy(question) {
  if (question.author) {
    return question.author.type
  }
  return '--'
}

// Helper function to generate a user-friendly error message
function getErrorMessage(statusCode, originalError) {
  const errorMessages = {
    401: 'We\'re having trouble connecting to your Q&As. Please check your authentication settings.',
    403: 'Access to Q&As is currently restricted. Please verify your permissions.',
    404: 'We couldn\'t find Q&As for this location. They may not be set up yet.',
    500: 'The service is experiencing technical difficulties. Please try again in a moment.',
    502: 'We\'re having trouble reaching the Q&A service. Please try again shortly.',
    503: 'The Q&A service is temporarily unavailable. Please try again later.',
    504: 'The request is taking too long. Please try refreshing the page.',
    default: 'We\'re experiencing some difficulties loading your Q&As. Please try again or contact support if the issue persists.'
  }

  return errorMessages[statusCode] || errorMessages.default
}

const QAInfo = reactive({
  business: {
    name: authStore.user.business_name,
    verified: true,
    address: "633 W 5th St - Floor 26, Los Angeles, United States",
  },
  stats: {
    posted: 0,
    scheduled: 0
  },
  actions: {
    generateQnAs: true,
    automatedQnAs: {
      enabled: false,
      settingsIcon: true
    }
  },
  qa: [],
  settings: {
    autoPost: false
  }
})

// Modal states
const showGenerateQAsModal = ref(false)
const showAutomateModal = ref(false)

// Computed properties for filtering and pagination
const filteredQAs = computed(() => {
  let filtered = [...QAInfo.qa]

  // Search filter
  if (searchTerm.value && searchTerm.value.length >= 3) {
    const search = searchTerm.value.toLowerCase()
    filtered = filtered.filter(qa =>
      qa.question.toLowerCase().includes(search) ||
      (qa.answer && qa.answer.toLowerCase().includes(search)) ||
      qa.business.toLowerCase().includes(search)
    )
  }

  // Date filter
  if (dateFilter.value) {
    const now = new Date()
    const today = new Date(now.getFullYear(), now.getMonth(), now.getDate())

    filtered = filtered.filter(qa => {
      const qaDate = new Date(qa.date)

      switch (dateFilter.value) {
        case 'today':
          return qaDate >= today
        case 'week':
          const weekAgo = new Date(today.getTime() - 7 * 24 * 60 * 60 * 1000)
          return qaDate >= weekAgo
        case 'month':
          const monthAgo = new Date(today.getTime() - 30 * 24 * 60 * 60 * 1000)
          return qaDate >= monthAgo
        default:
          return true
      }
    })
  }

  return filtered
})

const paginatedQAs = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value
  const end = start + parseInt(itemsPerPage.value)
  return filteredQAs.value.slice(start, end)
})

const totalPages = computed(() => {
  return Math.ceil(filteredQAs.value.length / itemsPerPage.value)
})

const startIndex = computed(() => {
  if (filteredQAs.value.length === 0) return 0
  return (currentPage.value - 1) * itemsPerPage.value + 1
})

const endIndex = computed(() => {
  const end = currentPage.value * itemsPerPage.value
  return Math.min(end, filteredQAs.value.length)
})

// API Functions
async function fetchQuestionsFromGBP() {
  const locationId = firstBusiness.value.name

  if (!locationId || !locationId.startsWith('locations/')) {
    error.value = 'We\'re having trouble loading Q&As. Please ensure a valid business location is selected.'
    return
  }

  isLoading.value = true
  error.value = null

  const token = localStorage.getItem('gbp_access_token')


  try {
    const response = await fetch(`${GBP_API_BASE_URL}/${locationId}/questions`, {
      method: 'GET',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json',
      },
    })

    if (!response.ok) {
      const errorData = await response.json()

      if (response.status === 400 && errorData.error?.details?.[0]?.reason === 'UNVERIFIED_LOCATION') {
        error.value = 'This business location is unverified. Please verify your business with Google to access Q&As functionality.'
      } else {
        error.value = getErrorMessage(response.status, errorData)
      }

      console.error(`API Error: ${response.status}`, errorData)
      return
    }

    const data = await response.json()

    // Transform the API response to match your component's expected format
    const transformedQuestions = (data.questions || []).map(question => ({
      id: question.name,
      business: firstBusiness.value.title || 'Unknown Business',
      businessAddress: formatBusinessAddress(firstBusiness.value),
      question: question.text,
      answer: question.topAnswers && question.topAnswers.length > 0
        ? question.topAnswers[0].text
        : null,
      createdBy: getCreatedBy(question),
      date: formatDate(question.createTime),
      rawData: question // Store raw data for reference
    }))

    QAInfo.qa = transformedQuestions

    // Update stats
    QAInfo.stats.posted = transformedQuestions.filter(q => q.answer).length
    QAInfo.stats.scheduled = transformedQuestions.filter(q => !q.answer).length

  } catch (err) {
    console.error('Error fetching questions:', err)
    error.value = 'We\'re experiencing network issues. Please check your connection and try again.'
  } finally {
    isLoading.value = false
  }
}

async function submitAnswerToGBP(questionName, answerText) {

  if (!questionName || !answerText) {
    console.error('Question name and answer text are required')
    return null
  }

  const parts = questionName.split('/')

  if (parts.length < 4 || parts[0] !== 'locations' || parts[2] !== 'questions') {
    console.error('Invalid question name format')
    return null
  }

  const locationId = `${parts[0]}/${parts[1]}`
  const questionId = `${parts[2]}/${parts[3]}`

  try {
    const url = `${GBP_API_BASE_URL}/${locationId}/${questionId}/answers:upsert`
    // const token = localStorage.getItem('token')
    // const token = import.meta.env.VITE_APP_GBP_ACCESS_TOKEN
    const token = localStorage.getItem('gbp_access_token')


    const response = await fetch(url, {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        answer: {
          text: answerText
        }
      })
    })

    if (!response.ok) {
      console.error(`Failed to submit answer: ${response.status}`)
      return null
    }

    const data = await response.json()
    return data
  } catch (err) {
    console.error('Error submitting answer:', err)
    return null
  }
}

async function refreshQAs() {
  isRefreshing.value = true
  await fetchQuestionsFromGBP()
  setTimeout(() => {
    isRefreshing.value = false
  }, 500)
}

// Export function
function exportQAs() {
  // Prepare data for export
  const exportData = filteredQAs.value.map(qa => ({
    Business: qa.business,
    'Business Address': qa.businessAddress,
    Question: qa.question,
    Answer: qa.answer || '',
    'Created By': qa.createdBy,
    Date: qa.rawData?.createTime ? new Date(qa.rawData.createTime).toLocaleString() : qa.date
  }))

  // Convert to CSV
  const csvContent = convertToCSV(exportData)

  // Create blob and download
  const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' })
  const link = document.createElement('a')
  const url = URL.createObjectURL(blob)

  // Generate filename with current date
  const date = new Date().toISOString().split('T')[0]
  link.setAttribute('href', url)
  link.setAttribute('download', `qa-export-${date}.csv`)
  link.style.visibility = 'hidden'

  document.body.appendChild(link)
  link.click()
  document.body.removeChild(link)
}

// Helper function to convert data to CSV
function convertToCSV(data) {
  if (data.length === 0) return ''

  // Get headers
  const headers = Object.keys(data[0])

  // Create CSV rows
  const csvRows = []

  // Add header row
  csvRows.push(headers.map(header => `"${header}"`).join(','))

  // Add data rows
  for (const row of data) {
    const values = headers.map(header => {
      const value = row[header] || ''
      // Escape quotes and wrap in quotes
      return `"${String(value).replace(/"/g, '""')}"`
    })
    csvRows.push(values.join(','))
  }

  return csvRows.join('\n')
}

// Editing functions
function startWriteAnswer(qaId) {
  editingAnswer.value = qaId
  editingAnswerText.value = ''
}

function editAnswer(qaId, currentAnswer) {
  editingAnswer.value = qaId
  editingAnswerText.value = currentAnswer
}

function cancelEditAnswer() {
  editingAnswer.value = null
  editingAnswerText.value = ''
  aiInstructionFor.value = null
  aiInstructionText.value = ''
}

async function saveAnswer(qaId) {
  const qa = QAInfo.qa.find(q => q.id === qaId)
  if (!qa || !editingAnswerText.value.trim()) {
    return
  }

  savingAnswer.value = qaId

  try {
    const result = await submitAnswerToGBP(qa.id, editingAnswerText.value)

    if (result) {
      qa.answer = editingAnswerText.value

      QAInfo.stats.posted = QAInfo.qa.filter(q => q.answer).length
      QAInfo.stats.scheduled = QAInfo.qa.filter(q => !q.answer).length

      cancelEditAnswer()
    } else {
      // Silently handle the error without throwing
      console.log('Answer could not be saved at this time')
    }

  } catch (err) {
    console.error('Failed to save answer:', err)
  } finally {
    savingAnswer.value = null
  }
}

// Reset page when filters change
watch([searchTerm, dateFilter], () => {
  currentPage.value = 1
})

watch(itemsPerPage, () => {
  currentPage.value = 1
})

watch(() => firstBusiness.value.name, (newName) => {
  if (newName) {
    fetchQuestionsFromGBP()
  }
}, { immediate: false })

onMounted(() => {
  businessStore.loadFromCache()
  if (firstBusiness.value.name) {
    fetchQuestionsFromGBP()
  }
})

// Methods
function openGenerateQAsModal() {
  showGenerateQAsModal.value = true
}

function closeGenerateQAsModal() {
  showGenerateQAsModal.value = false
}

function openAutomateModal() {
  showAutomateModal.value = true
}

function closeAutomateModal() {
  showAutomateModal.value = false
}

function handleGenerateQAs(data) {
  console.log('Generating Q&As:', data)

  if (data.success) {
    fetchQuestionsFromGBP()
    console.log('Q&As created successfully!')
  }

  closeGenerateQAsModal()
}

function handleAutomateUpdate(settings) {
  console.log('Automate settings updated:', settings)
  closeAutomateModal()
}

function handleWriteAnswer(qaId) {
  console.log('Write answer for Q&A:', qaId)
  startWriteAnswer(qaId)
}

function handleAIGenerate(qaId) {
  console.log('AI generate answer for Q&A:', qaId)
  const qa = QAInfo.qa.find(q => q.id === qaId)
  if (qa) {
    console.log('AI generating answer for:', qa.question)
    // Simulate AI generation with a placeholder
    editingAnswerText.value = 'AI-generated answer will appear here...'
    editingAnswer.value = qaId
  }
}
</script>

<style scoped>
/* Custom scrollbar for tables */
::-webkit-scrollbar {
  width: 8px;
  height: 8px;
}

::-webkit-scrollbar-track {
  background: #1a1d23;
}

::-webkit-scrollbar-thumb {
  background: #374151;
  border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
  background: #4b5563;
}

/* Ensure proper table layout */
table {
  table-layout: fixed;
  width: 100%;
  min-width: 1200px;
}

textarea {
  resize: none;
  min-height: 80px;
}

/* Shimmer Animation */
@keyframes pulse {

  0%,
  100% {
    opacity: 1;
  }

  50% {
    opacity: .5;
  }
}

.animate-pulse {
  animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

/* Spin Animation for Refresh Button */
@keyframes spin {
  from {
    transform: rotate(0deg);
  }

  to {
    transform: rotate(360deg);
  }
}

.animate-spin {
  animation: spin 1s linear infinite;
}
</style>
