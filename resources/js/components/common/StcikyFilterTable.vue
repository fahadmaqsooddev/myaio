<template>
    <div>
      <h1 class="font-medium text-white text-xl">
        {{ title }}:
        <span class="font-semibold">{{ filteredRows.length }}</span>
      </h1>
  
      <DashboardCard class="relative">
        <!-- Top Bar: Actions + Filters + Search -->
        <div class="flex flex-wrap p-3 gap-4 items-center justify-between rounded-lg text-black">
          <!-- Left: Filters & Search -->
          <div class="flex flex-wrap gap-4 items-center relative">
            <!-- Search -->
            <div class="relative">
              <input
                v-model="searchTerm"
                type="text"
                :placeholder="searchPlaceholder"
                class="px-8 py-2 rounded-md border border-[#374151] focus:outline-none focus:ring-2 focus:ring-blue-500 min-w-[14rem]"
              />
              <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
              </svg>
            </div>
            <!-- Dropdown filters -->
            <div class="flex items-center gap-2" v-if="filterConfigs.length">
              <CustomDropdown
                v-for="conf in filterConfigs"
                :key="conf.key"
                :triggerText="conf.options.find(opt => opt.value === selectedFilters[conf.key])?.label || conf.label"
                dropdown-class="min-w-36"
              >
                <template #trigger="{ isOpen }">
                  <button
                    type="button"
                    class="flex items-center justify-between w-full px-3 py-2 text-left bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    :class="{ 'ring-2 ring-blue-500 border-blue-500': isOpen }"
                  >
                    <span class="text-black">
                      {{ conf.options.find(opt => opt.value === selectedFilters[conf.key])?.label || conf.label }}
                    </span>
                    <svg class="w-4 h-4 ml-1 transition-transform duration-200" :class="{ 'rotate-180': isOpen }"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                  </button>
                </template>
                <template #content="{ close }">
                  <div class="max-h-48 overflow-y-auto">
                    <div
                      v-for="opt in conf.options"
                      :key="opt.value"
                      @click="selectedFilters[conf.key] = opt.value; close()"
                      class="px-4 py-2 cursor-pointer hover:bg-blue-50"
                      :class="{ 'bg-blue-100 font-semibold text-blue-700': selectedFilters[conf.key] === opt.value }"
                    >
                      {{ opt.label }}
                    </div>
                  </div>
                </template>
              </CustomDropdown>
            </div>
          </div>
  
          <!-- Right: Actions -->
          <div v-if="rowActions && actions && actions.length" class="flex gap-2 items-center">
            <span v-if="lastRefreshed" class="text-[#9ca3af] text-sm">
              Last refreshed: {{ lastRefreshed }}
            </span>
            <button
              v-if="actions.includes('refresh')"
              @click="$emit('refresh')"
              class="text-blue-600 hover:text-blue-800 font-medium flex items-center gap-1 px-2 py-1 rounded transition"
            >
              <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                <path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" stroke="currentColor" stroke-width="2"/>
              </svg>
              Refresh
            </button>
            <button
              v-if="actions.includes('export')"
              @click="$emit('export')"
              class="text-gray-500 hover:text-black font-medium flex items-center gap-1 px-2 py-1 rounded transition"
            >
              <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                <path d="M12 10v6M12 6h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke="currentColor" stroke-width="2"/>
              </svg>
              Export
            </button>
          </div>
        </div>
        <!-- Table + Pagination -->
        <Pagination
        :items="filteredRows"
        v-slot="{ paged }"
        :show-page-size-dropdown="true"
        :page-size-options="props.pageSizeOptions"
        >
        <StickyTable
            :headers="visibleHeaders"
            :rows="paged"
            :sticky-columns="stickyColumns"
            :row-actions="rowActions"
            @row-action="rowAction"
        />
        </Pagination>
      </DashboardCard>
    </div>
  </template>
  
