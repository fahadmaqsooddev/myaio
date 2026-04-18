<template>
  <div class="p-6">
    <div class="flex justify-between items-center mb-4">
      <div class="flex items-center space-x-4">
        <h2 class="text-2xl font-bold text-gray-900">Campaigns</h2>
      </div>

      <div class="flex items-center space-x-4">
        <button class="bg-gray-200 text-gray-800 px-3 py-1 rounded-md text-sm font-semibold hover:bg-gray-300">Global Blacklist</button>
        <button class="bg-gray-200 text-gray-800 px-3 py-1 rounded-md text-sm font-semibold hover:bg-gray-300">Manage Folders</button>
        <button class="bg-blue-600 text-white px-4 py-2 rounded-md font-semibold text-sm flex items-center" @click="showModal=true">
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
          </svg>
          Create Campaign
        </button>
        <div class="flex items-center space-x-2">
          <button class="text-gray-400 hover:text-gray-600">👍</button>
          <button class="text-gray-400 hover:text-gray-600">👎</button>
          <button class="text-gray-400 hover:text-gray-600">?</button>
        </div>
      </div>
    </div>

    <div class="flex items-center justify-between mb-6">
      <div class="flex items-center space-x-3">
        <div class="relative">
          <input
            type="text"
            v-model="searchQuery"
            placeholder="Search Campaign"
            class="block w-48 pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
          />
          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path></svg>
          </div>
        </div>

        <select v-model="selectedCampaignFilter" class="block w-auto pl-3 pr-8 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
          <option value="">Campaign</option>
          <option value="Campaign A">Campaign A</option>
          <option value="Campaign B">Campaign B</option>
        </select>

        <select v-model="selectedStatusFilter" class="block w-auto pl-3 pr-8 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
          <option value="">Status</option>
          <option value="Active">Active</option>
          <option value="Paused">Paused</option>
          <option value="Completed">Completed</option>
        </select>

        <select v-model="selectedRespRateFilter" class="block w-auto pl-3 pr-8 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
          <option value="">Resp. Rate</option>
          <option value="0-10%">0-10%</option>
          <option value="10-50%">10-50%</option>
          <option value="50%+">50%+</option>
        </select>

        <select v-model="selectedFolderFilter" class="block w-auto pl-3 pr-8 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
          <option value="">Folder</option>
          <option value="Folder 1">Folder 1</option>
          <option value="Folder 2">Folder 2</option>
        </select>

        <button class="text-blue-600 text-sm font-semibold hover:underline">More filters</button>
      </div>

      <div class="flex items-center space-x-4 text-gray-700 text-sm font-semibold">
        <span>Campaigns: {{ totalResults }} of 50</span>
        <span>Emails sent: 0 of 25K</span>
      </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead>
            <tr>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">CAMPAIGN / START DATE</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">STATUS</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">OPPORTUNITIES DISCOVERED</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">EMAILED</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">RECEIVED REPLIES</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">RESPONSE RATE</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">KEYWORDS</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-if="paginatedCampaigns.length === 0">
              <td colspan="7" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                <div class="flex flex-col items-center justify-center py-8">
                  <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10m-8-4h.01M12 12h.01M16 12h.01M12 16h.01M16 16h.01M12 20h.01"></path>
                  </svg>
                  <p class="mt-2">No data</p>
                </div>
              </td>
            </tr>
            <tr v-for="(campaign, index) in paginatedCampaigns" :key="index">
              <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-600 hover:underline cursor-pointer" @click="viewCampaignDetails(campaign)">
                <div>{{ campaign.name }}</div>
                <div class="text-xs text-gray-500">{{ campaign.startDate }}</div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm">
                <span :class="{
                  'bg-green-100 text-green-800': campaign.status === 'Active',
                  'bg-yellow-100 text-yellow-800': campaign.status === 'Paused',
                  'bg-gray-100 text-gray-800': campaign.status === 'Completed'
                }" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                  {{ campaign.status }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ campaign.opportunitiesDiscovered }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ campaign.emailed }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ campaign.receivedReplies }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ campaign.responseRate }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ campaign.keywords }}</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="mt-4 flex justify-end items-center text-sm text-gray-700">
        <div class="mr-4">
          {{ currentPageStart }}-{{ currentPageEnd }} of {{ totalResults }} results shown
        </div>
        <div class="flex items-center space-x-2">
          <button @click="prevPage" :disabled="currentPage === 1" class="px-3 py-1 border border-gray-300 rounded-md bg-white hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
            &lt;
          </button>
          <span class="px-3 py-1 border border-gray-300 rounded-md bg-white">{{ currentPage }}</span>
          <button @click="nextPage" :disabled="currentPage * itemsPerPage >= filteredCampaigns.length" class="px-3 py-1 border border-gray-300 rounded-md bg-white hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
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
  <CreateCampaignModal v-model="showModal"/>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import CreateCampaignModal from '@/components/common/CreateCampaignModal.vue';
