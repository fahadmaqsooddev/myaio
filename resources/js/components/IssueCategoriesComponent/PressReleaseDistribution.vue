<template>
  <div class="p-6">
    <div class="flex justify-between items-center mb-4">
      <div class="flex items-center space-x-4">
        <h2 class="text-2xl font-bold text-gray-900">Press Release Distribution</h2>
      </div>

      <div class="flex items-center space-x-4">
        <span class="text-gray-700 text-sm font-semibold">HyperDrive Credits: 0/10</span>
        <button class="text-gray-400 hover:text-gray-600 focus:outline-none">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
            <path d="M2 10.5a1.5 1.5 0 113 0v6a1.5 1.5 0 11-3 0v-6zM6 10.333v5.43a2 2 0 001.106 1.79l.05.025A4 4 0 008.943 18H15a2 2 0 002-2V7.833a2 2 0 00-.59-1.42l-2.066-2.065A2 2 0 0012.16 4H8.333a2 2 0 00-2 2v4.333z" />
          </svg>
        </button>
        <button class="text-gray-400 hover:text-gray-600 focus:outline-none">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 rotate-180" viewBox="0 0 20 20" fill="currentColor">
            <path d="M2 10.5a1.5 1.5 0 113 0v6a1.5 1.5 0 11-3 0v-6zM6 10.333v5.43a2 2 0 001.106 1.79l.05.025A4 4 0 008.943 18H15a2 2 0 002-2V7.833a2 2 0 00-.59-1.42l-2.066-2.065A2 2 0 0012.16 4H8.333a2 2 0 00-2 2v4.333z" />
          </svg>
        </button>
        <button class="text-gray-400 hover:text-gray-600 focus:outline-none">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-.583A3.001 3.001 0 017 8a3 3 0 014.167-2.867.5.5 0 00.045-.098l-.071-.165A1 1 0 1110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
          </svg>
        </button>
      </div>
    </div>

    <div class="flex items-center justify-between mb-6">
      <div class="relative flex-grow-0 w-64">
        <input
          type="text"
          v-model="searchQuery"
          placeholder="Press Release Distribution Search"
          class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
        />
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
          <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path></svg>
        </div>
      </div>

      <div class="flex space-x-2">
        <button class="bg-blue-600 text-white px-4 py-2 rounded-md font-semibold text-sm flex items-center" @click="showModal=true">
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
          </svg>
          Add Press Release
        </button>
      </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead>
            <tr>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">TARGET PAGE</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">TARGET KEYWORD</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">PRESS RELEASE STATUS</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ACTIONS</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-if="paginatedPressReleases.length === 0">
              <td colspan="4" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                <div class="flex flex-col items-center justify-center py-8">
                  <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10m-8-4h.01M12 12h.01M16 12h.01M12 16h.01M16 16h.01M12 20h.01"></path>
                  </svg>
                  <p class="mt-2">No press releases found.</p>
                </div>
              </td>
            </tr>
            <tr v-for="(release, index) in paginatedPressReleases" :key="index">
              <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-600 hover:underline cursor-pointer" @click="viewTargetPage(release)">
                {{ release.targetPage }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ release.targetKeyword }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm">
                <span :class="{
                  'bg-green-100 text-green-800': release.status === 'Distributed',
                  'bg-yellow-100 text-yellow-800': release.status === 'Pending',
                  'bg-red-100 text-red-800': release.status === 'Failed'
                }" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                  {{ release.status }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                <button @click="viewReleaseDetails(release)" class="text-blue-600 hover:text-blue-900 mr-2">View</button>
                <button @click="deleteRelease(release)" class="text-red-600 hover:text-red-900">Delete</button>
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
          <button @click="nextPage" :disabled="currentPage * itemsPerPage >= filteredPressReleases.length" class="px-3 py-1 border border-gray-300 rounded-md bg-white hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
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
  <PressReleaseModal v-model="showModal"/>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import PressReleaseModal from '@/components/common/PressReleaseModal.vue';
const showModal=ref(false);

const pressReleases = ref([
  {
    targetPage: "https://example.com/news/new-product-launch",
    targetKeyword: "innovative product 2024",
    status: "Distributed",
  },
  {
    targetPage: "https://example.com/company/milestone-achieved",
    targetKeyword: "company growth report",
    status: "Pending",
  },
  {
    targetPage: "https://example.com/press/partnership-announcement",
    targetKeyword: "strategic partnership",
    status: "Distributed",
  },
  {
    targetPage: "https://example.com/blog/industry-trends",
    targetKeyword: "future of tech industry",
    status: "Failed",
  },
  {
    targetPage: "https://example.com/awards/best-company",
    targetKeyword: "award winning company",
    status: "Distributed",
  },
  {
    targetPage: "https://example.com/event/webinar-series",
    targetKeyword: "free webinar registration",
    status: "Pending",
  },
]);

const searchQuery = ref('');
const currentPage = ref(1);
const itemsPerPage = ref(10); // Default items per page

const filteredPressReleases = computed(() => {
  if (!searchQuery.value) {
    return pressReleases.value;
  }
  const lowerCaseQuery = searchQuery.value.toLowerCase();
  return pressReleases.value.filter(release => {
    return Object.values(release).some(value =>
      String(value).toLowerCase().includes(lowerCaseQuery)
    );
  });
});

const totalResults = computed(() => filteredPressReleases.value.length);

const paginatedPressReleases = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value;
  const end = start + itemsPerPage.value;
  return filteredPressReleases.value.slice(start, end);
});

const currentPageStart = computed(() => {
  if (filteredPressReleases.value.length === 0) return 0;
  return (currentPage.value - 1) * itemsPerPage.value + 1;
});

const currentPageEnd = computed(() => {
  const end = currentPage.value * itemsPerPage.value;
  return Math.min(end, filteredPressReleases.value.length);
});

// Watch for changes in filtered data to reset pagination if needed
watch(filteredPressReleases, () => {
  currentPage.value = 1;
});

const nextPage = () => {
  if (currentPage.value * itemsPerPage.value < filteredPressReleases.value.length) {
    currentPage.value++;
  }
};

const prevPage = () => {
  if (currentPage.value > 1) {
    currentPage.value--;
  }
};

const addPressRelease = () => {
  console.log('Initiating Add Press Release process...');
  // Implement logic to add a new press release (e.g., open a modal form)
};

const viewTargetPage = (release) => {
  window.open(release.targetPage, '_blank');
};

const viewReleaseDetails = (release) => {
  console.log(`Viewing details for Press Release on "${release.targetPage}"`);
  // Implement logic to show more details about a specific press release
};

const deleteRelease = (release) => {
  if (confirm(`Are you sure you want to delete the Press Release for "${release.targetPage}"?`)) {
    pressReleases.value = pressReleases.value.filter(r => r !== release);
    console.log('Press Release deleted.');
  }
};
</script>

<style scoped>
/* Add any specific styles for PressReleaseDistribution here if necessary */
</style>