<template>
  <div class="relative custom-dropdown w-full">
    <div
      class="rounded-lg border px-4 py-2 text-sm font-medium focus:outline-none focus:border-blue-500 border-blue-300 text-gray-900 w-full flex items-center justify-between cursor-pointer bg-white"
      @click="dropdownOpen = !dropdownOpen"
    >
      <div>
        <font-awesome-icon :icon="['fas', 'fa-location-dot']" class="text-blue-600 text-sm mr-2" />
        <span class="font-semibold text-sm">{{ modelValue.label || modelValue.name }}</span>
        <span class="block text-xs text-gray-500">{{ modelValue.address }}</span>
      </div>
      <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
      </svg>
    </div>
    <div
      v-if="dropdownOpen"
      class="absolute left-0 z-10 mt-1 w-full bg-white rounded-xl shadow-lg py-2 px-0 business-dropdown-scroll"
    >
      <div class="relative px-2 pb-2">
        <span class="absolute  transform -translate-y-1/2 text-gray-400 pointer-events-none" style="left:1.2rem;top:43%;">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="7" stroke="currentColor" />
            <line x1="16.5" y1="16.5" x2="21" y2="21" stroke="currentColor" stroke-linecap="round"/>
          </svg>
        </span>
        <input
          v-model="search"
          type="text"
          placeholder="Search..."
          class="w-full pl-8 pr-3 py-2 text-sm focus:outline-none bg-white border border-gray-200 rounded-lg shadow-none"
          @click.stop
        />
      </div>
      <div v-for="b in filteredBusinesses" :key="b.label || b.name"
        @click="selectBusiness(b)"
        class="px-2 py-2 cursor-pointer hover:bg-blue-50 rounded-lg mx-2 mt-1"
        :class="{ 'bg-blue-100 font-semibold': (modelValue.label || modelValue.name) === (b.label || b.name) }"
      >
        <div class="font-semibold text-sm">{{ b.label || b.name }}</div>
        <div class=" text-gray-500 text-sm">{{ b.address }}</div>
      </div>
      <div v-if="filteredBusinesses.length === 0" class="px-4 py-2 text-gray-400 text-sm">No results found</div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'
const props = defineProps({
  modelValue: { type: Object, required: true },
  businesses: { type: Array, required: true }
})
const emit = defineEmits(['update:modelValue'])

const dropdownOpen = ref(false)
const search = ref('')
const filteredBusinesses = computed(() =>
  props.businesses.filter(b =>
    (b.label || b.name).toLowerCase().includes(search.value.toLowerCase()) ||
    (b.address || '').toLowerCase().includes(search.value.toLowerCase())
  )
)
function selectBusiness(b) {
  emit('update:modelValue', b)
  dropdownOpen.value = false
  search.value = ''
}
function handleClickOutside(event) {
  if (!event.target.closest('.custom-dropdown')) {
    dropdownOpen.value = false
  }
}
onMounted(() => document.addEventListener('mousedown', handleClickOutside))
onBeforeUnmount(() => document.removeEventListener('mousedown', handleClickOutside))
</script>

<style scoped>
.business-dropdown-scroll {
  max-height: 300px;
  overflow-y: auto;
}
</style> 