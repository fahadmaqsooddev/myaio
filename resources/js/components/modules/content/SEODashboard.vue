<template>
  <div class="min-h-screen text-white">

  <div class="border-b border-[#1F1F1F] bg-[#0B0C0E] px-6 pt-4 pb-2">
    <div class="flex flex-wrap items-center justify-between gap-4">

    <!-- Left Section (URL + Location) -->
    <div class="flex items-center space-x-4">
      <button
        class="text-white transition-colors hover:text-gray-300"
        @click="$emit('back')"
      >
        <ArrowLeft />
      </button>

      <!-- URL -->
      <div class="flex items-center space-x-2">
        <a
          :href="auditData.url"
          target="_blank"
          rel="noopener noreferrer"
          class="text-[#2B82F7] font-[600] text-[16px] leading-[19px] font-[Urbanist] truncate max-w-[895px]"
        >
          {{ auditData.url }}
        </a>
        <i class="fas fa-external-link-alt text-[#2B82F7] text-xs cursor-pointer"></i>
      </div>

      <!-- Country Badge -->
     <!-- Country Flag + Text (Dynamic) -->
      <div class="flex items-center space-x-2">
        <img
          :src="getFlagUrl(auditData.location)"
          :alt="auditData.location || 'Country'"
          class="w-5 h-4 rounded-sm object-cover"
        />
        <span class="text-[12px] font-medium text-gray-300">
          {{ auditData.location || 'United States' }}
        </span>
      </div>

    </div>

    <!-- Right Section (Crawler + Export PDF) -->
    <div class="flex items-center space-x-3">
      <!-- Crawler Button -->
      <button
        class="flex items-center justify-center w-[38px] h-[38px] rounded-md bg-[#1C1C1E] text-gray-300 hover:bg-[#2C2C2F] hover:text-white transition-colors duration-200"
        title="Re-crawl Page"
        @click="refresh"
      >
        <i class="fas fa-sync-alt text-[14px]"></i>
      </button>

      <!-- Export PDF -->
      <button
        class="flex items-center space-x-2 rounded-md px-4 py-2 text-[14px] font-medium transition-colors duration-150"
        :class="[
          isGeneratingReport
            ? 'bg-gray-600 text-gray-300 cursor-not-allowed'
            : 'bg-[#2B82F7] text-white hover:bg-[#3B91FF]'
        ]"
        :disabled="isGeneratingReport"
        @click="generateReport"
      >
        <template v-if="isGeneratingReport">
          <svg
            class="animate-spin h-4 w-4 text-white"
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
          >
            <circle
              class="opacity-25"
              cx="12"
              cy="12"
              r="10"
              stroke="currentColor"
              stroke-width="4"
            ></circle>
            <path
              class="opacity-75"
              fill="currentColor"
              d="M4 12a8 8 0 018-8v4l3.536-3.536A8.001 8.001 0 0112 20v-4l-3.536 3.536A7.963 7.963 0 014 12z"
            ></path>
          </svg>
          <span>Generating...</span>
        </template>

        <template v-else>
          <i class="fas fa-file-export"></i>
          <span>Export PDF</span>
        </template>
      </button>

    </div>
  </div>

  <!-- 🔹 Title + Last Updated Row -->
  <!-- 🔹 Title, Description & Last Updated (stacked layout) -->
<div class="mt-4">
  <!-- Skeleton while loading -->
  <template v-if="isLoadingPreview">
    <div class="space-y-2">
      <div class="shimmer-bar h-6 w-48 rounded-md"></div>
      <div class="shimmer-bar h-4 w-[70%] rounded-md"></div>
    </div>
  </template>

  <!-- Title, Description & Last Updated -->
  <template v-else>
    <div class="flex flex-wrap items-start justify-between">
      <div class="flex-1">
        <!-- Title -->
        <h1
          class="font-[Urbanist] font-semibold text-[32px] leading-[100%] text-white tracking-[-0.01em]"
        >
          {{ previewTitle }}
        </h1>

        <!-- Description (on next line) -->
        <p
          v-if="previewDescription"
          class="mt-2 text-[15px] leading-relaxed text-gray-300 max-w-[80%]"
        >
          {{ previewDescription }}
        </p>
      </div>

      <!-- Last Updated (aligned right side) -->
      <div class="text-[12px] text-[#B3B3B3] mt-2 lg:mt-0">
        Last Updated:
        <span class="text-white font-medium">{{ lastUpdate }}</span>
      </div>
    </div>
  </template>
</div>

