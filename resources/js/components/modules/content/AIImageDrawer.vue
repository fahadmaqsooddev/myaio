<template>
  <Transition name="fade">
    <div v-if="isOpen" class="fixed inset-0 bg-black bg-opacity-50 z-40" @click.self="$emit('close')"></div>
  </Transition>
  <Transition name="slide">
    <div v-if="isOpen" class="fixed right-0 top-0 h-full w-full max-w-3xl bg-white shadow-xl z-50 overflow-y-auto flex flex-col">
      <!-- Header -->
      <div class="flex items-center justify-between p-6 border-b border-gray-200">
        <h2 class="text-xl font-semibold text-gray-900">Add Image</h2>
        <button @click="$emit('close')" class="text-gray-400 hover:text-gray-600">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
      <!-- Tabs -->
      <div class="flex border-b border-gray-200 px-6 bg-gray-50">
        <button :class="['py-3 px-6 text-sm font-medium', activeTab === 'ai' ? 'text-blue-600 border-b-2 border-blue-600 bg-white' : 'text-gray-600']" @click="activeTab = 'ai'">AI Create Images</button>
        <button :class="['py-3 px-6 text-sm font-medium ml-4', activeTab === 'stock' ? 'text-blue-600 border-b-2 border-blue-600 bg-white' : 'text-gray-600']" @click="activeTab = 'stock'">Free Stock</button>
      </div>
      <!-- Tab Content -->
      <div class="flex-1 overflow-y-auto">
        <div v-if="activeTab === 'ai'" class="p-8">
          <!-- Quota & Progress -->
          <div class="flex items-center mb-6">
            <span class="text-sm text-gray-700 mr-2">AI Quota:</span>
            <span class="font-semibold text-gray-900">{{ aiQuota.used }}</span>
            <span class="text-gray-500">/{{ aiQuota.total }}</span>
            <div class="w-40 h-2 bg-gray-200 rounded-full ml-4">
              <div class="bg-green-500 h-2 rounded-full" :style="{ width: `${(aiQuota.used/aiQuota.total)*100}%` }"></div>
            </div>
          </div>
          <!-- Prompt & Aspect Ratio -->
          <div class="flex items-end gap-4 mb-6">
            <div class="flex-1">
              <label class="block text-sm text-gray-700 mb-1">Prompt</label>
              <input v-model="aiPrompt" type="text" placeholder='e.g. "dog walking in a nice park"' class="w-full border border-gray-300 rounded px-3 py-2 text-sm" />
            </div>
            <div>
              <label class="block text-sm text-gray-700 mb-1">Aspect ratio</label>
              <select v-model="aiAspect" class="border border-gray-300 rounded  py-2 text-sm">
                <option value="16:9">Wide (16:9)</option>
                <option value="1:1">Square (1:1)</option>
                <option value="4:5">Portrait (4:5)</option>
              </select>
            </div>
            <button @click="generateAIImage" class="bg-purple-600 hover:bg-purple-700 text-white px-5 py-2 rounded-lg text-sm flex items-center">
              Generate image
              <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
              </svg>
            </button>
          </div>
          <!-- History -->
          <div class="mt-8">
            <div class="text-base font-medium mb-4">History</div>
            <div class="grid grid-cols-3 gap-6">
              <div v-for="img in aiHistory" :key="img.id" class="bg-gray-100 rounded-lg overflow-hidden relative group flex flex-col">
                <img :src="img.url" :alt="img.alt" class="object-cover w-full h-38 cursor-pointer" @click="openImageModal(img.url)" />
                <div class="p-2 flex-1 flex flex-col justify-between">
                  <div class="text-xs text-gray-700 mb-2">{{ img.alt }}</div>
                  <div class="flex gap-2">
                    <button @click="addToArticle(img.url)" class="bg-blue-50 text-blue-600 px-2 py-1 rounded text-xs flex-1">+ To Article</button>
                    <button @click="copyUrl(img.url)" class="bg-gray-200 text-gray-700 px-2 py-1 rounded text-xs flex-1">Get URL</button>
                    <button @click="openImageModal(img.url)" class="bg-gray-200 text-gray-700 px-2 py-1 rounded text-xs flex-1">View</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div v-else class="p-8">
          <!-- Free Stock Tab -->
          <div class="mb-4 flex items-center gap-4">
            <input v-model="stockSearch" type="text" placeholder='Try "dog" or "apple"' class="flex-1 border border-gray-300 rounded px-3 py-2 text-sm" />
            <div class="flex items-center gap-2">
              <label class="text-xs text-gray-700">Content type:</label>
              <label class="flex items-center text-xs mr-2">
                <input type="radio" value="toArticle" v-model="stockType" class="mr-1" />To Article
              </label>
              <label class="flex items-center text-xs">
                <input type="radio" value="asHero" v-model="stockType" class="mr-1" />As Hero
              </label>
            </div>
          </div>
          <div class="grid grid-cols-6 gap-4">
            <div v-for="img in filteredStockImages" :key="img.id" class="bg-gray-100 rounded-lg overflow-hidden cursor-pointer group flex flex-col">
              <img :src="img.url" :alt="img.alt" class="object-cover w-full h-24 cursor-pointer" @click="openImageModal(img.url)" />
              <div class="p-2 flex-1 flex flex-col justify-between">
                <div class="text-xs text-gray-700 mb-2 truncate">{{ img.alt }}</div>
                <button @click="addToArticle(img.url)" class="bg-blue-50 text-blue-600 px-2 py-1 rounded text-xs">+ To Article</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </Transition>

  <!-- Image Modal/Lightbox -->
  <Transition name="fade">
    <div v-if="showImageModal" class="fixed inset-0 z-[999] flex items-center justify-center bg-black bg-opacity-80" @click.self="closeImageModal">
      <div class="relative max-w-3xl w-full flex flex-col items-center">
        <button @click="closeImageModal" class="absolute top-2 right-2 text-white bg-black bg-opacity-50 rounded-full p-2 hover:bg-opacity-80">
          <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
        <img :src="modalImageUrl" class="max-h-[80vh] w-auto rounded shadow-lg" />
      </div>
    </div>
  </Transition>
