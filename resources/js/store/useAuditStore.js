// /src/store/useAuditStore.js
import { defineStore } from "pinia";

export const useAuditStore = defineStore("audit", {
  state: () => ({
    auditedSite: null,
    loading: false,
    error: null,
  }),
  actions: {
    setAuditData(data) {
      this.auditedSite = data;
      localStorage.setItem("auditedSite", JSON.stringify(this.auditedSite));
    },
    loadFromCache() {
      const cached = localStorage.getItem("auditedSite");
      if (cached) this.auditedSite = JSON.parse(cached);
    },
    setLoading(v) { this.loading = v; },
    setError(e) { this.error = e; },
  },
  getters: {
    // latest value from grouped_pages_counts
    totalPages: (state) => {
      const obj = state.auditedSite?.grouped_pages_counts || {};
      const keys = Object.keys(obj);
      if (!keys.length) return 0;
      // take the latest date key
      const latestKey = keys.sort((a,b)=> new Date(a) - new Date(b)).at(-1);
      return Number(obj[latestKey] ?? 0);
    },
    // latest value from grouped_issues_counts
    totalIssues: (state) => {
      const obj = state.auditedSite?.grouped_issues_counts || {};
      const keys = Object.keys(obj);
      if (!keys.length) return 0;
      const latestKey = keys.sort((a,b)=> new Date(a) - new Date(b)).at(-1);
      return Number(obj[latestKey] ?? 0);
    },
    // site health history and latest
    siteHealthHistory: (state) => state.auditedSite?.site_health || [],
    recentSiteHealth: (state) => {
      const arr = state.auditedSite?.site_health || [];
      return arr.length ? Number(arr.at(-1).site_health || 0) : 0;
    },
    // for the footer card + chart
    indexPagesCount: (state) => Number(state.auditedSite?.index_pages_count ?? 0),

    // histories for bar charts
    pagesHistory: (state) => state.auditedSite?.grouped_pages_counts || {},
    issuesHistory: (state) => state.auditedSite?.grouped_issues_counts || {},
  },
});
