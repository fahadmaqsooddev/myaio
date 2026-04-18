// src/store/useGSCPagesStore.js
import { defineStore } from "pinia";

export const useGSCPagesStore = defineStore("gscPages", {
  state: () => ({
    pagesData: [],
    chartData: [],
    loading: false,
    error: null,
    hasInitialData: false,

    totalPages: 0,
    currentPage: 1,
    limit: 50,
    totalPagesCount: 0,

    lastFetchParams: null,

    useClientPaging: true,
    uiPageSize: 10,

    lastFetchParams: null,
  }),

  actions: {
    setPagesData(data, metadata = {}) {
      this.pagesData = Array.isArray(data) ? data : [];
      this.totalPages = metadata.totalPages ?? this.pagesData.length;
      if (this.useClientPaging) {
        this.totalPagesCount = Math.max(
          1,
          Math.ceil((this.totalPages || 0) / (this.uiPageSize || 10))
        );
      } else {
        this.totalPagesCount =
          metadata.totalPagesCount ??
          Math.ceil((this.totalPages || 0) / (this.limit || 50));
      }
      if (this.currentPage > this.totalPagesCount)
        this.currentPage = this.totalPagesCount || 1;

      this.hasInitialData = this.pagesData.length > 0;

      this.chartData = this.pagesData.map((page) => ({
        position: page.avg_position,
        impressions: page.impressions,
        clicks: page.top_keyword?.clicks ?? 0,
        ctr: page.ctr,
        keywordImpressions: page.top_keyword?.impressions ?? 0,
        url: page.page,
        category: this.getPositionCategory(page.avg_position),
        color: this.getColorByPosition(page.avg_position),
        keyword: page.top_keyword?.query || "-",
      }));

      this.cacheData();
    },

    setLoading(value) {
      this.loading = !!value;
    },

    setLastFetchParams(params) {
      this.lastFetchParams = JSON.parse(JSON.stringify(params || {}));
      this._writeCache({ lastFetchParams: this.lastFetchParams });
    },
    
    setError(message) {
      this.error = message || null;
    },

    setCurrentPage(page) {
      const p = Number(page) || 1;
      const max = this.totalPagesCount || 1;
      this.currentPage = p < 1 ? 1 : p > max ? max : p;
    },

    setLastFetchParams(params) {
      this.lastFetchParams = { ...params };
      if (params?.page) this.currentPage = params.page;
      if (params?.limit) this.limit = params.limit;
      this.cacheData();
    },

    setUiPageSize(size = 10) {
      this.uiPageSize = Number(size) || 10;
      if (this.useClientPaging) {
        this.totalPagesCount = Math.max(
          1,
          Math.ceil((this.totalPages || 0) / (this.uiPageSize || 10))
        );
        if (this.currentPage > this.totalPagesCount)
          this.currentPage = this.totalPagesCount;
      }
      this.cacheData();
    },

    clearData() {
      this.pagesData = [];
      this.chartData = [];
      this.totalPages = 0;
      this.totalPagesCount = 0;
      this.hasInitialData = false;
      this.currentPage = 1;
      this.lastFetchParams = null;
      localStorage.removeItem("gscPagesData");
    },

    // ----- cache helpers -----
    cacheData() {
      const cacheData = {
        pagesData: this.pagesData,
        chartData: this.chartData,
        totalPages: this.totalPages,
        totalPagesCount: this.totalPagesCount,
        lastFetchParams: this.lastFetchParams,
        currentPage: this.currentPage,
        limit: this.limit,
        cachedAt: new Date().toISOString(),
        useClientPaging: this.useClientPaging,
        uiPageSize: this.uiPageSize,
        cachedAt: new Date().toISOString(),
      };
      try {
        localStorage.setItem("gscPagesData", JSON.stringify(cacheData));
      } catch (e) {}
    },

    loadFromCache() {
      const raw = localStorage.getItem("gscPagesData");
      if (!raw) return false;
      try {
        const data = JSON.parse(raw);
        this.pagesData = data.pagesData || [];
        this.chartData = data.chartData || [];
        this.totalPages = data.totalPages || 0;
        this.totalPagesCount = data.totalPagesCount || 0;
        this.lastFetchParams = data.lastFetchParams || null;
        this.currentPage = data.currentPage || 1;
        this.limit = data.limit || this.limit;
        this.useClientPaging = data.useClientPaging ?? true;
        this.uiPageSize = data.uiPageSize || 10;
        if (this.useClientPaging) {
          this.totalPagesCount = Math.max(
            1,
            Math.ceil((this.totalPages || 0) / (this.uiPageSize || 10))
          );
          if (this.currentPage > this.totalPagesCount)
            this.currentPage = this.totalPagesCount;
        }

        this.hasInitialData = this.pagesData.length > 0;
        return this.hasInitialData;
      } catch (err) {
        console.error("Error parsing cached GSC Pages data:", err);
        localStorage.removeItem("gscPagesData");
        return false;
      }
    },

    // ----- utilities for display -----
    getPositionCategory(position) {
      if (position <= 15) return "Amazing";
      if (position <= 30) return "Good Enough";
      if (position <= 41) return "Almost There";
      return "Very Bad";
    },

    getColorByPosition(position) {
      if (position <= 15) return "#10B981";
      if (position <= 30) return "#F59E0B";
      if (position <= 41) return "#F97316";
      return "#EF4444";
    },
  },

  getters: {
    pagesList: (state) => state.pagesData,
    chartDataList: (state) => state.chartData,
    isLoading: (state) => state.loading,
    hasError: (state) => !!state.error,
    errorMessage: (state) => state.error,
    page1Count: (state) =>
      state.pagesData.filter((p) => p.avg_position <= 10).length,

    paginatedPagesList(state) {
      if (!state.useClientPaging) return state.pagesData;
      const size = state.uiPageSize || 10;
      const start = (state.currentPage - 1) * size;
      const end = start + size;
      return state.pagesData.slice(start, end);
    },

    fromIndex(state) {
      if (!state.totalPages) return 0;
      const size = state.uiPageSize || 10;
      return (state.currentPage - 1) * size + 1;
    },
    toIndex(state) {
      if (!state.totalPages) return 0;
      const size = state.uiPageSize || 10;
      return Math.min(state.currentPage * size, state.totalPages);
    },

    cachedAt() {
      const cached = localStorage.getItem("gscPagesData");
      if (!cached) return null;
      try {
        const data = JSON.parse(cached);
        return data.cachedAt || null;
      } catch {
        return null;
      }
    },

    formattedCachedAt() {
      const cached = localStorage.getItem("gscPagesData");
      if (!cached) return "Never";
      try {
        const data = JSON.parse(cached);
        if (!data.cachedAt) return "Never";
        const cacheTime = new Date(data.cachedAt);
        const now = new Date();
        const diffInMinutes = Math.floor((now - cacheTime) / (1000 * 60));
        if (diffInMinutes < 1) return "Just now";
        if (diffInMinutes < 60) return `${diffInMinutes} min ago`;
        if (diffInMinutes < 1440)
          return `${Math.floor(diffInMinutes / 60)} hours ago`;
        return `${Math.floor(diffInMinutes / 1440)} days ago`;
      } catch {
        return "Never";
      }
    },
  },
});
