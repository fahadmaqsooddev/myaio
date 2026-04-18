<template>
  <div class="bg-[#0F1014] min-h-screen px-16 py-16">
    <div>
      <!-- Header -->
      <div class="mb-8">
        <h1 class="text-4xl font-bold text-white mb-4">Site Explorer</h1>
        <p class="text-gray-400 text-lg">
          Get instant insights into strengths and weaknesses of your competitor or prospective customer.
        </p>
      </div>

      <!-- Search Bar -->
      <!-- <div class="flex items-center gap-3 mb-4 w-[80%]">
        <input v-model="form.url" type="text" placeholder="Enter domain, subdomain or URL"
          class="flex-1 bg-white border-0 rounded-lg px-4 py-2 text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-0" />
        <CustomDropdown v-model="form.mode" :triggerText="form.mode" :dropdownClass="'min-w-[120px] w-full'">
          <template #content="{ close }">
            <div @click="form.mode = 'Domain'; close()"
              class="px-4 py-2 text-gray-800 hover:bg-gray-100 cursor-pointer">
              Domain
            </div>
            <div @click="form.mode = 'Subdomain'; close()"
              class="px-4 py-2 text-gray-800 hover:bg-gray-100 cursor-pointer">
              Subdomain
            </div>
            <div @click="form.mode = 'URL'; close()" class="px-4 py-2 text-gray-800 hover:bg-gray-100 cursor-pointer">
              URL
            </div>
          </template>
        </CustomDropdown>
        <CountrySelector v-model="form.country" :defaultCountry="'US'" />
        <button class="bg-[#7C3AED] text-white rounded-lg px-8 py-2.5 font-medium flex items-center gap-2">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
          </svg>
          Search
        </button>
      </div> -->

      <!-- Add Sites in Bulk -->
      <div class="flex items-center gap-2 mb-8">
        <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16">
          </path>
        </svg>
        <span class="text-blue-400 text-sm cursor-pointer" @click="showBulkModal = true">Add Sites in Bulk</span>
        <span class="bg-blue-500 text-white text-xs px-2 py-1 rounded font-medium">Pro feature</span>
      </div>

      <!-- Content Area with Tabs and Table -->
      <div class="bg-white rounded-lg overflow-hidden">
        <!-- Top Section with Filter -->
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
          <div></div>
          <div class="flex items-center gap-3">
            <CustomDropdown triggerText="Filter Project by User"
              :dropdownClass="'min-w-[200px] w-full bg-black text-white'">
              <template #trigger="{ isOpen }">
                <button type="button"
                  class="bg-gray-900 text-white px-4 py-2 rounded-lg text-sm font-medium flex items-center"
                  :class="{ 'ring-2 ring-blue-500 border-blue-500': isOpen }">
                  <span class="mr-2">Filter Project by User</span>
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                  </svg>
                </button>
              </template>

              <template #content="{ close }">
                <div v-for="user in users" :key="user.id" @click="selectUser(user); close()"
                  class="px-4 py-2 cursor-pointer text-black hover:bg-gray-100">
                  {{ user.name }}
                </div>
              </template>
            </CustomDropdown>

          </div>
        </div>

        <!-- Tabs Section -->
        <div class="flex items-center justify-between px-6 py-0 border-b border-gray-200">
          <div class="flex">
            <button class="px-0 py-4 mr-8 border-b-2 text-sm font-medium"
              :class="tab === 'saved' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500'"
              @click="switchTab('saved')">
              Saved Projects
            </button>
            <button class="px-0 py-4 mr-8 border-b-2 text-sm font-medium"
              :class="tab === 'history' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500'"
              @click="switchTab('history')">
              History
            </button>
          </div>
          <div class="flex items-center gap-3">
            <div class="relative">
              <svg class="w-4 h-4 absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
              </svg>
              <input v-model="searchQuery" @input="handleTableSearch"
                class="border border-gray-300 rounded-lg pl-10 pr-4 py-2 text-sm focus:outline-none focus:ring-0 focus:border-blue-500"
                placeholder="Search..." />
            </div>
            <div class="flex items-center gap-2 text-sm text-gray-600">
              <span>View Mode:</span>
              <CustomDropdown 
                :triggerText="viewMode === 'table' ? 'Table' : 'Detailed'"
                :dropdownClass="'min-w-[120px] w-full'"
              >
                <template #trigger="{ isOpen }">
                  <button type="button"
                    class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-0 flex items-center justify-between min-w-[100px]"
                    :class="{ 'ring-2 ring-blue-500 border-blue-500': isOpen }">
                    <span>{{ viewMode === 'table' ? 'Table' : 'Detailed' }}</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                  </button>
                </template>
                <template #content="{ close }">
                  <div @click="viewMode = 'table'; close()"
                    class="px-4 py-2 text-gray-800 hover:bg-gray-100 cursor-pointer"
                    :class="viewMode === 'table' ? 'bg-gray-100' : ''">
                    Table
                  </div>
                  <div @click="viewMode = 'detailed'; close()"
                    class="px-4 py-2 text-gray-800 hover:bg-gray-100 cursor-pointer"
                    :class="viewMode === 'detailed' ? 'bg-gray-100' : ''">
                    Detailed
                  </div>
                </template>
              </CustomDropdown>
            </div>
          </div>
        </div>

        <!-- Content Container -->
        <div class="content-container">
          <!-- Table View -->
          <div v-if="viewMode === 'table'">
            <div v-if="tab === 'saved'">
              <DataTable ref="savedDataTable" :data="rowsSaved" :columns="columns" :options="dataTableOptions"
                class="display w-full" />
            </div>
            <div v-else-if="tab === 'history'">
              <DataTable ref="historyDataTable" :data="rows" :columns="columns" :options="dataTableOptions"
                class="display w-full" />
            </div>
          </div>
          
          <!-- Detailed View -->
          <div v-else-if="viewMode === 'detailed'" class="p-6">
            <div v-if="tab === 'saved'">
              <SiteMetricsDetailedView :sites="rowsSaved" />
            </div>
            <div v-else-if="tab === 'history'">
              <SiteMetricsDetailedView :sites="rows" />
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Add Sites in Bulk Modal -->
    <AddSitesInBulkModal 
      :visible="showBulkModal"
      @close="showBulkModal = false"
      @import-sites="handleImportSites"
    />
  </div>
