<template>
  <div class="flex-grow transition-all duration-200 overflow-visible bg-[#0F0F23] min-h-screen">
    <div class="px-4 md:px-6 lg:pl-10 py-4 lg:pr-[20%]">
      <!-- Header -->
      <div class="mb-6 md:mb-8 text-left">
        <h1 class="text-2xl md:text-3xl lg:text-4xl font-bold text-gray-50 mb-3 md:mb-4">SEO Metatags</h1>
        <p class="text-sm md:text-base lg:text-lg text-gray-300">
          Generate SEO-friendly meta tags for your landing pages with the help of our content AI technology.
        </p>
      </div>

      <!-- Form Content -->
      <div class="mb-6 md:mb-8">
        <!-- SEO Metatags Form -->
        <div class="space-y-4 md:space-y-6">
          <form @submit.prevent="generateSingleMetatags" class="space-y-4">
                <!-- Company Name and Page URL Row -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6">
                  <div v-show="false">
                    <label class="block text-sm font-medium text-gray-100 mb-2">
                      Company name
                    </label>
                    <div class="relative">
                      <input
                        type="text"
                        v-model="singleForm.companyName"
                        placeholder="e.g Coffeemakers"
                        class="w-full text-gray-100 px-4 py-2 bg-gray-700 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent text-sm"
                      />
                      <div v-if="singleFormErrors.companyName" class="text-red-500 text-xs mt-1">{{ singleFormErrors.companyName }}</div>
                    </div>
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-100 mb-2">
                      Page URL
                    </label>
                    <div class="relative">
                      <input
                        type="text"
                        v-model="singleForm.pageUrl"
                        placeholder="e.g https://Coffeemakers.com"
                        class="w-full text-gray-100 px-3 md:px-4 py-2.5 md:py-3 bg-transparent rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent text-sm"
                      />
                      <div v-if="singleFormErrors.pageUrl" class="text-red-500 text-xs mt-1">{{ singleFormErrors.pageUrl }}</div>
                    </div>
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-gray-100 mb-2">
                      Title
                    </label>
                    <div class="relative">
                      <textarea
                        v-model="singleForm.title"
                        placeholder="e.g. Coffeemakers sells highest quality blends"
                        rows="1"
                        class="w-full text-gray-100 px-3 md:px-4 py-2.5 md:py-3 bg-transparent rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent text-sm resize-none"
                      ></textarea>
                      <div v-if="singleFormErrors.title" class="text-red-500 text-xs mt-1">{{ singleFormErrors.title }}</div>
                    </div>
                  </div>
                </div>

                <!-- Target Keywords -->
                <div class="relative z-10">
                  <label class="block text-sm font-medium text-gray-100 mb-2">
                    Target Keywords
                  </label>
                  <div class="relative" style="z-index: 9999;">
                    <MultiSelect
                      v-model="selectedKeywords"
                      placeholder="Select keywords for your meta tags"
                      :max-selections="3"
                      :has-error="!!singleFormErrors.targetKeywords"
                      :error-message="singleFormErrors.targetKeywords"
                    />
                  </div>
                  <p class="text-xs text-gray-500 mt-1">
                    Select up to 3 keywords for your meta tags.
                  </p>
                </div>

                <!-- Generate Button -->
                <div class="pt-2 md:pt-4">
                  <button
                    type="submit"
                    :disabled="isGenerating"
                    class="w-full md:w-auto bg-gradient-to-r from-[#2297FC] to-[#8448C8] opacity-100 hover:opacity-100 px-4 md:px-6 py-2.5 md:py-2 rounded-lg text-sm md:text-base font-medium transition-colors disabled:opacity-50 disabled:cursor-not-allowed duration-200"
                  >
                    <span v-if="isGenerating">Generating...</span>
                    <span v-else>Generate Ideas</span>
                  </button>
                </div>
              </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Slide-out Drawer Modal -->
  <transition name="drawer-slide">
    <div
      v-if="showContentModal"
      class="fixed inset-0 z-50 flex justify-end bg-black/40"
      @click.self="showContentModal = false"
    >
      <div class="bg-[#131327] w-full max-w-full lg:max-w-[88rem] h-full shadow-xl flex flex-col drawer-panel">
        <!-- Header -->
        <div class="p-4 md:p-6 border-b border-[#222230] flex flex-col md:flex-row items-start md:items-center justify-between gap-3 md:gap-0">
          <span class="font-bold text-white text-base md:text-lg">SEO Metatag Result</span>
          <div class="flex items-center gap-2 md:gap-4 w-full md:w-auto">
            <button 
              @click="downloadExcel"
              :disabled="isDownloading"
              class="flex items-center gap-2 px-3 md:px-4 py-2 bg-gradient-to-r from-[#2297FC] to-[#8448C8] opacity-100 hover:opacity-100 rounded hover:bg-green-700 disabled:opacity-50 text-sm md:text-base flex-1 md:flex-initial justify-center"
            >
              <svg width="14" height="14" class="md:w-4 md:h-4" fill="currentColor" viewBox="0 0 24 24">
                <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
              </svg>
              <span v-if="isDownloading">Downloading...</span>
              <template v-else>
                <span class="hidden sm:inline">Download Excel</span>
                <span class="sm:hidden">Download</span>
              </template>
            </button>
            <button @click="showContentModal = false" class="text-gray-500 hover:text-gray-300 text-2xl md:text-3xl">&times;</button>
          </div>
        </div>

        <!-- Body -->
        <div class="p-4 md:p-6 flex-1 overflow-y-auto">
          <!-- Wrapper -->
          <div>
            <!-- Top bar -->
            <div class="mb-4 md:mb-6">
              <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 md:gap-0">
                <div>
                  <span class="text-lg md:text-xl lg:text-2xl text-white font-semibold">
                    {{ filteredMetatags.length }} SEO Metatags generated
                  </span>
                  <div class="text-gray-500 text-xs md:text-sm">Select the ideas you like and save them to a list.</div>
                </div>
                <button 
                  @click="copyAllToClipboard"
                  class="flex items-center justify-center gap-2 px-3 md:px-4 py-2 bg-[#2B82F7] rounded hover:bg-[#1e6fd4] text-white text-sm md:text-base"
                >
                  <svg width="16" height="16" class="md:w-[18px] md:h-[18px]" fill="none" viewBox="0 0 448 512">
                    <path fill="currentColor"
                          d="M448 128c0 53-43 96-96 96c-28.9 0-54.8-12.8-72.4-33l-89.7 44.9c1.4 6.5 2.1 13.2 2.1 20.1s-.7 13.6-2.1 20.1L279.6 321c17.6-20.2 43.5-33 72.4-33c53 0 96 43 96 96s-43 96-96 96s-96-43-96-96c0-6.9 .7-13.6 2.1-20.1L168.4 319c-17.6 20.2-43.5 33-72.4 33c-53 0-96-43-96-96s43-96 96-96c28.9 0 54.8 12.8 72.4 33l89.7-44.9c-1.4-6.5-2.1-13.2-2.1-20.1c0-53 43-96 96-96s96 43 96 96zM96 304a48 48 0 1 0 0-96 48 48 0 1 0 0 96zM400 128a48 48 0 1 0 -96 0 48 48 0 1 0 96 0zM352 432a48 48 0 1 0 0-96 48 48 0 1 0 0 96z"/>
                  </svg>
                  Copy All
                </button>
              </div>

              <div class="mt-3 md:mt-4">
                <input
                  v-model="searchQuery"
                  type="text"
                  placeholder="Search..."
                  class="w-full md:w-2/3 lg:w-1/2 px-3 md:px-4 py-2 border !border-[#515151] rounded bg-transparent text-sm md:text-base text-white"
                />
              </div>
            </div>

            <!-- Cards -->
            <div>
              <div
                v-for="item in paginatedMetatags"
                :key="item.id"
                class="bg-[#151529] rounded-xl shadow p-4 md:p-6 mb-4 md:mb-6"
              >
                <div class="text-blue-600 text-xs md:text-sm mb-1 break-all">{{ item.url }}</div>
                <div class="text-white font-normal text-base md:text-lg mb-1">{{ item.title }}</div>
                <div class="mb-2 text-[#B0B0B0] text-sm md:text-base">{{ item.description }}</div>
                <div class="bg-[#18182C] rounded p-2 mb-2 overflow-x-auto">
                  <code class="text-xs text-[#EA0E96] whitespace-pre-wrap break-words">{{ item.code }}</code>
                </div>
                <div class="flex flex-col sm:flex-row sm:items-center gap-2 sm:gap-0 text-xs text-[#EDEDEDCC]">
                  <span class="flex-1">Title: {{ item.title_length }} chars | Description: {{ item.description_length }} chars</span>
                  <button class="self-start sm:ml-4 p-2 hover:bg-[#222230] rounded transition-colors" @click="copyToClipboard(item.code)" title="Copy">
                    <svg width="14" height="14" class="md:w-4 md:h-4" fill="none" viewBox="0 0 896 896">
                      <path fill="currentColor"
                            d="M832 64H296c-4.4 0-8 3.6-8 8v56c0 4.4 3.6 8 8 8h496v688c0 4.4 3.6 8 8 8h56c4.4 0 8-3.6 8-8V96c0-17.7-14.3-32-32-32zM704 192H192c-17.7 0-32 14.3-32 32v530.7c0 8.5 3.4 16.6 9.4 22.6l173.3 173.3c2.2 2.2 4.7 4 7.4 5.5v1.9h4.2c3.5 1.3 7.2 2 11 2H704c17.7 0 32-14.3 32-32V224c0-17.7-14.3-32-32-32zM350 856.2L263.9 770H350v86.2zM664 888H414V746c0-22.1-17.9-40-40-40H232V264h432v624z"/>
                  </svg>
                  </button>
              </div>
            </div>

            <!-- Pagination -->
            <div v-if="totalPages > 1" class="flex justify-center items-center flex-wrap gap-1 md:gap-2 mt-4 md:mt-6">
              <button
                @click="currentPage--"
                :disabled="currentPage === 1"
                class="px-2 md:px-3 py-1 rounded border text-sm md:text-base"
                :class="currentPage === 1 ? 'bg-gray-200 text-gray-400' : 'bg-white text-gray-700 hover:bg-gray-100'"
              >&lt;</button>

              <!-- First page -->
              <span
                v-if="currentPage > 3"
                @click="currentPage = 1"
                class="px-2 md:px-3 py-1 rounded border cursor-pointer bg-white text-gray-700 hover:bg-gray-100 text-sm md:text-base"
              >
                1
              </span>
              
              <!-- Ellipsis for first gap -->
              <span
                v-if="currentPage > 4"
                class="px-2 md:px-3 py-1 text-gray-500 text-sm md:text-base"
              >
                ...
              </span>

              <!-- Pages around current page -->
              <span
                v-for="page in visiblePages"
                :key="page"
                @click="currentPage = page"
                class="px-2 md:px-3 py-1 rounded border cursor-pointer text-sm md:text-base"
                :class="currentPage === page ? 'bg-[#2B82F7] text-white' : 'bg-white text-gray-700 hover:bg-gray-100'"
              >
                {{ page }}
              </span>

              <!-- Ellipsis for last gap -->
              <span
                v-if="currentPage < totalPages - 3"
                class="px-2 md:px-3 py-1 text-gray-500 text-sm md:text-base"
              >
                ...
              </span>

              <!-- Last page -->
              <span
                v-if="currentPage < totalPages - 2"
                @click="currentPage = totalPages"
                class="px-2 md:px-3 py-1 rounded border cursor-pointer bg-white text-gray-700 hover:bg-gray-100 text-sm md:text-base"
              >
                {{ totalPages }}
              </span>

              <button
                @click="currentPage++"
                :disabled="currentPage === totalPages"
                class="px-2 md:px-3 py-1 rounded border text-sm md:text-base"
                :class="currentPage === totalPages ? 'bg-gray-200 text-gray-400' : 'bg-white text-gray-700 hover:bg-gray-100'"
              >&gt;</button>
            </div>
          </div> <!-- /Wrapper -->
        </div> <!-- /Body -->
      </div> <!-- /Panel -->
    </div> <!-- /Overlay -->
    </div>
  </transition>

  <!-- Notification Component -->
  <Notification
    :show="notification.show"
    :type="notification.type"
    :title="notification.title"
    :message="notification.message"
    @close="hideNotification"
  />
