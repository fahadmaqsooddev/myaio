// resources/js/app.js

import "./bootstrap";
import "../css/app.css";
import "../css/nprogress.css";
import "@mdi/font/css/materialdesignicons.css";
import "flag-icon-css/css/flag-icons.min.css";

import { createApp, useId } from "vue";
import { createPinia } from "pinia";
import App from "./App.vue";
import router from "./router";
import { useAuthStore } from "./store/auth";
import { useContentStore } from "./store/contentGenius";
import axiosInstance from "./plugins/axios";
import VueApexCharts from "vue3-apexcharts";
import { initPusherEvents } from "./plugins/pusher-events";


import * as Quill from "quill";
window.Quill = Quill;

// Import SweetAlert2
import Swal from "sweetalert2";

import Antd from "ant-design-vue";
import "ant-design-vue/dist/reset.css";
import { library } from "@fortawesome/fontawesome-svg-core";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import DataTable from "datatables.net-vue3";
import DataTablesCore from "datatables.net-dt";
import "datatables.net-dt/css/dataTables.dataTables.css";

// v-calendar (Vue 3)
import VCalendar from "v-calendar";
import "v-calendar/style.css";

import {
  faWrench,
  faArrowLeft,
  faDownload,
  faFileAlt,
  faPlus,
  faSearch,
  faListOl,
  faMapMarkerAlt,
  faUserShield,
  faBullhorn,
  faT,
  faAlignLeft,
  faImage,
  faLink,
  faKey,
  faHeading,
  faBrain,
  faShieldAlt,
  faMap,
  faCode,
  faRobot,
  faRocket,
  faSync,
  faTasks,
  faBuilding,
  faCommentDots,
  faQuestionCircle,
  faStar,
  faCloud,
  faBullhorn as faBullhorn2,
  faInbox,
  faFile,
  faChevronDown,
  faBriefcase,
  faLayerGroup,
  faListAlt,
  faCalendarAlt,
  faCog,
  faInfoCircle,
  faCloudUploadAlt,
  faTimes,
  faSyncAlt,
  faTrash,
  faEye,
  faEyeSlash,
  faChevronUp,
  faNewspaper,
  faBars,
  faCheckCircle,
  faPencil,
  faLocationDot,
  faRedo,
  faPlay,
  faFeatherAlt,
  faSquareCheck,
  faDotCircle,
  faPaperPlane,
  faPause,
  faEllipsisV,
  faEnvelope,
  faArrowRight,
  faTrashAlt,
  faUser,
  faUsers,
  faPlug,
  faKeyboard,
  faFileExport,
  faChartPie,
  faBell,
  faShareAlt,
  faCamera,
  faShoppingCart,
} from "@fortawesome/free-solid-svg-icons";

import {
  faFacebook,
  faInstagram,
  faGoogle,
} from "@fortawesome/free-brands-svg-icons";


library.add(
  faWrench,
  faArrowLeft,
  faDownload,
  faChevronDown,
  faFileAlt,
  faPlus,
  faSearch,
  faListOl,
  faMapMarkerAlt,
  faUserShield,
  faBullhorn,
  faT,
  faAlignLeft,
  faImage,
  faLink,
  faKey,
  faHeading,
  faBrain,
  faShieldAlt,
  faMap,
  faCode,
  faRobot,
  faRocket,
  faSync,
  faTasks,
  faBuilding,
  faCommentDots,
  faQuestionCircle,
  faStar,
  faCloud,
  faBullhorn2,
  faInbox,
  faFile,
  faChevronDown,
  faBriefcase,
  faLayerGroup,
  faListAlt,
  faCalendarAlt,
  faCog,
  faInfoCircle,
  faCloudUploadAlt,
  faTimes,
  faSyncAlt,
  faTrash,
  faEye,
  faEyeSlash,
  faChevronUp,
  faNewspaper,
  faBars,
  faCheckCircle,
  faPencil,
  faLocationDot,
  faRedo,
  faPlay,
  faFeatherAlt,
  faSquareCheck,
  faDotCircle,
  faPaperPlane,
  faPause,
  faEllipsisV,
  faEnvelope,
  faArrowRight,
  faTrashAlt,
  faUser,
  faUsers,
  faPlug,
  faKeyboard,
  faFileExport,
  faChartPie,
  faBell,
  faShareAlt,
  faCamera,
  faShoppingCart,
  faFacebook,
  faInstagram,
  faGoogle
);

DataTable.use(DataTablesCore);
const app = createApp(App);
const pinia = createPinia();

// make axios available as this.$axios in components
app.config.globalProperties.$axios = axiosInstance;

// Register SweetAlert2 globally
app.config.globalProperties.$swal = Swal;
window.Swal = Swal;

// Add global debug methods for troubleshooting
window.debugAuth = () => {
  const authStore = useAuthStore();
  console.log("=== AUTH DEBUG INFO ===");
  console.log("Auth Store State:", authStore.getAuthState());
  console.log("Local Storage:", {
    token: localStorage.getItem("token") ? "EXISTS" : "MISSING",
    user: localStorage.getItem("user") ? "EXISTS" : "MISSING",
    roles: localStorage.getItem("roles") ? "EXISTS" : "MISSING",
    permissions: localStorage.getItem("permissions") ? "EXISTS" : "MISSING",
    tokenExpiration: localStorage.getItem("tokenExpiration")
      ? "EXISTS"
      : "MISSING",
  });
  console.log("Performance Navigation:", {
    type: performance.navigation.type,
    typeText: performance.navigation.type === 1 ? "PAGE_REFRESH" : "OTHER",
  });
  console.log("======================");
};

