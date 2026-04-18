<template>
  <div class="min-h-screen">
    <!-- Show table view when a keyword is selected -->
    <ContentPlannerViewTable
      v-if="showTableView && selectedKeyword"
      :keywordData="selectedKeyword"
      :folders="folders"
      @back="goBackToMain"
      @viewArticle="handleViewArticle"
    />

    <!-- Main content planner view -->
    <div v-else>
      <!-- Main Content -->
      <div class="px-4 md:px-6 lg:px-10 py-2">
        <div class="grid lg:grid-cols-1 gap-4 md:gap-8 items-start max-w-3xl">
          <!-- Left Side - Form -->
          <div class="rounded-xl shadow-lg p-2">
            <div class="mb-6 md:mb-8">
              <h1 class="text-2xl md:text-3xl lg:text-4xl font-bold text-gray-100 mb-3 md:mb-4">
                Content Planner
              </h1>
              <p class="text-sm md:text-base lg:text-lg text-gray-300 leading-relaxed">
                Create editorial calendars for your SEO content strategy. Simplify keyword targeting,
                clustering, and content planning with our easy-to-use tool.
              </p>
            </div>

            <div class="space-y-6">
              <!-- Keyword Multi-Select -->
              <div>
                <MultiSelect
                  v-model="selectedKeywords"
                  placeholder="Select a keyword for your content plan"
                  :max-selections="1"
                  :has-error="!!keywordError"
                  :error-message="keywordError"
                />
              </div>

              <!-- URL and Country Row -->
              <div class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                  <input v-model="url" type="url" placeholder="Enter Page URL (optional) (e.g., https://example.com)"
                    @input="sanitizeUrl"
                    @blur="validateUrl"
                    :class="[
                      'w-full px-3 md:px-4 py-2 text-sm md:text-base text-white bg-transparent rounded-lg border-2 focus:outline-none transition-colors',
                      urlError ? 'border-red-500 focus:border-red-500' : 'border-gray-200 focus:border-green-500'
                    ]" />
                  <p v-if="urlError" class="text-red-400 text-xs md:text-sm mt-1">{{ urlError }}</p>
                </div>
                <div class="w-auto ml-3">
                  <CountrySelector
                    v-model="selectedCountry"
                    v-model:open="countryDropdownOpen"
                    :preferred-countries="['US', 'GB', 'CA']"
                    :default-country="'US'"
                    :enabled-flags="false"
                    :enabled-country-code="false"
                    class="w-40"
                    height-class="h-[48px]"
                  />
                </div>
              </div>

              <!-- Submit Button -->
              <button 
                @click="handleSubmit" 
                :disabled="!isFormValid || isGenerating"
                class="w-full bg-gradient-to-r from-[#2297FC] to-[#8448C8] !disabled:opacity-100  disabled:opacity-50 disabled:cursor-not-allowed text-white font-semibold py-2.5 md:py-3 px-4 md:px-6 text-sm md:text-base rounded-lg transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 flex items-center justify-center"
              >
                <span v-if="isGenerating">
                  <svg class="animate-spin h-4 w-4 md:h-5 md:w-5 mr-2 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                  </svg>
                  Generating...
                </span>
                <span v-else>
                  Generate Keyword Clusters
                </span>
              </button>
            </div>
          </div>
        </div>

        <!-- Results Table -->
        <div class="mt-6 md:mt-8 lg:mt-12 bg-[#131327] rounded-lg border-gray-900 border-t-0 overflow-hidden mb-5">
          <!-- Search Filter -->
          <div class="customSearchAndSortContainer_SszDn my-3 mx-2 md:mx-4">
            <div class="searchAndSort_KfNrd" style="border: none; border-radius: 8px 8px 0 0;">
              <div class="ant-row searchAndSortInner_RqBIW flex justify-end gap-2">
                <div class="relative w-full md:w-auto">
                  <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                  </div>
                  <input
                    v-model="searchFilter"
                    type="text"
                    placeholder="Search..."
                    class="pl-8 w-full md:w-64 py-2 border border-[#515151] bg-[#131327] text-white rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all text-sm"
                  />
                </div>
              </div>
            </div>
          </div>

          <!-- Table -->
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y border-[#2E2F40]">
              <thead class="bg-[#18182C]">
                <tr>
                  <th class="px-3 md:px-6 py-2 text-left text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">
                    Keyword
                  </th>
                  <th
                    class="px-3 md:px-6 py-2 text-left text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap cursor-pointer hover:bg-[#2A2A3C] transition-colors"
                    @click="handleSort('topics')">
                    <div class="flex items-center">
                      Topics
                      <SortIcon field="topics" />
                    </div>
                  </th>
                  <th
                    class="px-3 md:px-6 py-2 text-left text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap cursor-pointer hover:bg-[#2A2A3C] transition-colors"
                    @click="handleSort('searchedOn')">
                    <div class="flex items-center">
                      <div>
                        <div>Searched</div>
                        <div>On</div>
                      </div>
                      <SortIcon field="searchedOn" />
                    </div>
                  </th>
                  <th class="px-3 md:px-6 py-2 text-center text-xs font-bold text-[#A0A3B1] uppercase tracking-wider whitespace-nowrap">
                    Actions
                  </th>
                  <th class="px-3 md:px-6 py-2 w-8 md:w-12"></th>
                </tr>
              </thead>
              <tbody class="bg-[#131327] divide-y divide-gray-900">
                <tr v-if="paginatedData.length === 0">
                  <td colspan="5" class="px-6 py-12">
                    <div class="flex flex-col items-center">
                      <svg class="w-16 h-16 text-gray-600 mb-4" fill="currentColor" viewBox="0 0 64 41">
                        <g transform="translate(0 1)" fill="none" fill-rule="evenodd">
                          <ellipse class="fill-gray-700" cx="32" cy="33" rx="32" ry="7" />
                          <g class="fill-gray-600" fill-rule="nonzero">
                            <path
                              d="M55 12.76L44.854 1.258C44.367.474 43.656 0 42.907 0H21.093c-.749 0-1.46.474-1.947 1.257L9 12.761V22h46v-9.24z" />
                            <path
                              d="M41.613 15.931c0-1.605.994-2.93 2.227-2.931H55v18.137C55 33.26 53.68 35 52.05 35h-40.1C10.32 35 9 33.259 9 31.137V13h11.16c1.233 0 2.227 1.323 2.227 2.928v.022c0 1.605 1.005 2.901 2.237 2.901h14.752c1.232 0 2.237-1.308 2.237-2.913v-.007z" />
                          </g>
                        </g>
                      </svg>
                      <p class="text-gray-500">No data</p>
                    </div>
                  </td>
                </tr>
                <tr v-for="item in paginatedData" :key="item.id" class="hover:bg-[#2A2A3C] cursor-pointer transition-colors"
                  @click="viewTopics(item)">
                  <td class="px-3 md:px-6 py-2">
                    <div>
                      <div class="flex items-center text-sm md:text-base text-white font-medium mb-1 hover:text-blue-400 transition-colors">
                        {{ item.keyword }}
                        <svg class="w-3 h-3 md:w-4 md:h-4 ml-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                      </div>
                      <div class="flex items-center text-xs md:text-sm text-gray-400">
                        <a :href="item.fullUrl" target="_blank" rel="noopener noreferrer"
                          class="hover:text-blue-400 transition-colors truncate max-w-[200px] md:max-w-none" @click.stop>
                          {{ item.fullUrl }}
                        </a>
                        <img :src="`https://flagcdn.com/w20/${item.country.toLowerCase()}.png`" :alt="item.country"
                          class="w-4 h-3 md:w-5 md:h-4 ml-2 object-cover rounded-sm flex-shrink-0" />
                      </div>
                    </div>
                  </td>
                  <td class="px-3 md:px-6 py-2">
                    <div class="text-sm md:text-base text-white font-medium">{{ item.topics }}</div>
                  </td>
                  <td class="px-3 md:px-6 py-2">
                    <div>
                      <div class="text-sm md:text-base text-white font-medium">{{ item.searchedOn }}</div>
                      <div class="text-xs md:text-sm text-gray-400">{{ item.time }}</div>
                    </div>
                  </td>
                  <td class="px-3 md:px-6 py-2 text-center">
                    <button @click.stop="viewTopics(item)"
                      class="bg-[#2B82F7] text-white px-3 md:px-4 py-1.5 md:py-2 text-xs md:text-sm rounded-lg transition-colors">
                      View Topics
                    </button>
                  </td>
                  <td class="px-3 md:px-6 py-2">
                    <div class="relative">
                      <button @click.stop="toggleActionMenu(item.id)"
                        class="text-gray-400 hover:text-gray-200 transition-colors">
                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="currentColor" viewBox="0 0 20 20">
                          <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                          <path d="M10 4a2 2 0 100-4 2 2 0 000 4z" />
                          <path d="M10 20a2 2 0 100-4 2 2 0 000 4z" />
                        </svg>
                      </button>

                      <!-- Action Menu -->
                      <div v-show="activeActionMenu === item.id"
                        class="absolute right-0 top-[-50px] mt-1 bg-[#18182C] border border-gray-700 rounded-lg shadow-lg z-20 min-w-[120px]">
                        <button @click.stop="deleteKeyword(item.id)"
                          class="w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-red-500/10 transition-colors">
                          Delete
                        </button>
                      </div>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Pagination -->
          <div class="paginationContainer_tVixD">
            <div class="flex flex-col md:flex-row justify-between items-center w-full px-2 py-4 gap-3">
              <!-- Total results info -->
              <span class="ant-pagination-total-text text-[#A3A4A4] text-xs order-2 md:order-1">
                {{ start }}–{{ end }} of {{ totalItems }} results shown
              </span>

              <!-- Pagination controls -->
              <ul class="ant-pagination pagination_owuk8 flex items-center space-x-1 order-1 md:order-2" 
                  v-if="totalPages > 1">
                <!-- Previous Button -->
                <li class="ant-pagination-prev" 
                    :class="{ 'opacity-50 pointer-events-none': currentPage === 1 }">
                  <button class="ant-pagination-item-link p-1 rounded hover:bg-[#2A2A3C] text-gray-400"
                          @click="goToPage(currentPage - 1)">
                    <svg viewBox="64 64 896 896" width="14" height="14" fill="currentColor">
                      <path d="M724 218.3V141c0-6.7-7.7-10.4-12.9-6.3L260.3 486.8a31.86 31.86 0 000 50.3l450.8 352.1c5.3 4.1 12.9.4 12.9-6.3v-77.3c0-4.9-2.3-9.6-6.1-12.6l-360-281 360-281.1c3.8-3 6.1-7.7 6.1-12.6z"></path>
                    </svg>
                  </button>
                </li>

                <!-- Page Numbers -->
                <li v-for="page in displayVisiblePages" :key="page"
                    class="ant-pagination-item cursor-pointer text-sm px-2 py-1 rounded"
                    :class="{
                      'bg-[#2B82F7] text-white': page === currentPage,
                      'text-gray-400 hover:bg-[#2A2A3C]': page !== currentPage,
                      'pointer-events-none': page === '...'
                    }"
                    @click="page !== '...' && goToPage(page)">
                  {{ page }}
                </li>

                <!-- Next Button -->
                <li class="ant-pagination-next"
                    :class="{ 'opacity-50 pointer-events-none': currentPage === totalPages }">
                  <button class="ant-pagination-item-link p-1 rounded hover:bg-[#2A2A3C] text-gray-400"
                          @click="goToPage(currentPage + 1)">
                    <svg viewBox="64 64 896 896" width="14" height="14" fill="currentColor">
                      <path d="M765.7 486.8L314.9 134.7A7.97 7.97 0 00302 141v77.3c0 4.9 2.3 9.6 6.1 12.6l360 281.1-360 281.1c-3.9 3-6.1 7.7-6.1 12.6V883c0 6.7 7.7 10.4 12.9 6.3l450.8-352.1a31.96 31.96 0 000-50.4z"></path>
                    </svg>
                  </button>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import { useRouter } from 'vue-router'
