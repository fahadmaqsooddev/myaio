<!-- CitationsIndex.vue -->
<template>
  <div class="min-h-screen bg-[#0B0B1F] text-white">
    <!-- Top bar -->
    <div class="max-w-full px-6 pb-4">
      <div class="flex items-center justify-between md:flex-col md:items-stretch md:gap-3 lg:flex-row">
        <div>
          <div class="flex items-start gap-3">
            <h1 class="text-xl sm:text-[26px] font-semibold tracking-tight">Local Citations</h1>
            <span
              class="text-[12px] italic px-3 py-2 rounded-[10px] bg-white/10 text-gray-200 whitespace-nowrap">Powered by
              MyAIO</span>
          </div>
          <p class="text-[#B0B0B0] text-[16px] mt-1">
            AI-driven citation intelligence for local dominance.
          </p>
        </div>

        <button :disabled="hasPending || isFetching" :aria-disabled="hasPending || isFetching"
          @click="!(hasPending || isFetching) && handleCreateClick()" :class="[
            'inline-flex items-center gap-2 rounded-lg bg-[#2B82F7] px-4 py-3 text-[15px] font-medium w-fit h-fit transition-colors',
            (hasPending || isFetching) ? 'opacity-50 cursor-not-allowed pointer-events-none' : 'hover:bg-[#266dcf]'
          ]">
          <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
            <path d="M11 11V5a1 1 0 1 1 2 0v6h6a1 1 0 1 1 0 2h-6v6a1 1 0 1 1-2 0v-6H5a1 1 0 1 1 0-2h6z" />
          </svg>
          Create Citations
        </button>

      </div>
    </div>

    <!-- Pending citation progress bar (only if any status is pending) -->
    <div v-if="showLoader" class="px-6 mb-4">
      <CitationLoader :progress="loaderProgress" message="Your Citations will be live in 7–10 days." />
    </div>

    <!-- Content card -->
    <div class="mx-auto max-w-full px-4 sm:px-6 pb-10">
      <div class="rounded-[20px] bg-[#131327]">
        <!-- Search -->
        <div class="p-4 sm:p-5">
          <div class="relative max-w-sm">
            <input v-model="q" type="text" placeholder="Search citations"
              class="w-full rounded-xl bg-[#14142A] placeholder:text-[#707083] text-white pl-12 pr-4 py-2.5 outline-none border-1 border-[#252539] text-[15px]" />
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-5 w-5 text-gray-400" viewBox="0 0 24 24"
              fill="currentColor">
              <path
                d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0016 9.5 6.5 6.5 0 109.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79L20 21.49 21.49 20 15.5 14zM5 9.5C5 7.01 7.01 5 9.5 5S14 7.01 14 9.5 11.99 14 9.5 14 5 11.99 5 9.5z" />
            </svg>
          </div>
        </div>

        <!-- SHIMMER while fetching (matches header + body layout) -->
        <div v-if="isFetching" class="px-4 sm:px-5 pb-6">
          <div class="overflow-x-auto">
            <div class="min-w-[860px]">
              <!-- Header skeleton -->
              <div class="rounded-t-xl bg-[#1A1A2E] overflow-hidden mb-6">
                <table class="w-full table-fixed">
                  <colgroup>
                    <col style="width:40%">
                    <col style="width:30%">
                    <col style="width:20%">
                    <col style="width:20%">
                  </colgroup>
                  <thead>
                    <tr>
                      <th class="px-6 py-3">
                        <div class="h-3 w-20 bg-white/10 rounded animate-pulse"></div>
                      </th>
                      <th class="px-6 py-3">
                        <div class="h-3 w-28 bg-white/10 rounded animate-pulse"></div>
                      </th>
                      <th class="px-6 py-3">
                        <div class="h-3 w-16 bg-white/10 rounded animate-pulse"></div>
                      </th>
                      <th class="px-6 py-3">
                        <div class="h-3 w-10 ml-auto bg-white/10 rounded animate-pulse"></div>
                      </th>
                    </tr>
                  </thead>
                </table>
              </div>

              <!-- Order card skeletons -->
              <div class="space-y-6">
                <div v-for="n in 3" :key="'sk-card-' + n"
                  class="rounded-xl bg-[#151529] border-2 border-[#252539] overflow-hidden">
                  <!-- dates bar -->
                  <div class="px-6 py-3 flex items-center justify-end gap-6 text-[12px]">
                    <div class="flex items-center gap-2">
                      <div class="h-3 w-20 bg-white/10 rounded animate-pulse"></div>
                      <div class="h-3 w-24 bg-white/10 rounded animate-pulse"></div>
                    </div>
                    <div class="flex items-center gap-2">
                      <div class="h-3 w-24 bg-white/10 rounded animate-pulse"></div>
                      <div class="h-3 w-24 bg-white/10 rounded animate-pulse"></div>
                    </div>
                  </div>

                  <!-- table body skeleton -->
                  <table class="w-full table-fixed">
                    <colgroup>
                      <col style="width:30%">
                      <col style="width:30%">
                      <col style="width:20%">
                      <col style="width:20%">
                    </colgroup>
                    <tbody>
                      <tr v-for="i in 3" :key="'sk-row-' + n + '-' + i" class="border-b border-white/5">
                        <!-- Live link -->
                        <td class="px-6 py-4 align-top">
                          <div class="h-4 w-[85%] bg-white/10 rounded animate-pulse"></div>
                          <div class="h-4 w-[55%] bg-white/10 rounded animate-pulse mt-2"></div>
                        </td>
                        <!-- Aggregator -->
                        <td class="px-6 py-4 align-top">
                          <div class="flex items-center gap-3">
                            <!-- optional avatar placeholder (kept off; uncomment if you show avatar) -->
                            <!-- <div class="h-8 w-8 rounded-lg bg-white/10 animate-pulse"></div> -->
                            <div class="h-4 w-32 bg-white/10 rounded animate-pulse"></div>
                          </div>
                        </td>
                        <!-- Status pill -->
                        <td class="px-6 py-4 align-top">
                          <div class="h-6 w-20 bg-white/10 rounded-full animate-pulse"></div>
                        </td>
                        <!-- actions (empty) -->
                        <td class="px-6 py-4 align-top">
                          <div class="h-4 w-8 ml-auto bg-transparent"></div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>

            </div>
          </div>
        </div>


        <!-- Empty state -->
        <div v-else-if="filteredOrders.length === 0" class="px-4 sm:px-5 pb-6">
          <div class="rounded-xl bg-[#151529] p-16">
            <div class="text-center text-sm text-[#8E8EA1B2]">
              <template v-if="hasPending">
                Your citations are being processed. They will appear here once completed (7–10 days).
              </template>
              <template v-else>
                No citations found. Create your first citation to get started.
              </template>
            </div>
          </div>
        </div>
        <!-- Orders List -->
        <div v-else class="px-4 sm:px-5 pb-6">
          <!-- NEW: Single horizontal scroll container for header + cards -->
          <div class="overflow-x-auto">
            <div class="min-w-[860px]"> <!-- tweak as needed; keeps columns readable on phones -->

              <!-- Single Header at Top -->
              <div class="rounded-t-xl bg-[#1A1A2E] overflow-hidden mb-6">
                <table class="w-full table-fixed">
                  <colgroup>
                    <col style="width:40%">
                    <col style="width:30%">
                    <col style="width:20%">
                    <col style="width:20%">
                  </colgroup>
                  <thead>
                    <tr>
                      <th class="text-left text-[11px] tracking-widest text-[#8E8EA1] uppercase px-6 py-3 font-medium">
                        LIVE LINK</th>
                      <th class="text-left text-[11px] tracking-widest text-[#8E8EA1] uppercase px-6 py-3 font-medium">
                        DATA AGGREGATOR</th>
                      <th class="text-left text-[11px] tracking-widest text-[#8E8EA1] uppercase px-6 py-3 font-medium">
                        STATUS</th>
                      <th class="text-right text-[11px] tracking-widest text-[#8E8EA1] uppercase px-6 py-3 font-medium">
                        <!-- blank actions col to match body -->
                      </th>
                    </tr>
                  </thead>
                </table>
              </div>

              <!-- Order Cards with Gaps -->
              <div class="space-y-6">
                <!-- Each Order Card -->
                <div v-for="order in filteredOrders" :key="order.rowKey"
                  class="rounded-xl bg-[#151529] border-2 border-[#252539] overflow-hidden transition-colors">

                  <!-- Dates Header Row for this Order -->
                  <div class="px-6 py-3 flex items-center justify-end gap-6 text-[12px]">
                    <div class="text-[#8E8EA1] whitespace-nowrap">
                      Created date: <span class="text-white">{{ formatDate(order.createdAt) }}</span>
                    </div>
                    <div class="text-[#8E8EA1] whitespace-nowrap">
                      Submitted date: <span class="text-white">{{ formatDate(order.createdAt) }}</span>
                    </div>
                  </div>

                  <div class="">
                    <table class="w-full table-fixed">
                      <!-- same colgroup as header so columns line up -->
                      <colgroup>
                        <col style="width:40%">
                        <col style="width:30%">
                        <col style="width:20%">
                        <col style="width:20%">
                      </colgroup>
                      <tbody>
                        <!-- Each Aggregator Row -->
                        <tr v-for="(agg, aggIndex) in order.aggregators" :key="`${order.rowKey}-agg-${aggIndex}`"
                          :class="[
                            'hover:bg-white/[0.02] transition-colors',
                            aggIndex !== order.aggregators.length - 1 ? 'border-b border-white/5' : ''
                          ]">

                          <!-- Live Link -->
                          <td class="px-6 py-4 align-top">
                            <a v-if="agg.live_url" :href="agg.live_url" target="_blank"
                              class="text-[14px] text-[#4A9EFF] hover:text-[#6BB0FF] transition-colors break-all inline-flex items-center gap-2">
                              {{ agg.live_url }}
                              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                              </svg>
                            </a>
                            <span v-else class="text-[14px] text-[#707083]">-</span>
                          </td>

                          <!-- Data Aggregator -->
                          <td class="px-6 py-4 align-top">
                            <div class="flex items-center gap-3">
                              <!-- avatar kept commented per your file -->
                              <!-- <div class="h-8 w-8 rounded-lg bg-gradient-to-br from-[#4A9EFF] to-[#6366F1] flex items-center justify-center flex-shrink-0">
                                <span class="text-white text-xs font-semibold">{{ getAggregatorInitials(agg.aggregator_name) }}</span>
                              </div> -->
                              <span class="text-[14px] text-white">{{ agg.aggregator_name || 'Unknown' }}</span>
                            </div>
                          </td>

                          <!-- Status -->
                          <td class="px-6 py-4 align-top">
                            <span :class="[
                              'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[12px] font-medium',
                              agg.status === 'live'
                                ? 'bg-[#10B981]/10 text-[#10B981]'
                                : 'bg-[#EF4444]/10 text-[#EF4444]'
                            ]">
                              <span :class="[
                                'w-1.5 h-1.5 rounded-full',
                                agg.status === 'live' ? 'bg-[#10B981]' : 'bg-[#EF4444]'
                              ]"></span>
                              {{ agg.status === 'live' ? 'Live' : 'Expired' }}
                            </span>
                          </td>

                          <!-- empty actions cell to match header's 4th column -->
                          <td class="px-6 py-4 align-top"></td>
                        </tr>

                        <!-- If no aggregators -->
                        <tr v-if="order.aggregators.length === 0">
                          <td colspan="4" class="px-6 py-8 text-center text-sm text-[#707083]">
                            Citation is not live yet!
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>

            </div> <!-- /min-w -->
          </div> <!-- /overflow-x-auto -->
        </div>
      </div>
    </div>
  </div>

  <CitationsCreateModal v-model:open="showCreateModal" @submit="handleCreate" />

  <!-- Monthly Limit Reached Modal -->
  <Teleport to="body">
    <Transition name="limit-modal">
      <div v-if="showLimitModal" class="fixed inset-0 z-50">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="showLimitModal = false"></div>

        <!-- Modal -->
        <div class="relative z-10 flex h-full items-center justify-center p-4">
          <div class="relative w-full max-w-md rounded-2xl bg-[#1A1A2E] shadow-2xl ring-1 ring-white/10 p-8 text-center">
            <!-- Close button -->
            <button @click="showLimitModal = false"
              class="absolute right-4 top-4 text-white/60 hover:text-white transition-colors">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>

            <!-- Icon -->
            <div class="mx-auto w-16 h-16 rounded-full bg-[#2B82F7]/10 flex items-center justify-center mb-5">
              <svg class="w-8 h-8 text-[#2B82F7]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>

            <!-- Title -->
            <h3 class="text-xl font-semibold text-white mb-2">Monthly Limit Reached</h3>

            <!-- Message -->
            <p class="text-[#8E8EA1] text-sm mb-6">
              You've reached your citation order limit for this month. Your next order will be available on:
            </p>

            <!-- Date Display -->
            <div class="bg-[#252539] rounded-xl px-6 py-4 mb-6">
              <p class="text-[#8E8EA1] text-xs uppercase tracking-wider mb-1">Next Available Date</p>
              <p class="text-2xl font-semibold text-[#2B82F7]">{{ formatNextOrderDate(nextOrderAvailable) }}</p>
            </div>

            <!-- Button -->
            <button @click="showLimitModal = false"
              class="w-full px-6 py-3 rounded-lg bg-[#2B82F7] hover:bg-[#266dcf] text-white transition-colors text-sm font-medium">
              Got it
            </button>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
   <Notification
    :show="notifShow"
    :message="notifMessage"
    :type="notifType"
    :duration="5000"
    @close="notifShow = false"
  />
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import CitationsCreateModal from './CitationsCreateModal.vue'
import CitationLoader from './CitationLoader.vue'
import { useAuthStore } from '@/store/auth';
import Notification from '../../common/Notification.vue';
const notifShow = ref(false)
const notifMessage = ref('')
const notifType = ref('success')
function notify(message, type = 'success') {
  notifMessage.value = message || ''
  notifType.value = type
  notifShow.value = true
}
const q = ref('')
const authStore = useAuthStore()

