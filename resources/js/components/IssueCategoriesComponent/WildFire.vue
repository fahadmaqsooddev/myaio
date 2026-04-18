<template>
  <div class="p-6">
    <div class="flex justify-between items-center mb-4">
      <h2 class="text-2xl font-bold text-gray-900">WILDFIRE</h2>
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
    <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200 mb-6">
      <div class="flex items-center justify-between mb-4">
        <div class="flex items-center space-x-2">
          <h3 class="text-lg font-semibold text-gray-900">Pending Outlink Requests</h3>
          <div class="relative flex-grow-0 w-48">
            <input
              type="text"
              v-model="pendingOutlinksSearchQuery"
              placeholder="Search"
              class="block w-full pl-8 pr-3 py-1 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
            />
            <div class="absolute inset-y-0 left-0 pl-2 flex items-center pointer-events-none">
              <svg class="h-4 w-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path></svg>
            </div>
          </div>
        </div>
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead>
            <tr>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">STATUS</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">TARGET PAGE</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">DOMAIN POWER</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ORGANIC TRAFFIC</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ADDED ON</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-if="paginatedPendingOutlinks.length === 0">
              <td colspan="5" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                <div class="flex flex-col items-center justify-center py-8">
                  <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10m-8-4h.01M12 12h.01M16 12h.01M12 16h.01M16 16h.01M12 20h.01"></path>
                  </svg>
                  <p class="mt-2">No pending outlink requests found.</p>
                </div>
              </td>
            </tr>
            <tr v-for="(request, index) in paginatedPendingOutlinks" :key="index">
              <td class="px-6 py-4 whitespace-nowrap text-sm">
                <span :class="{
                  'bg-yellow-100 text-yellow-800': request.status === 'Pending',
                  'bg-green-100 text-green-800': request.status === 'Approved',
                  'bg-red-100 text-red-800': request.status === 'Rejected'
                }" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                  {{ request.status }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-600 hover:underline cursor-pointer">
                {{ request.targetPage }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ request.domainPower }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ request.organicTraffic }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ request.addedOn }}</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="mt-4 flex justify-between items-center text-sm text-gray-700">
        <div>
          Showing {{ currentPagePendingOutlinksStart }}-{{ currentPagePendingOutlinksEnd }} of {{ totalPendingOutlinksResults }} items
        </div>
        <div class="flex items-center space-x-2">
          <button @click="prevPendingOutlinksPage" :disabled="currentPendingOutlinksPage === 1" class="px-3 py-1 border border-gray-300 rounded-md bg-white hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
            &lt;
          </button>
          <span class="px-3 py-1 border border-gray-300 rounded-md bg-white">{{ currentPendingOutlinksPage }}</span>
          <button @click="nextPendingOutlinksPage" :disabled="currentPendingOutlinksPage * itemsPerPagePendingOutlinks >= filteredPendingOutlinks.length" class="px-3 py-1 border border-gray-300 rounded-md bg-white hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
            &gt;
          </button>
          <div class="relative">
            <select v-model="itemsPerPagePendingOutlinks" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
              <option value="10">10 / page</option>
              <option value="25">25 / page</option>
              <option value="50">50 / page</option>
            </select>
          </div>
        </div>
      </div>
    </div>
    <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200 mb-6">
      <div class="flex items-center justify-between mb-4">
        <div class="flex items-center space-x-2">
          <h3 class="text-lg font-semibold text-gray-900">Backlinks to abc.com</h3>
          <div class="relative flex-grow-0 w-48">
            <input
              type="text"
              v-model="backlinksSearchQuery"
              placeholder="Search"
              class="block w-full pl-8 pr-3 py-1 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
            />
            <div class="absolute inset-y-0 left-0 pl-2 flex items-center pointer-events-none">
              <svg class="h-4 w-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path></svg>
            </div>
          </div>
        </div>
        <p class="text-red-500 text-sm font-semibold">
          To receive backlinks, you need to add at least 2 outlinks first <span class="text-orange-500 ml-2">2:1 ratio required</span>
        </p>
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead>
            <tr>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">STATUS</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">REFERRING PAGE</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">DOMAIN POWER</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ORGANIC TRAFFIC</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">TOPICALITY</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ADDED ON</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-if="paginatedBacklinks.length === 0">
              <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                <div class="flex flex-col items-center justify-center py-8">
                  <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10m-8-4h.01M12 12h.01M16 12h.01M12 16h.01M16 16h.01M12 20h.01"></path>
                  </svg>
                  <p class="mt-2">No backlinks found.</p>
                </div>
              </td>
            </tr>
            <tr v-for="(backlink, index) in paginatedBacklinks" :key="index">
              <td class="px-6 py-4 whitespace-nowrap text-sm">
                <span :class="{
                  'bg-green-100 text-green-800': backlink.status === 'Request',
                  'bg-yellow-100 text-yellow-800': backlink.status === 'Pending',
                  'bg-red-100 text-red-800': backlink.status === 'Rejected'
                }" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                  {{ backlink.status }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-600 hover:underline cursor-pointer">
                {{ backlink.referringPage }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ backlink.domainPower }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ backlink.organicTraffic }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ backlink.topicality }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ backlink.addedOn }}</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="mt-4 flex justify-between items-center text-sm text-gray-700">
        <div>
          Showing {{ currentPageBacklinksStart }}-{{ currentPageBacklinksEnd }} of {{ totalBacklinksResults }} items
        </div>
        <div class="flex items-center space-x-2">
          <button @click="prevBacklinksPage" :disabled="currentBacklinksPage === 1" class="px-3 py-1 border border-gray-300 rounded-md bg-white hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
            &lt;
          </button>
          <span class="px-3 py-1 border border-gray-300 rounded-md bg-white">{{ currentBacklinksPage }}</span>
          <button @click="nextBacklinksPage" :disabled="currentBacklinksPage * itemsPerPageBacklinks >= filteredBacklinks.length" class="px-3 py-1 border border-gray-300 rounded-md bg-white hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
            &gt;
          </button>
          <div class="relative">
            <select v-model="itemsPerPageBacklinks" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
              <option value="10">10 / page</option>
              <option value="25">25 / page</option>
              <option value="50">50 / page</option>
            </select>
          </div>
        </div>
      </div>
    </div>

    

    <div class="bg-white rounded-lg shadow-md p-6 border border-gray-200">
      <div class="flex items-center justify-between mb-4">
        <div class="flex items-center space-x-2">
          <h3 class="text-lg font-semibold text-gray-900">Outlinks from abc.com</h3>
          <div class="relative flex-grow-0 w-48">
            <input
              type="text"
              v-model="outlinksSearchQuery"
              placeholder="Search"
              class="block w-full pl-8 pr-3 py-1 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
            />
            <div class="absolute inset-y-0 left-0 pl-2 flex items-center pointer-events-none">
              <svg class="h-4 w-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path></svg>
            </div>
          </div>
        </div>
        
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead>
            <tr>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">STATUS</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">TARGET PAGE</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">REFERRING PAGE</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">DOMAIN POWER</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ORGANIC TRAFFIC</th>
              <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ADDED ON</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-if="paginatedOutlinks.length === 0">
              <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                <div class="flex flex-col items-center justify-center py-8">
                  <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10m-8-4h.01M12 12h.01M16 12h.01M12 16h.01M16 16h.01M12 20h.01"></path>
                  </svg>
                  <p class="mt-2">No outlinks found.</p>
                </div>
              </td>
            </tr>
            <tr v-for="(outlink, index) in paginatedOutlinks" :key="index">
              <td class="px-6 py-4 whitespace-nowrap text-sm">
                <span :class="{
                  'bg-green-100 text-green-800': outlink.status === 'Approve',
                  'bg-yellow-100 text-yellow-800': outlink.status === 'Pending',
                  'bg-red-100 text-red-800': outlink.status === 'Rejected'
                }" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full">
                  {{ outlink.status }}
                </span>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-blue-600 hover:underline cursor-pointer" @click="viewTargetPage(outlink)">
                {{ outlink.targetPage }}
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ outlink.referringPage }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ outlink.domainPower }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ outlink.organicTraffic }}</td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ outlink.addedOn }}</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="mt-4 flex justify-between items-center text-sm text-gray-700">
        <div>
          Showing {{ currentPageOutlinksStart }}-{{ currentPageOutlinksEnd }} of {{ totalOutlinksResults }} items
        </div>
        <div class="flex items-center space-x-2">
          <button @click="prevOutlinksPage" :disabled="currentOutlinksPage === 1" class="px-3 py-1 border border-gray-300 rounded-md bg-white hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
            &lt;
          </button>
          <span class="px-3 py-1 border border-gray-300 rounded-md bg-white">{{ currentOutlinksPage }}</span>
          <button @click="nextOutlinksPage" :disabled="currentOutlinksPage * itemsPerPageOutlinks >= filteredOutlinks.length" class="px-3 py-1 border border-gray-300 rounded-md bg-white hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed">
            &gt;
          </button>
          <div class="relative">
            <select v-model="itemsPerPageOutlinks" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
              <option value="10">10 / page</option>
              <option value="25">25 / page</option>
              <option value="50">50 / page</option>
            </select>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';

