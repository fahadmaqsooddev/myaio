<template>
  <div :class="['rounded-xl p-6 bg-surface-base text-white', containerClass]">
    <!-- Header -->
    <div class="mb-10">
      <div class="flex items-center justify-between">
        <!-- Left Side -->
        <div>
          <h2 :class="['text-lg font-semibold', titleClass]">{{ title }}</h2>
          <div v-if="subTitle" class="text-text-muted text-xs">
            {{ subTitle }}
          </div>
        </div>

        <!-- Right Side -->
        <!-- <div class="flex flex-col items-end gap-1">
          <button
            v-if="!analyticsStore.loading"
            @click="showConfirmationModal"
            :disabled="notif.isCrawling"
            class="flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-500 hover:to-purple-500 disabled:from-gray-600 disabled:to-gray-700 text-white text-sm font-medium rounded-lg transition-all duration-200 transform hover:scale-105 disabled:scale-100 disabled:cursor-not-allowed shadow-lg hover:shadow-xl disabled:shadow-none"
          >
            <svg
              :class="['w-4 h-4', { 'animate-spin': notif.isCrawling }]"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
              />
            </svg>
            <span v-if="!notif.isCrawling">Recrawl</span>
            <span v-else>Crawling...</span>
          </button>
          <div
            v-if="!analyticsStore.loading && analyticsStore.lastRecrawlAt"
            class="text-xs text-gray-400 italic mt-1"
          >
            Last Crawled:
            {{
              dayjs(analyticsStore.lastRecrawlAt).format("DD MMM YYYY, hh:mm A")
            }}
          </div>
        </div> -->
      </div>
    </div>

    <!-- Loading State -->
    <div
      v-if="analyticsStore.loading"
      class="flex justify-center items-center min-h-[200px]"
    >
      <div class="text-center">
        <!-- Spinner -->
        <div class="relative mb-4">
          <div
            class="w-16 h-16 border-4 border-gray-600 border-t-blue-500 rounded-full animate-spin mx-auto"
          ></div>
          <div
            class="absolute inset-0 w-16 h-16 border-4 border-transparent border-r-purple-500 rounded-full animate-spin mx-auto"
            style="animation-delay: 0.1s; animation-direction: reverse"
          ></div>
        </div>

        <h3 class="text-lg font-semibold text-white">Loading Analytics</h3>
        <p class="text-sm text-gray-400">Fetching your website data...</p>
      </div>
    </div>

    <!-- Chart + Stats -->
    <div v-else class="flex justify-start gap-4 flex-wrap">
      <!-- Stats -->
      <div class="flex flex-col gap-4 text-center">
        <div
          v-for="(stat, i) in analyticsStore.stats"
          class="flex gap-2"
          :key="i"
        >
          <!-- 🔴 THIS is the part you must update -->
          <div
            class="w-2 rounded-full"
            :style="{
              background: stat.label.toLowerCase().includes('optimization')
                ? getScoreColor(stat.value) // dynamic red/blue/green for Optimization Score
                : stat.color,
            }"
          ></div>

          <div class="flex flex-col gap-0.5 items-start">
            <span :class="['text-xs text-nowrap', statLabelClass]">
              {{ stat.label }}
            </span>
            <div :class="['text-base', statValueClass]">
              {{ stat.value }}/
              <span :class="statTotalClass">{{ stat.total }}</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Doughnut Chart -->
      <div class="relative !flex-1" :style="chartBoxStyle">
        <Doughnut :data="chartData" :options="finalOptions" :key="chartKey" />

        <!-- Dynamic value badge -->
        <div
          class="px-2 py-1 rounded text-sm font-medium absolute bottom-0 left-1/2 -translate-x-1/2 text-center"
          :style="{ background: getScoreColor(analyticsStore.stats[0].value) }"
        >
          {{ analyticsStore.stats[0].value }}/{{
            analyticsStore.stats[0].total
          }}
        </div>
      </div>
    </div>

    <!-- Recrawl Modal -->
    <div
      v-if="showModal"
      class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 backdrop-blur-sm"
      @click.self="closeModal"
    >
      <div
        class="bg-gray-800 rounded-xl p-6 max-w-md w-full mx-4 border border-gray-700 shadow-2xl"
      >
        <!-- Header -->
        <div class="flex items-center justify-between mb-4">
          <h3 class="text-lg font-semibold text-white">Confirm Recrawl</h3>
          <button
            @click="closeModal"
            class="text-gray-400 hover:text-white transition-colors duration-200"
          >
            ✕
          </button>
        </div>

        <!-- Content -->
        <p class="text-gray-300 text-sm leading-relaxed mb-4">
          Are you sure you want to start a new site recrawl? This will update
          all SEO metrics.
        </p>

        <!-- Actions -->
        <div class="flex gap-3 justify-end">
          <button
            @click="closeModal"
            :disabled="notif.isCrawling"
            class="px-4 py-2 text-gray-300 bg-gray-700 hover:bg-gray-600 disabled:bg-gray-700 disabled:text-gray-500 rounded-lg font-medium transition-colors duration-200 disabled:cursor-not-allowed"
          >
            Cancel
          </button>
          <button
            @click="confirmRecrawl"
            :disabled="notif.isCrawling"
            class="px-4 py-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg font-medium transition-all duration-200 disabled:cursor-not-allowed flex items-center gap-2"
          >
            <span v-if="!notif.isCrawling">Yes, Start Recrawl</span>
            <span v-else>Starting...</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed,watch } from "vue";