</template>

<script setup>
import { ref, reactive, computed, watch, onMounted } from 'vue'
import axios from 'axios'
import Notification from '@/components/common/Notification.vue'
import MultiSelect from '@/components/common/MultiSelect.vue'
import { useAuthStore } from '@/store/auth'

// Auth store
const authStore = useAuthStore()

// Reactive state
const isGenerating = ref(false)
const isDownloading = ref(false)
const apiError = ref('')
const selectedKeywords = ref([])

const singleForm = reactive({
  companyName: '',
  pageUrl: '',
  title: '',
  targetKeywords: ''
})

// Bulk form and processed files are commented out
// const bulkForm = reactive({
//   companyName: '',
//   file: null
// })

// const processedFiles = ref([])

// Drawer state
const showContentModal = ref(false)

// SEO Metatag data and pagination
const generatedMetatags = ref([])
const searchQuery = ref('')
const currentPage = ref(1)
const pageSize = 5

// Notification state
const notification = reactive({
  show: false,
  type: 'success',
  title: '',
  message: ''
})

// Validation state for single form
const singleFormErrors = reactive({
  companyName: '',
  pageUrl: '',
  title: '',
  targetKeywords: ''
})

// Computed properties
const filteredMetatags = computed(() => {
  if (!searchQuery.value.trim()) return generatedMetatags.value
  return generatedMetatags.value.filter(item =>
    item.title.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
    item.description.toLowerCase().includes(searchQuery.value.toLowerCase())
  )
})