// Backlinks Data and Pagination
const backlinks = ref([
  {
    status: "Request",
    referringPage: "secondskinoveralls.com",
    domainPower: "29 (-37 vs you)",
    organicTraffic: 897,
    topicality: "38.81%",
    addedOn: "-",
  },
  {
    status: "Request",
    referringPage: "tenxpr.com",
    domainPower: "17 (-49 vs you)",
    organicTraffic: 53,
    topicality: "34.02%",
    addedOn: "-",
  },
  {
    status: "Request",
    referringPage: "brightvaluedental.com",
    domainPower: "31 (-35 vs you)",
    organicTraffic: 369,
    topicality: "33.78%",
    addedOn: "-",
  },
  {
    status: "Request",
    referringPage: "weare.therealtvreams.com",
    domainPower: "8 (-58 vs you)",
    organicTraffic: 0,
    topicality: "32.76%",
    addedOn: "-",
  },
  {
    status: "Request",
    referringPage: "www.rouge-vegas.com",
    domainPower: "-",
    organicTraffic: 730,
    topicality: "32.41%",
    addedOn: "-",
  },
  {
    status: "Request",
    referringPage: "shop.bytevault.co.in",
    domainPower: "5 (-61 vs you)",
    organicTraffic: 0,
    topicality: "32.2%",
    addedOn: "-",
  },
  {
    status: "Request",
    referringPage: "crtvtyvideo.com",
    domainPower: "1 (-65 vs you)",
    organicTraffic: 0,
    topicality: "31.97%",
    addedOn: "-",
  },
  {
    status: "Request",
    referringPage: "bettoredge.com",
    domainPower: "45 (-21 vs you)",
    organicTraffic: 12294,
    topicality: "31.44%",
    addedOn: "-",
  },
  {
    status: "Request",
    referringPage: "instoremag.com",
    domainPower: "36 (-30 vs you)",
    organicTraffic: 1372,
    topicality: "31.37%",
    addedOn: "-",
  },
  {
    status: "Request",
    referringPage: "chelseapatriciaphoto.com",
    domainPower: "9 (-57 vs you)",
    organicTraffic: 1,
    topicality: "31.21%",
    addedOn: "-",
  },
]);

