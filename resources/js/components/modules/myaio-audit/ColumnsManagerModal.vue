<script setup>
import { ref } from 'vue'
import draggable from 'vuedraggable'

const props = defineProps({
  visible: Boolean
})
const emit = defineEmits(['close'])

const groups = ref([
  {
    id: 1,
    icon: 'i',
    name: 'Fundamentals',
    selected: 7,
    total: 12,
    open: false,
    items: [
      { id: 1, name: 'HTTP Status', checked: true },
      { id: 2, name: 'Canonical', checked: false },
      { id: 3, name: 'Robots', checked: true },
      { id: 4, name: 'Charset', checked: true }
    ]
  },
  {
    id: 2,
    icon: 'G',
    name: 'GSC Insights',
    selected: 0,
    total: 6,
    open: false,
    items: [
      { id: 1, name: 'Clicks', checked: false },
      { id: 2, name: 'Impressions', checked: false }
    ]
  },
  {
    id: 3,
    icon: '≡',
    name: 'Content',
    selected: 4,
    total: 4,
    open: false,
    items: [
      { id: 1, name: 'Title', checked: true },
      { id: 2, name: 'Meta Description', checked: true },
      { id: 3, name: 'H1', checked: true },
      { id: 4, name: 'Page Explorer', checked: true }
    ]
  },
  {
    id: 4,
    icon: '#',
    name: 'Social',
    selected: 0,
    total: 10,
    open: false,
    items: [
      { id: 1, name: 'Social Media Tags', checked: false },
      { id: 2, name: 'Open Graph', checked: false }
    ]
  },
  {
    id: 5,
    icon: '🔍',
    name: 'Indexability',
    selected: 2,
    total: 7,
    open: false,
    items: [
      { id: 1, name: 'Index Status', checked: true },
      { id: 2, name: 'Crawlability', checked: true }
    ]
  },
  {
    id: 6,
    icon: '∞',
    name: 'Relations',
    selected: 3,
    total: 12,
    open: false,
    items: [
      { id: 1, name: 'Internal Links', checked: true },
      { id: 2, name: 'External Links', checked: true },
      { id: 3, name: 'Link Structure', checked: true }
    ]
  },
  {
    id: 7,
    icon: '🚨',
    name: 'Lighthouse Web Vitals',
    selected: 0,
    total: 8,
    open: false,
    items: [
      { id: 1, name: 'Performance', checked: false },
      { id: 2, name: 'Accessibility', checked: false }
    ]
  },
  {
    id: 8,
    icon: '📊',
    name: 'Google Analytics',
    selected: 0,
    total: 10,
    open: false,
    items: [
      { id: 1, name: 'Traffic Data', checked: false },
      { id: 2, name: 'User Behavior', checked: false }
    ]
  },
  {
    id: 9,
    icon: '🔄',
    name: 'Conversions',
    selected: 0,
    total: 3,
    open: false,
    items: [
      { id: 1, name: 'Conversion Tracking', checked: false },
      { id: 2, name: 'Goal Completion', checked: false }
    ]
  },
  {
    id: 10,
    icon: '</>',
    name: 'Schema.org',
    selected: 1,
    total: 2,
    open: false,
    items: [
      { id: 1, name: 'Structured Data', checked: true },
      { id: 2, name: 'Markup Validation', checked: false }
    ]
  }
])

function toggleGroup(idx) {
  groups.value[idx].open = !groups.value[idx].open
}
function selectAll(idx) {
  groups.value[idx].items.forEach(i => i.checked = true)
}
function clearAll(idx) {
  groups.value[idx].items.forEach(i => i.checked = false)
}
function closeModal() {
  emit('close')
}
</script>

