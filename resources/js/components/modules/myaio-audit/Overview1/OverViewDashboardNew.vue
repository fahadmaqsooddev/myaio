<template>
  <div class="flex gap-3 flex-wrap">
    <WebsiteAnalysis
      :key="metricsKey"
      title="Website Analytics"
      sub-title="All deployed changes are optimizing your website to boost rankings and improve visibility."
      :stats="dashboardData.metrics"
      class="flex-1"
    />

    <!-- Right Side Integrations -->
    <div class="flex flex-col gap-3 flex-1 justify-center">
      <IntegrationItem
        title="Google Search Console"
        :icon="icons.gsc"
        :connected="auth?.user?.gsc_connected"
        :onConnect="connectGSC"
      />
      <IntegrationItem
        title="Google Business Profile"
        :icon="icons.gbp"
        :connected="auth?.user?.gbp_connected"
        :onConnect="connectGoogle"
      />
    </div>
  </div>

  <CreateKnowledgeGraphModal v-model="showCreateModal" />
  <AutoPilotSettingsModal v-model="showAutoPilotSettingsModal" />
  <ConnectGoogleBusinessModal v-model="showGBPModal" />
  <GoogleSearchConsoleModal v-model="showGSCModal" />
</template>

<script setup>
import axios from "axios";
import {
  ref,
  reactive,
  onMounted,
  watch,
} from "vue";
import CreateKnowledgeGraphModal from "@/components/common/CreateKnowledgeGraphModal.vue";
import AutoPilotSettingsModal from "@/components/common/AutoPilotSettingsModal.vue";
import ConnectGoogleBusinessModal from "@/components/common/ConnectGoogleBusinessModal.vue";
import GoogleSearchConsoleModal from "@/components/common/CreateGoogleSearchConsole.vue";
import apiService from "../../../../services/apiService";
import { handleResponse } from "../../../../services/responseHandler";
import WebsiteAnalysis from "../../../common/WebsiteAnalysis.vue";
import { useAuthStore } from "../../../../../js/store/auth";
import { useNotificationStore } from "../../../../../js/store/notification";
import { useDashboardScoreStore } from "../../../../../js/store/dashboard";
import { icons } from "@/utils/integrationIcons";
import IntegrationItem from "../../IntegrationItem.vue";
import { useAnalyticsStore } from "../../../../store/analytics";

const analyticsStore = useAnalyticsStore();
const props = defineProps({
  websiteData: {
    type: Object,
    default: () => ({}),
  },
});
const auth = ref(useAuthStore());
const notificationStore = useNotificationStore();
const dashboardStore = useDashboardScoreStore();

//state
const showCreateModal = ref(false);
const token = localStorage.getItem("token");
const showAutoPilotSettingsModal = ref(false);
const showGBPModal = ref(false);
const showGSCModal = ref(false);
const keyword = ref("");
const connectGSC = async () => {
  try {
    const { data } = await handleResponse(apiService.getGSCAuthUrl());
    if (data?.auth_url) window.location.href = data.auth_url;
  } catch (error) {
    console.error("❌ Error getting GSC redirect URL:", error);
  }
};
const connectGoogle = async () => {
  if (!auth?.isAuthenticated) return alert("Please log in first.");
  if (auth?.isTokenExpired) {
    alert("Session expired. Please log in again.");
    return auth?.forceLogout(true);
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

// Reactive data structure - easily replaceable with API responses
const dashboardData = reactive({
  score: { value: 0, total: 0 },
  metrics: [
    {
      label: "Optimization Score",
      value: 0,
      total: 0,
    },
    {
      label: "Flawless Pages",
      value: 0,
      total: 0,
    },
    {
      label: "Issues Fixed",
      value: 0,
      total: 0,
    },
  ],
  seoEngagement: { isEngaged: false },
  tasks: { completed: 0, total: 0 },
  timeSaved: { value: "" },
  quota: { status: "" },
  report: { url: "" },
});

const integrations = reactive({
  googleBusiness: {
    name: "Demo Business Name",
  },
  gsc: {
    connected: false, // or true to test "Connected" badge
  },
  knowledgeGraph: {
    completion: 65,
  },
  autopilot: {
    nextAnalysis: "in 5 days",
  },
});

const user = JSON.parse(localStorage.getItem("user") || "{}");
const projectId = user?.project_id;

// Define emits for parent component communication
const emit = defineEmits([
  "recrawl",
  "toggle-seo-engagement",
  "scan",
  "deploy-all",
  "view-tasks",
  "edit-integration",
  "connect-gsc",
  "view-time-saved",
  "view-quota",
  "view-report",
]);
const metricsKey = ref(0); // make sure this exists

// Event handlers - easily replaceable with API calls
const handleRecrawl = () => {
  emit("recrawl");
};

watch(
  () => dashboardData.seoEngagement.isEngaged,
  (val) => {
    emit("toggle-seo-engagement", val);
  }
);
const handleScan = () => {
  emit("scan");
};

const handleDeployAll = () => {
  emit("deploy-all");
};

const handleViewTasks = () => {
  emit("view-tasks");
};

const handleEditIntegration = (type) => {
  emit("edit-integration", type);
};

const handleConnectGSC = () => {
  emit("connect-gsc");
};

const handleViewTimeSaved = () => {
  emit("view-time-saved");
};

const handleViewQuota = () => {
  emit("view-quota");
};

const handleViewReport = () => {
  emit("view-report");
};
const handleViewTask = () => {
  emit("view-task");
};
const getSiteMatricScore = async () => {
  if (!keyword.value) {
    notificationStore.error("The Keyword Field is required", 5000);
    return;
  }

  dashboardData.metrics[0].loading = true;
  metricsKey.value += 1;
  const response = await fetch("/api/site-metrics/overview", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      Authorization: `Bearer ${token}`,
    },
    body: JSON.stringify({
      website: auth.value?.user?.project_url,
      keyword: keyword.value,
    }),
  });
  const data = await response.json();
  dashboardStore.setOverWallScore(data.overallScore);
  const payload = {
    data: {
      data: {
        healthy_pages: data.overallScore,
      },
    },
  };
  const normalized = normalizeOverview(payload);
  dashboardData.metrics[0].value = normalized.healthy_pages;
  dashboardData.metrics[0].total = 100;
  dashboardData.metrics[0].loading = false;
  metricsKey.value += 1;
  keyword.value = "";
};