const backlinksSearchQuery = ref('');
const currentBacklinksPage = ref(1);
const itemsPerPageBacklinks = ref(10);

const filteredBacklinks = computed(() => {
  if (!backlinksSearchQuery.value) {
    return backlinks.value;
  }
  const lowerCaseQuery = backlinksSearchQuery.value.toLowerCase();
  return backlinks.value.filter(backlink => {
    return Object.values(backlink).some(value =>
      String(value).toLowerCase().includes(lowerCaseQuery)
    );
  });
});

const totalBacklinksResults = computed(() => filteredBacklinks.value.length);

const paginatedBacklinks = computed(() => {
  const start = (currentBacklinksPage.value - 1) * itemsPerPageBacklinks.value;
  const end = start + itemsPerPageBacklinks.value;
  return filteredBacklinks.value.slice(start, end);
});

const currentPageBacklinksStart = computed(() => {
  if (filteredBacklinks.value.length === 0) return 0;
  return (currentBacklinksPage.value - 1) * itemsPerPageBacklinks.value + 1;
});

const currentPageBacklinksEnd = computed(() => {
  const end = currentBacklinksPage.value * itemsPerPageBacklinks.value;
  return Math.min(end, filteredBacklinks.value.length);
});

watch(filteredBacklinks, () => {
  currentBacklinksPage.value = 1;
});

