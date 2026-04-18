import { defineStore } from "pinia";

export const useDashboardScoreStore = defineStore("dashboard", {
  state: () => ({
    // try to load saved object from localStorage, fallback to empty object
    pillars: JSON.parse(localStorage.getItem("pillars") || "{}"),
    overAllScore: JSON.parse(localStorage.getItem("overAllScore") || "null"),
    gscMetricsTimeseries: JSON.parse(localStorage.getItem("gscMetricsTimeseries") || "[]"),
  }),

  getters: {
    // getters are accessed as properties: dashboardStore.getPillars
    getPillars: (state) => state.pillars,
    getOverAllScore: (state) => state.overAllScore,
    getGscMetricsTimeseries: (state) => state.gscMetricsTimeseries,
  },

  actions: {
    // store as an object exactly like API result
    setPillars(payload) {
      this.pillars = {
        content: payload?.content ?? 0,
        authority: payload?.authority ?? 0,
        technicals: payload?.technicals ?? 0,
        ux_signals: payload?.ux_signals ?? 0,
      };
      localStorage.setItem("pillars", JSON.stringify(this.pillars));
    },
    setGscMetricsTimeseries(payload) {
      this.gscMetricsTimeseries = payload;
      localStorage.setItem("gscMetricsTimeseries", JSON.stringify(this.gscMetricsTimeseries));
    },
    setOverWallScore(score){
      this.overAllScore = score
      localStorage.setItem("overAllScore", JSON.stringify(this.overAllScore));
    }
  },
});
