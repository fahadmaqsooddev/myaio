import { defineStore } from 'pinia'
import axios from 'axios'

const getAuthToken = () => {
  try { return localStorage.getItem('token') } catch { return null }
}

const authAxios = () => {
  const t = getAuthToken()
  return axios.create({
    headers: { 'Authorization': t ? `Bearer ${t}` : '', 'Content-Type': 'application/json' }
  })
}

export const useSiteKeywordsStore = defineStore('siteKeywords', {
  state: () => ({
    loading: false,
    error: null,
    organic: { rows: [], metrics: { organic_keywords: 0, organic_traffic: 0, organic_traffic_cost: 0 } },
    paid:    { rows: [], metrics: { paid_keywords: 0, paid_traffic: 0, paid_traffic_cost: 0 } },
    lastFetchParams: null,
    lastFetchTime: null,
    cacheDuration: 30 * 60 * 1000, // 30m
  }),

  getters: {
    hasValidCache(state){
      if (!state.lastFetchTime) return false
      if (state.cacheDuration == null) return true
      return (Date.now() - state.lastFetchTime) < state.cacheDuration
    },
  },

  actions: {
    loadFromStorage(){
      try {
        const raw = localStorage.getItem('siteKeywords')
        if (raw) this.$patch(JSON.parse(raw))
      } catch {}
    },
    saveToStorage(){
      try {
        const data = {
          organic: this.organic,
          paid: this.paid,
          lastFetchParams: this.lastFetchParams,
          lastFetchTime: this.lastFetchTime,
        }
        localStorage.setItem('siteKeywords', JSON.stringify(data))
      } catch {}
    },
    clear(){
      this.organic = { rows: [], metrics: { organic_keywords: 0, organic_traffic: 0, organic_traffic_cost: 0 } }
      this.paid    = { rows: [], metrics: { paid_keywords: 0, paid_traffic: 0, paid_traffic_cost: 0 } }
      this.lastFetchParams = null
      this.lastFetchTime = null
      this.error = null
      localStorage.removeItem('siteKeywords')
    },

    async fetchKeywords(params, force=false){
      if (this.loading) return
      const sameParams = JSON.stringify(params) === JSON.stringify(this.lastFetchParams)
      if (!force && sameParams && this.hasValidCache) return

      this.loading = true
      this.error = null
      try {
        const ax = authAxios()
        const res = await ax.post('/api/site_metrics/keywords', params)
        const data = res?.data || {}

        this.organic = {
          rows: Array.isArray(data.organic?.keywords) ? data.organic.keywords : [],
          metrics: data.organic?.metrics || { organic_keywords: 0, organic_traffic: 0, organic_traffic_cost: 0 }
        }
        this.paid = {
          rows: Array.isArray(data.paid?.keywords) ? data.paid.keywords : [],
          metrics: data.paid?.metrics || { paid_keywords: 0, paid_traffic: 0, paid_traffic_cost: 0 }
        }

        this.lastFetchParams = params
        this.lastFetchTime = Date.now()
        this.saveToStorage()
      } catch (e) {
        this.error = e?.response?.data?.message || e?.message || 'Failed to fetch keywords'
        throw e
      } finally {
        this.loading = false
      }
    }
  }
})