</div>




    <div class="p-4 lg:p-6">
      <!-- Select Keywords (Figma-style pills) -->
      <div class="mb-6">
        <div class="mb-2 flex items-center">
          <span class="text-xs font-medium text-gray-400 uppercase tracking-wide">
            {{ keywordsArray.length > 1 ? 'Select Keywords:' : 'Select Keyword:' }}
          </span>
        </div>

        <div class="flex flex-wrap gap-2">
          <button
            v-for="(keyword, index) in keywordsArray"
            :key="index"
            @click="selectKeyword(keyword)"
            class="px-3 py-[6px] text-[13px] font-medium rounded-full transition-all duration-150 border"
            :class="[
              selectedKeyword === keyword
                ? 'bg-white text-black border-white shadow-[0_0_0_1px_rgba(255,255,255,0.2)]' // active: white pill
                : 'bg-[#1C1C1E] text-gray-300 border-[#2C2C2E] hover:bg-[#2A2A2C] hover:text-white' // inactive: dark pill
            ]"
          >
            {{ keyword }}
          </button>
        </div>
      </div>

      <div class="flex items-center justify-between">

         <!-- ✅ Metrics Grid Section -->
        <!-- ✅ Metrics Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 w-full">
          <div
            v-for="metric in metricsList"
            :key="metric.id"
            class="bg-[#131327] rounded-xl p-5 flex flex-col justify-between shadow-[0_2px_8px_rgba(0,0,0,0.4)]"

          >
            <!-- Header: Left-aligned title + tooltip -->
            <div class="flex flex-col items-start mb-3">
              <!-- Heading + Tooltip -->
              <div class="flex items-center gap-1">
                <span class="text-xs text-gray-400 uppercase font-semibold tracking-wide flex items-center gap-1">
                  {{ metric.label }}
                  <div class="relative inline-block group">
                    <i class="fas fa-info-circle text-[13px] text-gray-400 hover:text-gray-200 cursor-pointer"></i>
                    <div
                      class="absolute bottom-full left-1/2 mb-1 hidden group-hover:flex items-center justify-center
                            bg-[#151527] text-white text-xs font-medium py-2 px-3 rounded-md shadow-lg
                            whitespace-normal break-words max-w-[180px] text-center
                            opacity-0 group-hover:opacity-100 transition-all duration-200 z-50"
                      style="transform: translateX(-50%);"
                    >
                      {{ metric.tooltip }}
                      <div
                        class="absolute top-full w-0 h-0
                              border-l-[5px] border-l-transparent border-r-[5px] border-r-transparent
                              border-t-[5px] border-t-[#151527]"
                      ></div>
                    </div>
                  </div>
                </span>
              </div>

                <!-- ✅ Crawler on next line -->
                <button
                  v-if="metric.id === 'domain'"
                  @click="handleDomainReCrawl"
                  class="mt-2 text-gray-400 hover:text-blue-400 transition-colors"
                  title="Re-crawl Domain Rating"
                >
                  <i
                    :class="[
                      'fas fa-sync-alt text-[13px]',
                      loadingBacklinks ? 'animate-spin text-blue-400' : ''
                    ]"
                  ></i>
                </button>
              </div>


            <!-- Loader -->
            <template
              v-if="(metric.id === 'domain' && loadingBacklinks) ||
                    (metric.id === 'refDomains' && loadingBacklinks) ||
                    (metric.id === 'content' && loadingContentScore) ||
                    (metric.id === 'technical' && loadingTechnicalScore) ||
                    ((metric.id === 'desktop' || metric.id === 'mobile') && (loadingDesktopPSI || loadingMobilePSI))"
            >
              <div class="flex flex-col items-center justify-center py-8">
                <div class="shimmer-circle w-16 h-16 mb-4"></div>
                <div class="shimmer-bar w-20 h-4 rounded-md"></div>
              </div>
            </template>
            <template
              v-else-if="(metric.id === 'content' && errorContentScore) ||
                        ((metric.id === 'domain' || metric.id === 'refDomains') && errorBacklinks)"
            >
              <div
                class="flex flex-col items-center justify-center py-8 bg-[#1C0000] border border-red-800/60 rounded-lg text-center shadow-[0_0_10px_rgba(255,0,0,0.1)]"
              >
                <div class="flex items-center gap-2 text-red-400 mb-2">
                  <i class="fas fa-exclamation-triangle text-lg"></i>
                  <span class="font-semibold">Failed to fetch {{ metric.label }}</span>
                </div>
                <p class="text-gray-400 text-sm mb-3">
                  Please check your connection or try again.
                </p>
                <button
                  class="px-4 py-1.5 text-sm bg-[#2B82F7] text-white rounded-md hover:bg-[#3B91FF] transition"
                  @click="metric.id === 'content' ? fetchContentScores() : fetchBacklinksMetrics()"
                >
                  Retry
                </button>
              </div>
            </template>
            <!-- Gauge Arc -->
            <template v-else>
              <div class="relative flex justify-center items-center mt-3 mb-3">
                <svg viewBox="0 0 120 70" class="w-full max-w-[220px] overflow-visible">
                  <defs>
                    <linearGradient :id="`grad-${metric.id}`" x1="0%" y1="0%" x2="100%" y2="0%">
                      <stop offset="0%" :stop-color="metric.gradient[0]" />
                      <stop offset="100%" :stop-color="metric.gradient[1]" />
                    </linearGradient>
                  </defs>

                  <!-- Background semi-circle -->
                  <path
                    d="M10 50 A50 50 0 0 1 110 50"
                    stroke="#1E1E23"
                    stroke-width="10"
                    fill="none"
                    stroke-linecap="round"
                  />

                  <!-- Active progress semi-circle -->
                  <path
                    :d="getGaugeArcPath(metric.percent)"
                    :stroke="`url(#grad-${metric.id})`"
                    stroke-width="10"
                    fill="none"
                    stroke-linecap="round"
                    class="transition-all duration-700 ease-out"
                  />
                </svg>
                <!-- Centered score -->
                <div class="absolute bottom-0 left-0 right-0 top-[25%] flex flex-col items-center justify-center">
                  <div :class="['text-3xl font-semibold', metric.colorClass]">
                    {{ metric.value }}
                  </div>
                </div>
              </div>

             
             <!-- Subtext or Badge -->
                <div class="flex justify-start mt-2">
                  <!-- ✅ If metric.id === 'refDomains' → plain gray text -->
                  <template v-if="metric.id === 'refDomains'">
                    <span class="text-sm text-white font-normal">
                      {{ metric.subtext }}
                    </span>
                  </template>

                  <!-- ✅ Else → show colored badge -->
                  <template v-else>
                    <span
                      :class="[
                        'text-xs px-3 py-[3px] rounded-full font-medium',
                        metric.badgeClass,
                      ]"
                    >
                      {{ metric.subtext }}
                    </span>
                  </template>
                </div>
            </template>
          </div>
        </div>
      </div>

      <div class="mt-8">
       <SEODashboardScore
          :technical-score="{
            score: metrics.technicalScore,
            status: getTechnicalStatus(metrics.technicalScore),
            color: getTechnicalColor(metrics.technicalScore)
          }"
          :url="dynamicUrl"
          :keyword="dynamickeyword"
          :selectedKeyword="selectedKeyword"
          :location="location"
          :id="id"
          @metrics-fetched="handleMetricsUpdate"
          :refresh="refreshScore"
          :parent-ready="parentReadyScore"
          @child-done="onScoreDone"
        />
      </div>
      <div>
        <SEODashboardPerformance 
          :url="dynamicUrl"
          :keyword="dynamickeyword"
          :selectedKeyword="selectedKeyword"   
          :location="location"
          :id="id"
          :refresh="refreshPerformance"
          :parent-ready="parentReadyPerformance"
          @child-done="onPerformanceDone" 
        />
      </div>
      <div>
        <SEODashboardCards
          :url="dynamicUrl"
          :keyword="dynamickeyword"
          :selectedKeyword="selectedKeyword"
          :location="location"
          :id="id"
          :refresh="refreshCards"
          :parent-ready="parentReadyCards"
          @child-done="onCardsDone"
        />
      </div>
    </div>

    <div
      v-if="showToast"
      class="fixed bottom-4 right-4 rounded-lg bg-green-600 px-4 py-2 text-white shadow-lg transition-opacity duration-300"
    >
      {{ toastMessage }}
    </div>

    <div 
      v-show="showIssuesPanel" 
      class="fixed inset-0 z-[999] overflow-hidden"
    >
      <div 
        class="absolute inset-0 bg-black/50" 
        @click="closeIssuesPanel"
      ></div>
      <div 
        class="fixed inset-y-0 right-0 max-w-2xl w-full transform transition-transform duration-300"
        :class="showIssuesPanel ? 'translate-x-0' : 'translate-x-full'"
      >
        <div class="h-full bg-gray-800">
          <!-- Panel Header -->
          <div class="border-b border-gray-700 p-4">
            <div class="flex items-center justify-between">
              <h2 class="text-xl font-bold text-white">Page Issues</h2>
              <button 
                class="text-gray-400 hover:text-white"
                @click="closeIssuesPanel"
              >
                <i class="fas fa-times"></i>
              </button>
            </div>
            <div class="mt-4">
              <div class="flex items-center justify-between">
                <div>
                  <div class="text-2xl font-bold text-white">{{ metrics.technicalScore }}/100</div>
                  <div class="text-sm text-gray-400">Technical Health Score</div>
                </div>
                <button class="rounded-full bg-blue-600 px-4 py-2 text-sm font-medium hover:bg-blue-500">
                  Recrawl Page
                </button>
              </div>
            </div>
          </div>

          <!-- Content -->
          <div class="flex-1 overflow-y-auto p-6">
            <!-- Content Issues -->
            <div class="mb-8">
              <h3 class="mb-4 text-lg font-semibold">Content</h3>
              <div class="space-y-4">
                <div class="rounded-lg bg-gray-700 p-4">
                  <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                      <i class="fas fa-exclamation-circle text-red-500"></i>
                      <span class="text-white">DOM size too large</span>
                    </div>
                    <span class="text-sm text-green-400">Health: +11</span>
                  </div>
                  <p class="mt-2 text-sm text-gray-400">
                    Large DOM sizes hurt performance. Your page should have a DOM size of less than 1000 elements.
                  </p>
                </div>
              </div>
            </div>

            <!-- Performance Issues -->
            <div class="mb-8">
              <h3 class="mb-4 text-lg font-semibold">Performance</h3>
              <div class="space-y-4">
                <div class="rounded-lg bg-gray-700 p-4">
                  <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                      <i class="fas fa-exclamation-circle text-yellow-500"></i>
                      <span class="text-white">JavaScript optimization needed</span>
                    </div>
                    <span class="text-sm text-green-400">Health: +8</span>
                  </div>
                  <p class="mt-2 text-sm text-gray-400">
                    Optimize JavaScript execution to improve page load performance.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div v-show="showContentEditor">
      <ContentEditor :document="contentEditorData" :contentOptimizationData="optimizeContent" @back="closeContentEditor" :loading="isLoading"/>
    </div>
  </div>

  <!-- Add the SidebarIssuesPage component -->
  <Transition name="slide-right">
    <SidebarIssuesPage
      v-if="showIssuesSidebar"
      :issues="pageIssuesData"
      :page-url="dynamicUrl"
      @close="closeIssuesSidebar"
      @recrawl="handleRecrawl"
    />
  </Transition>

