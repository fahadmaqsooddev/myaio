<template>
  <div class="relative min-h-screen font-sans text-sm">
    <!-- Google Map as background -->
    <div id="background-map" class="fixed inset-0 w-full h-full z-0 pointer-events-none"></div>
    <!-- Overlay to fade the map -->
    <div id="background-map-overlay" class="fixed inset-0 w-full h-full z-0 pointer-events-none"></div>

    <!-- All content above map -->
    <div class="relative z-10">
      <!-- You can add as much content here as you want, all will appear above the map -->
      <div class="max-w-2xl px-10 pt-10">
        <!-- Card: Title + Search -->
        <div class="p-8 mb-8 bg-white bg-opacity-90 rounded-2xl shadow-lg">
          <h1 class="text-2xl font-semibold mb-2">Manage your local business</h1>
          <p class="text-gray-600 mb-6">
            Research reveals that appearing in Google Maps is the #1 best return on your SEO investment.
          </p>
          <label class="flex items-center text-gray-700 mb-2">
            Search area:
            <select class="border border-gray-300 rounded-md mx-3 py-2 text-sm">
              <option selected>United States</option>
            </select>
          </label>
          <div class="flex flex-wrap items-center gap-4 mb-4">
            <div class="flex gap-4 text-gray-700 text-sm">
              <label class="flex items-center gap-1 cursor-pointer">
                <input type="radio" name="searchType" value="businessName" v-model="searchType" />
                Business Name
              </label>
              <label class="flex items-center gap-1 cursor-pointer">
                <input type="radio" name="searchType" value="placeId" v-model="searchType" />
                Place ID
              </label>
              <label class="flex items-center gap-1 cursor-pointer">
                <input type="radio" name="searchType" value="businessUrl" v-model="searchType" />
                Business URL
              </label>
            </div>
          </div>
          <div class="flex flex-wrap gap-4 mb-3 items-center">
            <input type="text"
              :placeholder="searchType === 'businessName' ? 'Find a local business by business name...' : (searchType === 'placeId' ? 'Find a local business by place id...' : 'Find a local business by business url...')"
              v-model="searchInput" class="flex-grow border border-gray-300 rounded-md px-4 py-2 text-sm" />
            <button @click="save"
              class="bg-green-600 hover:bg-green-700 text-white rounded-md px-5 py-2 text-sm transition">
              + Save
            </button>
          </div>
          <button @click="connectGBP"
            class="bg-blue-600 hover:bg-blue-700 text-white rounded-md px-5 py-2 text-sm transition">
            Connect GBP
          </button>
        </div>
      </div>
      <div class="px-10">
        <div class="bg-white bg-opacity-90 rounded-2xl shadow-md overflow-hidden">
          <div class="flex justify-between items-center border-b border-gray-200 p-4">
            <input type="text" placeholder="Search..." v-model="tableSearch"
              class="border border-gray-300 rounded-md px-4 py-2 text-sm w-52" />
            <button @click="exportData" class="bg-gray-200 hover:bg-gray-300 rounded-md px-4 py-2 text-sm transition">
              Export
            </button>
          </div>
          <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-4 font-semibold text-gray-700 text-sm">BUSINESS</th>
                <th class="px-6 py-4 font-semibold text-gray-700 text-sm">REVIEWS</th>
                <th class="px-6 py-4 font-semibold text-gray-700 text-sm">HEATMAP KEYWORDS</th>
              </tr>
            </thead>
            <tbody>
              <tr v-if="filteredData.length === 0" class="border-b">
                <td colspan="3" class="text-center py-16 text-gray-400">
                  No data
                </td>
              </tr>

              <tr v-for="(item, idx) in paginatedData" :key="idx" class="border-b hover:bg-gray-50">
                <td class="px-6 py-4">
                  <div>
                    <a href="#" class="text-blue-600 hover:underline">
                      {{ item.business }} <span class="inline-block transform scale-75 text-blue-400">➔</span>
                    </a>
                    <div class="text-gray-500 text-xs mt-1">{{ item.address }}</div>
                  </div>
                </td>

                <td class="px-6 py-4 text-center">
                  <div class="flex items-center justify-center space-x-1">
                    <span>{{ item.reviews }}</span>
                    <div class="flex">
                      <template v-for="n in 5">
                        <svg v-if="n <= Math.floor(item.rating)" key="n" class="w-4 h-4 text-yellow-400"
                          fill="currentColor" viewBox="0 0 20 20">
                          <path
                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.97a1 1 0 00.95.69h4.173c.969 0 1.371 1.24.588 1.81l-3.375 2.455a1 1 0 00-.364 1.118l1.287 3.97c.3.921-.755 1.688-1.54 1.118l-3.375-2.455a1 1 0 00-1.176 0L5.117 17.97c-.785.57-1.84-.197-1.54-1.118l1.287-3.97a1 1 0 00-.364-1.118L1.125 9.397c-.783-.57-.38-1.81.588-1.81h4.173a1 1 0 00.95-.69l1.286-3.97z" />
                        </svg>
                        <svg v-else-if="n === Math.ceil(item.rating) && item.rating % 1 !== 0" key="n-half"
                          class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                          <path d="M9.049 2.927c…" /> <!-- half‑star path -->
                        </svg>
                        <svg v-else key="n-empty" class="w-4 h-4 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                          <path d="M9.049 2.927c…" /> <!-- empty star -->
                        </svg>
                      </template>
                    </div>
                    <span class="text-sm text-gray-700">{{ item.rating }}</span>
                  </div>
                </td>

                <td class="px-6 py-4 text-center">
                  <div class="inline-flex items-center space-x-3">
                    <a href="#" class="text-blue-600">{{ item.heatmap }}</a>
                    <button class="bg-white border border-gray-300 rounded px-3 py-1 text-sm">
                      View
                    </button>
                    <button class="text-gray-400 hover:text-gray-600 p-1">
                      <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 6a2 2 0 110-4 …" />
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
          <div class="flex justify-between items-center text-gray-600 text-sm px-4 py-3 border-t border-gray-200">
            <div>
              {{ pageStart }}–{{ pageEnd }} of {{ filteredData.length }} results shown
            </div>
            <div class="flex items-center gap-2">
              <button @click="prevPage" :disabled="page === 1"
                class="border border-gray-300 rounded px-2 py-1 disabled:opacity-50 disabled:cursor-not-allowed">
                &lt;
              </button>
              <span>{{ page }}</span>
              <button @click="nextPage" :disabled="page === totalPages || totalPages === 0"
                class="border border-gray-300 rounded px-2 py-1 disabled:opacity-50 disabled:cursor-not-allowed">
                &gt;
              </button>
              <select v-model.number="perPage" class="border border-gray-300 rounded px-2 py-1 w-[100px]">
                <option :value="10">10 / page</option>
                <option :value="25">25 / page</option>
                <option :value="50">50 / page</option>
              </select>
            </div>
          </div>


        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import axios from 'axios'
