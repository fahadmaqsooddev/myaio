<template>
  <!-- <div class="bg-white rounded-lg shadow-sm overflow-hidden mx-2 sm:mx-6 lg:mx-8">
    <div class="px-4 sm:px-6 py-4 border-b border-gray-200 bg-white">
      <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2">
          <div class="relative">
            <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input 
              type="text" 
              placeholder="QA Content"
              class="pl-10 pr-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 w-52 md:w-64 text-sm"
            />
          </div>
          <select class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
            <option value="">Status</option>
            <option value="awaiting">Awaiting Approval</option>
            <option value="approved">Approved</option>
            <option value="rejected">Rejected</option>
          </select>
          <select class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
            <option value="">Date</option>
            <option value="today">Today</option>
            <option value="week">This Week</option>
            <option value="month">This Month</option>
          </select>
        </div>
        <div class="flex items-center gap-4">
          <span class="text-gray-500 text-sm">Last refreshed: 2 days ago</span>
          <button class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center gap-1">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
              <path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" stroke="currentColor" stroke-width="2"/>
            </svg>
            Refresh
          </button>
          <button class="text-gray-500 hover:text-gray-700 text-sm font-medium flex items-center gap-1">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
              <path d="M12 10v6M12 6h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke="currentColor" stroke-width="2"/>
            </svg>
            Export
          </button>
        </div>
      </div>
      <div class="text-gray-500 text-sm mt-2 pl-1">
        Search term must be at least 3 characters long
      </div>
    </div>

    <div class="hidden lg:block">
      <div class="grid grid-cols-7 px-6 py-3 bg-gray-50 border-b border-gray-200 text-[13px] font-semibold text-gray-700 uppercase tracking-wider min-h-[48px]">
        <div class="flex items-center">Business</div>
        <div class="flex items-center">Question</div>
        <div class="flex items-center">Answer</div>
        <div class="flex items-center">Created By</div>
        <div class="flex items-center">Date</div>
        <div class="flex items-center">Status</div>
        <div class="flex items-center justify-center"></div>
      </div>
      <template v-if="qaList.length > 0">
        <div 
          v-for="qa in qaList" 
          :key="qa.id"
          class="grid grid-cols-7 px-6 py-4 border-b border-gray-100 items-center hover:bg-blue-100 transition-colors last:border-0 min-h-[56px]"
        >
          <div class="min-w-0">
            <div class="font-medium text-gray-900 text-sm">{{ qa.business }}</div>
            <div class="text-xs text-gray-500 mt-1 truncate">{{ qa.businessAddress }}</div>
          </div>
          <div class="min-w-0">
            <p class="text-gray-900 text-sm leading-relaxed">{{ qa.question }}</p>
          </div>
          <div>
            <div class="flex flex-col gap-1">
              <button 
                @click="$emit('write-answer', qa.id)"
                class="text-gray-600 hover:text-gray-900 flex items-center gap-1 text-sm"
              >
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                  <path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" stroke="currentColor" stroke-width="2"/>
                </svg>
                Write
              </button>
              <button 
                @click="$emit('ai-generate', qa.id)"
                class="text-blue-600 hover:text-blue-800 flex items-center gap-1 text-sm"
              >
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                  <path d="M13 10V3L4 14h7v7l9-11h-7z" stroke="currentColor" stroke-width="2"/>
                </svg>
                AI Generate
              </button>
            </div>
          </div>
          <div>
            <span class="text-gray-900 text-sm">{{ qa.createdBy }}</span>
          </div>
          <div>
            <span class="text-gray-900 text-sm">{{ qa.date }}</span>
          </div>
          <div>
            <span 
              class="inline-flex items-center px-2 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-medium"
            >{{ qa.status }}</span>
          </div>
          <div class="flex justify-center"></div>
        </div>
      </template>
      <template v-else>
        <div class="flex flex-col items-center justify-center py-16">
          <svg width="48" height="48" fill="none" viewBox="0 0 48 48">
            <rect x="8" y="8" width="32" height="32" rx="4" fill="#F3F4F6"/>
            <rect x="16" y="20" width="16" height="2" rx="1" fill="#D1D5DB"/>
            <rect x="16" y="26" width="10" height="2" rx="1" fill="#D1D5DB"/>
            <rect x="16" y="32" width="8" height="2" rx="1" fill="#D1D5DB"/>
            <rect x="20" y="14" width="8" height="2" rx="1" fill="#D1D5DB"/>
          </svg>
          <div class="mt-4 text-[#525866] text-base">No data</div>
        </div>
      </template>
    </div>

    <div class="lg:hidden">
      <template v-if="qaList.length > 0">
        <div 
          v-for="qa in qaList" 
          :key="qa.id"
          class="p-4 border-b border-gray-200 hover:bg-gray-50 transition-colors last:border-0"
        >
          <div class="mb-2">
            <div class="font-medium text-gray-900 text-sm">{{ qa.business }}</div>
            <div class="text-xs text-gray-500 mt-1">{{ qa.businessAddress }}</div>
          </div>
          <div class="mb-2">
            <div class="text-[13px] font-medium text-gray-700 mb-1">Question:</div>
            <p class="text-gray-900 text-sm leading-relaxed">{{ qa.question }}</p>
          </div>
          <div class="mb-2">
            <div class="text-[13px] font-medium text-gray-700 mb-1">Answer:</div>
            <div class="flex items-center gap-3">
              <button 
                @click="$emit('write-answer', qa.id)"
                class="text-gray-600 hover:text-gray-900 flex items-center gap-1 text-sm"
              >
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                  <path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" stroke="currentColor" stroke-width="2"/>
                </svg>
                Write
              </button>
              <button 
                @click="$emit('ai-generate', qa.id)"
                class="text-blue-600 hover:text-blue-800 flex items-center gap-1 text-sm"
              >
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                  <path d="M13 10V3L4 14h7v7l9-11h-7z" stroke="currentColor" stroke-width="2"/>
                </svg>
                AI Generate
              </button>
            </div>
          </div>
          <div class="flex items-center justify-between text-sm pt-2">
            <div class="flex items-center gap-2">
              <span class="text-gray-600">By: <span class="font-medium">{{ qa.createdBy }}</span></span>
              <span class="text-gray-600">{{ qa.date }}</span>
            </div>
            <span 
              class="inline-flex items-center px-2 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-medium"
            >{{ qa.status }}</span>
          </div>
        </div>
      </template>
      <template v-else>
        <div class="flex flex-col items-center justify-center py-16">
          <svg width="48" height="48" fill="none" viewBox="0 0 48 48">
            <rect x="8" y="8" width="32" height="32" rx="4" fill="#F3F4F6"/>
            <rect x="16" y="20" width="16" height="2" rx="1" fill="#D1D5DB"/>
            <rect x="16" y="26" width="10" height="2" rx="1" fill="#D1D5DB"/>
            <rect x="16" y="32" width="8" height="2" rx="1" fill="#D1D5DB"/>
            <rect x="20" y="14" width="8" height="2" rx="1" fill="#D1D5DB"/>
          </svg>
          <div class="mt-4 text-[#525866] text-base">No data</div>
        </div>
      </template>
    </div>

    <div class="flex flex-col sm:flex-row items-center justify-between px-4 sm:px-6 py-4 gap-3 border-t border-gray-100 bg-white">
      <div class="text-sm text-gray-500">
        {{ qaList.length ? `1-${qaList.length} of ${qaList.length} results shown` : 'No results' }}
      </div>
      <div class="flex items-center gap-4">
        <button class="p-1 rounded hover:bg-gray-100" :disabled="true">
          <svg width="20" height="20" fill="none" viewBox="0 0 24 24">
            <path d="M15 19l-7-7 7-7" stroke="currentColor" stroke-width="2"/>
          </svg>
        </button>
        <span class="text-sm">1</span>
        <button class="p-1 rounded hover:bg-gray-100" :disabled="true">
          <svg width="20" height="20" fill="none" viewBox="0 0 24 24">
            <path d="M9 5l7 7-7 7" stroke="currentColor" stroke-width="2"/>
          </svg>
        </button>
        <select class="ml-2 px-2 py-1 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 w-[90px]">
          <option>10 / page</option>
          <option>25 / page</option>
          <option>50 / page</option>
        </select>
      </div>
    </div>
  </div> -->
  <StcikyFilterTable
    :data="props.qaList"
    :title="'Q&A'"
    :filter-configs="filterConfigs"
    :search-placeholder="'Search...'"
    :default-columns="['business', 'question', 'answer', 'createdBy', 'status','date']"
    :default-search-fields="['business', 'question', 'answer','createdBy']"
    :actions="['refresh', 'export']"
    :last-refreshed="'2 days ago'"
    :sticky-columns="1"
    :row-actions="['delete', 'edit']"
    @refresh="()=>{}"
    @export="()=>{}"
    @row-action="()=>{}"
  />
</template>

<script setup>
import StcikyFilterTable from '../../../common/StcikyFilterTable.vue';

const props = defineProps({
  qaList: {
    type: Array,
    required: true
  }
})
console.log("props.qaList =>", props.qaList);

const filterConfigs = [
{
  key: 'status',
  label: 'Status',
  options: [
    { value: '', label: 'Status' }, // Use empty string for "All"/default/no filter
    { value: 'awaitingApproval', label: 'Awaiting Approval' },
    { value: 'scheduled', label: 'Scheduled' },
    { value: 'publishing', label: 'Publishing' },
    { value: 'published', label: 'Published' },
    { value: 'rejected', label: 'Rejected' },
    { value: 'unpublished', label: 'Unpublished' }
  ]
},
{
  key: 'date',
  label: 'Date',
  options: [
    { value: '', label: 'Date' }, // Acts as a label or "All"
    { value: 'today', label: 'Today' },
    { value: 'week', label: 'This Week' },
    { value: 'month', label: 'This Month' }
  ]
}
]
defineEmits(['write-answer', 'ai-generate'])
</script>
