<template>
  <div class="flex flex-col gap-2 bg-surface-base rounded-3xl p-7">
    <div class="mb-2 ml-2 text-2xl font-semibold text-white">
      Recommendations by Category
    </div>

    <!-- Tabs -->
    <TabsBar
      :tabs="categoryTabs"
      v-model="activeTab"
      :isLoading="isLoading"
      :icons="tabIcons"
      class="text-white"
    />

    <div class="flex items-start gap-6 p-1">
      <!-- Sidebar (organism) -->
      <Sidebar
        :categories="filteredSidebarCategories"
        :selectedItem="selectedSidebarItem"
        :sidebarIcons="sidebarIcons"
        :defaultOpenKeys="defaultOpenKeys"
        @select="selectSidebarItem"
        :disabled="isLoading"
      />

      <!-- Main Panel (organism) -->
      <div class="flex-1">
        <Header
          v-if="selectedSidebarItem"
          :title="
            currentIssueData?.pageTitleLabe ?? `${selectedSidebarItem} Issues`
          "
          :fixedCount="fixedCount"
          :totalCount="totalCount"
          v-model:hideCompliant="hideCompliant"
          :hasEnableAll="currentIssueData?.hasEnableAll"
          :hasRollbackAll="currentIssueData?.hasRollbackAll"
          @deploy-all="handleDeployAll(visibleRows)"
          @rollback-all="handleRollbackAll(rows)"
          @refine="handleRefinePrompt"
          @vote="handleFeedback"
          @help="handleHeaderHelp"
        />

        <MainPanel
          :isLoading="isLoading"
          :apiError="apiError"
          :selectedSidebarItem="selectedSidebarItem"
          :currentIssueData="currentIssueData"
          :active-component="activeSidebarComponent"
          @ai-suggestion="handleAiSuggestion"
          @deploy-fixes="handleDeployFixes"
          @reload-fix="handleReloadFix"
        />

        <DeployFix ref="deployFixModal" />
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, ref, watch } from "vue";
import TabsBar from "./molecule/TabsBar.vue";
import Sidebar from "./organisms/Sidebar.vue";
import MainPanel from "./organisms/MainPanel.vue";
import Header from "./organisms/Header.vue";

import apiService from "@/services/apiService";
import { handleResponse } from "@/services/responseHandler";
import { useNotificationStore } from "@/store/notification";
import { useSeoStore } from "@/store/seoIssues";
import { useNetworkStore } from "@/store/network";
import DeployFix from "../../loader/DeployFix.vue";

// ---- Project data ----
const user = JSON.parse(localStorage.getItem("user") || "{}");
const projectId = user?.project_id;
const projectUrl = user?.project_url;

// ---- UI/Request state ----
const isLoading = ref(false);
const apiError = ref(null);
const currentIssueData = ref(null); // feeds Header/MainPanel
const deployFixModal = ref(null); // Change from openModal to deployFixModal

// Pinia store
const seoStore = useSeoStore();
const network = useNetworkStore();

// Which organism/component to render in MainPanel (optional)
const activeSidebarComponent = computed(
  () => currentIssueData.value?.component || null
);

// ---- Tabs ----
const categoryTabs = [
  { key: "all", label: "All" },
  { key: "technical", label: "Technical Fixes" },
  { key: "schema", label: "Schema Markup" },
  { key: "indexing", label: "Indexing" },
];
const activeTab = ref(categoryTabs[0]?.key);

const tabIcons = {
  technical: ["fas", "wrench"],
  schema: ["fas", "search"],
  indexing: ["fas", "list-ol"],
};

// ---- Sidebar categories & icons ----
const allSidebarCategories = [
  {
    key: "technical",
    label: "Technical Fixes",
    items: [
      "Title Tags",
      "Meta Description",
      "Missing Image Alt Text",
      "Meta Keywords",
      "Heading Optimization",
      // "Headings Length",
      "Canonical Link",
      "Open Graph",
      "Twitter Card",
      // "Miscellaneous",
    ],
  },
  // {
  //   key: "content",
  //   label: "Content Optimizations",
  //   items: [
  //     "Missing Keywords",
  //     "Internal Linking Opportunities",
  //     "Semantic Analysis and Knowledge Graph Optimization",
  //     "Knowledge Based Trust and Factual Enhancement",
  //   ],
  // },
  // {
  //   key: "new",
  //   label: "New Content",
  //   items: [
  //     "Topical Maps and Supplemental Content",
  //     "Custom HTML Content",
  //     "AI Landing Page Builder",
  //   ],
  // },
  { key: "schema", label: "Schema Markup", items: ["Schema Markup"] },
  {
    key: "indexing",
    label: "Indexing",
    items: ["Dynamic Indexing"],
  },
];