</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import axios from 'axios';
import ArrowLeft from '@/components/svg/ArrowLeft.vue';
import Tooltip from '@/components/common/ToolTip.vue';
import SEODashboardScore from './SEODashboardScore.vue';
import SEODashboardPerformance from './SEODashboardPerformance.vue';
import SEODashboardCards from './SEODashboardCards.vue';
import ContentEditor from './ContentEditor.vue';
import { useNotificationStore } from '../../../store/notification'
import SidebarIssuesPage from './SidebarIssuesPage.vue';


import { useRouter } from 'vue-router';

const props = defineProps({
  auditData: {
    type: Object,
    required: true,
  },
});

// Reactive variable to store the data received from the child
const receivedMetrics = ref({
  Desktop: null,
  Mobile: null,
});

const closeIssuesSidebar = () => {
  showIssuesSidebar.value = false;
};


const notificationStore = useNotificationStore()
const showShareMenu = ref(false);

const toggleShareMenu = () => {
  showShareMenu.value = !showShareMenu.value;
};

const closeShareMenu = () => {
  showShareMenu.value = false;
};

const pageIssuesData = ref([]) // or populate with API issues later

// Close dropdown if clicked outside

const parentReadyScore = ref(false)
const parentReadyPerformance = ref(false)
const parentReadyCards = ref(false)


const copyToClipboard = async (text, successMsg, errorMsg) => {
  try {
    if (navigator.clipboard) {
      await navigator.clipboard.writeText(text);
    } else {
      const textarea = document.createElement("textarea");
      textarea.value = text;
      document.body.appendChild(textarea);
      textarea.select();
      document.execCommand("copy");
      document.body.removeChild(textarea);
    }
    showToastMessage(successMsg);
  } catch (err) {
    console.error("Clipboard error:", err);
    showToastMessage(errorMsg || "Failed to copy");
  }
  closeShareMenu();
};

const sharePublicUrl = () => {
  const publicUrl = `${import.meta.env.VITE_API_BASE_URL}/audit/${props.auditData.id}`;
  copyToClipboard(publicUrl, "Public URL copied!");
};

const getIframeCode = () => {
  const iframeCode = `<iframe src="${import.meta.env.VITE_API_BASE_URL}/audit/${props.auditData.id}" width="100%" height="600" frameborder="0"></iframe>`;
  copyToClipboard(iframeCode, "iFrame code copied!");
};



 

const contentEditorData = ref(null);
const optimizeContent = ref(null);

const showContentEditor = ref(false)

function closeContentEditor() {
  showContentEditor.value = false
  editingArticle.value = null
}


const handleDomainReCrawl = async () => {
  //showToastMessage("Re-crawling domain data...");
  await fetchBacklinksMetrics();
};




const loadingDesktopPSI = ref(true);
const loadingMobilePSI = ref(true);
const loadingTechnicalScore = ref(true);

const handleMetricsUpdate = (data) => {
  console.log("The handleMetricsUpdate update data is",data);
  console.log("Data Received of Desktop is", data.Desktop.performanceScore);
  console.log("Data Received of Mobile is", data.Mobile.performanceScore);

  metrics.value.desktopPSI = data.Desktop.score;
  metrics.value.mobilePSI = data.Mobile.score;

  // ✅ stop loaders once values are set
  loadingDesktopPSI.value = false;
  loadingMobilePSI.value = false;
};


const emit = defineEmits(['close', 'back', 'showContentEditor']);

