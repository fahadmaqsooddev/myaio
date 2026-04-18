// src/store/seo.js
import { defineStore } from "pinia";

const DEFAULT_TTL_MS = 5 * 60 * 1000; // 5 minutes

export const useSeoStore = defineStore("seo", {
  state: () => ({
    issuesByType: {}, // Record<string, any[]>
    fetchedAt: {}, // Record<string, number>
    twitterCard: {
      twitter_title: null,
      twitter_description: null,
      twitter_site: null,
    },
    twitterFetchedAt: 0,
    openGraph: { og_title: null, og_description: null, og_url: null },
    ogFetchedAt: 0,
    canonicalLinks: null,
    canonicalFetchedAt: 0,
    lastFetchedType: null,
    lastUpdatedAt: null,
  }),

  getters: {
    getIssues: (state) => (typeKey) => state.issuesByType[typeKey] || [],
    has: (state) => (typeKey) =>
      Array.isArray(state.issuesByType[typeKey]) &&
      state.issuesByType[typeKey].length > 0,

    isFresh:
      (state) =>
      (typeKey, ttlMs = DEFAULT_TTL_MS) =>
        state.fetchedAt[typeKey]
          ? Date.now() - state.fetchedAt[typeKey] < ttlMs
          : false,

    isTwitterFresh:
      (state) =>
      (ttlMs = DEFAULT_TTL_MS) =>
        state.twitterFetchedAt
          ? Date.now() - state.twitterFetchedAt < ttlMs
          : false,

    isOGFresh:
      (state) =>
      (ttlMs = DEFAULT_TTL_MS) =>
        state.ogFetchedAt ? Date.now() - state.ogFetchedAt < ttlMs : false,

    isCanonicalFresh:
      (state) =>
      (ttlMs = DEFAULT_TTL_MS) =>
        state.canonicalFetchedAt
          ? Date.now() - state.canonicalFetchedAt < ttlMs
          : false,
  },

  actions: {
    // ---------- Generic issues ----------
    setIssues(typeKey, rows) {
      this.issuesByType[typeKey] = rows || [];
      this.fetchedAt[typeKey] = Date.now();
      this.lastFetchedType = typeKey;
      this.lastUpdatedAt = new Date().toISOString();
    },
    clearIssues(typeKey) {
      delete this.issuesByType[typeKey];
      delete this.fetchedAt[typeKey];
      this.lastUpdatedAt = new Date().toISOString();
    },
    markIssuesStale(typeKey) {
      this.fetchedAt[typeKey] = 0;
    },

    findIssueRow(typeKey, id) {
      const list = this.issuesByType[typeKey] || [];
      return list.find((r) => String(r.id) === String(id)) || null;
    },

    updateIssueRow(typeKey, id, patch = {}) {
      const list = this.issuesByType[typeKey] || [];
      const idx = list.findIndex((r) => String(r.id) === String(id));
      if (idx !== -1) {
        this.issuesByType[typeKey][idx] = { ...list[idx], ...patch };
        this.lastUpdatedAt = new Date().toISOString();
      }
    },

    bulkUpdateIssueRows(typeKey, updates = []) {
      const list = this.issuesByType[typeKey] || [];
      if (!updates?.length || !list.length) return;
      const map = new Map(updates.map((u) => [u.id, u.patch || {}]));
      this.issuesByType[typeKey] = list.map((row) =>
        map.has(row.id) ? { ...row, ...map.get(row.id) } : row
      );
      this.lastUpdatedAt = new Date().toISOString();
    },

    markRowDeployed(typeKey, id) {
      const row = this.findIssueRow(typeKey, id);
      if (!row) return;
      const deployedText = [
        row.suggestedFix,
        row.deployedText,
        row.fix_text,
        row.text,
        row.originalTitle,
        row.originalMeta,
        row.originalKeyword,
        row.headingText,
      ].find((val) => typeof val === "string" && val.trim().length > 0);

      const patch =
        "indexed" in row || "indexing" in row
          ? { status: 1, deployed: true, indexed: true }
          : { status: 1, deployed: true };
      if (deployedText) {
        patch.deployedText = deployedText;
        patch.suggestedFix = null;
      }
      this.updateIssueRow(typeKey, id, patch);
    },

    markRowsDeployed(typeKey, ids = []) {
      const list = this.issuesByType[typeKey] || [];
      if (!list.length || !ids.length) return;
      const idSet = new Set(ids);
      const nowPatchFor = (row) => {
        const deployedText = [
          row.suggestedFix,
          row.deployedText,
          row.fix_text,
          row.text,
          row.originalTitle,
          row.originalMeta,
          row.originalKeyword,
          row.headingText,
        ].find((val) => typeof val === "string" && val.trim().length > 0);

        const patch =
          "indexed" in row || "indexing" in row
            ? { status: 1, deployed: true, indexed: true }
            : { status: 1, deployed: true };

        if (deployedText) {
          patch.deployedText = deployedText;
          patch.suggestedFix = null;
        }

        return patch;
      };

      this.issuesByType[typeKey] = list.map((row) =>
        idSet.has(row.id) ? { ...row, ...nowPatchFor(row) } : row
      );
      this.lastUpdatedAt = new Date().toISOString();
    },

    upsertIssues(typeKey, rows = []) {
      const list = this.issuesByType[typeKey] || [];
      const byId = new Map(list.map((r) => [r.id, r]));
      for (const r of rows) {
        const prev = byId.get(r.id);
        byId.set(r.id, prev ? { ...prev, ...r } : r);
      }
      this.issuesByType[typeKey] = Array.from(byId.values());
      this.fetchedAt[typeKey] = Date.now();
      this.lastFetchedType = typeKey;
      this.lastUpdatedAt = new Date().toISOString();
    },

    // 🔹 update only suggestedFix for a row
    updateSuggestedFix(typeKey, id, newFix) {
      const list = this.issuesByType[typeKey] || [];
      const idx = list.findIndex(
        (r) => String(r.id) === String(id)
      );
      if (idx !== -1) {
        this.issuesByType[typeKey][idx] = {
          ...list[idx],
          suggestedFix: newFix,
        };
        this.lastUpdatedAt = new Date().toISOString();
      }
    },

    // 🔹 apply regenerate API response to store
    applyRegenerateResponse(res) {
      if (!res?.success || !res.data) return;

      const typeMap = {
        titleTags: "titleTags",
        metaDescription: "metaDescription",
        missingAltImage: "missingImageAltText",
        issuesWithLinks: "issuesWithLinks",
        metaKeywords: "metaKeywords",
        missingHeadings: "missingHeadings",
      };

      for (const [rawKey, rows] of Object.entries(res.data)) {
        const typeKey = typeMap[rawKey] || rawKey;
        if (!Array.isArray(rows) || !rows.length) continue;

        for (const row of rows) {
          if (row.id && row.suggestedFix) {
            this.updateSuggestedFix(typeKey, row.id, row.suggestedFix);
          }
        }
      }
    },

    // ---------- Twitter ----------
    setTwitterCard(payload) {
      this.twitterCard = payload || {
        twitter_card: null,
        twitter_title: null,
        twitter_description: null,
        twitter_site: null,
      };
      this.twitterFetchedAt = Date.now();
      this.lastUpdatedAt = new Date().toISOString();
    },

    setTwitterCardPiece(key, payload) {
      if (
        !["twitter_card", "twitter_title", "twitter_description", "twitter_site"].includes(key)
      )
        return;
      this.twitterCard[key] = payload || null;
      this.twitterFetchedAt = Date.now();
      this.lastUpdatedAt = new Date().toISOString();
    },

    setTwitterCardBundle({ twitter_card, twitter_title, twitter_description, twitter_site }) {
      this.twitterCard = {
        twitter_card: twitter_card ?? null,
        twitter_title: twitter_title ?? null,
        twitter_description: twitter_description ?? null,
        twitter_site: twitter_site ?? null,
      };
      this.twitterFetchedAt = Date.now();
      this.lastUpdatedAt = new Date().toISOString();
    },

    clearTwitterCard() {
      this.twitterCard = {
        twitter_card: null,
        twitter_title: null,
        twitter_description: null,
        twitter_site: null,
      };
      this.twitterFetchedAt = 0;
      this.lastUpdatedAt = new Date().toISOString();
    },

    // ---------- Open Graph ----------
    setOpenGraphPiece(key, payload) {
      if (!["og_title", "og_description", "og_url"].includes(key)) return;
      this.openGraph[key] = payload || null;
      this.ogFetchedAt = Date.now();
      this.lastUpdatedAt = new Date().toISOString();
    },
    setOpenGraphBundle({ og_title, og_description, og_url }) {
      this.openGraph = {
        og_title: og_title ?? null,
        og_description: og_description ?? null,
        og_url: og_url ?? null,
      };
      this.ogFetchedAt = Date.now();
      this.lastUpdatedAt = new Date().toISOString();
    },
    clearOpenGraph() {
      this.openGraph = { og_title: null, og_description: null, og_url: null };
      this.ogFetchedAt = 0;
      this.lastUpdatedAt = new Date().toISOString();
    },

    // ---------- Canonical ----------
    setCanonicalLinks(rows) {
      this.canonicalLinks = rows || null;
      this.canonicalFetchedAt = Date.now();
      this.lastUpdatedAt = new Date().toISOString();
    },
    clearCanonical() {
      this.canonicalLinks = null;
      this.canonicalFetchedAt = 0;
      this.lastUpdatedAt = new Date().toISOString();
    },
  },
});
