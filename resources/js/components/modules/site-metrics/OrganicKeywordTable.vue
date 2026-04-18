<template>
    <div class="w-full space-y-4 bg-[#16162A] rounded-lg p-4">
      <div class="flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-2">
         
  
          <div class="text-sm text-gray-300 ml-2">
            All organic keywords: <b>{{ filteredRows.length }}</b>
          </div>
          <div class="text-sm text-gray-600">
            Selected: <span class="font-semibold">{{ selectedRowsLength }}</span>
          </div>
        </div>
  
        <div class="flex items-center gap-2">
      
  
          <button class="px-3 py-1.5 rounded bg-gray-200 text-gray-900 flex gap-2 items-center font-medium" @click="exportTable">
            <svg aria-hidden="true" focusable="false" data-prefix="far" data-icon="arrow-up-from-bracket" class="svg-inline--fa fa-arrow-up-from-bracket w-4" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" style="font-size: 12px;"><path fill="currentColor" d="M241 7c-9.4-9.4-24.6-9.4-33.9 0L79 135c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l87-87L200 328c0 13.3 10.7 24 24 24s24-10.7 24-24l0-246.1 87 87c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9L241 7zM48 344c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 80c0 48.6 39.4 88 88 88l272 0c48.6 0 88-39.4 88-88l0-80c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 80c0 22.1-17.9 40-40 40L88 464c-22.1 0-40-17.9-40-40l0-80z"></path></svg>
            Export
          </button>
        </div>
      </div>
  
      <!-- Filters -->
      <div class="flex items-center flex-wrap gap-3 ">
        
  
        <!-- Keyword -->
        <FilterPopover
          v-model="openKeyword"
          :filter-value="(kwApplied.query || '').trim() || null"
          title="Keyword"
          color="rgb(127,78,173)"
          @clear="clearKeyword"
          
        >
          <TextMatchFilter
            v-model="kwApplied"
            :options="kwOptions"
            accent="purple"
            @apply="openKeyword = false"
          />
        </FilterPopover>
  
        <!-- Intent -->
        <FilterPopover
          v-model="openIntent"
          :filter-value="intentChip"
          title="Intent"
          color="rgb(127,78,173)"
          @clear="clearIntent"
        >
          <ChoicePickList
            v-model="intentApplied"
            :options="intentOptions"
            :multiple="true"
            @applied="openIntent = false"
          />
        </FilterPopover>
  
        <!-- Position -->
        <FilterPopover
          v-model="openPos"
          :filter-value="positionApplied?.label"
          title="Position"
          color="rgb(127,78,173)"
          @clear="clearPosition"
        >
          <NumberRangeFilter
            v-model="positionApplied"
           
            :min="1"
            label="Custom range"
            @applied="openPos = false"
          />
        </FilterPopover>
  
        <!-- TRAFFIC -->
        <FilterPopover
          v-model="openTraffic"
          :filter-value="trafficApplied?.label"
          title="Traffic"
          color="rgb(127,78,173)"
          @clear="trafficApplied = null"
        >
          <NumberRangeFilter
            v-model="trafficApplied"
            :buckets="[trafficBuckets]"
            @applied="openTraffic = false"
          />
        </FilterPopover>
  
        <!-- VOLUME -->
        <FilterPopover
          v-model="openVolume"
          :filter-value="volumeApplied?.label"
          title="Volume"
          color="rgb(127,78,173)"
          @clear="volumeApplied = null"
        >
          <NumberRangeFilter
            v-model="volumeApplied"
            :buckets="[volumeBuckets]"
            @applied="openVolume = false"
          />
        </FilterPopover>
  
        <!-- CPC -->
        <FilterPopover
          v-model="openCpc"
          :filter-value="cpcApplied?.label"
          title="CPC"
          color="rgb(127,78,173)"
          @clear="cpcApplied = null"
        >
          <NumberRangeFilter
            v-model="cpcApplied"
            :buckets="[]"
            :min="0"
            :step="0.01"
            label="Custom range"
            apply-btn-class="bg-purple-500 hover:bg-purple-600"
            @applied="openCpc = false"
          />
        </FilterPopover>
  
        <!-- POSITIONS TYPE -->
        <FilterPopover
          v-model="openPosType"
          :filter-value="posTypeChip"
          title="Positions Type"
          color="rgb(127,78,173)"
          @clear="clearPosType"
        >
          <ChoicePickList
            v-model="posTypeApplied"
            :options="posTypeOptions"
            :multiple="false"
            @applied="openPosType = false"
          />
        </FilterPopover>
      </div>
  
      <!-- Table -->
      <div v-if="filteredRows.length > 0">
        <StickyTable
          :headers="visibleHeaders"
          :rows="filteredRows"
          :sticky-columns="1"
          :row-actions="false"
          :hidden-columns="['SearchIntentDisplay']"
          selectable-key="Keyword"
          :selected-rows="selectedRowsId"
          @update:selectedRows="arr => { selectedRowsId = arr }"
          
        >
          <!-- Header: Keyword with Select-All inside -->
          <template #header-Keyword>
            <div class="flex items-center gap-2 ">
              <input
                ref="selectAllRef"
                type="checkbox"
                :checked="allOnPageSelected"
                @change="toggleAllOnPage"
                class="h-4 w-4 accent-purple-600"
                aria-label="Select all on page"
                
              />
              <span class="font-semibold">Keyword</span>
            </div>
          </template>
  
          <!-- Cell: Keyword with per-row checkbox + keyword text -->
          <template #cell-Keyword="{ row }">
            <label class="flex items-center gap-2 cursor-pointer select-none">
              <input
                type="checkbox"
                :checked="selectedRowsId.includes(row.Keyword)"
                @change="toggleRow(row)"
                class="h-4 w-4 accent-purple-600"
                :aria-label="`Select ${row.Keyword}`"
                
              />
              <span class="text-gray-100">{{ row.Keyword }}</span>
            </label>
          </template>
  
          <!-- SearchIntent badges -->
          <template #cell-SearchIntent="{ row }">
            <div class="flex gap-1" v-if="Array.isArray(row.SearchIntentDisplay) && row.SearchIntentDisplay.length > 0">
              <span
                v-for="intent in row.SearchIntentDisplay"
                :key="intent.letter"
                :class="[ intent.bgClass, intent.textClass, 'inline-block px-2 py-1 rounded-full text-xs font-medium' ]"
              >
                {{ intent.letter }}
              </span>
            </div>
            <span v-else class="text-gray-400 text-sm">—</span>
          </template>
  
          <!-- URL as single line, clickable link -->
          <template #cell-URL="{ row }">
            <a
              v-if="row.URL"
              :href="row.URL"
              target="_blank"
              rel="noopener"
              class="block text-blue-600 underline hover:no-underline whitespace-nowrap overflow-hidden text-ellipsis min-w-0"
              :title="row.URL"
            >
              {{ row.URL }}
            </a>
            <span v-else class="text-gray-400">—</span>
          </template>
        </StickyTable>
      </div>
      <div v-else class="w-full py-12 text-center text-gray-600 rounded-lg border border-dashed">
        <div class="text-lg font-semibold mb-1">No keywords found</div>
        <div class="text-sm">Try changing filters or search parameters.</div>
      </div>
    </div>
  </template>
  
  <script setup>
  import { computed, ref, watch } from 'vue'
  import StickyTable from '../../common/StickyTable.vue'
  import MonthYearPicker from '../../common/MonthYearPicker.vue'
  import { textMatches, rangeMatches, choiceMatches } from '../../../../utils/filters'
  import FilterPopover from '../../common/FilterPopover.vue'
  import TextMatchFilter from '../../common/TextMatchFilter.vue'
  import NumberRangeFilter from '../../common/NumberRangeFilter.vue'
  import ChoicePickList from '../../common/ChoicePickList.vue'
  
  const props = defineProps({
    rows: { type: Array, required: true },
    showPagination: { type: Boolean, default: true },
  })
  
  const addTo = () => {}
  const createArticle = () => {}
  const exportTable = () => {}
  
  const visibleHeaders = computed(() => {
    const base = Array.isArray(props.rows) && props.rows.length > 0
      ? Object.keys(props.rows[0]).filter(key => key !== 'id')
      : ['Keyword','SearchIntent','Prev','Curr','Diff','PositionSerps','Traffic','MonthlySVolume','CPC','KD','URL','SERPFeat']
    return base
  })
  
  const selectedRowsId = ref([])
  const selectedRowsLength = computed(() => selectedRowsId.value.length)
  const anythingSelected = computed(() => selectedRowsId.value.length > 0)
  
  /* ----------------------------------------- Filters state ------------------------------------------ */
  const month = ref(null)
  
  /* ---------- keyword ---------- */
  const openKeyword = ref(false)
  const kwApplied   = ref({ mode: '', query: '' })
  const kwOptions = [
    { value: 'contains',     label: 'Contains',         requiresQuery: true },
    { value: 'word',         label: 'Word match',       requiresQuery: true },
    { value: 'exact',        label: 'Exact match',      requiresQuery: true },
    { value: 'begins',       label: 'Begins with',      requiresQuery: true },
    { value: 'ends',         label: 'Ends with',        requiresQuery: true },
    { value: 'not_contains', label: 'Does not contain', requiresQuery: true },
  ]
  function clearKeyword(){
    kwApplied.value.mode  = ''
    kwApplied.value.query = ''
  }
  
  /* ---------- Intent ---------- */
  const openIntent = ref(false)
  const intentApplied = ref([])
  const intentOptions = [
    { value: 'I', label: 'Informational' },
    { value: 'N', label: 'Navigational' },
    { value: 'C', label: 'Commercial' },
    { value: 'T', label: 'Transactional' },
  ]
  function clearIntent(){ intentApplied.value = [] }
  const intentChip = computed(() => intentApplied.value?.length ? intentApplied.value.join(', ') : null)
  
  /* ---------- Position ---------- */
  const openPos = ref(false)
  const positionApplied = ref(null)
  
  const posBucketOptions = [
    { code: 'b1',     label: '#1',       from: 1,  to: 1  },
    { code: 'b4-10',  label: '#4 - 10',  from: 4,  to: 10 },
    { code: 'b11-20', label: '#11 - 20', from: 11, to: 20 },
    { code: 'b21-50', label: '#21 - 50', from: 21, to: 50 },
    { code: 'b51-100',label: '#51 - 100',from: 51, to: 100 },
  ]
  function clearPosition(){ positionApplied.value = null }
  
  /* ---------- TRAFFIC ---------- */
  const openTraffic = ref(false)
  const trafficApplied = ref(null)
 
  /* ---------- VOLUME ---------- */
  const openVolume = ref(false)
  const volumeApplied = ref(null)
 
  
  /* ---------- CPC ---------- */
  const openCpc = ref(false)
  const cpcApplied = ref(null)
  
  /* ---------- POSITIONS TYPE ---------- */
  const openPosType = ref(false)
  const posTypeApplied = ref([])
  const posTypeOptions = [
    { value: 'All',           label: 'All' },
    { value: 'Organic',       label: 'Organic' },
    { value: 'SERP Features', label: 'SERP Features' },
  ]
  function clearPosType(){ posTypeApplied.value = [] }
  const posTypeChip = computed(() => {
    const arr = (posTypeApplied.value ?? []).filter(v => v && v !== 'All')
    return arr.length ? arr.join(', ') : null
  })
  
  /* ---------- Sorting ---------- */
  const sortableKeys = [
    { label: 'Position',       key: 'Curr' },
    { label: 'Traffic',        key: 'Traffic' },
    { label: 'Search Volume',  key: 'MonthlySVolume' },
  ]
  const sortDir = ref(null)
  const sortSelected = ref(null)
  
  function cycleSortFromChip(key) {
    if (sortSelected.value !== key) { sortSelected.value = key; sortDir.value = 'asc'; return }
    if (sortDir.value === 'asc')   { sortDir.value = 'desc'; return }
    sortSelected.value = null
    sortDir.value = null
  }
  
  /* ---------- Rows + Filters ---------- */
  function toMonthYearLabel(v) {
    if (!v) return ''
    const d = new Date(v)
    return isNaN(d)
      ? String(v)
      : d.toLocaleDateString(undefined, { month:'long', year:'numeric' })
  }
  
  const rows = computed(() => props.rows)
  
  const filteredRows = computed(() => {
    const result = rows.value.filter(r => {
      const rowMonth = toMonthYearLabel(r.date ?? r.Month ?? r.month ?? null)
      if (month.value && rowMonth && rowMonth !== month.value) return false
  
      if (!textMatches(r.Keyword, kwApplied.value.mode, kwApplied.value.query)) return false
      if (!choiceMatches(r.SearchIntent ?? [], intentApplied.value)) return false
      if (!rangeMatches(r.Curr, positionApplied.value)) return false
      if (!rangeMatches(r.Traffic,trafficApplied.value)) return false
      if (!rangeMatches(r.MonthlySVolume,volumeApplied.value)) return false
      if (!rangeMatches(r.CPC,cpcApplied.value)) return false
  
      const selected = (posTypeApplied.value ?? []).find(v => v && v !== 'All')
      if (selected) {
        const hasSerpFeat = Number(r.SERPFeat) > 0
        if (selected === 'SERP Features' && !hasSerpFeat) return false
        if (selected === 'Organic'       &&  hasSerpFeat) return false
      }
      return true
    })
  
    if (!sortSelected.value || !sortDir.value) return result
    const k = sortSelected.value
    const dir = sortDir.value === 'asc' ? 1 : -1
    return [...result].sort((a,b) => (Number(a?.[k] ?? 0) - Number(b?.[k] ?? 0)) * dir)
  })
  
  /* ---------- Selection (checkbox inside Keyword) ---------- */
  const pageKeys = computed(() => filteredRows.value.map(r => r.Keyword))
  
  const allOnPageSelected = computed(() =>
    pageKeys.value.length > 0 &&
    pageKeys.value.every(k => selectedRowsId.value.includes(k))
  )
  
  const indeterminateOnPage = computed(() => {
    const selOnPage = pageKeys.value.filter(k => selectedRowsId.value.includes(k)).length
    return selOnPage > 0 && selOnPage < pageKeys.value.length
  })
  
  const selectAllRef = ref(null)
  watch([allOnPageSelected, indeterminateOnPage], () => {
    if (selectAllRef.value) {
      // Set the DOM property to show the indeterminate visual state
      selectAllRef.value.indeterminate = indeterminateOnPage.value
    }
  })
  
  function toggleAllOnPage(e) {
    const shouldSelect = e?.target?.checked ?? !allOnPageSelected.value
    if (shouldSelect) {
      const set = new Set(selectedRowsId.value)
      pageKeys.value.forEach(k => set.add(k))
      selectedRowsId.value = Array.from(set)
    } else {
      const set = new Set(selectedRowsId.value)
      pageKeys.value.forEach(k => set.delete(k))
      selectedRowsId.value = Array.from(set)
    }
  }
  
  function toggleRow(row) {
    const key = row.Keyword
    const set = new Set(selectedRowsId.value)
    if (set.has(key)) set.delete(key)
    else set.add(key)
    selectedRowsId.value = Array.from(set)
  }
  </script>
  