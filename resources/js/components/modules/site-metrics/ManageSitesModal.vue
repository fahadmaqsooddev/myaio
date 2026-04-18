<template>
  <div v-if="isOpen" class="fixed inset-0 z-50 overflow-hidden">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-black bg-opacity-50 transition-opacity" @click="closeModal"></div>
    
    <!-- Modal Container -->
    <div class="absolute inset-0 overflow-hidden">
      
      <div class="flex justify-end h-full">
        <!-- Modal Panel -->
        <div class="w-full max-w-4xl bg-white h-full shadow-2xl transform transition-transform duration-300 ease-in-out relative">
          
          <!-- Main Content --> 
          <div class="w-full bg-white flex flex-col h-full">
            <!-- Close Button - Top Left of Modal -->
            <div class="absolute top-4 -left-12 z-10">
              <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
            
            <!-- Header -->
            <div class="p-6 border-b border-gray-200">
              <div class="flex items-center gap-3 mb-2">
                <svg class="w-8 h-8" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                  <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                  <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                  <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                </svg>
                <div>
                  <h2 class="text-xl font-semibold text-gray-900">Choose the projects you want to manage</h2>
                  <p class="text-gray-600 text-sm">Get valuable SEO Insights on your selected projects.</p>
                </div>
              </div>
            </div>
            
            <!-- Search Input -->
            <div class="p-6 border-b border-gray-200">
              <div class="relative">
                <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input 
                  type="text" 
                  placeholder="Site URL" 
                  class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                  v-model="searchQuery"
                />
              </div>
            </div>
            
            <!-- Sites Table -->
            <div class="flex-1 p-6">
              <div class="bg-white rounded-lg border border-gray-200">
                <!-- Table Header -->
                <div class="grid grid-cols-3 gap-4 px-4 py-3 bg-gray-50 border-b border-gray-200">
                  <div class="text-sm font-medium text-gray-700">SITE</div>
                  <div class="text-sm font-medium text-gray-700">LOCATION</div>
                  <div class="text-sm font-medium text-gray-700">STATUS</div>
                </div>
                
                <!-- Site Row -->
                <div class="grid grid-cols-3 gap-4 px-4 py-4 border-b border-gray-100">
                  <!-- Site Column -->
                  <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                      <div class="text-blue-600 text-sm font-medium">https://www.toppagerankers.com/</div>
                      <div class="text-gray-500 text-xs">1 keywords • 1 pages</div>
                    </div>
                  </div>
                  
                  <!-- Location Column -->
                  <div class="relative">
                    <button 
                      @click="isWorldwideDropdownOpen = !isWorldwideDropdownOpen"
                      class="px-3 py-2 border border-gray-200 rounded-md text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors cursor-pointer w-32 flex items-center justify-between"
                      :class="isWorldwideDropdownOpen ? 'border-blue-500 ring-2 ring-blue-500' : 'hover:border-gray-300'"
                    >
                      <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-gray-900">Worldwide</span>
                      </div>
                      <svg class="w-4 h-4 text-gray-400 transition-transform" :class="isWorldwideDropdownOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 9l6 6 6-6" />
                      </svg>
                    </button>
                    
                    <!-- Dropdown Menu -->
                    <div v-if="isWorldwideDropdownOpen" class="absolute top-full left-0 mt-1 w-80 bg-white rounded-lg shadow-lg border border-gray-200 z-50">
                      <!-- Header -->
                      <div class="px-4 py-3 border-b border-gray-100">
                        <div class="flex items-center justify-between">
                          <h3 class="text-sm font-medium text-gray-900">Active Locations Filter</h3>
                          <button class="text-gray-400 hover:text-gray-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                          </button>
                        </div>
                      </div>
                      
                      <!-- Search Input -->
                      <div class="px-4 py-3 border-b border-gray-100">
                        <div class="relative">
                          <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                          </svg>
                          <input 
                            type="text" 
                            placeholder="Search..." 
                            class="w-full pl-10 pr-4 py-2 border border-blue-200 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            v-model="worldwideSearch"
                          />
                        </div>
                      </div>
                      
                      <!-- Top Locations Section -->
                      <div class="px-4 py-3 border-b border-gray-100">
                        <div class="flex items-center justify-between mb-2">
                          <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                            </svg>
                            <span class="text-sm font-medium text-gray-900">Top Locations</span>
                          </div>
                          <button class="text-gray-400 hover:text-gray-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                          </button>
                        </div>
                        
                        <!-- Worldwide Option (Selected) -->
                        <div class="flex items-center justify-between p-2 rounded-md bg-purple-50 border border-purple-200">
                          <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="text-sm text-gray-900">Worldwide</span>
                          </div>
                          <button class="text-gray-400 hover:text-gray-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                          </button>
                        </div>
                      </div>
                      
                      <!-- Other Options -->
                      <div class="px-4 py-2">
                        <div class="space-y-1">
                          <div class="flex items-center justify-between p-2 rounded-md hover:bg-gray-50 cursor-pointer">
                            <div class="flex items-center gap-2">
                              <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4a4 4 0 014-4h6a4 4 0 014 4v4" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                              </svg>
                              <span class="text-sm text-gray-900">United States</span>
                            </div>
                          </div>
                          <div class="flex items-center justify-between p-2 rounded-md hover:bg-gray-50 cursor-pointer">
                            <div class="flex items-center gap-2">
                              <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4a4 4 0 014-4h6a4 4 0 014 4v4" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                              </svg>
                              <span class="text-sm text-gray-900">United Kingdom</span>
                            </div>
                          </div>
                          <div class="flex items-center justify-between p-2 rounded-md hover:bg-gray-50 cursor-pointer">
                            <div class="flex items-center gap-2">
                              <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4a4 4 0 014-4h6a4 4 0 014 4v4" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                              </svg>
                              <span class="text-sm text-gray-900">Canada</span>
                            </div>
                          </div>
                          <div class="flex items-center justify-between p-2 rounded-md hover:bg-gray-50 cursor-pointer">
                            <div class="flex items-center gap-2">
                              <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4a4 4 0 014-4h6a4 4 0 014 4v4" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 3h10a2 2 0 012 2v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z" />
                              </svg>
                              <span class="text-sm text-gray-900">Australia</span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  
                  <!-- Status Column -->
                  <div class="flex items-center gap-2">
                    <div class="relative">
                      <input type="checkbox" class="sr-only" id="site-toggle" v-model="isSiteActive" />
                      <label for="site-toggle" class="flex items-center cursor-pointer">
                        <div class="w-10 h-6 rounded-full p-1 transition-colors" :class="isSiteActive ? 'bg-green-500' : 'bg-gray-300'">
                          <div class="w-4 h-4 bg-white rounded-full shadow transform transition-transform" :class="isSiteActive ? 'translate-x-4' : 'translate-x-0'"></div>
                        </div>
                      </label>
                    </div>
                    <span class="text-sm text-gray-700">{{ isSiteActive ? 'Active' : 'Inactive' }}</span>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Footer -->
            <div class="p-6 border-t border-gray-200 bg-gray-50">
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-6 text-sm text-gray-600">
                  <span>Active sites: 1</span>
                  <span class="flex items-center gap-1">
                    Location quota: 0/100
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                  </span>
                </div>
                <div class="flex items-center gap-3">
                  <button class="px-4 py-2 text-gray-600 text-sm border border-gray-300 rounded-md hover:bg-gray-50 transition-colors">
                    Trash
                  </button>
                  <button class="px-6 py-2 bg-purple-600 text-white rounded-md text-sm font-medium hover:bg-purple-700 transition-colors">
                    Confirm and continue
                  </button>
                </div>
              </div>
              <p class="text-xs text-gray-500 mt-2">Activation and deactivation quota points are</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'

const props = defineProps({
  isOpen: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['close'])

const searchQuery = ref('')
const isSiteActive = ref(true)
const isWorldwideDropdownOpen = ref(false)
const selectedWorldwide = ref('Worldwide')
const worldwideOptions = ['Worldwide', 'United States', 'United Kingdom', 'Canada', 'Australia']
const worldwideSearch = ref('')

const selectWorldwide = (option) => {
  selectedWorldwide.value = option
}

const closeModal = () => {
  emit('close')
}
</script>

<style scoped>
/* Slide in animation */
.modal-enter-active,
.modal-leave-active {
  transition: all 0.3s ease;
}

.modal-enter-from {
  transform: translateX(100%);
}

.modal-leave-to {
  transform: translateX(100%);
}
</style> 