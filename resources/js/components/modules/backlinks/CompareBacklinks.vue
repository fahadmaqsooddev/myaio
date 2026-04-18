<template>
  <div>
    <div v-if="!selectedRow">
      <!-- Original list/table view code here -->
      <div class=" max-w-4xl mx-auto  text-white">
        <!-- Header Section -->
        <div class="px-8 py-12">
          <h1 class="text-4xl font-bold mb-4">Backlink Profile Comparison</h1>
          <p class="text-gray-300 text-lg mb-8 max-w-2xl">
            Compare your backlink profile with up to 6 competitors using metrics like DA, PA,
            total linking pages, and more.
          </p>

          <!-- Form Section -->
          <div class="max-w-4xl space-y-4">
            <!-- Primary Website Input -->
            <div class="flex items-center gap-4">
              <button class="w-8 h-8 bg-gray-700 rounded-full flex items-center justify-center">
                <span class="text-gray-400">−</span>
              </button>
              <input v-model="primaryWebsite.url" type="text" placeholder="Enter a primary website"
                class="flex-1 bg-gray-800 text-white px-4 py-2 rounded border-none outline-none focus:border-none focus:outline-none focus:ring-0 appearance-none" />
              <select v-model="primaryWebsite.type"
                class="bg-gray-800 text-white px-4 py-2 rounded border-none outline-none focus:border-none focus:outline-none focus:ring-0 appearance-none">
                <option value="domain">Domain</option>
                <option value="page">Page</option>
                <option value="subdomain">Subdomain</option>
              </select>
            </div>

            <!-- Competitor Website Inputs -->
            <div v-for="(competitor, index) in competitors" :key="index" class="flex items-center gap-4">
              <button @click="removeCompetitor(index)"
                class="w-8 h-8 bg-gray-700 rounded-full flex items-center justify-center hover:bg-gray-600 transition-colors">
                <span class="text-gray-400">−</span>
              </button>
              <input v-model="competitor.url" type="text" placeholder="Enter a competitor"
                class="flex-1 bg-gray-800 text-white px-4 py-2 rounded border-none outline-none focus:border-none focus:outline-none focus:ring-0 appearance-none" />
              <select v-model="competitor.type"
                class="bg-gray-800 text-white px-4 py-2 rounded border-none outline-none focus:border-none focus:outline-none focus:ring-0 appearance-none">
                <option value="domain">Domain</option>
                <option value="page">Page</option>
                <option value="subdomain">Subdomain</option>
              </select>
            </div>

            <!-- Add Another Site Button -->
            <div v-if="competitors.length < 6" class="pt-2">
              <button @click="addCompetitor"
                class="flex items-center gap-2 text-blue-400 hover:text-blue-300 transition-colors">
                <span class="w-8 h-8 bg-gray-700 rounded-full flex items-center justify-center text-sm ">+</span>
                Add another site
              </button>
            </div>

            <!-- Analyze Button -->
            <div class="py-6">
              <button @click="analyzeLinks"
                class="bg-purple-500 hover:bg-purple-700 text-white px-8 py-3 rounded-lg font-semibold transition-colors">
                Analyze Links
              </button>
            </div>
          </div>
        </div>
      </div>
      <!-- Results Section -->
      <div class="bg-gray-100 min-h-96 px-8 py-8">
        <div class="bg-white rounded-lg shadow-sm overflow-hidden max-w-6xl mx-auto mt-[-80px]">
          <!-- Search Bar -->
          <div class="px-6 ">
            <div class="relative">
              <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
              </svg>
              <input v-model="searchQuery" type="text" placeholder="Search..."
                class="w-full pl-10 pr-4 py-3 bg-transparent border-none outline-none focus:border-none focus:outline-none focus:ring-0 appearance-none" />
            </div>
          </div>

          <!-- Table Header -->
          <div class="bg-gray-50 border-b border-gray-200">
            <div class="grid grid-cols-4 gap-4 px-6 py-3 text-sm font-bold text-gray-700 uppercase tracking-wide">
              <div class="flex items-center gap-2 cursor-pointer hover:text-gray-900">
                PRIMARY WEBSITE
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
              </div>
              <div>COMPETITOR WEBSITES</div>
              <div class="flex items-center gap-2 cursor-pointer hover:text-gray-900">
                SEARCHED ON
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
              </div>
            </div>
          </div>

          <!-- Data Rows -->
          <div v-if="filteredResults.length" class="divide-y divide-gray-200">
            <div v-for="(row, i) in filteredResults" :key="i" class="grid grid-cols-4 gap-4 px-6 py-4 text-sm items-start relative group">
              <div>
                <a :href="`https://${row.primaryWebsite}`" class="text-blue-600 hover:underline" target="_blank">{{ row.primaryWebsite }}</a>
              </div>

              <div class="space-y-1 list-disc list-inside">
                <div v-for="c in row.competitorWebsites" :key="c">{{ c }}</div>
              </div>

              <div>
                <div>{{ row.searchedOn.date }}</div>
                <div class="text-gray-400 text-xs mt-0.5">{{ row.searchedOn.time }}</div>
              </div>

              <div class="flex justify-end items-center space-x-2 relative">
                <button class="text-blue-600 hover:text-blue-800 border border-gray-300 px-2 py-1 rounded text-xs" @click="handleView(row)">
                  View
                </button>
                <button @click="toggleMenu(i)" class="text-gray-400 hover:text-gray-600 p-1 focus:outline-none">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="12" cy="5" r="1.5"/>
                    <circle cx="12" cy="12" r="1.5"/>
                    <circle cx="12" cy="19" r="1.5"/>
                  </svg>
                </button>
                <div v-if="menuOpenIndex === i" class="absolute right-0 top-8 z-10 bg-white border rounded shadow-md min-w-[100px]">
                  <button @click="removeResult(i); closeMenu()" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">Remove</button>
                </div>
              </div>
            </div>
          </div>

          <!-- No Data State -->
          <div v-if="!filteredResults.length" class="flex flex-col items-center justify-center py-8">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
              <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                </path>
              </svg>
            </div>
            <p class="text-gray-500 text-lg">No data</p>
          </div>
        </div>
      </div>
    </div>
    <div v-else>
      <DetailedBacklinkView :row="selectedRow" @back="handleBack" />
    </div>
  </div>
