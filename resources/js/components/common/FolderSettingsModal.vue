<template>
  <Modal :model-value="props.modelValue" :closable="true" size="4xl" @update:modelValue="closeModal" title="Folder Settings" modalBodyClass="fs-modal-body">
    <template #default>
      <div class="flex h-full w-full" style="min-width:700px; height: 500px;">
        <!-- Vertical Tabs - Fixed Position -->
        <div class="w-56 border-r bg-gray-50 py-6 px-2 flex flex-col gap-2 flex-shrink-0 overflow-y-auto">
          <div v-for="tab in tabs" :key="tab.id"
            :class="['flex items-center gap-3 px-4 py-2 rounded-lg cursor-pointer font-medium transition-colors', activeTab === tab.id ? 'bg-purple-100 text-purple-700' : 'text-gray-700 hover:bg-gray-100']"
            @click="scrollToSection(tab.id)">
            <span class="text-lg">{{ tab.icon }}</span>
            <span class="text-sm">{{ tab.label }}</span>
          </div>
        </div>
        
        <!-- Content Sections - Only this area scrolls -->
        <div class="flex-1 relative">
          <div 
            ref="contentAreaRef"
            class="h-full overflow-y-auto px-8 py-6"
            style="scroll-behavior: smooth;"
          >
            <section 
              v-for="tab in tabs" 
              :key="tab.id" 
              :ref="el => sectionRefs[tab.id].value = el" 
              class="mb-12"
            >
              <h2 class="text-xl font-bold mb-4 flex items-center gap-2  top-0 bg-white z-10 py-2">
                <span class="text-lg">{{ tab.icon }}</span> {{ tab.label }}
              </h2>
              <div class="bg-white rounded-lg shadow p-6 border border-gray-100">
                <p class="text-gray-600 mb-4">Sample content for <b>{{ tab.label }}</b> tab. Add your form fields or settings here.</p>
                
                <div v-if="tab.id === 'general'" class="space-y-4">
                  <input class="border rounded px-3 py-2 w-full" placeholder="Domain" />
                  <input class="border rounded px-3 py-2 w-full" placeholder="Website purpose" />
                  <input class="border rounded px-3 py-2 w-full" placeholder="Niche" />
                </div>
                
                <div v-else-if="tab.id === 'writing'" class="space-y-4">
                  <select class="border rounded px-3 py-2 w-full">
                    <option>English (US)</option>
                    <option>English (UK)</option>
                  </select>
                  <select class="border rounded px-3 py-2 w-full">
                    <option>Professional</option>
                    <option>Casual</option>
                  </select>
                </div>
                
                <div v-else-if="tab.id === 'terms'" class="space-y-4">
                  <textarea class="border rounded px-3 py-2 w-full h-24" placeholder="Enter terms to exclude..."></textarea>
                  <button class="px-4 py-2 bg-red-100 text-red-700 rounded hover:bg-red-200">Add Term</button>
                </div>
                
                <div v-else-if="tab.id === 'images'" class="space-y-4">
                  <input type="file" class="border rounded px-3 py-2 w-full" accept="image/*" />
                  <input class="border rounded px-3 py-2 w-full" placeholder="Image alt text" />
                </div>
                
                <div v-else-if="tab.id === 'links'" class="space-y-4">
                  <input class="border rounded px-3 py-2 w-full" placeholder="https://example.com" />
                  <input class="border rounded px-3 py-2 w-full" placeholder="Link description" />
                </div>
                
                <div v-else-if="tab.id === 'company'" class="space-y-4">
                  <input class="border rounded px-3 py-2 w-full" placeholder="Company Name" />
                  <input class="border rounded px-3 py-2 w-full" placeholder="Industry" />
                  <textarea class="border rounded px-3 py-2 w-full h-24" placeholder="Company description..."></textarea>
                </div>
                
                <div v-else-if="tab.id === 'wordpress'" class="space-y-4">
                  <input class="border rounded px-3 py-2 w-full" placeholder="WordPress Site URL" />
                  <input class="border rounded px-3 py-2 w-full" placeholder="API Key" />
                </div>
                
                <div v-else-if="tab.id === 'shopify'" class="space-y-4">
                  <input class="border rounded px-3 py-2 w-full" placeholder="Shopify Store URL" />
                  <input class="border rounded px-3 py-2 w-full" placeholder="API Token" />
                </div>
                
                <!-- Sample content for demo -->
                <div class="mt-6 space-y-2">
                  <p class="text-sm text-gray-500">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                  <p class="text-sm text-gray-500">Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                  <p class="text-sm text-gray-500">Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</p>
                </div>
              </div>
            </section>
          </div>
        </div>
      </div>
    </template>
    
    <!-- Footer buttons -->
    <template #footer>
      <button class="px-4 py-2 rounded bg-gray-200 hover:bg-gray-300 transition-colors" @click="closeModal">
        Cancel
      </button>
      <button class="px-4 py-2 rounded bg-purple-600 text-white hover:bg-purple-700 transition-colors">
        Update settings
      </button>
    </template>
  </Modal>
</template>

<script setup>
import { ref, nextTick } from 'vue'
import Modal from './Modal.vue'

const props = defineProps({
  modelValue: Boolean,
  selectedFolderData: {
    type: Object,
    default: null
  }
})
const emit = defineEmits(['update:modelValue', 'save'])

const tabs = [
  { id: 'general', label: 'General', icon: '⚙️' },
  { id: 'writing', label: 'Writing', icon: '✍️' },
  { id: 'terms', label: 'Terms to exclude', icon: '🚫' },
  { id: 'images', label: 'Images', icon: '🖼️' },
  { id: 'links', label: 'Links to include', icon: '🔗' },
  { id: 'company', label: 'Company Info', icon: '🏢' },
  { id: 'wordpress', label: 'WordPress', icon: '📝' },
  { id: 'shopify', label: 'Shopify', icon: '🛒' },
]

const activeTab = ref('general')
const sectionRefs = tabs.reduce((acc, tab) => {
  acc[tab.id] = ref(null)
  return acc
}, {})
const contentAreaRef = ref(null)

const scrollToSection = async (tabId) => {
  activeTab.value = tabId
  await nextTick()
  
  // Content area ke andar scroll karna hai, pure modal ko nahi
  const section = sectionRefs[tabId].value
  const contentArea = contentAreaRef.value
  
  if (section && contentArea) {
    const sectionTop = section.offsetTop
    contentArea.scrollTo({
      top: sectionTop - 20, // 20px padding
      behavior: 'smooth'
    })
  }
}

const closeModal = () => {
  emit('update:modelValue', false)
}
</script>

<style scoped>

</style>