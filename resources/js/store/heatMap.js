import { defineStore } from "pinia";

const STORAGE_KEY = "heatmap_reports_v1";

export const useHeatmapStore = defineStore("heatmap", {
  state: () => ({
    reports: [],
    lastCreated: null,
  }),

  getters: {
    rows: (state) =>
      state.reports.map((r) => {
        const report_id = String(r.report_id ?? r.__meta?.report_id ?? "");
        const keyword = r.keyword ?? r.keywords?.[0]?.keyword ?? "";
        const avgRank = r.__meta?.avg_rank ?? "NR";

        return {
          report_id,
          business: r.business_name || r.__meta?.business_name || "",
          keyword,
          score: avgRank,
          lastScan: r.__meta?.lastScan || "",
          settings: r.__meta?.settings || "",
          selected: false,
          verified: true,
          url: r.heatmap_data?.grid_url ?? null,
        };
      }),

    getById: (state) => (id) =>
      state.reports.find((r) => String(r.report_id) === String(id)) || null,

    getResultById:
      (state) =>
      (id, kw) => {
        const rep =
          state.reports.find((r) => String(r.report_id) === String(id)) || null;
        if (!rep) return null;
        const keyword = kw || rep.keyword || rep.keywords?.[0]?.keyword;
        return rep?.heatmap_data?.keyword === keyword
          ? rep.heatmap_data
          : null;
      },
  },

  actions: {
    /**
     * Replace the store with the latest report (only 1 kept).
     */
    addReport(resp, meta = {}) {
      const heatmap = resp?.heatmap_data || {};
      const summary = heatmap.summary || {};

      const withMeta = {
        ...resp,
        __meta: {
          ...(resp.__meta || {}),
          ...meta,
          avg_rank: summary?.avg_rank ?? "NR",
          lastScan: heatmap?.start_date?.slice(0, 10) ?? "",
        },
      };

      this.reports = [withMeta]; // ✅ overwrite with latest only
      this.lastCreated = withMeta;

      localStorage.setItem(STORAGE_KEY, JSON.stringify(this.reports));
    },

    clearAll() {
      this.reports = [];
      this.lastCreated = null;
      localStorage.removeItem(STORAGE_KEY);
    },
  },
});