<script setup>
import { ref, reactive, computed, watch } from 'vue'
import CustomDropdown from './CustomDropdown.vue'
import Pagination from './Pagination.vue'
import StickyTable from './StickyTable.vue'
import DashboardCard from './DashboardCard.vue'
  
  // --- Props ---
  const props = defineProps({
    data: { type: Array, required: true },
    title: { type: String, default: 'Data Table' },
    filterConfigs: { type: Array, default: () => [] },
    stickyColumns: { type: Number, default: 1 },
    searchPlaceholder: { type: String, default: 'Search...' },
    defaultColumns: { type: Array, default: () => ['business', 'image', 'postContent', 'type', 'date', 'status'] },
    actions: { type: Array, default: () => [] },  // ['refresh', 'export']
    defaultSearchFields: { type: Array, default: () => ['business', 'postContent'] },
    excludeKeys: { type: Array, default: () => ['id', 'businessAddress'] },
    pageSizeOptions: { type: Array, default: () => [5, 10, 20, 50, 100] },
    rowActions: { type: Array, default: ["delete"] },
    lastRefreshed: {type: String,default: ""}
  })
  // --- Filter State ---
  const selectedFilters = reactive(
    Object.fromEntries((props.filterConfigs || []).map(f => [f.key, '']))
  )
  
  const searchTerm = ref('')
  const debouncedSearch = ref('')
  const debounceTimeout = ref(null)
  watch(searchTerm, (val) => {
    if (debounceTimeout.value) clearTimeout(debounceTimeout.value)
    debounceTimeout.value = setTimeout(() => {
      debouncedSearch.value = val
    }, 400)
  })
  
  // --- Table Headers (auto or fallback to defaultColumns) ---
  const visibleHeaders = computed(() => {
    if (props.data && props.data.length > 0) {
      return Object.keys(props.data[0])
        .filter(key => !props.excludeKeys.includes(key) && props.defaultColumns.includes(key))
    }
    // fallback if no data
    return props.defaultColumns
  })
  
  // --- Filtering Logic ---
  const filteredRows = computed(() => {
    let filtered = props.data
  
    // Dropdown filters
    for (const { key } of props.filterConfigs || []) {
      const val = selectedFilters[key]
      if (val){
        console.log("Filtering by date:",key,val);
        if (key === "date") {
            filtered = filtered.filter(row => isDateInRange(row.date, val));
        } 
        else if (key === "rating") {
            filtered = filtered.filter(row => row.rating && parseInt(row.rating).toString() === val);
        } 
        else {
            filtered = filtered.filter(row => (row[key] || '').toLowerCase() === val)
        }
      }
    }
  
    // Search (min 3 chars)
    if (debouncedSearch.value && debouncedSearch.value.length >= 3 && props.defaultSearchFields.length) {
      const search = debouncedSearch.value.toLowerCase()
      filtered = filtered.filter(row =>
        props.defaultSearchFields.some(
          field => (row[field] || '').toLowerCase().includes(search)
        )
      )
    }
    return filtered
  })
  
  // --- Emit row action if enabled
const emit = defineEmits(['row-action', 'refresh', 'export'])
  function rowAction(action) {
    emit('row-action', action)
  }
  function parseDateString(val) {
  if (!val) return null;

  // Already a Date object
  if (val instanceof Date && !isNaN(val)) return val;

  // Timestamp (number)
  if (typeof val === 'number') {
    const d = new Date(val);
    return isNaN(d.getTime()) ? null : d;
  }

  // Try built-in parser (works for ISO, RFC, some US strings, etc)
  let d = new Date(val);
  if (!isNaN(d.getTime())) return d;

  // Handle DD/MM/YYYY or D/M/YYYY
  if (/^\d{1,2}\/\d{1,2}\/\d{4}$/.test(val)) {
    const [day, month, year] = val.split('/').map(Number);
    d = new Date(year, month - 1, day);
    return isNaN(d.getTime()) ? null : d;
  }

  // Handle MM-DD-YYYY or M-D-YYYY
  if (/^\d{1,2}-\d{1,2}-\d{4}$/.test(val)) {
    const [month, day, year] = val.split('-').map(Number);
    d = new Date(year, month - 1, day);
    return isNaN(d.getTime()) ? null : d;
  }

  // Handle "July 21, 2025" or "21 July 2025"
  if (/^[A-Za-z]+ \d{1,2}, \d{4}$/.test(val) || /^\d{1,2} [A-Za-z]+ \d{4}$/.test(val)) {
    d = new Date(val);
    return isNaN(d.getTime()) ? null : d;
  }

  // Handle "2025/07/21"
  if (/^\d{4}\/\d{1,2}\/\d{1,2}$/.test(val)) {
    const [year, month, day] = val.split('/').map(Number);
    d = new Date(year, month - 1, day);
    return isNaN(d.getTime()) ? null : d;
  }

  // Fallback: try parsing again as string
  d = new Date(String(val));
  return isNaN(d.getTime()) ? null : d;
}

function isDateInRange(dateStr, filter) {
  const now = new Date();
  const target = parseDateString(dateStr);
  console.log("Checking date:", dateStr, "Filter:", filter, "Parsed:", target);
  
  if (!target) return false; // If cannot parse, filter out

  // Today
  if (filter === 'today') {
    return (
      target.getDate() === now.getDate() &&
      target.getMonth() === now.getMonth() &&
      target.getFullYear() === now.getFullYear()
    );
  }
  // This week
  if (filter === 'week') {
    const start = new Date(now);
    start.setDate(now.getDate() - now.getDay());
    start.setHours(0, 0, 0, 0);
    const end = new Date(start);
    end.setDate(start.getDate() + 6);
    end.setHours(23, 59, 59, 999);
    return target >= start && target <= end;
  }
  // This month
  if (filter === 'month') {
    return (
      target.getMonth() === now.getMonth() &&
      target.getFullYear() === now.getFullYear()
    );
  }
  // This year
  if (filter === 'year') {
    return target.getFullYear() === now.getFullYear();
  }
  return true; // Default
}

</script>
  