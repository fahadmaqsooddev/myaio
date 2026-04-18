<template>
  <div class="min-h-screen  text-white">
    <!-- Header Section -->
    <div class="px-8 py-12">
      <h1 class="text-4xl font-bold mb-4">GBP Post Automation</h1>
      <p class="text-gray-300 text-lg mb-8 max-w-2xl">
        Effortlessly manage your Google Business Profile posts with our AI-powered scheduling 
        tool. Save time and maintain consistency by automating your posting schedule.
      </p>
      
      <!-- Business Selection and Add Posts Section -->
      <div class="flex items-center gap-6 mb-8">
        <div class="flex flex-col">
          <label class="text-sm font-medium mb-2">Business</label>
          <div class="relative">
            <button 
              @click="showBusinessModal"
              class="bg-white text-gray-900 rounded-lg px-4 py-3 flex items-center justify-between min-w-[500px] hover:bg-gray-50 transition-colors"
            >
              <div class="flex items-center space-x-2">
                <svg class="w-5 h-5 text-green-600" fill="currentColor" viewBox="0 0 384 512">
                  <path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/>
                </svg>
                <span class="font-medium">{{ selectedBusiness }}</span>
              </div>
              <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 320 512">
                <path d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z"/>
              </svg>
            </button>
          </div>
          
        </div>

      
      </div>
        <div class="flex flex-col justify-end w-[200px] ">
          <button 
            @click="handleAddBulkPosts"
            class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg flex items-center space-x-2 transition-colors"
          >
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 448 512">
              <path d="M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 144L48 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l144 0 0 144c0 17.7 14.3 32 32 32s32-14.3 32-32l0-144 144 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-144 0 0-144z"/>
            </svg>
            <span class="text-nowrap">Add Bulk Posts</span>
          </button>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="bg-gray-100 min-h-screen px-8 py-6">
      <div class="bg-white rounded-lg shadow-sm">
        <!-- Controls Section -->
        <div class="px-6 py-4 border-b border-gray-200">
          <div class="flex items-center justify-between">
            <!-- Left Side Controlss -->
            <div class="flex items-center space-x-6">
              <BusinessDropdown
                v-model="selectedBusinessData"
                :businesses="googleBusinesses"
                class="w-[60%] text-black"
              />
              

              <!-- Search Bar -->
              <div class="relative">
                <div class="absolute inset-y-0 top-[-13px] left-0 flex items-center pl-3 pointer-events-none">
                  <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 512 512">
                    <path d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z"/>
                  </svg>
                </div>
                <input 
                  v-model="searchTerm"
                  type="text" 
                  placeholder="Post Content" 
                  class="w-80 pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                />
                 <!-- Search Helper Text -->
              <div class="text-xs ml-3 text-gray-500 italic">
                Search term must be at least 3 characters long.
              </div>
              </div>
            </div>

            <!-- Right Side Controls -->
            <div class="flex items-center space-x-4">
              <!-- Automated Posting Toggle -->
              <div class="flex items-center space-x-3">
                <span class="text-sm font-medium text-gray-700">Automated Posting:</span>
                <label class="relative inline-flex items-center cursor-pointer">
                  <input 
                    type="checkbox" 
                    v-model="automatedPosting"
                    class="sr-only peer"
                  />
                  <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                  <span class="ml-2 text-sm font-medium text-gray-700">{{ automatedPosting ? 'On' : 'Off' }}</span>
                </label>
                <span class="bg-gray-200 text-gray-600 text-xs px-2 py-1 rounded-full">Beta</span>
              </div>

              <!-- Settings Icon -->
              <button class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 512 512">
                  <path d="M495.9 166.6c3.2 8.7 .5 18.4-6.4 24.6l-43.3 39.4c1.1 8.3 1.7 16.8 1.7 25.4s-.6 17.1-1.7 25.4l43.3 39.4c6.9 6.2 9.6 15.9 6.4 24.6c-4.4 11.9-9.7 23.3-15.8 34.3l-4.7 8.1c-6.6 11-14 21.4-22.1 31.2c-5.9 7.2-15.7 9.6-24.5 6.8l-55.7-17.7c-13.4 10.3-28.2 18.9-44 25.4l-12.5 57.1c-2 9.1-9 16.3-18.2 17.8c-13.8 2.3-28 3.5-42.5 3.5s-28.7-1.2-42.5-3.5c-9.2-1.5-16.2-8.7-18.2-17.8l-12.5-57.1c-15.8-6.5-30.6-15.1-44-25.4L83.1 425.9c-8.8 2.8-18.6 .3-24.5-6.8c-8.1-9.8-15.5-20.2-22.1-31.2l-4.7-8.1c-6.1-11-11.4-22.4-15.8-34.3c-3.2-8.7-.5-18.4 6.4-24.6l43.3-39.4C64.6 273.1 64 264.6 64 256s.6-17.1 1.7-25.4L22.4 191.2c-6.9-6.2-9.6-15.9-6.4-24.6c4.4-11.9 9.7-23.3 15.8-34.3l4.7-8.1c6.6-11 14-21.4 22.1-31.2c5.9-7.2 15.7-9.6 24.5-6.8l55.7 17.7c13.4-10.3 28.2-18.9 44-25.4l12.5-57.1c2-9.1 9-16.3 18.2-17.8C227.3 1.2 241.5 0 256 0s28.7 1.2 42.5 3.5c9.2 1.5 16.2 8.7 18.2 17.8l12.5 57.1c15.8 6.5 30.6 15.1 44 25.4l55.7-17.7c8.8-2.8 18.6-.3 24.5 6.8c8.1 9.8 15.5 20.2 22.1 31.2l4.7 8.1c6.1 11 11.4 22.4 15.8 34.3zM256 336a80 80 0 1 0 0-160 80 80 0 1 0 0 160z"/>
                </svg>
              </button>

              <!-- Refresh Button -->
              <button 
                @click="handleRefresh"
                class="flex items-center space-x-2 text-blue-600 hover:text-blue-800 transition-colors"
              >
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 512 512">
                  <path d="M105.1 202.6c7.7-21.8 20.2-42.3 37.8-59.8c62.5-62.5 163.8-62.5 226.3 0L386.3 160H336c-17.7 0-32 14.3-32 32s14.3 32 32 32H463.5c0 0 0 0 0 0h.4c17.7 0 32-14.3 32-32V64c0-17.7-14.3-32-32-32s-32 14.3-32 32v51.2L414.4 97.6c-87.5-87.5-229.3-87.5-316.8 0C73.2 122 55.6 150.7 44.8 181.4c-5.9 16.7 2.9 34.9 19.5 40.8s34.9-2.9 40.8-19.5zM39 289.3c-5 1.5-9.8 4.2-13.7 8.2c-4 4-6.7 8.8-8.1 14c-.3 1.2-.6 2.5-.8 3.8c-.3 1.7-.4 3.4-.4 5.1V448c0 17.7 14.3 32 32 32s32-14.3 32-32V396.9l17.6 17.5 0 0c87.5 87.4 229.3 87.4 316.7 0c24.4-24.4 42.1-53.1 52.9-83.7c5.9-16.7-2.9-34.9-19.5-40.8s-34.9 2.9-40.8 19.5c-7.7 21.8-20.2 42.3-37.8 59.8c-62.5 62.5-163.8 62.5-226.3 0l-.1-.1L125.6 352H176c17.7 0 32-14.3 32-32s-14.3-32-32-32H48.4c-1.6 0-3.2 .1-4.8 .3s-3.1 .5-4.6 1z"/>
                </svg>
                <span>Refresh</span>
              </button>
            </div>
          </div>
        </div>

        <!-- Projects Table -->
        <div class="overflow-x-auto">
        <table class="w-full border-collapse min-w-[900px]">
          <thead class="bg-gray-50 border-b border-gray-200 text-black text-sm">
            <tr>
              <th class="th-base">BUSINESS</th>
              <th class="th-base">IMAGE</th>
              <th class="th-base">POST CONTENT</th>
              <th class="th-base">TYPE</th>
              <th class="th-base">DATE</th>
              <th class="th-base">STATUS</th>
              <th class="th-base"></th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="posts.length === 0">
              <td colspan="7" class="text-center py-10 text-gray-400">
                <div class="mb-4 flex justify-center">
                  <svg class="w-20 h-20 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                  </svg>
                </div>
                <p class="text-lg font-medium text-gray-500">No data</p>
              </td>
            </tr>
            <tr v-else v-for="(post, idx) in posts" :key="idx" class="tr-base text-black">
              <td class="td-base">{{ post.business }}</td>
              <td class="td-base">
                <img v-if="post.image" :src="post.image" class="w-16 h-16 object-cover rounded" />
              </td>
              <td class="td-base">{{ post.content }}</td>
              <td class="td-base">{{ post.type }}</td>
              <td class="td-base">{{ post.date }}</td>
              <td class="td-base">{{ post.status }}</td>
              <td class="td-base">
                <button class="hover:bg-blue-100 rounded-full p-2" title="Edit Post" @click="openEditPost(idx)">
                  <font-awesome-icon :icon="['fas', 'pencil-alt']" class="text-blue-500 text-lg" />
                </button>
                <button class="hover:bg-red-100 rounded-full p-2 mr-2" title="Delete Post" @click="deletePost(idx)">
                  <font-awesome-icon :icon="['fas', 'trash']" class="text-red-500 text-lg" />
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      </div>
    </div>

    <!-- Business Selection Modal -->
    <BusinessSelectionModal
      :isVisible="showModal"
      :businesses="googleBusinesses"
      searchPlaceholder="Search businesses..."
      rightColumnTitle="KNOWLEDGE GRAPH"
      saveButtonText="Save"
      connectButtonText="Connect Google Business Profile"
      @close="closeModal"
      @save="handleSaveBusinesses"
      @connect="handleConnectBusiness"
    >
      <!-- Custom content for right column if needed -->
      <template #rightColumn="{ business }">
        <div class="text-gray-400 text-sm">
          <!-- Knowledge graph data would go here -->
        </div>
      </template>
    </BusinessSelectionModal>

    <AddBulkPostModal
      v-model="showAddBulkPostModal"
      :editPost="editPostData"
      :editIndex="editPostIndex"
      @close="closeAddBulkPostModal"
      @add-post="addPostToTable"
      @update-post="updatePostInTable"
    />
  </div>