const nextBacklinksPage = () => {
  if (currentBacklinksPage.value * itemsPerPageBacklinks.value < filteredBacklinks.value.length) {
    currentBacklinksPage.value++;
  }
};

const prevBacklinksPage = () => {
  if (currentBacklinksPage.value > 1) {
    currentBacklinksPage.value--;
  }
};

// Pending Outlink Requests Data and Pagination (New)
const pendingOutlinks = ref([
  {
    status: "Pending",
    targetPage: "pending-example1.com",
    domainPower: "15 (-50 vs you)",
    organicTraffic: 100,
    addedOn: "2023-01-15",
  },
  {
    status: "Pending",
    targetPage: "pending-example2.com",
    domainPower: "20 (-40 vs you)",
    organicTraffic: 250,
    addedOn: "2023-01-20",
  },
   {
    status: "Pending",
    targetPage: "pending-example3.com",
    domainPower: "12 (-55 vs you)",
    organicTraffic: 50,
    addedOn: "2023-01-22",
  },
]);

const pendingOutlinksSearchQuery = ref('');
const currentPendingOutlinksPage = ref(1);
const itemsPerPagePendingOutlinks = ref(10);

const filteredPendingOutlinks = computed(() => {
  if (!pendingOutlinksSearchQuery.value) {
    return pendingOutlinks.value;
  }
  const lowerCaseQuery = pendingOutlinksSearchQuery.value.toLowerCase();
  return pendingOutlinks.value.filter(request => {
    return Object.values(request).some(value =>
      String(value).toLowerCase().includes(lowerCaseQuery)
    );
  });
});

const totalPendingOutlinksResults = computed(() => filteredPendingOutlinks.value.length);

const paginatedPendingOutlinks = computed(() => {
  const start = (currentPendingOutlinksPage.value - 1) * itemsPerPagePendingOutlinks.value;
  const end = start + itemsPerPagePendingOutlinks.value;
  return filteredPendingOutlinks.value.slice(start, end);
});

const currentPagePendingOutlinksStart = computed(() => {
  if (filteredPendingOutlinks.value.length === 0) return 0;
  return (currentPendingOutlinksPage.value - 1) * itemsPerPagePendingOutlinks.value + 1;
});

const currentPagePendingOutlinksEnd = computed(() => {
  const end = currentPendingOutlinksPage.value * itemsPerPagePendingOutlinks.value;
  return Math.min(end, filteredPendingOutlinks.value.length);
});

watch(filteredPendingOutlinks, () => {
  currentPendingOutlinksPage.value = 1;
});

const nextPendingOutlinksPage = () => {
  if (currentPendingOutlinksPage.value * itemsPerPagePendingOutlinks.value < filteredPendingOutlinks.value.length) {
    currentPendingOutlinksPage.value++;
  }
};

const prevPendingOutlinksPage = () => {
  if (currentPendingOutlinksPage.value > 1) {
    currentPendingOutlinksPage.value--;
  }
};


