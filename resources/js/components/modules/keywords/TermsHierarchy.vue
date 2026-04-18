<template>
  <div class="w-80 bg-white border-r overflow-y-auto">
    <div class="p-4">
      <h3 class="text-sm font-semibold text-gray-900 mb-4 flex items-center justify-between">
        TERMS
        <span class="text-xs text-gray-500">Selected: {{ selectedTermsCount }}</span>
      </h3>

      <div class="space-y-2">
        <div
          v-for="term in terms"
          :key="term.token"
          class="cursor-pointer"
        >
          <!-- Root term -->
          <div
            @click="toggleTerm(term.token)"
            :class="[
              'flex items-center justify-between px-3 py-2 rounded hover:bg-gray-100',
              selectedTerms.includes(term.token) ? 'bg-blue-50 text-blue-700' : ''
            ]"
          >
            <div class="flex items-center gap-2">
              <svg
                :class="[
                  'w-4 h-4 transform transition-transform',
                  term.expanded ? 'rotate-90' : ''
                ]"
                fill="currentColor" viewBox="0 0 20 20"
              >
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
              </svg>
              <span>{{ term.token }}</span>
            </div>
            <span class="text-xs text-gray-500">{{ term.count }}</span>
          </div>

          <!-- Child terms -->
          <div v-if="term.expanded && term.children.length > 0" class="ml-6 space-y-1">
            <div
              v-for="child in term.children"
              :key="child.token"
              @click.stop="toggleTerm(child.token)"
              :class="[
                'flex items-center justify-between px-3 py-1 rounded text-sm hover:bg-gray-100 cursor-pointer',
                selectedTerms.includes(child.token) ? 'bg-blue-50 text-blue-700' : ''
              ]"
            >
              <span>{{ child.token }}</span>
              <span class="text-xs text-gray-500">{{ child.count }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { defineProps, defineEmits, computed } from 'vue'

const props = defineProps<{
  terms: Array<{
    token: string
    count: number
    expanded: boolean
    children: Array<{
      token: string
      count: number
    }>
  }>
  selectedTerms: string[]
}>()

const emit = defineEmits<{
  'toggle-term': [term: string]
}>()

const selectedTermsCount = computed(() => props.selectedTerms.length)

function toggleTerm(term: string) {
  emit('toggle-term', term)
}
</script>

<style scoped>
/* Add any component-specific styles here */
</style>
</style>
  }
})

const emit = defineEmits(['terms-changed', 'show-search-intent'])

// State
const expandedTerms = ref(new Set())

// Build hierarchical terms structure
const termsHierarchy = computed(() => {
  const hierarchy = new Map()

  props.keywords.forEach(keyword => {
    if (!keyword.keyword) return

    // Split keyword into terms and clean them
    const terms = keyword.keyword.toLowerCase()
      .split(/[\s,\-_]+/)
      .filter(term => term.length > 2)
      .slice(0, 5) // Allow more terms for better hierarchy

    if (terms.length === 0) return

    // Build hierarchy - each term shows other terms that appear with it
    terms.forEach((term, index) => {
      // Create root term entry for each term
      if (!hierarchy.has(term)) {
        hierarchy.set(term, {
          name: term,
          count: 0,
          children: new Map(),
          keywords: [],
          expanded: expandedTerms.value.has(term)
        })
      }
      const termData = hierarchy.get(term)
      termData.count++
      termData.keywords.push(keyword)
      termData.expanded = expandedTerms.value.has(term)

      // Add ALL OTHER terms as children (not just following ones)
      terms.forEach((otherTerm, otherIndex) => {
        if (otherIndex !== index) { // Don't add self as child
          if (!termData.children.has(otherTerm)) {
            termData.children.set(otherTerm, {
              name: otherTerm,
              count: 0,
              keywords: [],
              parent: term
            })
          }
          const childData = termData.children.get(otherTerm)
          childData.count++
          childData.keywords.push(keyword)
        }
      })
    })
  })

  // Convert Maps to Arrays and sort by count
  const result = Array.from(hierarchy.values()).map(term => ({
    ...term,
    children: Array.from(term.children.values()).sort((a, b) => b.count - a.count)
  })).sort((a, b) => b.count - a.count)

  return result
})

// Current terms to display (always show all root terms)
const currentTerms = computed(() => {
  return termsHierarchy.value
})

// Count of selected terms
const selectedTermsCount = computed(() => {
  return props.selectedTerms.length
})

// Get CSS classes for main terms
function getTermClasses(term) {
  const isSelected = props.selectedTerms.includes(term.name)
  const isExpanded = term.expanded
  
  return {
    'bg-orange-100 text-orange-800 border border-orange-200': isSelected,
    'hover:bg-gray-100 text-gray-700': !isSelected,
    'font-medium': isSelected || isExpanded
  }
}

// Get CSS classes for sub-terms
function getSubTermClasses(subTerm) {
  const isSelected = props.selectedTerms.includes(subTerm.name)
  
  return {
    'bg-orange-100 text-orange-800 border border-orange-200': isSelected,
    'hover:bg-gray-50 text-gray-600': !isSelected,
    'font-medium': isSelected
  }
}

// Handle main term click
function handleTermClick(term) {
  if (term.children && term.children.length > 0) {
    // Toggle expansion
    if (expandedTerms.value.has(term.name)) {
      expandedTerms.value.delete(term.name)
    } else {
      expandedTerms.value.add(term.name)
    }
  }

  // Filter keywords by this term
  filterByTerm(term.name, term.keywords)
}

// Handle sub-term click
function handleSubTermClick(parentTerm, subTerm) {
  // Filter keywords by this sub-term
  filterByTerm(subTerm.name, subTerm.keywords)
}

// Filter keywords by term
function filterByTerm(termName, termKeywords) {
  const newSelectedTerms = props.selectedTerms.includes(termName) 
    ? props.selectedTerms.filter(t => t !== termName)
    : [...props.selectedTerms, termName]
  
  emit('terms-changed', {
    selectedTerms: newSelectedTerms,
    filteredKeywords: termKeywords,
    activeTerm: termName
  })
}



// Watch for keywords changes to rebuild hierarchy
watch(() => props.keywords, () => {
  // Reset expansion state when keywords change
  expandedTerms.value.clear()
}, { deep: true })
</script>

<style scoped>
.terms-hierarchy {
  max-height: 500px;
  overflow-y: auto;
}

.term-item {
  user-select: none;
}

/* Custom scrollbar */
.terms-hierarchy::-webkit-scrollbar {
  width: 4px;
}

.terms-hierarchy::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 2px;
}

.terms-hierarchy::-webkit-scrollbar-thumb {
  background: #c1c1c1;
  border-radius: 2px;
}

.terms-hierarchy::-webkit-scrollbar-thumb:hover {
  background: #a8a8a8;
}
</style>