import ContentPlannerViewTable from './ContentPlannerViewTable.vue'
import CountrySelector from '../../common/CountrySelector.vue'
import MultiSelect from '../../common/MultiSelect.vue'
import { useAuthStore } from '@/store/auth'
import axios from 'axios'

const selectedKeywords = ref([])
const url = ref('')
const selectedCountry = ref(null)
const countryDropdownOpen = ref(false)
const searchFilter = ref('')
const sortField = ref('')
const sortDirection = ref('asc')
const activeActionMenu = ref(null)
const currentPage = ref(1)
const pageSize = ref(10)
const isGenerating = ref(false)
const keywordError = ref('')
const urlError = ref('')

const showTableView = ref(false)
const selectedKeyword = ref(null)
const keywordData = ref([])
const folders = ref([])
const router = useRouter()

const getAuthToken = () => localStorage.getItem('token') || ''

// Computed property to check if form is valid
const isFormValid = computed(() => {
  // Check if at least one keyword is selected
  const keywordValid = selectedKeywords.value && selectedKeywords.value.length > 0
  // Check if URL is valid (empty is allowed for optional field)
  const urlValid = !url.value.trim() || (!urlError.value && (url.value.startsWith('http://') || url.value.startsWith('https://')))
  
  return keywordValid && urlValid
})

