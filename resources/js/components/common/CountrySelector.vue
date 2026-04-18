<script setup>
import { ref, computed,onMounted,onBeforeUnmount, watch } from 'vue'
import countriesJson from '../assets/country.json'

// Add Worldwide option to the countries list
const countriesWithWorldwide = countriesJson

const props = defineProps({
  modelValue: {
    type: [Object, String, null],
    default: null
  },
  preferredCountries: {
    type: Array,
    default: () => [] // We handle special countries separately now
  },
  defaultCountry: {
    type: String,
    default: 'US'
  },
  enabledFlags: {
    type: Boolean,
    default: true
  },
  enabledCountryCode: {
    type: Boolean,
    default: true
  },
  selectorDisplayStyle:{
    type:String,
    default:"bg-[#18182C]"
  },
  dropdownZIndex: {
    type: String,
    default: 'z-50'
  },
  // ...existing props
  heightClass: {
    type: String,
    default: null // default height
  }
})


const emit = defineEmits(['update:modelValue', 'onSelect'])


const searchQuery = ref('')
const countries = ref(countriesWithWorldwide)
const isOpen = ref(false)


// Always default to Worldwide first, then fall back to other defaults
const selectedCountry = ref(
  props.modelValue || 
  countries.value.find(c => c.iso2 === 'US') || 
  countries.value.find(c => c.iso2 === props.defaultCountry) || 
  countries.value[0]
)


watch(()=>props.modelValue,(val)=>{
  if (val && typeof val === 'object') {
    selectedCountry.value = val
  }
})
const filteredCountries = computed(() => {
  // First filter by search query
  const filtered = countries.value.filter(country =>
    country.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
    country.iso2.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
    country.dialCode.includes(searchQuery.value)
  )
  
  // Get Worldwide if it exists in filtered results
  const worldwide = filtered.find(c => c.iso2 === 'WW')
  
  // Get United States if it exists in filtered results
  const unitedStates = filtered.find(c => c.iso2 === 'US')
  
  // Get all other countries excluding Worldwide and United States
  const otherCountries = filtered.filter(c => c.iso2 !== 'WW' && c.iso2 !== 'US')
  
  // Create a sorted array with specific order: Worldwide, United States, then others
  const result = [];
  
  // Add Worldwide if found
  if (worldwide) {
    result.push(worldwide);
  }
  
  // Add United States if found
  if (unitedStates) {
    result.push(unitedStates);
  }
  
  // Add all other countries
  result.push(...otherCountries);
  
  return result;
})

function selectCountry(country) {
  selectedCountry.value = country
  emit('update:modelValue', country)
  emit('onSelect', {
    name: country.name,
    iso2: country.iso2,
    dialCode: country.dialCode
  })
  isOpen.value = false
  searchQuery.value = ''
}

function toggleDropdown() {
  isOpen.value = !isOpen.value
}

function handleClickOutside(e) {
  if (isOpen.value && !e.target.closest('.relative')) {
    isOpen.value = false
  }
}
onMounted(() => {
  window.addEventListener('mousedown', handleClickOutside)
  
  // Set Worldwide as the initial selected country when component mounts
  const worldwideCountry = countries.value.find(c => c.iso2 === 'WW')
  if (worldwideCountry && !props.modelValue) {
    // Use setTimeout to ensure this happens after component is mounted
    setTimeout(() => {
      selectCountry(worldwideCountry)
    }, 0)
  }
})
onBeforeUnmount(() => window.removeEventListener('mousedown', handleClickOutside))
// Set Worldwide as the initial selected country when component mounts
const worldwideCountry = countries.value.find(c => c.iso2 === 'US')
if (worldwideCountry && !props.modelValue) {
  // Use setTimeout to ensure this happens after component is mounted
  setTimeout(() => {
    selectCountry(worldwideCountry)
  }, 0)
}
</script>

<template>
  <div class="relative w-[90px] min-w-[90px] h-full">
 <div 
  @click="toggleDropdown" 
  :class="[
    'flex items-center justify-between bg-[#131327] px-4 py-2 rounded-lg text-[#FFFFFF] cursor-pointer transition-all duration-200 ease-in-out',
    props.selectorDisplayStyle,
    props.heightClass,
    { 'outline outline-1 outline-[#2563EB]': isOpen && props.selectorDisplayStyle }
  ]"