<template>
  <transition name="slide-right">
    <div v-if="visible" class="fixed inset-0 flex">
      <!-- Overlay -->
      <div class="fixed inset-0 bg-opacity-40 z-99" @click="closeModal" style="width: calc(100% - 32rem); height: 100%;"></div>
      <!-- Sliding Panel -->
      <div class="ml-auto w-full max-w-lg h-full bg-white shadow-2xl flex flex-col transition-transform duration-300 ease-in-out z-60">
        <div class="flex items-center justify-between px-8 pt-8 pb-2">
          <h2 class="text-2xl font-bold">Columns</h2>
          <button @click="closeModal" class="text-gray-400 hover:text-gray-600">
            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
        <div class="px-8 text-gray-500 text-sm mb-4">Select and re-order the columns you want to see</div>
        <div class="flex-1 overflow-y-auto px-8 pb-4">
          <draggable v-model="groups" handle=".drag-handle" item-key="id" animation="200" tag="div">
            <template #item="{ element: group, index: idx }">
              <div class="bg-gray-50 rounded-xl mb-3">
                <div class="flex items-center justify-between px-4 py-3 cursor-pointer" @click="toggleGroup(idx)">
                  <div class="flex items-center gap-3">
                    <span class="text-lg">{{ group.icon }}</span>
                    <span class="font-semibold text-gray-900">{{ group.name }}</span>
                  </div>
                  <div class="flex items-center gap-2">
                    <span class="text-xs text-gray-500">{{ group.selected }}/{{ group.total }}</span>
                    <svg :class="[group.open ? 'rotate-180' : '', 'w-4 h-4 text-gray-400 transition-transform']" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                    <svg class="w-4 h-4 text-gray-400 cursor-move ml-2 drag-handle" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <circle cx="5" cy="5" r="1.5"/><circle cx="5" cy="12" r="1.5"/><circle cx="5" cy="19" r="1.5"/><circle cx="12" cy="5" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="12" cy="19" r="1.5"/><circle cx="19" cy="5" r="1.5"/><circle cx="19" cy="12" r="1.5"/><circle cx="19" cy="19" r="1.5"/>
                    </svg>
                  </div>
                </div>
                <transition name="fade">
                  <div v-if="group.open" class="bg-white rounded-b-xl border-t border-gray-100 px-4 py-3">
                    <div class="flex items-center gap-4 mb-2">
                      <button @click.stop="selectAll(idx)" class="text-xs text-blue-600 hover:underline">Select all</button>
                      <button @click.stop="clearAll(idx)" class="text-xs text-blue-600 hover:underline">Clear all</button>
                    </div>
                    <draggable v-model="group.items" handle=".drag-handle" item-key="id" animation="200" tag="div">
                      <template #item="{ element: item }">
                        <div class="flex items-center gap-3 py-2">
                          <input type="checkbox" v-model="item.checked" class="accent-blue-600 w-4 h-4" />
                          <span class="text-sm text-gray-900">{{ item.name }}</span>
                          <svg class="w-4 h-4 text-gray-400 cursor-move ml-auto drag-handle" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <circle cx="5" cy="5" r="1.5"/><circle cx="5" cy="12" r="1.5"/><circle cx="5" cy="19" r="1.5"/><circle cx="12" cy="5" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="12" cy="19" r="1.5"/><circle cx="19" cy="5" r="1.5"/><circle cx="19" cy="12" r="1.5"/><circle cx="19" cy="19" r="1.5"/>
                          </svg>
                        </div>
                      </template>
                    </draggable>
                  </div>
                </transition>
              </div>
            </template>
          </draggable>
        </div>
        <div class="flex justify-end gap-3 px-8 py-4 border-t border-gray-100 bg-white">
          <button @click="closeModal" class="px-5 py-2 rounded-md border border-gray-300 text-gray-700 bg-white hover:bg-gray-100 font-medium">Cancel</button>
          <button class="px-5 py-2 rounded-md bg-purple-600 text-white font-medium hover:bg-purple-700">Update</button>
        </div>
      </div>
    </div>
  </transition>
</template>

<style scoped>
.slide-right-enter-active,
.slide-right-leave-active {
  transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.slide-right-enter-from,
.slide-right-leave-to {
  transform: translateX(100%);
}
.slide-right-enter-to,
.slide-right-leave-from {
  transform: translateX(0);
}
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.2s;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
.fade-enter-to,
.fade-leave-from {
  opacity: 1;
}
</style> 