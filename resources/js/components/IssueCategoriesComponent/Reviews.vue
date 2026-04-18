<template>
  <div class="p-6">
    <div class="flex justify-between items-center mb-4">
      <div class="flex items-center space-x-4">
        <h2 class="text-2xl font-bold text-gray-900">Reviews</h2>
        <div class="relative">
          <select
            id="business-select-reviews"
            name="business-select-reviews"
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

      <!-- Adjusted order of buttons -->
      <div class="flex items-center space-x-4">
        <button class="bg-blue-600 text-white px-4 py-2 rounded-md font-semibold text-sm flex items-center">
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
          </svg>
          Synchronize Reviews
        </button>

        <div class="flex items-center space-x-2">
          <label for="automated-replies-toggle" class="relative inline-flex items-center cursor-pointer">
            <input type="checkbox" id="automated-replies-toggle" class="sr-only peer" v-model="isAutomatedRepliesOn" @change="toggleAutoRespondModal" />
            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
            <span class="ml-2 text-sm font-medium text-gray-700">Automated Replies: {{ isAutomatedRepliesOn ? 'On' : 'Off' }}</span>
            <span class="ml-2 px-2 py-0.5 bg-blue-100 text-blue-800 text-xs rounded-full">Beta</span>
          </label>
        </div>

        <button class="text-gray-400 hover:text-gray-600 border border-gray-300 rounded-md p-1">👍</button>
        <button class="text-gray-400 hover:text-gray-600 border border-gray-300 rounded-md p-1">👎</button>
        <button class="text-gray-400 hover:text-gray-600">🔗</button>
      </div>
    </div>

    <div class="flex items-center space-x-4 mb-6">
      <div class="relative flex-grow-0 w-64">
        <input type="text" placeholder="Search Reviews" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" />
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
          <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path></svg>
        </div>
      </div>

      <div class="flex space-x-2">
        <button class="px-4 py-2 rounded-md font-semibold text-sm bg-blue-100 text-blue-800 border border-blue-200">All</button>
        <button class="px-4 py-2 rounded-md font-semibold text-sm bg-white text-gray-700 border border-gray-300 hover:bg-gray-50">Replied</button>
        <button class="px-4 py-2 rounded-md font-semibold text-sm bg-white text-gray-700 border border-gray-300 hover:bg-gray-50">Not Replied</button>
        <select class="px-4 py-2 rounded-md font-semibold text-sm bg-white text-gray-700 border border-gray-300 hover:bg-gray-50">
          <option value="">All Ratings</option>
          <option value="5">5 Stars</option>
          <option value="4">4 Stars</option>
          <option value="3">3 Stars</option>
          <option value="2">2 Stars</option>
          <option value="1">1 Star</option>
        </select>
      </div>

      <button class="text-blue-600 hover:text-blue-800 text-sm font-semibold flex items-center">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004 12c0 2.21.894 4.21 2.342 5.658m-4.001-2.828A8.001 8.001 0 0120 12c0-2.21-.894-4.21-2.342-5.658"></path>
        </svg>
        Refresh
      </button>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead>
            <tr>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">REVIEWER</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">RATING</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">REVIEW CONTENT</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">DATE</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">REPLY STATUS</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ACTIONS</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-if="reviews.length === 0">
              <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                <div class="flex flex-col items-center justify-center py-8">
                  <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10m-8-4h.01M12 12h.01M16 12h.01M12 16h.01M16 16h.01M12 20h.01"></path>
                  </svg>
                  <p class="mt-2">No reviews found.</p>
                </div>
              </td>
            </tr>
            <tr v-for="(review, index) in paginatedReviews" :key="index">
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ review.reviewer }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                <span v-for="n in 5" :key="n" :class="{'text-yellow-400': n <= review.rating, 'text-gray-300': n > review.rating}">
                  ★
                </span>
              </td>
              <td class="px-6 py-4 text-sm text-gray-900 max-w-xs overflow-hidden text-ellipsis">{{ review.content }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ review.date }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm">
                <span :class="{
                  'bg-green-100 text-green-800': review.replyStatus === 'Replied',
                  'bg-yellow-100 text-yellow-800': review.replyStatus === 'Not Replied'
                }" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                  {{ review.replyStatus }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <button @click="viewReview(review)" class="text-blue-600 hover:text-blue-900 mr-2">View</button>
                <button @click="replyToReview(review)" class="text-indigo-600 hover:text-indigo-900">Reply</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="mt-4 flex justify-between items-center text-sm text-gray-700">
        <div>
          {{ currentPageStart }}-{{ currentPageEnd }} of {{ totalResults }} results shown
        </div>
        <div class="flex items-center space-x-2">
          <button @click="prevPage" :disabled="currentPage === 1" class="px-3 py-1 border border-gray-300 rounded-md bg-white hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
            &lt;
          </button>
          <span class="px-3 py-1 border border-gray-300 rounded-md bg-white">{{ currentPage }}</span>
          <button @click="nextPage" :disabled="currentPage * itemsPerPage >= reviews.length" class="px-3 py-1 border border-gray-300 rounded-md bg-white hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
            &gt;
          </button>
          <div class="relative">
            <select v-model="itemsPerPage" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
              <option value="10">10 / page</option>
              <option value="25">25 / page</option>
              <option value="50">50 / page</option>
            </select>
          </div>
        </div>
      </div>
    </div>

    <!-- Auto Respond Modal -->
    <AutoRespondModal
      :modelValue="showAutoRespondModal"
      @update:modelValue="showAutoRespondModal = $event"
      @update-settings="handleAutoRespondSettingsUpdate"
      @turn-off-automated-replies="isAutomatedRepliesOn = false"
    />
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import AutoRespondModal from '@/components/common/AutoRespondReviews.vue'; // Adjust path if necessary