</template>

<script>
import { ref, computed } from 'vue'
import BusinessSelectionModal from './BusinessSelectionModal.vue'
import AddBulkPostModal from '@/components/common/AddBulkPostModal.vue'
import BusinessDropdown from '@/components/common/BusinessDropdown.vue'

export default {
  name: 'GBPPostAutomation',
  components: {
    BusinessSelectionModal,
    AddBulkPostModal,
    BusinessDropdown
  },
  setup() {
    const selectedBusiness = ref('Select GBP Business')
    const selectedBusinessData = ref({ name: 'MY AIO', address: '633 W 5th St - Floor 26, Los Angeles, United States' })  
    const searchTerm = ref('')
    const automatedPosting = ref(false)
    const currentPage = ref(1)
    const itemsPerPage = ref(10)
    const showModal = ref(false)
    const showAddBulkPostModal = ref(false)
    
    const googleBusinesses = ref([
      {
        id: 1,
        name: 'MY AIO',
        address: '633 W 5th St - Floor 26, Los Angeles, United States',
        mapsUrl: 'https://maps.google.com/maps?cid=16217317781275241679',
        description: 'Leading technology solutions provider with cutting-edge AI services.',
        category: 'Technology Service',
        services: 'AI Development, Web Solutions, Mobile Apps',
        phone: '+1 (555) 123-4567',
        selected: false
      },
      {
        id: 2,
        name: 'Opulent Expedited Cleaning',
        address: '280 SW Clark St - Apt C101 - Issaquah, United States',
        mapsUrl: null,
        description: 'Premium cleaning services for residential and commercial properties.',
        category: 'Cleaning Service',
        services: 'Residential Cleaning, Commercial Cleaning, Deep Cleaning',
        phone: '+1 (555) 234-5678',
        selected: false
      },
      {
        id: 3,
        name: 'Top Notch Movers and delivery',
        address: '1234 Main St, Miami, United States',
        mapsUrl: 'https://maps.google.com/maps?cid=123456789',
        description: 'We are the Leading and Most Reliable Moving Company in Miami and Surrounding Cities. We provide complete one stop moving solution for everything. We are Family Owned and Operated and We treat all of our customers like Family.',
        category: 'Piano moving service',
        services: 'Local moving, Moving-related storage, Moving-related packing, Senior moving, Moving',
        phone: '+1 786 588 6288',
        selected: false
      }
    ])
    
    const posts = ref([]) // Empty array to show "No data" state
    
    const totalPages = computed(() => {
      return Math.ceil(posts.value.length / itemsPerPage.value) || 1
    })
    
    const showBusinessModal = () => {
      showModal.value = true
    }
    
    const closeModal = () => {
      showModal.value = false
    }
    
    const handleSaveBusinesses = (selectedBusinesses) => {
      console.log('Saving selected businesses:', selectedBusinesses)
      
      // Update the selected business if any businesses were selected
      if (selectedBusinesses.length > 0) {
        selectedBusiness.value = selectedBusinesses[0].name
      }
      
      // Reset selections
      googleBusinesses.value.forEach(business => business.selected = false)
      closeModal()
    }
    
    const handleConnectBusiness = () => {
      console.log('Connecting Google Business Profile...')
    }
    
    const handleAddBulkPosts = () => {
      showAddBulkPostModal.value = true
    }
    const closeAddBulkPostModal = () => {
      showAddBulkPostModal.value = false
    }

    function addPostToTable(newPosts) {
      if (Array.isArray(newPosts)) {
        posts.value.push(...newPosts)
      } else {
        posts.value.push(newPosts)
      }
    }
    
    const handleRefresh = () => {
      console.log('Refresh clicked')
    }
    
    const previousPage = () => {
      if (currentPage.value > 1) {
        currentPage.value--
      }
    }
    
    const nextPage = () => {
      if (currentPage.value < totalPages.value) {
        currentPage.value++
      }
    }

    function deletePost(idx) {
      posts.value.splice(idx, 1)
    }

    const editPostData = ref(null)
    const editPostIndex = ref(null)

    function openEditPost(idx) {
      editPostData.value = { ...posts.value[idx] }
      editPostIndex.value = idx
      showAddBulkPostModal.value = true
    }

    function updatePostInTable({ post, index }) {
      if (index !== null && posts.value[index]) {
        posts.value[index] = { ...post }
      }
      editPostData.value = null
      editPostIndex.value = null
      showAddBulkPostModal.value = false
    }
    
    return {
      selectedBusiness,
      selectedBusinessData,
      searchTerm,
      automatedPosting,
      currentPage,
      itemsPerPage,
      showModal,
      showAddBulkPostModal,
      googleBusinesses,
      posts,
      totalPages,
      showBusinessModal,
      closeModal,
      handleSaveBusinesses,
      handleConnectBusiness,
      handleAddBulkPosts,
      closeAddBulkPostModal,
      handleRefresh,
      previousPage,
      nextPage,
      addPostToTable,
      deletePost,
      openEditPost,
      editPostData,
      editPostIndex,
      updatePostInTable
    }
  }
}
</script>

