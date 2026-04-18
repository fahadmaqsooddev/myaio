<template>
  <div class="min-h-screen   text-[#D8D8D8] ">
    <!-- Header -->
    <header class="shadow-lg  top-0 ">
      <div class="px-6 py-4">
        <div>
          <h1 class="text-2xl md:text-3xl font-bold text-[#D8D8D8] urbanist-heading ">GeoCircle KML Generator</h1>
          <p class="text-sm text-gray-400">Create KML files for Google My Maps with custom radius circles</p>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <div class="max-w-8xl mx-auto p-4 md:p-6">
      <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
        <!-- LEFT: Business Information -->
        <div class="md:col-span-1 lg:col-span-2 gap-3 space-y-6">
          <section class="bg-[#131327] p-4 rounded-lg">
            <div class="flex items-center justify-between mb-6">
              <h2 class="text-xl font-bold text-[#D8D8D8] urbanist-heading ">Business Information</h2>
           
            </div>

            <div class="space-y-4 bg-[#17172B] p-4 rounded-lg">
              <!-- Business Name / Address -->
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-md font-semibold text-gray-300 mb-2 urbanist-heading">Business Name</label>
                  <input
                    v-model.trim="formData.businessName"
                    type="text"
                    placeholder="Enter your business name"
                    class="w-full px-3 py-2 border border-gray-600 rounded text-[#D8D8D8]  placeholder-gray-400 focus:border-blue-500 focus:outline-none bg-transparent"
                  />
                </div>
                <div>
                  <label class="block text-md font-semibold text-gray-300 mb-2 urbanist-heading">Business Address</label>
                  <input
                    v-model.trim="formData.businessAddress"
                    type="text"
                    placeholder="Enter your business address"
                    class="w-full px-3 py-2 border border-gray-600 rounded text-[#D8D8D8]  placeholder-gray-400 focus:border-blue-500 focus:outline-none bg-transparent"
                  />
                </div>
              </div>

              <!-- Phone / Website -->
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-md font-semibold text-gray-300 mb-2 urbanist-heading">Phone Number</label>
                  <input
                    v-model.trim="formData.phone"
                    type="tel"
                    placeholder="(123) 456-7890"
                    class="w-full px-3 py-2 border border-gray-600 rounded text-[#D8D8D8]  placeholder-gray-400 focus:border-blue-500 focus:outline-none bg-transparent"
                  />
                </div>
                <div>
                  <label class="block text-md font-semibold text-gray-300 mb-2 urbanist-heading">Website URL</label>
                  <input
                    v-model.trim="formData.website"
                    type="url"
                    placeholder="https://yourbusiness.com"
                    class="w-full px-3 py-2 border border-gray-600 rounded text-[#D8D8D8]  placeholder-gray-400 focus:border-blue-500 focus:outline-none bg-transparent"
                  />
                </div>
              </div>

              <!-- Business Description -->
              <div>
                <label class="block text-md font-semibold text-gray-300 mb-2 urbanist-heading">Business Description</label>
                <textarea
                  v-model.trim="formData.businessDescription"
                  rows="3"
                  placeholder="Enter a description..."
                  class="w-full px-3 py-2 border border-gray-600 rounded text-[#D8D8D8]  placeholder-gray-400 focus:border-blue-500 focus:outline-none resize-none bg-transparent"
                ></textarea>
              </div>

              <!-- Services/Keywords -->
              <div>
                <div class="flex items-center justify-between mb-2">
                  <label class="block text-lg font-semibold text-gray-300 urbanist-heading">Services/Keywords</label>
                 
                </div>
                <div class="space-y-3">
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div v-for="(keyword, index) in formData.keywords" :key="index" class="flex gap-2 min-w-0">
                      <input
                        v-model="formData.keywords[index]"
                        type="text"
                        placeholder="Enter service/keyword"
                        class="flex-1 min-w-0 px-3 py-2 border border-gray-600 rounded text-[#D8D8D8]  placeholder-gray-400 focus:border-blue-500 focus:outline-none bg-transparent"
                      />
                      <button
                        v-if="formData.keywords.length > 1"
                        @click.prevent="removeKeyword(index)"
                        type="button"
                        class="px-2 md:px-3 py-2 bg-red-600 text-[#D8D8D8] rounded hover:bg-red-700 transition flex-shrink-0"
                      >
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M3 6H5H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                          <path d="M8 6V4C8 3.46957 8.21071 2.96086 8.58579 2.58579C8.96086 2.21071 9.46957 2 10 2H14C14.5304 2 15.0391 2.21071 15.4142 2.58579C15.7893 2.96086 16 3.46957 16 4V6M19 6V20C19 20.5304 18.7893 21.0391 18.4142 21.4142C18.0391 21.7893 17.5304 22 17 22H7C6.46957 22 5.96086 21.7893 5.58579 21.4142C5.21071 21.0391 5 20.5304 5 20V6H19Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                      </button>
                    </div>
                  </div>
                  <div class="flex flex-wrap gap-3">
                    <button
                      @click.prevent="addKeyword"
                      type="button"
                      :disabled="formData.keywords.length >= 10"
                      class="px-3 py-2 border-2 border-dashed border-gray-600 rounded text-gray-400 hover:border-gray-500 hover:text-gray-300 transition disabled:opacity-50"
                    >
                      <i class="fas fa-plus mr-2"></i>
                      Add Service/Keyword
                    </button>
                
                  </div>
                </div>
              </div>

              <!-- Social Media Profiles -->
              <div>
                <label class="block text-sm text-gray-300 mb-2 urbanist-heading">Social Media Profiles</label>
                <div class="space-y-3">
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div v-for="(profile, index) in formData.socialProfiles" :key="index" class="flex gap-2 min-w-0">
                      <input
                        v-model="formData.socialProfiles[index]"
                        type="url"
                        placeholder="Enter social media URL"
                        class="flex-1 min-w-0 px-3 py-2 border border-gray-600 rounded text-[#D8D8D8]  placeholder-gray-400 focus:border-blue-500 focus:outline-none bg-transparent"
                      />
                      <button
                        v-if="formData.socialProfiles.length > 1"
                        @click.prevent="removeSocialProfile(index)"
                        type="button"
                        class="px-2 md:px-3 py-2 bg-red-600 text-[#D8D8D8] rounded hover:bg-red-700 transition flex-shrink-0"
                      >
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M3 6H5H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                          <path d="M8 6V4C8 3.46957 8.21071 2.96086 8.58579 2.58579C8.96086 2.21071 9.46957 2 10 2H14C14.5304 2 15.0391 2.21071 15.4142 2.58579C15.7893 2.96086 16 3.46957 16 4V6M19 6V20C19 20.5304 18.7893 21.0391 18.4142 21.4142C18.0391 21.7893 17.5304 22 17 22H7C6.46957 22 5.96086 21.7893 5.58579 21.4142C5.21071 21.0391 5 20.5304 5 20V6H19Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                      </button>
                    </div>
                  </div>
                  <div class="flex flex-wrap gap-3">
                    <button
                      @click.prevent="addSocialProfile"
                      type="button"
                      :disabled="formData.socialProfiles.length >= 5"
                      class="px-3 py-2 border-2 border-dashed border-gray-600 rounded text-gray-400 hover:border-gray-500 hover:text-gray-300 transition disabled:opacity-50"
                    >
                      <i class="fas fa-plus mr-2"></i>
                      Add Social Profile
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </section>

          <!-- Points of Interest -->
          <section class="bg-[#131327]  p-4 rounded-lg">
            <h2 class="text-xl font-bold text-[#D8D8D8]  mb-4 urbanist-heading" >Points Of Interest</h2>
            <div class="p-4 rounded-lg bg-[#17172B]">
            <!-- POI Search -->
            <div class="relative mb-4">
              <input
                v-model="poiSearchTerm"
                type="text"
                placeholder="Search and write point of interests"
                class="w-full px-3 py-2 pl-10 border border-gray-600 rounded text-[#D8D8D8]  placeholder-gray-400 focus:border-blue-500 focus:outline-none bg-transparent"
              />
              <i class="fas fa-search absolute left-3 top-3 text-gray-400 text-sm"></i>
            </div>

            <!-- POI Chips -->
            <div class="flex flex-wrap gap-2">
              <button
                v-for="poi in filteredPoiList"
                :key="poi"
                type="button"
                @click="togglePOI(poi)"
                :class="[
                  'px-3 py-1.5 rounded text-xs font-medium transition',
                  formData.selectedPOIs.includes(poi)
                    ? 'bg-[linear-gradient(90deg,#6739D6_0%,#2D8AF5_100%)] text-[#D8D8D8] '
                    : 'bg-gray-700 text-gray-300 hover:bg-gray-600'
                ]"
              >
                {{ humanize(poi) }}
              </button>
            </div>
            </div>
          </section>
        </div>

        <!-- RIGHT: Settings & Configuration -->
        <div class="lg:col-span-1 space-y-6">
          <section class="bg-[#131327] p-4 rounded-lg">
            <h2 class="text-xl font-bold text-[#D8D8D8]  mb-6 urbanist-heading">Settings & Configuration</h2>

            <!-- Points Of Interest Radius -->
            <div class="mb-6 bg-[#17172B] p-4 rounded-lg">
              <div class="flex items-center justify-between mb-3">
                <label class="text-sm text-gray-300">Points Of Interest</label>
                <span class="text-blue-400 font-medium">{{ formData.radius }} mi</span>
              </div>
              <div class="relative">
                <input
                  v-model.number="formData.radius"
                  type="range"
                  min="1"
                  max="50"
                  step="1"
                  class="w-full h-2 bg-gray-700 rounded-lg appearance-none cursor-pointer slider-purple"
                />
                <div class="flex justify-between text-xs text-gray-500 mt-1">
                  <span>1 mi</span>
                  <span>25 mi</span>
                  <span>50 mi</span>
                </div>
              </div>
          

            <!-- Coverage Area -->
            <div class="p-3 mt-3  border border-[#252539CC] rounded-lg"> 
              <div class="flex items-center justify-between mb-2">
                <span class="text-sm text-gray-300">Coverage Area</span>
                <span class="text-blue-400 font-medium">{{ (Math.PI * Math.pow(formData.radius, 2)).toFixed(1) }} mi²</span>
              </div>
              <div class="w-full bg-gray-700 rounded-full h-2">
                <div
                  class="bg-purple-600 h-2 rounded-full transition-all duration-300"
                  :style="{ width: (formData.radius / 50) * 100 + '%' }"
                ></div>
              </div>
            </div>
              </div>

            <!-- Advanced POI Settings -->
            <div class="bg-[#17172B] rounded-lg p-4 space-y-4">
              <h3 class="text-lg font-semibold text-[#D8D8D8] ">Advanced POI Settings</h3>
              
              <!-- POI Mode -->
              <div>
                <label class="block text-sm text-gray-300 mb-2">POI Mode</label>
                <select
                  v-model="formData.poiMode"
                  class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded text-[#D8D8D8]  focus:border-blue-500 focus:outline-none"
                >
                  <option value="max">Maximum POIs</option>
                  <option value="balanced">Balanced</option>
                  <option value="minimal">Minimal</option>
                </select>
              </div>

              <!-- Points Of Interest Limit -->
              <div>
                <div class="flex items-center justify-between mb-2">
                  <label class="text-sm text-gray-300">Points Of Interest</label>
                  <span class="text-blue-400 font-medium">{{ formData.poiLimitPerType }}</span>
                </div>
                <div class="relative">
                  <input
                    v-model.number="formData.poiLimitPerType"
                    type="range"
                    min="5"
                    max="50"
                    step="5"
                    class="w-full h-2 bg-gray-700 rounded-lg appearance-none cursor-pointer slider-purple"
                  />
                  <div class="flex justify-between text-xs text-gray-500 mt-1">
                    <span>5</span>
                    <span>25</span>
                    <span>50</span>
                  </div>
                </div>
              </div>

              <!-- Points Per Ring -->
              <div>
                <div class="flex items-center justify-between mb-2">
                  <label class="text-sm text-gray-300">Points Per Ring</label>
                  <span class="text-blue-400 font-medium">{{ formData.pointsPerRing }}</span>
                </div>
                <div class="relative">
                  <input
                    v-model.number="formData.pointsPerRing"
                    type="range"
                    min="6"
                    max="24"
                    step="3"
                    class="w-full h-2 bg-gray-700 rounded-lg appearance-none cursor-pointer slider-purple"
                  />
                  <div class="flex justify-between text-xs text-gray-500 mt-1">
                    <span>6</span>
                    <span>12</span>
                    <span>24</span>
                  </div>
                </div>
              </div>

              <!-- Strict POI Filtering -->
              <div class="flex items-center">
                <input
                  v-model="formData.poiStrict"
                  id="poi-strict"
                  type="checkbox"
                  class="h-4 w-4 text-purple-600 focus:ring-purple-500 bg-gray-700 border-gray-600 rounded"
                />
                <label for="poi-strict" class="ml-2 text-sm text-gray-300">
                  Strict POI Filtering
                </label>
              </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-3 pt-4">
              <button
                @click="resetForm"
                type="button"
                class="px-6 py-2 bg-gray-700 text-[#D8D8D8]  rounded hover:bg-gray-600 transition"
              >
                Reset
              </button>
              <button
                @click="onGenerateKML"
                :disabled="!isFormReady || isLoading"
                :class="[
                  'flex-1 px-6 py-2 rounded font-medium transition',
                  isFormReady && !isLoading
                    ? 'bg-[linear-gradient(90deg,#6739D6_0%,#2D8AF5_100%)] text-[#D8D8D8]  hover:bg-blue-700'
                    : 'bg-gray-600 text-gray-400 cursor-not-allowed'
                ]"
              >
                <i :class="[isLoading ? 'fas fa-spinner fa-spin' : 'fas fa-file-export', 'mr-2']"></i>
                {{ isLoading ? 'Generating...' : 'Generate KML' }}
              </button>
            </div>
          </section>
        </div>
      </div>
    </div>

    <!-- Result Modal -->
    <Teleport to="body">
      <Transition name="modal">
        <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4">
          <!-- Backdrop -->
          <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="showModal = false"></div>

          <!-- Modal Content -->
          <div class="relative bg-[#1a1a2e] rounded-2xl shadow-2xl w-full max-w-sm transform transition-all border border-gray-700/50 overflow-hidden">
            <!-- Success State -->
            <div v-if="modalType === 'success'" class="text-center p-8">
              <!-- Animated Success Icon -->
              <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-gradient-to-br from-green-400/20 to-emerald-500/20 flex items-center justify-center">
                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-green-400 to-emerald-500 flex items-center justify-center animate-pulse">
                  <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                  </svg>
                </div>
              </div>

              <!-- Success Message -->
              <h3 class="text-2xl font-bold text-white urbanist-heading mb-2">Success!</h3>
              <p class="text-gray-400 text-sm mb-6">Your KML file has been generated successfully and is ready to use.</p>

              <!-- Action Button -->
              <button
                @click="showModal = false"
                class="w-full px-6 py-3 bg-[linear-gradient(90deg,#6739D6_0%,#2D8AF5_100%)] text-white rounded-xl font-medium hover:opacity-90 transition"
              >
                Got it
              </button>
            </div>

            <!-- Error State -->
            <div v-else class="text-center p-8">
              <!-- Error Icon -->
              <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-gradient-to-br from-red-400/20 to-rose-500/20 flex items-center justify-center">
                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-red-400 to-rose-500 flex items-center justify-center">
                  <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path>
                  </svg>
                </div>
              </div>

              <!-- Error Message -->
              <h3 class="text-2xl font-bold text-white urbanist-heading mb-2">Oops!</h3>
              <p class="text-gray-400 text-sm mb-6">{{ modalMessage }}</p>

              <!-- Action Button -->
              <button
                @click="showModal = false"
                class="w-full px-6 py-3 bg-[linear-gradient(90deg,#6739D6_0%,#2D8AF5_100%)] text-white rounded-xl font-medium hover:opacity-90 transition"
              >
                Try Again
              </button>
            </div>
          </div>
        </div>
      </Transition>
    </Teleport>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import { useAuthStore } from '../../store/auth'