const tableData = ref([])

const filteredOrders = computed(() => {
  const orders = tableData.value
    .filter(item => {
      return String(item?.status || '').toLowerCase() === 'completed'
    })
    .map(item => ({
      rowKey: `order-${item.id}`,
      orderId: item.order_id,
      orderStatus: item.status,
      aggregatorsCount: item.aggregators_count || 0,
      aggregators: item.aggregators || [],
      createdAt: item.created_at
    }))

  const searchText = q.value.trim().toLowerCase()
  if (!searchText) return orders

  return orders.filter(order => {
    const aggregatorNames = order.aggregators.map(a => a.aggregator_name || '').join(' ')
    const aggregatorUrls = order.aggregators.map(a => a.live_url || '').join(' ')
    return [order.orderId, aggregatorNames, aggregatorUrls].some(v =>
      String(v || '').toLowerCase().includes(searchText)
    )
  })
})

const showCreateModal = ref(false)
const showLoader = ref(false)
const loaderProgress = ref(undefined)
const isFetching = ref(true)
const showLimitModal = ref(false)
const monthlyLimitReached = ref(false)
const nextOrderAvailable = ref('')

function getAggregatorInitials(name) {
  if (!name || name === '-') return '?'
  const words = name.trim().split(' ')
  if (words.length === 1) return name.substring(0, 2).toUpperCase()
  return (words[0][0] + words[1][0]).toUpperCase()
}

