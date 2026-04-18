<script setup>
import { computed, ref, watch } from 'vue'
import CustomDropdown from './CustomDropdown.vue'

const props = defineProps({
  items: { type: Array, required: true },
  pageSize: { type: Number, default: 10 },
  maxPages: { type: Number, default: 5 },
  showPageSizeDropdown: { type: Boolean, default: false },
  pageSizes: {
    type: Array,
    default: () => [5, 10, 20, 50, 100]
  },
  arrowStyle: {
    type: String,
    default: ''
  }
})

const currentPage = ref(1)
const pageSize = ref(props.pageSize)

watch(pageSize, () => {
  currentPage.value = 1
})

const totalPages = computed(() => Math.ceil(props.items.length / pageSize.value))

const paged = computed(() =>
  props.items.slice(
    (currentPage.value - 1) * pageSize.value,
    currentPage.value * pageSize.value
  )
)

const pages = computed(() => {
  const total = totalPages.value
  const max = props.maxPages
  const current = currentPage.value
  let start = Math.max(1, current - Math.floor(max / 2))
  let end = Math.min(total, start + max - 1)
  if (end - start < max - 1) start = Math.max(1, end - max + 1)
  return Array.from({ length: end - start + 1 }, (_, i) => start + i)
})

function setPage(page) {
  if (page < 1 || page > totalPages.value || page === currentPage.value) return
  currentPage.value = page
}
</script>

<template>
  <slot :paged="paged"></slot>

  <div class="flex justify-between items-center mt-6 px-4 py-3 text-sm bg-[#0F1020] border-t border-[#1E2030] rounded-b-lg">
    <!-- Left: result count -->
    <span class="text-[#9CA3AF] text-sm">
      {{ (pageSize * (currentPage - 1) + 1) }}–{{ Math.min(pageSize * currentPage, props.items.length) }}
      of {{ props.items.length }} results shown
    </span>

    <!-- Right: pagination controls -->
    <div class="flex items-center gap-2">
      <!-- Prev -->
      <button
        :disabled="currentPage === 1"
        @click="setPage(currentPage - 1)"
        class="w-8 h-8 flex items-center justify-center rounded-md
               bg-[#1A1B2D] text-gray-300 border border-[#2A2C3F]
               hover:bg-[#22243A] transition disabled:opacity-40 disabled:cursor-not-allowed"
      >
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l-4 4 4 4"/>
        </svg>
      </button>

      <!-- Pages -->
      <div class="flex gap-1">
        <button
          v-for="page in pages"
          :key="page"
          @click="setPage(page)"
          :class="[
            'w-8 h-8 rounded-md border text-sm font-medium flex items-center justify-center transition',
            page === currentPage
              ? 'bg-[#2563EB] border-[#2563EB] text-white shadow-[0_0_6px_rgba(37,99,235,0.5)]'
              : 'bg-[#1A1B2D] text-gray-300 border-[#2A2C3F] hover:bg-[#22243A]'
          ]"
        >
          {{ page }}
        </button>
      </div>

      <!-- Next -->
      <button
        :disabled="currentPage === totalPages"
        @click="setPage(currentPage + 1)"
        class="w-8 h-8 flex items-center justify-center rounded-md
               bg-[#1A1B2D] text-gray-300 border border-[#2A2C3F]
               hover:bg-[#22243A] transition disabled:opacity-40 disabled:cursor-not-allowed"
      >
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M7 7l4 4-4 4"/>
        </svg>
      </button>

      <!-- Page size dropdown -->
      <CustomDropdown
        v-if="props.showPageSizeDropdown"
        :triggerText="pageSize + ' / page'"
        dropdownClass="w-32"
      >
        <template #content="{ close }">
          <div class="bg-[#1A1B2D] text-gray-300 border border-[#2A2C3F] rounded-md shadow-md overflow-hidden">
            <div
              v-for="size in props.pageSizes"
              :key="size"
              @click="pageSize = size; close()"
              class="px-4 py-2 cursor-pointer hover:bg-[#2563EB]/10"
              :class="pageSize === size ? 'bg-[#2563EB]/20 text-white' : ''"
            >
              {{ size }} / page
            </div>
          </div>
        </template>
      </CustomDropdown>
    </div>
  </div>
</template>
