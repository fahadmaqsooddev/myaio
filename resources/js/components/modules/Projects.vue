<template>
  <div class="min-h-screen text-white p-6">
    <!-- Welcome Header -->
    <div class="mb-8">
      <h1 class="text-5xl font-semibold">
        Welcome back, {{ userData.full_name }}
      </h1>
    </div>

    <!-- Main Dashboard Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-8 items-stretch">
      <!-- AI Summary Overview Card -->
      <AISummaryOverview />

      <!-- Integrations – list style -->
      <div class="flex flex-col gap-3">
        <IntegrationItem title="Google Search Console" :icon="icons.gsc" :connected="authStore.user?.gsc_connected"
          :onConnect="connectGSC" />
        <IntegrationItem title="Google Business Profile" :icon="icons.gbp" :connected="authStore.user?.gbp_connected"
          :onConnect="connectGoogle" />
        <IntegrationItem title="Knowledge Graph" :icon="icons.kg" @edit="handleEditIntegration('knowledgeGraph')"
          @click="showCreateModal = true">
          <template #status>
            <div class="text-text-muted text-sm">
              {{ integrations.knowledgeGraph.completion }}% Complete
            </div>
          </template>
        </IntegrationItem>
        <IntegrationItem title="Google Analytics" :icon="icons.ga" :connected="integrations.ga.connected"
          :onConnect="handleConnectGA" />
      </div>
    </div>

    <!-- Website Analytics + Charts -->
    <div class="flex gap-3 flex-wrap mb-6">
      <WebsiteAnalysis title="Website Analytics" :stats="analyticsStore.stats" class="sm:min-w-full lg:min-w-fit" />
      <WebsitePillarBars title="Holistic SEO Pillars" :series="pillarSeries" :areaHeight="200" class="flex-1" />
      <div class="relative flex-1">
        <LineTrendCard
          title="Website Performance"
          :labels="labels"
          :series="series"
          :height="230"
          :width="{ sm: 370, md: 420, lg: 530 }"
          :show-legend="true"
        />

        <div
          v-if="!authStore.user?.gsc_connected"
            class="absolute top-0 left-0 w-full h-full bg-[#00000078] backdrop-blur-sm flex flex-col items-center justify-center text-white rounded-2xl"
        >
          <p class="text-lg font-semibold mb-2">Google Search Console</p>
          <button
            @click="connectGSC"
            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 my-2 rounded-lg font-medium transition"
          >
            Connect Now
          </button>
        </div>
      </div>
    </div>

    <!-- Content Tools Section -->
    <ContentToolsGrid title="Content Tools" :tools="contentTools" :per-page="contentPerPage"
      v-model:page="contentPage" />

    <!-- Banner -->
    <div class="w-full h-full bg-black">
      <img src="./../assets/images/home_banner.jpg" alt="banner" class="w-full object-contain" />
    </div>
  </div>

  <!-- Modals -->
  <CreateKnowledgeGraphModal v-model="showCreateModal" @update-settings="onKGUpdate" />
  <ConnectGoogleBusinessModal v-model="showGBPModal" />
  <GoogleSearchConsoleModal v-model="showGSCModal" />
  <Notification :show="notification.show" :message="notification.message" :type="notification.type"
  @close="closeNotification" />
</template>

<script setup>
import { ref, reactive, onMounted, watch } from "vue";
import { useAuthStore } from "../../store/auth";
import { useDashboardScoreStore } from "../../../js/store/dashboard";
import { useAnalyticsStore } from "../../store/analytics";
import { handleResponse } from "../../services/responseHandler";
import apiService from "../../services/apiService";

import AISummaryOverview from "./AISummaryOverview.vue";
import ContentToolsGrid from "../common/ContentToolsGrid.vue";
import WebsiteAnalysis from "../common/WebsiteAnalysis.vue";
import WebsitePillarBars from "../common/WebsitePillarBar.vue";
import LineTrendCard from "../common/LineTrendCard.vue";
import CreateKnowledgeGraphModal from "@/components/common/CreateKnowledgeGraphModal.vue";
import ConnectGoogleBusinessModal from "@/components/common/ConnectGoogleBusinessModal.vue";
import GoogleSearchConsoleModal from "@/components/common/CreateGoogleSearchConsole.vue";
import IntegrationItem from "./IntegrationItem.vue";
import { icons } from "@/utils/integrationIcons";
import { contentTool } from "../../utils/dashboardData";
import Notification from '@/components/common/Notification.vue'


// Stores
const dashboardStore = useDashboardScoreStore();
const authStore = useAuthStore();
const analyticsStore = useAnalyticsStore();