const paginatedMetatags = computed(() => {
  const start = (currentPage.value - 1) * pageSize
  return filteredMetatags.value.slice(start, start + pageSize)
})

const totalPages = computed(() =>
  Math.ceil(filteredMetatags.value.length / pageSize)
)

const visiblePages = computed(() => {
  const current = currentPage.value
  const total = totalPages.value
  const pages = []
  
  // Show 2 pages before and 2 pages after current page
  const start = Math.max(1, current - 2)
  const end = Math.min(total, current + 2)
  
  for (let i = start; i <= end; i++) {
    pages.push(i)
  }
  
  return pages
})

// Bulk functionality commented out
// const allProcessedFiles = computed(() => {
//   // Combine runtime processed files with stored metatags from database
//   const runtimeFiles = processedFiles.value || []
//   
//   // Convert stored metatags to processed file format, grouped by batch_id
//   const storedFilesByBatch = {}
//   
//   if (storedMetatags.value && storedMetatags.value.length > 0) {
//     storedMetatags.value.forEach(item => {
//       const batchKey = item.batch_id || `single-${item.id}`
//       
//       if (!storedFilesByBatch[batchKey]) {
//         // Use the company name from the database record (which comes from the form)
//         storedFilesByBatch[batchKey] = {
//           id: `stored-${batchKey}`,
//           name: `${item.company_name}_bulk_metatags.csv`, // This will show the form's company name
//           processedOn: new Date(item.created_at).toLocaleDateString(),
//           results: [{
//             company_name: item.company_name, // Use the stored company name from form
//             metatags: []
//           }],
//           companyName: item.company_name, // Use the stored company name from form
//           isStored: true
//         }
//       }
//       
//       // Add the metatag to the batch (all metatags in same batch have same company_name from form)
//       const result = storedFilesByBatch[batchKey].results[0]
//       result.metatags.push({
//         title: item.title,
//         description: item.description,
//         code: item.code,
//         url: item.url,
//         title_length: item.title_length,
//         description_length: item.description_length
//       })
//     })
//   }
//   
//   const storedFiles = Object.values(storedFilesByBatch)
//   
//   // Combine runtime and stored files, sort by processed date (newest first)
//   const combined = [...runtimeFiles, ...storedFiles]
//   
//   return combined.sort((a, b) => {
//     return new Date(b.processedOn) - new Date(a.processedOn)
//   })
// })

