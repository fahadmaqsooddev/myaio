// src/stores/pageExplorer.js
import { defineStore } from "pinia";

const LS_KEY = "pageExplorerData";
// default TTL: 5 minutes (tweak as needed)
const DEFAULT_TTL_MS = 5 * 60 * 1000;

export const usePageExplorerStore = defineStore("pageExplorer", {
  state: () => ({
    tableData: [],
    crawledCount: 0,
    totalCount: 0,
    loading: false,
    error: null,
    lastFetchedAt: null, // ISO string
  }),

  actions: {
    setLoading(v) {
      this.loading = !!v;
    },
    setError(msg) {
      this.error = msg || null;
    },

    setData(list = [], sourceCount = null) {
      this.tableData = list;
      const count = sourceCount ?? list.length;
      this.crawledCount = count;
      this.totalCount = count;
      this.lastFetchedAt = new Date().toISOString();
      this.persist();
    },

    loadFromCache() {
      const cached = localStorage.getItem(LS_KEY);
      if (!cached) return false;
      try {
        const parsed = JSON.parse(cached);
        this.tableData = Array.isArray(parsed?.tableData) ? parsed.tableData : [];
        this.crawledCount = parsed?.crawledCount || this.tableData.length || 0;
        this.totalCount = parsed?.totalCount || this.tableData.length || 0;
        this.lastFetchedAt = parsed?.lastFetchedAt || null;
        return this.tableData.length > 0;
      } catch {
        return false;
      }
    },

    persist() {
      localStorage.setItem(
        LS_KEY,
        JSON.stringify({
          tableData: this.tableData,
          crawledCount: this.crawledCount,
          totalCount: this.totalCount,
          lastFetchedAt: this.lastFetchedAt,
        })
      );
    },

    clear() {
      this.tableData = [];
      this.crawledCount = 0;
      this.totalCount = 0;
      this.lastFetchedAt = null;
      localStorage.removeItem(LS_KEY);
    },

    // 🔑 check if cache is stale or empty
    shouldFetch(ttlMs = DEFAULT_TTL_MS) {
      if (!this.tableData.length || !this.lastFetchedAt) {
        return true; // no cache
      }
      const age = Date.now() - new Date(this.lastFetchedAt).getTime();
      return age > ttlMs; // fetch only if stale
    },
  },

  getters: {
    hasData: (s) => s.tableData.length > 0,
    isStale: (s) => {
      if (!s.lastFetchedAt) return true;
      const age = Date.now() - new Date(s.lastFetchedAt).getTime();
      return age > DEFAULT_TTL_MS;
    },
  },
});
