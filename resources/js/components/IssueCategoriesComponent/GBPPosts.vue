<template>
  <div class="p-6">
    <div class="flex justify-between items-center mb-4">
      <div class="flex items-center space-x-4">
        <h2 class="text-2xl font-bold text-gray-900">GBP Posts</h2>
        <div class="relative">
          <select
            id="business-select-gbp-posts"
            name="business-select-gbp-posts"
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

      <!-- Moved these elements to the first row -->
      <div class="flex items-center space-x-4">
        <button class="bg-blue-600 text-white px-3 py-1 rounded-md font-semibold text-xs flex items-center" @click="showmodal=true">
          <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
          </svg>
          Bulk Posts
        </button>

        <div class="flex items-center space-x-2">
          <span class="text-sm font-medium text-gray-700">Automated Posting: Off</span>
          <label for="automated-posting-toggle" class="relative inline-flex items-center cursor-pointer">
            <input type="checkbox" id="automated-posting-toggle" class="sr-only peer" />
            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
            <span class="ml-2 px-2 py-0.5 bg-blue-100 text-blue-800 text-xs rounded-full">Beta</span>
          </label>
        </div>

        <span class="text-sm text-gray-700">GBP Automated Posting Quota: 0/10</span>

        <button class="text-gray-400 hover:text-gray-600">👍</button>
        <button class="text-gray-400 hover:text-gray-600">👎</button>
        <button class="text-gray-400 hover:text-gray-600">🔗</button>
      </div>
    </div>


    <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200">
      <div class="flex items-center space-x-4 mb-4">
        <div class="relative flex-grow">
          <input type="text" placeholder="Search Post Content" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" />
          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path></svg>
          </div>
        </div>

        <div class="relative">
          <select class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
            <option>Type</option>
            <option>Update</option>
            <option>Event</option>
            <option>Offer</option>
          </select>
        </div>

        <div class="relative">
          <select class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
            <option>Date</option>
            <option>Last 7 days</option>
            <option>Last 30 days</option>
          </select>
        </div>

        <div class="relative">
          <select class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
            <option>Status</option>
            <option>Published</option>
            <option>Draft</option>
            <option>Pending</option>
          </select>
        </div>

        <span class="text-sm font-medium text-gray-700">Posts: {{ posts.length }}</span>

        <span class="text-sm text-gray-500">Last refreshed: 11 days ago</span>
        <button class="text-blue-600 hover:text-blue-800 text-sm font-semibold">Refresh</button>
      </div>

      <p class="text-gray-500 text-sm mb-4">Search term must be at least 3 characters long.</p>

      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead>
            <tr>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IMAGE</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">POST CONTENT</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">TYPE</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">DATE</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">STATUS</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-if="posts.length === 0">
              <td colspan="5" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                <div class="flex flex-col items-center justify-center py-8">
                  <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10m-8-4h.01M12 12h.01M16 12h.01M12 16h.01M16 16h.01M12 20h.01"></path>
                  </svg>
                  <p class="mt-2">No data</p>
                </div>
              </td>
            </tr>
            <tr v-for="(post, index) in posts" :key="index">
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                <img :src="post.imageUrl || 'https://placehold.co/64x64/E2E8F0/A0AEC0?text=No+Image'" alt="Post Image" class="w-16 h-16 object-cover rounded-md" />
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ post.content }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                <div class="flex items-center">
                  <span class="mr-2 text-lg">{{ post.typeIcon }}</span>
                  <span>{{ post.type }}</span>
                  <button @click="updatePost(post)" class="ml-3 text-blue-600 hover:text-blue-900 px-2 py-1 rounded-md border border-blue-200 bg-blue-50 text-xs">
                    Update
                  </button>
                </div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ post.date }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm">
                <span :class="{'text-yellow-600': post.status === 'Pending', 'text-green-600': post.status === 'Published'}">
                  {{ post.statusIcon }}
                </span>
                <span>{{ post.statusText }}</span>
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
          <button @click="nextPage" :disabled="currentPage * itemsPerPage >= posts.length" class="px-3 py-1 border border-gray-300 rounded-md bg-white hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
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
  </div>
   <AddBulkPostModal v-model="showmodal"/>
</template>

<script setup>
import { ref, computed } from 'vue';
import AddBulkPostModal from '@/components/common/AddBulkPostModal.vue';
const showmodal=ref(false);

const posts = ref([
  {
    imageUrl: '', // Placeholder, replace with actual image path or leave empty for "Image Not Available"
    content: 'test 2',
    type: 'Update',
    typeIcon: '📄', // Document icon
    date: '2024-03-20',
    status: 'Pending',
    statusIcon: '🟡', // Yellow circle for pending
    statusText: 'Post is being reviewed by Google',
  },
  {
    imageUrl: '',
    content: 'test',
    type: 'Update',
    typeIcon: '📄',
    date: '2024-03-19',
    status: 'Pending',
    statusIcon: '🟡',
    statusText: 'Post is being reviewed by Google',
  },
]);

const currentPage = ref(1);
const itemsPerPage = ref(10); // Default items per page

const totalResults = computed(() => posts.value.length);

const paginatedPosts = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value;
  const end = start + itemsPerPage.value;
  return posts.value.slice(start, end);
});

const currentPageStart = computed(() => {
  if (posts.value.length === 0) return 0;
  return (currentPage.value - 1) * itemsPerPage.value + 1;
});

const currentPageEnd = computed(() => {
  const end = currentPage.value * itemsPerPage.value;
  return Math.min(end, posts.value.length);
});

const nextPage = () => {
  if (currentPage.value * itemsPerPage.value < posts.value.length) {
    currentPage.value++;
  }
};

const prevPage = () => {
  if (currentPage.value > 1) {
    currentPage.value--;
  }
};

const updatePost = (post) => {
  alert(`Updating post: "${post.content}"`);
  // Implement actual update logic here (e.g., open a modal for editing)
};
</script>

<style scoped>
/* Add any specific styles for GBPPosts here if necessary */
</style>