</template>

<script setup>
import { ref, reactive, nextTick, onMounted } from 'vue';
import CountrySelector from '@/components/common/CountrySelector.vue';
import CustomDropdown from '@/components/common/CustomDropdown.vue';
import AddSitesInBulkModal from '@/components/common/AddSitesInBulkModal.vue';
import SiteMetricsDetailedView from './SiteMetricsDetailedView.vue';
import DataTable from 'datatables.net-vue3';
import DataTablesCore from 'datatables.net-dt';

// Initialize DataTables
DataTable.use(DataTablesCore);

const tab = ref('history'); // Start with history tab as shown in image
const searchQuery = ref('');
const showBulkModal = ref(false);
const viewMode = ref('table'); // 'table' or 'detailed'

// DataTable refs
const savedDataTable = ref(null);
const historyDataTable = ref(null);

const form = reactive({
  url: '',
  mode: 'Domain',
  country: 'US'
});

const noDataSVG = `
  <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 32px 0;">
    <svg class="ant-empty-img-simple" width="64" height="41" viewBox="0 0 64 41" xmlns="http://www.w3.org/2000/svg"><g transform="translate(0 1)" fill="none" fill-rule="evenodd"><ellipse class="ant-empty-img-simple-ellipse" cx="32" cy="33" rx="32" ry="7" fill="#f3f4f6"></ellipse><g class="ant-empty-img-simple-g" fill-rule="nonzero" fill="#d1d5db"><path d="M55 12.76L44.854 1.258C44.367.474 43.656 0 42.907 0H21.093c-.749 0-1.46.474-1.947 1.257L9 12.761V22h46v-9.24z"></path><path d="M41.613 15.931c0-1.605.994-2.93 2.227-2.931H55v18.137C55 33.26 53.68 35 52.05 35h-40.1C10.32 35 9 33.259 9 31.137V13h11.16c1.233 0 2.227 1.323 2.227 2.928v.022c0 1.605 1.005 2.901 2.237 2.901h14.752c1.232 0 2.237-1.308 2.237-2.913v-.007z" class="ant-empty-img-simple-path"></path></g></g></svg>
    <div style="color: #b0b0b0; font-size: 16px; margin-top: 8px;">No data</div>
  </div>
`;

const dataTableOptions = {
  searching: true, // Enable searching but hide the search box
  dom: 'lrtip', // Remove default search box (f = filter/search)
  pageLength: 10,
  responsive: true,
  language: {
    emptyTable: noDataSVG,
    zeroRecords: noDataSVG,
    search: "",
    searchPlaceholder: "Search..."
  }
};

const columns = [
  { title: 'PROJECT', data: 'project' },
  { title: 'DP', data: 'dp' },
  { title: 'DR', data: 'dr' },
  { title: 'DA', data: 'da' },
  { title: 'BL', data: 'bl' },
  { title: 'OK', data: 'ok' },
  { title: 'OT', data: 'ot' },
  { title: 'PK', data: 'pk' },
  { title: 'PT', data: 'pt' },
];

