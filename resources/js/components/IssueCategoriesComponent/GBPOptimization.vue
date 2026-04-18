<template>
  <div class="p-6">
    <div class="flex justify-between items-center mb-6">
      <div class="flex items-center space-x-4">
        <h2 class="text-2xl font-bold text-gray-900">GBP Optimizations</h2>
        <div class="relative">
          <select
            id="business-select-gbp"
            name="business-select-gbp"
            class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md"
          >
            <option>Business: Test zulqarnain lab</option>
            <option>Another Business</option>
          </select>
          <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15 9.707V10a1 1 0 001 1h3a1 1 0 001-1V6a1 1 0 00-1-1h-3a1 1 0 00-1 1v.293L10 2.293 9.293 3l5 5z"/></svg>
          </div>
        </div>
      </div>

      <div class="flex items-center space-x-2">
        <button class="text-gray-400 hover:text-gray-600">👍</button>
        <button class="text-gray-400 hover:text-gray-600">👎</button>
        <button class="text-gray-400 hover:text-gray-600">🔗</button>
      </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200">
      <div class="flex justify-between items-center mb-4">
        <div class="flex items-center space-x-4">
          <button class="text-blue-600 hover:text-blue-800 flex items-center text-sm font-semibold">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 0020 13a8 8 0 00-15.356-2m15.356-2H15V4m6 2v5h-.582a8.001 8.001 0 01-15.356 2m15.356-2H15V4"></path></svg>
            Refresh Optimization Tips <span class="ml-1 px-2 py-0.5 bg-blue-100 text-blue-800 text-xs rounded-full">Beta</span>
          </button>
          <button class="text-blue-600 hover:text-blue-800 flex items-center text-sm font-semibold">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3 3m0 0l-3-3m3 3V3"></path></svg>
            Pull Latest Data
          </button>
        </div>
        <div class="flex items-center space-x-4">
          <button class="bg-green-600 text-white px-4 py-2 rounded-md font-semibold text-sm flex items-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Deploy all changes
          </button>
          <button class="bg-gray-200 text-gray-800 px-4 py-2 rounded-md font-semibold text-sm flex items-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
            </svg>
            GBP Information Locked
          </button>
        </div>
      </div>

      <div class="mb-4">
        <div class="flex items-center text-sm text-gray-700">
          <span class="mr-2">GBP Profile Completion</span>
          <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-700">
            <div
              class="h-2.5 rounded-full"
              :class="completionColorClass"
              :style="{ width: completionPercentage + '%' }"
            ></div>
          </div>
          <span class="ml-2">{{ currentCompletion }}/100%</span>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-2 overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead>
              <tr>
                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">STATUS</th>
                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">METRIC</th>
                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">VALUE</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="(item, index) in optimizationItems" :key="index">
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                  <span
                    :class="{
                      'text-green-600': item.status === 'Deployed',
                      'text-red-600': item.status === 'Not Deployed',
                      'text-yellow-600': item.status === 'Warning'
                    }"
                  >
                    {{ item.statusIcon }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 flex items-center">
                  <span class="mr-2 text-lg">{{ item.metricIcon }}</span>
                  <span>{{ item.metric }}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                  <span
                    :class="{
                      'text-green-600': item.valueStatus === 'Good',
                      'text-red-600': item.valueStatus === 'Bad',
                      'text-yellow-600': item.valueStatus === 'Warning'
                    }"
                  >
                    {{ item.valueText }}
                  </span>
                  <button v-if="item.actionLabel" class="ml-3 text-blue-600 hover:text-blue-900 px-2 py-1 rounded-md border border-blue-200 bg-blue-50 text-xs">
                    {{ item.actionLabel }}
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="md:col-span-1 border-l border-gray-200 pl-6 flex flex-col items-center justify-center">
          <div v-if="!hasPreview" class="text-gray-400 text-lg">
            No Preview Available
          </div>
          <div v-else class="w-full text-center">
            <img src="/path/to/your/mock-map-preview.png" alt="Google Business Profile Preview" class="w-full h-auto rounded-lg shadow-md mb-4" />
            <h3 class="text-xl font-semibold mb-2">Test zulqarnain lab</h3>
            <div class="flex items-center justify-center text-yellow-500 mb-2">
                <span class="text-gray-500 mr-1 text-sm">0</span>
                ⭐⭐⭐⭐⭐
                <span class="text-gray-500 ml-1 text-sm">(0)</span>
            </div>
            <p class="text-gray-600 mb-4">Tailor</p>
            <div class="grid grid-cols-3 gap-2 text-sm text-gray-700 mb-4">
                <button class="flex flex-col items-center p-2 rounded-lg hover:bg-gray-100">
                    <svg class="w-5 h-5 mb-1" fill="currentColor" viewBox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"></path><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"></path></svg>
                    Overview
                </button>
                <button class="flex flex-col items-center p-2 rounded-lg hover:bg-gray-100">
                    <svg class="w-5 h-5 mb-1" fill="currentColor" viewBox="0 0 20 20"><path d="M7 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10 0a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zM9 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1z"></path></svg>
                    Reviews
                </button>
                <button class="flex flex-col items-center p-2 rounded-lg hover:bg-gray-100">
                    <svg class="w-5 h-5 mb-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.732-1 3 3 0 013.332 0 1 1 0 01-1.732 1A1 1 0 0010 7zm1.732 6.5a1 1 0 10-1.732 1 3 3 0 013.332 0 1 1 0 10-1.732-1A1 1 0 0010 7z" clip-rule="evenodd"></path></svg>
                    About
                </button>
            </div>
            <div class="border-t border-gray-200 pt-4 mt-4">
                <button class="w-full flex items-center justify-center p-2 rounded-lg hover:bg-gray-100 text-blue-600 mb-2">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path></svg>
                    Directions
                </button>
                <button class="w-full flex items-center justify-center p-2 rounded-lg hover:bg-gray-100 text-blue-600 mb-2">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M5 4a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2V6a2 2 0 00-2-2H5zm0 2h10v6H5V6zm0 0l-2 2v2a2 2 0 002 2h10a2 2 0 002-2V8l-2-2H5z"></path></svg>
                    Save
                </button>
                 <button class="w-full flex items-center justify-center p-2 rounded-lg hover:bg-gray-100 text-blue-600 mb-2">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd"></path></svg>
                    Nearby
                </button>
                <button class="w-full flex items-center justify-center p-2 rounded-lg hover:bg-gray-100 text-blue-600 mb-2">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path d="M14 2H6a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V4a2 2 0 00-2-2zM6 3a1 1 0 00-1 1v12a1 1 0 001 1h8a1 1 0 001-1V4a1 1 0 00-1-1H6z"></path><path fill-rule="evenodd" d="M9 12a1 1 0 11-2 0 1 1 0 012 0zm4 0a1 1 0 11-2 0 1 1 0 012 0z" clip-rule="evenodd"></path></svg>
                    Send to phone
                </button>
                <button class="w-full flex items-center justify-center p-2 rounded-lg hover:bg-gray-100 text-blue-600 mb-2">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M15 8a3 3 0 10-2.977-2.977l-1.471 1.472A5 5 0 0112 10a5 5 0 01-2.403 4.075l-1.472 1.472A3 3 0 105 15a3 3 0 002.977 2.977l1.471-1.472A5 5 0 018 10a5 5 0 012.403-4.075l1.472-1.472A3 3 0 0015 8z" clip-rule="evenodd"></path></svg>
                    Share
                </button>
                 <div class="text-sm mt-4 text-gray-500">
                    <p class="font-semibold mb-1">johr town lahore, Lahore, Pakistan</p>
                    <p class="mb-1 flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd"></path></svg>
                        Closed
                        <svg class="w-3 h-3 ml-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
                    </p>
                    <p class="text-blue-600 mb-1">Add phoneNumbers</p>
                    <p class="text-blue-600 mb-1">Send to your phone</p>
                    <p class="text-blue-600">Your Maps Activity</p>
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';