>
 <div class="selected-country">
  <!-- Show globe for Worldwide -->
  <span v-if="selectedCountry?.iso2 === 'WW'" class="globe-icon">
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="18" viewBox="0 0 24 24" fill="none"
      stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <circle cx="12" cy="12" r="10"></circle>
      <line x1="2" y1="12" x2="22" y2="12"></line>
      <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
    </svg>
  </span>

  <!-- Show flag for selected country -->
  <img
    v-else
    class="flag"
    :src="`https://flagcdn.com/24x18/${selectedCountry?.iso2.toLowerCase()}.png`"
    :alt="selectedCountry?.name + ' flag'"
    width="24"
    height="18"
  />

  <!-- Optional dial code next to flag -->
  <span v-if="enabledCountryCode && selectedCountry?.dialCode" class="dial-code ml-2">
    {{ selectedCountry.dialCode }}
  </span>
</div>

      <svg class="chevron" :class="{ 'rotated': isOpen }" viewBox="0 0 20 20" fill="currentColor">
        <path fill-rule="evenodd"
          d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
          clip-rule="evenodd" />
      </svg>
    </div>

    <div v-if="isOpen" class="dropdown" :class="dropdownZIndex">
      <!-- <input v-model="searchQuery" type="text" placeholder="Search countries..." class="search-input" @click.stop /> -->
      <div class="country-list">
        <div v-for="(country, index) in filteredCountries" :key="country.iso2" @click="selectCountry(country)"
        class="country-option" :class="{ 
          'with-border': index === 1 && country.iso2 === 'US'
        }">
          <!-- <template v-if="props.enabledFlags"> -->
            <!-- Globe icon for Worldwide -->
            <span v-if="country.iso2 === 'WW'" class="globe-icon">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="2" y1="12" x2="22" y2="12"></line>
                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
              </svg>
            </span>
            <!-- Standard flag for countries -->
            <img
              v-else
              class="flag"
              :src="`https://flagcdn.com/24x18/${country.iso2.toLowerCase()}.png`"
              :alt="country.name + ' flag'"
              width="24"
              height="18"
              />
              <!-- <span class="ml-2 country-name">{{ country.name }}</span> -->
          <!-- </template> -->
          <span v-if="enabledCountryCode" class="dial-code">{{ country.dialCode }}</span>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.country-selector {
  position: relative;
  width: 100%;
  z-index: 1000;
}

.selector-display {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0.5rem 1rem;
  border: 1px solid #A259FF;
  border-radius: 0.5rem;
  background: #fff;
  color: #121212;
  cursor: pointer;
  transition: all 0.2s ease-in-out;
}

.selector-display:hover {
  background: #fff;
  border-color: #8F43FF;
}

.selected-country {
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.flag, .globe-icon {
  font-size: 1.2em;
  display: flex;
  align-items: center;
  justify-content: center;
}

.globe-icon svg {
  color: #4B5563;
}

.country-name {
  text-overflow: ellipsis;
  overflow: hidden;
  white-space: nowrap;
  max-width: 120px;
  font-size: 14px;
  font-weight: 500;
}

.dial-code {
  color: #9CA3AF;
  font-size: 0.9em;
  font-weight: 600;
}

.chevron {
  width: 1.25rem;
  height: 1.25rem;
  transition: transform 0.2s ease-in-out;
}

.chevron.rotated {
  transform: rotate(180deg);
}

.dropdown {
  position: absolute;
  top: 100%;
  left: 0;
  right: 0;
  z-index: 50;
  background: #1E1E2D;
  border: none; /* remove purple border */
  border-radius: 0.5rem;
  margin-top: 0.25rem;
  box-shadow: 0 8px 15px rgba(0, 0, 0, 0.4);
  max-height: 300px;
  overflow: hidden;
}

.search-input {
  width: 100%;
  padding: 0.75rem 1rem;
  border: none;
  border-bottom: 1px solid #E5E7EB;
  outline: none;
  font-size: 0.9rem;
}

.country-list {
  max-height: 250px;
  overflow-y: auto;
}

.country-option {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.75rem 2rem;
  cursor: pointer;
  transition: background-color 0.15s ease-in-out;
  color: #374151;
}

.country-option:hover {
  background-color: #A259FF;
  color: white;
}

.country-option.preferred {
  background-color: #F3F4F6;
  border-bottom: 1px solid #E5E7EB;
}

.country-option.preferred:hover {
  background-color: #A259FF;
  color: white;
}

.country-option .country-name {
  flex: 1;
  font-weight: 600;
  font-size: 12px;
}

.country-option .dial-code {
  font-size: 0.85em;
  color: #6B7280;
}

.country-option:hover .dial-code {
  color: #E5E7EB;
}

/* Add border after United States */
.country-option.with-border {
  border-bottom: 1px solid #E5E7EB;
  margin-bottom: 4px;
  padding-bottom: 10px;
}

</style>