window.testAuthRefresh = () => {
  const authStore = useAuthStore();
  console.log("Testing auth refresh...");
  authStore.handlePageRefresh();
};

window.forceRestoreAuth = () => {
  const authStore = useAuthStore();
  console.log("Force restoring auth from localStorage...");
  authStore.forceRestoreFromLocalStorage();
};

window.checkAuthState = () => {
  const authStore = useAuthStore();
  console.log("Current auth state:", {
    isInitialized: authStore.isInitialized,
    isReady: authStore.isReady(),
    isPageRefresh: authStore.isPageRefresh,
    isInCriticalState: authStore.isInCriticalState(),
    hasToken: !!authStore.token,
    isExpired: authStore.isTokenExpired,
  });
};

app.use(pinia);
app.use(Antd);
app.use(VCalendar);
app.component("font-awesome-icon", FontAwesomeIcon);
app.component("DataTable", DataTable);

app.component("apexchart", VueApexCharts);
app.component("font-awesome-icon", FontAwesomeIcon);
app.component("DataTable", DataTable);

// Global flag to prevent auth clearing during critical operations
window.isAuthInitializing = true;

// auth guard
const authStore = useAuthStore();

// Ensure auth store is properly initialized before mounting
const initializeApp = async () => {
  try {
    console.log("Starting app initialization...");

    // Always ensure the auth store is properly initialized first
    console.log("Ensuring auth store initialization...");

    // Protect auth data during page refresh
    authStore.protectAuthData();

    // Handle page refresh gracefully
    authStore.handlePageRefreshGracefully();

    const hasToken = authStore.ensureInitialization();
    const content = useContentStore()
    content.setTableLoadingState(false)
    content.saveLoadingState(false)
    // Wait a bit to ensure the store is fully initialized
    await new Promise((resolve) => setTimeout(resolve, 100));

    if (hasToken) {
      console.log("Token found, checking auth...");
      // Check authentication status
      await authStore.checkAuth();

      // Wait a bit more after auth check
      await new Promise((resolve) => setTimeout(resolve, 100));
    } else {
      console.log("No token found, proceeding without auth...");
    }

    // Final check to ensure the store is ready
    if (!authStore.isReady()) {
      console.log("Auth store not ready, waiting a bit more...");
      await new Promise((resolve) => setTimeout(resolve, 200));

      // Try to initialize again if still not ready
      if (!authStore.isReady()) {
        console.log("Forcing auth store initialization...");
        authStore.ensureInitialization();
      }
    }

    console.log("App initialization completed successfully");

    // Set global flag to false to allow normal auth operations
    window.isAuthInitializing = false;

    // Now that auth is initialized, we can safely use the router
    app.use(router);
  } catch (error) {
    console.error("Auth initialization failed:", error);
    // If auth fails, clear any stale data and continue
    authStore.safeClearAuth();

    // Set global flag to false even on error
    window.isAuthInitializing = false;

    // Even on error, we need to use the router
    app.use(router);
  } finally {
    // Mount the app only after auth initialization is complete
    console.log("Mounting app...");
    app.mount("#app");
    const userData = localStorage.getItem("user");
    const parsedUser = userData ? JSON.parse(userData) : null;
    const currentUserId = parsedUser?.id;
    initPusherEvents(currentUserId, router);
  }
};

// Don't start initialization until the DOM is ready
if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", initializeApp);
} else {
  initializeApp();
}

// Add global event listeners for session management
let idleTimer = null;
const IDLE_TIMEOUT = 5 * 60 * 1000; // 5 minutes

function resetIdleTimer() {
  if (idleTimer) {
    clearTimeout(idleTimer);
  }
  idleTimer = setTimeout(() => {
    console.log("User idle, checking session...");
    const authStore = useAuthStore();
    if (authStore.token && authStore.isTokenExpired) {
      authStore.forceLogout(true);
    }
  }, IDLE_TIMEOUT);
}

// Reset timer on user activity
["mousedown", "mousemove", "keypress", "scroll", "touchstart", "click"].forEach(
  (event) => {
    document.addEventListener(event, resetIdleTimer, true);
  }
);

// Start the idle timer
resetIdleTimer();

// Listen for localStorage changes (when token is deleted manually)
window.addEventListener("storage", (e) => {
  if (e.key === "token" && !e.newValue) {
    console.log("Token removed from localStorage, clearing auth...");
    const authStore = useAuthStore();

    // Only clear auth if we're not in the middle of a page refresh
    if (!document.hidden) {
      authStore.safeClearAuth();

      // Redirect to login if on a protected route
      const currentRoute = router.currentRoute.value;
      if (currentRoute.meta.requiresAuth) {
        router.push("/login");
      }
    }
  }
});

// global error handler
app.config.errorHandler = (error, vm, info) => {
  console.error(error);
  // Do not force logout on generic 401s here to avoid loops in production.
  // Interceptors and auth store already handle explicit expired/invalid.
};