// Filtered stored metatags commented out
// const filteredStoredMetatags = computed(() => {
//   if (!storedMetatags.value) return []
//   if (!searchQuery.value.trim()) return storedMetatags.value.slice(0, 10)
//   return storedMetatags.value.filter(item =>
//     item.title.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
//     item.description.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
//     item.company_name.toLowerCase().includes(searchQuery.value.toLowerCase())
//   ).slice(0, 10)
// })

// Methods
const validateSingleForm = () => {
  let valid = true
  // Company name validation removed since field is hidden
  if (!singleForm.pageUrl.trim()) {
    singleFormErrors.pageUrl = 'Page URL is required'
    valid = false
  } else {
    singleFormErrors.pageUrl = ''
  }
  if (!singleForm.title.trim()) {
    singleFormErrors.title = 'Title is required'
    valid = false
  } else {
    singleFormErrors.title = ''
  }
  if (!selectedKeywords.value || selectedKeywords.value.length === 0) {
    singleFormErrors.targetKeywords = 'Please select at least one keyword'
    valid = false
  } else {
    singleFormErrors.targetKeywords = ''
  }
  return valid
}

const showNotification = (type, title, message) => {
  notification.type = type
  notification.title = title
  notification.message = message
  notification.show = true
}

const hideNotification = () => {
  notification.show = false
}

