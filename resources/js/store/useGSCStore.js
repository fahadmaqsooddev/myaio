// src/store/useGSCStore.js
import { defineStore } from "pinia";

const STORAGE_KEY = "gscOverviewData";
const LEGACY_KEYS = ["gscMetrics", "gscRanking", "gscOrganicTrafficDist"];

export const useGSCStore = defineStore("gsc", {
  state: () => ({
    loading: false,
    error: null,

    // API payloads in memory
    metrics: null,
    ranking: { dates: [], positions: [], deltas: [] },
    organicTrafficDist: [],

    // optional flags used by UI
    hasInitialData: false,
    hasInitialRanking: false,
    hasInitialTrafficDist: false,
    dailyKeywordDist: [],
    sitemaps: [],
    sitemapsSummary: null,
    hasInitialSitemaps: false,

    metricsTimeseries: [],
    hasInitialTimeseries: false,
  }),

  actions: {
    // ---- internal helpers ----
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

    loadFromCache() {
      let any = false;

      const bundle = this._readCache();
      if (
        bundle &&
        (bundle.metrics ||
          bundle.ranking ||
          bundle.organicTrafficDist ||
          bundle.dailyKeywordDist ||
          bundle.sitemaps)
      ) {
        if (bundle.metrics) {
          this.metrics = bundle.metrics;
          this.hasInitialData = true;
          any = true;
        }
        if (bundle.ranking) {
          this.ranking = {
            dates: (bundle.ranking.dates || []).map((s) => new Date(s)),
            positions: bundle.ranking.positions || [],
            deltas: bundle.ranking.deltas || [],
          };
          this.hasInitialRanking = !!this.ranking.dates.length;
          any = true;
        }
        if (Array.isArray(bundle.organicTrafficDist)) {
          this.organicTrafficDist = bundle.organicTrafficDist;
          this.hasInitialTrafficDist = !!this.organicTrafficDist.length;
          any = true;
        }

        if (Array.isArray(bundle.dailyKeywordDist)) {
          this.dailyKeywordDist = bundle.dailyKeywordDist;
          any = true;
        }

        if (Array.isArray(bundle.sitemaps)) {
          this.sitemaps = bundle.sitemaps;
          this.sitemapsSummary = bundle.sitemapsSummary || null;
          this.hasInitialSitemaps = !!this.sitemaps.length;
          any = true;
        }

        if (Array.isArray(bundle.metricsTimeseries)) {
          this.metricsTimeseries = bundle.metricsTimeseries;
          this.hasInitialTimeseries = !!this.metricsTimeseries.length;
          any = true;
        }

        LEGACY_KEYS.forEach((k) => localStorage.removeItem(k));
        return any;
      }

      let migrated = {};
      try {
        const m = localStorage.getItem("gscMetrics");
        if (m) {
          this.metrics = JSON.parse(m);
          this.hasInitialData = true;
          migrated.metrics = this.metrics;
          any = true;
        }
      } catch {}
      // ranking (dates stored as ISO strings)
      try {
        const r = localStorage.getItem("gscRanking");
        if (r) {
          const parsed = JSON.parse(r);
          this.ranking = {
            dates: (parsed?.dates || []).map((s) => new Date(s)),
            positions: parsed?.positions || [],
            deltas: parsed?.deltas || [],
          };
          this.hasInitialRanking = !!this.ranking.dates.length;
          migrated.ranking = {
            dates: parsed?.dates || [],
            positions: parsed?.positions || [],
            deltas: parsed?.deltas || [],
          };
          any = true;
        }
      } catch {}
      // organic traffic dist
      try {
        const d = localStorage.getItem("gscOrganicTrafficDist");
        if (d) {
          this.organicTrafficDist = JSON.parse(d) || [];
          this.hasInitialTrafficDist = !!this.organicTrafficDist.length;
          migrated.organicTrafficDist = this.organicTrafficDist;
          any = true;
        }
      } catch {}

      if (any) {
        // write the consolidated bundle and remove old keys
        this._writeCache(migrated);
        LEGACY_KEYS.forEach((k) => localStorage.removeItem(k));
      }
      return any;
    },

    // ---- setters (each also updates the single cache key) ----
    setLoading(v) {
      this.loading = v;
    },
    setError(m) {
      this.error = m;
    },

    setMetrics(data) {
      this.metrics = data;
      this.hasInitialData = true;
      this._writeCache({ metrics: data });
    },

    setDailyKeywordDistribution(list) {
      this.dailyKeywordDist = Array.isArray(list) ? list : [];
      this._writeCache({ dailyKeywordDist: this.dailyKeywordDist });
    },

    setRanking(series) {
      // store Dates in-memory, ISO strings in cache
      const safe = {
        dates: (series?.dates || []).map((d) =>
          typeof d === "string" ? d : new Date(d).toISOString().slice(0, 10)
        ),
        positions: series?.positions || [],
        deltas: series?.deltas || [],
      };
      this.ranking = {
        dates: safe.dates.map((s) => new Date(s)),
        positions: safe.positions,
        deltas: safe.deltas,
      };
      this.hasInitialRanking = !!this.ranking.dates.length;
      this._writeCache({ ranking: safe });
    },

    setOrganicTrafficDist(list) {
      this.organicTrafficDist = Array.isArray(list) ? list : [];
      this.hasInitialTrafficDist = !!this.organicTrafficDist.length;
      this._writeCache({ organicTrafficDist: this.organicTrafficDist });
    },

    setSitemaps(list, summary = null) {
      this.sitemaps = Array.isArray(list) ? list : [];
      this.sitemapsSummary = summary || null;
      this.hasInitialSitemaps = !!this.sitemaps.length;
      this._writeCache({
        sitemaps: this.sitemaps,
        sitemapsSummary: this.sitemapsSummary,
      });
    },

    setMetricsTimeseries(data) {
      this.metricsTimeseries = Array.isArray(data) ? data : [];
      this.hasInitialTimeseries = !!this.metricsTimeseries.length;
      this._writeCache({ metricsTimeseries: this.metricsTimeseries });
    },
  },

  getters: {
    // ---- Backlink Metrics ----
    domainRank: (s) => s.metrics?.data?.backlink_metrics?.domain_rank,
    referringDomains: (s) =>
      s.metrics?.data?.backlink_metrics?.referring_domains,
    totalBacklinks: (s) => s.metrics?.data?.backlink_metrics?.total_backlinks,

    // ---- Organic ----
    keywords: (s) => s.metrics?.data?.organic?.keywords,
    traffic: (s) => s.metrics?.data?.organic?.traffic,
    impressions: (s) => s.metrics?.data?.organic?.impressions,
    ctr: (s) => s.metrics?.data?.organic?.ctr,
    avgPosition: (s) => s.metrics?.data?.organic?.avg_position,

    // ---- Growth ----
    keywordsChange: (s) => s.metrics?.data?.growth?.keywords_change,
    trafficChange: (s) => s.metrics?.data?.growth?.traffic_change,
    impressionsChange: (s) => s.metrics?.data?.growth?.impressions_change,

    // ---- Positions ----
    position1: (s) => s.metrics?.data?.positions?.position_1,
    position2_3: (s) => s.metrics?.data?.positions?.position_2_3,
    position4_10: (s) => s.metrics?.data?.positions?.position_4_10,
    position11_20: (s) => s.metrics?.data?.positions?.position_11_20,
    position21_50: (s) => s.metrics?.data?.positions?.position_21_50,
    position51_100: (s) => s.metrics?.data?.positions?.position_51_100,
    improved: (s) => s.metrics?.data?.positions?.improved,
    declined: (s) => s.metrics?.data?.positions?.declined,

    // ---- Metadata ----
    fetchedAt: (s) => s.metrics?.metadata?.fetched_at || null,
    siteUrl: (s) => s.metrics?.metadata?.site_url || "",
    country: (s) => s.metrics?.metadata?.country || "global",
    dateRange: (s) => s.metrics?.metadata?.date_range || {},

    // convenient
    rankingSeries: (s) => s.ranking,
    organicTrafficDistribution: (s) => s.organicTrafficDist,
    dailyKeywordDistribution: (s) => s.dailyKeywordDist || [],

    sitemapsList: (s) => s.sitemaps,
    sitemapsSummary: (s) => s.sitemapsSummary,

    timeseriesData: (s) => s.metricsTimeseries || [],
  },
});