console.log("All Dynamic Data:", props.auditData);
console.log("URL is",props.auditData.url);
console.log("Keyword is",props.auditData.keyword);
console.log("Location is",props.auditData.location);
console.log("ID is",props.auditData.id);


//Fetch Props

const dynamicUrl = ref(props.auditData.url);
const dynamickeyword=ref(props.auditData.keyword);
const location=ref(props.auditData.location);
const id=ref(props.auditData.id);

const lastUpdate = ref('Apr 14, 2025');
const websitePreview = ref(
  'https://via.placeholder.com/320x180/374151/ffffff?text=Website+Preview'
);

const previewTitle = ref('');
const previewDescription = ref('');
const loading = ref(true);

// Only one loader for both title and description
const isLoadingPreview = computed(() => loading.value);


// Loader should show until both title and description are loaded
const isLoading = computed(() => {
  return loading.value || !previewTitle.value || !previewDescription.value;
});

const showToast = ref(false);
const toastMessage = ref('');
const auditStatus = ref({});

const showIssuesPanel = ref(false);
const showEditor = ref(false);
const optimizedContentData = ref(null);

const metrics = ref({
  contentScore: '',
  domainRating: '',
  pageRefDomains: '',
  averageRefDomains: '',  // ✅ NEW
  technicalScore: '',
  desktopPSI: '',
  mobilePSI: '',
});

// Loading state for backlinks
const loadingBacklinks = ref(false);
const loadingOptimize = ref(false); // Add this ref

const openWebsite = () => {
  window.open(props.auditData.url, '_blank');
};
const isGeneratingReport = ref(false);

const generateReport = async () => {
  if (isGeneratingReport.value) return; // prevent double-clicks
  isGeneratingReport.value = true;

  try {
    const token = localStorage.getItem("token");

    const response = await axios.post(
      "/api/generate-report",
      { 
        audit_id: props.auditData.id,
        selected_keyword: selectedKeyword.value,
      },
      {
        headers: { Authorization: `Bearer ${token}` },
        responseType: "blob",
      }
    );

    const blob = new Blob([response.data], { type: "application/pdf" });

    const url = URL.createObjectURL(blob);
    const link = document.createElement("a");
    link.href = url;
    link.download = `PageAuditReport_${props.auditData.id}.pdf`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);

    showToastMessage("✅ Report generated successfully!");
  } catch (error) {
    console.error("Download error:", error);
    alert("⚠️ Failed to generate report. Please try again.");
  } finally {
    isGeneratingReport.value = false; // ✅ reset loader state
  }
};




const refresh =  async () => {
  await runParentApis();  // ✅ parent first
 
  refreshScore.value++;
  refreshPerformance.value++;
  refreshCards.value++;
  lastUpdate.value = new Date().toLocaleDateString("en-US", {
    month: "short",
    day: "numeric",
    year: "numeric",
  });
};




const selectKeyword = (keyword) => {
  selectedKeyword.value = keyword;

  const keywordData = keywordScores.value[keyword];
  if (keywordData) {
    metrics.value.contentScore = keywordData.content_score;
    metrics.value.averageRefDomains = keywordData.avg_ref_domains;
  } else {
    metrics.value.contentScore = 0;
    metrics.value.averageRefDomains = 0;
  }
};


const showIssuesSidebar = ref(false);

function viewIssues (){
  showIssuesSidebar.value = true;
}

const closeIssuesPanel = () => {
  showIssuesPanel.value = false;
  document.body.style.overflow = 'auto';
};

function getTechnicalStatus(score) {
  if (score >= 80) return 'Excellent';
  if (score >= 60) return 'Good';
  if (score >= 40) return 'Fair';
  return 'Poor';
}

function getTechnicalColor(score) {
  if (score >= 80) return '#22C55E';   // Green → Excellent
  if (score >= 60) return '#FACC15';   // Yellow → Good
  if (score >= 40) return '#F97316';   // Orange → Fair
  return '#EF4444';                    // Red → Poor
}

const handleEditContent = () => {
  showEditor.value = true;
}

function handleShowContentEditor(data) {
  optimizedContentData.value = data;
  showEditor.value = true;
}

const router = useRouter();


const metricsList = computed(() => [
 {
    id: "content",
    label: "Content Score",
    tooltip: "Measures overall content quality and keyword relevance.",
    value: metrics.value.contentScore,
    percent: (metrics.value.contentScore / 100) * 100,
    subtext: getScoreLabel(metrics.value.contentScore),
    // 🧠 Dynamic color + gradient based on score
    ...getContentScoreVisuals(metrics.value.contentScore),
  },
  {
    id: "domain",
    label: "Domain Rating",
    tooltip: "Indicates your domain authority based on backlinks.",
    value: metrics.value.domainRating,
    percent: (metrics.value.domainRating / 100) * 100,
    subtext: getDomainRatingLabel(metrics.value.domainRating),
    ...getDomainRatingVisuals(metrics.value.domainRating),
  },
  {
    id: "refDomains",
    label: "Page Ref. Domains",
    tooltip: "Shows how many unique domains link to your page.",
    value: formatNumber(metrics.value.pageRefDomains),
    // ✅ FIXED SCALE (max 500 backlinks)
    percent: Math.min((metrics.value.pageRefDomains / 500) * 100, 100),
    subtext: metrics.value.averageRefDomains
      ? `Average: ${formatNumber(metrics.value.averageRefDomains)}`
      : "Average: 0",
    badgeClass: "text-gray-400",
    ...getRefDomainsVisuals(metrics.value.pageRefDomains),
  },
   {
    id: "technical",
    label: "Technical Score",
    tooltip: "Evaluates the website’s technical SEO health.",
    value: metrics.value.technicalScore,
    percent: metrics.value.technicalScore,
    subtext: getScoreLabel(metrics.value.technicalScore),
    ...getTechnicalScoreVisuals(metrics.value.technicalScore),
  },
  {
    id: "desktop",
    label: "Desktop PSI",
    tooltip: "PageSpeed Insights score for desktop performance.",
    value: metrics.value.desktopPSI,
    percent: metrics.value.desktopPSI,
    subtext: getPSILabel(metrics.value.desktopPSI),
    gradient: ["#22C55E", "#16A34A"],
    ...getPSIVisuals(metrics.value.desktopPSI),
  },
  {
    id: "mobile",
    label: "Mobile PSI",
    tooltip: "PageSpeed Insights score for mobile performance.",
    value: metrics.value.mobilePSI,
    percent: metrics.value.mobilePSI,
    subtext: getPSILabel(metrics.value.mobilePSI),
    ...getPSIVisuals(metrics.value.mobilePSI),   // ✅ FIXED
  },
]);