import { useBusinessStore } from '@/store/useBusinessStore';


export default {
  name: 'KMLGeneratorGrid',
  setup() {
    const open = ref({ business: true, settings: true })
    const isLoading = ref(false)
    const authStore = useAuthStore()

    // Modal state
    const showModal = ref(false)
    const modalType = ref('success') // 'success' or 'error'
    const modalMessage = ref('')
    const businessStore = useBusinessStore();
    businessStore.loadFromCache()
    
    // You'll need to set this base URL to your actual API endpoint
  

    // Helper function to parse keywords from string format
    const parseKeywords = (keywordString) => {
      if (!keywordString) return []
      if (typeof keywordString === 'string') {
        return keywordString.split(',').map(k => k.trim()).filter(Boolean)
      }
      if (Array.isArray(keywordString)) {
        return keywordString.filter(Boolean)
      }
      return []
    }

    // Helper function to get local keywords
    const getLocalKeywords = () => {
      if (!authStore.user?.keywords) return []
      
      const localKeywords = authStore.user.keywords.local_keywords || ''
      
      // Parse both keyword sources
      const localParsed = parseKeywords(localKeywords)
      
      // Combine and deduplicate
      const combined = [...localParsed]
      const unique = [...new Set(combined.map(k => k.toLowerCase()))].map(k => {
        return combined.find(original => original.toLowerCase() === k)
      })
      
      return unique.filter(Boolean)
    }

    const formData = ref({
      businessAddress: '',
      businessName: '',
      phone: '',
      website: '',
      gbpUrl: '',
      keywords: [''],
      businessDescription: '',
      socialProfiles: [''],
      radius: 10,
      selectedPOIs: [],
      poiMode: 'max',
      poiLimitPerType: 25,
      pointsPerRing: 18,
      poiStrict: true
    })

    const style = ref({ color: '#3b82f6', opacity: 40 })
    const palette = ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4']
    const radiusPresets = [3, 6, 9, 25, 31]
    const poiSearchTerm = ref('')

    // Categories kept for maintenance but we'll render a flattened list as chips
    const poiCategories = {
      accommodation: { name: 'Accommodation', items: ['hotel', 'motel', 'hostel', 'guest_house', 'campground'] },
      food_drink: { name: 'Food & Drink', items: ['restaurant', 'cafe', 'bar_pub', 'fast_food', 'bakery'] },
      shopping: { name: 'Shopping', items: ['supermarket', 'convenience_store', 'shopping_mall', 'pharmacy', 'electronics_store', 'clothing_store', 'furniture_store', 'florist', 'pet_store', 'market'] },
      transportation: { name: 'Transportation', items: ['bus_station', 'train_station', 'airport', 'parking'] },
      healthcare: { name: 'Healthcare', items: ['hospital', 'clinic', 'dentist', 'veterinary_care'] },
      education: { name: 'Education & Culture', items: ['school', 'library', 'museum'] },
      recreation: { name: 'Recreation & Sports', items: ['park', 'cinema', 'sports_centre', 'nature_reserve', 'hiking_area'] },
      services: { name: 'Public Services', items: ['city_hall', 'police_station', 'post_office'] },
      religious: { name: 'Religious Places', items: ['church', 'mosque', 'temple', 'synagogue'] },
      financial: { name: 'Financial Services', items: ['bank', 'ATM', 'currency_exchange'] },
      automotive: { name: 'Automotive', items: ['gas_station', 'car_repair', 'EV_charging_station'] },
      landmarks: { name: 'Landmarks', items: ['landmark'] }
    }

    const poiList = computed(() =>
      Object.values(poiCategories).flatMap(c => c.items)
    )

    const filteredPoiList = computed(() => {
      const term = poiSearchTerm.value.trim().toLowerCase()
      if (!term) return poiList.value
      return poiList.value.filter(p => p.toLowerCase().includes(term))
    })

    const filteredKeywords = computed(() =>
      formData.value.keywords.map(k => k.trim()).filter(Boolean)
    )

    const filteredSocialProfiles = computed(() =>
      formData.value.socialProfiles.map(p => p.trim()).filter(Boolean)
    )

    const isFormReady = computed(() =>
      Boolean(
        formData.value.businessName &&
        formData.value.businessAddress &&
        formData.value.radius > 0 &&
        formData.value.selectedPOIs.length > 0
      )
    )

    const inputClass = (val) =>
      (val && val.trim().length > 0) ? 'border-green-300' : 'border-gray-300'

    const togglePOI = (poi) => {
      const idx = formData.value.selectedPOIs.indexOf(poi)
      if (idx > -1) formData.value.selectedPOIs.splice(idx, 1)
      else formData.value.selectedPOIs.push(poi)
    }

    const humanize = (key) => key.replace(/_/g, ' ').replace(/\b\w/g, m => m.toUpperCase())

    const addKeyword = () => { formData.value.keywords.push('') }
    const removeKeyword = (i) => { formData.value.keywords.splice(i, 1) }
    const dedupeKeywords = () => {
      const s = new Set()
      formData.value.keywords = formData.value.keywords
        .map(k => k.trim()).filter(k => k && !s.has(k.toLowerCase()) && (s.add(k.toLowerCase()) || true))
    }

    const addSocialProfile = () => { formData.value.socialProfiles.push('') }
    const removeSocialProfile = (i) => { formData.value.socialProfiles.splice(i, 1) }

    // Load data from auth store
    const loadFromAuthStore = () => {
      console.log('Loading data from auth store...', authStore.user)
      
      if (!authStore.user) {
        console.warn('No user data available in auth store')
        return
      }
      
      // Load business information
      formData.value.businessAddress = authStore.getBusinessAddress || authStore.user.business_address || formData.value.businessAddress
      formData.value.businessName = authStore.user.business_name || authStore.user.name || formData.value.businessName
      formData.value.phone = authStore.user.phone || formData.value.phone
      formData.value.website = authStore.user.project_url || formData.value.website
      formData.value.gbpUrl = authStore.user.gbp_url || formData.value.gbpUrl
      formData.value.businessDescription = authStore.user.business_description || authStore.user.about || formData.value.businessDescription
      
      // Load keywords
      const keywords = getLocalKeywords()
      if (keywords.length > 0) {
        formData.value.keywords = keywords
      }
      
      console.log('Data loaded from auth store:', {
        businessName: formData.value.businessName,
        businessAddress: formData.value.businessAddress,
        phone: formData.value.phone,
        website: formData.value.website,
        keywords: formData.value.keywords
      })
    }

    // Load keywords specifically from auth store
    const loadKeywordsFromAuth = () => {
      const keywords = getLocalKeywords()
      if (keywords.length > 0) {
        formData.value.keywords = keywords
        console.log('Keywords loaded from auth store:', keywords)
      } else {
        console.warn('No keywords available in auth store')
      }
    }

    const onGenerateKML = async () => {
      if (!isFormReady.value || isLoading.value) return
      
      isLoading.value = true
      
      try {
        // Map form data to API payload format (updated schema)
        const payload = {
          business_name: formData.value.businessName,
          address: formData.value.businessAddress,
          phone: formData.value.phone || '',
          about: formData.value.businessDescription || '',
          website: formData.value.website || '',
          gbp_url: formData.value.gbpUrl || '',
          social_profiles: filteredSocialProfiles.value,
          map_settings: {
            radii_miles: [formData.value.radius],
            grid: {
              points_per_ring: formData.value.pointsPerRing
            },
            poi_categories: formData.value.selectedPOIs,
            poi_limit_per_type: formData.value.poiLimitPerType,
            service_points: filteredKeywords.value,
            service_limit_per_keyword: 8,
            circle_style: {
              fill_color: '4d0000ff',
              line_color: 'ff0000ff',
              line_width: 2
            }
          }
        }

        console.log('[Generate KML] Sending payload:', payload)

        const response = await fetch(`/api/kml/generate`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
          },
          body: JSON.stringify(payload)
        })

        if (!response.ok) {
          throw new Error(`HTTP error! status: ${response.status}`)
        }

        const result = await response.json()
        console.log('[Generate KML] Response:', result)

        if (result.success) {
          modalType.value = 'success'
          showModal.value = true
        } else {
          modalType.value = 'error'
          modalMessage.value = result.error || 'Unable to generate KML file. Please try again.'
          showModal.value = true
        }

      } catch (error) {
        console.error('[Generate KML] Error:', error)
        modalType.value = 'error'
        modalMessage.value = `Error generating KML: ${error.message}`
        showModal.value = true
      } finally {
        isLoading.value = false
      }
    }

    const resetForm = () => {
      // Reset to default values
      formData.value = {
        businessAddress: '',
        businessName: '',
        phone: '',
        website: '',
        gbpUrl: '',
        keywords: [''],
        businessDescription: '',
        socialProfiles: [''],
        radius: 25,
        selectedPOIs: [],
        poiMode: 'max',
        poiLimitPerType: 15,
        pointsPerRing: 12,
        poiStrict: true
      }
      
      // Load fresh data from auth store
      loadFromAuthStore()
      
      style.value = { color: '#3b82f6', opacity: 40 }
      poiSearchTerm.value = ''
      open.value = { business: true, settings: true }
    }

    // Load data on component mount
    onMounted(() => {
      loadFromAuthStore()
    })

    return {
      open,
      isLoading,
      formData,
      style,
      palette,
      radiusPresets,
      poiSearchTerm,
      filteredPoiList,
      filteredKeywords,
      filteredSocialProfiles,
      isFormReady,
      inputClass,
      togglePOI,
      humanize,
      addKeyword,
      removeKeyword,
      dedupeKeywords,
      addSocialProfile,
      removeSocialProfile,
      onGenerateKML,
      resetForm,
      loadFromAuthStore,
      loadKeywordsFromAuth,
      authStore,
      // Modal
      showModal,
      modalType,
      modalMessage
    }
  }
}
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Urbanist:wght@100;200;300;400;500;600;700;800;900&display=swap');
.urbanist-heading {
  font-family: 'Urbanist', sans-serif;
}
/* Custom slider styling for purple theme */
.slider-purple::-webkit-slider-thumb {
  appearance: none;
  height: 20px;
  width: 20px;
  border-radius: 50%;
  background: #9333ea;
  cursor: pointer;
  border: none;
  box-shadow: 0 2px 4px rgba(0,0,0,0.3);
}

.slider-purple::-webkit-slider-thumb:hover {
  background: #a855f7;
}

.slider-purple::-moz-range-thumb {
  height: 20px;
  width: 20px;
  border-radius: 50%;
  background: #9333ea;
  cursor: pointer;
  border: none;
  box-shadow: 0 2px 4px rgba(0,0,0,0.3);
}

.slider-purple::-webkit-slider-track {
  height: 8px;
  border-radius: 4px;
  background: #374151;
}

.slider-purple::-moz-range-track {
  height: 8px;
  border-radius: 4px;
  background: #374151;
}

/* Modal transitions */
.modal-enter-active,
.modal-leave-active {
  transition: opacity 0.3s ease;
}

.modal-enter-from,
.modal-leave-to {
  opacity: 0;
}

.modal-enter-active .relative,
.modal-leave-active .relative {
  transition: transform 0.3s ease, opacity 0.3s ease;
}

.modal-enter-from .relative,
.modal-leave-to .relative {
  transform: scale(0.95);
  opacity: 0;
}
</style>