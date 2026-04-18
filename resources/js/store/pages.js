// store/pages.js
import { defineStore } from 'pinia'

export const usePagesStore = defineStore('pages', {
  state: () => ({
    // normalized data for the table
    organic: {
      stats: { total: 0 },
      rows: [], // [{ url, organic_keywords, paid_keywords, traffic, trafficPct }]
    },
    paid: {
      stats: { total: 0 },
      rows: [], // [{ url, paid_keywords, ads_keywords_count, traffic_paid, trafficPct }]
    },

    // request metadata
    lastFetched: null,
    currentDomain: null,
    currentCountry: null,
    currentMonth: null,

    // ui
    isLoading: false,
    error: null,
  }),

  getters: {
    hasValidData: (s) =>
      !!s.lastFetched &&
      !!s.currentDomain &&
      (s.organic.rows.length > 0 || s.paid.rows.length > 0),

    isDataFresh: (s) => {
      if (!s.lastFetched) return false
      const fiveMin = 5 * 60 * 1000
      return new Date(s.lastFetched).getTime() > Date.now() - fiveMin
    },

    lastFetchedFormatted: (s) =>
      s.lastFetched ? new Date(s.lastFetched).toLocaleString() : null,

    shouldRefetchData: (s) => (domain, country, month) =>
      s.currentDomain !== domain ||
      s.currentCountry?.iso2 !== country?.iso2 ||
      s.currentMonth !== month,
  },

  actions: {
    setLoading(v) { this.isLoading = v },
    setError(e) { this.error = e },
    clearError() { this.error = null },

    // MAIN: set data + normalize + persist
    setPagesData(apiData, domain, country, month) {
      const organic = apiData?.organic || {}
      const paid = apiData?.paid || {}

      // build paid lookup by URL for cross-reference in organic rows
      const paidLookup = new Map()
      ;(paid.pages || []).forEach(p => {
        const adsCount = Array.isArray(p.ads_keywords) ? p.ads_keywords.length : 0
        paidLookup.set(p.url, {
          paid_keywords: p.paid_keywords ?? adsCount,
          ads_keywords_count: adsCount,
          traffic_paid: p.traffic_paid ?? 0,
        })
      })

      // normalize organic rows
      const totalOrgTraffic = Number(organic.total_traffic || 0)
      const organicRows = (organic.pages || []).map(p => {
        const match = paidLookup.get(p.url)
        return {
          url: p.url,
          organic_keywords: p.organic_keywords ?? 0,
          paid_keywords: match?.paid_keywords ?? 0, // show paid keywords column in organic tab
          traffic: p.traffic ?? 0,
          trafficPct: totalOrgTraffic > 0 ? (Number(p.traffic || 0) / totalOrgTraffic) * 100 : null,
        }
      })

      // normalize paid rows
      const totalPaidTraffic = Number(paid.total_traffic || 0)
      const paidRows = (paid.pages || []).map(p => {
        const adsCount = Array.isArray(p.ads_keywords) ? p.ads_keywords.length : 0
        return {
          url: p.url,
          paid_keywords: p.paid_keywords ?? adsCount,
          ads_keywords_count: adsCount,
          traffic_paid: p.traffic_paid ?? 0,
          trafficPct: totalPaidTraffic > 0 ? (Number(p.traffic_paid || 0) / totalPaidTraffic) * 100 : null,
        }
      })

      // assign
      this.organic = { stats: { total: organic.count || 0 }, rows: organicRows }
      this.paid = { stats: { total: paid.count || 0 }, rows: paidRows }

      // metadata
      this.currentDomain = domain
      this.currentCountry = country
      this.currentMonth = month ?? null
      this.lastFetched = new Date().toISOString()
      this.error = null

      // persist
      this.saveToLocalStorage()
    },

    saveToLocalStorage() {
      try {
        const payload = {
          organic: this.organic,
          paid: this.paid,
          lastFetched: this.lastFetched,
          currentDomain: this.currentDomain,
          currentCountry: this.currentCountry,
          currentMonth: this.currentMonth,
        }
        localStorage.setItem('pages_data', JSON.stringify(payload))
      } catch (e) {
        console.warn('Failed saving pages_data:', e)
      }
    },

    loadFromLocalStorage() {
      try {
        const raw = localStorage.getItem('pages_data')
        if (!raw) return false
        const data = JSON.parse(raw)
        this.organic = data.organic || { stats: { total: 0 }, rows: [] }
        this.paid = data.paid || { stats: { total: 0 }, rows: [] }
        this.lastFetched = data.lastFetched || null
        this.currentDomain = data.currentDomain || null
        this.currentCountry = data.currentCountry || null
        this.currentMonth = data.currentMonth || null
        return true
      } catch (e) {
        console.warn('Failed loading pages_data:', e)
        return false
      }
    },

    clearData() {
      this.organic = { stats: { total: 0 }, rows: [] }
      this.paid = { stats: { total: 0 }, rows: [] }
      this.lastFetched = null
      this.currentDomain = null
      this.currentCountry = null
      this.currentMonth = null
      this.error = null
      try { localStorage.removeItem('pages_data') } catch {}
    },

    // optional helper if you want to wrap a re-fetch call
    async forceRefresh(fetchFn) {
      this.setLoading(true)
      this.clearError()
      try {
        await fetchFn()
      } catch (e) {
        this.setError(e?.message || 'Failed to refresh')
        throw e
      } finally {
        this.setLoading(false)
      }
    },
  },
})