// Initialize validation state
const initializeValidation = () => {
  keywordError.value = ''
  urlError.value = ''
}

// Validation function for keywords
const validateKeywords = () => {
  if (!selectedKeywords.value || selectedKeywords.value.length === 0) {
    keywordError.value = 'Please select a keyword'
    return false
  }
  keywordError.value = ''
  return true
}

// URL validation function
const isValidUrl = (string) => {
  try {
    const url = new URL(string)
    return url.protocol === 'http:' || url.protocol === 'https:'
  } catch (_) {
    return false
  }
}

// Sanitize URL input
const sanitizeUrl = (event) => {
  let value = event.target.value
  
  // Remove invalid characters that shouldn't be in URLs
  // Allow: letters, numbers, dots, slashes, hyphens, colons, question marks, equals, ampersands, percent signs, plus signs, hash
  // Remove spaces and other invalid characters
  const sanitized = value.replace(/[^a-zA-Z0-9.\/\-:?=&%+#]/g, '')
  
  if (sanitized !== value) {
    // Show error message briefly, then clear it
    urlError.value = 'Invalid characters removed from URL'
    url.value = sanitized
    
    // Clear error after a short delay to show the message
    setTimeout(() => {
      urlError.value = ''
    }, 2000)
  } else {
    // Clear error if input is valid
    urlError.value = ''
  }
}

// Validate URL input
const validateUrl = (event) => {
  let value = event.target.value.trim()
  
  if (!value) {
    urlError.value = ''
    return
  }
  
  // Auto-prepend https:// if no protocol is provided
  if (!value.startsWith('http://') && !value.startsWith('https://')) {
    if (value.includes('.') && !value.includes(' ')) {
      // Looks like a domain, prepend https://
      value = 'https://' + value
      url.value = value
      // Clear any previous errors since we auto-corrected
      urlError.value = ''
    } else {
      urlError.value = 'URL must start with http:// or https://'
      return
    }
  }
  
  // Check if it's a valid URL
  if (!isValidUrl(value)) {
    urlError.value = 'Please enter a valid URL'
    return
  }
  
  // Check URL length
  if (value.length > 1000) {
    urlError.value = 'URL is too long (maximum 1000 characters)'
    return
  }
  
  urlError.value = ''
}

const loadKeywords = async () => {
  try {
    const res = await axios.get('/api/content/keywords', {
      headers: {
        'Authorization': `Bearer ${getAuthToken()}`,
        'Accept': 'application/json'
      }
    })
    keywordData.value = res.data.data
  } catch (e) {
    console.error('Failed to load keywords:', e)
  }
}

const handleSubmit = async () => {
  if (!isFormValid.value) return

  let formattedUrl = url.value.trim()
  if (formattedUrl && !formattedUrl.startsWith('http')) {
    formattedUrl = 'https://' + formattedUrl
  }

  // Get the selected keyword as a string
  const keywordString = selectedKeywords.value.join(', ')
  console.log('Selected keywords array:', selectedKeywords.value)
  console.log('Keywords string for API:', keywordString)

  isGenerating.value = true
  try {
    const res = await axios.post('/api/content/planner/generate', {
      keyword: keywordString,
      keywords: keywordString, // Send as comma-separated string
      url: formattedUrl,
      country_code: selectedCountry.value?.iso2 || 'US'
    }, {
      headers: {
        'Authorization': `Bearer ${getAuthToken()}`,
        'Accept': 'application/json'
      }
    })
    if (res.data && res.data.success && res.data.data) {
      keywordData.value = [res.data.data, ...keywordData.value]
      selectedKeywords.value = []
      url.value = ''
    }
  } catch (e) {
    if (window.Swal) {
      window.Swal.fire('Error', 'Failed to generate clusters', 'error')
    }
    console.error('Failed to generate clusters:', e)
  } finally {
    isGenerating.value = false
  }
}

const viewTopics = async (item) => {
  // Use clusters and common_words directly if present in item
  if (Array.isArray(item.clusters) && Array.isArray(item.common_words)) {
    selectedKeyword.value = item
    showTableView.value = true
    // Load folders separately since item.folders might be empty
    if (!item.folders || item.folders.length === 0) {
      await loadFolders()
    } else {
      folders.value = item.folders
    }
    return
  }
  // Otherwise, fetch clusters from API (for backward compatibility)
  axios.get(`/api/content/planner/clusters`, {
    params: { keyword: item.keyword, url: item.fullUrl, country_code: item.country },
    headers: {
      'Authorization': `Bearer ${getAuthToken()}`,
      'Accept': 'application/json'
    }
  }).then(({ data }) => {
    const rec = Array.isArray(data?.data) ? data.data[0] : data?.data || {};
    // Always get folders from the API response, not from cluster data
    folders.value = Array.isArray(data.folders) ? data.folders : []
    selectedKeyword.value = {
      ...item,
      ...rec,
      clusters: Array.isArray(rec.clusters) ? rec.clusters : [],
      common_words: Array.isArray(rec.common_words) ? rec.common_words : []
    };
    showTableView.value = true;
  }).catch(() => {
    selectedKeyword.value = { ...item, clusters: [], common_words: [] };
    // Even on error, try to load folders separately
    loadFolders();
    showTableView.value = true;
  });

}

const goBackToMain = () => {
  showTableView.value = false
  selectedKeyword.value = null
}

// Function to load folders separately
const loadFolders = async () => {
  try {
    const auth = useAuthStore()
    const response = await axios.get('/api/folders', {
      params: { user_id: auth.user?.id },
      headers: {
        'Authorization': `Bearer ${getAuthToken()}`,
        'Accept': 'application/json'
      }
    })
    
    if (response.data.success && Array.isArray(response.data.data)) {
      folders.value = response.data.data
    }
  } catch (error) {
    console.error('Error loading folders:', error)
    folders.value = []
  }
}

const handleViewArticle = (articleData) => {
  console.log('keywordData', articleData.keywordData)
  // Note: Session storage code has been commented out to match KeywordResearchDetail.vue flow
  // sessionStorage.setItem('openArticle', JSON.stringify({
  //   articleId: articleData.articleId,
  //   title: articleData.title,
  //   keywords: articleData.keywords,
  //   keywordData: articleData.keywordData,
  //   fromContentPlanner: true
  // }))

  // Navigate to Content Genius
  router.push('/dashboard/content/content-genius')
}

const toggleActionMenu = (id) => {
  activeActionMenu.value = activeActionMenu.value === id ? null : id
}

const deleteKeyword = async (id) => {
  if (window.Swal) {
    const res = await window.Swal.fire({
      title: 'Delete keyword?',
      text: 'Are you sure you want to delete this keyword? This action cannot be undone.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: 'Yes, delete it!'
    })
    if (res.isConfirmed) {
      try {
        // Show loading state
        window.Swal.fire({
          title: 'Deleting...',
          text: 'Please wait while we delete the keyword.',
          allowOutsideClick: false,
          didOpen: () => {
            window.Swal.showLoading()
          }
        })

        // Call API to delete from database
        const response = await axios.delete('/api/content/planner/clusters', {
          data: { id: id },
          headers: {
            'Authorization': `Bearer ${getAuthToken()}`,
            'Accept': 'application/json',
            'Content-Type': 'application/json'
          }
        })

        if (response.data.success) {
          // Remove from local array only after successful API call
          keywordData.value = keywordData.value.filter(k => k.id !== id)
          
          // Show success message
          window.Swal.fire({
            title: 'Deleted!',
            text: 'The keyword has been deleted successfully.',
            icon: 'success',
            timer: 2000,
            showConfirmButton: false
          })
        } else {
          throw new Error(response.data.message || 'Failed to delete keyword')
        }
      } catch (error) {
        console.error('Error deleting keyword:', error)
        
        // Show error message
        window.Swal.fire({
          title: 'Error!',
          text: error.response?.data?.message || 'Failed to delete keyword. Please try again.',
          icon: 'error',
          confirmButtonText: 'OK'
        })
      }
    }
  } else {
    if (confirm('Are you sure you want to delete this keyword? This action cannot be undone.')) {
      try {
        // Call API to delete from database
        const response = await axios.delete('/api/content/planner/clusters', {
          data: { id: id },
          headers: {
            'Authorization': `Bearer ${getAuthToken()}`,
            'Accept': 'application/json',
            'Content-Type': 'application/json'
          }
        })

        if (response.data.success) {
          // Remove from local array only after successful API call
          keywordData.value = keywordData.value.filter(k => k.id !== id)
          alert('Keyword deleted successfully!')
        } else {
          throw new Error(response.data.message || 'Failed to delete keyword')
        }
      } catch (error) {
        console.error('Error deleting keyword:', error)
        alert(error.response?.data?.message || 'Failed to delete keyword. Please try again.')
      }
    }
  }
  activeActionMenu.value = null
}

const filteredData = computed(() => {
  if (!searchFilter.value || searchFilter.value.trim() === '') {
    return keywordData.value
  }
  
  const searchTerm = searchFilter.value.toLowerCase().trim()
  const filtered = keywordData.value.filter(item => {
    const keyword = (item.keyword || '').toLowerCase()
    const domain = (item.domain || '').toLowerCase()
    
    return keyword.includes(searchTerm) || domain.includes(searchTerm)
  })
  
  console.log('Search Debug:', {
    searchFilter: searchFilter.value,
    searchTerm,
    totalItems: keywordData.value.length,
    filteredItems: filtered.length,
    sampleItem: keywordData.value[0]
  })
  
  return filtered
})

const sortedData = computed(() => {
  const data = [...filteredData.value]
  if (!sortField.value) return data
  return data.sort((a, b) => {
    let aVal = a[sortField.value]
    let bVal = b[sortField.value]
    if (sortField.value === 'topics') {
      aVal = Number(aVal)
      bVal = Number(bVal)
    }
    if (sortDirection.value === 'asc') {
      return aVal > bVal ? 1 : aVal < bVal ? -1 : 0
    } else {
      return aVal < bVal ? 1 : aVal > bVal ? -1 : 0
    }
  })
})

// Pagination computed properties
const totalItems = computed(() => sortedData.value.length)
const totalPages = computed(() => {
  if (pageSize.value <= 0) return 1
  return Math.max(1, Math.ceil(totalItems.value / pageSize.value))
})
const paginatedData = computed(() => {
  // Safety check: if no data, return empty array
  if (!sortedData.value || sortedData.value.length === 0) {
    return []
  }
  
  // Safety check: ensure currentPage is valid
  const validCurrentPage = Math.max(1, Math.min(currentPage.value, totalPages.value))
  if (validCurrentPage !== currentPage.value) {
    currentPage.value = validCurrentPage
  }
  
  const start = (validCurrentPage - 1) * pageSize.value
  const end = start + pageSize.value
  const result = sortedData.value.slice(start, end)
  
  return result
})

const start = computed(() => {
  if (totalItems.value === 0) return 0
  return (currentPage.value - 1) * pageSize.value + 1
})

const end = computed(() => {
  if (totalItems.value === 0) return 0
  return Math.min(currentPage.value * pageSize.value, totalItems.value)
})

const displayVisiblePages = computed(() => {
  const total = totalPages.value
  const current = currentPage.value
  const delta = 1 // how many pages around the current one

  if (total <= 5) {
    // if total pages small, show all
    return Array.from({ length: total }, (_, i) => i + 1)
  }

  const pages = []
  // Always show first page
  pages.push(1)

  // Show current page and neighbors
  for (let i = Math.max(2, current - delta); i <= Math.min(total - 1, current + delta); i++) {
    pages.push(i)
  }

  // Always show last page
  if (total > 1) {
    pages.push(total)
  }

  // Add ellipsis where needed
  const result = []
  let prev = 0
  for (const page of pages) {
    if (page - prev > 1) {
      result.push('...')
    }
    result.push(page)
    prev = page
  }

  return [...new Set(result.filter(Boolean))] // remove duplicates
})

// Watchers to reset pagination when filters change
watch(searchFilter, () => {
  currentPage.value = 1
})

watch(sortField, () => {
  currentPage.value = 1
})

watch(sortDirection, () => {
  currentPage.value = 1
})

watch(pageSize, () => {
  currentPage.value = 1
})

// Watch totalPages to ensure currentPage doesn't exceed available pages
watch(totalPages, (newTotalPages) => {
  if (currentPage.value > newTotalPages && newTotalPages > 0) {
    currentPage.value = 1
  }
})

const handleSort = (field) => {
  if (sortField.value === field) {
    sortDirection.value = sortDirection.value === 'asc' ? 'desc' : 'asc'
  } else {
    sortField.value = field
    sortDirection.value = 'asc'
  }
}

// Pagination function
const goToPage = (page) => {
  if (page < 1 || page > totalPages.value) return
  currentPage.value = page
}

onMounted(async () => {
  initializeValidation()
  await loadKeywords()
  // Preload folders so they're available when needed
  await loadFolders()
})
</script>

<style scoped>
@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }

  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-fade-in {
  animation: fadeIn 0.3s ease-in-out;
}

/* Custom scrollbar for table */
.overflow-x-auto::-webkit-scrollbar {
  height: 6px;
}

.overflow-x-auto::-webkit-scrollbar-track {
  background: #1f2937;
  border-radius: 3px;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
  background: #4b5563;
  border-radius: 3px;
}

.overflow-x-auto::-webkit-scrollbar-thumb:hover {
  background: #6b7280;
}

/* Focus states for better accessibility */
input:focus,
button:focus {
  outline: none;
  box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.1);
}

/* Smooth transitions for interactive elements */
button,
input,
.cursor-pointer {
  transition: all 0.2s ease-in-out;
}

/* Hover effects for table rows */
tbody tr:hover {
  transform: translateY(-1px);
}

/* Scrollbar for country dropdown */
.max-h-60::-webkit-scrollbar {
  width: 6px;
}

.max-h-60::-webkit-scrollbar-track {
  background: #1f2937;
  border-radius: 3px;
}

.max-h-60::-webkit-scrollbar-thumb {
  background: #4b5563;
  border-radius: 3px;
}

.max-h-60::-webkit-scrollbar-thumb:hover {
  background: #6b7280;
}

/* Pagination styles */
.paginationContainer_tVixD {
  background: #131327;
  border-top: 1px solid #2E2F40;
}

.ant-pagination-item-link {
  color: #A3A4A4;
}

.ant-pagination-item-link:hover {
  color: #FFFFFF;
}

/* Table row transition */
tbody tr {
  transition: background-color 0.15s ease;
}
</style>