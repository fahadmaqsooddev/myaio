// src/store/useGSCKeywordsStore.js
import { defineStore } from "pinia";

const STORAGE_KEY = "gscKeywordsData";

export const useGSCKeywordsStore = defineStore("gscKeywords", {
  state: () => ({
    kphSeries: {
      labels: [],
      highest: [],
      hyperTraffic: [],
      traffic: [],
      striking: [],
      developmental: [],
      deepTraffic: [],
      totals: [],
    },
    movementSeries: {
      labels: [],
      new: [],
      improved: [],
      lost: [],
      declined: [],
      stable: [],
    },
    keywords: [],

    movementDetails: {
      new: [],
      improved: [],
      declined: [],
      lost: [],
    },

    movementCounts: { new: 0, improved: 0, declined: 0, lost: 0 },

    keywordSummary: {
      total: 0,
      top3: 0,
      traffic: null,
    },

    apiPayloads: {
     keywords: null,        
     movementDetails: null,  
    },
  }),

  actions: {
    _readCache() {
      try {
        const raw = localStorage.getItem(STORAGE_KEY);
        return raw ? JSON.parse(raw) : {};
      } catch {
        localStorage.removeItem(STORAGE_KEY);
        return {};
      }
    },

    _writeCache(patch) {
      const current = this._readCache();
      const next = {
        ...current,
        ...patch,
        updatedAt: new Date().toISOString(),
      };
      localStorage.setItem(STORAGE_KEY, JSON.stringify(next));
    },

    // src/store/useGSCKeywordsStore.js
    loadFromCache() {
      const b = this._readCache();

      const hadAny = !!(
        b?.kphSeries ||
        b?.movementSeries ||
        b?.keywords ||
        b?.movementDetails ||
        b?.movementCounts ||
        b?.keywordSummary
      );

      this.$patch((state) => {
        if (b?.kphSeries) state.kphSeries = b.kphSeries;
        if (b?.movementSeries) state.movementSeries = b.movementSeries;
        if (b?.keywords) state.keywords = b.keywords;

        if (b?.movementDetails) {
          state.movementDetails = {
            new: [],
            improved: [],
            declined: [],
            lost: [],
            ...b.movementDetails,
          };
        }
        if (b?.movementCounts) {
          state.movementCounts = {
            new: 0,
            improved: 0,
            declined: 0,
            lost: 0,
            ...b.movementCounts,
          };
        }
        if (b?.keywordSummary) {
          state.keywordSummary = {
            total: 0,
            top3: 0,
            traffic: null,
            ...b.keywordSummary,
          };
        }
        if (b?.apiPayloads) state.apiPayloads = b.apiPayloads;
      });

      return hadAny;
    },
    saveKPH(series) {
      this.kphSeries = { ...series };
      this._writeCache({ kphSeries: this.kphSeries });
    },

    saveMovements(series) {
      this.movementSeries = { ...series };
      this._writeCache({ movementSeries: this.movementSeries });
    },

    saveMovementDetails(details, counts) {
      this.movementDetails = {
        new: Array.isArray(details?.new) ? details.new : [],
        improved: Array.isArray(details?.improved) ? details.improved : [],
        declined: Array.isArray(details?.declined) ? details.declined : [],
        lost: Array.isArray(details?.lost) ? details.lost : [],
      };
      this.movementCounts = {
        new: Number(counts?.new) || this.movementDetails.new.length,
        improved:
          Number(counts?.improved) || this.movementDetails.improved.length,
        declined:
          Number(counts?.declined) || this.movementDetails.declined.length,
        lost: Number(counts?.lost) || this.movementDetails.lost.length,
      };
      this._writeCache({
        movementDetails: this.movementDetails,
        movementCounts: this.movementCounts,
      });
    },

    saveKeywords(list) {
      this.keywords = Array.isArray(list) ? list : [];
      this._writeCache({ keywords: this.keywords });
    },

    saveKeywordSummary(summary) {
      const safe = {
        total: Number(summary?.total) || 0,
        top3: Number(summary?.top3) || 0,
        traffic:
          summary?.traffic === null || summary?.traffic === undefined
            ? null
            : Number(summary.traffic),
      };
      this.keywordSummary = safe;
      this._writeCache({ keywordSummary: safe });
    },

      saveApiPayload(which, payload) {
     if (!['keywords', 'movementDetails'].includes(which)) return;
     const entry = {
       payload: JSON.parse(JSON.stringify(payload || {})), 
       at: new Date().toISOString(),
     };
     this.apiPayloads = { ...this.apiPayloads, [which]: entry };
     this._writeCache({ apiPayloads: this.apiPayloads });
   },

    clearCache() {
      localStorage.removeItem(STORAGE_KEY);
      this.apiPayloads = { keywords: null, movementDetails: null };
    },
  },

  getters: {
    totalKeywords: (s) => s.keywordSummary.total || 0,
    keywordsTop3: (s) => s.keywordSummary.top3 || 0,
    trafficClicks: (s) => s.keywordSummary.traffic,
    lastKeywordsPayload: (s) => s.apiPayloads.keywords?.payload || null,
    lastMovementDetailsPayload: (s) => s.apiPayloads.movementDetails?.payload || null,
  },
});
