<template>
  <OverlappingContentWrapper>
    <template #header>
      <!-- Title -->
      <div class="flex flex-col gap-3">
        <p class="text-white font-black text-3xl m-0 p-0">Local Search Results</p>
        <div class="text-[#C5C6C8] text-[14px]">See local search results for any given location</div>
      </div>

      <div class="flex flex-col sm:flex-row items-center gap-6 w-full max-w-5xl">
        <!-- Search input -->
        <input v-model="search" type="text" placeholder="Enter search term"
          class="flex-1 py-3 px-3 text-gray-400 rounded-lg text-xs bg-[#23242a] border-2 border-[#32343a]  placeholder-gray-400 hover:border-[#8C68FC] hover:bg-black focus:border-[#8C68FC]" />
        <!-- Country Dropdown -->
        <div class="relative w-full sm:w-auto">
          <button @click="dropdown = !dropdown"
            class="flex items-center p-3 rounded-lg bg-[#23242a] border-2 border-[#32343a] hover:border-[#8C68FC] text-white text-sm font-medium shadow-none min-w-[260px] w-ful transition">
            <span class="mr-3 text-sm">{{ selected.flag }}</span>
            {{ selected.label }}
            <svg class="ml-auto w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path d="M6 9l6 6 6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
          </button>
          <!-- Dropdown Menu -->
          <transition name="fade">
            <div v-if="dropdown"
              class="absolute z-50 left-0 mt-2 w-full bg-[#2d2f34] rounded-lg shadow-2xl border-none">
              <ul>
                <li v-for="country in filtered" :key="country.value" @click="selectCountry(country)"
                  class="flex items-center gap-3 px-3 py-1 cursor-pointer hover:bg-[#24252a] text-base font-medium text-white transition"
                  :class="{ 'bg-[#23242a]': country.value === selected.value }">
                  <span class="text-lg">{{ country.flag }}</span>
                  {{ country.label }}
                </li>
                <li v-if="filtered.length === 0" class="px-5 py-3 text-gray-400 text-base">No countries found.</li>
              </ul>
              <div class="px-5 pt-2 pb-3 text-sm text-gray-400">Start typing to see more countries...</div>
            </div>
          </transition>
        </div>
      </div>
      <!-- Search Buttons -->
      <div class="flex flex-col sm:flex-row gap-6">
        <button
          class="bg-[#7c58eb]/15 hover:bg-[#7c58eb]/20 border-2 border-[#8C68FC] text-white text-sm font-semibold px-9 py-2 rounded-lg shadow-none transition">
          Search
        </button>
        <button
          class="bg-[#222328] hover:bg-[#27282f] text-white border-2 border-[#32343a] text-sm font-medium px-9 py-2 rounded-lg transition">
          Open Search Results in a New Tab
        </button>
      </div>
    </template>
    <template #content>
      <SearchResultsPreview :search="search" :country="selected" class="px-6 sm:px-12 md:px-16" />
    </template>
  </OverlappingContentWrapper>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import SearchResultsPreview from '../../../common/InAppBrowser.vue'
import OverlappingContentWrapper from '../../../common/OverlappingContentWrapper.vue'

const search = ref('')
const dropdown = ref(false)
const filter = ref('')

// --- Country Data ---
const countries = [
  { value: 'worldwide', label: 'Worldwide', flag: '🌐' },
  { value: 'us', label: 'United States', flag: '🇺🇸' },
  { value: 'ca', label: 'Canada', flag: '🇨🇦' },
  { value: 'au', label: 'Australia', flag: '🇦🇺' },
  { value: 'gb', label: 'United Kingdom', flag: '🇬🇧' },
  { value: 'de', label: 'Germany', flag: '🇩🇪' },
  // Add more if needed
]

const selected = ref(countries[1])

const filtered = computed(() => {
  if (!filter.value) return countries
  return countries.filter(c =>
    c.label.toLowerCase().includes(filter.value.toLowerCase())
  )
})

function selectCountry(country) {
  selected.value = country
  dropdown.value = false
}

onMounted(() => {
  document.addEventListener('click', handleClickOutside)
})
function handleClickOutside(e) {
  if (!e.target.closest('.relative')) dropdown.value = false
}
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: all 0.18s;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
  transform: translateY(4px);
}

/* Responsive tweaks for mobile */
@media (max-width: 640px) {
  .min-h-screen {
    padding-left: 0 !important;
    padding-right: 0 !important;
  }

  input,
  button {
    width: 100% !important;
    min-width: 0 !important;
  }
}
</style>