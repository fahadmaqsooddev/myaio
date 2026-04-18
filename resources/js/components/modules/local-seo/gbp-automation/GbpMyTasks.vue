<template>
  <div class="min-h-screen text-white">
    <!-- Header Section -->
    <div class="px-12 py-8 min-h-[400px]">
      <h1 class="text-3xl font-bold mb-2">My GBP Tasks</h1>
      <p class="text-gray-300 mb-8">
        Review and complete pending tasks to keep your profile optimized and up-to-date.
      </p>

      <!-- Business Selector -->
      <div class="mb-4">
        <label class="block text-sm font-medium mb-2">Business</label>
        <div @click="showModal = true"
          class="bg-white text-gray-900 rounded-lg p-3 flex items-center justify-between cursor-pointer hover:bg-gray-50 transition-colors max-w-md">
          <div class="flex items-center space-x-3">
            <div class="text-green-600">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 384 512">
                <path
                  d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z" />
              </svg>
            </div>
            <div>
              <div class="font-medium">MY AIO</div>
              <div class="text-sm text-gray-500">633 W 5th St - Floor 26, Los Angeles, United States</div>
            </div>
          </div>
          <div class="text-gray-400">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 320 512">
              <path
                d="M137.4 374.6c12.5 12.5 32.8 12.5 45.3 0l128-128c9.2-9.2 11.9-22.9 6.9-34.9s-16.6-19.8-29.6-19.8L32 192c-12.9 0-24.6 7.8-29.6 19.8s-2.2 25.7 6.9 34.9l128 128z" />
            </svg>
          </div>
        </div>
      </div>
    </div>

    <!-- Tasks Table -->
    <div class="bg-gray-200 py-6">
      <div class="mx-12 bg-gray-50 rounded-lg mt-[-150px]">
        <!-- Controls Section -->
        <div class="px-6 py-3">
          <div class="flex items-center justify-between">
            <!-- Business Dropdown -->
            <BusinessDropdown
                v-model="selectedBusinessData"
                :businesses="googleBusinesses"
                class="w-[30%] text-black"
              />

            <!-- Action Buttons -->
            <div class="flex items-center space-x-4">
              <!-- Hide/Show Toggle -->
              <button @click="toggleVisibility" class="text-gray-600 hover:text-gray-400">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 640 512">
                  <path
                    d="M38.8 5.1C28.4-3.1 13.3-1.2 5.1 9.2S-1.2 34.7 9.2 42.9l592 464c10.4 8.2 25.5 6.3 33.7-4.1s6.3-25.5-4.1-33.7L525.6 386.7c39.6-40.6 66.4-86.1 79.9-118.4c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C465.5 68.8 400.8 32 320 32c-68.2 0-125 26.3-169.3 60.8L38.8 5.1zm151 118.3C226 97.7 269.5 80 320 80c65.2 0 118.8 29.6 159.9 67.7C518.4 183.5 545 226 558.6 256c-12.6 28-36.6 66.8-70.9 100.9l-53.8-42.2c9.1-17.6 14.2-37.5 14.2-58.7c0-70.7-57.3-128-128-128c-32.2 0-61.7 11.9-84.2 31.5l-46.1-36.1zM394.9 284.2l-81.5-63.9c4.2-8.5 6.6-18.2 6.6-28.3c0-5.5-.7-10.9-2-16c.7 0 1.3 0 2 0c44.2 0 80 35.8 80 80c0 9.9-1.8 19.4-5.1 28.2zm9.4 130.3C378.8 425.4 350.7 432 320 432c-65.2 0-118.8-29.6-159.9-67.7C121.6 328.5 95 286 81.4 256c8.3-18.4 21.5-41.5 39.4-64.8L83.1 161.5C60.3 191.2 44 220.8 34.5 243.7c-3.3 7.9-3.3 16.7 0 24.6c14.9 35.7 46.2 87.7 93 131.1C174.5 443.2 239.2 480 320 480c47.8 0 89.9-12.9 126.2-32.5l-41.9-33zM192 256c0 70.7 57.3 128 128 128c13.3 0 26.1-2 38.2-5.8L302 334c-23.5-5.4-43.1-21.2-53.7-42.3l-56.1-44.2c-.2 2.8-.3 5.6-.3 8.5z" />
                </svg>
              </button>

              <!-- Deploy Button -->
              <button @click="deployChanges" :disabled="isDeploying"
                class="flex items-center space-x-2 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 512 512">
                  <path
                    d="M305.8 2.1C314.4 5.9 320 14.5 320 24l0 48 16 0c66.3 0 120 53.7 120 120l0 163.7c32.5 10.2 56 40.5 56 76.3c0 44.2-35.8 80-80 80s-80-35.8-80-80c0-35.8 23.5-66.1 56-76.3L408 192c0-39.8-32.2-72-72-72l-16 0 0 48c0 9.5-5.6 18.1-14.2 21.9s-18.8 2.3-25.8-4.1l-80-72c-5.1-4.6-7.9-11-7.9-17.8s2.9-13.3 7.9-17.8l80-72c7-6.3 17.2-7.9 25.8-4.1zM112 80A32 32 0 1 0 48 80a32 32 0 1 0 64 0zm-8 76.3l0 199.3c32.5 10.2 56 40.5 56 76.3c0 44.2-35.8 80-80 80s-80-35.8-80-80c0-35.8 23.5-66.1 56-76.3l0-199.3C23.5 146.1 0 115.8 0 80C0 35.8 35.8 0 80 0s80 35.8 80 80c0 35.8-23.5 66.1-56 76.3zM112 432a32 32 0 1 0 -64 0 32 32 0 1 0 64 0zm320 32a32 32 0 1 0 0-64 32 32 0 1 0 0 64z" />
                </svg>
                <span>Deploy all changes</span>
              </button>

              <!-- Refresh Button -->
              <button @click="refreshTasks" class="flex items-center space-x-1 text-blue-500 hover:text-blue-300">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 512 512">
                  <path
                    d="M94 187.1C120.8 124.1 183.3 80 256 80c39.7 0 77.8 15.8 105.9 43.9L414.1 176 360 176c-13.3 0-24 10.7-24 24s10.7 24 24 24l112 0c13.3 0 24-10.7 24-24l0-112c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 54.1L395.9 89.9C358.8 52.8 308.5 32 256 32C163.4 32 83.9 88.2 49.8 168.3c-5.2 12.2 .5 26.3 12.7 31.5s26.3-.5 31.5-12.7zm368 157c5.2-12.2-.4-26.3-12.6-31.5s-26.3 .4-31.5 12.6C391 388.1 328.6 432 256 432c-39.7 0-77.8-15.8-105.9-43.9L97.9 336l54.1 0c13.3 0 24-10.7 24-24s-10.7-24-24-24L40 288c-13.3 0-24 10.7-24 24l0 112c0 13.3 10.7 24 24 24s24-10.7 24-24l0-54.1 52.1 52.1C153.2 459.2 203.5 480 256 480c92.5 0 171.8-56 206-135.9z" />
                </svg>
                <span>Refresh</span>
              </button>
            </div>
          </div>
        </div>

        <!-- Table Header -->
        <div class="grid grid-cols-12 gap-4 px-6 py-3 text-sm font-medium text-gray-300">
          <div class="col-span-3 text-black font-semibold">BUSINESS</div>
          <div class="col-span-5 text-black font-semibold">TASK</div>
          <div class="col-span-3 text-center text-black font-semibold">ACTION</div>
        </div>

        <!-- Tasks List -->
        <div class="rounded-b-lg">
          <div v-for="task in tasks" :key="task.id"
            class="grid grid-cols-12 gap-4 px-6 py-3 last:border-b-0 transition-colors hover:bg-blue-100 cursor-pointer">
            <!-- Business Info -->
            <div class="col-span-3">
              <div class="font-medium text-gray-600 text-semibold">{{ task.business }}</div>
              <div class="text-xs text-gray-500 mt-1">{{ task.address }}</div>
            </div>

            <!-- Task Info -->
            <div class="col-span-6 flex items-center space-x-3">
              <!-- Task Icon -->
              <div
                class="w-8 h-8 bg-white border border-gray-300 rounded-lg flex items-center justify-center shadow-sm">
                <svg v-if="task.icon === 'ImageIcon'" class="w-4 h-4 text-gray-600" fill="currentColor"
                  viewBox="0 0 576 512">
                  <path
                    d="M0 128C0 92.7 28.7 64 64 64l448 0c35.3 0 64 28.7 64 64l0 256c0 35.3-28.7 64-64 64L64 448c-35.3 0-64-28.7-64-64L0 128zm128 64a32 32 0 1 0 64 0 32 32 0 1 0 -64 0zm2.4 178.4c4 8.3 12.4 13.6 21.6 13.6l80 0 48 0 144 0c8.9 0 17-4.9 21.2-12.7s3.7-17.3-1.2-24.6l-96-144C343.5 196 336 192 328 192s-15.5 4-20 10.7l-56 84L234.7 265c-4.6-5.7-11.4-9-18.7-9s-14.2 3.3-18.7 9l-64 80c-5.8 7.2-6.9 17.1-2.9 25.4z" />
                </svg>
                <!-- Other icons... -->
              </div>
              <div class="text-gray-700">{{ task.description }}</div>
            </div>

            <!-- Actions -->
            <div class="col-span-3 flex items-center justify-between">
              <button @click="handleTaskAction(task)" :disabled="task.isProcessing"
                class="bg-blue-200 hover:bg-blue-400 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center space-x-1">
                <span class="text-gray-700">{{ task.actionText }}</span>
              </button>

              <button @click="toggleTaskVisibility(task)" class="text-gray-400 hover:text-gray-300 ml-4">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 640 512">
                  <path
                    d="M38.8 5.1C28.4-3.1 13.3-1.2 5.1 9.2S-1.2 34.7 9.2 42.9l592 464c10.4 8.2 25.5 6.3 33.7-4.1s6.3-25.5-4.1-33.7L525.6 386.7c39.6-40.6 66.4-86.1 79.9-118.4c3.3-7.9 3.3-16.7 0-24.6c-14.9-35.7-46.2-87.7-93-131.1C465.5 68.8 400.8 32 320 32c-68.2 0-125 26.3-169.3 60.8L38.8 5.1zm151 118.3C226 97.7 269.5 80 320 80c65.2 0 118.8 29.6 159.9 67.7C518.4 183.5 545 226 558.6 256c-12.6 28-36.6 66.8-70.9 100.9l-53.8-42.2c9.1-17.6 14.2-37.5 14.2-58.7c0-70.7-57.3-128-128-128c-32.2 0-61.7 11.9-84.2 31.5l-46.1-36.1zM394.9 284.2l-81.5-63.9c4.2-8.5 6.6-18.2 6.6-28.3c0-5.5-.7-10.9-2-16c.7 0 1.3 0 2 0c44.2 0 80 35.8 80 80c0 9.9-1.8 19.4-5.1 28.2zm9.4 130.3C378.8 425.4 350.7 432 320 432c-65.2 0-118.8-29.6-159.9-67.7C121.6 328.5 95 286 81.4 256c8.3-18.4 21.5-41.5 39.4-64.8L83.1 161.5C60.3 191.2 44 220.8 34.5 243.7c-3.3 7.9-3.3 16.7 0 24.6c14.9 35.7 46.2 87.7 93 131.1C174.5 443.2 239.2 480 320 480c47.8 0 89.9-12.9 126.2-32.5l-41.9-33zM192 256c0 70.7 57.3 128 128 128c13.3 0 26.1-2 38.2-5.8L302 334c-23.5-5.4-43.1-21.2-53.7-42.3l-56.1-44.2c-.2 2.8-.3 5.6-.3 8.5z" />
                </svg>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Business Selection Modal -->
    <BusinessSelectionModal :isVisible="showModal" :businesses="googleBusinesses"
      searchPlaceholder="Search businesses..." rightColumnTitle="KNOWLEDGE GRAPH" saveButtonText="Save"
      connectButtonText="Connect Google Business Profile" @close="closeModal" @save="handleSaveBusinesses"
      @connect="handleConnectBusiness">
      <!-- Custom content for right column if needed -->
      <template #rightColumn="{ business }">
        <!-- You can add custom content here for each business row -->
        <div class="text-gray-400 text-sm">
          <!-- Knowledge graph data would go here -->
        </div>
      </template>
    </BusinessSelectionModal>
  </div>
