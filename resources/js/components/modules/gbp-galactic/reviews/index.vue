<!-- ReviewsManagement.vue -->
<template>
  <OverlappingContentWrapper header-bg="bg-[#0B0B1F]" content-bg="bg-[#0B0B1F]" padding-bottom="pb-40">
    <template #header>
      <!-- Top Section: Map + Business Info + Stats -->
      <div class="flex items-start justify-between w-full">
        <LocationOverviewWrapper :address="formatBusinessAddress(firstBusiness)"
          :title="firstBusiness.title || reviews.stats.businessName" class="text-white" :is-verified="false" />

        <!-- Action Buttons Row -->
          <!-- <AutomationToggle v-model:is-on="reviews.settings.autoPost" v-model:setting-on="showAutoRespondModal"
            title="Auto Respond" class="px-4 py-3" /> -->
          <button @click="openQRCodeModal"
            class=" bg-blue-500 hover:bg-blue-600 text-white w-[300px] font-bold px-4 py-3 rounded-md gap-2 ">
            Generate Review QR Code
          </button>
      </div>

      <div class="flex flex-col xl:flex-row items-start xl:items-center gap-2 w-fit">
        <!-- Stats row -->
        <div class="flex items-center gap-2 mt-2">
          <!-- Card: Total Reviews -->
          <div
            class="rounded-[20px] bg-[#131327] px-[24px] py-4 w-[240px] h-[160px] flex flex-col justify-between shadow-sm">
            <div class="text-[#B0B0B0] font-400 text-[16px]">Total Reviews</div>
            <div class="text-white text-[34px] font-bold leading-none">
              {{ reviews.stats.totalReviews }}
            </div>
          </div>

          <!-- Card: Total Rating -->
          <div
            class="rounded-[20px] bg-[#131327] px-[24px] py-4 h-[160px] w-[240px] flex flex-col justify-between shadow-sm">
            <div class="text-[#B0B0B0] font-400 text-[16px]">Average Rating</div>
            <div class="text-white text-[34px] font-bold leading-none">
              {{ (Number(reviews.stats.averageRating) || 0).toFixed(1) }}
            </div>
            <div class="mt-2">
              <StarRatingDisplay :rating="Number(reviews.stats.averageRating) || 0" :starSize="20" />
            </div>
          </div>

        </div>

        <!-- Card: Reviews Count by Star Rating -->
        <div class="rounded-[20px] bg-[#131327] px-[24px] py-4 h-[160px] w-[530px] flex flex-col">
          <div class="text-[#B0B0B0] font-400 text-[16px]">Reviews Count by Star Rating</div>

          <!-- even spacing & centered items -->
          <div class="grid grid-cols-5 gap-16 mt-4">
            <div class="flex flex-col items-center gap-2">
              <div class="text-white text-[34px] font-semibold leading-none">
                {{ reviews.stats.starCounts[1] || 0 }}
              </div>
              <div class="text-[#b0b0b0] text-sm mt-2">1 Star</div>
            </div>

            <div class="flex flex-col items-center gap-2">
              <div class="text-white text-[34px] font-semibold leading-none">
                {{ reviews.stats.starCounts[2] || 0 }}
              </div>
              <div class="text-[#b0b0b0] text-sm mt-2">2 Star</div>
            </div>

            <div class="flex flex-col items-center gap-2">
              <div class="text-white text-[34px] font-semibold leading-none">
                {{ reviews.stats.starCounts[3] || 0 }}
              </div>
              <div class="text-[#b0b0b0] text-sm mt-2">3 Star</div>
            </div>

            <div class="flex flex-col items-center gap-2">
              <div class="text-white text-[34px] font-semibold leading-none">
                {{ reviews.stats.starCounts[4] || 0 }}
              </div>
              <div class="text-[#b0b0b0] text-sm mt-2">4 Star</div>
            </div>

            <div class="flex flex-col items-center gap-2">
              <div class="text-white text-[34px] font-semibold leading-none">
                {{ reviews.stats.starCounts[5] || 0 }}
              </div>
              <div class="text-[#b0b0b0] text-sm mt-2">5 Star</div>
            </div>
          </div>
        </div>
      </div>


    </template>

    <template #content>
      <!-- Controls / Filters Bar -->
      <div
        class="flex flex-wrap px-4 py-3 gap-3 items-center justify-between rounded-tr-[24px] rounded-tl-[24px] bg-[#131327] shadow-sm">
        <!-- Left side: search + filters -->
        <div class="flex flex-wrap items-center gap-3 mt-2">
          <h2 class="text-white text-[18px] font-[600]">Total Reviews</h2>
        </div>
        <!-- Right side: info + actions -->
        <div class="flex items-center gap-2 text-sm">


          <!-- Search -->
          <div class="relative">
            <input v-model="searchTerm" type="text" placeholder="Search reviews..."
              class="pl-10 pr-4 py-2  bg-[#131327] border-1 border-[#252539] rounded-[10px] text-[#707083] text-[15px] outline-none w-[170px] xl:min-w-[200px] placeholder:text-[15px] placeholder:text-[#707083]" />
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none"
              stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
          </div>

          <!-- Status Filter -->
          <!-- <select v-model="statusFilter"
            class="px-4 py-2 rounded-md border border-gray-300 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Status</option>
            <option value="Write">Write</option>
            <option value="published">Published</option>
          </select> -->

          <!-- Rating Filter -->
          <select v-model="ratingFilter" class="px-8 py-2.5 bg-[#1C1C30] border-none rounded-[10px]
                     text-white text-[15px] outline-none w-fit
                     appearance-none">
            <option value="">Rating</option>
            <option v-for="n in [5, 4, 3, 2, 1]" :key="n" :value="String(n)">{{ n }} Stars</option>
          </select>

          <!-- Date Filter -->
          <select v-model="dateFilter" class="px-3 py-2.5 bg-[#1C1C30] border-none rounded-[10px]
                     text-white text-[15px] outline-none w-fit
                     appearance-none">
            <option value="">Date</option>
            <option value="today">Today</option>
            <option value="week">This Week</option>
            <option value="month">This Month</option>
            <option value="year">This Year</option>
          </select>

          <!-- <span class="text-white">Last refreshed: {{ lastRefreshedText }}</span> -->
          <button @click="fetchGbpReviews" :disabled="isFetching"
            class="text-white bg-[#1C1C30] px-4 py-2.5 font-medium flex items-center rounded-[10px] gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            {{ isFetching ? 'Refreshing...' : 'Refresh' }}
          </button>
          <!-- <button @click="exportCsv" class="text-white hover:text-white font-medium flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 10v6m0-10h.01M12 4h.01M8 16h8m-4-4v-4m-4 8v4m0 0h8m-8 0H4m8 0v-4m4 4h4" />
            </svg>
            Export
          </button> -->


        </div>
      </div>

      <!-- Table Container -->
      <div class="bg-[#18182C] shadow-sm overflow-hidden rounded-bl-lg rounded-br-lg">
        <!-- Show shimmer while loading (both initial load and refresh) -->
        <div v-if="isFetching" class="p-4">
          <!-- Header shimmer -->
          <div class="flex gap-4 pb-4 border-b">
            <div class="w-48 h-4 bg-gray-200 animate-pulse rounded"></div>
            <div class="w-32 h-4 bg-gray-200 animate-pulse rounded"></div>
            <div class="w-24 h-4 bg-gray-200 animate-pulse rounded"></div>
            <div class="w-24 h-4 bg-gray-200 animate-pulse rounded"></div>
            <div class="flex-1 h-4 bg-gray-200 animate-pulse rounded"></div>
            <div class="flex-1 h-4 bg-gray-200 animate-pulse rounded"></div>
            <div class="w-24 h-4 bg-gray-200 animate-pulse rounded"></div>
          </div>
          <!-- Row shimmers -->
          <div v-for="i in 5" :key="i" class="flex gap-4 py-4 border-b">
            <div class="w-48">
              <div class="h-4 bg-gray-200 animate-pulse rounded mb-2"></div>
              <div class="h-3 bg-gray-100 animate-pulse rounded"></div>
            </div>
            <div class="w-32 h-4 bg-gray-200 animate-pulse rounded"></div>
            <div class="w-24 h-4 bg-gray-200 animate-pulse rounded"></div>
            <div class="w-24 h-4 bg-gray-200 animate-pulse rounded"></div>
            <div class="flex-1 h-12 bg-gray-200 animate-pulse rounded"></div>
            <div class="flex-1 h-8 bg-gray-100 animate-pulse rounded"></div>
            <div class="w-24 h-4 bg-gray-200 animate-pulse rounded"></div>
          </div>
        </div>

        <!-- Actual Table -->
        <div v-else class="overflow-x-auto">
          <table class="w-full">
            <thead>
              <tr class="bg-[#18182C">
                <th
                  class="left-0 z-10 px-6 py-4 text-left text-[14px] font-[500] text-[#b0b0b0] uppercase tracking-wider whitespace-nowrap">
                  Business
                </th>
                <th
                  class="px-6 py-4 text-left text-[14px] font-[500] text-[#b0b0b0] uppercase tracking-wider whitespace-nowrap">
                  Customer Name
                </th>
                <th
                  class="px-6 py-4 text-left text-[14px] font-[500] text-[#b0b0b0] uppercase tracking-wider whitespace-nowrap">
                  Rating
                </th>
                <th
                  class="px-6 py-4 text-left text-[14px] font-[500] text-[#b0b0b0] uppercase tracking-wider whitespace-nowrap">
                  Date
                </th>
                <th
                  class="px-6 py-4 text-left text-[14px] font-[500] text-[#b0b0b0] uppercase tracking-wider whitespace-nowrap min-w-[300px]">
                  Review
                </th>
                <th
                  class="px-6 py-4 text-left text-[14px] font-[500] text-[#b0b0b0] uppercase tracking-wider whitespace-nowrap min-w-[350px]">
                  Reply
                </th>
                <!-- <th
                  class="px-6 py-4 text-left text-xs font-bold text-white uppercase tracking-wider whitespace-nowrap">
                  Status
                </th>
                <th class="px-6 py-4 w-20"></th> -->
              </tr>
            </thead>
            <tbody class="bg-[#151529]">
              <tr v-if="pagedRows.length === 0">
                <td colspan="8" class="px-6 py-16 text-center text-white">
                  <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2a10 10 0 100 20 10 10 0 000-20zm1 14h-2v-2h2v2zm0-4h-2V7h2v5z" />
                  </svg>
                  <p class="text-lg">No reviews found</p>
                </td>
              </tr>
              <tr v-for="row in pagedRows" :key="row.id">
                <!-- Business Column (Sticky) -->
                <td class="left-0 z-10 bg-[#151529] px-6 py-4 whitespace-nowrap align-top">
                  <div class="text-sm font-medium text-white">{{ row.business }}</div>
                  <div class="text-xs text-[#B0B0B0] mt-1">{{ row.businessAddress }}</div>
                </td>

                <!-- Customer Name -->
                <td class="px-6 py-4 whitespace-nowrap align-top">
                  <div class="text-sm text-white">{{ row.customerName }}</div>
                </td>

                <!-- Rating -->
                <td class="px-6 py-4 whitespace-nowrap align-top">
                  <StarRatingDisplay :rating="Number(row.rating) || 0" :starSize="16" />
                </td>

                <!-- Date -->
                <td class="px-6 py-4 whitespace-nowrap text-sm text-white align-top">
                  {{ row.date }}
                </td>

                <!-- Review -->
                <td class="px-6 py-4 align-top">
                  <div class="text-sm text-white max-w-3xl break-words">
                    {{ expanded.reviews[row.id] ? row.review : truncateWords(row.review) }}
                    <button v-if="needsMore(row.review)" @click="expanded.reviews[row.id] = !expanded.reviews[row.id]"
                      class="ml-2 text-blue-400 hover:underline">
                      {{ expanded.reviews[row.id] ? 'Show less' : 'Learn more' }}
                    </button>
                  </div>
                </td>

                <!-- Reply Column with Edit Functionality -->
                <td class="px-6 py-6 align-top">
                  <!-- Editing Mode -->
                  <div v-if="editingReply === row.id">
                    <div class="text-xs font-medium text-white mb-2 uppercase tracking-wider">
                      {{ aiInstructionFor === row.id ? 'INSTRUCTIONS (optional)' : 'REPLY' }}
                    </div>

                    <textarea v-if="aiInstructionFor !== row.id" v-model="editingReplyText"
                      class="bg-[#18182C] text-white border border-gray-300 w-[400px] rounded-md px-3 text-xs py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                      rows="4" placeholder="Write your reply here..."></textarea>

                    <textarea v-else v-model="aiInstructionText"
                      class="bg-[#18182C] text-white border w-[400px] border-gray-300 rounded-md px-3 text-xs py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                      rows="4" placeholder="(Optional) Add guidance for AI (tone, key points, etc.)"></textarea>

                    <div class="flex gap-2 mt-3">
                      <button @click="saveReply(row.id)"
                        :disabled="!editingReplyText.trim() || savingReply === row.id || aiGenerating === row.id"
                        class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm font-medium disabled:opacity-50 disabled:cursor-not-allowed">
                        {{ savingReply === row.id ? 'Saving...' : 'Save' }}
                      </button>

                      <button @click="onGenerateAI(row.id)" :disabled="aiGenerating === row.id"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm font-medium disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-2">
                        <svg v-if="aiGenerating === row.id" class="w-4 h-4 animate-spin" fill="none"
                          viewBox="0 0 24 24">
                          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                          <path class="opacity-75" fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                        </svg>
                        <span>
                          {{ aiGenerating === row.id ? 'Generating...' : (aiInstructionFor === row.id ? 'Generate' :
                            'Generate with AI') }}
                        </span>
                      </button>

                      <button @click="cancelEditReply"
                        class="bg-gray-600 hover:bg-gray-700 text-white px-2 py-1 rounded">
                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24">
                          <path stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            d="M6 18L18 6M6 6l12 12" />
                        </svg>
                      </button>
                    </div>
                  </div>

                  <!-- Display Mode with Reply -->
                  <div v-else-if="row.reply" class="flex items-start gap-2">
                    <div class="flex-1">
                      <div class="text-white text-sm break-words max-w-3xl">
                        {{ expanded.replies[row.id] ? row.reply : truncateWords(row.reply) }}
                        <button v-if="needsMore(row.reply)"
                          @click="expanded.replies[row.id] = !expanded.replies[row.id]"
                          class="ml-2 text-blue-400 hover:underline">
                          {{ expanded.replies[row.id] ? 'Show less' : 'Learn more' }}
                        </button>
                      </div>
                    </div>
                    <div class="flex gap-1 mt-1">
                      <button @click="editReply(row.id, row.reply)" class="text-gray-400 hover:text-white">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                          <path stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                        </svg>
                      </button>
                    </div>
                  </div>

                  <!-- Display Mode without Reply (only if review text exists) -->
                  <div v-else-if="row.review && row.review.trim().length" class="flex gap-2">
                    <button @click="startWriteReply(row.id)"
                      class="bg-gray-600 hover:bg-gray-500 text-white px-3 py-1 rounded text-sm font-medium flex items-center gap-1">
                      <svg width="14" height="14" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                          d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                      </svg>
                      Write your reply
                    </button>
                    <!-- <button @click="openInstructionMode(row.id)"
                      class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm font-medium flex items-center gap-1">
                      <svg width="14" height="14" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                          d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.091 3.09Z" />
                      </svg>
                      AI Generate
                    </button> -->
                  </div>


                </td>

                <!-- Status -->
                <!-- <td class="px-6 py-4 whitespace-nowrap">
                  <span class="text-sm text-white">{{ row.reply ? 'Published' : 'Write' }}</span>
                </td> -->

                <!-- Actions -->
                <!-- <td class="px-6 py-4 whitespace-nowrap text-right">
                  <button class="text-blue-600 hover:text-blue-800 mr-3" title="View">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                  </button>
                  <button class="text-gray-400 hover:text-white" title="Delete">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                  </button>
                </td> -->
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Pagination -->
      <div v-if="filteredRows.length > 0 && !isFetching" class="flex justify-between items-center my-6 px-4">
        <div class="text-sm text-white">
          Showing {{ (pageSize * (currentPage - 1) + 1) }} to {{ Math.min(pageSize * currentPage, filteredRows.length)
          }} of {{ filteredRows.length }} results
        </div>

        <div class="flex items-center gap-2">
          <button :disabled="currentPage === 1" @click="setPage(currentPage - 1)"
            class="px-3 py-2 rounded-md bg-white border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
            Previous
          </button>

          <div class="flex gap-1">
            <button v-for="page in pages" :key="page" @click="setPage(page)" :class="[
              'px-3 py-2 rounded-md text-sm font-medium',
              page === currentPage
                ? 'bg-blue-600 text-white'
                : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50'
            ]">
              {{ page }}
            </button>
          </div>

          <button :disabled="currentPage === totalPages" @click="setPage(currentPage + 1)"
            class="px-3 py-2 rounded-md bg-white border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
            Next
          </button>
        </div>
      </div>

      <div v-if="fetchError" class="mt-4 p-4 bg-red-50 border border-red-200 rounded-lg text-red-700">
        Failed to load reviews: {{ fetchError }}
      </div>
    </template>
  </OverlappingContentWrapper>

  <!-- Auto Respond Modal -->
  <AutoRespondModal v-model="showAutoRespondModal" :initial="reviews.settings" @update="handleAutoRespondUpdate" />
  <!-- QR Code Modal -->
  <QRCodeModal v-if="showQRCodeModal" @close="closeQRCodeModal" :review-link="reviewLink"
    :business-name="qrBusinessName" />
