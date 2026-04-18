<template>
  <div class="min-h-screen  text-white">
    <!-- Main Container -->
    <div class="max-w-7xl mx-auto p-6">
      <!-- Header Section -->
      <div class="mb-8">
        <h1 class="text-4xl font-bold mb-4">Bulk URL Analyzer</h1>
        <p class="text-gray-300 mb-6">
          The Bulk URL Analyzer quickly evaluates
          <span class="text-white font-medium">up to 5000 URLs at once</span>,
          providing essential SEO metrics.
        </p>

        <!-- Location Selector -->
        <div class="flex items-center mb-6">
          <span class="text-white font-semibold mr-3">Location:</span>
          <div class="relative">
            <button @click="showLocationDropdown = !showLocationDropdown"
              class="flex items-center bg-gray-800  rounded px-3 py-2 text-sm hover:bg-gray-700 transition-colors">
              <img :src="`https://flagcdn.com/w20/${selectedLocation.code}.png`" :alt="selectedLocation.name"
                class="w-4 h-3 mr-2 rounded-sm" />
              <span>{{ selectedLocation.name }}</span>
              <svg class="w-4 h-4 ml-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                  d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                  clip-rule="evenodd" />
              </svg>
            </button>

            <!-- Location Dropdown -->
            <div v-if="showLocationDropdown"
              class="absolute top-full left-0 mt-1 bg-gray-800 border border-gray-600 rounded shadow-lg z-50 min-w-48">
              <button v-for="location in locations" :key="location.code" @click="selectLocation(location)"
                class="flex items-center w-full px-3 py-2 text-sm hover:bg-gray-700 transition-colors">
                <img :src="`https://flagcdn.com/w20/${location.code}.png`" :alt="location.name"
                  class="w-4 h-3 mr-2 rounded-sm" />
                <span>{{ location.name }}</span>
              </button>
            </div>
          </div>
        </div>

        <!-- URL Input Area -->
        <div class="bg-white rounded-lg p-4 mb-4">
          <div class="relative">
            <textarea v-model="urls" placeholder="Enter one or multiple URLs separated by commas" rows="8"
              class="w-full resize-y text-gray-900 border-none outline-none text-sm"
              style="min-height: 200px; max-height: 400px;"></textarea>
            <div v-if="urls.trim()"
              class="absolute top-0 left-0 bg-gray-100 text-gray-500 text-xs px-2 py-1 leading-none font-mono select-none pointer-events-none">
              <div v-for="n in Math.max(8, urls.split('\n').length)" :key="n" class="h-6 flex items-center">{{ n }}
              </div>
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center justify-between">
          <button @click="analyzeUrls" :disabled="!urls.trim()"
            class="flex items-center px-6 py-3 bg-purple-600 hover:bg-purple-700 disabled:bg-gray-600 disabled:cursor-not-allowed rounded-lg font-medium transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            Analyze in bulk
          </button>

          <div class="flex items-center">
            <svg class="w-4 h-4 mr-2 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd"
                d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM6.293 6.707a1 1 0 010-1.414l3-3a1 1 0 011.414 0l3 3a1 1 0 01-1.414 1.414L11 5.414V13a1 1 0 11-2 0V5.414L7.707 6.707a1 1 0 01-1.414 0z"
                clip-rule="evenodd" />
            </svg>
            <button @click="importCsv" class="text-blue-400 hover:text-blue-300 cursor-pointer">
              Import file
            </button>
            <input ref="fileInput" type="file" accept=".csv,.txt,.xls,.xlsx" @change="handleFileImport" class="hidden" />
          </div>
        </div>
      </div>

    </div>
    <!-- Results Section -->
    <div class="bg-white py-4">
      <div class="bg-gray-100  rounded-lg overflow-hidden max-w-7xl mx-auto ">
        <!-- Search and Export Controls -->
        <div class="bg-gray-50 px-4 py-3 border-b flex items-center justify-between ">
          <div class="flex items-center space-x-4">
            <div class="relative">
              <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
              <input v-model="searchTerm" type="text" placeholder="Search"
                class="pl-10 pr-4 py-2 border border-gray-300 rounded text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500" />
            </div>
            <div class="text-sm font-bold text-gray-600">
              Total: <span class="font-bold">{{ filteredData.length }}</span>
            </div>
          </div>

          <button :disabled="data.length === 0"
            class="flex items-center px-3 py-2 border border-gray-300 rounded text-sm text-gray-700 hover:bg-gray-100 disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10" />
            </svg>
            Export
          </button>
        </div>

        <!-- Data Table -->
        <div class="overflow-x-auto ">
          <table class="w-full text-sm text-gray-900">
            <thead class="bg-gray-50 border-b ">
              <tr>
                <th v-for="column in columns" :key="column.key" @click="sort(column.key)" :class="[
                  'px-4 py-3 text-left font-bold cursor-pointer hover:bg-gray-100 transition-colors',
                  column.key === 'url' ? 'sticky left-0 bg-gray-50 z-10 min-w-64' : '',
                  column.align === 'center' ? 'text-center' : '',
                  column.align === 'right' ? 'text-right' : ''
                ]">
                  <div class="flex items-center justify-between">
                    <span v-html="column.label"></span>
                    <div class="flex flex-col ml-1">
                      <svg :class="[
                        'w-3 h-3 transition-colors',
                        sortConfig.key === column.key && sortConfig.direction === 'asc' ? 'text-gray-900' : 'text-gray-400'
                      ]" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                          d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z"
                          clip-rule="evenodd" />
                      </svg>
                      <svg :class="[
                        'w-3 h-3 transition-colors',
                        sortConfig.key === column.key && sortConfig.direction === 'desc' ? 'text-gray-900' : 'text-gray-400'
                      ]" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                          d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                          clip-rule="evenodd" />
                      </svg>
                    </div>
                  </div>
                </th>
              </tr>
            </thead>
            <tbody>
              <!-- No Data State -->
              <tr v-if="filteredData.length === 0" class="border-b">
                <td :colspan="columns.length" class="px-4 py-12 text-center text-gray-500">
                  <div class="flex flex-col items-center">
                    <svg class="w-16 h-16 text-gray-300 mb-4" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd"
                        d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
                        clip-rule="evenodd" />
                    </svg>
                    <span class="text-lg font-medium">No data</span>
                  </div>
                </td>
              </tr>

              <!-- Data Rows -->
              <tr v-for="(row, index) in filteredData" :key="index" class="border-b hover:bg-gray-50 transition-colors">
                <td class="px-4 py-3 sticky left-0 bg-white z-10 max-w-64 truncate" :title="row.url">
                  {{ row.url }}
                </td>
                <td class="px-4 py-3 text-center">{{ row.dp || '-' }}</td>
                <td class="px-4 py-3 text-center">{{ row.dr || '-' }}</td>
                <td class="px-4 py-3 text-center">{{ row.da || '-' }}</td>
                <td class="px-4 py-3 text-center">{{ row.tf || '-' }}</td>
                <td class="px-4 py-3 text-center">{{ row.cf || '-' }}</td>
                <td class="px-4 py-3 text-right">{{ formatNumber(row.organicTraffic) }}</td>
                <td class="px-4 py-3 text-right">{{ formatNumber(row.organicKeywords) }}</td>
                <td class="px-4 py-3 text-right">{{ formatNumber(row.referringDomains) }}</td>
                <td class="px-4 py-3 text-right">{{ formatNumber(row.backlinks) }}</td>
                <td class="px-4 py-3 text-right">{{ formatCurrency(row.trafficValue) }}</td>
                <td class="px-4 py-3 text-right">{{ formatNumber(row.dofollowPages) }}</td>
                <td class="px-4 py-3 text-right">{{ formatNumber(row.nofollowPages) }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'BulkUrlAnalyzer',
  data() {
    return {
      urls: '',
      searchTerm: '',
      data: [],
      sortConfig: { key: null, direction: 'asc' },
      showLocationDropdown: false,
      selectedLocation: { name: 'United States', code: 'us' },
      locations: [
        { name: 'United States', code: 'us' },
        { name: 'United Kingdom', code: 'gb' },
        { name: 'Canada', code: 'ca' },
        { name: 'Australia', code: 'au' },

      ],
      columns: [
        { key: 'url', label: 'URL', align: 'left' },
        { key: 'dp', label: 'DP', align: 'center' },
        { key: 'dr', label: 'DR', align: 'center' },
        { key: 'da', label: 'DA', align: 'center' },
        { key: 'tf', label: 'TF', align: 'center' },
        { key: 'cf', label: 'CF', align: 'center' },
        { key: 'organicTraffic', label: 'ORGANIC<br>TRAFFIC', align: 'right' },
        { key: 'organicKeywords', label: 'ORGANIC<br>KEYWORDS', align: 'right' },
        { key: 'referringDomains', label: 'REFERRING<br>DOMAINS', align: 'right' },
        { key: 'backlinks', label: 'BACKLINKS', align: 'right' },
        { key: 'trafficValue', label: 'TRAFFIC<br>VALUE', align: 'right' },
        { key: 'dofollowPages', label: 'DOFOLLOW<br>PAGES', align: 'right' },
        { key: 'nofollowPages', label: 'NOFOLLOW<br>PAGES', align: 'right' }
      ]
    }
  },
  computed: {
    filteredData() {
      if (!this.searchTerm) return this.data;
      return this.data.filter(row =>
        row.url.toLowerCase().includes(this.searchTerm.toLowerCase())
      );
    }
  },
  methods: {

    async fetchInitialData() {
      try {
        const resp = await axios.get('/api/bulk-url-analyzer');
        this.data = resp.data.data;
      } catch (err) {
        console.error('Failed to load initial data:', err);
      }
    },


    selectLocation(location) {
      this.selectedLocation = location;
      this.showLocationDropdown = false;
    },

    analyzeUrls() {
      if (!this.urls.trim()) return;

      const urlList = this.urls.split(',').map(url => url.trim()).filter(url => url);

      // Simulate API response with mock data
      this.data = urlList.map((url, index) => ({
        url: url,
        dp: Math.floor(Math.random() * 100),
        dr: Math.floor(Math.random() * 100),
        da: Math.floor(Math.random() * 100),
        tf: Math.floor(Math.random() * 100),
        cf: Math.floor(Math.random() * 100),
        organicTraffic: Math.floor(Math.random() * 100000),
        organicKeywords: Math.floor(Math.random() * 10000),
        referringDomains: Math.floor(Math.random() * 1000),
        backlinks: Math.floor(Math.random() * 50000),
        trafficValue: Math.floor(Math.random() * 10000),
        dofollowPages: Math.floor(Math.random() * 1000),
        nofollowPages: Math.floor(Math.random() * 500)
      }));
    },

    importCsv() {
      this.$refs.fileInput.click();
    },

    handleFileImport(event) {
      const file = event.target.files[0];
      if (!file) return;
      
      const fileExtension = file.name.split('.').pop().toLowerCase();
      
      if (fileExtension === 'csv' || fileExtension === 'txt') {
        // Handle CSV/TXT files
        const reader = new FileReader();
        reader.onload = (e) => {
          const content = e.target.result;
          const lines = content.split('\n');
          const urls = lines.map(line => line.trim()).filter(line => line);
          this.urls = urls.join(', ');
        };
        reader.readAsText(file);
      } else if (fileExtension === 'xls' || fileExtension === 'xlsx') {
        // Handle Excel files - show message to use CSV for now
        alert('Please convert your Excel file to CSV format for bulk analysis. Excel file processing will be available soon.');
      }
    },

    sort(key) {
      if (this.sortConfig.key === key) {
        this.sortConfig.direction = this.sortConfig.direction === 'asc' ? 'desc' : 'asc';
      } else {
        this.sortConfig.key = key;
        this.sortConfig.direction = 'asc';
      }

      this.data.sort((a, b) => {
        const aVal = a[key];
        const bVal = b[key];

        if (aVal === bVal) return 0;

        const result = aVal < bVal ? -1 : 1;
        return this.sortConfig.direction === 'asc' ? result : -result;
      });
    },

    formatNumber(num) {
      if (!num && num !== 0) return '-';
      return num.toLocaleString();
    },

    formatCurrency(num) {
      if (!num && num !== 0) return '-';
      return '$' + num.toLocaleString();
    }
  },

  mounted() {
    this.fetchInitialData();
    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
      if (!this.$el.contains(e.target)) {
        this.showLocationDropdown = false;
      }
    });
  }
}
</script>

<style scoped>
/* Custom scrollbar for webkit browsers */
.overflow-x-auto::-webkit-scrollbar {
  height: 6px;
}

.overflow-x-auto::-webkit-scrollbar-track {
  background: #f1f1f1;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
  background: #c1c1c1;
  border-radius: 3px;
}

.overflow-x-auto::-webkit-scrollbar-thumb:hover {
  background: #a8a8a8;
}

/* Ensure sticky column works properly */
table {
  border-collapse: separate;
  border-spacing: 0;
}
</style>