</template>

<script>
import { ref, reactive, onMounted } from 'vue'
import BusinessSelectionModal from './BusinessSelectionModal.vue'
import BusinessDropdown from '@/components/common/BusinessDropdown.vue'

export default {
  name: 'GBPTasksDashboard',
  components: {
    BusinessSelectionModal,
    BusinessDropdown
  },
  setup() {
    const isDeploying = ref(false)
    const showModal = ref(false)
    const selectedBusinessData = ref({ name: 'MY AIO', address: '633 W 5th St - Floor 26, Los Angeles, United States' })
    
    const googleBusinesses = reactive([
      {
        id: 1,
        name: 'MY AIO',
        address: '633 W 5th St - Floor 26, Los Angeles, United States',
        mapsUrl: 'https://maps.google.com/maps?cid=16217317781275241679',
        selected: false
      },
      {
        id: 2,
        name: 'Opulent Expedited Cleaning',
        address: '280 SW Clark St - Apt C101 - Issaquah, United States',
        mapsUrl: null,
        selected: false
      }
    ])

    async function fetchGoogleBusinesses() {
      try {
        const { data } = await axios.get('/api/local-seo/automation/my-tasks-businesses')
        googleBusinesses.value = data.data
      } catch (err) {
        console.error('Failed to load businesses:', err)
      }
    }

    const handleTaskAction = (task) => {
      task.isProcessing = true
      setTimeout(() => {
        task.isProcessing = false
        console.log(`Action completed for task: ${task.description}`)
      }, 2000)
    }

    const toggleTaskVisibility = (task) => {
      task.isVisible = !task.isVisible
    }

    const toggleVisibility = () => {
      console.log('Global visibility toggled')
    }

    const deployChanges = () => {
      if (isDeploying.value) return
      isDeploying.value = true
      setTimeout(() => {
        isDeploying.value = false
      }, 3000)
    }

    const refreshTasks = () => {
      tasks.forEach(task => {
        task.isProcessing = false
      })
    }

    const closeModal = () => {
      showModal.value = false
    }

    const handleSaveBusinesses = (selectedBusinesses) => {
      console.log('Saving selected businesses:', selectedBusinesses)
      // Reset selections
      googleBusinesses.forEach(business => business.selected = false)
      closeModal()
    }

    const handleConnectBusiness = () => {
      console.log('Connecting Google Business Profile...')
    }

    onMounted(() => {
      fetchTasks()
      fetchGoogleBusinesses()
    })


    return {
      tasks,
      googleBusinesses,
      selectedBusinessData,
      isDeploying,
      showModal,
      handleTaskAction,
      toggleTaskVisibility,
      toggleVisibility,
      deployChanges,
      refreshTasks,
      closeModal,
      handleSaveBusinesses,
      handleConnectBusiness
    }
  }
}
</script>