const reviews = ref([
  {
    reviewer: "Alice Johnson",
    rating: 5,
    content: "Excellent service and high-quality products! Highly recommend.",
    date: "2024-07-20",
    replyStatus: "Replied",
  },
  {
    reviewer: "Bob Williams",
    rating: 4,
    content: "Good experience overall, but delivery was a bit slow.",
    date: "2024-07-18",
    replyStatus: "Not Replied",
  },
  {
    reviewer: "Charlie Brown",
    rating: 3,
    content: "Average experience. The product was okay, but customer support could be better.",
    date: "2024-07-15",
    replyStatus: "Not Replied",
  },
  {
    reviewer: "Diana Prince",
    rating: 5,
    content: "Absolutely loved it! Will definitely be coming back.",
    date: "2024-07-10",
    replyStatus: "Replied",
  },
  {
    reviewer: "Eve Adams",
    rating: 2,
    content: "Disappointed with the quality. Not what I expected.",
    date: "2024-07-05",
    replyStatus: "Not Replied",
  },
  {
    reviewer: "Frank White",
    rating: 4,
    content: "Solid performance, happy with the purchase.",
    date: "2024-07-01",
    replyStatus: "Replied",
  },
]);

const currentPage = ref(1);
const itemsPerPage = ref(10); // Default items per page
const isAutomatedRepliesOn = ref(false); // State for the automated replies toggle
const showAutoRespondModal = ref(false); // State to control AutoRespondModal visibility

const totalResults = computed(() => reviews.value.length);

const paginatedReviews = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value;
  const end = start + itemsPerPage.value;
  return reviews.value.slice(start, end);
});

const currentPageStart = computed(() => {
  if (reviews.value.length === 0) return 0;
  return (currentPage.value - 1) * itemsPerPage.value + 1;
});

const currentPageEnd = computed(() => {
  const end = currentPage.value * itemsPerPage.value;
  return Math.min(end, reviews.value.length);
});

const nextPage = () => {
  if (currentPage.value * itemsPerPage.value < reviews.value.length) {
    currentPage.value++;
  }
};

const prevPage = () => {
  if (currentPage.value > 1) {
    currentPage.value--;
  }
};

const viewReview = (review) => {
  alert(`Viewing review from: "${review.reviewer}"\nContent: "${review.content}"`);
  // Implement actual view logic (e.g., open a modal with full review details and reply history)
};

const replyToReview = (review) => {
  alert(`Replying to review from: "${review.reviewer}"`);
  // Implement actual reply logic (e.g., open a reply modal/form)
};

// Function to toggle the AutoRespondModal visibility
const toggleAutoRespondModal = () => {
  if (isAutomatedRepliesOn.value) {
    showAutoRespondModal.value = true;
  }
};

// Function to handle settings updated from AutoRespondModal
const handleAutoRespondSettingsUpdate = (settingsData) => {
  console.log('Auto-respond settings updated:', settingsData);
  // Here you would typically save these settings to your application's state or backend
};
</script>

<style scoped>
/* Add any specific styles for Reviews here if necessary */
</style>