const copyToClipboard = async (text) => {
  try {
    await navigator.clipboard.writeText(text)
    showNotification('success', 'Copied!', 'Metatag code copied to clipboard successfully.')
  } catch (error) {
    showNotification('error', 'Copy Failed', 'Failed to copy to clipboard. Please try again.')
  }
}

const downloadMetatag = (item) => {
  const blob = new Blob([item.code], { type: 'text/plain' })
  const url = window.URL.createObjectURL(blob)
  const link = document.createElement('a')
  link.href = url
  link.download = `${item.title.replace(/[^a-z0-9]/gi, '_').toLowerCase()}.txt`
  document.body.appendChild(link)
  link.click()
  document.body.removeChild(link)
  window.URL.revokeObjectURL(url)
}

const getAuthToken = () => {
  return localStorage.getItem('token') || ''
}

const generateSingleMetatags = async () => {
  if (!validateSingleForm()) return
  
  isGenerating.value = true
  apiError.value = ''
  
  try {
    const user = authStore.user
    
    // Get the selected keywords as a string
    const keywordsString = selectedKeywords.value.join(', ')
    console.log('Selected keywords array:', selectedKeywords.value)
    console.log('Keywords string for API:', keywordsString)
    
    const response = await axios.post('/api/seo-metatags/generate-single', {
      page_url: singleForm.pageUrl,
      title: singleForm.title,
      target_keywords: keywordsString,
      keywords: keywordsString, // Send as comma-separated string
      count: 12,
      // Business data from auth store
      phone: user?.phone || null,
      business_name: user?.business_name || '',
      address: user?.business_address || null,
      // services_offered: Array.isArray(user?.knowledge_graph?.offered_services) 
      //   ? user.knowledge_graph.offered_services.join(', ') 
      //   : (user?.knowledge_graph?.offered_services || ''),
      // target_services: Array.isArray(user?.knowledge_graph?.targeted_services) ? user.knowledge_graph.targeted_services : [],
      // total_services: Array.isArray(user?.knowledge_graph?.targeted_services) ? user.knowledge_graph.targeted_services.length : 0
    }, {
      headers: {
        'Authorization': `Bearer ${getAuthToken()}`,
        'Accept': 'application/json',
        'Content-Type': 'application/json'
      }
    })

    if (response.data.success) {
      generatedMetatags.value = response.data.data
      showContentModal.value = true
      currentPage.value = 1
      
      // Clear the form after successful generation
      singleForm.pageUrl = ''
      singleForm.title = ''
      selectedKeywords.value = []
      
      // Clear any validation errors
      Object.keys(singleFormErrors).forEach(key => {
        singleFormErrors[key] = ''
      })
      
      showNotification('success', 'Generated!', `${response.data.data.length} SEO metatags generated successfully.`)
    } else {
      apiError.value = response.data.message || 'Failed to generate metatags'
      showNotification('error', 'Generation Failed', apiError.value)
    }
  } catch (error) {
    console.error('Error generating metatags:', error)
    apiError.value = error.response?.data?.message || 'An error occurred while generating metatags'
    showNotification('error', 'Generation Failed', apiError.value)
  } finally {
    isGenerating.value = false
  }
}