const formatNumber = (num) => {
  if (!num) return "0";
  return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
};



function getPSIVisuals(score) {
  console.log("The scossssre is",score);
  if (score >= 90) {
    return {
      gradient: ["#22C55E", "#16A34A"],
      colorClass: "text-green-400",
      badgeClass: "bg-green-900/40 text-green-400",
      statusLabel: "Excellent", // ✅ renamed
    };
  } else if (score >= 70) {
    return {
      gradient: ["#FACC15", "#EAB308"],
      colorClass: "text-yellow-400",
      badgeClass: "bg-yellow-900/40 text-yellow-400",
      statusLabel: "Good", // ✅
    };
  } else if (score >= 50) {
    return {
      gradient: ["#FB923C", "#F97316"],
      colorClass: "text-orange-400",
      badgeClass: "bg-orange-900/40 text-orange-400",
      statusLabel: "Average", // ✅
    };
  } else {
    return {
      gradient: ["#EF4444", "#DC2626"],
      colorClass: "text-red-400",
      badgeClass: "bg-red-900/40 text-red-400",
      statusLabel: "Poor", // ✅
    };
  }
}




function getContentScoreVisuals(score) {
  if (score >= 80) {
    return {
      gradient: ["#22C55E", "#16A34A"], // green
      colorClass: "text-green-400",
      badgeClass: "bg-green-900/40 text-green-400",
    };
  } else if (score >= 60) {
    return {
      gradient: ["#FACC15", "#EAB308"], // yellow
      colorClass: "text-yellow-400",
      badgeClass: "bg-yellow-900/40 text-yellow-400",
    };
  } else if (score >= 40) {
    return {
      gradient: ["#FB923C", "#F97316"], // orange
      colorClass: "text-orange-400",
      badgeClass: "bg-orange-900/40 text-orange-400",
    };
  } else {
    return {
      gradient: ["#EF4444", "#DC2626"], // red
      colorClass: "text-red-400",
      badgeClass: "bg-red-900/40 text-red-400",
    };
  }
}


function getTechnicalScoreVisuals(score) {
  if (score >= 80) {
    return {
      gradient: ["#22C55E", "#16A34A"],
      colorClass: "text-green-400",
      badgeClass: "bg-green-900/40 text-green-400",
    };
  } else if (score >= 60) {
    return {
      gradient: ["#FACC15", "#EAB308"],
      colorClass: "text-yellow-400",
      badgeClass: "bg-yellow-900/40 text-yellow-400",
    };
  } else if (score >= 40) {
    return {
      gradient: ["#FB923C", "#F97316"],
      colorClass: "text-orange-400",
      badgeClass: "bg-orange-900/40 text-orange-400",
    };
  } else {
    return {
      gradient: ["#EF4444", "#DC2626"],
      colorClass: "text-red-400",
      badgeClass: "bg-red-900/40 text-red-400",
    };
  }
}


function getDomainRatingVisuals(rating) {
  if (rating >= 70) {
    return {
      gradient: ["#22C55E", "#16A34A"], // green
      colorClass: "text-green-400",
      badgeClass: "bg-green-900/40 text-green-400"
    };
  } else if (rating >= 50) {
    return {
      gradient: ["#FACC15", "#EAB308"], // yellow
      colorClass: "text-yellow-400",
      badgeClass: "bg-yellow-900/40 text-yellow-400"
    };
  } else if (rating >= 30) {
    return {
      gradient: ["#FB923C", "#F97316"], // orange
      colorClass: "text-orange-400",
      badgeClass: "bg-orange-900/40 text-orange-400"
    };
  } else {
    return {
      gradient: ["#EF4444", "#DC2626"], // red
      colorClass: "text-red-400",
      badgeClass: "bg-red-900/40 text-red-400"
    };
  }
}


function getRefDomainsVisuals(value) {
  if (value >= 100) {
    return {
      gradient: ["#22C55E", "#16A34A"],
      colorClass: "text-green-400",
      badgeClass: "bg-green-900/40 text-green-400"
    };
  } else if (value >= 50) {
    return {
      gradient: ["#FACC15", "#EAB308"],
      colorClass: "text-yellow-400",
      badgeClass: "bg-yellow-900/40 text-yellow-400"
    };
  } else if (value >= 20) {
    return {
      gradient: ["#FB923C", "#F97316"],
      colorClass: "text-orange-400",
      badgeClass: "bg-orange-900/40 text-orange-400"
    };
  } else {
    return {
      gradient: ["#EF4444", "#DC2626"],
      colorClass: "text-red-400",
      badgeClass: "bg-red-900/40 text-red-400"
    };
  }
}



// Replace the optimizeContent function with handleOptimizeContent
// Replace the optimizeContent function with handleOptimizeContent
const handleOptimizeContent = async () => {
  loadingOptimize.value = true;

  try {
    const token = localStorage.getItem("token");

    const response = await axios.post(
      `${import.meta.env.VITE_API_BASE_URL || '/api'}/scrape`,
      {
        url: props.auditData.url,   // ✅ send URL in payload
      },
      {
        headers: {
          Authorization: `Bearer ${token}`,
          "Content-Type": "application/json",
        },
      }
    );

    console.log("Response", response);

    try {
     
      console.log("Keyworddaaddadaaddaadaddaaddadadaaddaadadaadas",props.auditData.keyword);
      const res =await getContentData(props.auditData.keyword);
      console.log("The refdfff is",res);
      const result = getFormatedKeyWords(res);
      console.log("At the end response", result);

    } catch (e) {
      sessionStorage.setItem("content", "[]");
      console.error("Error stringifying content for sessionStorage:", e);
    }
  } catch (err) {
    showToastMessage("Content optimization failed");
    console.error("Scrape API error:", err);
  } finally {
    loadingOptimize.value = false;
  }
};

const formatCPC = (value) => {
      if (value == null) return '$0';
      const num = parseFloat(String(value).replace(/[^0-9.]/g, '')) || 0;
      return '$' + num;
};


const getContentOptimzation = async (content, title, meta, keyWord, keyWords) => {
    const response = await fetch('/api/content-optimization', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
        body_content: content, 
        title_tag: title,
        meta_description: meta,
        keyword:keyWord,
        keywords: keyWords,
      })
      });
      const data = await response.json();
      return data;
}

const keywords=ref('');
const titles=ref('');
const isLoading2 = ref(false);
const tableLoading = ref(false)


