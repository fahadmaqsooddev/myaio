<template>
  <div class="relative min-h-screen font-sans text-sm bg-gray-100 px-2 sm:px-4 md:px-5">
    <!-- Google Map as background -->
    <div id="background-map" class="fixed inset-0 w-full h-full z-0"></div>
    <div id="background-map-overlay" class="fixed inset-0 w-full h-full z-0"></div>
    <!-- Gradient overlay on map -->
    <div class="map-gradient-overlay"></div>

    <!-- Main Content -->
    <div class="relative z-10 max-w-6xl mx-auto pt-4 md:pt-8 pb-8 select-none">
      <div class="mb-4 flex items-center gap-2 text-gray-500 text-sm">
        <font-awesome-icon icon="fas fa-arrow-left" class="text-base cursor-pointer" />
        <span class="cursor-pointer">Back to My Businesses</span>
      </div>
      <div class="mb-6 px-2 sm:px-4 md:px-6">
        <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold mb-2">Local SEO Heatmap</h1>
        <p class="text-gray-600 text-base sm:text-lg m-0">Research reveals that appearing in Google Maps is</p>
        <p class="text-gray-600 text-base sm:text-lg m-0">the #1 best return on your SEO investment.</p>
      </div>
      <div class="w-full md:w-[80%] p-2 sm:p-4 md:p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-1 gap-4">
          <!-- Custom Location Dropdown -->
          <div class="relative w-full">
            <div class="flex items-center border border-gray-300 rounded-md px-3 py-2 bg-white cursor-pointer"
              @click="openDropdown" tabindex="0" @focus="openDropdown" @blur="closeDropdown">
              <font-awesome-icon icon="fa-solid fa-location-dot" class="text-green-500 mr-2" />
              <span class="text-gray-700">-</span>
              <span class="ml-2 text-gray-400">-</span>
              <span class="ml-auto"><font-awesome-icon icon="fa-solid fa-chevron-down" /></span>
            </div>
            <div v-if="showDropdown" class="absolute left-0 top-full mt-2 w-full bg-white rounded-xl shadow-lg z-20 p-4"
              @mousedown.prevent>
              <input type="text" v-model="searchValue"
                class="w-full border-none outline-none bg-gray-100 rounded-md px-3 py-2 mb-2"
                placeholder="Search for a local business or paste Business URL..." autofocus />
              <div class="text-xs text-gray-500 mb-2">Or choose from your businesses list:</div>
              <div class="flex flex-col items-center py-6">
                <svg width="48" height="32" fill="none" viewBox="0 0 64 41">
                  <ellipse cx="32" cy="33" rx="32" ry="7" fill="#F5F5F7" />
                  <g fill-rule="nonzero">
                    <path
                      d="M55 12.76L44.854 1.258C44.367.474 43.656 0 42.907 0H21.093c-.749 0-1.46.474-1.947 1.257L9 12.761V22h46v-9.24z"
                      fill="#F5F5F7" stroke="#D9D9D9" />
                    <path
                      d="M41.613 15.931c0-1.605.994-2.93 2.227-2.931H55v18.137C55 33.26 53.68 35 52.05 35h-40.1C10.32 35 9 33.259 9 31.137V13h11.16c1.233 0 2.227 1.323 2.227 2.928v.022c0 1.605 1.005 2.901 2.237 2.901h14.752c1.232 0 2.237-1.308 2.237-2.913v-.007z"
                      fill="#FAFAFA" stroke="#D9D9D9" />
                  </g>
                </svg>
                <div class="text-gray-400 mt-2">No data</div>
              </div>
            </div>
          </div>
          <!-- End Custom Location Dropdown -->
          <input type="text" class="border border-gray-300 rounded-md px-3 py-2 w-full"
            placeholder="Enter a keyword(s)" />
        </div>
        <div class="flex flex-wrap gap-2 sm:gap-4 mt-4">
          <!-- Custom Circle/Rectangular Dropdown -->
          <div class="relative w-full sm:w-36">
            <button
              class="flex items-center justify-between w-full border border-gray-300 rounded-md px-3 py-2 bg-white text-sm shadow-sm focus:outline-none"
              @click="circleMenuOpen = !circleMenuOpen" type="button">
              <span>{{ circleShapeLabel }}</span>
              <svg class="w-4 h-4 ml-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-if="circleMenuOpen"
              class="absolute left-0 mt-2 w-full bg-white rounded-xl shadow-lg z-30 py-2 circle-menu-dropdown"
              @mousedown.prevent>
              <div v-for="option in circleShapeOptions" :key="option.value" @click="selectCircleShape(option.value)"
                class="px-4 py-2 cursor-pointer hover:bg-gray-100 flex items-center"
                :class="{ 'font-semibold text-blue-600': circleShape === option.value }">
                <span>{{ option.label }}</span>
                <svg v-if="circleShape === option.value" class="w-4 h-4 ml-auto text-blue-600" fill="none"
                  stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                </svg>
              </div>
            </div>
          </div>
          <!-- End Custom Dropdown -->
          <!-- Custom Layers Dropdown -->
          <div class="relative w-full sm:w-56">
            <button
              class="flex items-center justify-between w-full border border-gray-300 rounded-md px-3 py-2 bg-white text-sm shadow-sm focus:outline-none"
              @click="layersMenuOpen = !layersMenuOpen" type="button">
              <span>
                <span class="font-semibold">{{ selectedLayer.label.split(' ')[0] }}</span>
                <span class="font-normal"> {{ selectedLayer.label.slice(selectedLayer.label.indexOf(' ')) }}</span>
              </span>
              <svg class="w-4 h-4 ml-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-if="layersMenuOpen"
              class="absolute left-0 mt-2 w-full bg-white rounded-xl shadow-lg z-30 py-2 layers-menu-dropdown"
              @mousedown.prevent>
              <div v-for="option in layerOptions" :key="option.value" @click="selectLayer(option)"
                class="px-4 py-2 cursor-pointer flex items-center" :class="{
                  'bg-blue-50 font-bold text-blue-700': selectedLayer.value === option.value,
                  'hover:bg-gray-100': selectedLayer.value !== option.value
                }">
                <span>{{ option.label }}</span>
              </div>
            </div>
          </div>
          <!-- End Custom Layers Dropdown -->
          <!-- Custom Miles Input -->
          <div class="relative w-full sm:w-32">
            <input type="number" min="1" v-model="miles"
              class="border border-gray-300 rounded-md px-3 py-2 w-full text-sm shadow-sm focus:outline-none pr-12"
              style="appearance: textfield;" />
            <span
              class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 text-sm pointer-events-none">miles</span>
          </div>
          <!-- End Custom Miles Input -->
          <!-- Custom Refresh Dropdown -->
          <div class="relative w-full sm:w-56">
            <button
              class="refresh-menu-button flex items-center justify-between w-full border border-gray-300 rounded-md px-3 py-2 bg-white text-sm shadow-sm focus:outline-none"
              @click="refreshMenuOpen = !refreshMenuOpen" type="button">
              <span>{{ selectedRefresh.label }}</span>
              <svg class="w-4 h-4 ml-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-if="refreshMenuOpen"
              class="refresh-menu-dropdown absolute left-0 mt-2 w-full sm:w-[340px] bg-white rounded-2xl shadow-2xl z-30 py-4 px-4"
              @mousedown.prevent>
              <form @submit.prevent="applyRefresh">
                <div class="flex flex-col gap-2">
                  <label v-for="option in refreshOptions" :key="option.value"
                    class="flex items-center gap-3 cursor-pointer py-1">
                    <input type="radio" v-model="refreshType" :value="option.value" class="accent-blue-600" />
                    <span
                      :class="{ 'font-bold text-gray-900': refreshType === option.value, 'text-gray-700': refreshType !== option.value }">
                      {{ option.label }}
                    </span>
                  </label>
                  <!-- Monthly extra -->
                  <div v-if="refreshType === 'monthly'" class="pl-7 pt-1">
                    <div class="text-xs text-gray-500 mb-1">On what date should it be refreshed?</div>
                    <select v-model="refreshMonthlyDate"
                      class="border border-gray-300 rounded-md px-2 py-1 text-sm w-full">
                      <option v-for="d in 28" :key="d" :value="d">{{ d }}{{ ordinalSuffix(d) }} (of each month)</option>
                    </select>
                  </div>
                  <!-- Every X days extra -->
                  <div v-if="refreshType === 'every_x_days'" class="pl-7 pt-1 flex items-center gap-2">
                    <span class="text-xs text-gray-500">Refresh Every</span>
                    <input type="number" min="1" v-model="refreshEveryDays"
                      class="border border-gray-300 rounded-md px-2 py-1 w-16 text-sm" />
                    <span class="text-xs text-gray-500">Days</span>
                  </div>
                </div>
                <div class="flex gap-3 mt-6">
                  <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg px-6 py-2 transition">Apply</button>
                  <button type="button" class="text-gray-500 hover:underline"
                    @click="refreshMenuOpen = false">Cancel</button>
                </div>
              </form>
            </div>
          </div>
          <!-- End Custom Refresh Dropdown -->
          <!-- Custom Time Dropdown -->
          <div class="relative w-full sm:w-28">
            <button
              class="time-menu-button flex items-center justify-between w-full border border-gray-300 rounded-md px-3 py-2 bg-white text-sm shadow-sm focus:outline-none"
              @click="timeMenuOpen = !timeMenuOpen" type="button">
              <span>{{ formattedSelectedTime }}</span>
              <svg class="w-4 h-4 ml-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <div v-if="timeMenuOpen"
              class="time-menu-dropdown absolute left-0 mt-2 w-full bg-white rounded-xl shadow-lg z-30 py-2"
              @mousedown.prevent>
              <div class="max-h-64 overflow-y-auto">
                <div v-for="h in 24" :key="h - 1" @click="tempSelectedTime = h - 1"
                  class="px-4 py-2 cursor-pointer flex items-center" :class="{
                    'bg-blue-50 font-bold text-blue-700': tempSelectedTime === (h - 1),
                    'hover:bg-gray-100': tempSelectedTime !== (h - 1)
                  }">
                  <span>{{ (h - 1).toString().padStart(2, '0') }}</span>
                </div>
              </div>
              <div class="flex justify-end p-2">
                <button class="bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded px-4 py-1"
                  @click="applyTime" type="button">OK</button>
              </div>
            </div>
          </div>
          <!-- End Custom Time Dropdown -->
        </div>
        <button
          class="bg-green-500 text-white rounded-md px-6 py-2 mt-4 text-sm font-semibold hover:bg-green-600 w-full sm:w-auto">Run
          Local Scan</button>
      </div>
      <div class="bg-white rounded-xl shadow-md overflow-x-auto">
        <div
          class="flex flex-col md:flex-row justify-between items-start md:items-center border-b border-gray-200 p-2 sm:p-4 gap-2">
          <div class="flex gap-3">
            <!-- Business custom dropdown -->
            <div class="relative">
              <button ref="buttonRefs.business"
                class="border border-gray-200 rounded-lg px-4 py-2 text-sm bg-gray-50 text-gray-700 flex items-center"
                @click="toggleMenu('business')" type="button">
                Business
                <svg class="ml-2 w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>
              <div v-if="openMenu === 'business'" ref="menuRefs.business" @mousedown.stop
                class="absolute left-0 mt-2 w-72 bg-white rounded-xl shadow-lg z-30 p-4 flex items-center justify-between"
                style="min-width: 250px; max-width: 100vw;">
                <span class="text-gray-700 text-sm">Saved Businesses: 0</span>
                <div class="flex gap-3">
                  <button class="text-blue-600 text-sm font-medium hover:underline" type="button">Select all</button>
                  <button class="text-blue-600 text-sm font-medium hover:underline" type="button">Deselect all</button>
                </div>
              </div>
            </div>
            <!-- End Business custom dropdown -->
            <!-- Keyword custom dropdown -->
            <div class="relative">
              <button ref="buttonRefs.keyword"
                class="border border-gray-200 rounded-lg px-4 py-2 text-sm bg-gray-50 text-gray-700 flex items-center"
                @click="toggleMenu('keyword')" type="button">
                Keyword
                <svg class="ml-2 w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>
              <div v-if="openMenu === 'keyword'" ref="menuRefs.keyword" @mousedown.stop
                class="absolute left-0 mt-2 w-72 bg-white rounded-xl shadow-lg z-30 p-6"
                style="min-width: 200px; max-width: 100vw;">
                <div class="flex flex-col gap-3">
                  <label class="flex flex-col gap-1 cursor-pointer">
                    <span class="flex items-center gap-2">
                      <input type="radio" v-model="keywordFilterType" value="contains" class="accent-purple-500" />
                      <span class="text-gray-800 font-medium">Contains</span>
                    </span>
                    <input v-if="keywordFilterType === 'contains'" v-model="keywordFilterValue" type="text"
                      class="border border-gray-200 rounded-lg px-3 py-2 w-full mt-1" placeholder="Enter value" />
                  </label>
                  <label class="flex flex-col gap-1 cursor-pointer">
                    <span class="flex items-center gap-2">
                      <input type="radio" v-model="keywordFilterType" value="not_contains" class="accent-purple-500" />
                      <span class="text-gray-800 font-medium">Doesn’t contain</span>
                    </span>
                    <input v-if="keywordFilterType === 'not_contains'" v-model="keywordFilterValue" type="text"
                      class="border border-gray-200 rounded-lg px-3 py-2 w-full mt-1" placeholder="Enter value" />
                  </label>
                  <label class="flex flex-col gap-1 cursor-pointer">
                    <span class="flex items-center gap-2">
                      <input type="radio" v-model="keywordFilterType" value="starts_with" class="accent-purple-500" />
                      <span class="text-gray-800 font-medium">Starts With</span>
                    </span>
                    <input v-if="keywordFilterType === 'starts_with'" v-model="keywordFilterValue" type="text"
                      class="border border-gray-200 rounded-lg px-3 py-2 w-full mt-1" placeholder="Enter value" />
                  </label>
                  <label class="flex flex-col gap-1 cursor-pointer">
                    <span class="flex items-center gap-2">
                      <input type="radio" v-model="keywordFilterType" value="ends_with" class="accent-purple-500" />
                      <span class="text-gray-800 font-medium">Ends With</span>
                    </span>
                    <input v-if="keywordFilterType === 'ends_with'" v-model="keywordFilterValue" type="text"
                      class="border border-gray-200 rounded-lg px-3 py-2 w-full mt-1" placeholder="Enter value" />
                  </label>
                  <button
                    class="mt-2 w-full bg-purple-400 hover:bg-purple-500 text-white font-semibold rounded-lg py-2 transition"
                    @click="applyKeywordFilter" type="button">
                    Apply Filter
                  </button>
                </div>
              </div>
            </div>
            <!-- End Keyword custom dropdown -->
            <!-- Avg score custom dropdown -->
            <div class="relative">
              <button ref="buttonRefs.avgScore"
                class="border border-gray-200 rounded-lg px-4 py-2 text-sm bg-gray-50 text-gray-700 flex items-center"
                @click="toggleMenu('avgScore')" type="button">
                Avg score
                <svg class="ml-2 w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>
              <div v-if="openMenu === 'avgScore'" ref="menuRefs.avgScore" @mousedown.stop
                class="absolute left-0 mt-2 w-80 bg-white rounded-xl shadow-lg z-30 p-6"
                style="min-width: 180px; max-width: 100vw;">
                <div class="flex flex-col gap-3">
                  <div class="text-gray-800 font-semibold text-base mb-2">Custom range</div>
                  <div class="flex gap-2 mb-2">
                    <input v-model="avgScoreFrom" type="number"
                      class="border border-gray-200 rounded-lg px-3 py-2 w-full text-sm bg-gray-50" placeholder="From"
                      min="0" />
                    <input v-model="avgScoreTo" type="number"
                      class="border border-gray-200 rounded-lg px-3 py-2 w-full text-sm bg-gray-50" placeholder="To"
                      min="0" />
                  </div>
                  <button
                    class="w-full bg-purple-400 hover:bg-purple-500 text-white font-semibold rounded-lg py-2 transition"
                    @click="applyAvgScoreFilter" type="button">
                    Apply Filter
                  </button>
                </div>
              </div>
            </div>
            <!-- End Avg score custom dropdown -->
          </div>
          <button
            class="bg-gray-100 hover:bg-gray-200 rounded-lg px-4 sm:px-6 py-2 text-sm text-gray-700 font-medium transition flex items-center gap-2 mt-2 md:mt-0">
            <font-awesome-icon icon="fa-solid fa-download" class="text-lg" />
            Export
          </button>
        </div>
        <div class="overflow-x-auto">
          <table class="min-w-[600px] w-full text-left border-collapse text-xs sm:text-sm">
            <thead class="border-b bg-gray-50">
              <tr>
                <th class="w-8 px-4 py-2">
                  <input type="checkbox" />
                </th>
                <th class="px-4 py-2 font-semibold text-gray-700">BUSINESS</th>
                <th class="px-4 py-2 font-semibold text-gray-700">KEYWORD</th>
                <th class="px-4 py-2 font-semibold text-gray-700">AVG.SCORE</th>
                <th class="px-4 py-2 font-semibold text-gray-700">LAST SCAN / SETTINGS</th>
                <th class="w-32 px-4 py-2"></th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="item in rows" :key="item.id" class="border-b hover:bg-gray-50">
                <td class="px-4 py-3">
                  <input type="checkbox" />
                </td>

                <td class="px-4 py-3">
                  <div>
                    <a href="#" class="text-blue-600 hover:underline">
                      {{ item.business }} <span class="text-blue-400">➔</span>
                    </a>
                    <div class="text-gray-500 text-xs mt-1">{{ item.address }}</div>
                  </div>
                </td>

                <td class="px-4 py-3">{{ item.keyword }}</td>

                <td class="px-4 py-3">
                  <span
                    class="inline-flex items-center bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded-full">
                    <span class="h-2 w-2 bg-green-600 rounded-full mr-1"></span>
                    {{ item.avgScore }}
                  </span>
                </td>

                <td class="px-4 py-3">
                  <div class="font-medium">{{ item.lastScan.date }}</div>
                  <div class="text-gray-500 text-xs mt-1">
                    {{ item.lastScan.settings.join(' • ') }}
                  </div>
                </td>

                <td class="px-4 py-3 text-right space-x-2 flex items-center">
                  <button
                    class="bg-white border border-gray-300 text-gray-700 text-xs font-medium px-3 py-1 rounded hover:bg-gray-50">
                    View
                  </button>
                  <button class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                      <path d="M10 6a2 2 0 110-4 2 2 0 010 4zm0 6a2 2 0 110-4 2 2 0 010 4zm0 6a2 2 
                         0 110-4 2 2 0 010 4z" />
                    </svg>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import axios from 'axios'