</template>

<script setup>
import { ref, reactive, watch, onMounted, computed } from 'vue'
import AutoRespondModal from './AutoRespondModal.vue'
import QRCodeModal from './QrCodeModal.vue'
import OverlappingContentWrapper from '../../../common/OverlappingContentWrapper.vue'
import LocationOverviewWrapper from '../../../common/LocationOverviewWrapper.vue'
import StarRatingDisplay from '../../../svg/StarRatingDisplay.vue'
import AutomationToggle from '../../../common/AutomationToggle.vue'
import { useBusinessStore } from '../../../../store/useBusinessStore'
import { useAuthStore } from '@/store/auth';


const businessStore = useBusinessStore()
const authStore = useAuthStore();

const firstBusiness = computed(() => {
  if (businessStore.businesses.length > 0) return businessStore.businesses[0]
  return {}
})

const reviewLink = computed(() =>
  firstBusiness.value?.metadata?.newReviewUri || ''
)

const qrBusinessName = computed(() =>
  firstBusiness.value?.title ||
  authStore.user?.business_name ||
  'Your Business'
)


const expanded = reactive({
  reviews: {},
  replies: {}
})

const WORD_LIMIT = 50

function truncateWords(text, limit = WORD_LIMIT) {
  if (!text) return ''
  const words = text.trim().split(/\s+/)
  if (words.length <= limit) return text
  return words.slice(0, limit).join(' ') + '…'
}