const refreshScore = ref(0)
const refreshPerformance = ref(0)
const refreshCards = ref(0)

const getContentData = async (rawKeywords) => {
  try {
    console.log("keywords we send", rawKeywords);

    // Ensure rawKeywords is always an array
    let keywordArray = getKeywordsArray(rawKeywords).map(
      (k) => k.charAt(0).toUpperCase() + k.slice(1)
    );

    console.log("Keywords Array Value", keywordArray);

    keywords.value = keywordArray;
    previewTitle.value =
      previewTitle.value.charAt(0).toUpperCase() +
      previewTitle.value.slice(1);

    tableLoading.value = true;
    isLoading2.value = true;

    const token = localStorage.getItem("token");

    const response = await fetch("/api/related-keyword", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Authorization: `Bearer ${token}`,
      },
      body: JSON.stringify({
        keywords: keywordArray,
        hl: "English",
        location: props.auditData.location,
      }),
    });

    console.log("Response lkdlkdakakdlkadlkadlkda", response);

    const data = await response.json();

    if (data.errors) {
      isLoading2.value = false;
      const messages = Object.values(data.errors).flat().join("\n");
      notificationStore.error(messages, 5000);
      return null; // ⬅ return null if errors
    } else {
      console.log("All Data of keywordData", data);
      const keywordData = data.data;

      if (keywordData) {
        optimizeContent.value = null;
        return keywordData; // ⬅ FIX: return this
      }
    }
  } catch (err) {
    isLoading2.value = false;
    console.error("Failed to load articles:", err);
    return null;
  }
};





function getKeywordsArray(keywords) {
    if (Array.isArray(keywords)) {
      if (keywords.length === 1 && typeof keywords[0] === 'string' && keywords[0].includes(',')) {
        return keywords[0].split(',').map(k => k.trim()).filter(Boolean)
      }
      // Filter out empty strings
      return keywords.filter(k => k && k.trim())
    }
    if (typeof keywords === 'string') {
      return keywords.split(',').map(k => k.trim()).filter(Boolean)
    }
    return []
}

const getFormatedKeyWords = (keywordData) => {

  console.log("Formatted keywords Data:",keywordData);
    const keywords = [];
    const suggestedKeywords = [];
    let suggestedId = 1;
    
    Object.keys(keywordData).forEach((key, index) => {
      const item = keywordData[key];
      
      // Keywords (related_keywords)
      const related = item.related_keywords?.data?.[0];      
      if (related) {
        keywords.push({
          id: index + 1,
          name: item.keyword,
          metrics: {
            sv: related.avg_search_volume,
            kd: related.keyword_difficulty,
            cpc: formatCPC(related.cpc)
          },
          color: 'green'
        });
      }
      const suggested = item.suggested_keywords?.data || [];

      suggested.forEach((s) => {
        suggestedKeywords.push({
          id: suggestedId++,
          text: s.text ?? s.keyword, // fallback if it's "keyword"
          metrics: {
            sv: s.metrics?.avg_search_volume ?? s.avg_search_volume,
            kd: s.metrics?.keyword_difficulty?? s.keyword_difficulty,
            cpc: formatCPC(s.metrics?.cpc ?? s.cpc)
          }
        });
      });
    });

    return {
        relatedKeywords: keywords,       
        suggestedKeywords: suggestedKeywords
      }
}

const getScoreLabel = (score) => {
  if (score >= 80) return 'Excellent';
  if (score >= 60) return 'Good';
  if (score >= 40) return 'Average';
  return 'Poor';
};


function getContentScoreColor(score) {
  if (score >= 80) return '#22c55e';   // Green
  if (score >= 60) return '#f59e0b';   // Orange
  if (score >= 40) return '#ef4444';   // Red
  return '#991b1b';                    // Dark Red
}

function getTechnicalScoreColor(score) {
  if (score >= 80) return '#22c55e';   // Green
  if (score >= 60) return '#f59e0b';   // Orange
  if (score >= 40) return '#ef4444';   // Red
  return '#991b1b';                    // Dark Red
}

function getPageRefDomainsColor(value) {
  if (value >= 100) return '#22c55e';   // Green
  if (value >= 50) return '#f59e0b';    // Orange
  if (value >= 20) return '#ef4444';    // Red
  return '#991b1b';                     // Dark Red
}

function getDomainRatingColor(rating) {
  if (rating >= 70) return '#22c55e';   // Green → Excellent
  if (rating >= 50) return '#f59e0b';   // Orange → Good
  if (rating >= 30) return '#ef4444';   // Red → Average
  return '#991b1b';                     // Dark Red → Poor
}

const getDomainRatingLabel = (rating) => {
  if (rating >= 70) return 'Excellent';
  if (rating >= 50) return 'Good';
  if (rating >= 30) return 'Average';
  return 'Below average';
};

const getGaugeArcPath = (percent) => {
  // Clamp 0–100
  const p = Math.min(Math.max(percent, 0), 100);

  // Convert percent (0–100) → angle (180° total for semi-circle)
  const angle = (p / 100) * 180;
  const radians = (Math.PI / 180) * angle;

  // Circle center (60,50), radius = 50
  const x = 60 - 50 * Math.cos(radians);
  const y = 50 - 50 * Math.sin(radians);

  // Sweep from left (10,50) toward right
  return `M10 50 A50 50 0 0 1 ${x.toFixed(2)} ${y.toFixed(2)}`;
};





// Fetch backlinks metrics (Domain Rating & Page Referring Domains)
const fetchBacklinksMetrics = async () => {
  if (!props.auditData.url) {
    console.warn('No URL provided for backlinks metrics');
    return;
  }

  loadingBacklinks.value = true;
   errorBacklinks.value = false; // reset

  try {
    const authToken = localStorage.getItem('token');

    console.log('Fetching backlinks metrics for:', props.auditData.url);

    const response = await axios.post(
      `${import.meta.env.VITE_API_BASE_URL || '/api'}/get-backlinks-metrics`,
      {
        url: props.auditData.url,
        audit_id:props.auditData.id
      },
      {
        headers: {
          Authorization: `Bearer ${authToken}`
        }
      }
    );

    console.log('Backlinks API response:', response.data);

    if (response.data.success) {
      metrics.value.domainRating = response.data.domain_rating || 0;
      metrics.value.pageRefDomains = response.data.page_referring_domains || 0;

      console.log('Backlinks metrics updated:', {
        domainRating: metrics.value.domainRating,
        pageRefDomains: metrics.value.pageRefDomains
      });

    } else {
      console.error('Failed to fetch backlinks metrics:', response.data.message);
      //showToastMessage('Failed to fetch backlinks metrics', 'error');
    }
  } catch (error) {
    console.error("❌ Error fetching backlinks metrics:", error);
    errorBacklinks.value = true; // ✅ show error UI
  } finally {
    loadingBacklinks.value = false;
  }
};