import { ref, onMounted, onBeforeUnmount, computed } from 'vue'
const apiKey = import.meta.env.VITE_GOOGLE_MAPS_API_KEY
const showDropdown = ref(false)
const searchValue = ref('')

const rows = ref([])


function openDropdown() {
  showDropdown.value = true
}
function closeDropdown() {
  showDropdown.value = false
}

// Single menu open state
const openMenu = ref(null) // null | 'business' | 'keyword' | 'avgScore'
const menuRefs = {
  business: ref(null),
  keyword: ref(null),
  avgScore: ref(null),
}
const buttonRefs = {
  business: ref(null),
  keyword: ref(null),
  avgScore: ref(null),
}
function toggleMenu(menu) {
  openMenu.value = openMenu.value === menu ? null : menu
}
function closeMenu() {
  openMenu.value = null
}
function handleClickOutside(event) {
  if (!openMenu.value) return;
  const menuRef = menuRefs[openMenu.value]?.value;
  const buttonRef = buttonRefs[openMenu.value]?.value;
  if (
    (!menuRef || !menuRef.contains(event.target)) &&
    (!buttonRef || !buttonRef.contains(event.target))
  ) {
    closeMenu();
  }
}
onMounted(() => {
  document.addEventListener('mousedown', handleClickOutside);
});
onBeforeUnmount(() => {
  document.removeEventListener('mousedown', handleClickOutside);
});

