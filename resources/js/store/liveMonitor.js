// stores/liveMonitoring.js
import { defineStore } from "pinia";

const LS_KEY = "liveMonitoring";

export const useLiveMonitoringStore = defineStore("liveMonitoring", {
  state: () => ({
    alerts: [], // array of { id, type, message, detected, affected, urls, reverted }
    meta: {
      site: "",
      baseline: false,
      sources: {},
    },
    lastFetchedAt: null, // ISO timestamp

    loading: false,
    error: null,
  }),

  actions: {
    // One-shot setter for the whole API payload: { message, data, meta }
    setMonitoringData(payload) {
      const list = Array.isArray(payload?.data) ? payload.data : [];
      const meta = payload?.meta || {};

      this.alerts = list;
      this.meta = {
        site: meta.site || "",
        baseline: !!meta.baseline,
        sources: meta.sources || {},
      };
      this.lastFetchedAt = new Date().toISOString();

      localStorage.setItem(
        LS_KEY,
        JSON.stringify({
          alerts: this.alerts,
          meta: this.meta,
          lastFetchedAt: this.lastFetchedAt,
        })
      );
    },

    setAlerts(list) {
      this.alerts = Array.isArray(list) ? list : [];
      this.persist();
    },

    setMeta(meta = {}) {
      this.meta = {
        site: meta.site || "",
        baseline: !!meta.baseline,
        sources: meta.sources || {},
      };
      this.persist();
    },

    loadFromCache() {
      const cached = localStorage.getItem(LS_KEY);
      if (!cached) return;
      try {
        const parsed = JSON.parse(cached);
        this.alerts = Array.isArray(parsed?.alerts) ? parsed.alerts : [];
        this.meta = parsed?.meta || { site: "", baseline: false, sources: {} };
        this.lastFetchedAt = parsed?.lastFetchedAt || null;
      } catch {
        // ignore bad cache
      }
    },

    clear() {
      this.alerts = [];
      this.meta = { site: "", baseline: false, sources: {} };
      this.lastFetchedAt = null;
      localStorage.removeItem(LS_KEY);
    },

    setLoading(value) {
      this.loading = !!value;
    },

    setError(msg) {
      this.error = msg || null;
    },

    persist() {
      localStorage.setItem(
        LS_KEY,
        JSON.stringify({
          alerts: this.alerts,
          meta: this.meta,
          lastFetchedAt: this.lastFetchedAt,
        })
      );
    },
  },

  getters: {
    totalAlerts: (state) => state.alerts.length,

    alertsSorted: (state) =>
      [...state.alerts].sort((a, b) => {
        const da = new Date(a?.detected || 0).getTime();
        const db = new Date(b?.detected || 0).getTime();
        return db - da; // newest first
      }),

    countByType: (state) =>
      state.alerts.reduce((acc, a) => {
        acc[a.type] = (acc[a.type] || 0) + 1;
        return acc;
      }, {}),

    alertsByType: (state) =>
      state.alerts.reduce((acc, a) => {
        (acc[a.type] = acc[a.type] || []).push(a);
        return acc;
      }, {}),
  },
});
