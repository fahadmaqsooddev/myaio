<template>
  <div class="flex flex-col gap-1 px-10">
    <!-- Status Messages -->
    <div
      v-if="statusMessage"
      class="absolute top-5 right-5 px-4 py-3 rounded-md text-sm font-medium text-center text-white"
      :class="{
        'bg-blue-600 border border-blue-400': statusType === 'info',
        'bg-green-600 border border-green-400': statusType === 'success',
        'bg-red-600 border border-red-400': statusType === 'error',
      }"
    >
      {{ statusMessage }}
    </div>

    <!-- Header -->
    <div class="flex flex-1 justify-between mt-5">
      <div class="flex flex-col gap-1">
        <div class="text-xl font-semibold text-white">Website Overview</div>
        <div class="text-sm text-gray-300">
          Last crawled: {{ lastCrawledTime }}
        </div>
      </div>
      <div class="flex items-center flex-wrap gap-2 text-xs font-medium">
        <button @click="handleScope" class="btn text-white">Scope</button>
        <button
          @click="handleExport"
          :disabled="isExporting"
          class="btn text-white"
        >
          {{ isExporting ? "Exporting..." : "Export to Docs" }}
        </button>
        <button @click="handleShare" class="btn text-white">Share Audit</button>
        <button @click="handleGSC" class="btn text-white">GSC/GA</button>
      </div>
    </div>

    <!-- Metrics -->
    <div class="pl-10 pr-64 py-4 rounded-lg mt-5 bg-gray-800">
      <!-- skeleton -->
      <template v-if="isLoading">
        <div class="flex justify-between items-center gap-8">
          <div class="flex-1 space-y-2">
            <Skeleton width="30%" height="18px" />
            <div class="flex items-center gap-3">
              <Skeleton width="90px" height="22px" />
              <Skeleton width="120px" height="8px" borderRadius="9999px" />
            </div>
          </div>
          <div class="w-px bg-gray-700 h-12" />
          <div class="flex-1 space-y-2">
            <Skeleton width="40%" height="18px" />
            <Skeleton width="70px" height="22px" />
          </div>
          <div class="w-px bg-gray-700 h-12" />
          <div class="flex-1 space-y-2">
            <Skeleton width="40%" height="18px" />
            <Skeleton width="70px" height="22px" />
          </div>
        </div>
      </template>

      <!-- real -->
      <template v-else>
        <div class="flex justify-between items-center">
          <!-- Site Health -->
          <div class="flex flex-col">
            <div class="text-white text-xl font-medium mb-2">Site Health</div>
            <div class="flex items-center gap-2">
              <div class="text-white font-semibold text-xl whitespace-nowrap">
                {{ auditStore?.recentSiteHealth || 0 }}
                <span class="text-gray-400 font-normal text-sm">/1000</span>
              </div>
              <div class="w-24 bg-gray-600 rounded-full h-2">
                <div
                  class="h-2 rounded-full transition-all duration-300"
                  :style="{
                    background: 'rgb(31, 172, 71)',
                    width: `${siteHealthPercentage}%`,
                  }"
                />
              </div>
            </div>
          </div>

          <!-- Total Pages -->
          <div class="flex flex-col border-l pl-6">
            <div class="text-white text-xl font-medium mb-2">Total Pages</div>
            <div class="text-white font-semibold text-xl">
              {{ auditStore?.totalPages || 0 }}
            </div>
          </div>

          <!-- Total Issues -->
          <div class="flex flex-col border-l pl-6">
            <div class="text-white text-xl font-medium mb-2">Total Issues</div>
            <div class="text-white font-semibold text-xl">
              {{ auditStore?.totalIssues || 0 }}
            </div>
          </div>
        </div>
      </template>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-6">
      <!-- skeletons -->
      <template v-if="isLoading">
        <SkeletonCard class="col-span-1 md:col-span-2" height="250px" />
      </template>

      <!-- real charts -->
      <template v-else>
        <!-- Site Health Chart -->
        <div
          class="rounded-lg p-4 shadow-sm bg-gray-800 col-span-1 md:col-span-2"
        >
          <h3 class="text-xl font-semibold text-white mb-4">
            Site Health Changes
          </h3>
          <div ref="siteHealthChart" style="width: 100%; height: 250px"></div>
        </div>

        <!-- Pages Chart -->
        <div class="rounded-lg p-4 shadow-sm bg-gray-800">
          <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-semibold text-white">All Page Changes</h3>
          </div>
          <div ref="pagesChart" style="width: 100%; height: 250px"></div>
        </div>

        <!-- Issues Chart -->
        <div class="rounded-lg p-4 shadow-sm bg-gray-800">
          <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-semibold text-white">
              Total Issue Changes
            </h3>
          </div>
          <div ref="issuesChart" style="width: 100%; height: 250px"></div>
        </div>
      </template>
    </div>
  </div>

  <!-- Footer -->
  <div class="mx-10 grid grid-cols-1 md:grid-cols-3 gap-5 mt-6">
    <!-- skeletons -->
    <template v-if="isLoading">
      <SkeletonCard height="260px" />
      <SkeletonCard height="260px" />
      <SkeletonCard height="260px" />
    </template>

    <!-- real cards -->
    <template v-else>
      <!-- All Page Types -->
      <div class="rounded-lg p-4 shadow-sm bg-gray-800">
        <h3 class="text-xl font-semibold text-white mb-4">All Page Types</h3>
        <div ref="pageTypesChart" style="width: 100%; height: 200px"></div>
        <ul class="text-sm text-gray-300 mt-4 space-y-1">
          <li><span class="text-green-400">●</span> Success (2xx) 99</li>
          <li><span class="text-blue-400">●</span> Redirect (3xx) 1</li>
          <li><span class="text-red-400">●</span> Missing (4xx) 0</li>
          <li>
            <span class="text-gray-400">●</span> Forbidden/Blocked (403, 429) 0
          </li>
          <li><span class="text-red-600">●</span> Server Error (5xx) 0</li>
        </ul>
      </div>

      <!-- Site Indexability -->
      <div
        class="rounded-lg p-4 shadow-sm bg-gray-800 hover:bg-gray-700 transition cursor-pointer"
        @click="goToAuditDetail"
      >
        <h3 class="text-xl font-semibold text-white mb-4">Site Indexability</h3>
        <div ref="indexabilityChart" style="width: 100%; height: 200px"></div>

        <div class="text-sm text-gray-300 mt-4 text-center">
          Indexed pages:
          <span class="text-white font-semibold">{{
            auditStore.indexPagesCount
          }}</span>
        </div>

        <div class="text-sm text-gray-300 mt-4 text-center">
          Non-indexed pages:
          <span class="text-white font-semibold">
            {{ auditStore.totalPages - auditStore.indexPagesCount }}
          </span>
        </div>
      </div>

      <!-- Chrome UX Report -->
      <div class="rounded-lg p-4 shadow-sm bg-gray-800">
        <h3 class="text-xl font-semibold text-white mb-2">
          Chrome User Experience Report
        </h3>
        <p class="text-sm text-gray-400 mb-4">
          Last update: August 21, 2025 at 6:05 am
        </p>

        <div class="bg-red-900 text-red-200 px-3 py-2 rounded-md text-sm mb-4">
          Core Web Vitals Failed
        </div>

        <div class="flex justify-between items-center mb-2">
          <span class="text-gray-300">Cumulative Layout Shift</span>
          <span class="text-red-400 font-medium">0.27 (Bad)</span>
        </div>
        <div class="flex justify-between items-center mb-2">
          <span class="text-gray-300">First Contentful Paint</span>
          <span class="text-red-400 font-medium">3296 ms (Slow)</span>
        </div>
        <div class="flex justify-between items-center">
          <span class="text-gray-300">Largest Contentful Paint</span>
          <span class="text-red-400 font-medium">5001 ms (Slow)</span>
        </div>
      </div>
    </template>
  </div>

  <!-- Modal -->
  <GoogleIntegrationModal
    :visible="showGoogleIntegrationModal"
    @close="showGoogleIntegrationModal = false"
  />