// Keyword filter state
const keywordFilterType = ref('contains')
const keywordFilterValue = ref('')
function applyKeywordFilter() {
  // Add your filter logic here
  closeMenu()
}
// Avg score filter state
const avgScoreFrom = ref('')
const avgScoreTo = ref('')
function applyAvgScoreFilter() {
  // Add your filter logic here
  closeMenu()
}

// Custom Circle/Rectangular Dropdown State
const circleMenuOpen = ref(false)
const circleShape = ref('circle')
const circleShapeOptions = [
  { value: 'rectangular', label: 'Rectangular' },
  { value: 'circle', label: 'Circle' }
]
const circleShapeLabel = computed(() => {
  const found = circleShapeOptions.find(opt => opt.value === circleShape.value)
  return found ? found.label : ''
})
function selectCircleShape(val) {
  circleShape.value = val
  circleMenuOpen.value = false
}
function handleCircleMenuClickOutside(event) {
  if (!circleMenuOpen.value) return
  const menu = document.querySelector('.circle-menu-dropdown')
  const button = document.querySelector('.w-36 > button')
  if (menu && !menu.contains(event.target) && button && !button.contains(event.target)) {
    circleMenuOpen.value = false
  }
}
onMounted(() => {
  document.addEventListener('mousedown', handleCircleMenuClickOutside)
})
onBeforeUnmount(() => {
  document.removeEventListener('mousedown', handleCircleMenuClickOutside)
})