let defaultOpenKeys = ref([categoryTabs[1]?.key]); // open first by default
const sidebarIcons = {
  "Title Tags": ["fas", "t"],
  "Meta Description": ["fas", "align-left"],
  "Missing Image Alt Text": ["fas", "image"],
  "Meta Keywords": ["fas", "key"],
  "Heading Optimization": ["fas", "heading"],
  // "Headings Length": ["fas", "text-height"],
  "Canonical Link": ["fas", "link"],
  "Open Graph": ["fas", "share-alt"],
  "Twitter Card": ["fab", "twitter"],
  Miscellaneous: ["fas", "ellipsis-h"],

  "Missing Keywords": ["fas", "search"],
  "Internal Linking Opportunities": ["fas", "link"],
  "Semantic Analysis and Knowledge Graph Optimization": ["fas", "brain"],
  "Knowledge Based Trust and Factual Enhancement": ["fas", "shield-alt"],

  "Topical Maps and Supplemental Content": ["fas", "map"],
  "Custom HTML Content": ["fas", "code"],
  "AI Landing Page Builder": ["fas", "robot"],

  "Schema Markup": ["fas", "code"],

  "GSC Instant Indexing": ["fas", "rocket"],
  "Dynamic Indexing": ["fas", "sync"],

  "My Tasks": ["fas", "tasks"],
  "GBP Optimization": ["fas", "map-marker-alt"],
  "Local Citations": ["fas", "building"],
  "GBP Posts": ["fas", "comment-dots"],
  "Question & Answer Suggestions": ["fas", "question-circle"],
  Reviews: ["fas", "star"],

  "Cloud Stacks": ["fas", "cloud"],
  "Press Release Distribution": ["fas", "bullhorn"],
  WILDFIRE: ["fas", "fire"],

  Campaigns: ["fas", "bullhorn"],
  Inbox: ["fas", "inbox"],
  Templates: ["fas", "file"],
};

watch(activeTab, (val) => {
  let item = allSidebarCategories.find((c) => c.key === val)?.items[0] || null;
  if (item) {
    selectSidebarItem(item);
  }
  if (val == categoryTabs[0]?.key) {
    defaultOpenKeys.value = [categoryTabs[1]?.key];
  } else {
    defaultOpenKeys.value = [val];
  }
});
const filteredSidebarCategories = computed(() => {
  if (activeTab.value === "all") return allSidebarCategories;
  return allSidebarCategories.filter((c) => c.key === activeTab.value);
});

const selectedSidebarItem = ref(null);

// ---------------------------
// Backend type mapping (what we send to API)
// ---------------------------
const generalTypeMap = {
  "Title Tags": "titleTags",
  "Meta Description": "metaDescription",
  "Missing Image Alt Text": "missingImageAltText",
  "Meta Keywords": "metaKeywords",
  "Heading Optimization": "missingHeadings",
  "Issues with Links": "issuesWithLinks",
  "Open Graph": "open_graph", // special
  "Twitter Card": "twitter_site", // special
  "Canonical Link": "canonical", // special
  // Dynamic Indexing handled as special below, but we also cache with this key:
  DynamicIndexingKey: "dynamicIndexing",
  SchemaMarkupKey: "schemaMarkup",
};

// ---------------------------
// API wrappers — calls stay in this screen
// ---------------------------
async function apiFetchSeoIssues(type) {
  return handleResponse(apiService.fetchSeoIssues(projectId, type), {
    errorMsg: `Failed to fetch issues for type ${type}`,
  });
}


async function apiCheckCanonical() {
  return handleResponse(apiService.checkColonicalLinks(projectId), {
    errorMsg: "Failed to check Canonical Links",
  });
}

async function apiFetchOpenGraphPiece(subtype) {
  return handleResponse(apiService.fetchOpenGraph(projectId, subtype), {
    errorMsg: `Failed to fetch Open Graph: ${subtype}`,
  });
}

// Dynamic Indexing: total pages list for indexing dashboard
async function apiFetchTotalPages() {
  return handleResponse(apiService.fetchTotalPages(projectId), {
    errorMsg: "Failed to fetch Dynamic Indexing data",
  });
}

// ---------------------------
// Helper to wire data into the view
// ---------------------------
function setIssueView({
  title,
  rows,
  component = null,
  enableAll = true,
  rollbackAll = true,
}) {
  currentIssueData.value = {
    pageTitleLabe: title,
    pageTitleLabel: `${title} Issues`,
    component,
    hasEnableAll: enableAll,
    hasRollbackAll: rollbackAll,
    tablesData: Array.isArray(rows) ? rows : [rows],
  };
}