import { ref, computed, onMounted } from 'vue'

const apiKey = import.meta.env.VITE_GOOGLE_MAPS_API_KEY
const searchType = ref('placeId')
const searchInput = ref('')
const tableSearch = ref('')
const page = ref(1)
const perPage = ref(10)

const data = ref([])

const filteredData = computed(() => {
  if (!tableSearch.value) return data.value
  return data.value.filter(item =>
    item.business.toLowerCase().includes(tableSearch.value.toLowerCase())
  )
})
const totalPages = computed(() => Math.ceil(filteredData.value.length / perPage.value))
const paginatedData = computed(() => {
  const start = (page.value - 1) * perPage.value
  return filteredData.value.slice(start, start + perPage.value)
})
const pageStart = computed(() => (filteredData.value.length === 0 ? 0 : (page.value - 1) * perPage.value + 1))
const pageEnd = computed(() => Math.min(page.value * perPage.value, filteredData.value.length))

function prevPage() {
  if (page.value > 1) page.value--
}
function nextPage() {
  if (page.value < totalPages.value) page.value++
}
function save() {
  alert(`Saving: ${searchInput.value} (type: ${searchType.value})`)
}
function connectGBP() {
  alert('Connect GBP clicked')
}
function exportData() {
  alert('Export data clicked')
}

onMounted(async () => {
  if (!window.google) {
    const script = document.createElement('script')
    script.src = `https://maps.googleapis.com/maps/api/js?key=${apiKey}`
    script.async = true
    script.onload = initMap
    document.head.appendChild(script)
  } else {
    initMap()
  }

  function initMap() {
    new window.google.maps.Map(document.getElementById('background-map'), {
      center: { lat: 43.0, lng: -71.5 },
      zoom: 6,
      disableDefaultUI: true,
      gestureHandling: 'none',
      zoomControl: false,
      styles: [
        // Show country/state borders and names, hide POIs and roads for a clean look
        { featureType: 'administrative', elementType: 'geometry', stylers: [{ visibility: 'on' }, { color: '#bdbdbd' }] },
        { featureType: 'administrative.country', elementType: 'labels.text', stylers: [{ visibility: 'on' }, { color: '#333' }] },
        { featureType: 'administrative.province', elementType: 'labels.text', stylers: [{ visibility: 'on' }, { color: '#666' }] },
        { featureType: 'poi', stylers: [{ visibility: 'off' }] },
        { featureType: 'road', stylers: [{ visibility: 'off' }] },
        { featureType: 'transit', stylers: [{ visibility: 'off' }] },
        { featureType: 'water', elementType: 'geometry', stylers: [{ color: '#4fc3f7' }] },
        { featureType: 'landscape', elementType: 'geometry', stylers: [{ color: '#a5d6a7' }] }
      ]
    })
  }

  try {
    const resp = await axios.get('/api/local-seo/my-business-list')
    data.value = resp.data.data
  } catch (err) {
    console.error('Failed to load table data', err)
  }
})
</script>

<style scoped>
#background-map {
  position: absolute !important;
  inset: 0;
  height: 100%;
  z-index: 0;
  pointer-events: none;
  /* ensures map does not block UI clicks */
}

#background-map-overlay {
  position: absolute !important;
  inset: 0;
  height: 100%;
  z-index: 1;
  pointer-events: none;
  background: linear-gradient(108deg, rgba(242, 242, 245, 0.93) 29.38%, rgba(255, 255, 255, 0) 64.99%);
  width: 100%;
  top: 0px;
  left: 0px;
  padding-top: 25px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  color: rgb(78, 81, 86);
  gap: 5px;
  overflow: auto;
  pointer-events: none;
  border-top-left-radius: 12px;
}
</style>