// Custom Layers Dropdown State
const layersMenuOpen = ref(false)
const layerOptions = [
  { value: 1, label: '1 layer (7 quota)' },
  { value: 2, label: '2 layers (20 quota)' },
  { value: 3, label: '3 layers (39 quota)' },
  { value: 4, label: '4 layers (64 quota)' },
  { value: 5, label: '5 layers (95 quota)' },
  { value: 6, label: '6 layers (132 quota)' },
  { value: 7, label: '7 layers (175 quota)' }
]
const selectedLayer = ref(layerOptions[2]) // Default to 3 layers
function selectLayer(option) {
  selectedLayer.value = option
  layersMenuOpen.value = false
}
function handleLayersMenuClickOutside(event) {
  if (!layersMenuOpen.value) return
  const menu = document.querySelector('.layers-menu-dropdown')
  const button = document.querySelector('.w-56 > button')
  if (menu && !menu.contains(event.target) && button && !button.contains(event.target)) {
    layersMenuOpen.value = false
  }
}
onMounted(() => {
  document.addEventListener('mousedown', handleLayersMenuClickOutside)
})
onBeforeUnmount(() => {
  document.removeEventListener('mousedown', handleLayersMenuClickOutside)
})

const miles = ref(2)

const refreshMenuOpen = ref(false)
const refreshOptions = [
  { value: 'once', label: 'Run Once' },
  { value: 'daily', label: 'Refresh Daily' },
  { value: 'weekly', label: 'Refresh Weekly' },
  { value: 'biweekly', label: 'Refresh Bi-weekly' },
  { value: 'monthly', label: 'Refresh Monthly' },
  { value: 'every_x_days', label: 'Refresh Every' }
]
const refreshType = ref('monthly')
const refreshMonthlyDate = ref(1)
const refreshEveryDays = ref(7)
const selectedRefresh = computed(() => {
  const opt = refreshOptions.find(o => o.value === refreshType.value)
  if (opt?.value === 'monthly') {
    return { ...opt, label: 'Refresh Monthly' }
  }
  if (opt?.value === 'every_x_days') {
    return { ...opt, label: `Refresh Every ${refreshEveryDays.value} Days` }
  }
  return opt || { label: '' }
})
function ordinalSuffix(n) {
  if (n > 3 && n < 21) return 'th'
  switch (n % 10) {
    case 1: return 'st'
    case 2: return 'nd'
    case 3: return 'rd'
    default: return 'th'
  }
}
function applyRefresh() {
  refreshMenuOpen.value = false
  // You can add logic here to save/apply the selected refresh settings
}
function handleRefreshMenuClickOutside(event) {
  if (!refreshMenuOpen.value) return
  const menu = document.querySelector('.refresh-menu-dropdown')
  const button = document.querySelector('.refresh-menu-button')
  if (menu && !menu.contains(event.target) && button && !button.contains(event.target)) {
    refreshMenuOpen.value = false
  }
}
onMounted(() => {
  document.addEventListener('mousedown', handleRefreshMenuClickOutside)
})
onBeforeUnmount(() => {
  document.removeEventListener('mousedown', handleRefreshMenuClickOutside)
})