// ---------------------------
// Open Graph sequence
// ---------------------------
async function runOpenGraphSequence() {
  console.log("🔍 Final OpenGraph payload to tablesData:", seoStore.openGraph);

  const { og_title, og_description, og_url } = seoStore.openGraph || {};

  if (og_title || og_description || og_url) {
    const rowsCached = [
      { key: "og_title", rows: og_title || [] },
      { key: "og_description", rows: og_description || [] },
      { key: "og_url", rows: og_url || [] },
    ];

    setIssueView({
      title: "Open Graph",
      rows: rowsCached,
      component: "OpenGraph",
      enableAll: false,
      rollbackAll: false,
    });
    return;
  }

  seoStore.clearOpenGraph();

  const resTitle = await apiFetchOpenGraphPiece("og_title");
  const ogTitle = resTitle.success
    ? resTitle.data?.data?.og_title ?? resTitle.data?.data ?? resTitle.data
    : null;
  if (ogTitle) seoStore.setOpenGraphPiece("og_title", ogTitle);

  const resDesc = await apiFetchOpenGraphPiece("og_description");
  const ogDesc = resDesc.success
    ? resDesc.data?.data?.og_description ?? resDesc.data?.data ?? resDesc.data
    : null;
  if (ogDesc) seoStore.setOpenGraphPiece("og_description", ogDesc);

  const resUrl = await apiFetchOpenGraphPiece("og_url");
  const ogUrl = resUrl.success
    ? resUrl.data?.data?.og_url ?? resUrl.data?.data ?? resUrl.data
    : null;
  if (ogUrl) seoStore.setOpenGraphPiece("og_url", ogUrl);

  const rows = [
    { key: "og_title", rows: seoStore.openGraph.og_title || [] },
    { key: "og_description", rows: seoStore.openGraph.og_description || [] },
    { key: "og_url", rows: seoStore.openGraph.og_url || [] },
  ];

  console.log("✅ OpenGraph rows passed to MainPanel:", rows);

  setIssueView({
    title: "Open Graph",
    rows,
    component: "OpenGraph",
    enableAll: false,
    rollbackAll: false,
  });
}

// ---------------------------
// Twitter Card sequence
// ---------------------------
async function runTwitterCardSequence() {
  console.log("🐦 Starting Twitter Card sequence...");
  seoStore.clearTwitterCard();

  const twitterTypes = [
    { key: "twitter_card", label: "Twitter Card" },
    { key: "twitter_title", label: "Twitter Title" },
    { key: "twitter_description", label: "Twitter Description" },
    { key: "twitter_site", label: "Twitter Site" },
  ];

  const rows = [];

  for (const t of twitterTypes) {
    console.log("➡️ Fetching:", { projectId, type: t.key });

    const res = await handleResponse(
      apiService.fetchTwitterCard(projectId, t.key),
      { errorMsg: `Failed to fetch ${t.label}` }
    );

    const data = res.success
      ? res.data?.data?.[t.key] ?? res.data?.data ?? []
      : [];

    if (Array.isArray(data)) {
      seoStore.setTwitterCardPiece(t.key, data);
      rows.push({ key: t.key, rows: data });
    } else {
      rows.push({ key: t.key, rows: [] });
    }
  }

  console.log("✅ Twitter Card rows passed to MainPanel:", rows);

  setIssueView({
    title: "Twitter Card",
    rows,
    component: "OpenGraph", // reuse SectionTable
    enableAll: false,
    rollbackAll: false,
  });
}