const getPSILabel = (score) => {
  if (score >= 90) return 'Excellent';
  if (score >= 70) return 'Good';
  if (score >= 50) return 'Average';
  return 'Poor';
};


const getProgressColor = () => {
  const score = metrics.value.desktopPSI;
  if (score >= 90) return '#22c55e'; // Green
  if (score >= 50) return '#fb923c'; // Orange
  return '#ef4444'; // Red
};

const getProgressColorEnd = () => {
  const score = metrics.value.desktopPSI;
  if (score >= 90) return '#16a34a'; // Darker green
  if (score >= 50) return '#f97316'; // Darker orange
  return '#dc2626'; // Darker red
};

const getScoreColorClass = () => {
  const score = metrics.value.desktopPSI;
  if (score >= 90) return 'text-green-400';
  if (score >= 50) return 'text-orange-400';
  return 'text-red-400';
};

const getMobileScoreColorClass = () => {
  const score = metrics.value.mobilePSI;
  if (score >= 90) return 'text-green-400';
  if (score >= 50) return 'text-orange-400';
  return 'text-red-400';
};

const getMobileProgressColor = () => {
  const score = metrics.value.mobilePSI;
  if (score >= 90) return '#22c55e'; // Green
  if (score >= 50) return '#fb923c'; // Orange
  return '#ef4444'; // Red
};

const getMobileProgressColorEnd = () => {
  const score = metrics.value.mobilePSI;
  if (score >= 90) return '#16a34a'; // Darker green
  if (score >= 50) return '#f97316'; // Darker orange
  return '#dc2626'; // Darker red
};


function getPSITextColor(score) {
  if (score >= 90) return 'text-green-400';
  if (score >= 50) return 'text-orange-400';
  return 'text-red-400';
}

function getPSIGradient(score) {
  if (score >= 90) {
    return { start: '#22c55e', end: '#16a34a' }  // Green
  }
  if (score >= 50) {
    return { start: '#fb923c', end: '#f97316' }  // Orange
  }
  return { start: '#ef4444', end: '#dc2626' }    // Red
}


const handleImageError = () => {
  websitePreview.value = 'https://via.placeholder.com/320x180/374151/ffffff?text=No+Image+Available';
};
// Fetch link preview (title, description, image) from backend
const fetchLinkPreview = async () => {
  loading.value = true;
  try {
    if (!props.auditData || !props.auditData.url) {
      loading.value = false;
      return;
    }

    const authToken = localStorage.getItem('token');

    const response = await axios.post(
      '/api/link-preview',
      {
        url: props.auditData.url,
        id: props.auditData.id,
      },
      {
        headers: {
          Authorization: `Bearer ${authToken}`,
        },
      }
    );

    const data = response.data || {};
    if (data.ok) {
      previewTitle.value = data.title || "No Title Available";
      previewDescription.value = data.description || "No Description Available";
      websitePreview.value = data.image || "https://via.placeholder.com/320x180?text=No+Preview";
    }
  } catch (error) {
    console.error('Error fetching link preview:', error);
    previewTitle.value = "Failed to load preview";
    previewDescription.value = "";
  } finally {
    loading.value = false;
  }
};



const showToastMessage = (message) => {
  toastMessage.value = message;
  showToast.value = true;
  setTimeout(() => {
    showToast.value = false;
  }, 3000);
};

const keywordsArray = computed(() => {
  if (!props.auditData || !props.auditData.keyword) return [];
  return props.auditData.keyword
    .split(',')
    .map(k => k.trim())
    .filter(Boolean);
});

const selectedKeyword = ref(keywordsArray.value[0] || ''); // default = first keyword


/**
 * Fetches the audit status for a given ID.
 * The function retrieves the Bearer token from local storage and includes it
 * in the Authorization header.
 * @param {string} id The unique identifier for the audit.
 */
const fetchAuditStatus = async (id) => {
  // Get the auth token from local storage. Replace 'authToken' with your key.
  const authToken = localStorage.getItem('token');

  // Check if a token was found.
  if (!authToken) {
    console.error('No authorization token found in local storage.');
    return;
  }

  try {
    // Add the Authorization header with the retrieved Bearer token.
    const response = await axios.get(`${import.meta.env.VITE_API_BASE_URL || '/api'}/content/audit-status/${id}`, {
      headers: {
        'Authorization': `Bearer ${authToken}`
      }
    });

    auditStatus.value = response.data;
    console.log('Audit Data Getting status:', auditStatus.value);
  } catch (error) {
    console.error('Failed to fetch audit status:', error);
  }
  
};

const keywordScores = ref({});
const loadingContentScore = ref(false);


const errorContentScore = ref(false);
const errorBacklinks = ref(false);

const fetchContentScores = async () => {
  loadingContentScore.value = true;
  errorContentScore.value = false;

  try {
    const authToken = localStorage.getItem("token");
    const keywordArray = getKeywordsArray(props.auditData.keyword);

    if (!keywordArray.length) return;

    // 🚀 Call competitor-content-scores endpoint
    const response = await axios.post(
      `${import.meta.env.VITE_API_BASE_URL || "/api"}/get-content-scores`,
      {
        audit_id: props.auditData.id,
        url: props.auditData.url,
        keywords: keywordArray.join(","),
        location: props.auditData.location,
      },
      {
        headers: {
          Authorization: `Bearer ${authToken}`,
          "Content-Type": "application/json",
        },
      }
    );

    if (response.data?.scores) {
      response.data.scores.forEach((item) => {
        keywordScores.value[item.keyword] = {
          content_score: item.content_score || 0,
        };
      });

      const firstKeyword = keywordArray[0];
      if (keywordScores.value[firstKeyword]) {
        metrics.value.contentScore =
          keywordScores.value[firstKeyword].content_score;
      }
    }
  } catch (error) {
    console.error("❌ Error fetching competitor content scores:", error);
    errorContentScore.value = true;
  } finally {
    loadingContentScore.value = false;
  }
};