const hasPending = computed(() =>
  tableData.value.some(
    it => String(it?.status || '').toLowerCase() === 'pending'
  )
)

function formatDate(dateStr) {
  if (!dateStr) return '-'
  try {
    const date = new Date(dateStr)
    return date.toLocaleDateString('en-US', {
      year: 'numeric',
      month: 'short',
      day: 'numeric'
    })
  } catch (e) {
    return dateStr
  }
}

function formatNextOrderDate(dateStr) {
  if (!dateStr) return '-'
  try {
    const date = new Date(dateStr)
    return date.toLocaleDateString('en-US', {
      weekday: 'long',
      year: 'numeric',
      month: 'long',
      day: 'numeric'
    })
  } catch (e) {
    return dateStr
  }
}

function handleCreateClick() {
  if (monthlyLimitReached.value) {
    showLimitModal.value = true
  } else {
    showCreateModal.value = true
  }
}

async function loadCitations() {
  isFetching.value = true
  try {
    const res = await fetch('/api/local-citations', {
      method: 'GET',
      headers: {
        ...(authStore?.token ? { Authorization: `Bearer ${authStore.token}` } : {})
      }
    })
    let data = null
    try { data = await res.json() } catch (_) { }
    console.log('Fetch local citations response:', { status: res.status, ok: res.ok, data })

    const items = data?.data ?? []
    tableData.value = items

    // Store monthly limit info
    monthlyLimitReached.value = data?.monthly_limit_reached === true
    nextOrderAvailable.value = data?.next_order_available || ''

    const pendingItem = items.find(it => String(it?.status || '').toLowerCase() === 'pending')
    showLoader.value = !!pendingItem
    loaderProgress.value = undefined
  } catch (e) {
    console.error('Fetch local citations error:', e)
  } finally {
    isFetching.value = false
  }
}
async function handleCreate(payload) {
  console.log(payload, 'payload')
  isFetching.value = true

  try {
    const res = await fetch('/api/local-citations', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        ...(authStore?.token ? { Authorization: `Bearer ${authStore.token}` } : {})
      },
      body: JSON.stringify(payload)
    })
    let data = null
    try { data = await res.json() } catch (_) { /* non-JSON */ }
    console.log('Create citations response:', { status: res.status, ok: res.ok, data })
  if (res.ok) {
      notify('Citation created successfully.', 'success') // ✅ add this
      showCreateModal.value = false // optional: close modal
    } else {
      notify(data?.message || 'Failed to create citation.', 'error')
    }
    await loadCitations()
  } catch (e) {
    console.error('Create citations error:', e)
  } finally {
    isFetching.value = false
  }
}

onMounted(() => {
  loadCitations()
})
</script>

<style scoped>
.limit-modal-enter-active,
.limit-modal-leave-active {
  transition: opacity 0.3s ease;
}

.limit-modal-enter-from,
.limit-modal-leave-to {
  opacity: 0;
}

.limit-modal-enter-active .relative,
.limit-modal-leave-active .relative {
  transition: transform 0.3s ease;
}

.limit-modal-enter-from .relative {
  transform: scale(0.95);
}

.limit-modal-leave-to .relative {
  transform: scale(0.95);
}
</style>