// ---------------------------
//
// Dispatcher based on selected sidebar item
//
// ---------------------------
async function fetchDataForItem(item) {
  if (isLoading.value) return;
  apiError.value = null;

  setIssueView({
    title: `${item}`,
    rows: [],
    enableAll: false,
    rollbackAll: false,
  });
  // ---- Open Graph (special)
  if (item === "Open Graph") {
    isLoading.value = true;
    try {
      await runOpenGraphSequence();
    } catch (e) {
      console.error(e);
      apiError.value = "Failed to load Open Graph.";
      setIssueView({
        title: "Open Graph",
        component: "OpenGraph",
        enableAll: false,
        rollbackAll: false,
        tablesData: [
          seoStore.openGraph.og_title,
          seoStore.openGraph.og_description,
          seoStore.openGraph.og_url,
        ],
      });
    } finally {
      isLoading.value = false;
    }
    return;
  }

  // ---- Twitter Card (special)
  if (item === "Twitter Card") {
    isLoading.value = true;
    try {
      await runTwitterCardSequence();
    } catch (e) {
      console.error("❌ Twitter Card sequence failed:", e);
      apiError.value = "Failed to load Twitter Card.";
      setIssueView({
        title: "Twitter Card",
        component: "OpenGraph",
        enableAll: false,
        rollbackAll: false,
        tablesData: [
          seoStore.twitterCard?.twitter_card,
          seoStore.twitterCard?.twitter_title,
          seoStore.twitterCard?.twitter_description,
          seoStore.twitterCard?.twitter_site,
        ],
      });
    } finally {
      isLoading.value = false;
    }
    return;
  }

  // ---- Canonical Links (special)
  if (item === "Canonical Link") {
    if (seoStore.canonicalLinks) {
      setIssueView({
        title: "Canonical Links",
        rows: seoStore.canonicalLinks,
        enableAll: false,
        rollbackAll: false,
      });
      return;
    }

    isLoading.value = true;
    try {
      const res = await apiCheckCanonical();
      const rows = res.success ? res.data?.data ?? res.data ?? [] : [];
      if (!res.success) {
        apiError.value = res.error || "Failed to load Canonical Links";
      }
      seoStore.setCanonicalLinks(rows);
      setIssueView({
        title: "Canonical Links",
        rows,
        enableAll: false,
        rollbackAll: false,
      });
    } catch (e) {
      console.error(e);
      apiError.value = "Unexpected error loading Canonical Links.";
      setIssueView({
        title: "Canonical Links",
        rows: [],
        enableAll: false,
        rollbackAll: false,
      });
    } finally {
      isLoading.value = false;
    }
    return;
  }

  // ---- Dynamic Indexing (special)
  if (item === "Dynamic Indexing") {
    const cachedDyn =
      seoStore.getIssues?.(generalTypeMap.DynamicIndexingKey) ||
      seoStore.issuesByType?.[generalTypeMap.DynamicIndexingKey];

    if (cachedDyn && Array.isArray(cachedDyn) && cachedDyn.length > 0) {
      setIssueView({
        title: "Dynamic Indexing",
        rows: cachedDyn,
        enableAll: false,
        rollbackAll: false,
      });
      return;
    }

    isLoading.value = true;
    try {
      const res = await apiFetchTotalPages();
      const arr = res.success ? res.data?.data ?? res.data ?? [] : [];

      const rows = Array.isArray(arr)
        ? arr.map((r) => {
            const indexed = r.indexing === 1; // whether it's added to index list
            const deployed = r.status_for_indexing === 1; // whether it's deployed

            return {
              id: r.id,
              pageUrl: r.url || r.pageUrl, // fallback safety
              indexed,
              deployed,
              indexing: r.indexing,
              status_for_indexing: r.status_for_indexing,
              status: deployed ? 1 : 0,

              // ✅ Include these missing backend fields
              deploy_status: r.deploy_status ?? 0,
              rapid_url_project_id: r.rapid_url_project_id ?? null,
              rapid_url_date: r.rapid_url_date ?? null,
            };
          })
        : [];

      if (!res.success) {
        apiError.value = res.error || "Failed to load Dynamic Indexing data";
      }

      seoStore.setIssues(generalTypeMap.DynamicIndexingKey, rows);

      setIssueView({
        title: "Dynamic Indexing",
        rows,
        enableAll: false,
        rollbackAll: false,
      });
    } catch (e) {
      console.error(e);
      apiError.value = "Unexpected error loading Dynamic Indexing.";
      setIssueView({
        title: "Dynamic Indexing",
        rows: [],
        enableAll: false,
        rollbackAll: false,
      });
    } finally {
      isLoading.value = false;
    }
    return;
  }

  // ---- Schema Markup (special) ----------------------------------------------
  if (item === "Schema Markup") {
    const SCHEMA_KEY = generalTypeMap.SchemaMarkupKey;

    const cached = seoStore.getIssues(SCHEMA_KEY);
    if (cached?.length && seoStore.isFresh(SCHEMA_KEY)) {
      setIssueView({
        title: "Schema Markup",
        rows: cached,
        component: "SchemaMarkup",
        enableAll: false,
        rollbackAll: false,
      });
      return;
    }

    isLoading.value = true;
    try {
      const res = await handleResponse(
        apiService.fetchSchemeMarkup(projectUrl),
        {
          errorMsg: "Failed to fetch Schema Markup data",
        }
      );

      const schemas = res.success
        ? res.data?.schemas ?? res.data?.data?.schemas ?? []
        : [];

      const rows = Array.isArray(schemas) ? schemas : [];

      seoStore.setIssues(SCHEMA_KEY, rows);

      setIssueView({
        title: "Schema Markup",
        rows,
        component: "SchemaMarkup",
        enableAll: false,
        rollbackAll: false,
      });
    } catch (e) {
      console.error(e);
      apiError.value = "Failed to load Schema Markup.";
      setIssueView({
        title: "Schema Markup",
        rows: [],
        component: "SchemaMarkup",
        enableAll: false,
        rollbackAll: false,
      });
    } finally {
      isLoading.value = false;
    }
    return;
  }

  // ---- GSC Instant Indexing (placeholder)
  if (item === "GSC Instant Indexing") {
    setIssueView({
      title: "GSC Instant Indexing",
      rows: [],
      enableAll: false,
      rollbackAll: false,
    });
    return;
  }

  // ---- Generic issues (Title Tags, Meta Description, etc.)
  const apiType = generalTypeMap[item];
  if (!apiType) {
    setIssueView({
      title: `${item}`,
      rows: [],
      enableAll: false,
      rollbackAll: false,
    });
    return;
  }
  let cached =
    seoStore.getIssues?.(apiType) || seoStore.issuesByType?.[apiType];
  if (cached && Array.isArray(cached) && cached.length > 0) {
    if (item == "Heading Optimization") {
      const rowCached = createHeadingSection(cached);
      setIssueView({
        title: `${item}`,
        rows: rowCached,
        component: "Heading",
        enableAll: true,
        rollbackAll: true,
      });
      return;
    }

    setIssueView({
      title: `${item}`,
      rows: cached,
      enableAll: true,
      rollbackAll: true,
    });
    return;
  }

  isLoading.value = true;
  try {
    await new Promise((resolve) => setTimeout(resolve, 5000));

    const res = await apiFetchSeoIssues(apiType);

    if (!res.success) {
      apiError.value = res.error || `Failed to load ${item}`;
      setIssueView({
        title: `${item}`,
        rows: [],
        enableAll: false,
        rollbackAll: false,
      });
      return;
    }

    let rows = [];
    if (item === "Title Tags") {
      rows = res.data?.data?.titleTags ?? [];
    } else if (item === "Meta Description") {
      rows = res.data?.data?.metaDescription ?? [];
    } else {
      rows =
        res.data?.data && res.data.data[apiType]
          ? res.data.data[apiType]
          : res.data?.data ?? res.data ?? [];
    }

    seoStore.setIssues(apiType, rows);
    if (item == "Heading Optimization") {
      const rowCached = createHeadingSection(rows);
      setIssueView({
        title: `${item}`,
        rows: rowCached,
        component: "Heading",
        enableAll: true,
        rollbackAll: true,
      });
      return;
    }
    setIssueView({
      title: `${item}`,
      rows,
      enableAll: true,
      rollbackAll: true,
    });
  } catch (e) {
    console.error(e);
    apiError.value = "Unexpected error loading data.";
    setIssueView({
      title: `${item}`,
      rows: [],
      enableAll: false,
      rollbackAll: false,
    });
  } finally {
    isLoading.value = false;
  }
}

