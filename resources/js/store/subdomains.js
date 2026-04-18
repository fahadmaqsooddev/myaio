// stores/subdomains.js
import { defineStore } from 'pinia'

export const useSubdomainsStore = defineStore('subdomains', {
  state: () => ({
    // Current subdomain data
    organicData: {
      stats: { total: 0 },
      rows: []
    },
    paidData: {
      stats: { total: 0 },
      rows: []
    },
    
    // Metadata
    lastFetched: null,
    currentDomain: null,
    currentCountry: null,
    currentMonth: null,
    
    // Loading states
    isLoading: false,
    error: null
  }),

  getters: {
    // Check if we have valid cached data
    hasValidData: (state) => {
      return state.lastFetched && 
             state.currentDomain && 
             (state.organicData.rows.length > 0 || state.paidData.rows.length > 0)
    },
    
    // Check if data is fresh (less than 5 minutes old)
    isDataFresh: (state) => {
      if (!state.lastFetched) return false
      const fiveMinutesAgo = Date.now() - (5 * 60 * 1000)
      return new Date(state.lastFetched).getTime() > fiveMinutesAgo
    },
    
    // Get formatted last fetched time
    lastFetchedFormatted: (state) => {
      if (!state.lastFetched) return null
      return new Date(state.lastFetched).toLocaleString()
    },
    
    // Check if current request params match cached data
    shouldRefetchData: (state) => (domain, country, month) => {
      return state.currentDomain !== domain ||
             state.currentCountry?.iso2 !== country?.iso2 ||
             state.currentMonth !== month
    }
  },

  actions: {
    // Set loading state
    setLoading(loading) {
      this.isLoading = loading
    },

    // Set error state
    setError(error) {
      this.error = error
    },

    // Clear error
    clearError() {
      this.error = null
    },

    // Store subdomain data
    setSubdomainsData(data, domain, country, month) {
      // Transform and store organic data
      if (data.organic) {
        this.organicData = {
          stats: { total: data.organic.count || 0 },
          rows: this.transformSubdomainData(data.organic.subdomains || [])
        }
      }

      // Transform and store paid data
      if (data.paid) {
        this.paidData = {
          stats: { total: data.paid.count || 0 },
          rows: this.transformSubdomainData(data.paid.subdomains || [])
        }
      }

      // Update metadata
      this.currentDomain = domain
      this.currentCountry = country
      this.currentMonth = month
      this.lastFetched = new Date().toISOString()
      this.error = null

      // Save to localStorage
      this.saveToLocalStorage()
    },

    // Transform API response data to match DataTable structure
    transformSubdomainData(subdomains) {
      return subdomains.map(item => ({
        subdomain: item.subdomain,
        traffic: item.traffic,
        trafficShare: item.traffic_share_pct,
        keywords: item.keywords,
        pages: item.pages
      }))
    },

    // Save current state to localStorage
    saveToLocalStorage() {
      try {
        const stateToSave = {
          organicData: this.organicData,
          paidData: this.paidData,
          lastFetched: this.lastFetched,
          currentDomain: this.currentDomain,
          currentCountry: this.currentCountry,
          currentMonth: this.currentMonth
        }
        
        localStorage.setItem('subdomains_data', JSON.stringify(stateToSave))
        console.log('Subdomains data saved to localStorage')
      } catch (error) {
        console.warn('Failed to save subdomains data to localStorage:', error)
      }
    },

    // Load state from localStorage
    loadFromLocalStorage() {
      try {
        const savedData = localStorage.getItem('subdomains_data')
        if (savedData) {
          const parsedData = JSON.parse(savedData)
          
          // Restore state
          this.organicData = parsedData.organicData || { stats: { total: 0 }, rows: [] }
          this.paidData = parsedData.paidData || { stats: { total: 0 }, rows: [] }
          this.lastFetched = parsedData.lastFetched
          this.currentDomain = parsedData.currentDomain
          this.currentCountry = parsedData.currentCountry
          this.currentMonth = parsedData.currentMonth
          
          console.log('Subdomains data loaded from localStorage')
          return true
        }
      } catch (error) {
        console.warn('Failed to load subdomains data from localStorage:', error)
      }
      return false
    },

    // Clear all data
    clearData() {
      this.organicData = { stats: { total: 0 }, rows: [] }
      this.paidData = { stats: { total: 0 }, rows: [] }
      this.lastFetched = null
      this.currentDomain = null
      this.currentCountry = null
      this.currentMonth = null
      this.error = null
      
      // Clear localStorage
      try {
        localStorage.removeItem('subdomains_data')
      } catch (error) {
        console.warn('Failed to clear subdomains data from localStorage:', error)
      }
    },

    // Force refresh data (bypass cache)
    async forceRefresh(fetchFunction) {
      this.setLoading(true)
      this.clearError()
      
      try {
        await fetchFunction()
      } catch (error) {
        this.setError(error.message || 'Failed to refresh data')
        throw error
      } finally {
        this.setLoading(false)
      }
    }
  }
})