// src/store/useBusinessStore.js
import { defineStore } from "pinia";

export const useBusinessStore = defineStore("business", {
  state: () => ({
    businesses: [], // will store the full business data
    currentBusiness: null,
    loading: false,
    error: null,
  }),

  actions: {
    setBusinesses(data) {
      this.businesses = data;
      localStorage.setItem("selectedBusinesses", JSON.stringify(data));
    },

    addBusinesses(newBusinesses) {
      // Clear existing businesses and add new ones
      const processedBusinesses = newBusinesses.map((business, index) => ({
        ...business,
        id: Date.now() + Math.random() + index,
        addedAt: new Date().toISOString(),
      }));

      this.setBusinesses(processedBusinesses);
    },

    addBusiness(business) {
      const exists = this.businesses.some(
        (existing) =>
          existing.name === business.name &&
          existing.address === business.address
      );

      if (!exists) {
        const updatedBusinesses = [
          ...this.businesses,
          {
            ...business,
            id: Date.now() + Math.random(),
            addedAt: new Date().toISOString(),
          },
        ];
        this.setBusinesses(updatedBusinesses);
      }
    },

    removeBusiness(businessId) {
      const updatedBusinesses = this.businesses.filter(
        (business) => business.id !== businessId
      );
      this.setBusinesses(updatedBusinesses);
    },

    updateBusiness(businessId, updates) {
      const updatedBusinesses = this.businesses.map((business) =>
        business.id === businessId ? { ...business, ...updates } : business
      );
      this.setBusinesses(updatedBusinesses);
    },

    toggleBookmark(businessId) {
      const business = this.businesses.find((b) => b.id === businessId);
      if (business) {
        this.updateBusiness(businessId, {
          isBookMarked: !business.isBookMarked,
        });
      }
    },

    loadFromCache() {
      const cached = localStorage.getItem("selectedBusinesses");
      if (cached) {
        this.businesses = JSON.parse(cached);
      }
    },

    setCurrentBusiness(business) {
      this.currentBusiness = business;
    },

    clearCurrentBusiness() {
      this.currentBusiness = null;
    },

    clearAllBusinesses() {
      this.businesses = [];
      localStorage.removeItem("selectedBusinesses");
    },

    clearGBPSelection() {
      this.clearCurrentBusiness();
      this.clearAllBusinesses(); 
    },

    setLoading(value) {
      this.loading = value;
    },

    setError(message) {
      this.error = message;
    },
  },

  getters: {
    // ---- Counts ----
    totalBusinesses: (state) => state.businesses.length,
    bookmarkedBusinesses: (state) =>
      state.businesses.filter((b) => b.isBookMarked).length,
    verifiedBusinesses: (state) =>
      state.businesses.filter((b) => b.verified).length,

    // ---- Filtering ----
    getBusinessesByAccount: (state) => {
      return (accountName) =>
        state.businesses.filter((b) => b.account === accountName);
    },

    isBusinessSelected: (state) => {
      return (name, address) => {
        return state.businesses.some(
          (b) => b.name === name && b.address === address
        );
      };
    },

    // ---- Aggregated Data ----
    totalReviews: (state) =>
      state.businesses.reduce((sum, b) => sum + (parseInt(b.reviews) || 0), 0),
    averageRating: (state) => {
      const validRatings = state.businesses
        .map((b) => parseFloat(b.rating))
        .filter((rating) => !isNaN(rating) && rating > 0);

      return validRatings.length > 0
        ? (
            validRatings.reduce((sum, rating) => sum + rating, 0) /
            validRatings.length
          ).toFixed(1)
        : 0;
    },

    totalPendingTasks: (state) =>
      state.businesses.reduce(
        (sum, b) => sum + (parseInt(b.pendingTasks) || 0),
        0
      ),
    totalUnansweredReviews: (state) =>
      state.businesses.reduce(
        (sum, b) => sum + (parseInt(b.unanswered) || 0),
        0
      ),

    // ---- Accounts ----
    uniqueAccounts: (state) => {
      const accounts = state.businesses.map((b) => b.account).filter(Boolean);
      return [...new Set(accounts)];
    },

    // ---- Metadata ----
    lastUpdated: (state) => {
      if (state.businesses.length === 0) return null;
      const dates = state.businesses.map((b) => b.addedAt).filter(Boolean);
      return dates.length > 0
        ? Math.max(...dates.map((d) => new Date(d).getTime()))
        : null;
    },

    businessesWithWebsites: (state) =>
      state.businesses.filter((b) => b.website).length,
    businessesWithMaps: (state) =>
      state.businesses.filter((b) => b.googleMapsUrl).length,
  },
});