// State
const showCreateModal = ref(false);
const showGBPModal = ref(false);
const showGSCModal = ref(false);
const contentPage = ref(0);
const contentPerPage = 4;
const contentTools = ref(contentTool);

const integrations = reactive({
  googleBusiness: { name: "Demo Business Name" },
  gsc: { connected: false },
  knowledgeGraph: { completion: 65 },
  autopilot: { nextAnalysis: "in 5 days" },
  ga: { connected: false },
});

const userData = authStore.user;

// Sample chart data
const labels = ["JAN", "FEB", "MAR", "APR", "MAY", "JUN"];
const series = ref([
  { label: "Impressions", color: "#2B82F7", data: [] },
  { label: "Clicks", color: "#6739D6", data: [] },
]);

const pillarSeries = ref([
  { label: "Content", value: 0 },
  { label: "Authority", value: 0 },
  { label: "Technical", value: 0 },
  { label: "UX Signals", value: 0 },
]);
// --- watch ---

watch(
  () => authStore.user?.gsc_connected,
  (newVal) => {
    if (newVal === true) {
      (async () => {
        const gscData = dashboardStore.getGscMetricsTimeseries;

        if (!gscData || !gscData.length) {
          await getGscMetricsTimeseries();
        }

        if (dashboardStore.getGscMetricsTimeseries?.length) {
          series.value = [
            {
              label: "Impressions",
              color: "#2B82F7",
              data: dashboardStore.getGscMetricsTimeseries.map((item) => item.impressions),
            },
            {
              label: "Clicks",
              color: "#6739D6",
              data: dashboardStore.getGscMetricsTimeseries.map((item) => item.clicks),
            },
          ];
        }
      })();
    }
  },
  { immediate: true, deep: true }
);

// --- Methods ---
const getGscMetricsTimeseries = async () => {
  try {
    const endDate = new Date();
    const startDate = new Date();
    startDate.setMonth(startDate.getMonth() - 6);
    const payload = {
      site_url: authStore.user.project_url,
      start_date: formatDate(startDate),
      end_date: formatDate(endDate),
      country: "usa",
    };

    const response = await fetch(`/api/gsc/metrics-timeseries`, {
      method: "POST",
      headers: {
        "Authorization": `Bearer ${localStorage.getItem("token") || ""}`,
        "Content-Type": "application/json",
      },
      body: JSON.stringify(payload),
    });

    const data = await response.json();

    series.value = [
      {
        label: "Impressions",
        color: "#2B82F7",
        data: data.daily_data.map((item) => item.impressions),
      },
      {
        label: "Clicks",
        color: "#6739D6",
        data: data.daily_data.map((item) => item.clicks),
      },
    ];
      dashboardStore.setGscMetricsTimeseries(data);
  } catch (err) {
    console.error("Failed to fetch GSC metrics timeseries:", err);
  }
};

function formatDate(date) {
  return date.toISOString().split("T")[0];
}

const connectGSC = async () => {
  try {
    const { data } = await handleResponse(apiService.getGSCAuthUrl());
    if (data?.auth_url) window.location.href = data.auth_url;
  } catch (error) {
    console.error("❌ Error getting GSC redirect URL:", error);
  }
};
const connectGoogle = async () => {
  if (!authStore.isAuthenticated) return alert("Please log in first.");
  if (authStore.isTokenExpired) {
    alert("Session expired. Please log in again.");
    return authStore.forceLogout(true);
  }
  try {
    const { data } = await axios.get("/oauth/google/redirect/home", {
      baseURL: "",
      headers: {
        Authorization: `Bearer ${localStorage.getItem("token") || ""}`,
        Accept: "application/json",
      },
      withCredentials: true,
    });
    if (data?.auth_url) window.location.href = data.auth_url;
  } catch (error) {
    console.error("❌ Error connecting Google Business:", error);
    alert("Failed to connect to Google Business Profile. Please try again.");
  }
};
const fetchGBPAccessToken = async () => {
  if (!authStore.user?.gbp_connected) return;
  try {
    const userId = authStore.user?.id;
    if (!userId) return;
    const { data } = await handleResponse(apiService.getGBPAccessToken(userId));
    if (data?.access_token) {
      localStorage.setItem("gbp_access_token", data.access_token);
      return data.access_token;
    }
  } catch (error) {
    console.error("❌ Error fetching GBP access token:", error);
  }
};

const handleConnectGA = () => emit("connect-ga");

function onKGUpdate(payload) {
  if (payload?.completion)
    integrations.knowledgeGraph.completion = payload.completion;
}

