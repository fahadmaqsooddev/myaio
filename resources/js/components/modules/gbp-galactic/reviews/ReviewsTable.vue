<!-- ReviewsTable.vue -->
<template>
  <!--<div class="w-full px-4 sm:px-6 lg:px-8 mt-6">
     <div class="mb-4">
      <div class="font-medium text-white text-sm">Reviews: <span class="font-semibold">{{ reviews.length }}</span></div>
    </div> 
    <div class="bg-white rounded-lg shadow-sm overflow-hidden -mx-4 sm:-mx-6 lg:-mx-8">
       <div class="px-6 py-4 border-b border-gray-200 bg-white">
        <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between">
          <div class="flex items-center gap-4">
            <div class="flex items-center gap-2">
              <button class="px-3 py-1.5 bg-blue-100 text-blue-700 rounded-md text-sm font-medium">All</button>
              <button class="px-3 py-1.5 text-gray-600 hover:text-gray-900 text-sm font-medium">Replied</button>
              <button class="px-3 py-1.5 text-gray-600 hover:text-gray-900 text-sm font-medium">Not Replied</button>
            </div>
            
            <div class="relative">
              <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
              </svg>
              <input 
                type="text" 
                placeholder="Name or Review"
                class="pl-10 pr-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 w-64 text-sm"
              />
            </div>
            
            <div class="flex items-center gap-2">
              <select class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                <option value="">Rating</option>
                <option value="5">5 Stars</option>
                <option value="4">4 Stars</option>
                <option value="3">3 Stars</option>
                <option value="2">2 Stars</option>
                <option value="1">1 Star</option>
              </select>
              
              <select class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                <option value="">Status</option>
                <option value="replied">Replied</option>
                <option value="not-replied">Not Replied</option>
              </select>
              
              <select class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                <option value="">Date</option>
                <option value="today">Today</option>
                <option value="week">This Week</option>
                <option value="month">This Month</option>
              </select>
            </div>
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
        
        <div class="text-gray-500 text-sm mt-2">
          Search term must be at least 3 characters long
        </div>
      </div> 
      <div class="hidden lg:block">
        <div class="grid grid-cols-6 px-6 py-4 bg-gray-50 border-b border-gray-200 font-medium text-[13px] text-gray-700 uppercase tracking-wider">
          <div>Business</div>
          <div>Name</div>
          <div>Rating</div>
          <div class="col-span-2">Review</div>
          <div>Reply</div>
          <div>Status</div>
        </div> 
         <div 
          v-for="review in reviews" 
          :key="review.id"
          class="grid grid-cols-6 px-6 py-4 border-b border-gray-200 transition-colors last:border-0 hover:bg-blue-100"
        >
          <div class="flex flex-col justify-start min-w-0">
            <div class="font-medium text-gray-900 text-sm">{{ review.business }}</div>
            <div class="text-xs text-gray-500 mt-1 truncate">{{ review.businessAddress }}</div>
            <div class="text-xs text-gray-500 mt-1">{{ review.timeAgo }}</div>
          </div>
        
          <div class="flex items-start pt-2">
            <div class="flex items-center gap-2">
              <div 
                class="w-8 h-8 rounded-full flex items-center justify-center text-white text-sm font-medium"
                :style="{ backgroundColor: review.customerColor }"
              >
                {{ review.customerInitial }}
              </div>
              <span class="text-gray-900 text-sm font-medium">{{ review.customerName }}</span>
            </div>
          </div>
          <StarRatingDisplay :rating="review.rating"/>
        
          <div class="col-span-2 flex items-start pt-2 min-w-0">
            <p class="text-gray-900 text-sm leading-relaxed">{{ review.review }}</p>
          </div>
          
          <div class="flex items-start pt-2">
            <div class="flex items-center gap-2">
              <button 
                @click="$emit('write-reply', review.id)"
                class="text-gray-600 hover:text-gray-900 flex items-center gap-1 text-sm"
              >
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                  <path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" stroke="currentColor" stroke-width="2"/>
                </svg>
                {{ review.status }}
              </button>
              <button 
                @click="$emit('ai-generate', review.id)"
                class="text-blue-600 hover:text-blue-800 flex items-center gap-1 text-sm"
              >
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                  <path d="M13 10V3L4 14h7v7l9-11h-7z" stroke="currentColor" stroke-width="2"/>
                </svg>
                AI Generate
              </button>
            </div>
          </div>
          
          <div class="flex items-start pt-2">
            <span class="text-gray-600 text-sm">{{ review.status }}</span>
          </div>
        </div>
      </div>
  
    </div>
  </div>-->
  <StickyFilterTable
    :data="props.reviews"
    :title="'Reviews'"
    :filter-configs="filterConfigs"
    :search-placeholder="'Name or Review'"
    :default-columns="['business', 'customerName', 'rating', 'review', 'reply', 'status','date']"
    :default-search-fields="['business', 'customerName', 'review']"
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
import StarRatingDisplay from '../../../svg/StarRatingDisplay.vue';
import StickyFilterTable from '../../../common/StcikyFilterTable.vue';
  const props= defineProps({
    reviews: {
      type: Array,
      required: true
    }
  })
  
  // Filter config (easy to add new filters later)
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
    key: 'rating',
    label: 'Rating',
    options: [
      { value: '', label: 'Rating' },
      { value: '1', label: '1' },
      { value: '2', label: '2' },
      { value: '3', label: '3' },
      { value: '4', label: '4' },
      { value: '5', label: '5' }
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
  defineEmits(['write-reply', 'ai-generate'])
  </script>