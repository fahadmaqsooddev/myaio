<template>
  <div v-if="visible" class="fixed inset-0  bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-xl w-[550px] max-w-[90vw] max-h-[90vh] overflow-hidden">
      <!-- Modal Header -->
      <div class="relative p-6 pb-4">
        <button
          @click="closeModal"
          class="absolute top-4 right-4 w-8 h-8 flex items-center justify-center text-gray-400 hover:text-gray-600 transition-colors rounded-full hover:bg-gray-100"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
        
        <h2 class="text-xl font-semibold text-gray-900 mb-2">
          Google Integration Settings
        </h2>
        
        <!-- Divider -->
        <div class="border-b border-gray-200 mt-4"></div>
      </div>

      <!-- Modal Body -->
      <div class="px-6 pb-6">
        <!-- Location Selection -->
        <div class="flex justify-between items-center mt-4 flex-wrap gap-2">
          <p class="text-sm text-gray-600 font-medium">Location</p>
          <div class="relative min-w-[200px]">
            <button
              @click="toggleLocationDropdown"
              class="w-full bg-gray-50 border border-gray-200 rounded-md px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent cursor-pointer flex items-center justify-between"
            >
              <div class="flex items-center">
                <img 
                  :src="getCountryFlag(selectedLocation)" 
                  :alt="getCountryName(selectedLocation)" 
                  class="w-6 h-4 object-cover rounded-sm mr-2"
                >
                <span class="text-black">{{ getCountryName(selectedLocation) }}</span>
              </div>
              <svg class="w-4 h-4 text-gray-400 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            
            <!-- Location Dropdown -->
            <div v-if="showLocationDropdown" class="absolute top-full left-0 right-0 mt-1 bg-white border border-gray-200 rounded-md shadow-lg z-10 max-h-48 overflow-y-auto custom-scrollbar">
              <div 
                v-for="location in locationOptions" 
                :key="location.code"
                @click="selectLocation(location.code)"
                class="px-4 py-2 text-sm text-black hover:bg-gray-50 cursor-pointer flex items-center"
              >
                <img 
                  :src="getCountryFlag(location.code)" 
                  :alt="location.name" 
                  class="w-6 h-4 object-cover rounded-sm mr-2"
                >
                <span>{{ location.name }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- GSC Property Selection -->
        <div class="flex justify-between items-center mt-4 flex-wrap gap-2">
          <p class="text-sm text-gray-600 font-medium">GSC Property</p>
          <div class="relative min-w-[200px]">
            <button
              @click="toggleGSCDropdown"
              class="w-full bg-gray-50 border border-gray-200 rounded-md px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent cursor-pointer flex items-center justify-between"
            >
              <span class="text-gray-700">{{ selectedGSCProperty || 'Select Property' }}</span>
              <svg class="w-4 h-4 text-gray-400 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            
            <!-- GSC Dropdown -->
            <div v-if="showGSCDropdown" class="absolute top-full left-0 right-0 mt-1 bg-white border border-gray-200 rounded-md shadow-lg z-10 max-h-48 overflow-y-auto custom-scrollbar">
              <div 
                v-for="property in gscProperties" 
                :key="property"
                @click="selectGSCProperty(property)"
                class="px-4 py-2 text-sm text-black hover:bg-gray-50 cursor-pointer"
              >
                {{ property }}
              </div>
            </div>
          </div>
        </div>

        <!-- Connect new GSC account link -->
        <div class="flex justify-end mt-2">
          <button 
            @click="connectNewGSC"
            class="text-purple-600 text-sm hover:text-purple-700 transition-colors"
          >
            + Connect new GSC account
          </button>
        </div>

        <!-- GA4 Property Section -->
        <div class="mt-6">
          <div class="mb-3">
            <h3 class="text-sm font-medium text-gray-900">GA4 Property</h3>
          </div>
          
          <div class="relative">
            <button
              @click="toggleGA4Dropdown"
              class="w-full bg-gray-50 border border-gray-200 rounded-md px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent cursor-pointer flex items-center justify-between"
            >
              <span class="text-gray-700">{{ selectedGA4Property || 'Select property' }}</span>
              <div class="flex items-center">
                <button 
                  v-if="selectedGA4Property"
                  @click.stop="clearGA4Property"
                  class="mr-2 text-gray-400 hover:text-gray-600"
                >
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                  </svg>
                </button>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </div>
            </button>
            
            <!-- GA4 Dropdown -->
            <div v-if="showGA4Dropdown" class="absolute top-full left-0 right-0 mt-1 bg-white  border border-gray-200 rounded-md shadow-lg z-10 max-h-48 overflow-y-auto">
              <div 
                v-for="property in ga4Properties" 
                :key="property"
                @click="selectGA4Property(property)"
                class="px-4 py-2 text-sm hover:bg-gray-50 cursor-pointer text-black"
              >
                {{ property }}
              </div>
            </div>
          </div>
        </div>

        <!-- Connect new GA4 account link -->
        <div class="flex justify-end mt-2 mb-4">
          <button 
            @click="connectNewGA4"
            class="text-purple-600 text-sm hover:text-purple-700 transition-colors"
          >
            + Connect new GA 4 account
          </button>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-end gap-3 mt-6">
          <button
            @click="closeModal"
            class="px-6 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition-colors"
          >
            Cancel
          </button>
          <button
            @click="updateSettings"
            class="px-6 py-2 text-sm font-medium text-white bg-purple-600 border border-transparent rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:ring-offset-2 transition-colors"
          >
            Update
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'PagePruning',
  props: {
    visible: {
      type: Boolean,
      default: false
    }
  },
  emits: ['close', 'update', 'connect-gsc', 'connect-ga4'],
  data() {
    return {
      selectedLocation: 'us',
      selectedGSCProperty: '',
      selectedGA4Property: '',
      showLocationDropdown: false,
      showGSCDropdown: false,
      showGA4Dropdown: false,
      locationOptions: [
        { name: 'United States', code: 'us' },
        { name: 'United Kingdom', code: 'uk' },
        { name: 'Canada', code: 'ca' },
        { name: 'Australia', code: 'au' },
        { name: 'Germany', code: 'de' },
        { name: 'France', code: 'fr' }
      ],
      gscProperties: [
        'Property 1',
        'Property 2', 
        'Property 3',
        'My Main Website',
        'Blog Site'
      ],
      ga4Properties: [
        'GA4 Property 1',
        'GA4 Property 2',
        'GA4 Property 3',
        'Main Website Analytics',
        'E-commerce Tracking',
        'Blog Analytics',
        'Landing Page Tracking',
        'Social Media Analytics',
       
      ]
    }
  },
  methods: {
    closeModal() {
      this.$emit('close');
      this.closeAllDropdowns();
    },
    closeAllDropdowns() {
      this.showLocationDropdown = false;
      this.showGSCDropdown = false;
      this.showGA4Dropdown = false;
    },
    toggleLocationDropdown() {
      this.showLocationDropdown = !this.showLocationDropdown;
      this.showGSCDropdown = false;
      this.showGA4Dropdown = false;
    },
    toggleGSCDropdown() {
      this.showGSCDropdown = !this.showGSCDropdown;
      this.showLocationDropdown = false;
      this.showGA4Dropdown = false;
    },
    toggleGA4Dropdown() {
      this.showGA4Dropdown = !this.showGA4Dropdown;
      this.showLocationDropdown = false;
      this.showGSCDropdown = false;
    },
    selectLocation(code) {
      this.selectedLocation = code;
      this.showLocationDropdown = false;
    },
    selectGSCProperty(property) {
      this.selectedGSCProperty = property;
      this.showGSCDropdown = false;
    },
    selectGA4Property(property) {
      this.selectedGA4Property = property;
      this.showGA4Dropdown = false;
    },
    clearGA4Property() {
      this.selectedGA4Property = '';
    },
    getCountryFlag(countryCode) {
      const flags = {
        us: 'https://flagcdn.com/w320/us.png',
        uk: 'https://flagcdn.com/w320/gb.png',
        ca: 'https://flagcdn.com/w320/ca.png',
        au: 'https://flagcdn.com/w320/au.png',
        de: 'https://flagcdn.com/w320/de.png',
        fr: 'https://flagcdn.com/w320/fr.png'
      };
      return flags[countryCode] || flags.us;
    },
    getCountryName(countryCode) {
      const country = this.locationOptions.find(loc => loc.code === countryCode);
      return country ? country.name : 'United States';
    },
    connectNewGSC() {
      this.$emit('connect-gsc');
      console.log('Connect new GSC account');
    },
    connectNewGA4() {
      this.$emit('connect-ga4');
      console.log('Connect new GA4 account');
    },
    updateSettings() {
      const settings = {
        location: this.selectedLocation,
        gscProperty: this.selectedGSCProperty,
        ga4Property: this.selectedGA4Property
      };
      console.log('Update settings:', settings);
      this.$emit('update', settings);
    }
  },
  mounted() {
    // Close dropdowns when clicking outside
    document.addEventListener('click', (e) => {
      if (this.$el && !this.$el.contains(e.target)) {
        this.closeAllDropdowns();
      }
    });
  }
}
</script>

<style scoped>
/* Custom Beautiful Scrollbar */
.custom-scrollbar {
  scrollbar-width: thin;
  scrollbar-color: #a855f7 #f3f4f6;
}

.custom-scrollbar::-webkit-scrollbar {
  width: 8px;
}

.custom-scrollbar::-webkit-scrollbar-track {
  background: #f3f4f6;
  border-radius: 10px;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
  background: linear-gradient(180deg, #a855f7 0%, #7c3aed 100%);
  border-radius: 10px;
  border: 1px solid #e5e7eb;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
  background: linear-gradient(180deg, #9333ea 0%, #6d28d9 100%);
}

.custom-scrollbar::-webkit-scrollbar-thumb:active {
  background: linear-gradient(180deg, #7c3aed 0%, #5b21b6 100%);
}

/* Firefox scrollbar styling */
@supports (scrollbar-color: #a855f7 #f3f4f6) {
  .custom-scrollbar {
    scrollbar-color: #a855f7 #f3f4f6;
    scrollbar-width: thin;
  }
}
</style>