// Bulk processing functionality commented out
// const processBulkMetatags = async () => {
//   if (!bulkForm.file) {
//     showNotification('error', 'Missing Information', 'Please select a CSV file')
//     return
//   }
// 
//   isProcessing.value = true
//   apiError.value = ''
// 
//   try {
//     const user = authStore.user
//     const formData = new FormData()
//     formData.append('csv_file', bulkForm.file)
//     
//     // Business data from auth store
//     formData.append('phone', user?.phone || '')
//     formData.append('business_name', user?.business_name || '')
//     formData.append('address', user?.business_address || '')
// 
//     const response = await axios.post('/api/seo-metatags/generate-bulk', formData, {
//       headers: {
//         'Authorization': `Bearer ${getAuthToken()}`,
//         'Accept': 'application/json',
//         'Content-Type': 'multipart/form-data'
//       }
//     })
// 
//     if (response.data.success) {
//       // Process bulk results and show in modal
//       const bulkResults = response.data.data
//       const allMetatags = []
//       
//       bulkResults.forEach((result, index) => {
//         result.metatags.forEach((tag, tagIndex) => {
//           allMetatags.push({
//             ...tag,
//             id: `${index}-${tagIndex}`,
//             row_company: result.company_name,
//             original_title: result.original_title
//           })
//         })
//       })
// 
//       generatedMetatags.value = allMetatags
//       showContentModal.value = true
//       currentPage.value = 1
// 
//       // Reset form
//       bulkForm.file = null
//       
//       // Reload stored metatags to refresh the table with new entries
//       setTimeout(async () => {
//         await loadStoredMetatags()
//       }, 1000) // Give backend time to save the data
//       
//       showNotification('success', 'Bulk Processing Complete!', `${response.data.processed_rows} rows processed successfully.`)
//     } else {
//       apiError.value = response.data.message || 'Failed to process bulk metatags'
//       showNotification('error', 'Processing Failed', apiError.value)
//     }
//   } catch (error) {
//     console.error('Error processing bulk metatags:', error)
//     apiError.value = error.response?.data?.message || 'An error occurred while processing bulk metatags'
//     showNotification('error', 'Processing Failed', apiError.value)
//   } finally {
//     isProcessing.value = false
//   }
// }

const downloadExcel = async () => {
  if (generatedMetatags.value.length === 0) return

  isDownloading.value = true
  
  try {
    const response = await axios.post('/api/seo-metatags/export-excel', {
      metatags: generatedMetatags.value
    }, {
      headers: {
        'Authorization': `Bearer ${getAuthToken()}`,
        'Accept': 'application/json',
        'Content-Type': 'application/json'
      },
      responseType: 'blob'
    })

    // Create download link
    const url = window.URL.createObjectURL(new Blob([response.data]))
    const link = document.createElement('a')
    link.href = url
    
    // Extract filename from response headers or use default
    const contentDisposition = response.headers['content-disposition']
    let filename = 'seo_metatags_export.csv'
    if (contentDisposition) {
      const filenameMatch = contentDisposition.match(/filename="?(.+)"?/)
      if (filenameMatch) {
        filename = filenameMatch[1]
      }
    }
    
    link.download = filename
    document.body.appendChild(link)
    link.click()
    document.body.removeChild(link)
    window.URL.revokeObjectURL(url)
    
    showNotification('success', 'Downloaded!', 'Excel file downloaded successfully.')
  } catch (error) {
    console.error('Error downloading Excel:', error)
    showNotification('error', 'Download Failed', 'Failed to download Excel file. Please try again.')
  } finally {
    isDownloading.value = false
  }
}

// Template download functionality commented out
// const downloadTemplate = async () => {
//   try {
//     const response = await axios.get('/api/seo-metatags/download-template', {
//       headers: {
//         'Authorization': `Bearer ${getAuthToken()}`,
//         'Accept': 'application/json'
//       },
//       responseType: 'blob'
//     })
// 
//     const url = window.URL.createObjectURL(new Blob([response.data]))
//     const link = document.createElement('a')
//     link.href = url
//     link.download = 'seo_metatags_template.csv'
//     document.body.appendChild(link)
//     link.click()
//     document.body.removeChild(link)
//     window.URL.revokeObjectURL(url)
//     
//     showNotification('success', 'Template Downloaded!', 'CSV template downloaded successfully.')
//   } catch (error) {
//     console.error('Error downloading template:', error)
//     showNotification('error', 'Download Failed', 'Failed to download template. Please try again.')
//   }
// }

