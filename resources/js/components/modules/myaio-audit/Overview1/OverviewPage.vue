<template>
  <div class="flex flex-col min-h-screen gap-10 px-4">
    <OverviewHeader />
    <!-- <OverviewDashboard /> -->
    <OverviewDashboardNew />
    <SeoRecomendationCategory />
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted, watch, nextTick } from "vue";
import OverviewHeader from "./OverviewHeader.vue";
import OverviewDashboardNew from "./OverViewDashboardNew.vue";
import SeoRecomendationCategory from "../../SeoRecomendationCategory/index.vue";

// Tab handling
const categoryTabs = [
  { key: "all", label: "All" },
  { key: "technical", label: "Technical Fixes" },
  { key: "content", label: "Content Optimizations" },
  { key: "new", label: "New Content" },
  { key: "schema", label: "Schema Markup" },
  { key: "indexing", label: "Indexing" },
];
const activeTab = ref("all");
const tabRefs = ref([]);
const tabsContainer = ref(null);
const tabUnderline = reactive({ left: 0, width: 0 });
const activeTabIndex = computed(() =>
  categoryTabs.findIndex((t) => t.key === activeTab.value)
);
function updateTabUnderline() {
  nextTick(() => {
    const idx = activeTabIndex.value;
    const el = tabRefs.value[idx];
    if (el && tabsContainer.value) {
      const containerRect = tabsContainer.value.getBoundingClientRect();
      const tabRect = el.getBoundingClientRect();
      tabUnderline.left =
        tabRect.left - containerRect.left + tabsContainer.value.scrollLeft;
      tabUnderline.width = tabRect.width;
    }
  });
}
watch([activeTab, tabRefs], updateTabUnderline, { immediate: true });

const selectedSidebarItem = ref(null);
const openSidebarCategory = ref(null);

// Mount
onMounted(async () => {
  activeTab.value = "technical";
  openSidebarCategory.value = "technical";
  selectedSidebarItem.value = "titleTags";

  updateTabUnderline();
  // fetchOverviewData();
});
</script>
