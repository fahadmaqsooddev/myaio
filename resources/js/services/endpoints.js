// src/services/endpoints.js

const endpoints = {
  //Auth
  auth: {
    login: "/login",
    logout: "/logout",
    paymentPlans: "/payment-plans",
    subscribePlan:'/checkout/subscribe'
  },

  //MY AIO & ADUIT
  audit: {
    pageExplorer: "/audit/page-explorer",
    auditedSites: "/all-audits/audited-sites",
    liveMonitoring: "/audit/live-monitoring",
    siteMetricsOverview: "/site-metrics/overview",
  },
  seo: {
    issues: "/seo-issues",
    twitterCard: "/seo-twitter-card",
    openGraph: "/seo-open-graph",
    openGraphFix: "/seo-additional-issue-fix",
    deployFix: "/seo-issues-fixes",
    colonicalLinks: "seo-audit/check-non-canonical-links",
    overview: "/seo/overview",
    totalpages: "/seo-total-pages",
    pageindex: "/seo-page-index",
    checkIndexStatus:'/check-index-pages-status',
    schemaMarkup: "/seo-markup",
    recrawlSite: (projectId) => `projects/${projectId}/calculate-seo-score`,
    regenerateFix: "/issue-text-regenrate",
    websiteAnalytics: "/website_analytics",
    holisticSeo: "/site-metrics/holistic-seo",
  },
  gbpGalactic: {
    createHeatMapReport: "/seo-heatmap/create-report",
    getHeatMapReport: (id) => `/seo-heatmap/keywords/${id}/heatmap`,
    pointCompetitors: "/gbp/point-competitors",
    getCompetitorDetails: "/seo-heatmap/competitor-details",
    listProfileKeywords: (profileId) => `/seo-heatmap/profile/${profileId}/keywords`
  },
  google: {
    gscAuthUrl: "/gsc/auth-url",
    gbpRedirect: "/oauth/google/redirect/home",
    gbpAccess: (userId) => `/gbp/get-access/${userId}`,
  },
};

export default endpoints;