const rows = ref([
  { 
    project: 'myaio.com', 
    dp: 19, 
    dr: 73, 
    da: 15, 
    bl: '13.7K', 
    ok: '2', 
    ot: '15', 
    pk: '0', 
    pt: '0',
    country: 'AU',
    countryName: 'Australia',
    refDomains: 940,
    orgKeywords: 2,
    orgTraffic: 15,
    paidKeywords: 0,
    paidTraffic: 0
  },
  { 
    project: 'myaio.com', 
    dp: 19, 
    dr: 73, 
    da: 15, 
    bl: '13.7K', 
    ok: '0', 
    ot: '0', 
    pk: '0', 
    pt: '0',
    country: 'AR',
    countryName: 'Argentina',
    refDomains: 940,
    orgKeywords: 0,
    orgTraffic: 0,
    paidKeywords: 0,
    paidTraffic: 0
  },
  { 
    project: 'myaio.com', 
    dp: 19, 
    dr: 73, 
    da: 15, 
    bl: '13.7K', 
    ok: '5', 
    ot: '25', 
    pk: '2', 
    pt: '8',
    country: 'US',
    countryName: 'United States',
    refDomains: 940,
    orgKeywords: 5,
    orgTraffic: 25,
    paidKeywords: 2,
    paidTraffic: 8
  },
  { 
    project: 'example.com', 
    dp: 2, 
    dr: 5, 
    da: 3, 
    bl: '10', 
    ok: '15', 
    ot: '20', 
    pk: '5', 
    pt: '8',
    country: 'US',
    countryName: 'United States',
    refDomains: 150,
    orgKeywords: 15,
    orgTraffic: 20,
    paidKeywords: 5,
    paidTraffic: 8
  },
  { 
    project: 'test.com', 
    dp: 3, 
    dr: 2, 
    da: 4, 
    bl: '5', 
    ok: '12', 
    ot: '18', 
    pk: '7', 
    pt: '9',
    country: 'CA',
    countryName: 'Canada',
    refDomains: 80,
    orgKeywords: 12,
    orgTraffic: 18,
    paidKeywords: 7,
    paidTraffic: 9
  },
]);

const rowsSaved = ref([

]);

// Methods
const handleTableSearch = () => {
  // Add small delay to ensure DataTable is ready
  setTimeout(() => {
    const activeTable = getCurrentDataTable();
    if (activeTable?.dt) {
      try {
        activeTable.dt.search(searchQuery.value).draw();
        console.log('Search applied:', searchQuery.value);
      } catch (error) {
        console.error('Search error:', error);
      }
    } else {
      console.log('DataTable not ready yet');
    }
  }, 100);
};

const getCurrentDataTable = () => {
  return tab.value === 'saved' ? savedDataTable.value : historyDataTable.value;
};

const switchTab = (newTab) => {
  tab.value = newTab;
  // Clear search when switching tabs
  searchQuery.value = '';

  // Clear search in DataTable after tab switch
  nextTick(() => {
    setTimeout(() => {
      const activeTable = getCurrentDataTable();
      if (activeTable?.dt) {
        try {
          activeTable.dt.search('').draw();
        } catch (error) {
          console.error('Clear search error:', error);
        }
      }
    }, 100);
  });
};

// Debug function to check DataTable status
const checkDataTableStatus = () => {
  console.log('Current tab:', tab.value);
  console.log('savedDataTable:', savedDataTable.value);
  console.log('historyDataTable:', historyDataTable.value);

  const activeTable = getCurrentDataTable();
  console.log('Active table:', activeTable);
  console.log('Active table dt:', activeTable?.dt);
};

onMounted(() => {
  // Check DataTable status after mount
  setTimeout(checkDataTableStatus, 1000);
});

const users = ref([
  { id: 1, name: 'Smith' },
  { id: 2, name: 'John' },
  { id: 3, name: 'Tracy' },
]);

// Helper function to get country name from country code
const getCountryName = (countryCode) => {
  const countries = {
    'US': 'United States',
    'AU': 'Australia',
    'AR': 'Argentina',
    'CA': 'Canada',
    'GB': 'United Kingdom',
    'DE': 'Germany',
    'FR': 'France',
    'ES': 'Spain',
    'IT': 'Italy',
    'BR': 'Brazil',
    'IN': 'India'
  };
  return countries[countryCode] || 'Unknown';
};

// Handle user selection
const selectUser = (user) => {
  console.log('Selected user:', user);
  // Add your logic here to filter by user
};

// Handle bulk import sites
const handleImportSites = (data) => {
  console.log('Importing sites:', data);
  // Here you can add your logic to handle the imported sites
  // For example, add them to the table data, make API calls, etc.
  
  // Example: Add imported sites to the table
  const newSites = data.urls.map(url => ({
    project: url,
    dp: '-',
    dr: '-',
    da: '-',
    bl: '-',
    ok: '-',
    ot: '-',
    pk: '-',
    pt: '-',
    country: data.country,
    countryName: getCountryName(data.country),
    refDomains: '-',
    orgKeywords: '-',
    orgTraffic: '-',
    paidKeywords: '-',
    paidTraffic: '-'
  }));
  
  // Add to the appropriate tab data
  if (data.markAsSavedProjects) {
    rowsSaved.value.push(...newSites);
  } else {
    rows.value.push(...newSites);
  }
  
  // Show success message or handle as needed
  console.log(`Successfully imported ${data.urls.length} sites`);
};
</script>