</template>

<script setup>
import { ref, computed, watch, onMounted, onBeforeUnmount } from 'vue'

const props = defineProps({
  isOpen: Boolean
})
const emit = defineEmits(['close'])

const activeTab = ref('ai')

// AI tab state
const aiPrompt = ref('')
const aiAspect = ref('16:9')
const aiQuota = ref({ used: 3, total: 100000 })
const aiHistory = ref([
  { id: 1, url: 'https://storage.googleapis.com/content-assistant-images-temp/-b91aeff4-8301-446b-a029-f6c18ea53c2f.webp', alt: 'Cat' },
  { id: 2, url: 'https://storage.googleapis.com/content-assistant-images-temp/-b6ef9a4c-2db9-4bc6-b516-593b7f5a9d05.webp', alt: 'Cats' },
  { id: 3, url: 'https://storage.googleapis.com/content-assistant-images-temp/-22a8009d-8f44-4fa5-b3d3-0df32f9ed518.webp', alt: 'yellow cats' },
])

function generateAIImage() {
  if (!aiPrompt.value) return
  aiHistory.value.unshift({
    id: Date.now(),
    url: 'https://storage.googleapis.com/content-assistant-images-temp/-b91aeff4-8301-446b-a029-f6c18ea53c2f.webp',
    alt: aiPrompt.value
  })
  aiQuota.value.used++
  aiPrompt.value = ''
}
function addToArticle(url) {
  // emit or handle add to article
  alert('Add to article: ' + url)
}
function copyUrl(url) {
  navigator.clipboard.writeText(url)
  alert('Copied!')
}

// Image Modal/Lightbox
const showImageModal = ref(false)
const modalImageUrl = ref('')
function openImageModal(url) {
  modalImageUrl.value = url
  showImageModal.value = true
}
function closeImageModal() {
  showImageModal.value = false
  modalImageUrl.value = ''
}

function handleKeydown(e) {
  if (showImageModal.value && e.key === 'Escape') closeImageModal()
}
onMounted(() => {
  window.addEventListener('keydown', handleKeydown)
})
onBeforeUnmount(() => {
  window.removeEventListener('keydown', handleKeydown)
})

// Stock tab state
const stockSearch = ref('')
const stockType = ref('toArticle')
const stockImages = ref([
  { id: 1, url: 'https://images.unsplash.com/photo-1682686581660-3693f0c588d2?auto=format&fit=crop&w=400&q=80', alt: 'Scuba diver' },
  { id: 2, url: 'https://images.unsplash.com/photo-1753186580442-5e135dcc87a7?auto=format&fit=crop&w=400&q=80', alt: 'Staircase sunlight' },
  { id: 3, url: 'https://images.unsplash.com/photo-1753334479971-573a6e1e0bad?auto=format&fit=crop&w=400&q=80', alt: 'Bold stylish outfit' },
  { id: 4, url: 'https://images.unsplash.com/photo-1753357182820-429877daa215?auto=format&fit=crop&w=400&q=80', alt: 'Spiky cholla cactus' },
  { id: 5, url: 'https://images.unsplash.com/photo-1753347135364-fdb2a8700bc1?auto=format&fit=crop&w=400&q=80', alt: 'Scenic landscape' },
  { id: 6, url: 'https://images.unsplash.com/photo-1753298999092-0df8a80bfe34?auto=format&fit=crop&w=400&q=80', alt: 'Milky way above trees' },
  { id: 7, url: 'https://images.unsplash.com/photo-1753295687822-b7785d55c24e?auto=format&fit=crop&w=400&q=80', alt: 'Boat with scenic view' },
  { id: 8, url: 'https://images.unsplash.com/photo-1753362369028-4326ba8d5b4d?auto=format&fit=crop&w=400&q=80', alt: 'Mountain view after hiking' },
  { id: 9, url: 'https://images.unsplash.com/photo-1753362975708-c2932c383b7f?auto=format&fit=crop&w=400&q=80', alt: 'Blue chairs stacked' },
  { id: 10, url: 'https://images.unsplash.com/photo-1753424005736-c0d06fb710dc?auto=format&fit=crop&w=400&q=80', alt: 'Child walking on pavement' },
  { id: 11, url: 'https://images.unsplash.com/photo-1682686581427-7c80ab60e3f3?auto=format&fit=crop&w=400&q=80', alt: 'Flowers and reflections' },
  { id: 12, url: 'https://images.unsplash.com/photo-1753379275451-604529ccc444?auto=format&fit=crop&w=400&q=80', alt: 'Desert landscape' },
])
const filteredStockImages = computed(() => {
  if (!stockSearch.value) return stockImages.value
  return stockImages.value.filter(img => img.alt.toLowerCase().includes(stockSearch.value.toLowerCase()))
})
</script>

<style scoped>
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.3s ease;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0;
}
.slide-enter-active, .slide-leave-active {
  transition: transform 0.3s ease;
}
.slide-enter-from, .slide-leave-to {
  transform: translateX(100%);
}
</style> 