const copyAllToClipboard = async () => {
  try {
    const allCodes = generatedMetatags.value.map(item => item.code).join('\n\n')
    await navigator.clipboard.writeText(allCodes)
    showNotification('success', 'All Copied!', `${generatedMetatags.value.length} metatags copied to clipboard successfully.`)
  } catch (error) {
    showNotification('error', 'Copy Failed', 'Failed to copy all metatags to clipboard. Please try again.')
  }
}

// File download functionality commented out
// const downloadFile = async (file) => {
//   try {
//     const response = await axios.post('/api/seo-metatags/export-excel', {
//       metatags: file.results.flatMap(result => 
//         result.metatags.map((tag, index) => ({
//           ...tag,
//           id: `${result.company_name}-${index}`,
//           row_company: result.company_name,
//           original_title: result.original_title || result.title
//         }))
//       ),
//     }, {
//       headers: {
//         'Authorization': `Bearer ${getAuthToken()}`,
//         'Accept': 'application/json',
//         'Content-Type': 'application/json'
//       },
//       responseType: 'blob'
//     })
// 
//     // Create download link
//     const url = window.URL.createObjectURL(new Blob([response.data]))
//     const link = document.createElement('a')
//     link.href = url
//     
//     // Extract filename from response headers or create one
//     const contentDisposition = response.headers['content-disposition']
//     let filename = `${file.name.replace('.csv', '')}_processed.csv`
//     if (contentDisposition) {
//       const filenameMatch = contentDisposition.match(/filename="?(.+)"?/)
//       if (filenameMatch) {
//         filename = filenameMatch[1]
//       }
//     }
//     
//     link.download = filename
//     document.body.appendChild(link)
//     link.click()
//     document.body.removeChild(link)
//     window.URL.revokeObjectURL(url)
//     
//     showNotification('success', 'File Downloaded!', `${filename} downloaded successfully.`)
//   } catch (error) {
//     console.error('Error downloading file:', error)
//     showNotification('error', 'Download Failed', 'Failed to download file. Please try again.')
//   }
// }

// CSV handling functions commented out
// const parseCSVLine = (line) => {
//   const result = []
//   let current = ''
//   let inQuotes = false
//   
//   for (let i = 0; i < line.length; i++) {
//     const char = line[i]
//     
//     if (char === '"') {
//       inQuotes = !inQuotes
//     } else if (char === ',' && !inQuotes) {
//       result.push(current.trim())
//       current = ''
//     } else {
//       current += char
//     }
//   }
//   
//   result.push(current.trim())
//   return result
// }

// const validateCSVFormat = async (file) => {
//   return new Promise((resolve) => {
//     const reader = new FileReader()
//     reader.onload = (e) => {
//       try {
//         const csvContent = e.target.result
//         const lines = csvContent.split('\n').filter(line => line.trim() !== '')
//         
//         if (lines.length < 2) {
//           resolve({ valid: false, error: 'CSV file must contain at least a header row and one data row' })
//           return
//         }
//         
//         // Parse header row properly
//         const headerRow = parseCSVLine(lines[0]).map(col => col.toLowerCase().trim())
//         const requiredColumns = ['title', 'keywords']
//         
//         // Check if all required columns are present
//         const missingColumns = requiredColumns.filter(col => 
//           !headerRow.some(headerCol => headerCol.includes(col))
//         )
//         
//         if (missingColumns.length > 0) {
//           resolve({ 
//             valid: false, 
//             error: `Missing required columns: ${missingColumns.join(', ')}. Required columns are: Title, Keywords` 
//           })
//           return
//         }
//         
//         // Find Title and Keywords column indices
//         const titleIndex = headerRow.findIndex(col => col.includes('title'))
//         const keywordsIndex = headerRow.findIndex(col => col.includes('keywords'))
//         
//         if (titleIndex === -1 || keywordsIndex === -1) {
//           resolve({ valid: false, error: 'Title or Keywords column not found' })
//           return
//         }
//         
//         // Check data rows for required fields and validate row structure
//         for (let i = 1; i < lines.length; i++) {
//           const row = parseCSVLine(lines[i])
//           
//           // Check if row has enough columns
//           if (row.length < headerRow.length) {
//             resolve({ 
//               valid: false, 
//               error: `Row ${i + 1}: Insufficient columns. Expected ${headerRow.length} columns, found ${row.length}.` 
//             })
//             return
//           }
//           
//           // Check if title is empty
//           if (!row[titleIndex] || row[titleIndex].trim() === '') {
//             resolve({ 
//               valid: false, 
//               error: `Row ${i + 1}: Title cannot be empty. All rows must have a title.` 
//             })
//             return
//           }
//           
//           // Check if keywords is empty
//           if (!row[keywordsIndex] || row[keywordsIndex].trim() === '') {
//             resolve({ 
//               valid: false, 
//               error: `Row ${i + 1}: Keywords cannot be empty. All rows must have keywords.` 
//             })
//             return
//           }
//         }
//         
//         resolve({ valid: true })
//       } catch (error) {
//         resolve({ valid: false, error: 'Invalid CSV format. Please check your file and try again.' })
//       }
//     }
//     reader.onerror = () => {
//       resolve({ valid: false, error: 'Error reading file. Please try again.' })
//     }
//     reader.readAsText(file)
//   })
// }