const timeMenuOpen = ref(false)
const selectedTime = ref(21) // default 21 = 9 PM
const tempSelectedTime = ref(selectedTime.value)
const formattedSelectedTime = computed(() => {
  const hour = selectedTime.value
  if (hour === 0) return '12 AM'
  if (hour < 12) return hour.toString().padStart(2, '0') + ' AM'
  if (hour === 12) return '12 PM'
  return (hour - 12).toString().padStart(2, '0') + ' PM'
})
function applyTime() {
  selectedTime.value = tempSelectedTime.value
  timeMenuOpen.value = false
}
function handleTimeMenuClickOutside(event) {
  if (!timeMenuOpen.value) return
  const menu = document.querySelector('.time-menu-dropdown')
  const button = document.querySelector('.time-menu-button')
  if (menu && !menu.contains(event.target) && button && !button.contains(event.target)) {
    timeMenuOpen.value = false
  }
}
onMounted(() => {
  document.addEventListener('mousedown', handleTimeMenuClickOutside)
})
onBeforeUnmount(() => {
  document.removeEventListener('mousedown', handleTimeMenuClickOutside)
})

onMounted(() => {

  axios.get('/api/local-seo/local-seo-heatmap')   
    .then(resp => {
      rows.value = resp.data.data
    })
    .catch(err => {
      console.error('Failed to load heatmap rows:', err)
    })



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
      center: { lat: 40.74, lng: -73.92 }, // New York City
      zoom: 12,
      disableDefaultUI: true,
      // Enable all gestures (zoom, pan, scroll, etc.)
      gestureHandling: 'auto',
      zoomControl: true,
      styles: [
        { featureType: 'administrative', elementType: 'geometry', stylers: [{ visibility: 'on' }, { color: '#bdbdbd' }] },
        { featureType: 'administrative.country', elementType: 'labels.text', stylers: [{ visibility: 'on' }, { color: '#333' }] },
        { featureType: 'administrative.province', elementType: 'labels.text', stylers: [{ visibility: 'on' }, { color: '#666' }] },
        { featureType: 'poi', stylers: [{ visibility: 'off' }] },
        { featureType: 'road', stylers: [{ visibility: 'on' }, { color: '#e0e0e0' }] },
        { featureType: 'transit', stylers: [{ visibility: 'off' }] },
        { featureType: 'water', elementType: 'geometry', stylers: [{ color: '#e3f2fd' }] },
        { featureType: 'landscape', elementType: 'geometry', stylers: [{ color: '#f5f5f5' }] }
      ]
    })
  }
})

</script>

<style scoped>
#background-map {
  position: absolute !important;
  inset: 0;
  height: 100%;
  z-index: 0;
}

#background-map-overlay {
  position: absolute !important;
  inset: 0;
  height: 100%;
  z-index: 1;
  background: rgba(255, 255, 255, 0.12);
  /* Very light overlay for readability */
  user-select: none;
}

.select-none {
  user-select: none;
}

.map-gradient-overlay {
  position: absolute;
  width: 100%;
  height: 100%;
  background: linear-gradient(108deg, rgba(242, 242, 245, 0.93) 29.38%, rgba(255, 255, 255, 0) 64.99%);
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
  z-index: 1;
}
</style>