// ---------------------------
// Selection + mount
// ---------------------------
async function selectSidebarItem(item) {
  if (isLoading.value) return;
  selectedSidebarItem.value = item;
  await fetchDataForItem(item);
}

onMounted(async () => {
  activeTab.value = categoryTabs[0]?.key;
  defaultOpenKeys.value = [categoryTabs[1]?.key];
  let item = allSidebarCategories[0]?.items[0] || null;
  selectedSidebarItem.value = item;
  await fetchDataForItem(item);
});

// ---------------------------
// Deploy logic (+ optimistic store update)
// ---------------------------
const notificationStore = useNotificationStore();
function createHeadingSection(cached) {
  return cached
    .reduce((acc, curr) => {
      const matchRow = acc.find((rows) => rows.key === curr.headingType);
      if (!matchRow) {
        acc.push({ key: curr.headingType, rows: [curr] });
      } else {
        matchRow.rows.push(curr);
      }
      return acc;
    }, [])
    .sort(
      (a, b) =>
        Number(String(a?.key).charAt(1)) - Number(String(b?.key).charAt(1))
    );
}

async function handleDeployFixes(list) {
  // Show the DeployFix modal
  if (deployFixModal.value) {
    deployFixModal.value.show("deploy");
  }
  try {
    const typeKey = generalTypeMap[selectedSidebarItem.value] || null;
    const apiType = typeKey ?? selectedSidebarItem.value;
    const isOpenGraph = selectedSidebarItem.value === "Open Graph";
    const isTwitter = selectedSidebarItem.value === "Twitter Card";

    const detectOgKey = (r) => {
      if (Object.prototype.hasOwnProperty.call(r, "og_title")) return "og_title";
      if (Object.prototype.hasOwnProperty.call(r, "og_description")) return "og_description";
      if (Object.prototype.hasOwnProperty.call(r, "og_url")) return "og_url";
      return null;
    };
    const detectTwitterKey = (r) => {
      if (Object.prototype.hasOwnProperty.call(r, "twitter_card")) return "twitter_card";
      if (Object.prototype.hasOwnProperty.call(r, "twitter_title")) return "twitter_title";
      if (Object.prototype.hasOwnProperty.call(r, "twitter_description")) return "twitter_description";
      if (Object.prototype.hasOwnProperty.call(r, "twitter_site")) return "twitter_site";
      return null;
    };

    // Process each fix with realistic delays to match modal animation
    for (const row of list) {
      const ogKey = isOpenGraph ? detectOgKey(row) : null;
      const twKey = isTwitter ? detectTwitterKey(row) : null;

      const ogSuggestedFix = isOpenGraph
        ? row.suggestedFix ||
          row.deployedText ||
          (ogKey ? row[ogKey] : null) ||
          (ogKey ? row[`original_${ogKey}`] : null) ||
          ""
        : null;

      const twSuggestedFix = isTwitter
        ? row.suggestedFix ||
          row.deployedText ||
          (twKey ? row[twKey] : null) ||
          (twKey ? row[`original_${twKey}`] : null) ||
          ""
        : null;

      const payload = isOpenGraph
        ? {
            id: row.id,
            projectUrl,
            suggestedFix: ogSuggestedFix,
            type: ogKey,
          }
        : isTwitter
        ? {
            id: row.id,
            projectUrl,
            suggestedFix: twSuggestedFix,
            type: twKey,
          }
        : {
            id: row.id,
            pageUrl: row.pageUrl || row.url || null,
            suggestedFix: row.suggestedFix || null,
            type: apiType,
            projectUrl: projectUrl,
            projectId: projectId,
          };

      if (isOpenGraph) {
        if (!ogKey || !payload.type) {
          console.warn("[Deploy] Unable to determine Open Graph type", { row, ogKey });
          continue;
        }
        if (!payload.suggestedFix) {
          console.warn("[Deploy] Missing Open Graph suggested fix", { row, ogKey });
          continue;
        }
      }
      if (isTwitter) {
        if (!twKey || !payload.type) {
          console.warn("[Deploy] Unable to determine Twitter Card type", { row, twKey });
          continue;
        }
        if (!payload.suggestedFix) {
          console.warn("[Deploy] Missing Twitter Card suggested fix", { row, twKey });
          continue;
        }
      }

      const targetUrl = row.pageUrl || row.url || "row";

      // Simulate deployment time to match modal progress
      await new Promise((resolve) => setTimeout(resolve, 5000));

      const res = await handleResponse(
        isOpenGraph || isTwitter
          ? apiService.deployOpenGraphFix(payload)
          : apiService.deployFix(payload),
        {
          successMsg: `Fix deployed for ${targetUrl}`,
          errorMsg: `Network error while deploying fix for ${targetUrl}`,
        }
      );

      const wasSuccessful =
        res.success && (res.data?.success !== undefined ? res.data?.success : true);

      if (wasSuccessful) {
        // ✅ update the store immediately
        seoStore.markRowDeployed(typeKey, row.id);

        // Special handling for Open Graph: move suggestedFix into current (deployedText) and clear suggestedFix
        if (apiType === "open_graph") {
          if (ogKey) {
            const originalKey = `original_${ogKey}`;
            const newCurrent =
              payload.suggestedFix ||
              row.suggestedFix ||
              row.deployedText ||
              row[ogKey] ||
              row[originalKey] ||
              "";

            const updatedRow = {
              ...row,
              deployedText: newCurrent,
              suggestedFix: null,
              status: 1,
              deployed: true,
              [`deployed_${ogKey}`]: 1,
            };

            const updatedPiece = (seoStore.openGraph?.[ogKey] || []).map((r) =>
              String(r.id) === String(row.id) ? { ...r, ...updatedRow } : r
            );
            seoStore.setOpenGraphPiece(ogKey, updatedPiece);

            if (selectedSidebarItem.value === "Open Graph") {
              currentIssueData.value = {
                ...currentIssueData.value,
                tablesData: [
                  { key: "og_title", rows: seoStore.openGraph.og_title || [] },
                  { key: "og_description", rows: seoStore.openGraph.og_description || [] },
                  { key: "og_url", rows: seoStore.openGraph.og_url || [] },
                ],
              };
            }
          }
        }

        // Special handling for Twitter Card: move suggestedFix into current (deployedText) and clear suggestedFix
        if (selectedSidebarItem.value === "Twitter Card" || String(apiType || "").startsWith("twitter_")) {
          if (twKey) {
            const originalKey = `original_${twKey}`;
            const newCurrent =
              payload.suggestedFix ||
              row.suggestedFix ||
              row.deployedText ||
              row[twKey] ||
              row[originalKey] ||
              "";

            const updatedRow = {
              ...row,
              deployedText: newCurrent,
              suggestedFix: null,
              status: 1,
              deployed: true,
              [`deployed_${twKey}`]: 1,
            };

            const existingList = seoStore.twitterCard?.[twKey] || [];
            const updatedPiece = existingList.map((r) =>
              String(r.id) === String(row.id) ? { ...r, ...updatedRow } : r
            );
            seoStore.setTwitterCardPiece(twKey, updatedPiece);

            if (selectedSidebarItem.value === "Twitter Card") {
              const twitterTypes = [
                { key: "twitter_card" },
                { key: "twitter_title" },
                { key: "twitter_description" },
                { key: "twitter_site" },
              ];
              currentIssueData.value = {
                ...currentIssueData.value,
                tablesData: twitterTypes.map(({ key }) => ({
                  key,
                  rows: seoStore.twitterCard?.[key] || [],
                })),
              };
            }
          }
        }

        if (
          selectedSidebarItem.value === "Heading Optimization" ||
          selectSidebarItem.value == "Open Graph"
        ) {
          const apiType = generalTypeMap[selectedSidebarItem.value];
          const freshFlat = seoStore.getIssues(apiType) || [];
          const freshSections = createHeadingSection(freshFlat);
          currentIssueData.value = {
            ...currentIssueData.value,
            tablesData: freshSections,
          };
        } else {
          const tableRows = currentIssueData.value?.tablesData || [];
          const hasFlatRows =
            Array.isArray(tableRows) &&
            tableRows.some(
              (r) => r && Object.prototype.hasOwnProperty.call(r, "id")
            );

          if (hasFlatRows && typeKey) {
            const updatedStoreRow = seoStore.findIssueRow(typeKey, row.id);
            if (updatedStoreRow) {
              currentIssueData.value = {
                ...currentIssueData.value,
                tablesData: tableRows.map((r) =>
                  String(r.id) === String(row.id)
                    ? {
                        ...r,
                        ...updatedStoreRow,
                        // ensure deployed change reflects the suggested fix that was deployed
                        deployedText:
                          updatedStoreRow.deployedText ||
                          r.deployedText ||
                          r.suggestedFix,
                        suggestedFix: updatedStoreRow.suggestedFix ?? null,
                      }
                    : r
                ),
              };
            }
          }
        }
      }
    }

    // Hide modal after successful deployment
    setTimeout(() => {
      if (deployFixModal.value) {
        deployFixModal.value.closeModal();
        network.setSuccess("Fix deployed successfully!", {
          headline: `Fix deployed successfully!`,
          autoHideMs: 2500,
        });
      }
    }, 1000); // Small delay to show completion
  } catch (err) {
    console.error("❌ Error deploying fixes:", err);
    apiError.value = "Failed to deploy fixes.";
    notificationStore.error("Failed to deploy fixes.");

    // Hide modal on error as well
    if (deployFixModal.value) {
      deployFixModal.value.closeModal();
    }
  }
}

