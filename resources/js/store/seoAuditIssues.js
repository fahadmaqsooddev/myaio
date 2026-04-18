import { defineStore } from 'pinia'

const STORAGE_KEY = 'seo_audit_issues_cache'

export const useSeoAuditIssuesStore = defineStore('seoAuditIssues', {
  state: () => ({
    lastAuditUrl: '',
    lastAuditData: null,
    lastFetchedAt: null,
  }),
  getters: {
    hasData: (state) => !!state.lastAuditData,
  },
  actions: {
    loadFromLocalStorage() {
      try {
        const raw = localStorage.getItem(STORAGE_KEY)
        if (!raw) return
        const parsed = JSON.parse(raw)
        this.lastAuditUrl = parsed.lastAuditUrl || ''
        this.lastAuditData = parsed.lastAuditData || null
        this.lastFetchedAt = parsed.lastFetchedAt || null
      } catch (e) {
        // ignore JSON errors
      }
    },
    persist() {
      try {
        const payload = JSON.stringify({
          lastAuditUrl: this.lastAuditUrl,
          lastAuditData: this.lastAuditData,
          lastFetchedAt: this.lastFetchedAt,
        })
        localStorage.setItem(STORAGE_KEY, payload)
      } catch (e) {
        // ignore quota errors
      }
    },
    setAudit(data, url) {
      this.lastAuditUrl = url || this.lastAuditUrl
      this.lastAuditData = data
      this.lastFetchedAt = Date.now()
      this.persist()
    },
    clear() {
      this.lastAuditUrl = ''
      this.lastAuditData = null
      this.lastFetchedAt = null
      try { localStorage.removeItem(STORAGE_KEY) } catch (e) {}
    }
  }
})