<style scoped>
/* Custom styles for the toggle switch */
.peer:checked + div {
  background-color: #3b82f6;
}

.peer:checked + div:after {
  transform: translateX(100%);
  border-color: white;
}

/* Dropdown animation */
.dropdown-enter-active,
.dropdown-leave-active {
  transition: all 0.2s ease;
}

.dropdown-enter-from,
.dropdown-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}
.header-text {
  font-weight: 600;
  font-size: 0.75rem;
  color: #4b5563;
  letter-spacing: 0.05em;
}

.th-base {
  padding: 0.25rem 0.75rem;
  text-align: left;
}

.th-sticky {
  position: sticky;
  left: 0;
  background-color: #f9fafb;
  z-index: 10;
  text-align: left;
  border-right: 1px solid #e5e7eb;
  padding: 0.25rem 0.75rem;
  border-color: #e5e7eb;
}


.tr-base {
  border-bottom: 1px solid #e5e7eb;
}

.tr-base:hover {
  background-color: #f9fafb;
}


.td-base {
  padding: 0.75rem;
  text-align: left;
}

.td-sticky {
  position: sticky;
  left: 0;
  background-color: white;
  z-index: 10;
  padding: 0.75rem;
  text-align: left;
  border-right: 1px solid #e5e7eb;
}

.td-sticky:hover {
  background-color: #f9fafb;
}
</style>