// const onFileChange = async (event) => {
//   const file = event.target.files[0]
//   
//   // Reset input value so same file can be selected again after removal
//   event.target.value = ''
//   
//   if (!file) {
//     bulkForm.file = null
//     return
//   }
//   
//   // Check file type
//   if (file.type !== 'text/csv' && !file.name.toLowerCase().endsWith('.csv')) {
//     showNotification('error', 'Invalid File Type', 'Please select a CSV file (.csv)')
//     bulkForm.file = null
//     return
//   }
//   
//   // Validate CSV format
//   const validation = await validateCSVFormat(file)
//   if (!validation.valid) {
//     showNotification('error', 'Invalid CSV Format', validation.error)
//     bulkForm.file = null
//     return
//   }
//   
//   // File is valid, accept it
//     bulkForm.file = file
//     showNotification('success', 'File Validated', 'CSV file format is correct and ready for processing')
// }

// Add new reactive state for stored metatags
const storedMetatags = ref([])
const isLoadingStored = ref(false)

// Add method to load stored metatags
const loadStoredMetatags = async () => {
  isLoadingStored.value = true
  try {
    const response = await axios.get('/api/seo-metatags/stored', {
      headers: {
        'Authorization': `Bearer ${getAuthToken()}`,
        'Accept': 'application/json'
      }
    })
    
    if (response.data.success) {
      storedMetatags.value = response.data.data.map(item => ({
        ...item,
        code: item.meta_code,
        url: item.page_url
      }))
    }
  } catch (error) {
    console.error('Error loading stored metatags:', error)
    showNotification('error', 'Loading Failed', 'Failed to load stored metatags.')
  } finally {
    isLoadingStored.value = false
  }
}

// Add method to delete stored metatag
const deleteStoredMetatag = async (id) => {
  try {
    const response = await axios.delete(`/api/seo-metatags/${id}`, {
      headers: {
        'Authorization': `Bearer ${getAuthToken()}`,
        'Accept': 'application/json'
      }
    })
    
    if (response.data.success) {
      storedMetatags.value = storedMetatags.value.filter(item => item.id !== id)
      showNotification('success', 'Deleted!', 'Metatag deleted successfully.')
    }
  } catch (error) {
    console.error('Error deleting metatag:', error)
    showNotification('error', 'Delete Failed', 'Failed to delete metatag.')
  }
}

// Watch for search query changes and reset to page 1
watch(searchQuery, () => {
  currentPage.value = 1
})

// Load data on component mount
onMounted(() => {
  // loadStoredMetatags()
})
</script>

<style scoped>
/* Drawer slide in/out animation */
.drawer-slide-enter-active {
  transition: transform 0.5s cubic-bezier(0.4,0,0.2,1), opacity 0.2s;
}
.drawer-slide-leave-active {
  transition: transform 0.9s cubic-bezier(0.4,0,0.2,1), opacity 0.4s;
}
.drawer-slide-enter-from,
.drawer-slide-leave-to {
  transform: translateX(100%);
  opacity: 0;
}
.drawer-slide-enter-to,
.drawer-slide-leave-from {
  transform: translateX(0);
  opacity: 1;
}
/* Custom styles if needed */
</style>