function normalizeOverview(payload) {
  const root = payload?.data.data ?? payload;

  // console.log("root", root);
  const obj = Array.isArray(root) ? root[0] : root || {};

  const total_pages_found = Number(obj?.total_pages_found ?? 0);
  const healthy_pages = Number(obj?.healthy_pages ?? 0);
  const crawler_issues_total = Number(obj?.crawler_issues_total ?? 0);
  const issues_fixed = Number(obj?.issues_fixed ?? 0);

  return {
    total_pages_found,
    healthy_pages,
    crawler_issues_total,
    issues_fixed,
  };
}

async function loadDashboardData() {
  try {
    const res = await handleResponse(apiService.fetchOverviewData(projectId));
    if (!res?.success) return;

    const {
      total_pages_found,
      healthy_pages,
      crawler_issues_total,
      issues_fixed,
    } = normalizeOverview(res);
    const safeTotalPages = total_pages_found; // avoid 0 totals
    const safeIssuesTot = crawler_issues_total;

    const flawlessPages = Math.max(total_pages_found - crawler_issues_total, 0);

    dashboardData.metrics = [
      {
        label: "Optimization Score",
        value: healthy_pages, // progress = healthy / total
        total: safeTotalPages,
      },
      {
        label: "Flawless Pages",
        value: flawlessPages, // total - issues
        total: safeTotalPages,
      },
      {
        label: "Issues Fixed",
        value: issues_fixed, // fixed out of total issues
        total: safeIssuesTot,
      },
    ];

    metricsKey.value += 1; // re-mount WebsiteAnalysis to refresh cached data
  } catch (err) {
    console.error("Error loading dashboard data:", err);
  }
}

onMounted(async () => {
  const user = JSON.parse(localStorage.getItem("user") || "{}");
  if (!user?.project_id || !user?.project_url) return;

  // ✅ Load the analytics store (same as Project.vue)
  await analyticsStore.loadAnalytics(user.project_id, user.project_url);

  // ✅ Sync local dashboardData.metrics with store stats (for WebsiteAnalysis)
  dashboardData.metrics = analyticsStore.stats.map((stat) => ({
    label: stat.label,
    value: stat.value,
    total: stat.total,
  }));

  metricsKey.value += 1; // force refresh of the WebsiteAnalysis component
});
</script>

<style scoped>
/* Custom styles for exact matching */
.fa-duotone-group .opacity-40 {
  opacity: 0.4;
}

/* Select none for SVG */
.select-none {
  user-select: none;
}

/* Responsive adjustments */
@media (max-width: 1024px) {
  .grid-cols-2 {
    grid-template-columns: 1fr;
  }
}
</style>
