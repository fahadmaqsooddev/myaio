// store/content.js
import { defineStore } from "pinia";

export const useSiteMatrics = defineStore("Backlinks", {
  state: () => ({
    backlinkMetricsScore: JSON.parse(localStorage.getItem("backlinkMetricsScore") || "{}"),
    hostogramScore: JSON.parse(localStorage.getItem("hostogramScore") || "{}"),
    backlinkMetricsData: JSON.parse(localStorage.getItem("backlinkMetricsData") || "[]"),
    TopAnchors: JSON.parse(localStorage.getItem("TopAnchors") || "[]"),
    ReferringDomains: JSON.parse(localStorage.getItem("ReferringDomains") || "[]"),
    IndexedPages: JSON.parse(localStorage.getItem("IndexedPages") || "[]"),
    referringIps: JSON.parse(localStorage.getItem("referringIps") || "[]"),
  }),

  getters: {
    getBacklinkMetricsScore: (state) => state.backlinkMetricsScore,
    getSpamScore: (state) => state.backlinkMetricsScore?.spamScore ?? null,
    getBacklinkScore: (state) => state.backlinkMetricsScore?.backlinkScore ?? null,
    getRefDomain: (state) => state.backlinkMetricsScore?.refDomain ?? null,
    getRefIpScore: (state) => state.backlinkMetricsScore?.refIpScore ?? null,
    getBacklinkMetricsData: (state) => state.backlinkMetricsData,
    getTopAnchors: (state) => state.TopAnchors,
    getReferringDomains: (state) => state.ReferringDomains,
    getIndexedPages: (state) => state.IndexedPages,
    getReferringIPS: (state) => state.referringIps,

    getHostogramScore: (state) => state.hostogramScore,
    getNewLinks: (state) => state.hostogramScore?.newLinks ?? null,
    getNewRef: (state) => state.hostogramScore?.newRefDomain ?? null,
    getLostRefDomainsData: (state) => state.hostogramScore?.lostRefDomainsData ?? null,
    getLostLinksData: (state) => state.hostogramScore?.lostLinksData ?? null,
  },

  actions: {
    // Set all backlink metrics at once
    setBacklinkMetricsScore({ spamScore, backlinkScore, refDomain, refIpScore }) {
      this.backlinkMetricsScore = { spamScore, backlinkScore, refDomain, refIpScore };
      localStorage.setItem("backlinkMetricsScore", JSON.stringify(this.backlinkMetricsScore));
    },

    // Setters for individual scores
    setSpamScore(spamScore) {
      this.backlinkMetricsScore = {
        ...this.backlinkMetricsScore,
        spamScore,
      };
      localStorage.setItem("backlinkMetricsScore", JSON.stringify(this.backlinkMetricsScore));
    },

    setBacklinkScore(backlinkScore) {
      this.backlinkMetricsScore = {
        ...this.backlinkMetricsScore,
        backlinkScore,
      };
      localStorage.setItem("backlinkMetricsScore", JSON.stringify(this.backlinkMetricsScore));
    },

    setRefDomain(refDomain) {
      this.backlinkMetricsScore = {
        ...this.backlinkMetricsScore,
        refDomain,
      };
      localStorage.setItem("backlinkMetricsScore", JSON.stringify(this.backlinkMetricsScore));
    },

    setRefIpScore(refIpScore) {
      this.backlinkMetricsScore = {
        ...this.backlinkMetricsScore,
        refIpScore,
      };
      // Save the entire backlinkMetricsScore object, not just refIpScore
      localStorage.setItem("backlinkMetricsScore", JSON.stringify(this.backlinkMetricsScore));
    },

    setBacklinkMetricsData(data) {
      this.backlinkMetricsData = data;
      localStorage.setItem("backlinkMetricsData", JSON.stringify(this.backlinkMetricsData));
    },

    setTopAnchors(data) {
      this.TopAnchors = data;
      localStorage.setItem("TopAnchors", JSON.stringify(this.TopAnchors));
    },

    setReferringDomains(data) {
      this.ReferringDomains = data;
      localStorage.setItem("ReferringDomains", JSON.stringify(this.ReferringDomains));
    },

    setIndexedPages(data) {
      this.IndexedPages = data;
      localStorage.setItem("IndexedPages", JSON.stringify(this.IndexedPages));
    },

    setReferringIps(data) {
      this.referringIps = data;
      localStorage.setItem("referringIps", JSON.stringify(this.referringIps));
    },

    setHostogramScore({ newLinks, newRefDomain, lostRefDomainsData, lostLinksData }) {
  this.hostogramScore = { newLinks, newRef, newRefDomain, lostRefDomainsData, lostLinksData };
  localStorage.setItem("hostogramScore", JSON.stringify(this.hostogramScore));
},

setNewLinks(newLinks) {
  this.hostogramScore = {
    ...this.hostogramScore,
    newLinks,
  };
  localStorage.setItem("hostogramScore", JSON.stringify(this.hostogramScore));
},

setNewRefDomain(newRefDomain) {
  this.hostogramScore = {
    ...this.hostogramScore,
    newRefDomain,
  };
  localStorage.setItem("hostogramScore", JSON.stringify(this.hostogramScore));
},

setLostRefDomainsData(lostRefDomainsData) {
  this.hostogramScore = {
    ...this.hostogramScore,
    lostRefDomainsData,
  };
  localStorage.setItem("hostogramScore", JSON.stringify(this.hostogramScore));
},

setLostLinksData(lostLinksData) {
  this.hostogramScore = {
    ...this.hostogramScore,
    lostLinksData,
  };
  localStorage.setItem("hostogramScore", JSON.stringify(this.hostogramScore));
},

  },
});