</template>

<script>
import {
  ref,
  reactive,
  computed,
  onMounted,
  onUnmounted,
  watch,
  nextTick,
} from "vue";
import * as echarts from "echarts";
import { useAuditStore } from "@/store/useAuditStore";
import GoogleIntegrationModal from "./GoogleIntegrationModal.vue";
import { useAuthStore } from "@/store/auth";
import apiService from "../../../services/apiService";
import { handleResponse } from "../../../services/responseHandler";
// skeletons
import Skeleton from "../../../components/common/Skeleton.vue";
import SkeletonCard from "../../../components/common/SkeletonCard.vue";
import SkeletonList from "../../../components/common/SkeletonList.vue";
import { useRouter } from "vue-router";

export default {
  name: "AuditOverview",
  components: { GoogleIntegrationModal, Skeleton, SkeletonCard, SkeletonList },

  setup() {
    const auditStore = useAuditStore();
    console.log('audt site healt',auditStore.recentSiteHealth);
    
    const authStore = useAuthStore();
    const router = useRouter();

    const goToAuditDetail = () => {
      router.push("/dashboard/site-metrics/index-pages");
    };
    // unified loading flag for template
    const isLoading = computed(() => auditStore.loading === true);

    // ─── State ─────────────────────────────
    const isExporting = ref(false);
    const isRecrawling = ref(false);
    const statusMessage = ref("");
    const statusType = ref("info");
    const lastCrawledTime = ref("—");
    const showGoogleIntegrationModal = ref(false);
    const showScopeModal = ref(false);
    const showTooltip = ref(false);

    // chart refs
    const siteHealthChart = ref(null);
    const pagesChart = ref(null);
    const issuesChart = ref(null);
    const pageTypesChart = ref(null);
    const indexabilityChart = ref(null);

    // ECharts instances
    let siteHealthInstance,
      pagesInstance,
      issuesInstance,
      pageTypesInstance,
      indexabilityInstance;

    // ─── Computed ─────────────────────────
    const siteHealthPercentage = computed(() =>
      auditStore.recentSiteHealth
        ? (auditStore.recentSiteHealth / 1000) * 100
        : 0
    );

    // ─── Renderers ────────────────────────
    const renderSiteHealth = () => {
      if (!siteHealthChart.value || !auditStore.siteHealthHistory?.length)
        return;
      siteHealthInstance?.dispose();
      siteHealthInstance = echarts.init(siteHealthChart.value);

      const data = auditStore.siteHealthHistory || [];
      const dates = data.map((d) =>
        new Date(d.date).toLocaleDateString("en-GB", {
          day: "numeric",
          month: "short",
        })
      );
      const values = data.map((d) => Number(d.site_health || 0));

      siteHealthInstance.setOption({
        tooltip: { trigger: "axis" },
        grid: { left: "3%", right: "4%", bottom: "3%", containLabel: true },
        xAxis: { type: "category", data: dates, axisLabel: { color: "#ccc" } },
        yAxis: { type: "value", axisLabel: { color: "#ccc" } },
        series: [
          {
            name: "Site Health",
            type: "bar",
            data: values,
            itemStyle: { color: "#1FAC47" },
            label: {
              show: true,
              position: "top",
              color: "#1FAC47",
              fontWeight: "bold",
            },
          },
        ],
      });
    };

    const renderPages = () => {
      if (!pagesChart.value || !auditStore.pagesHistory) return;
      pagesInstance?.dispose();
      pagesInstance = echarts.init(pagesChart.value);

      const obj = auditStore.pagesHistory || {};
      const dates = Object.keys(obj);
      const values = Object.values(obj).map((v) => Number(v) || 0);

      pagesInstance.setOption({
        tooltip: { trigger: "axis" },
        grid: { left: "3%", right: "4%", bottom: "3%", containLabel: true },
        xAxis: { type: "category", data: dates, axisLabel: { color: "#ccc" } },
        yAxis: { type: "value", axisLabel: { color: "#ccc" } },
        series: [
          {
            name: "Pages",
            type: "bar",
            data: values,
            itemStyle: { color: "#3b82f6" },
          },
        ],
      });
    };

    const renderIssues = () => {
      if (!issuesChart.value || !auditStore.issuesHistory) return;
      issuesInstance?.dispose();
      issuesInstance = echarts.init(issuesChart.value);

      const obj = auditStore.issuesHistory || {};
      const dates = Object.keys(obj);
      const values = Object.values(obj).map((v) => Number(v) || 0);

      issuesInstance.setOption({
        tooltip: { trigger: "axis" },
        grid: { left: "3%", right: "4%", bottom: "3%", containLabel: true },
        xAxis: { type: "category", data: dates, axisLabel: { color: "#ccc" } },
        yAxis: { type: "value", axisLabel: { color: "#ccc" } },
        series: [
          {
            name: "Issues",
            type: "bar",
            data: values,
            itemStyle: { color: "#ef4444" },
          },
        ],
      });
    };

    // Single-slice donut driven by index_pages_count
    // Replace your renderIndexability with this:
    const renderIndexability = () => {
      if (!indexabilityChart.value) return;

      // init (reuse instance if it already exists)
      if (!indexabilityInstance) {
        indexabilityInstance = echarts.init(indexabilityChart.value);
      }

      // Robust numbers with fallbacks
      const rawTotal =
        Number(
          auditStore.totalPages ??
            auditStore.auditedSite?.projects?.total_pages ??
            0
        ) || 0;
      const rawIndexed =
        Number(
          auditStore.indexPagesCount ??
            auditStore.auditedSite?.index_pages_count ??
            0
        ) || 0;

      // If API doesn't give total but gives indexed, treat total as at least indexed
      const total = Math.max(rawTotal, rawIndexed);
      const indexed = Math.min(total, Math.max(0, rawIndexed));
      const nonIndexed = Math.max(0, total - indexed);

      // Always show both slices (fall back to a single grey slice when total==0)
      const data =
        total > 0
          ? [
              {
                value: indexed,
                name: "Indexed",
                itemStyle: { color: "#22c55e" },
              },
              {
                value: nonIndexed,
                name: "Non-indexed",
                itemStyle: { color: "#ef4444" },
              },
            ]
          : [{ value: 1, name: "No data", itemStyle: { color: "#374151" } }];

      // Center label shows "indexed/total"
      const centerText = total > 0 ? `${indexed}/${total}` : "—";

      indexabilityInstance.setOption(
        {
          tooltip: { trigger: "item", formatter: "{b}: {c} ({d}%)" },
          series: [
            {
              type: "pie",
              radius: ["60%", "80%"],
              avoidLabelOverlap: true,
              label: { show: false },
              data,
            },
          ],
          graphic: {
            type: "text",
            left: "center",
            top: "center",
            style: {
              text: centerText,
              fill: "#fff",
              fontSize: 18,
              fontWeight: 600,
            },
          },
        },
        true // notMerge: replace old option to avoid stale slices
      );
    };

    // Static footer donut (still placeholder)
    const ensurePageTypes = () => {
      if (!pageTypesChart.value || pageTypesInstance) return;
      pageTypesInstance = echarts.init(pageTypesChart.value);
      pageTypesInstance.setOption({
        tooltip: { trigger: "item" },
        series: [
          {
            type: "pie",
            radius: ["60%", "80%"],
            avoidLabelOverlap: false,
            label: { show: false },
            data: [
              {
                value: 99,
                name: "Success (2xx)",
                itemStyle: { color: "#22c55e" },
              },
              {
                value: 1,
                name: "Redirect (3xx)",
                itemStyle: { color: "#3b82f6" },
              },
              {
                value: 0,
                name: "Missing (4xx)",
                itemStyle: { color: "#ef4444" },
              },
              {
                value: 0,
                name: "Forbidden (403,429)",
                itemStyle: { color: "#6b7280" },
              },
              {
                value: 0,
                name: "Server Error (5xx)",
                itemStyle: { color: "#b91c1c" },
              },
            ],
          },
        ],
      });
    };

    const renderAllCharts = async () => {
      await nextTick(); // ensure DOM refs exist
      renderSiteHealth();
      renderPages();
      renderIssues();
      ensurePageTypes();
      renderIndexability();
    };

    // ─── Fetch API ─────────────────────────
    const fetchAudit = async () => {
      const project_id = authStore.user?.project_id;
      const project_url = authStore.user?.project_url;
      if (!project_id || !project_url) return;

      auditStore.setLoading(true);
      try {
        const res = await handleResponse(
          apiService.fetchAuditedSites(project_id, project_url),
          {
            successMsg: "Audit data fetched successfully!",
            errorMsg: "Network error while fetching audit data.",
          }
        );
        if (res.success && res.data?.data) {
          auditStore.setAuditData(res.data.data);
        }
      } finally {
        auditStore.setLoading(false);
      }
    };

    // ─── Lifecycle ─────────────────────────
    onMounted(async () => {
      auditStore.setLoading(true);
      await fetchAudit();
      await renderAllCharts();
      window.addEventListener("resize", handleResize);
    });

    // Re-render when data arrives AND loading becomes false
    watch(
      () => [auditStore.auditedSite, isLoading.value],
      async ([site, loading]) => {
        if (!site || loading) return;
        await renderAllCharts();
      },
      { deep: true }
    );

    // Also guard the first flip of isLoading -> false
    watch(
      () => isLoading.value,
      async (loading) => {
        if (loading) return;
        await renderAllCharts();
      },
      { immediate: true }
    );

    onUnmounted(() => {
      siteHealthInstance?.dispose();
      pagesInstance?.dispose();
      issuesInstance?.dispose();
      pageTypesInstance?.dispose();
      indexabilityInstance?.dispose();
      window.removeEventListener("resize", handleResize);
    });

    const handleResize = () => {
      siteHealthInstance?.resize();
      pagesInstance?.resize();
      issuesInstance?.resize();
      pageTypesInstance?.resize();
      indexabilityInstance?.resize();
    };

    // ─── UI Actions ───────────────────────
    const handleExport = () => (statusMessage.value = "Report exported!");
    const handleShare = () => (statusMessage.value = "Audit link copied!");
    const handleGSC = () => (showGoogleIntegrationModal.value = true);
    const handleRecrawl = async () => {
      isRecrawling.value = true;
      statusMessage.value = "Recrawling...";
      setTimeout(() => {
        isRecrawling.value = false;
        statusMessage.value = "Recrawl complete!";
      }, 3000);
    };

    console.log("auditStore", auditStore.indexPagesCount);

    return {
      // stores
      auditStore,
      // loading & UI
      isLoading,
      siteHealthPercentage,
      statusMessage,
      statusType,
      lastCrawledTime,
      isExporting,
      isRecrawling,
      showGoogleIntegrationModal,
      showScopeModal,
      showTooltip,
      // chart refs
      siteHealthChart,
      pagesChart,
      issuesChart,
      pageTypesChart,
      indexabilityChart,
      // actions
      handleExport,
      handleShare,
      handleGSC,
      handleRecrawl,
      goToAuditDetail,
    };
  },
};
</script>