function needsMore(text, limit = WORD_LIMIT) {
  if (!text) return false
  return text.trim().split(/\s+/).length > limit
}


/** ---- Local UI state ---- */
const showAutoRespondModal = ref(false)
const showQRCodeModal = ref(false)
const fetchError = ref(null)
const isFetching = ref(false)
const lastRefreshedAt = ref(null)
const regeneratingReply = ref(null)

const aiInstructionFor = ref(null)
const aiInstructionText = ref('')
const aiGenerating = ref(null)



/** ---- Reply editing states ---- */
const editingReply = ref(null)
const editingReplyText = ref('')
const savingReply = ref(null)

/** ---- Filters ---- */
const searchTerm = ref('')
const ratingFilter = ref('')
const statusFilter = ref('')
const dateFilter = ref('')

/** ---- Pagination ---- */
const currentPage = ref(1)
const pageSize = ref(10)

/** ---- API Configuration ---- */
const GBP_API_BASE_URL = 'https://mybusiness.googleapis.com/v4'


function openInstructionMode(reviewId) {
  if (editingReply.value !== reviewId) {
    const r = reviews.reviewsTable.find(x => x.id === reviewId)
    editingReply.value = reviewId
    editingReplyText.value = r?.reply || ''
  }
  aiInstructionFor.value = reviewId
  aiInstructionText.value = ''
}

