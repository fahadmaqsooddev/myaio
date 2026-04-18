<template>
  <!-- ✅ Loader State -->
  <template v-if="isLoading">
    <div class="relative min-h-[500px] flex items-center justify-center">
      <AiLoader />
    </div>
  </template>

  <!-- ✅ Error State -->
  <template v-else-if="apiError">
    <div
      class="bg-surface-inner border !border-gray-700 rounded-lg p-4 min-h-[500px] flex items-center justify-center text-sm text-red-600"
    >
      {{ apiError }}
    </div>
  </template>

  <!-- ✅ Main Content -->
  <template v-else>
    <template v-if="selectedSidebarItem && currentIssueData">
      <!-- ✅ Dynamic Indexing Special Case -->
      <DynamicIndexingTable
        v-if="isDynamicIndexing"
        :data="currentIssueData"
      />

      <!-- ✅ OpenGraph / TwitterCard / Heading Sections -->
      <template
        v-else-if="
          (isOpenHeading || isOpenGraphIssue) &&
          Array.isArray(currentIssueData.tablesData)
        "
      >
        <component
          :is="resolvedComponent"
          :issueName="currentIssueData?.pageTitleLabel || selectedSidebarItem"
          :sectionsData="Array.isArray(currentIssueData?.tablesData) ? currentIssueData.tablesData : []"
          :hasEnableAll="currentIssueData.hasEnableAll"
          :hasRollbackAll="currentIssueData.hasRollbackAll"
          :pageTitleLabel="currentIssueData.pageTitleLabel"
          @ai-suggestion="$emit('ai-suggestion', $event)"
          @deploy-fixes="$emit('deploy-fixes', $event)"
          @save-suggested="onSaveSuggested"
          @reload-fix="$emit('reload-fix', $event)"
        />
      </template>

      <!-- ✅ Default Table Fallback -->
      <template v-else>
        <component
          :is="resolvedComponent"
          :issueName="currentIssueData?.pageTitleLabel || selectedSidebarItem"
          :tablesData="currentIssueData.tablesData"
          :hasEnableAll="currentIssueData.hasEnableAll"
          :hasRollbackAll="currentIssueData.hasRollbackAll"
          :pageTitleLabel="currentIssueData.pageTitleLabel"
          @ai-suggestion="$emit('ai-suggestion', $event)"
          @deploy-fixes="$emit('deploy-fixes', $event)"
          @save-suggested="onSaveSuggested"
          @reload-fix="$emit('reload-fix', $event)"
        />
      </template>
    </template>

    <!-- ✅ Empty State -->
    <template v-else>
      <div
        class="bg-surface-inner border !border-gray-700 rounded-lg p-4 min-h-[500px] flex items-center justify-center text-text-muted text-sm"
      >
        Select a recommendation from the sidebar to view details.
      </div>
    </template>
  </template>
</template>

<script setup>
import { computed } from "vue";
import AiLoader from "@/components/loader/aiLoader.vue";
import Table from "./Table.vue";
import SchemaMarkup from "./SchemaMarkup.vue";
import SectionTable from "./SectionTable.vue";
import DynamicIndexingTable from "./DynamicIndexingTable.vue";

const props = defineProps({
  isLoading: { type: Boolean, default: false },
  apiError: { type: String, default: "" },
  selectedSidebarItem: { type: String, default: null },
  currentIssueData: { type: Object, default: null },
  activeComponent: { type: [Object, Function, String], default: null },
});

defineEmits(["ai-suggestion", "deploy-fixes", "save-suggested", "reload-fix"]);

/* ──────────────── Conditional Render Checks ──────────────── */
const isOpenGraphIssue = computed(() => {
  const issue = (props.selectedSidebarItem || "").toLowerCase();
  return (
    issue.includes("open graph") ||
    issue.includes("og ") ||
    issue.includes("twitter card")
  );
});

const isOpenHeading = computed(() => {
  return props.selectedSidebarItem === "Heading Optimization";
});

const isDynamicIndexing = computed(() => {
  const issue = (props.selectedSidebarItem || "").toLowerCase();
  return issue.includes("dynamic indexing") || issue.includes("indexing");
});

/* ──────────────── Dynamic Component Resolver ──────────────── */
const resolvedComponent = computed(() => {
  if (props.activeComponent === "SchemaMarkup") return SchemaMarkup;
  if (
    props.activeComponent === "OpenGraph" ||
    props.activeComponent === "Heading"
  )
    return SectionTable;
  return props.activeComponent || Table;
});

/* ──────────────── Event: Save Suggested Fix ──────────────── */
async function onSaveSuggested(row) {
  console.log("💾 Saving suggested edit:", row);
}
</script>