const fetchAverageReferringDomains = async () => {
  loadingBacklinks.value = true;
  errorBacklinks.value = false;

  try {
    const authToken = localStorage.getItem("token");
    const keywordArray = getKeywordsArray(props.auditData.keyword);

    if (!keywordArray.length) return;

    // 🚀 Call average-referring-domains endpoint
    const response = await axios.post(
      `${import.meta.env.VITE_API_BASE_URL || "/api"}/average-referring-domains`,
      {
        audit_id: props.auditData.id,
        url: props.auditData.url,
        keywords: keywordArray.join(","),
        location: props.auditData.location,
      },
      {
        headers: {
          Authorization: `Bearer ${authToken}`,
          "Content-Type": "application/json",
        },
      }
    );

    if (response.data?.scores) {
      response.data.scores.forEach((item) => {
        if (!keywordScores.value[item.keyword]) keywordScores.value[item.keyword] = {};
        keywordScores.value[item.keyword].avg_ref_domains =
          item.average_referring_domains || 0;
      });

      const firstKeyword = keywordArray[0];
      if (keywordScores.value[firstKeyword]) {
        metrics.value.averageRefDomains =
          keywordScores.value[firstKeyword].avg_ref_domains;
      }
    }
  } catch (error) {
    console.error("❌ Error fetching average referring domains:", error);
    errorBacklinks.value = true;
  } finally {
    loadingBacklinks.value = false;
  }
};





// Helper: Convert location name to flag code dynamically
const getFlagUrl = (location) => {
  if (!location) return "https://flagcdn.com/us.svg"; // default fallback

  const map = {
    "United States": "us",
    "Canada": "ca",
  };

  const code = map[location.trim()] || "us";
  return `https://flagcdn.com/${code}.svg`;
};

const parentReady = ref(false);


const runParentApis = async () => {
  parentReady.value = false; // block children

  parentReadyScore.value = false
  parentReadyPerformance.value = false
  parentReadyCards.value = false

  await Promise.allSettled([
    fetchContentScores(),
    fetchLinkPreview(),
    fetchBacklinksMetrics(),
    fetchAverageReferringDomains(),
  ]);

  parentReady.value = true; // allow Score child now
  parentReadyScore.value = true
};


// ✅ child callbacks
const onScoreDone = () => {
  //parentReadyScore.value = false
  parentReadyPerformance.value = true
}

const onPerformanceDone = () => {
  //parentReadyPerformance.value = false
  parentReadyCards.value = true
}

const onCardsDone = () => {
  //parentReadyCards.value = false
  // optional: sab complete
  console.log("✅ All children done in sequence")
}

onMounted(async () => {
  document.addEventListener("click", (e) => {
    if (!e.target.closest(".relative.inline-block")) {
      showShareMenu.value = false;
    }
  });

  if (props.auditData && props.auditData.techScore !== undefined) {
    setTimeout(() => {
      metrics.value.technicalScore = props.auditData.techScore;
      loadingTechnicalScore.value = false;
    }, 800);
  } else {
    loadingTechnicalScore.value = false;
  }

  console.log("All Fetch Audit Data:", props.auditData);

  lastUpdate.value = new Date().toLocaleDateString("en-US", {
    month: "short",
    day: "numeric",
    year: "numeric",
  });

  if (props.auditData.domain) {
    websitePreview.value =
      `https://via.placeholder.com/320x180/374151/ffffff?text=${encodeURIComponent(
        props.auditData.domain
      )}`;
  }

  if (props.auditData.id) {
    fetchAuditStatus(props.auditData.id);
  }

  // 🔥 NOW async is allowed!
//  fetchContentScores();
//  fetchLinkPreview();
//  fetchBacklinksMetrics();
//  fetchAverageReferringDomains();
 await runParentApis();

 
});


const handleRecrawl = async (url) => {
  // Reset loaders + state
  loading.value = true;
  loadingBacklinks.value = true;

  metrics.value.domainRating = 0;
  metrics.value.pageRefDomains = 0;
  metrics.value.desktopPSI = 0;
  metrics.value.mobilePSI = 0;

  // Trigger refresh props
  refreshScore.value++;
  refreshPerformance.value++;
  refreshCards.value++;

  // Re-fetch
  // fetchLinkPreview();
  // fetchBacklinksMetrics();
  // if (props.auditData.id) {
  //   fetchAuditStatus(props.auditData.id);
  // }
  // fetchContentScores();
    // parent first
  await runParentApis();
  
};



</script>

<style scoped>
.spinner {
  border: 4px solid #374151;
  border-top: 4px solid #3b82f6;
  border-radius: 50%;
  width: 48px;
  height: 48px;
  animation: spin 1s linear infinite;
}
@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

.progress-ring {
  transform: rotate(-90deg);
}
.progress-circle {
  transition: stroke-dashoffset 0.6s ease-in-out;
}


.metric-card {
  background-color: #111218;
  border: 1px solid #1f1f1f;
  border-radius: 0.75rem;
  padding: 1.25rem;
  transition: all 0.25s ease;
  min-height: 120px;
}

.metric-card:hover {
  background-color: #16171e;
  border-color: #2a2a2a;
}

.grid {
  gap: 1.5rem;
}

@media (max-width: 768px) {
  .grid {
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  }
}

/* Custom animation for score changes */
.text-2xl {
  transition: color 0.5s ease;
}

/* Pulse animation for low scores */
@keyframes pulse-red {
  0%,
  100% {
    opacity: 1;
  }
  50% {
    opacity: 0.7;
  }
}

.text-red-400 {
  animation: pulse-red 2s infinite;
}

/* Remove the old transition styles and add these */
.transform {
  will-change: transform;
}

.transition-transform {
  transition-property: transform;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
  transition-duration: 300ms;
}

.translate-x-0 {
  transform: translateX(0);
}

.translate-x-full {
  transform: translateX(100%);
}

@keyframes shimmer {
  0% {
    background-position: -200px 0;
  }
  100% {
    background-position: 200px 0;
  }
}

.shimmer-bar,
.shimmer-circle {
  background: linear-gradient(
    90deg,
    rgba(40, 40, 45, 0.2) 25%,
    rgba(80, 80, 90, 0.4) 50%,
    rgba(40, 40, 45, 0.2) 75%
  );
  background-size: 400px 100%;
  animation: shimmer 1.4s infinite linear;
}

.shimmer-circle {
  border-radius: 50%;
}


.fas.fa-desktop,
.fas.fa-mobile-alt {
  opacity: 0.9;
}

.fas.fa-desktop {
  margin-top: 2px;
  font-size: 28px;
}

.fas.fa-mobile-alt {
  margin-top: 2px;
  font-size: 30px;
}

</style>