function onGenerateAI(reviewId) {
  if (aiInstructionFor.value === reviewId) {
    submitAIInstruction(reviewId)
  } else {
    openInstructionMode(reviewId)
  }
}

async function submitAIInstruction(reviewId) {
  const review = reviews.reviewsTable.find(r => r.id === reviewId)
  if (!review) return
  const instructions = (aiInstructionText.value || '').trim()

  try {
    aiGenerating.value = reviewId
    const res = await fetch('/api/gmb/generate-content', {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${localStorage.getItem('token')}`,
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      },
      body: JSON.stringify({
        type: 'review_reply',
        profile_id: authStore.user?.profile_id,
        rating: review.rating,
        review_text: review.review,
        review_instructions: instructions,
      })
    })

    if (!res.ok) {
      console.error('Generate reply failed:', res.status, await res.text().catch(() => ''))
      return
    }

    const data = await res.json()
    editingReplyText.value = data?.content || data?.reply || ''
    aiInstructionFor.value = null
    aiInstructionText.value = ''
  } catch (e) {
    console.error('Error generating reply:', e)
  } finally {
    aiGenerating.value = null
  }
}



/** ---- Data container ---- */
const reviews = reactive({
  stats: {
    businessName: authStore.user.business_name,
    address: '',
    verified: false,
    totalReviews: 0,
    averageRating: 0,
    starCounts: { 5: 0, 4: 0, 3: 0, 2: 0, 1: 0 },
    autoRespond: false,
    autoRespondSettings: {},
  },
  settings: {
    autoPost: false,
    business: '',
    enableOlderReviews: false,
    olderReviewsOpt: '',
    toneOfVoice: 'Professional',
    length: 'Medium',
    language: 'English',
    excludeTerms: '',
    companyInfo:
      "",
    starActions: [
      { stars: 5, action: 'Do nothing', template: '' },
      { stars: 4, action: 'Do nothing', template: '' },
      { stars: 3, action: 'Do nothing', template: '' },
      { stars: 2, action: 'Do nothing', template: '' },
      { stars: 1, action: 'Do nothing', template: '' },
    ],
  },
  reviewsTable: [],
})

onMounted(() => {
  businessStore.loadFromCache()
})

/** ---- Helpers ---- */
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

function closeAutoRespondModal() { showAutoRespondModal.value = false }
function openQRCodeModal() { showQRCodeModal.value = true }
function closeQRCodeModal() { showQRCodeModal.value = false }
function handleAutoRespondUpdate(settings) {
  console.log('Auto respond settings updated:', settings)
  closeAutoRespondModal()
}

function startWriteReply(reviewId) {
  editingReply.value = reviewId;
  editingReplyText.value = '';
  aiInstructionFor.value = null;
  aiInstructionText.value = '';
}

function editReply(reviewId, currentReply) {
  editingReply.value = reviewId;
  editingReplyText.value = currentReply ?? '';
  aiInstructionFor.value = null;
  aiInstructionText.value = '';
}

function cancelEditReply() {
  editingReply.value = null;
  editingReplyText.value = '';
  aiInstructionFor.value = null;
  aiInstructionText.value = '';
}

async function submitReplyToGBP(reviewName, replyText) {
  if (!reviewName || !replyText) {
    throw new Error('Review name and reply text are required')
  }

  const parts = reviewName.split('/')
  if (parts.length < 6) {
    throw new Error('Invalid review name format')
  }

  const accountId = `${parts[0]}/${parts[1]}`
  const locationId = `${parts[2]}/${parts[3]}`
  const reviewId = parts[5]

  try {
    const url = `${GBP_API_BASE_URL}/${accountId}/${locationId}/reviews/${reviewId}/reply`
    const token = localStorage.getItem('gbp_access_token')

    const response = await fetch(url, {
      method: 'PUT',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        comment: replyText
      })
    })

    if (!response.ok) {
      const errorText = await response.text()
      throw new Error(`Failed to submit reply: ${response.status} ${errorText}`)
    }

    const data = await response.json()
    return data
  } catch (err) {
    console.error('Error submitting reply:', err)
    throw err
  }
}

async function saveReply(reviewId) {
  const review = reviews.reviewsTable.find(r => r.id === reviewId)
  if (!review || !editingReplyText.value.trim()) {
    return
  }

  // Set loading state
  savingReply.value = reviewId

  try {
    // Call the API to submit the reply
    await submitReplyToGBP(review.reviewName, editingReplyText.value)

    // Update local state on success
    review.reply = editingReplyText.value
    review.status = 'Published'

    // Clear editing state
    cancelEditReply()

    console.log('Reply submitted successfully')

  } catch (err) {
    console.error('Failed to save reply:', err)
    alert(`Failed to save reply: ${err.message}`)
  } finally {
    // Clear loading state
    savingReply.value = null
  }
}

/** ---- API integration ---- */
const STAR_ENUM_TO_NUM = { ONE: 1, TWO: 2, THREE: 3, FOUR: 4, FIVE: 5 }
function hashColorFromName(name = '') {
  const palette = ['#2864d6', '#10b981', '#ef4444', '#f59e0b', '#8b5cf6', '#06b6d4']
  let h = 0
  for (let i = 0; i < name.length; i++) h = (h * 31 + name.charCodeAt(i)) >>> 0
  return palette[h % palette.length]
}

function mapApiToUi(resp) {
  const fb = firstBusiness.value || {}
  const bizName = fb.title || reviews.stats.businessName || '---'
  const bizAddr = formatBusinessAddress(fb)

  const items = (resp.reviews || []).map((r, idx) => {
    const displayName = r?.reviewer?.displayName || 'Anonymous'
    const ratingNum = STAR_ENUM_TO_NUM[r?.starRating] || 0
    return {
      id: r.reviewId || idx + 1,
      reviewName: r.name, // Store the full review name for API calls
      business: bizName,
      businessAddress: bizAddr,
      customerName: displayName,
      customerInitial: displayName?.charAt(0)?.toUpperCase() || 'A',
      customerColor: hashColorFromName(displayName),
      rating: Number(ratingNum.toFixed(1)),
      date: r?.createTime ? new Date(r.createTime).toLocaleDateString() : '',
      review: r?.comment || '',
      reply: r?.reviewReply?.comment || null,
      status: r?.reviewReply ? 'Published' : 'Write',
    }
  })

  const starCounts = { 5: 0, 4: 0, 3: 0, 2: 0, 1: 0 }
  for (const r of resp.reviews || []) {
    const n = STAR_ENUM_TO_NUM[r?.starRating] || 0
    if (n >= 1 && n <= 5) starCounts[n]++
  }

  const avg = typeof resp.averageRating === 'number'
    ? resp.averageRating
    : (items.length ? items.reduce((s, it) => s + (Number(it.rating) || 0), 0) / items.length : 0)

  return {
    items,
    starCounts,
    total: typeof resp.totalReviewCount === 'number' ? resp.totalReviewCount : items.length,
    average: avg,
  }
}

async function fetchGbpReviews() {
  fetchError.value = null
  isFetching.value = true
  try {
    const fb = firstBusiness.value || {}
    const accountId = fb._gbpAccountId
    const locationName = fb.name
    if (!accountId || !locationName) throw new Error('Missing accountId or locationId from store')

    // const token = localStorage.getItem('token')
    // const token = import.meta.env.VITE_APP_GBP_ACCESS_TOKEN
    const token = localStorage.getItem('gbp_access_token')


    if (!token) throw new Error('Missing auth token!')

    const url = new URL(`https://mybusiness.googleapis.com/v4/${accountId}/${locationName}/reviews`)
    const res = await fetch(url.toString(), {
      headers: { Authorization: `Bearer ${token}` },
    })
    if (!res.ok) {
      const text = await res.text()
      throw new Error(text || `HTTP ${res.status}`)
    }

    const data = await res.json()
    const mapped = mapApiToUi(data)

    reviews.reviewsTable = mapped.items
    reviews.stats.totalReviews = mapped.total
    reviews.stats.averageRating = mapped.average
    reviews.stats.starCounts = mapped.starCounts
    reviews.stats.businessName = firstBusiness.value?.title || reviews.stats.businessName
    lastRefreshedAt.value = new Date()
    currentPage.value = 1
  } catch (err) {
    console.error('fetchGbpReviews error:', err)
    // fetchError.value = err?.message || String(err)
  } finally {
    isFetching.value = false
  }
}

/** ---- Filtering ---- */
function parseDateString(val) {
  if (!val) return null
  const d = new Date(val)
  return isNaN(d.getTime()) ? null : d
}

function isDateInRange(dateStr, filter) {
  if (!filter) return true
  const now = new Date()
  const target = parseDateString(dateStr)
  if (!target) return false

  if (filter === 'today') {
    return target.toDateString() === now.toDateString()
  }
  if (filter === 'week') {
    const weekAgo = new Date(now.getTime() - 7 * 24 * 60 * 60 * 1000)
    return target >= weekAgo
  }
  if (filter === 'month') {
    return target.getMonth() === now.getMonth() && target.getFullYear() === now.getFullYear()
  }
  if (filter === 'year') {
    return target.getFullYear() === now.getFullYear()
  }
  return true
}

const filteredRows = computed(() => {
  let rows = reviews.reviewsTable

  // Rating filter
  if (ratingFilter.value) {
    rows = rows.filter(r => String(Math.round(Number(r.rating))) === ratingFilter.value)
  }

  // Status filter
  if (statusFilter.value) {
    rows = rows.filter(r => r.status === statusFilter.value)
  }

  // Date filter
  if (dateFilter.value) {
    rows = rows.filter(r => isDateInRange(r.date, dateFilter.value))
  }

  // Search filter
  const search = searchTerm.value?.trim().toLowerCase()
  if (search && search.length >= 1) {
    rows = rows.filter(r =>
      (r.customerName || '').toLowerCase().includes(search) ||
      (r.review || '').toLowerCase().includes(search)
    )
  }

  return rows
})

/** ---- Pagination ---- */
const totalPages = computed(() => Math.max(1, Math.ceil(filteredRows.value.length / pageSize.value)))
const pages = computed(() => {
  const total = totalPages.value
  const current = currentPage.value
  const delta = 2
  const range = []

  for (let i = Math.max(1, current - delta); i <= Math.min(total, current + delta); i++) {
    range.push(i)
  }

  if (current - delta > 2) {
    range.unshift('...')
    range.unshift(1)
  }
  if (current + delta < total - 1) {
    range.push('...')
    range.push(total)
  }

  return range.filter(p => p === '...' || typeof p === 'number')
})

const pagedRows = computed(() => {
  const start = (currentPage.value - 1) * pageSize.value
  return filteredRows.value.slice(start, start + pageSize.value)
})

function setPage(p) {
  if (p < 1 || p > totalPages.value || p === currentPage.value || p === '...') return
  currentPage.value = p
}

/** ---- Export CSV ---- */
function exportCsv() {
  const rows = filteredRows.value
  const headers = ['business', 'customerName', 'rating', 'date', 'review', 'reply', 'status']
  const lines = [
    headers.join(','),
    ...rows.map(r => headers.map(h => {
      const v = r[h] ?? ''
      const needsQuote = /[",\n]/.test(String(v))
      const val = String(v).replace(/"/g, '""')
      return needsQuote ? `"${val}"` : val
    }).join(','))
  ]
  const blob = new Blob([lines.join('\n')], { type: 'text/csv;charset=utf-8;' })
  const url = URL.createObjectURL(blob)
  const a = document.createElement('a')
  a.href = url
  a.download = 'reviews.csv'
  a.click()
  URL.revokeObjectURL(url)
}

/** ---- Last refreshed text ---- */
const lastRefreshedText = computed(() => {
  if (!lastRefreshedAt.value) return 'Never'
  const ms = Date.now() - lastRefreshedAt.value.getTime()
  const mins = Math.floor(ms / 60000)
  if (mins < 1) return 'Just now'
  if (mins === 1) return '1 minute ago'
  if (mins < 60) return `${mins} minutes ago`
  const hours = Math.floor(mins / 60)
  if (hours === 1) return '1 hour ago'
  if (hours < 24) return `${hours} hours ago`
  const days = Math.floor(hours / 24)
  if (days === 1) return '1 day ago'
  return `${days} days ago`
})

/** Trigger fetch when first business is available */
watch(firstBusiness, (biz) => {
  if (biz && biz._gbpAccountId && biz.name) fetchGbpReviews()
})
</script>

<style scoped>
/* Sticky column styling */
.sticky {
  position: sticky;
  box-shadow: 2px 0 5px -2px rgba(0, 0, 0, 0.1);
}

/* Ensure proper scrolling */
.overflow-x-auto {
  overflow-x: auto;
  overflow-y: visible;
}

/* Custom scrollbar */
.overflow-x-auto::-webkit-scrollbar {
  height: 8px;
}

.overflow-x-auto::-webkit-scrollbar-track {
  background: #f3f4f6;
  border-radius: 4px;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
  background: #9ca3af;
  border-radius: 4px;
}


/* Shimmer animation */
@keyframes shimmer {
  0% {
    background-position: -1000px 0;
  }

  100% {
    background-position: 1000px 0;
  }
}

.animate-pulse {
  animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

@keyframes pulse {

  0%,
  100% {
    opacity: 1;
  }

  50% {
    opacity: .5;
  }
}

/* Textarea styling */
textarea {
  resize: none;
  min-height: 80px;
}
</style>