// notifications
const notification = reactive({
  show: false,
  message: "",
  type: "info",
})


const showNotification = (message, type = "info") => {
  notification.message = message
  notification.type = type
  notification.show = true
}

const closeNotification = () => {
  notification.show = false
}

onMounted(async () => {
  if (authStore.user?.gsc_connected) {
    const gscData = dashboardStore.getGscMetricsTimeseries;

    if (!gscData || !gscData.length) {
     await getGscMetricsTimeseries();
    }
    if (dashboardStore.getGscMetricsTimeseries?.length) {
      series.value = [
        {
          label: "Impressions",
          color: "#2B82F7",
          data: dashboardStore.getGscMetricsTimeseries.map((item) => item.impressions),
        },
        {
          label: "Clicks",
          color: "#6739D6",
          data: dashboardStore.getGscMetricsTimeseries.map((item) => item.clicks),
        },
      ];
    }
  }

  const urlParams = new URLSearchParams(window.location.search);
  const errorParam = (urlParams.get("error") || "").toLowerCase();
  const gscStatus = urlParams.get("success");
  const gbpStatus = urlParams.get("gbp");

  if (errorParam.includes("insufficient_permissions")) {
    showNotification('Insufficient permissions to access google business profile. Please connect again.', 'error');

    urlParams.delete("error");
    const cleanedUrl =
      window.location.pathname +
      (urlParams.toString() ? "?" + urlParams.toString() : "");
    window.history.replaceState(null, "", cleanedUrl);

    return;
  }

  if (gscStatus === "connected") {
    authStore.updateGscConnectedStatus(true);
    urlParams.delete("success");
  }
  if (gbpStatus === "connected") {
    authStore.updateGbpConnectedStatus(true);
    urlParams.delete("gbp");
  }
  if (gscStatus === "connected" || gbpStatus === "connected") {
    const newUrl =
      window.location.pathname +
      (urlParams.toString() ? "?" + urlParams.toString() : "");
    window.history.replaceState(null, "", newUrl);
  }

  await fetchGBPAccessToken();
  const keywords = authStore.user.keywords.website_keywords;
  const firstKeyword = keywords.split(',')[0].trim();
  await analyticsStore.loadAnalytics(
    userData?.project_id,
    authStore.user?.project_url,
    firstKeyword
  );

  if (
    !dashboardStore.getPillars ||
    Object.keys(dashboardStore.getPillars).length === 0
  ) {
    const { data } = await handleResponse(
      apiService.holisticSeo({ domain: authStore.user?.project_url })
    );
    dashboardStore.setPillars(data.pillars || {});
    pillarSeries.value = [
      { label: "Content", value: data.pillars?.content ?? 0 },
      { label: "Authority", value: data.pillars?.authority ?? 0 },
      { label: "Technical", value: data.pillars?.technicals ?? 0 },
      { label: "UX Signals", value: data.pillars?.ux_signals ?? 0 },
    ];
  } else {
    const pillars = dashboardStore.getPillars;
    pillarSeries.value = [
      { label: "Content", value: pillars.content ?? 0 },
      { label: "Authority", value: pillars.authority ?? 0 },
      { label: "Technical", value: pillars.technicals ?? 0 },
      { label: "UX Signals", value: pillars.ux_signals ?? 0 },
    ];
  }
});
</script>

<style scoped>
/* Kept your animations */
.phone-container {
  transform: translateY(100px);
  opacity: 0;
  transition: all 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.phone-container .bg-shape-1 {
  transform: translateY(50px) skew(12deg, 12deg) rotate(12deg) scale(0.5);
  opacity: 0;
  transition: all 1.2s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.phone-container .bg-shape-2 {
  transform: translateY(30px) skew(-2deg, -2deg) rotate(6deg) scale(0.7);
  opacity: 0;
  transition: all 1.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.phone-container .phone-image {
  transform: translateY(80px) scale(1);
  opacity: 0;
  transition: all 1s cubic-bezier(0.34, 1.56, 0.64, 1);
}

.phone-animate {
  transform: translateY(0);
  opacity: 1;
}

.phone-animate .bg-shape-1 {
  transform: translateY(0) skew(12deg, 12deg) rotate(12deg) scale(1);
  opacity: 0.3;
  transition-delay: 0.1s;
}

.phone-animate .bg-shape-2 {
  transform: translateY(0) skew(-2deg, -2deg) rotate(6deg) scale(1);
  opacity: 0.2;
  transition-delay: 0.2s;
}

.phone-animate .phone-image {
  transform: translateY(0) scale(1.25);
  opacity: 1;
  transition-delay: 0.3s;
}
</style>
