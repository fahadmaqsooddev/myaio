import { defineStore } from "pinia";
import axiosInstance from "../plugins/axios";

let isHandlingSessionExpiration = false;

// Create axios response interceptor
axiosInstance.interceptors.response.use(
  (response) => response,
  async (error) => {
    try {
      const status = error.response?.status;
      const raw = error.response?.data?.message || "";
      const msg = String(raw).toLowerCase();
      const isExpired = msg.includes("expired");
      const isInvalid = msg.includes("invalid");

      if (
        status === 401 &&
        (isExpired || isInvalid) &&
        !isHandlingSessionExpiration
      ) {
        isHandlingSessionExpiration = true;
        const authStore = useAuthStore();
        await authStore.forceLogout(true);
      }
    } finally {
      // Always release the guard so future requests can re-handle
      isHandlingSessionExpiration = false;
    }
    return Promise.reject(error);
  }
);

export const useAuthStore = defineStore("auth", {
  state: () => {
    // Safely get and parse localStorage items
    const getLocalStorageItem = (key) => {
      const item = localStorage.getItem(key);
      if (!item) return null;
      try {
        return JSON.parse(item);
      } catch (e) {
        console.warn(`Failed to parse ${key} from localStorage:`, e);
        localStorage.removeItem(key);
        return null;
      }
    };

    // Use a more reliable method to detect page refresh
    const isPageRefresh = () => {
      try {
        if (window.navigation && window.navigation.type) {
          return window.navigation.type === "reload";
        }
        const hasStoredToken = localStorage.getItem("token");
        return hasStoredToken !== null;
      } catch (error) {
        console.warn("Error detecting page refresh:", error);
        return false;
      }
    };

    const isRefresh = isPageRefresh();

    console.log("Page refresh detection result:", {
      isRefresh: isRefresh,
      hasStoredToken: !!localStorage.getItem("token"),
      navigationType: window.navigation?.type || "not available",
    });

    if (isRefresh) {
      console.log(
        "Page refresh detected, initializing auth store carefully..."
      );
    }

    return {
      user: getLocalStorageItem("user"),
      token: localStorage.getItem("token"),
      roles: getLocalStorageItem("roles") || [],
      permissions: getLocalStorageItem("permissions") || [],
      tokenExpiration:
        parseInt(localStorage.getItem("tokenExpiration")) || null,
      sessionCheckInterval: null,
      isInitialized: false,
      isPageRefresh: isRefresh || false, // Ensure it's always a boolean
      isHandlingRefresh: false, // New state variable for page refresh handling
      businessLocation: getLocalStorageItem("business_location"),
      // Diagnostics/guard
      lastAuthSetAt: null,
      authWriteGuardUntil: 0,
      lastClearReason: null,
    };
  },

  getters: {
    isAuthenticated: (state) => !!state.token && !state.isTokenExpired,
    hasRole: (state) => (role) => state.roles.includes(role),
    hasPermission: (state) => (permission) =>
      state.permissions.includes(permission),
    hasAnyPermission: (state) => (permissions) =>
      permissions.some((permission) => state.permissions.includes(permission)),
    hasAllPermissions: (state) => (permissions) =>
      permissions.every((permission) => state.permissions.includes(permission)),
    isGscConnected: (state) => state.user?.gsc_connected || false,
    isGBPConnected: (state) => state.user?.gbp_connected || false,
     isGmbAutomate: (state) => {
     const v = state.user?.gbp_automate
     return v === true || v === 1 || v === '1' || String(v).toLowerCase() === 'true'
    }, 
    getBusinessAddress: (state) =>
      state.businessLocation?.resolved_business_address ||
      state.user?.business_address,
    getBusinessLocation: (state) => state.businessLocation,
    hasBusinessLocation: (state) => !!state.businessLocation,
    isTokenExpired: (state) => {
      if (!state.tokenExpiration) {
        console.log("No token expiration set");
        return true;
      }

      const now = Date.now();
      const isExpired = now >= state.tokenExpiration;

      // Calculate how long the token has been expired
      const expiredTime = now - state.tokenExpiration;
      const expiredMinutes = Math.floor(expiredTime / (1000 * 60));
      const expiredHours = Math.floor(expiredMinutes / 60);
      const expiredDays = Math.floor(expiredHours / 24);

      console.log("Token expiration check:", {
        currentTime: now,
        tokenExpiration: state.tokenExpiration,
        isExpired: isExpired,
        expiredTime: expiredTime,
        expiredMinutes: expiredMinutes,
        expiredHours: expiredHours,
        expiredDays: expiredDays,
        timeRemaining: state.tokenExpiration - now,
        timeRemainingMinutes: Math.floor(
          (state.tokenExpiration - now) / (1000 * 60)
        ),
        isPageRefresh: state.isPageRefresh,
      });

      // If token is expired by more than 1 hour, always consider it expired
      if (expiredTime > 60 * 60 * 1000) {
        console.log("Token expired by more than 1 hour, forcing expiration");
        return true;
      }

      // For recently expired tokens (within 1 hour), use buffer time during page refresh
      if (state.isPageRefresh && expiredTime < 60 * 60 * 1000) {
        const bufferTime = 5 * 60 * 1000; // 5 minutes buffer
        const isExpiredWithBuffer = now >= state.tokenExpiration + bufferTime;

        if (!isExpiredWithBuffer) {
          console.log(
            "Page refresh detected with recently expired token, using buffer time"
          );
          return false;
        }
      }

      return isExpired;
    },
  },

  actions: {
    setAuth(data) {
      console.log("Setting auth data:", {
        hasToken: !!data.access_token,
        hasExpiresIn: !!data.expires_in,
        expiresIn: data.expires_in,
        tokenType: data.token_type,
      });

      this.user = data.user;
      this.token = data.access_token; // Use access_token from backend
      this.roles = data.roles || [];
      this.permissions = data.permissions || [];

      // Calculate token expiration properly
      if (data.expires_in) {
        this.tokenExpiration = Date.now() + data.expires_in * 1000;
        console.log("Token expiration calculated:", {
          expiresIn: data.expires_in,
          calculatedExpiration: this.tokenExpiration,
          currentTime: Date.now(),
          expiresAt: new Date(this.tokenExpiration).toISOString(),
        });
      } else {
        console.warn("No expires_in provided, setting default 24 hours");
        this.tokenExpiration = Date.now() + 24 * 60 * 60 * 1000; // 24 hours default
      }

      localStorage.setItem("token", data.access_token);
      localStorage.setItem("user", JSON.stringify(data.user));
      localStorage.setItem("roles", JSON.stringify(this.roles));
      localStorage.setItem("permissions", JSON.stringify(this.permissions));
      localStorage.setItem("tokenExpiration", this.tokenExpiration);

      axiosInstance.defaults.headers.common[
        "Authorization"
      ] = `Bearer ${data.access_token}`;

      // Write guard: ignore clears for 2.5s after setting auth to avoid racey clears in prod
      this.lastAuthSetAt = Date.now();
      this.authWriteGuardUntil = this.lastAuthSetAt + 2500;
      console.log("Auth write guard active until:", this.authWriteGuardUntil);

      this.startSessionCheck();
    },

    // Method to handle page refresh gracefully
    handlePageRefreshGracefully() {
      if (this.isPageRefreshSafe()) {
        console.log("Handling page refresh gracefully...");
        this.isHandlingRefresh = true;
        setTimeout(() => {
          this.isHandlingRefresh = false;
          console.log("Page refresh handling completed");
        }, 10000); // 10 seconds
        return true;
      }
      return false;
    },

    setKeywords(keywordsData) {
      if (!this.user) {
        this.user = {};
      }
      if (!this.user.keywords) {
        this.user.keywords = {};
      }

      // Store as strings to match login format
      this.user.keywords.website_keywords = keywordsData.website_keywords || "";
      this.user.keywords.local_keywords = keywordsData.local_keywords || "";

      localStorage.setItem("user", JSON.stringify(this.user));
      console.log("Keywords set in auth store (string format):", keywordsData);
    },
    // Add these new actions
    setBusinessLocation(locationData) {
      this.businessLocation = locationData;
      localStorage.setItem("business_location", JSON.stringify(locationData));

      // Also update user.business_address for consistency
      if (this.user && locationData.resolved_business_address) {
        this.user.business_address = locationData.resolved_business_address;
        localStorage.setItem("user", JSON.stringify(this.user));
      }

      console.log("Business location stored in auth store:", locationData);
    },

    loadBusinessLocation() {
      const saved = localStorage.getItem("business_location");
      if (saved) {
        try {
          this.businessLocation = JSON.parse(saved);
          console.log(
            "Business location loaded from localStorage:",
            this.businessLocation
          );
          return true;
        } catch (e) {
          console.warn(
            "Failed to parse business location from localStorage:",
            e
          );
          localStorage.removeItem("business_location");
          this.businessLocation = null;
        }
      }
      return false;
    },

    clearBusinessLocation() {
      this.businessLocation = null;
      localStorage.removeItem("business_location");
      console.log("Business location cleared from auth store");
    },

    updateUserBusinessAddress(address) {
      if (this.user) {
        this.user.business_address = address;
        localStorage.setItem("user", JSON.stringify(this.user));
        console.log("User business address updated to:", address);
      }
    },

    // Method to completely protect auth data during page refresh
    protectAuthData() {
      if (this.isPageRefreshSafe()) {
        console.log("Protecting auth data during page refresh...");
        if (this.token) {
          localStorage.setItem("token", this.token);
        }
        if (this.user) {
          localStorage.setItem("user", JSON.stringify(this.user));
        }
        if (this.roles.length > 0) {
          localStorage.setItem("roles", JSON.stringify(this.roles));
        }
        if (this.permissions.length > 0) {
          localStorage.setItem("permissions", JSON.stringify(this.permissions));
        }
        if (this.tokenExpiration) {
          localStorage.setItem("tokenExpiration", this.tokenExpiration);
        }
        console.log("Auth data protection completed");
        return true;
      }
      return false;
    },

    // Safe method to set page refresh state
    setPageRefreshState(isRefresh) {
      try {
        this.isPageRefresh = Boolean(isRefresh);
        console.log("Page refresh state set to:", this.isPageRefresh);
      } catch (error) {
        console.warn("Error setting page refresh state:", error);
        this.isPageRefresh = false;
      }
    },

    // Safe method to check if we're in a page refresh state
    isPageRefreshSafe() {
      try {
        return this.isPageRefresh === true;
      } catch (error) {
        console.warn("Error checking page refresh state:", error);
        return false;
      }
    },

    // Method to safely clear auth (prevents clearing during critical operations)
    safeClearAuth(reason = "safeClear") {
      // Global init guard
      if (window.isAuthInitializing) {
        console.log("Preventing auth clear during global initialization");
        return false;
      }

      // Write guard: ignore unexpected clears immediately after setAuth
      const now = Date.now();
      if (
        now < this.authWriteGuardUntil &&
        !["logout", "expired", "forceLogout", "401-expired"].includes(reason)
      ) {
        console.warn(
          "Auth clear ignored due to write guard. Reason:",
          reason,
          "until:",
          this.authWriteGuardUntil
        );
        console.trace("Ignored clearAuth stack trace");
        return false;
      }

      // Check if we're handling a page refresh
      if (this.isHandlingRefresh) {
        console.log("Preventing auth clear during page refresh handling");
        return false;
      }

      // Don't clear auth if we're in the middle of initialization
      if (this.isInitialized && this.isPageRefreshSafe()) {
        console.log("Preventing auth clear during page refresh initialization");
        return false;
      }

      // Don't clear if we have a valid token and we're in a critical state
      if (this.token && !this.isTokenExpired && this.isPageRefreshSafe()) {
        console.log(
          "Preventing auth clear during page refresh with valid token"
        );
        return false;
      }

      // Don't clear if we're in a critical state
      if (this.isInCriticalState()) {
        console.log("Preventing auth clear during critical state");
        return false;
      }

      // Additional safety check - don't clear if we have valid localStorage data
      const hasLocalData =
        localStorage.getItem("token") &&
        localStorage.getItem("user") &&
        localStorage.getItem("tokenExpiration");

      if (hasLocalData && this.isPageRefreshSafe()) {
        // Check if the token is expired by a significant amount
        const tokenExpiration = localStorage.getItem("tokenExpiration");
        if (tokenExpiration) {
          const now2 = Date.now();
          const expiredTime = now2 - parseInt(tokenExpiration);
          const expiredHours = Math.floor(expiredTime / (1000 * 60 * 60));
          if (expiredHours > 1) {
            console.log(
              `Token expired by ${expiredHours} hours, allowing auth clear during page refresh`
            );
            return this.clearAuth("expired");
          }
        }
        console.log(
          "Preventing auth clear - valid localStorage data exists during page refresh"
        );
        return false;
      }

      return this.clearAuth(reason);
    },

    // Method to check if we're in a critical state (page refresh with valid token)
    isInCriticalState() {
      if (this.isTokenExpired) {
        return false;
      }
      return this.isPageRefreshSafe() && this.token;
    },

   clearAuth(reason = "unspecified") {
  this.lastClearReason = reason;
  console.warn("Clearing auth. Reason:", reason);
  console.trace("clearAuth stack trace");

  this.user = null;
  this.token = null;
  this.roles = [];
  this.permissions = [];
  this.tokenExpiration = null;
  this.businessLocation = null;

  // ✅ FIXED: Preserve onboarding data before clearing localStorage
  const preservedData = {
    website_id: localStorage.getItem("website_id"),
    project_id: localStorage.getItem("project_id"),
    project_data: localStorage.getItem("project_data"),
    onboarding_state: localStorage.getItem("onboarding_state"),
    onboarding_prefill: localStorage.getItem("onboarding_prefill"),
    website_url: localStorage.getItem("website_url"),
    website_project: localStorage.getItem("website_project"),
    step3_keywords: localStorage.getItem("step3_keywords"),
    business_graph_keywords: localStorage.getItem("business_graph_keywords"),
    business_location: localStorage.getItem("business_location"),
  };

  console.log("🔒 Preserving onboarding data before clear:", preservedData);

  // Clear all local storage entries
  try {
    localStorage.clear();
  } catch (e) {
    /* noop */
  }

  // ✅ Restore preserved onboarding data
  Object.entries(preservedData).forEach(([key, value]) => {
    if (value) {
      localStorage.setItem(key, value);
      console.log(`✅ Restored ${key}`);
    }
  });

  delete axiosInstance.defaults.headers.common["Authorization"];
  this.stopSessionCheck();
  return true;
},

    startSessionCheck() {
      this.stopSessionCheck();
      console.log("Starting session check...");

      if (this.isPageRefresh && window.isAuthInitializing) {
        console.log(
          "Page refresh detected, delaying session check until initialization complete"
        );
        setTimeout(() => {
          if (!window.isAuthInitializing) {
            this.startSessionCheck();
          }
        }, 2000);
        return;
      }

      this.sessionCheckInterval = setInterval(() => {
        console.log("Session check running...", {
          hasToken: !!this.token,
          isExpired: this.isTokenExpired,
          tokenExpiration: this.tokenExpiration,
          currentTime: Date.now(),
          timeRemaining: this.tokenExpiration
            ? this.tokenExpiration - Date.now()
            : 0,
          timeRemainingMinutes: this.tokenExpiration
            ? Math.floor((this.tokenExpiration - Date.now()) / (1000 * 60))
            : 0,
          isPageRefresh: this.isPageRefresh,
        });

        if (this.isTokenExpired && !this.isPageRefresh) {
          console.log("Token expired, logging out...");
          this.forceLogout(true);
        } else if (this.isTokenExpired && this.isPageRefresh) {
          console.log(
            "Token expired during page refresh, attempting refresh instead of logout..."
          );
          this.refreshToken().catch((error) => {
            console.log("Token refresh failed during page refresh:", error);
            if (error.response?.status === 401) {
              this.forceLogout(true);
            }
          });
        }
      }, 300000);
    },

    stopSessionCheck() {
      if (this.sessionCheckInterval) {
        clearInterval(this.sessionCheckInterval);
        this.sessionCheckInterval = null;
      }
    },

    forceLogout(isExpired = false) {
      console.log("Force logout called, expired:", isExpired);

      if (this.isPageRefresh && !isExpired) {
        console.log("Page refresh detected, preventing force logout");
        return;
      }

      const controller = new AbortController();
      controller.abort();

      this.safeClearAuth(isExpired ? "expired" : "logout");
      try {
        sessionStorage.clear();
      } catch (e) {
        /* noop */
      }

      if (isExpired) {
        if (this.isPageRefresh) {
          console.log("Page refresh detected, clearing state without redirect");
          return;
        }
        window.location.replace("/login?session_expired=true");
      } else {
        window.location.replace("/login");
      }

      throw new Error("Session ended");
    },

    async logout() {
      try {
        await axiosInstance.post("logout");
      } catch (error) {
        console.error("Logout error:", error);
      } finally {
        this.forceLogout();
      }
    },

    // Method to check if auth clearing should be allowed
    shouldAllowAuthClear() {
      if (this.isPageRefresh && this.token && !this.isTokenExpired) {
        return false;
      }
      const hasLocalData =
        localStorage.getItem("token") &&
        localStorage.getItem("user") &&
        localStorage.getItem("tokenExpiration");
      if (this.isPageRefresh && hasLocalData) {
        return false;
      }
      return true;
    },

    async checkAuth() {
      if (!this.token) return false;

      try {
        if (this.isTokenExpired) {
          console.log("Token expired, attempting refresh...");
          try {
            const response = await axiosInstance.post("refresh");
            this.setAuth(response.data);
            return true;
          } catch (error) {
            console.error("Token refresh failed:", error);
            if (this.isPageRefresh) {
              console.log(
                "Page refresh detected, not forcing logout on refresh failure"
              );
              return false;
            }
            this.forceLogout(true);
            return false;
          }
        }

        console.log("Token valid, verifying with backend...");
        const response = await axiosInstance.get("me");
        this.user = response.data;
        localStorage.setItem("user", JSON.stringify(this.user));
        return true;
      } catch (error) {
        console.error("Auth check failed:", error);
        if (error.response?.status === 401) {
          const raw = error.response?.data?.message || "";
          const msg = String(raw).toLowerCase();
          const isExpired = msg.includes("expired");
          const isInvalid = msg.includes("invalid");
          if (this.isPageRefresh && !isExpired && !isInvalid) {
            console.log(
              "401 during page refresh without explicit expired/invalid; preserving state"
            );
            return false;
          }
          if (isExpired || isInvalid) {
            console.log("401 explicit expired/invalid, logging out...");
            this.forceLogout(true);
          } else {
            console.warn(
              "401 without explicit expired/invalid (possibly header stripped). Preserving state."
            );
          }
        } else {
          console.log("Non-401 error during auth check, preserving auth state");
        }
        return false;
      }
    },

    async refreshToken() {
      try {
        const response = await axiosInstance.post("refresh");
        this.setAuth(response.data);
        return true;
      } catch (error) {
        console.error("Token refresh failed:", error);
        if (this.isPageRefresh) {
          console.log(
            "Page refresh detected, not forcing logout on refresh failure"
          );
          return false;
        }
        this.forceLogout(true);
        return false;
      }
    },

    // Debug method to test session expiration
    testSessionExpiration() {
      console.log("Testing session expiration...");
      this.forceLogout(true);
    },

    // Debug method to check current token status
    debugTokenStatus() {
      console.log("Current token status:", {
        hasToken: !!this.token,
        tokenLength: this.token ? this.token.length : 0,
        tokenExpiration: this.tokenExpiration,
        currentTime: Date.now(),
        isExpired: this.isTokenExpired,
        timeRemaining: this.tokenExpiration
          ? this.tokenExpiration - Date.now()
          : 0,
        timeRemainingMinutes: this.tokenExpiration
          ? Math.floor((this.tokenExpiration - Date.now()) / (1000 * 60))
          : 0,
        user: this.user,
        roles: this.roles,
        permissions: this.permissions,
        localStorageToken: !!localStorage.getItem("token"),
        isInitialized: this.isInitialized,
        isReady: this.isReady(),
        lastAuthSetAt: this.lastAuthSetAt,
        authWriteGuardUntil: this.authWriteGuardUntil,
        lastClearReason: this.lastClearReason,
      });
    },

    // Method to get comprehensive auth state for debugging
    getAuthState() {
      return {
        store: {
          hasToken: !!this.token,
          hasUser: !!this.user,
          hasRoles: this.roles.length > 0,
          hasPermissions: this.permissions.length > 0,
          isExpired: this.isTokenExpired,
          isInitialized: this.isInitialized,
          isReady: this.isReady(),
        },
        localStorage: {
          hasToken: !!localStorage.getItem("token"),
          hasUser: !!localStorage.getItem("user"),
          hasRoles: !!localStorage.getItem("roles"),
          hasPermissions: !!localStorage.getItem("permissions"),
          hasExpiration: !!localStorage.getItem("tokenExpiration"),
        },
        axios: {
          hasAuthHeader:
            !!axiosInstance.defaults.headers.common["Authorization"],
        },
      };
    },

    // Method to sync with localStorage and check for missing tokens
    syncWithLocalStorage() {
      const localStorageToken = localStorage.getItem("token");
      const localStorageUser = localStorage.getItem("user");
      const localStorageRoles = localStorage.getItem("roles");
      const localStoragePermissions = localStorage.getItem("permissions");
      const localStorageTokenExpiration =
        localStorage.getItem("tokenExpiration");

      console.log("Syncing with localStorage:", {
        hasToken: !!localStorageToken,
        hasUser: !!localStorageUser,
        hasRoles: !!localStorageRoles,
        hasPermissions: !!localStoragePermissions,
        hasExpiration: !!localStorageTokenExpiration,
      });

      if (localStorageToken && !this.token) {
        console.log("Syncing token from localStorage...");
        this.token = localStorageToken;
        this.tokenExpiration = parseInt(localStorageTokenExpiration) || null;

        try {
          this.user = localStorageUser ? JSON.parse(localStorageUser) : null;
        } catch (e) {
          console.warn("Failed to parse user from localStorage:", e);
          this.user = null;
        }

        try {
          this.roles = localStorageRoles ? JSON.parse(localStorageRoles) : [];
        } catch (e) {
          console.warn("Failed to parse roles from localStorage:", e);
          this.roles = [];
        }

        try {
          this.permissions = localStoragePermissions
            ? JSON.parse(localStoragePermissions)
            : [];
        } catch (e) {
          console.warn("Failed to parse permissions from localStorage:", e);
          this.permissions = [];
        }

        axiosInstance.defaults.headers.common[
          "Authorization"
        ] = `Bearer ${localStorageToken}`;
        return true;
      }

      if (this.token && !localStorageToken) {
        console.log(
          "Token exists in store but not in localStorage - this might be a timing issue"
        );
        console.log("Attempting to restore from localStorage...");

        if (this.token && !this.isTokenExpired) {
          console.log("Restoring valid token to localStorage...");
          localStorage.setItem("token", this.token);
          if (this.user)
            localStorage.setItem("user", JSON.stringify(this.user));
          if (this.roles.length > 0)
            localStorage.setItem("roles", JSON.stringify(this.roles));
          if (this.permissions.length > 0)
            localStorage.setItem(
              "permissions",
              JSON.stringify(this.permissions)
            );
          if (this.tokenExpiration)
            localStorage.setItem("tokenExpiration", this.tokenExpiration);
          return true;
        }

        if (this.isTokenExpired) {
          console.log("Token expired, clearing auth...");
          this.clearAuth("expired");
          return false;
        }

        return true;
      }

      if (this.token) {
        axiosInstance.defaults.headers.common[
          "Authorization"
        ] = `Bearer ${this.token}`;
      }

      return !!this.token;
    },

    // Method to force page refresh state (for debugging and initialization)
    forcePageRefreshState() {
      try {
        const hasStoredToken = localStorage.getItem("token");
        const isRefresh = hasStoredToken !== null;
        this.isPageRefresh = isRefresh;
        console.log(
          "Forced page refresh state to:",
          this.isPageRefresh,
          "based on localStorage token:",
          !!hasStoredToken
        );
        return this.isPageRefresh;
      } catch (error) {
        console.warn("Error forcing page refresh state:", error);
        this.isPageRefresh = false;
        return false;
      }
    },

    // Method to clean up expired tokens from localStorage
    cleanupExpiredTokens() {
      const tokenExpiration = localStorage.getItem("tokenExpiration");
      if (tokenExpiration) {
        const now = Date.now();
        const expiredTime = now - parseInt(tokenExpiration);
        const expiredHours = Math.floor(expiredTime / (1000 * 60 * 60));
        if (expiredHours > 1) {
          console.log(
            `Cleaning up expired token (expired ${expiredHours} hours ago)`
          );
          localStorage.removeItem("token");
          localStorage.removeItem("user");
          localStorage.removeItem("roles");
          localStorage.removeItem("permissions");
          localStorage.removeItem("tokenExpiration");
          return true;
        }
      }
      return false;
    },

    // Method to check if token is significantly expired (more than 1 hour)
    isTokenSignificantlyExpired() {
      if (!this.tokenExpiration) {
        return false;
      }
      const now = Date.now();
      const expiredTime = now - this.tokenExpiration;
      const expiredHours = Math.floor(expiredTime / (1000 * 60 * 60));
      return expiredHours > 1;
    },

    // Method to force logout for significantly expired tokens
    forceLogoutForExpiredToken() {
      if (this.isTokenSignificantlyExpired()) {
        console.log(
          "Token significantly expired, forcing logout regardless of page refresh status"
        );
        this.forceLogout(true);
        return true;
      }
      return false;
    },

    // Method to ensure proper initialization
    ensureInitialization() {
      console.log("Ensuring auth store initialization...");

      this.forcePageRefreshState();
      const cleanedUp = this.cleanupExpiredTokens();
      if (cleanedUp) {
        console.log("Expired tokens cleaned up from localStorage");
        this.syncWithLocalStorage();
      }

      const hasToken = this.syncWithLocalStorage();
      this.loadBusinessLocation();
      if (hasToken) {
        if (this.isTokenSignificantlyExpired()) {
          console.log(
            "Token significantly expired during initialization, forcing logout"
          );
          this.forceLogoutForExpiredToken();
          return false;
        }
        this.startSessionCheck();
        console.log("Auth store initialized with token");
      } else {
        console.log("Auth store initialized without token");
      }

      // Setup localStorage listener for cache clear detection
      this.setupStorageListener();

      this.isInitialized = true;
      return hasToken;
    },

    // Method to update GSC connection flag
    updateGscConnectedStatus(status) {
      if (this.user) {
        this.user.gsc_connected = status;
        localStorage.setItem("user", JSON.stringify(this.user));
        console.log("GSC connected status updated to:", status);
      } else {
        console.warn("Cannot update GSC status: no user object");
      }
    },

    updateGbpConnectedStatus(status) {
      if (this.user) {
        this.user.gbp_connected = status;
        localStorage.setItem("user", JSON.stringify(this.user));
        console.log("GBP connected status updated to:", status);
      } else {
        console.warn("Cannot update GBP status: no user object");
      }
    },

    updateGmbAutomateStatus(status) {
           if (!this.user) {
             console.warn("Cannot update GMB automate status: no user object");
             return;
           }
           // normalize to a consistent value; keep as "true"/"false" string to match your backend/login format
           const normalized =
             status === true || status === 1 || status === '1' || String(status).toLowerCase() === 'true'
               ? 'true'
               : 'false';
           this.user.gbp_automate = normalized;
           localStorage.setItem("user", JSON.stringify(this.user));
           console.log("GMB automate status updated to:", normalized);
         },   
         // ✅ ADD THIS NEW METHOD HERE
updateUser(userData) {
  if (!this.user) {
    console.warn("Cannot update user: no user object exists");
    return false;
  }
  
  this.user = {
    ...this.user,
    ...userData,
  };
  
  localStorage.setItem("user", JSON.stringify(this.user));
  console.log("User data updated:", userData);
  return true;
},   
    // ===== Keywords helpers =====
    ensureUserKeywords() {
      if (!this.user) return false;
      if (!this.user.keywords) this.user.keywords = {};
      if (
        !Array.isArray(this.user.keywords.local_keywords) &&
        typeof this.user.keywords.local_keywords !== "string"
      ) {
        this.user.keywords.local_keywords = [];
      }
      if (
        !Array.isArray(this.user.keywords.website_keywords) &&
        typeof this.user.keywords.website_keywords !== "string"
      ) {
        this.user.keywords.website_keywords = [];
      }
      return true;
    },

    updateLocalKeywords(keywordsArray) {
      if (!this.ensureUserKeywords()) return;
      // Convert to string format to match login behavior
      const keywordsString = Array.isArray(keywordsArray)
        ? keywordsArray.join(", ")
        : String(keywordsArray || "");

      this.user.keywords.local_keywords = keywordsString;
      localStorage.setItem("user", JSON.stringify(this.user));
      console.log("Updated local_keywords in store:", keywordsString);
    },

    updateWebsiteKeywords(keywordsArray) {
      if (!this.ensureUserKeywords()) return;
      // Convert to string format to match login behavior
      const keywordsString = Array.isArray(keywordsArray)
        ? keywordsArray.join(", ")
        : String(keywordsArray || "");

      this.user.keywords.website_keywords = keywordsString;
      localStorage.setItem("user", JSON.stringify(this.user));
      console.log("Updated website_keywords in store:", keywordsString);
    },

    addLocalKeywordToStore(keyword) {
      if (!this.ensureUserKeywords()) return;
      const kw = String(keyword || "").trim();
      if (!kw) return;
      const current = Array.isArray(this.user.keywords.local_keywords)
        ? this.user.keywords.local_keywords.slice()
        : typeof this.user.keywords.local_keywords === "string"
        ? this.user.keywords.local_keywords
            .split(",")
            .map((s) => s.trim())
            .filter(Boolean)
        : [];
      if (!current.map((k) => k.toLowerCase()).includes(kw.toLowerCase()))
        current.push(kw);
      this.updateLocalKeywords(current);
    },

    addWebsiteKeywordToStore(keyword) {
      if (!this.ensureUserKeywords()) return;
      const kw = String(keyword || "").trim();
      if (!kw) return;
      const current = Array.isArray(this.user.keywords.website_keywords)
        ? this.user.keywords.website_keywords.slice()
        : typeof this.user.keywords.website_keywords === "string"
        ? this.user.keywords.website_keywords
            .split(",")
            .map((s) => s.trim())
            .filter(Boolean)
        : [];
      if (!current.map((k) => k.toLowerCase()).includes(kw.toLowerCase()))
        current.push(kw);
      this.updateWebsiteKeywords(current);
    },

    // Method to handle page refresh scenarios (legacy)
    handlePageRefresh() {
      console.log("Handling page refresh...");
      const hasLocalData =
        localStorage.getItem("token") &&
        localStorage.getItem("user") &&
        localStorage.getItem("tokenExpiration");
      if (hasLocalData) {
        console.log("Local data found, restoring auth state...");
        this.syncWithLocalStorage();
        if (this.isTokenExpired) {
          console.log("Token expired on page refresh, attempting refresh...");
          this.refreshToken().catch((error) => {
            console.log("Token refresh failed on page refresh:", error);
          });
        } else {
          console.log("Token valid on page refresh, starting session check...");
          this.startSessionCheck();
        }
        return true;
      } else {
        console.log("No local data found on page refresh");
        return false;
      }
    },

    // Method to ensure proper initialization
    ensureInitializationLegacy() {
      return this.ensureInitialization();
    },

    // Method to check if auth store is ready
    isReady() {
      return this.isInitialized && (this.token ? !this.isTokenExpired : true);
    },

    // Method to setup localStorage change listener for cache clearing detection
    setupStorageListener() {
      // Listen for storage events (fires when localStorage is modified in another tab or cleared)
      window.addEventListener("storage", (event) => {
        // Check if token was removed (cache cleared)
        if (event.key === "token" && event.newValue === null && event.oldValue) {
          console.log("Token removed from localStorage (possibly cache cleared), redirecting to login...");
          this.handleStorageCleared();
        }

        // Also handle when localStorage.clear() is called (key will be null)
        if (event.key === null) {
          console.log("localStorage cleared, redirecting to login...");
          this.handleStorageCleared();
        }
      });

      // Also periodically check if token still exists (for same-tab cache clear detection)
      this.startStorageMonitor();
    },

    // Start monitoring localStorage for token removal in same tab
    startStorageMonitor() {
      // Check every 2 seconds if the token still exists
      setInterval(() => {
        const currentToken = localStorage.getItem("token");

        // If we have a token in store but not in localStorage, cache was likely cleared
        if (this.token && !currentToken && !window.isAuthInitializing) {
          console.log("Token missing from localStorage (cache cleared in same tab), redirecting to login...");
          this.handleStorageCleared();
        }
      }, 2000);
    },

    // Handle when storage is cleared
    handleStorageCleared() {
      // Prevent multiple redirects
      if (window.isHandlingStorageCleared) {
        return;
      }
      window.isHandlingStorageCleared = true;

      // Clear the store state
      this.user = null;
      this.token = null;
      this.roles = [];
      this.permissions = [];
      this.tokenExpiration = null;
      this.businessLocation = null;
      this.isInitialized = false;

      // Stop session check
      this.stopSessionCheck();

      // Remove axios auth header
      delete axiosInstance.defaults.headers.common["Authorization"];

      // Redirect to login
      window.location.replace("/login?cache_cleared=true");
    },
  },
});
