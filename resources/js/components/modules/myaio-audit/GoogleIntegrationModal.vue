<template>
  <div v-if="visible" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 overflow-auto">
    <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full p-0 relative mx-2 my-16">
      <!-- Close button -->
      <button
        @click="$emit('close')"
        class="absolute top-4 right-4 bg-white rounded-md text-gray-400 hover:text-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 z-10"
        aria-label="Close"
      >
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
      <div class="px-8 pt-8 pb-4">
        <h2 class="text-2xl font-bold mb-6">Google Integration Settings</h2>
        <form @submit.prevent>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4 items-center">
            <!-- Location -->
            <label class="text-sm text-gray-600">Location</label>
            <CountrySelector v-model="selectedCountry" class="w-full" />
            <!-- GSC Property -->
            <label class="text-sm text-gray-600">GSC Property</label>
            <CustomDropdown
              v-model="selectedGscProperty"
              :triggerText="selectedGscProperty ? gscProperties.find(p => p.id === selectedGscProperty)?.label : 'Select Property'"
              class="w-full"
            >
              <template #content="{ close }">
                <div class="max-h-60 overflow-y-auto">
                  <div
                    v-for="prop in gscProperties"
                    :key="prop.id"
                    @click="selectedGscProperty = prop.id; close(); $emit('select-gsc', prop)"
                    class="px-4 py-2 hover:bg-gray-100 cursor-pointer text-sm"
                  >
                    {{ prop.label }}
                  </div>
                </div>
                <button type="button" class="text-xs text-blue-600 hover:underline text-left mt-1 px-4 py-2" @click.stop>+ Connect new GSC account</button>
              </template>
            </CustomDropdown>
            <!-- GA4 Property -->
              <label class="text-sm text-gray-600">GA4 Property</label>
            <CustomDropdown
              v-model="selectedGa4Property"
              :triggerText="selectedGa4Property ? ga4Properties.find(p => p.id === selectedGa4Property)?.label : 'Select Property'"
              class="w-full"
            >
              <template #content="{ close }">
                <div class="max-h-60 overflow-y-auto">
                  <div
                    v-for="prop in ga4Properties"
                    :key="prop.id"
                    @click="selectedGa4Property = prop.id; close(); $emit('select-ga4', prop)"
                    class="px-4 py-2 hover:bg-gray-100 cursor-pointer text-sm"
                  >
                    {{ prop.label }}
                  </div>
                </div>
              </template>
            </CustomDropdown>
          </div>
          <!-- Action Buttons -->
          <div class="flex justify-end gap-3 mt-8">
            <button type="button" @click="$emit('close')" class="px-5 py-2 rounded-md border border-gray-300 text-gray-700 bg-white hover:bg-gray-100 font-medium">Cancel</button>
            <button type="button" @click="$emit('confirm', { country: selectedCountry, gsc: selectedGscProperty, ga4: selectedGa4Property })" class="px-5 py-2 rounded-md bg-purple-600 text-white font-medium hover:bg-purple-700">Confirm</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import CountrySelector from '../../common/CountrySelector.vue'
import CustomDropdown from '../../common/CustomDropdown.vue'

defineProps({
  visible: Boolean,
  location: Object,
  gscProperties: Array,
  ga4Properties: Array,
  gscDomains: Array
})

defineEmits(['close', 'select-gsc', 'select-ga4', 'confirm'])

const selectedCountry = ref(null)
const selectedGscProperty = ref('')
const selectedGa4Property = ref('')
const showGscDropdown = ref(false)
const gscSearch = ref('')

const availableForLocation = computed(() => true) // Replace with real logic
const filteredGscDomains = computed(() => {
  if (!gscSearch.value) return gscDomains
  return gscDomains.filter(domain => domain.url.toLowerCase().includes(gscSearch.value.toLowerCase()))
})
</script> 