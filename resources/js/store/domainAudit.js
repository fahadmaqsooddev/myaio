// stores/domainAudit.js
import { defineStore } from "pinia";

export const useDomainAuditStore = defineStore("domainAudit", {
  state: () => ({
    // Loading and error states
    loading: false,
    error: null,
    isLoadingFromCache: false,

    // Complete API response storage
    rawResponse: null,
    responseHeaders: null,
    responseStatus: null,
    lastFetched: null,
    currentDomainUrl: null,

    // Mapped data for UI consumption
    domainData: {
      icon: "",
      title: "",
      canonicalUrl: "",
      httpsStatus: {
        available: false,
        text: "Not checked",
      },
    },

    sitemapData: {
      title: "XML Sitemaps",
      actionText: "View XML Sitemaps",
      iconBg: "rgba(31, 172, 71, 0.1)",
      iconColor: "rgb(31, 172, 71)",
      available: false,
      canonical: null,
      stats: [],
      files: [],
      checked: [],
    },

    robotsData: {
      title: "Robots.txt",
      actionText: "View Robots.txt",
      iconBg: "rgba(127, 84, 173, 0.1)",
      iconColor: "rgb(127, 84, 173)",
      canonicalUrl: null,
      sitemapReference: null,
      content: null,
    },

    cruxData: {
      title: "Chrome User Experience Report",
      hasData: false,
      noDataMessage:
        "No data available for this domain in the Chrome User Experience Report.",
      icon: null,
    },

    coreWebVitals: null,
    domainIssues: [],
    compliantIssues: [],
    meta: null,

    // Persistent fixed state tracking
    fixedIssues: {}, // { issueId: { fixedAt: timestamp, fixedBy: 'sitemap_api' | 'robots_api' | etc. } }
  }),

  getters: {
    // Cache-related getters
    hasCachedData: (state) => {
      return state.currentDomainUrl && state.rawResponse && state.lastFetched;
    },

    getCacheAge() {
      if (!this.lastFetched) return null;

      const now = new Date();
      const lastFetch = new Date(this.lastFetched);
      const diffMinutes = Math.floor((now - lastFetch) / (1000 * 60));

      if (diffMinutes < 1) return "Just now";
      if (diffMinutes < 60) return `${diffMinutes} minutes ago`;

      const diffHours = Math.floor(diffMinutes / 60);
      if (diffHours < 24) return `${diffHours} hours ago`;

      const diffDays = Math.floor(diffHours / 24);
      return `${diffDays} days ago`;
    },

    // Sitemap-related getters
    sitemapFiles: (state) => state.sitemapData?.files || [],

    totalSitemapUrls: (state) => {
      const urlStat = state.sitemapData?.stats?.find(
        (stat) => stat.label === "Sitemap URLs" || stat.label === "URLs found"
      );
      return urlStat?.value || 0;
    },

    totalSitemaps: (state) => {
      const sitemapStat = state.sitemapData?.stats?.find(
        (stat) => stat.label === "Sitemaps" || stat.label === "Sitemaps found"
      );
      return sitemapStat?.value || 0;
    },

    // CRUX data getters
    hasCruxData: (state) => state.cruxData?.hasData === true,

    // Core Web Vitals formatted for display
    formattedCoreWebVitals: (state) => {
      const vitals = state.coreWebVitals;
      if (!vitals) return [];

      const metrics = [];

      if (vitals.cumulative_layout_shift) {
        metrics.push({
          name: "Cumulative Layout Shift",
          value: vitals.cumulative_layout_shift.display,
          rawValue: vitals.cumulative_layout_shift.value,
          type: "cls",
        });
      }

      if (vitals.first_contentful_paint) {
        metrics.push({
          name: "First Contentful Paint",
          value: vitals.first_contentful_paint.display,
          rawValue: vitals.first_contentful_paint.value_ms,
          type: "fcp",
        });
      }

      if (vitals.largest_contentful_paint) {
        metrics.push({
          name: "Largest Contentful Paint",
          value: vitals.largest_contentful_paint.display,
          rawValue: vitals.largest_contentful_paint.value_ms,
          type: "lcp",
        });
      }

      if (vitals.total_blocking_time) {
        metrics.push({
          name: "Total Blocking Time",
          value: vitals.total_blocking_time.display,
          rawValue: vitals.total_blocking_time.value_ms,
          type: "tbt",
        });
      }

      if (vitals.speed_index) {
        metrics.push({
          name: "Speed Index",
          value: vitals.speed_index.display,
          rawValue: vitals.speed_index.value_ms,
          type: "si",
        });
      }

      return metrics;
    },

    // Issues and compliance getters
    totalIssuesCount: (state) => {
      return state.domainIssues.reduce(
        (total, issue) => total + (issue.count || 0),
        0
      );
    },

    totalCompliantCount: (state) => {
      return state.compliantIssues.length;
    },

    // Check if Core Web Vitals passed
    coreWebVitalsPassed: (state, getters) => {
      const metrics = getters.formattedCoreWebVitals;
      if (metrics.length === 0) return null;

      // Check if any critical metrics are failing
      return !metrics.some((metric) => {
        const status = state.getVitalStatus(metric.type, metric.rawValue);
        return status === "Bad" || status === "Poor";
      });
    },

    // API source URLs
    apiSources: (state) => state.meta?.sources || {},
  },

  actions: {
    // NEW: Cache management methods
    getCacheKey(domainUrl) {
      return `domain_audit_${domainUrl.replace(/[^a-zA-Z0-9]/g, "_")}`;
    },

    saveToCache(domainUrl, data) {
      try {
        const cacheKey = this.getCacheKey(domainUrl);
        const cacheData = {
          ...data,
          cachedAt: new Date().toISOString(),
          domainUrl: domainUrl,
        };

        localStorage.setItem(cacheKey, JSON.stringify(cacheData));
        console.log("Data saved to cache for:", domainUrl);
      } catch (error) {
        console.warn("Failed to save to localStorage:", error);
      }
    },

    loadFromCache(domainUrl) {
      try {
        const cacheKey = this.getCacheKey(domainUrl);
        const cached = localStorage.getItem(cacheKey);

        if (!cached) {
          console.log("No cached data found for:", domainUrl);
          return null;
        }

        const cacheData = JSON.parse(cached);
        console.log("Loaded cached data for:", domainUrl);
        return cacheData;
      } catch (error) {
        console.warn("Failed to load from localStorage:", error);
        return null;
      }
    },

    clearDomainCache(domainUrl) {
      try {
        const cacheKey = this.getCacheKey(domainUrl);
        localStorage.removeItem(cacheKey);
        console.log("Cache cleared for:", domainUrl);
      } catch (error) {
        console.warn("Failed to clear cache:", error);
      }
    },

    clearAllCache() {
      try {
        const keys = Object.keys(localStorage);
        const domainAuditKeys = keys.filter((key) =>
          key.startsWith("domain_audit_")
        );

        domainAuditKeys.forEach((key) => {
          localStorage.removeItem(key);
        });

        console.log(
          `Cleared ${domainAuditKeys.length} domain audit cache entries`
        );
      } catch (error) {
        console.warn("Failed to clear all cache:", error);
      }
    },

    isDataStale(minutes = 30) {
      if (!this.lastFetched) return true;

      const now = new Date();
      const lastFetch = new Date(this.lastFetched);
      const diffMinutes = (now - lastFetch) / (1000 * 60);

      return diffMinutes > minutes;
    },

    // ENHANCED: Cache-first fetch method
    async fetchAudit(domainUrl, options = {}) {
      const { forceRefresh = false, useCache = true } = options;

      this.currentDomainUrl = domainUrl;
      this.error = null;

      // Load fixed issues for this domain
      this.loadFixedIssuesFromStorage();

      // Try to load from cache first (if not forcing refresh)
      if (!forceRefresh && useCache) {
        const cachedData = this.loadFromCache(domainUrl);

        if (cachedData) {
          this.isLoadingFromCache = true;
          console.log("Using cached data for:", domainUrl);

          // Update state with cached data
          this.rawResponse = cachedData.rawResponse;
          this.responseHeaders = cachedData.responseHeaders;
          this.responseStatus = cachedData.responseStatus;
          this.lastFetched = cachedData.lastFetched || cachedData.cachedAt;
          this.meta = cachedData.meta;

          // Map the cached response
          if (cachedData.rawResponse) {
            await this.mapApiResponse(cachedData.rawResponse);
          }

          this.isLoadingFromCache = false;

          // If data is not stale, return cached data
          if (!this.isDataStale()) {
            console.log("Cached data is fresh, using it");
            return cachedData.rawResponse;
          }

          console.log("Cached data is stale, fetching fresh data...");
        }
      }

      // Fetch fresh data from API
      return await this.fetchFromAPI(domainUrl);
    },

    // NEW: Separate method for API fetching
    async fetchFromAPI(domainUrl) {
      this.loading = true;
      this.isLoadingFromCache = false;

      console.log("Fetching fresh data from API for:", domainUrl);

      try {
        const controller = new AbortController();
        const token = localStorage.getItem("token");

        const res = await fetch("/api/audit/domain-level-audit", {
          method: "POST",
          signal: controller.signal,
          headers: {
            Authorization: `Bearer ${token}`,
            "Content-Type": "application/json",
            Accept: "application/json",
          },
          body: JSON.stringify({
            url: domainUrl,
            include_crux: true,
            include_core_vitals: true,
          }),
        });

        // Store response metadata
        this.responseStatus = res.status;
        this.responseHeaders = Object.fromEntries(res.headers.entries());

        console.log("API Response status:", res.status);

        const contentType = res.headers.get("content-type");
        if (!contentType?.includes("application/json")) {
          const htmlResponse = await res.text();
          console.error(
            "Received HTML instead of JSON:",
            htmlResponse.substring(0, 500)
          );
          throw new Error(
            `API returned HTML instead of JSON. Content-Type: ${contentType}`
          );
        }

        if (!res.ok) {
          const errorText = await res.text();
          throw new Error(`HTTP ${res.status}: ${errorText}`);
        }

        const response = await res.json();
        console.log("Fresh API Response received");
        console.log("API Response structure:", {
          hasData: !!response.data,
          dataKeys: response.data ? Object.keys(response.data) : "no data",
          domainIssues: response.data?.domainIssues,
          compliantIssues: response.data?.compliantIssues,
          domainData: response.data?.domainData,
          sitemapData: response.data?.sitemapData,
          robotsData: response.data?.robotsData,
          cruxData: response.data?.cruxData,
          coreWebVitals: response.data?.core_web_vitals,
        });

        // Update state
        this.rawResponse = response;
        this.lastFetched = new Date().toISOString();
        this.currentDomainUrl = domainUrl;

        // Save to cache
        this.saveToCache(domainUrl, {
          rawResponse: response,
          responseHeaders: this.responseHeaders,
          responseStatus: this.responseStatus,
          lastFetched: this.lastFetched,
          meta: response?.meta,
        });

        // Map response to state
        await this.mapApiResponse(response);

        return response;
      } catch (err) {
        console.error("Domain audit fetch error:", err);

        if (err.name === "AbortError") {
          this.error = "Request aborted.";
        } else if (err.message.includes("Failed to fetch")) {
          this.error =
            "Cannot connect to API server. Check if the server is running.";
        } else {
          this.error = err.message || "Failed to fetch domain audit data";
        }

        this.resetMappedData();
        throw err;
      } finally {
        this.loading = false;
        this.isLoadingFromCache = false;
      }
    },

    // NEW: Force refresh method (bypass cache)
    async refreshAudit(domainUrl) {
      console.log("Force refreshing audit data for:", domainUrl);
      return await this.fetchAudit(domainUrl, { forceRefresh: true });
    },

    // NEW: Initialize store with cached data on app start
 // In your store (domainAudit.js)
async initializeFromCache(domainUrl) {
  if (!domainUrl) return false;

  // ✅ Load fixed issues first
  const fixedIssuesKey = `domainAudit_fixedIssues_${domainUrl}`;
  try {
    const stored = localStorage.getItem(fixedIssuesKey);
    if (stored) {
      this.fixedIssues = JSON.parse(stored);
      console.log('✅ Fixed issues loaded in initializeFromCache:', this.fixedIssues);
    }
  } catch (error) {
    console.error('Failed to load fixed issues:', error);
  }

  const cachedData = this.loadFromCache(domainUrl);
  if (!cachedData) return false;

  console.log("Initializing store from cache:", domainUrl);

  this.currentDomainUrl = domainUrl;
  this.rawResponse = cachedData.rawResponse;
  this.responseHeaders = cachedData.responseHeaders;
  this.responseStatus = cachedData.responseStatus;
  this.lastFetched = cachedData.lastFetched || cachedData.cachedAt;
  this.meta = cachedData.meta;

  if (cachedData.rawResponse) {
    await this.mapApiResponse(cachedData.rawResponse);
  }

  return true;
},

    async mapApiResponse(response) {
      const data = response?.data || {};

      try {
        // Map domain data
        if (data.domainData) {
          this.domainData = {
            icon:
              data.domainData.icon ||
              "https://dashboard.myaio.com/icons/indexability.svg",
            title: data.domainData.title || "Domain",
            canonicalUrl: data.domainData.canonicalUrl || "",
            httpsStatus: {
              available: data.domainData.httpsStatus?.available || false,
              text: data.domainData.httpsStatus?.text || "Unknown",
            },
          };
        }

        // Map sitemap data
        if (data.sitemapData) {
          this.sitemapData = {
            title: data.sitemapData.title || "XML Sitemaps",
            actionText: data.sitemapData.actionText || "View XML Sitemaps",
            iconBg: data.sitemapData.iconBg || "rgba(31, 172, 71, 0.1)",
            iconColor: data.sitemapData.iconColor || "rgb(31, 172, 71)",
            available: data.sitemapData.available || false,
            canonical: data.sitemapData.canonical || null,
            stats: data.sitemapData.stats || [],
            files: data.sitemapData.files || [],
            checked: data.sitemapData.checked || [],
          };
        }

        // Map robots data
        if (data.robotsData) {
          this.robotsData = {
            title: data.robotsData.title || "Robots.txt",
            actionText: data.robotsData.actionText || "View Robots.txt",
            iconBg: data.robotsData.iconBg || "rgba(127, 84, 173, 0.1)",
            iconColor: data.robotsData.iconColor || "rgb(127, 84, 173)",
            canonicalUrl: data.robotsData.canonicalUrl || null,
            sitemapReference: data.robotsData.sitemapReference || null,
            content: data.robotsData.content || null,
          };
        }

        // Map CRUX data
        this.cruxData = {
          title: data.cruxData?.title || "Chrome User Experience Report",
          hasData: data.cruxData?.hasData || false,
          noDataMessage:
            data.cruxData?.noDataMessage ||
            "No CRUX data from Google at this time due to insufficient traffic",
          icon: data.cruxData?.icon || null,
        };

        // Map Core Web Vitals (take first entry if array)
        if (
          Array.isArray(data.core_web_vitals) &&
          data.core_web_vitals.length > 0
        ) {
          this.coreWebVitals = data.core_web_vitals[0];
          this.cruxData.hasData = true;
        } else {
          this.coreWebVitals = null;
        }

        // Map issues
        this.domainIssues = Array.isArray(data.domainIssues)
          ? data.domainIssues
          : [];
        this.compliantIssues = Array.isArray(data.compliantIssues)
          ? data.compliantIssues
          : [];

        // Map meta
        this.meta = response?.meta || null;

        console.log("Successfully mapped API response data");
        console.log("Mapped data summary:", {
          domainData: this.domainData,
          sitemapData: this.sitemapData,
          robotsData: this.robotsData,
          cruxData: this.cruxData,
          coreWebVitals: this.coreWebVitals,
          domainIssuesCount: this.domainIssues?.length || 0,
          compliantIssuesCount: this.compliantIssues?.length || 0,
          hasCachedData: this.hasCachedData,
          lastFetched: this.lastFetched,
        });
      } catch (mappingError) {
        console.error("Error mapping API response:", mappingError);
        throw new Error("Failed to process API response data");
      }
    },

    // Utility method to get Core Web Vitals status
    getVitalStatus(type, value) {
      if (value === null || value === undefined) return "Unknown";

      const thresholds = {
        cls: { good: 0.1, poor: 0.25 },
        fcp: { good: 1800, poor: 3000 },
        lcp: { good: 2500, poor: 4000 },
        tbt: { good: 200, poor: 600 },
        si: { good: 3400, poor: 5800 },
      };

      const threshold = thresholds[type];
      if (!threshold) return "Unknown";

      if (value <= threshold.good) return "Good";
      if (value <= threshold.poor) return "Needs Improvement";
      return "Bad";
    },

    // Reset only the mapped data, keep raw response
    resetMappedData() {
      this.domainData = {
        icon: "",
        title: "",
        canonicalUrl: "",
        httpsStatus: { available: false, text: "Not checked" },
      };
      this.sitemapData = {
        title: "XML Sitemaps",
        actionText: "View XML Sitemaps",
        iconBg: "rgba(31, 172, 71, 0.1)",
        iconColor: "rgb(31, 172, 71)",
        available: false,
        canonical: null,
        stats: [],
        files: [],
        checked: [],
      };
      this.robotsData = {
        title: "Robots.txt",
        actionText: "View Robots.txt",
        iconBg: "rgba(127, 84, 173, 0.1)",
        iconColor: "rgb(127, 84, 173)",
        canonicalUrl: null,
        sitemapReference: null,
        content: null,
      };
      this.cruxData = {
        title: "Chrome User Experience Report",
        hasData: false,
        noDataMessage:
          "No data available for this domain in the Chrome User Experience Report.",
        icon: null,
      };
      this.coreWebVitals = null;
      this.domainIssues = [];
      this.compliantIssues = [];
    },

    // Complete reset including raw data
    resetAll() {
      this.rawResponse = null;
      this.responseHeaders = null;
      this.responseStatus = null;
      this.lastFetched = null;
      this.currentDomainUrl = null;
      this.meta = null;
      this.resetMappedData();
    },

    // Clear error state
    clearError() {
      this.error = null;
    },

    // Update individual sections (useful for real-time updates)
    updateDomainData(updates) {
      this.domainData = { ...this.domainData, ...updates };
    },

    updateSitemapData(updates) {
      this.sitemapData = { ...this.sitemapData, ...updates };
    },

    updateRobotsData(updates) {
      this.robotsData = { ...this.robotsData, ...updates };
    },

    // Issue management
    addDomainIssue(issue) {
      const newIssue = {
        id: Date.now(),
        ...issue,
      };
      this.domainIssues.push(newIssue);
      return newIssue;
    },

    removeDomainIssue(issueId) {
      this.domainIssues = this.domainIssues.filter(
        (issue) => issue.id !== issueId
      );
    },

    updateDomainIssue(issueId, updates) {
      const index = this.domainIssues.findIndex(
        (issue) => issue.id === issueId
      );
      if (index !== -1) {
        this.domainIssues[index] = { ...this.domainIssues[index], ...updates };
      }
    },

    // Get nested data from raw response
    getRawData(path) {
      if (!this.rawResponse) return null;

      const keys = path.split(".");
      let current = this.rawResponse;

      for (const key of keys) {
        if (current && typeof current === "object" && key in current) {
          current = current[key];
        } else {
          return null;
        }
      }

      return current;
    },

    // Retry failed request
    async retryFetch(domainUrl) {
      if (this.loading) return;

      console.log("Retrying domain audit fetch...");
      return await this.fetchAudit(domainUrl, {
        forceRefresh: true,
        useCache: false,
      });
    },

    // Fixed state management methods
    markIssueAsFixed(issueId, fixedBy = "api") {
      this.fixedIssues[issueId] = {
        fixedAt: new Date().toISOString(),
        fixedBy: fixedBy,
        domainUrl: this.currentDomainUrl,
      };

      // Persist to localStorage
      this.saveFixedIssuesToStorage();

      console.log(
        `Issue ${issueId} marked as fixed by ${fixedBy}`,
        this.fixedIssues[issueId]
      );
    },

    markIssueAsUnfixed(issueId) {
      if (this.fixedIssues[issueId]) {
        delete this.fixedIssues[issueId];
        this.saveFixedIssuesToStorage();
        console.log(`Issue ${issueId} marked as unfixed`);
      }
    },

    isIssueFixed(issueId) {
      const fixedIssue = this.fixedIssues[issueId];
      if (!fixedIssue) return false;

      // Check if the fix was for the current domain
      return fixedIssue.domainUrl === this.currentDomainUrl;
    },

    getFixedIssueInfo(issueId) {
      return this.fixedIssues[issueId] || null;
    },

    saveFixedIssuesToStorage() {
      try {
        const fixedIssuesKey = `domainAudit_fixedIssues_${this.currentDomainUrl}`;
        localStorage.setItem(fixedIssuesKey, JSON.stringify(this.fixedIssues));
        console.log("Fixed issues saved to localStorage");
      } catch (error) {
        console.error("Failed to save fixed issues to localStorage:", error);
      }
    },

    loadFixedIssuesFromStorage() {
      try {
        const fixedIssuesKey = `domainAudit_fixedIssues_${this.currentDomainUrl}`;
        const stored = localStorage.getItem(fixedIssuesKey);

        if (stored) {
          this.fixedIssues = JSON.parse(stored);
          console.log(
            "Fixed issues loaded from localStorage:",
            this.fixedIssues
          );
        } else {
          this.fixedIssues = {};
          console.log("No fixed issues found in localStorage");
        }
      } catch (error) {
        console.error("Failed to load fixed issues from localStorage:", error);
        this.fixedIssues = {};
      }
    },

    clearFixedIssuesForDomain() {
      this.fixedIssues = {};
      try {
        const fixedIssuesKey = `domainAudit_fixedIssues_${this.currentDomainUrl}`;
        localStorage.removeItem(fixedIssuesKey);
        console.log("Fixed issues cleared for domain:", this.currentDomainUrl);
      } catch (error) {
        console.error("Failed to clear fixed issues from localStorage:", error);
      }
    },
  },
});