// ---------------------------
// Header counters / filters
// ---------------------------
const hideCompliant = ref(false);
const rows = computed(() => currentIssueData.value?.tablesData ?? []);
const totalCount = computed(() => rows.value.length);
const fixedCount = computed(
  () =>
    rows.value.filter(
      (r) => r.deployed === true || r.status === 1 || r.indexed === true
    ).length
);

const visibleRows = computed(() => {
  if (!hideCompliant.value) return rows.value;
  return rows.value.filter(
    (r) =>
      !(
        r.status === true ||
        r.deployed === true ||
        r.status === 1 ||
        r.indexed === true
      )
  );
});

const handleReloadFix = async (row) => {
  console.log("handleReloadFix", row);

  try {
    const payload = { id: row.id };
    console.log("payload", payload);

    // 🔹 Show the modal in regenerate mode before API call
    if (deployFixModal.value) {
      deployFixModal.value.show(
        "regenerate",
        `AI is generating a new fix for issue #${payload.id}. Please wait...`
      );
    }

    const res = await handleResponse(apiService.regenerateFix(payload), {
      successMsg: `Fix reloaded for ${payload.id}`,
      errorMsg: `Network error while regenerating fix for ${payload.id}`,
    });
    console.log("res ", res);

    if (res.success && res.data?.success) {
      // ✅ Update store with regenerate response
      seoStore.applyRegenerateResponse(res.data);

      // ✅ Refresh current table data with updated suggested fix
      const typeKey = generalTypeMap[selectedSidebarItem.value];
      const regenPayload =
        res.data?.data?.[typeKey] ||
        res.data?.data?.metaDescription ||
        res.data?.data?.titleTags ||
        res.data?.data?.metaKeywords ||
        res.data?.data?.missingHeadings ||
        res.data?.data?.missingImageAltText ||
        [];
      const regenRow =
        Array.isArray(regenPayload) && regenPayload.length
          ? regenPayload.find((r) => String(r.id) === String(payload.id)) ||
            regenPayload[0]
          : null;

      if (selectedSidebarItem.value === "Heading Optimization") {
        const apiType = generalTypeMap[selectedSidebarItem.value]; // "missingHeadings"
        const freshFlat = seoStore.getIssues(apiType) || [];
        const freshSections = createHeadingSection(freshFlat);

        currentIssueData.value = {
          ...currentIssueData.value,
          tablesData: freshSections,
        };
      } else if (typeKey) {
        const fresh = seoStore.getIssues(typeKey) || [];
        const updatedRow = fresh.find(
          (r) => String(r.id) === String(payload.id)
        );
        const tableRows = currentIssueData.value?.tablesData || [];
        const hasFlatRows = Array.isArray(tableRows) && tableRows.some((r) => r && Object.prototype.hasOwnProperty.call(r, "id"));

        const mergedRow = regenRow ? { ...updatedRow, ...regenRow } : updatedRow;
        const existingRow = tableRows.find(
          (r) => String(r.id) === String(payload.id)
        );
        const nextSuggestedFix =
          regenRow?.suggestedFix ??
          mergedRow?.suggestedFix ??
          existingRow?.suggestedFix;

        if (mergedRow && hasFlatRows) {
          currentIssueData.value = {
            ...currentIssueData.value,
            tablesData: tableRows.map((row) =>
              String(row.id) === String(payload.id)
                ? {
                    ...row,
                    ...mergedRow,
                    // Preserve original/source fields; regen should not overwrite them
                    originalTitle: row.originalTitle ?? mergedRow.originalTitle,
                    originalMeta: row.originalMeta ?? mergedRow.originalMeta,
                    originalKeyword:
                      row.originalKeyword ?? mergedRow.originalKeyword,
                    deployedText: row.deployedText ?? mergedRow.deployedText,
                    headingText: row.headingText ?? mergedRow.headingText,
                    suggestedFix: nextSuggestedFix ?? row.suggestedFix,
                  }
                : row
            ),
          };
        } else if (hasFlatRows) {
          console.warn(
            "[regen] row not found for immediate patch; refetching type",
            { typeKey, payload }
          );
          await refreshTypeFromApi(typeKey);
        }

        // Extra: apply optimistic patch to the original row object to update UI instantly
        const directRowIdx = tableRows.findIndex(
          (r) => String(r.id) === String(payload.id)
        );
        if (directRowIdx !== -1 && regenRow?.suggestedFix) {
          tableRows[directRowIdx].suggestedFix = regenRow.suggestedFix;
        }
      }

      // 🔹 Special refresh for Heading Optimization
      network.setSuccess("Regenerated successfully!", {
        headline: `Regenerated successfully!`,
        autoHideMs: 2500,
      });

      // 🔹 Close modal after short delay to show success
      setTimeout(() => {
        if (deployFixModal.value) {
          deployFixModal.value.closeModal();
        }
      }, 1500);
    } else {
      // ❌ Close modal on failure
      if (deployFixModal.value) {
        deployFixModal.value.closeModal();
      }
    }
  } catch (error) {
    console.error("❌ Error regenerating fix:", error);
    apiError.value = "Failed to regenerate fix.";
    notificationStore.error("Failed to regenerate fix.");

    // ❌ Close modal on error
    if (deployFixModal.value) {
      deployFixModal.value.closeModal();
    }
  }
};