</template>

<script>
import axios from 'axios'
import { computed, onMounted, ref } from 'vue'
import DetailedBacklinkView from './DetailedBacklinkView.vue'

export default {
  name: 'BacklinkProfileComparison',
  components: { DetailedBacklinkView },
  setup() {
    const searchQuery = ref('')
    const results = ref([])
    const menuOpenIndex = ref(null)
    const selectedRow = ref(null)

    const fetchData = async () => {
      try {
        const resp = await axios.get('/api/backlinks/backlink-profile-analysis')
        results.value = resp.data.data.results
      } catch (err) {
        console.error('Failed to load comparison data', err)
      }
    }

    const filteredResults = computed(() => {
      if (!searchQuery.value) return results.value
      return results.value.filter(r =>
        r.primaryWebsite.toLowerCase().includes(searchQuery.value.toLowerCase())
      )
    })

    const primaryWebsite = ref({
      url: '',
      type: 'domain'
    })

    const competitors = ref([
      { url: '', type: 'domain' },
      { url: '', type: 'domain' }
    ])

    const addCompetitor = () => {
      if (competitors.value.length < 6) {
        competitors.value.push({ url: '', type: 'domain' })
      }
    }

    const removeCompetitor = (index) => {
      if (competitors.value.length > 1) {
        competitors.value.splice(index, 1)
      }
    }

    const analyzeLinks = () => {
      console.log('Analyzing backlink profiles:', {
        primary: primaryWebsite.value,
        competitors: competitors.value.filter(comp => comp.url.trim() !== '')
      })
      // Here you would typically make an API call to analyze the backlink profiles
    }

    const removeResult = (index) => {
      results.value.splice(index, 1)
    }

    const toggleMenu = (index) => {
      menuOpenIndex.value = menuOpenIndex.value === index ? null : index
    }

    const closeMenu = () => {
      menuOpenIndex.value = null
    }

    const handleView = (row) => {
      selectedRow.value = row
    }

    const handleBack = () => {
      selectedRow.value = null
    }

    onMounted(fetchData)

    return {
      searchQuery,
      primaryWebsite,
      competitors,
      addCompetitor,
      removeCompetitor,
      analyzeLinks,
      results,
      filteredResults,
      menuOpenIndex,
      toggleMenu,
      closeMenu,
      removeResult,
      selectedRow,
      handleView,
      handleBack
    }
  }
}
</script>