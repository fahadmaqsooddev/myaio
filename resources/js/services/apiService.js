// src/services/apiService.js

import axiosInstance from "../plugins/axios";
import endpoints from "./endpoints";

const apiService = {
  //AUTH
  login: (formData) => axiosInstance.post(endpoints.auth.login, formData),
  logout: () => axiosInstance.post(endpoints.auth.logout),
  paymentPlans: () => axiosInstance.get(endpoints.auth.paymentPlans),
  subscribePlans: (payload) =>
    axiosInstance.post(endpoints.auth.subscribePlan, payload),

  //MY AIO & ADUIT
  fetchPageExplorer: (projectId) =>
    axiosInstance.post(endpoints.audit.pageExplorer, { projectId }),
  fetchAuditedSites: (projectId, projectUrl) =>
    axiosInstance.post(endpoints.audit.auditedSites, {
      url: projectUrl,
      project_id: projectId,
    }),
  fetchSeoIssues: (projectId, type) =>
    axiosInstance.post(endpoints.seo.issues, { projectId, type }),

  fetchTwitterCard: (projectId, type) =>
    axiosInstance.post(endpoints.seo.twitterCard, {
      projectId,
      type,
    }),

  fetchOpenGraph: (projectId, subtype) =>
    axiosInstance.post(endpoints.seo.openGraph, { projectId, type: subtype }),
  deployOpenGraphFix(payload) {
    return axiosInstance.post(endpoints.seo.openGraphFix, payload);
  },
  deployFix(payload) {
    return axiosInstance.post(endpoints.seo.deployFix, payload);
  },
  checkColonicalLinks(projectId) {
    return axiosInstance.post(endpoints.seo.colonicalLinks, { projectId });
  },
  fetchLiveMonitoring(projectUrl) {
    return axiosInstance.post(endpoints.audit.liveMonitoring, {
      url: projectUrl,
    });
  },
  fetchOverviewData(projectId) {
    return axiosInstance.post(endpoints.seo.overview, { projectId });
  },
  fetchTotalPages(projectId) {
    return axiosInstance.post(endpoints.seo.totalpages, { projectId });
  },
  addPageIndex(payload) {
    return axiosInstance.post(endpoints.seo.pageindex, payload);
  },
  checkIndexStatus(payload) {
    return axiosInstance.post(endpoints.seo.checkIndexStatus, payload);
  },
  fetchSchemeMarkup(projectUrl) {
    return axiosInstance.post(endpoints.seo.schemaMarkup, {
      projectUrl: projectUrl,
    });
  },
  createHeatMap(payload) {
    return axiosInstance.post(
      endpoints.gbpGalactic.createHeatMapReport,
      payload
    );
  },
  getHeatMapReport(id) {
    return axiosInstance.get(endpoints.gbpGalactic.getHeatMapReport(id));
  },
  getPointCompetitors(payload) {
    return axiosInstance.post(endpoints.gbpGalactic.pointCompetitors, payload);
  },
  getHeatmapKeywords(profileId) {
    return axiosInstance.get(
      endpoints.gbpGalactic.listProfileKeywords(profileId)
    );
  },
  getCompetitorDetails(payload) {
    return axiosInstance.post(
      endpoints.gbpGalactic.getCompetitorDetails,
      payload
    );
  },
  getSiteMetricsOverview(website, targetKeyword) {
    return axiosInstance.post(endpoints.audit.siteMetricsOverview,{website, targetKeyword});
  },
  recrawlSite(projectId) {
    return axiosInstance.post(endpoints.seo.recrawlSite(projectId));
  },
  regenerateFix(payload) {
    return axiosInstance.post(endpoints.seo.regenerateFix, payload);
  },
  websiteAnalytics(payload) {
    return axiosInstance.post(endpoints.seo.websiteAnalytics, payload);
  },
  holisticSeo(payload) {
    return axiosInstance.post(endpoints.seo.holisticSeo, payload);
  },

  getGSCAuthUrl: () =>
    axiosInstance.get(endpoints.google.gscAuthUrl, {
      params: { redirect_context: "home" },
    }),
  connectGoogleBusiness: () => axiosInstance.get(endpoints.google.gbpRedirect),
  getGBPAccessToken: (userId) =>
    axiosInstance.get(endpoints.google.gbpAccess(userId)),
};

export default apiService;