const currentCompletion = ref(19); // From screenshot

const completionPercentage = computed(() => {
  return Math.min(Math.max(currentCompletion.value, 0), 100); // Ensure it's between 0 and 100
});

const completionColorClass = computed(() => {
  if (currentCompletion.value < 40) return 'bg-red-600';
  if (currentCompletion.value < 70) return 'bg-yellow-500';
  return 'bg-green-600'; // As seen in screenshot, red for low completion
});

const hasPreview = ref(false); // Set to true if you want to show the mock preview

const optimizationItems = ref([
  {
    status: 'Warning', statusIcon: '⚠️', // Example for warning status
    metric: 'Reviews', metricIcon: '⭐',
    valueText: 'All answered', valueStatus: 'Good', actionLabel: null
  },
  {
    status: 'Warning', statusIcon: '⚠️',
    metric: 'Q&A', metricIcon: '💬',
    valueText: '2 Draft questions', valueStatus: 'Bad', actionLabel: null
  },
  {
    status: 'Deployed', statusIcon: '✅',
    metric: 'Media', metricIcon: '📷',
    valueText: 'Add atleast 3 images', valueStatus: 'Bad', actionLabel: 'Add media'
  },
  {
    status: 'Deployed', statusIcon: '✅',
    metric: 'Name', metricIcon: '🏷️',
    valueText: 'Test zulqarnain lab', valueStatus: 'Good', actionLabel: null
  },
  {
    status: 'Deployed', statusIcon: '✅',
    metric: 'Description', metricIcon: '📝',
    valueText: 'Add Description', valueStatus: 'Bad', actionLabel: 'Add description'
  },
  {
    status: 'Deployed', statusIcon: '✅',
    metric: 'Category', metricIcon: '🗂️',
    valueText: 'Tailor', valueStatus: 'Good', actionLabel: null
  },
  {
    status: 'Deployed', statusIcon: '✅',
    metric: 'Services', metricIcon: '💼',
    valueText: 'Add Services', valueStatus: 'Bad', actionLabel: 'Add services'
  },
  {
    status: 'Deployed', statusIcon: '✅',
    metric: 'Attributes', metricIcon: '⚙️',
    valueText: 'Select Attributes', valueStatus: 'Bad', actionLabel: 'Select attributes'
  },
  {
    status: 'Deployed', statusIcon: '✅',
    metric: 'Address', metricIcon: '📍',
    valueText: 'johr town lahore, Lahore, Pakistan', valueStatus: 'Good', actionLabel: null
  },
  {
    status: 'Deployed', statusIcon: '✅',
    metric: 'Opening Date', metricIcon: '📅',
    valueText: 'Open', valueStatus: 'Good', actionLabel: 'Edit'
  },
  {
    status: 'Deployed', statusIcon: '✅',
    metric: 'Open hours', metricIcon: '⏰',
    valueText: 'Monday - Closed', valueStatus: 'Good', actionLabel: 'Edit'
  },
  // Adding more items based on p16.PNG
  {
    status: 'Deployed', statusIcon: '✅',
    metric: 'Special hours', metricIcon: '⏰',
    valueText: 'Add Special Hours', valueStatus: 'Bad', actionLabel: 'Add Special Hours'
  },
  {
    status: 'Deployed', statusIcon: '✅',
    metric: 'Booking link', metricIcon: '🔗',
    valueText: 'Add Booking link', valueStatus: 'Bad', actionLabel: 'Add Booking link'
  },
  {
    status: 'Deployed', statusIcon: '✅',
    metric: 'Website URL', metricIcon: '🌐',
    valueText: 'Add Website URL', valueStatus: 'Bad', actionLabel: 'Add Website URL'
  },
  {
    status: 'Deployed', statusIcon: '✅',
    metric: 'Phone number', metricIcon: '📞',
    valueText: 'Add Phone number', valueStatus: 'Bad', actionLabel: 'Add Phone number'
  },
  {
    status: 'Deployed', statusIcon: '✅',
    metric: 'Instagram URL', metricIcon: '📷',
    valueText: 'Add Instagram URL', valueStatus: 'Bad', actionLabel: 'Add Instagram URL'
  },
  {
    status: 'Deployed', statusIcon: '✅',
    metric: 'YouTube URL', metricIcon: '▶️',
    valueText: 'Add YouTube URL', valueStatus: 'Bad', actionLabel: 'Add YouTube URL'
  },
  {
    status: 'Deployed', statusIcon: '✅',
    metric: 'LinkedIn URL', metricIcon: '🔗',
    valueText: 'Add LinkedIn URL', valueStatus: 'Bad', actionLabel: 'Add LinkedIn URL'
  },
  {
    status: 'Deployed', statusIcon: '✅',
    metric: 'Facebook URL', metricIcon: '🌐',
    valueText: 'Add Facebook URL', valueStatus: 'Bad', actionLabel: 'Add Facebook URL'
  },
  {
    status: 'Deployed', statusIcon: '✅',
    metric: 'Twitter URL', metricIcon: '🐦',
    valueText: 'Add Twitter URL', valueStatus: 'Bad', actionLabel: 'Add Twitter URL'
  },
  {
    status: 'Deployed', statusIcon: '✅',
    metric: 'TikTok URL', metricIcon: '🎵',
    valueText: 'Add TikTok URL', valueStatus: 'Bad', actionLabel: 'Add TikTok URL'
  },
]);
</script>

<style scoped>
/* You can add specific styles here if needed for this component */
</style>