const showModal=ref(false);
const campaigns = ref([
  // Example data (you would fetch this from an API in a real application)
  {
    name: "Winter Collection Launch",
    startDate: "2024-11-01",
    status: "Active",
    opportunitiesDiscovered: 150,
    emailed: 120,
    receivedReplies: 15,
    responseRate: "12.5%",
    keywords: "winter fashion, new arrivals",
  },
  {
    name: "Summer Sale Promotion",
    startDate: "2024-06-15",
    status: "Completed",
    opportunitiesDiscovered: 200,
    emailed: 180,
    receivedReplies: 25,
    responseRate: "13.9%",
    keywords: "summer deals, discounts",
  },
  {
    name: "Holiday Gifting Guide",
    startDate: "2024-12-01",
    status: "Paused",
    opportunitiesDiscovered: 100,
    emailed: 50,
    receivedReplies: 5,
    responseRate: "10.0%",
    keywords: "gift ideas, holiday presents",
  },
]);

const searchQuery = ref('');
const selectedCampaignFilter = ref('');
const selectedStatusFilter = ref('');
const selectedRespRateFilter = ref('');
const selectedFolderFilter = ref('');

const currentPage = ref(1);
const itemsPerPage = ref(10); // Default items per page

const filteredCampaigns = computed(() => {
  let filtered = campaigns.value;

  if (searchQuery.value) {
    const lowerCaseQuery = searchQuery.value.toLowerCase();
    filtered = filtered.filter(campaign => {
      return Object.values(campaign).some(value =>
        String(value).toLowerCase().includes(lowerCaseQuery)
      );
    });
  }

  if (selectedCampaignFilter.value) {
    filtered = filtered.filter(campaign => campaign.name === selectedCampaignFilter.value);
  }

  if (selectedStatusFilter.value) {
    filtered = filtered.filter(campaign => campaign.status === selectedStatusFilter.value);
  }

  // Simplified response rate filter for demonstration
  if (selectedRespRateFilter.value) {
    if (selectedRespRateFilter.value === '0-10%') {
      filtered = filtered.filter(campaign => parseFloat(campaign.responseRate) <= 10);
    } else if (selectedRespRateFilter.value === '10-50%') {
      filtered = filtered.filter(campaign => parseFloat(campaign.responseRate) > 10 && parseFloat(campaign.responseRate) <= 50);
    } else if (selectedRespRateFilter.value === '50%+') {
      filtered = filtered.filter(campaign => parseFloat(campaign.responseRate) > 50);
    }
  }

  if (selectedFolderFilter.value) {
    // Assuming 'folder' property exists on campaign objects if used.
    // For this example, campaigns don't have a 'folder' property, so this filter won't do anything without it.
    // filtered = filtered.filter(campaign => campaign.folder === selectedFolderFilter.value);
  }

  return filtered;
});

const totalResults = computed(() => filteredCampaigns.value.length);

const paginatedCampaigns = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value;
  const end = start + itemsPerPage.value;
  return filteredCampaigns.value.slice(start, end);
});

const currentPageStart = computed(() => {
  if (filteredCampaigns.value.length === 0) return 0;
  return (currentPage.value - 1) * itemsPerPage.value + 1;
});

const currentPageEnd = computed(() => {
  const end = currentPage.value * itemsPerPage.value;
  return Math.min(end, filteredCampaigns.value.length);
});

// Watch for changes in filtered data to reset pagination if needed
watch(filteredCampaigns, () => {
  currentPage.value = 1;
});

const nextPage = () => {
  if (currentPage.value * itemsPerPage.value < filteredCampaigns.value.length) {
    currentPage.value++;
  }
};

const prevPage = () => {
  if (currentPage.value > 1) {
    currentPage.value--;
  }
};


const viewCampaignDetails = (campaign) => {
  alert(`Viewing details for Campaign: "${campaign.name}"`);
  // Implement logic to navigate to campaign details page or open a modal
};
</script>

<style scoped>
/* Add any specific styles for Campaigns here if necessary */
</style>