// Outlinks Data and Pagination
const outlinks = ref([
  {
    status: "Approve",
    targetPage: "package-custom.com",
    referringPage: "-",
    domainPower: "11 (-66 vs you)",
    organicTraffic: 4,
    addedOn: "-",
  },
  {
    status: "Approve",
    targetPage: "thrive3pi.com",
    referringPage: "-",
    domainPower: "22 (-55 vs you)",
    organicTraffic: 80,
    addedOn: "-",
  },
  {
    status: "Approve",
    targetPage: "jagalliance.com",
    referringPage: "-",
    domainPower: "18 (-59 vs you)",
    organicTraffic: 16,
    addedOn: "-",
  },
  {
    status: "Approve",
    targetPage: "graphicartsupplyinc.com",
    referringPage: "-",
    domainPower: "17 (-60 vs you)",
    organicTraffic: 24,
    addedOn: "-",
  },
  {
    status: "Approve",
    targetPage: "upstateprep.com",
    referringPage: "-",
    domainPower: "17 (-60 vs you)",
    organicTraffic: 23,
    addedOn: "-",
  },
  {
    status: "Approve",
    targetPage: "vcqcru.com",
    referringPage: "-",
    domainPower: "28 (-49 vs you)",
    organicTraffic: 299,
    addedOn: "-",
  },
  {
    status: "Approve",
    targetPage: "www.gsmartpro.com",
    referringPage: "-",
    domainPower: "-",
    organicTraffic: 0,
    addedOn: "-",
  },
  {
    status: "Approve",
    targetPage: "packprofulfillment.co.uk",
    referringPage: "-",
    domainPower: "20 (-57 vs you)",
    organicTraffic: 30,
    addedOn: "-",
  },
  {
    status: "Approve",
    targetPage: "iansbox.com",
    referringPage: "-",
    domainPower: "33 (-44 vs you)",
    organicTraffic: 642,
    addedOn: "-",
  },
  {
    status: "Approve",
    targetPage: "www.tgwireless.com",
    referringPage: "-",
    domainPower: "39 (-38 vs you)",
    organicTraffic: 1822,
    addedOn: "-",
  },
]);

const outlinksSearchQuery = ref('');
const currentOutlinksPage = ref(1);
const itemsPerPageOutlinks = ref(10);

const filteredOutlinks = computed(() => {
  if (!outlinksSearchQuery.value) {
    return outlinks.value;
  }
  const lowerCaseQuery = outlinksSearchQuery.value.toLowerCase();
  return outlinks.value.filter(outlink => {
    return Object.values(outlink).some(value =>
      String(value).toLowerCase().includes(lowerCaseQuery)
    );
  });
});

const totalOutlinksResults = computed(() => filteredOutlinks.value.length);

const paginatedOutlinks = computed(() => {
  const start = (currentOutlinksPage.value - 1) * itemsPerPageOutlinks.value;
  const end = start + itemsPerPageOutlinks.value;
  return filteredOutlinks.value.slice(start, end);
});

const currentPageOutlinksStart = computed(() => {
  if (filteredOutlinks.value.length === 0) return 0;
  return (currentOutlinksPage.value - 1) * itemsPerPageOutlinks.value + 1;
});

const currentPageOutlinksEnd = computed(() => {
  const end = currentOutlinksPage.value * itemsPerPageOutlinks.value;
  return Math.min(end, filteredOutlinks.value.length);
});

watch(filteredOutlinks, () => {
  currentOutlinksPage.value = 1;
});

const nextOutlinksPage = () => {
  if (currentOutlinksPage.value * itemsPerPageOutlinks.value < filteredOutlinks.value.length) {
    currentOutlinksPage.value++;
  }
};

const prevOutlinksPage = () => {
  if (currentOutlinksPage.value > 1) {
    currentOutlinksPage.value--;
  }
};

const viewTargetPage = (item) => {
  // Assuming targetPage is a URL, open it in a new tab
  window.open(`https://${item.targetPage}`, '_blank');
};
</script>

<style scoped>
/* Add any specific styles for Wildfire here if necessary */
</style>