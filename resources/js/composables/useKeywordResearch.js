// composables/useKeywordResearch.js
import { ref } from 'vue'

export function useKeywordResearch() {
  const keywords = ref([])
  const selectedKeywords = ref([])
  const isLoading = ref(false)
  const error = ref(null)
  const maxKeywords = 5

  const fetchKeywords = async (searchQuery, type = 'website') => {
    if (!searchQuery) {
      keywords.value = []
      return
    }

    isLoading.value = true
    error.value = null

    try {
      // Replace with your actual API endpoint
      const response = await fetch('/api/keywords/research', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          query: searchQuery,
          type: type, // 'website' or 'local'
        }),
      })

      if (!response.ok) {
        throw new Error('Failed to fetch keywords')
      }

      const data = await response.json()
      keywords.value = data.keywords || []
    } catch (err) {
      error.value = err.message
      keywords.value = []
    } finally {
      isLoading.value = false
    }
  }

  const toggleKeyword = (keyword) => {
    const index = selectedKeywords.value.findIndex(k => k.term === keyword.term)
    
    if (index > -1) {
      // Remove keyword
      selectedKeywords.value.splice(index, 1)
    } else {
      // Add keyword if under limit
      if (selectedKeywords.value.length < maxKeywords) {
        selectedKeywords.value.push(keyword)
      } else {
        return { success: false, message: `Maximum ${maxKeywords} keywords allowed` }
      }
    }
    
    return { success: true }
  }

  const clearKeywords = () => {
    selectedKeywords.value = []
  }

  const isKeywordSelected = (keyword) => {
    return selectedKeywords.value.some(k => k.term === keyword.term)
  }

  return {
    keywords,
    selectedKeywords,
    isLoading,
    error,
    maxKeywords,
    fetchKeywords,
    toggleKeyword,
    clearKeywords,
    isKeywordSelected,
  }
}