import { Doughnut } from "vue-chartjs";
import { Chart as ChartJS, ArcElement, Tooltip, Legend } from "chart.js";
import { useAnalyticsStore } from "@/store/reportanalytics";
import { useCrawlerNotificationStore } from "@/store/useCrawlerNotificationStore";
import { handleResponse } from "@/services/responseHandler";
import apiService from "@/services/apiService";
import dayjs from "dayjs";
import relativeTime from "dayjs/plugin/relativeTime";

dayjs.extend(relativeTime);

ChartJS.register(ArcElement, Tooltip, Legend);

// Props
const props = defineProps({
  title: { type: String, default: "Report Analytics" },
  subTitle: { type: String, default: "" },
  containerClass: { type: String, default: "" },
  titleClass: { type: String, default: "" },
  statLabelClass: { type: String, default: "text-white" },
  statValueClass: { type: String, default: "text-base" },
  statTotalClass: { type: String, default: "text-text-muted" },
  chartWidth: { type: [Number, String], default: 320 },
  chartHeight: { type: [Number, String], default: 180 },
});

// Stores
const analyticsStore = useAnalyticsStore();
const notif = useCrawlerNotificationStore();
const emit = defineEmits(["overview-ready"]);

// UI State
const showModal = ref(false);
const chartKey = ref(0);

// Chart Options
const chartBoxStyle = computed(() => ({
  width:
    typeof props.chartWidth === "number"
      ? `${props.chartWidth}px`
      : props.chartWidth,
  height:
    typeof props.chartHeight === "number"
      ? `${props.chartHeight}px`
      : props.chartHeight,
}));

function getScoreColor(value) {
  if (value >= 90) return "#16a34a";
  if (value >= 80) return "#2563eb";
  return "#dc2626";
}

const baseOptions = {
  responsive: true,
  maintainAspectRatio: false,
  plugins: { legend: { display: false }, tooltip: { enabled: false } },
  layout: { padding: { top: 8, bottom: 8 } },
};
const finalOptions = computed(() => baseOptions);

// Helpers
function toDatasetValues(value, total) {
  if (!Number.isFinite(total) || total <= 0) return [0, 1];
  const v = Math.max(0, Math.min(value ?? 0, total));
  const rest = Math.max(0, total - v);
  return v === 0 && rest === 0 ? [0, 1] : [v, rest];
}

const chartData = computed(() => {
  return {
    datasets: analyticsStore.stats.map((stat, index) => {
      const datasetValues = toDatasetValues(stat.value, stat.total);

      const color = stat.label.toLowerCase().includes("optimization")
        ? getScoreColor(stat.value)
        : stat.color;

      return {
        label: stat.label,
        data: datasetValues,
        backgroundColor: [color, "rgba(55, 65, 81, 0.2)"],
        borderWidth: 0,
        circumference: 180,
        rotation: 270,
        radius: `${100 - index * 5}%`,
        cutout: `${60 - index * 10}%`,
        spacing: 0,
      };
    }),
  };
});

// Modal
function showConfirmationModal() {
  showModal.value = true;
}
function closeModal() {
  if (!notif.isCrawling) showModal.value = false;
}

const overviewObj = computed(() => {


  console.log("Analytics Store Data",analyticsStore);
  // NOTE: yahan aap apne store me jis name se overview save kar rahe ho,
  // usko match kar lena. Main ne multiple fallbacks rakhe hain.

  const raw =
    analyticsStore.overview ||
    analyticsStore.overviewData ||
    analyticsStore.overview_stats ||
    analyticsStore.website_overview ||
    null;

  // agar API format { data: [ {...} ] } ho
  if (raw?.data?.[0]) return raw.data[0];

  // agar direct object ho
  if (raw && typeof raw === "object") return raw;

  return null;
});



watch(
  () => analyticsStore.overview,
  (v) => console.log("✅ overview in store:", v),
  { immediate: true }
);


// ✅ jab bhi overview aaye, parent ko emit kar do
watch(
  overviewObj,
  (obj) => {
    if (!obj) return;

    emit("overview-ready", {
      total_pages_found: obj.total_pages_found ?? 0,
      healthy_pages: obj.healthy_pages ?? 0,
      crawler_issues_total: obj.crawler_issues_total ?? 0,
      issues_fixed: obj.issues_fixed ?? 0,
      // previous_crawl: obj.previous_crawl ?? null, // optional
    });
  },
  { immediate: true }
);

// Recrawl Action
async function confirmRecrawl() {
  const user = JSON.parse(localStorage.getItem("user") || "{}");
  const projectId = user?.project_id;
  if (!projectId) return;

  notif.startCrawl();
  try {
    await handleResponse(apiService.recrawlSite(projectId));
    showModal.value = false;
    // Optionally reload analytics after crawl
    setTimeout(() => {
      analyticsStore.loadAnalytics(projectId, user.project_url);
    }, 2000);
  } catch (err) {
    console.error("❌ Recrawl error:", err);
  }
}

console.log("analyticsStore.lastRecrawlAt", analyticsStore.lastRecrawlAt);
</script>