// Force refetch for a specific type and rehydrate current table (used when regen patch misses)
async function refreshTypeFromApi(typeKey) {
  try {
    console.debug("[regen] refreshing type from API", typeKey);
    const res = await apiFetchSeoIssues(typeKey);
    if (!res.success) {
      console.warn("[regen] refresh failed", res.error);
      return;
    }
    let rows = [];
    if (typeKey === "titleTags") {
      rows = res.data?.data?.titleTags ?? [];
    } else if (typeKey === "metaDescription") {
      rows = res.data?.data?.metaDescription ?? [];
    } else {
      rows =
        res.data?.data && res.data.data[typeKey]
          ? res.data.data[typeKey]
          : res.data?.data ?? res.data ?? [];
    }
    seoStore.setIssues(typeKey, rows);
    const tableRows = currentIssueData.value?.tablesData || [];
    const hasFlatRows =
      Array.isArray(tableRows) &&
      tableRows.some((r) => r && Object.prototype.hasOwnProperty.call(r, "id"));
    if (hasFlatRows) {
      currentIssueData.value = {
        ...currentIssueData.value,
        tablesData: rows,
      };
    }
    console.debug("[regen] refresh complete", { count: rows.length });
  } catch (e) {
    console.error("[regen] refreshTypeFromApi exception", e);
  }
}

// Header actions
const handleDeployAll = (list) => handleDeployFixes(list);
const handleRollbackAll = (_list) => {};
const handleRefinePrompt = () => {};
const handleFeedback = (_v) => {};
const handleHeaderHelp = () => {};
const handleAiSuggestion = () => {};
</script>
