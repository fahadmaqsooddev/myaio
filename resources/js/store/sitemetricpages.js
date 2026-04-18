// stores/siteMetrics.js
import { defineStore } from 'pinia'
import axios from 'axios'



// Helper function to get Bearer token from localStorage
const getAuthToken = () => {
  return localStorage.getItem('token') 
}


// Function to create axios instance with auth headers
const createAuthenticatedAxios = () => {
  const token = getAuthToken()
  console.log(token)
  return axios.create({

    headers: {
      'Authorization': token ? `Bearer ${token}` : '',
      'Content-Type': 'application/json',
    }
  })
}

// Helper function to map country ISO2 to location code
const getLocationCode = (iso2) => {
  const locationMap = {
    'US': 2840,
    'GB': 826,
    'CA': 124,
    'AU': 36,
    'DE': 276,
    'FR': 250,
    'DZ': 12, // Algeria
    // Add more mappings as needed
  }
  return locationMap[iso2] || 2840 // Default to US
}

export const useSiteMetricsStore = defineStore('siteMetrics', {
  state: () => ({
    // Data cache
    pagesData: [],
    
    // Loading states
    loading: false,
    error: null,
    
    // Last fetch info for cache management
    lastFetchParams: null,
    lastFetchTime: null,
    
    // Cache duration in milliseconds (30 minutes)
    cacheDuration: 30 * 60 * 1000,
  }),

  getters: {
    // Check if data is cached (always valid when cacheDuration is null)
    isCacheValid() {
      if (!this.lastFetchTime || !this.pagesData.length) {
        return false
      }
      
      // If cacheDuration is null, cache never expires
      if (this.cacheDuration === null) {
        return true
      }
      
      const now = Date.now()
      const timeDiff = now - this.lastFetchTime
      return timeDiff < this.cacheDuration
    },

    // Get organic pages
    organicPages() {
      return this.pagesData.filter(page => page.organic_keywords > 0)
    },

    // Get paid pages
    paidPages() {
      return this.pagesData.filter(page => page.paid_keywords > 0)
    },

    // Check if we need to fetch data
    shouldFetch() {
      return (params) => {
        if (this.loading) return false
        if (!this.isCacheValid) return true
        
        // Check if params changed
        if (!this.lastFetchParams) return true
        
        const currentParams = JSON.stringify(params)
        const lastParams = JSON.stringify(this.lastFetchParams)
        
        return currentParams !== lastParams
      }
    }
  },

  actions: {
    // Load data from localStorage on store initialization
    loadFromStorage() {
      try {
        const stored = localStorage.getItem('siteMetrics')
        if (stored) {
          const data = JSON.parse(stored)
          this.$patch(data)
        }
      } catch (error) {
        console.error('Error loading from localStorage:', error)
        this.clearCache()
      }
    },

    // Save data to localStorage
    saveToStorage() {
      try {
        const dataToStore = {
          pagesData: this.pagesData,
          lastFetchParams: this.lastFetchParams,
          lastFetchTime: this.lastFetchTime,
        }
        localStorage.setItem('siteMetrics', JSON.stringify(dataToStore))
      } catch (error) {
        console.error('Error saving to localStorage:', error)
      }
    },

    // Clear cache and localStorage
    clearCache() {
      this.pagesData = []
      this.lastFetchParams = null
      this.lastFetchTime = null
      this.error = null
      localStorage.removeItem('siteMetrics')
    },

    // Fetch pages data from API
    async fetchPagesData(params, forceRefresh = false) {
      const { domain, country, language = 'English', count = 100 } = params

      // Check if we should fetch
      if (!forceRefresh && !this.shouldFetch(params)) {
        console.log('Using cached data')
        return
      }

      this.loading = true
      this.error = null
      
      try {
        const authAxios = createAuthenticatedAxios()
        
        const requestBody = {
          domain,
          location_code: getLocationCode(country.iso2),
          language_name: language,
          count
        }

        console.log('Fetching data from API:', requestBody)
        const response = await authAxios.post('/api/site_metrics/pages', requestBody)
        
        if (response.data && response.data.pages) {
          this.pagesData = response.data.pages.map(page => ({
            url: page.url,
            organic_keywords: page.organic_keywords,
            paid_keywords: page.paid_keywords,
            traffic: Math.round(page.traffic),
            trafficPct: null, // Calculate if needed
            backlinks: page.backlinks
          }))

          // Update cache info
          this.lastFetchParams = params
          this.lastFetchTime = Date.now()
          
          // Save to localStorage
          this.saveToStorage()
          
          console.log('Data fetched and cached successfully')
        } else {
          throw new Error('Invalid response format')
        }
      } catch (err) {
        console.error('Error fetching pages data:', err)
        this.error = err.response?.data?.message || err.message || 'Failed to load data'
        throw err
      } finally {
        this.loading = false
      }
    },

    // Refresh data (force fetch)
    async refreshData(params) {
      console.log('Refreshing data...')
      await this.fetchPagesData(params, true)
    },

    // Initialize store
    async initialize() {
      this.loadFromStorage()
    }
  }
})