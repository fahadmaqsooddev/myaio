// src/store/analytics.js
import { defineStore } from "pinia";
import { handleResponse } from "@/services/responseHandler";
import apiService from "@/services/apiService";

export const useAnalyticsStore = defineStore("reportanalytics", {
  state: () => ({
    websiteAnalytics: null,
    seoScore: null,
    gbpScore: null,
    overview: null,
    stats: [
      { label: "Website Score Overview", value: 0, total: 100, color: "#6739D6" },
      { label: "Flawless Pages", value: 0, total: 0, color: "#2B82F7" },
      { label: "Issues Fixed", value: 0, total: 0, color: "#E10C9A" },
    ],
    pillarSeries: [
      { label: "Content", value: 0 },
      { label: "Authority", value: 0 },
      { label: "Technicals", value: 0 },
      { label: "UX Signals", value: 0 },
    ],
    lastUpdatedAt: null,
    lastRecrawlAt: null,
    loading: false,
  }),

  getters: {
    insights: (state) => {
      if (!state.websiteAnalytics && !state.seoScore && !state.gbpScore) {
        return [];
      }
      return [
        {
          title: "GBP Score",
          text: state.gbpScore || "No GBP score available yet.",
        },
        {
          title: "SEO Score",
          text: state.seoScore || "No SEO score available yet.",
        },
        {
          title: "Website Analysis",
          text: state.websiteAnalytics || "No website analytics available yet.",
        },
      ];
    },
  },

  actions: {
    setLoading(value) {
      this.loading = value;
    },

    clearAnalytics() {
      this.websiteAnalytics = null;
      this.seoScore = null;
      this.gbpScore = null;
      this.stats = [
        { label: "Website Score Overview", value: 0, total: 100, color: "#6739D6" },
        { label: "Flawless Pages", value: 0, total: 0, color: "#2B82F7" },
        { label: "Issues Fixed", value: 0, total: 0, color: "#E10C9A" },
      ];
      this.pillarSeries = [
        { label: "Content", value: 0 },
        { label: "Authority", value: 0 },
        { label: "Technicals", value: 0 },
        { label: "UX Signals", value: 0 },
      ];
      this.lastUpdatedAt = null;
      this.lastRecrawlAt = null;
      this.loading = false;
      this.overview = null;
    },

    // 🚀 Load everything in one place
    async loadAnalytics(projectId, domain) {
      this.setLoading(true);
      try {
        // 1. Get Optimization Score
        const scoreRes = await handleResponse(
          apiService.getSiteMetricsOverview()
        );
        const overallScore = Math.round(
          Number(scoreRes?.data?.overallScore ?? 0)
        );

        // 2. Get Website Overview
        const overviewRes = await handleResponse(
          apiService.fetchOverviewData(projectId)
        );
        const overview = Array.isArray(overviewRes?.data?.data)
          ? overviewRes.data.data[0]
          : overviewRes.data.data;

        // ✅ IMPORTANT: save it in store
        this.overview = overview;

        const totalPages = Number(overview?.total_pages_found ?? 0);
        const crawlerIssues = Number(overview?.crawler_issues_total ?? 0);
        const issuesFixed = Number(overview?.issues_fixed ?? 0);
        const flawlessPages = Number(overview?.healthy_pages ?? 0);

        const lastRecrawl = overview?.previous_crawl ?? null;
        this.lastRecrawlAt = lastRecrawl
          ? new Date(lastRecrawl).toISOString()
          : null;

        this.stats = [
          {
            label: "Website Score Overview",
            value: overallScore,
            total: 100,
            color: "#6739D6",
          },
          {
            label: "Flawless Pages",
            value: flawlessPages,
            total: totalPages,
            color: "#2B82F7",
          },
          {
            label: "Issues Fixed",
            value: issuesFixed,
            total: crawlerIssues,
            color: "#E10C9A",
          },
        ];

        // 3. Get SEO Pillars
        const pillarRes = await handleResponse(
          apiService.holisticSeo({ domain })
        );
        this.pillarSeries = [
          { label: "Content", value: pillarRes?.data?.pillars?.content ?? 0 },
          {
            label: "Authority",
            value: pillarRes?.data?.pillars?.authority ?? 0,
          },
          {
            label: "Technicals",
            value: pillarRes?.data?.pillars?.technicals ?? 0,
          },
          {
            label: "UX Signals",
            value: pillarRes?.data?.pillars?.ux_signals ?? 0,
          },
        ];

        console.log("pillarRes-->", pillarRes);

        // 4. Get Website Analytics Summary
        const payload = {
          opt_score: overallScore,
          healthy_pages: flawlessPages,
          crawler_issues_total: crawlerIssues,
          issues_fixed: issuesFixed,
          total_pages_found: totalPages,
          content: pillarRes?.data?.pillars?.content ?? 0,
          authority: pillarRes?.data?.pillars?.authority ?? 0,
          technicals: pillarRes?.data?.pillars?.technicals ?? 0,
          ux_signals: pillarRes?.data?.pillars?.ux_signals ?? 0,
        };

        const analyticsRes = await handleResponse(
          apiService.websiteAnalytics(payload)
        );
        this.websiteAnalytics =
          analyticsRes?.data?.data?.website_analytics ?? null;
        this.seoScore = analyticsRes?.data?.data?.seo_score ?? null;
        this.gbpScore = analyticsRes?.data?.data?.gbp_score ?? null;

        this.lastUpdatedAt = new Date().toISOString();
      } catch (error) {
        console.error("❌ Analytics load error:", error);
      } finally {
        this.setLoading(false);
      }
    },
  },
});
