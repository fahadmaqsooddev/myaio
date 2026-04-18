<template>
  <div class="flex flex-col gap-4">
    <!-- Title + Actions -->
    <div class="flex items-center justify-end">

      <div class="flex items-center gap-2">
        <button
          v-if="isDynamicIndexing"
          class="px-3 py-1.5 rounded-lg text-sm bg-emerald-600 text-white hover:bg-emerald-500"
          @click="showAddModal = true"
        >
          + Add Page
        </button>
        <button
          class="px-3 py-1.5 rounded-lg text-sm bg-indigo-600 text-white hover:bg-indigo-500 disabled:opacity-50"
          :disabled="selectedIds.length === 0"
          @click="emitDeployFixes"
        >
          Deploy Fixes ({{ selectedIds.length }})
        </button>
        <button
          v-if="hasRollbackAll"
          class="px-3 py-1.5 rounded-lg text-sm bg-surface-inner text-white hover:bg-surface-hover"
          @click="clearAll"
        >
          Clear
        </button>
      </div>
    </div>

    <!-- Filter Bar -->
    <div class="flex items-center justify-between flex-wrap gap-3">
      <div class="flex items-center gap-2 flex-wrap">
        <input
          class="bg-surface-inner text-white/80 placeholder:text-white/40 rounded-lg px-3 py-1.5 border border-gray-800 focus:outline-none"
          placeholder="Search (optional)…"
          v-model="query"
        />
        <button
          v-for="type in ['all', 'not', 'yes']"
          :key="type"
          class="px-3 py-1.5 rounded-lg text-sm border"
          :class="[
            filter === type
              ? 'bg-surface-hover text-white border-gray-700'
              : 'bg-surface-inner text-white/80 border-gray-800 hover:text-white',
          ]"
          @click="filter = type"
        >
          {{
            type === "all"
              ? "All"
              : type === "not"
              ? "Not Deployed"
              : "Deployed"
          }}
          <span v-if="type !== 'all'"
            >({{ type === "not" ? notDeployedCount : deployedCount }})</span
          >
        </button>
      </div>

      <!-- Pagination -->
      <div class="flex items-center gap-2">
        <label class="text-xs text-white/70">Rows per page</label>
        <select
          class="bg-surface-inner text-white/90 rounded border border-gray-800 px-2 py-1"
          v-model.number="pageSize"
        >
          <option :value="10">10</option>
          <option :value="20">20</option>
          <option :value="50">50</option>
        </select>
      </div>
    </div>

    <!-- Table -->
    <div class="w-full overflow-x-auto">
      <table class="min-w-[1200px] w-full table-fixed text-sm text-text-muted">
        <thead>
          <tr class="border-b border-gray-800 text-left text-gray-300">
            <th class="py-3 px-2 w-6"></th>
            <th class="py-3 px-2 w-32">Deploy</th>
            <!-- <th class="py-3 px-2 w-32">Status</th> -->
            <th
              class="py-3 px-2 w-[22%]"
              :class="[isOrignalTitle ? 'w-[20%] ' : 'w-[40%]']"
            >
              {{ isCanonicalIssue ? "Canonical URL" : "Page URL" }}
            </th>
            <th v-if="showImageUrlColumn" class="py-3 px-2 w-[20%]">
              Image URL
            </th>
            <th v-if="showCurrentImgAltColumn" class="py-3 px-2 w-[20%]">
              Current Img Alt
            </th>
            <th
              v-if="showContentColumns && isOrignalTitle"
              class="py-3 px-2 w-[22%]"
            >
              {{ originalColumnLabel }}
            </th>
            <th
              v-if="showContentColumns && isOrignalTitle"
              class="py-3 px-2 w-[22%]"
            >
              {{ deployedColumnLabel }}
            </th>
            <th
              v-if="showContentColumns && showAIFixColumn"
              class="py-3 px-2 w-[26%]"
            >
              Suggested Fix
            </th>
          </tr>
        </thead>

        <tbody>
          <tr
            v-for="row in pagedRows"
            :key="row.id"
            class="border-b border-gray-900 hover:bg-surface-hover align-top"
          >
            <!-- Select -->
            <td class="py-3 px-2">
              <input
                type="checkbox"
                :checked="selected.has(row.id)"
                @change="onSelect(row.id, $event)"
              />
            </td>

            <!-- Deploy -->
            <td class="py-3 px-2">
              <span :class="statusBadgeClass(row)">
                {{ statusText(row) }}
              </span>
            </td>

            <!-- URL -->
            <td class="py-3 px-2 break-words text-indigo-400 hover:underline">
              <a
                :href="row.pageUrl || row.url"
                target="_blank"
                rel="noopener noreferrer"
              >
                {{ row.pageUrl || row.url }}
              </a>
            </td>
            <td v-if="showImageUrlColumn" class="py-3 px-2">
              <a
                v-if="resolveImageUrl(row)"
                :href="resolveImageUrl(row)"
                target="_blank"
                rel="noopener noreferrer"
              >
                <img
                  :src="resolveImageUrl(row)"
                  alt="Image Preview"
                  class="max-w-[120px] max-h-[80px] object-contain rounded hover:opacity-90 transition-opacity"
                />
              </a>
              <span v-else class="text-gray-500 italic">N/A</span>
            </td>
            <td
              v-if="showCurrentImgAltColumn"
              class="py-3 px-2 break-words whitespace-normal text-gray-200"
            >
              {{ currentImgAltText(row) || "--" }}
            </td>

            <!-- Original Title -->
            <td
              v-if="showContentColumns && isOrignalTitle"
              class="py-3 px-2 break-words whitespace-normal text-gray-200"
            >
              {{ originalText(row) || "--" }}

              <template v-if="showLengthInfo">
                <div class="mt-2">
                  <div class="h-2 rounded-full bg-gray-800/80">
                    <div
                      class="h-2 rounded-full transition-all"
                      :style="{
                        width: percent(len(originalText(row))) + '%',
                        background: barBg(len(originalText(row))),
                      }"
                    />
                  </div>
                  <div class="mt-1 text-[11px] text-gray-400">
                    Length:
                    {{ len(originalText(row)) }}
                    /
                    {{ maxLength }}
                  </div>
                </div>
              </template>
            </td>

            <!-- Deployed Changes -->
            <td
              v-if="showContentColumns && isOrignalTitle"
              class="py-3 px-2 break-words whitespace-normal text-gray-200"
            >
              {{ deployedText(row) || "--" }}

              <template v-if="showLengthInfo">
                <div class="mt-2">
                  <div class="h-2 rounded-full bg-gray-800/80">
                    <div
                      class="h-2 rounded-full transition-all"
                      :style="{
                        width: percent(len(deployedText(row))) + '%',
                        background: barBg(len(deployedText(row))),
                      }"
                    />
                  </div>
                  <div class="mt-1 text-[11px] text-gray-400">
                    Length: {{ len(deployedText(row)) }} / {{ maxLength }}
                  </div>
                </div>
              </template>
            </td>

            <!-- Suggested Fix -->
            <!-- Suggested Fix -->
            <td
              v-if="showContentColumns && showAIFixColumn"
              class="py-3 px-2 break-words whitespace-normal text-gray-200"
            >
              <div v-if="editingId === row.id" class="flex flex-col gap-2">
                <textarea
                  v-model="editValue"
                  class="w-full bg-surface-inner text-white rounded-lg px-2 py-1 border border-gray-700 focus:outline-none"
                  rows="2"
                ></textarea>

                <div class="mt-2">
                  <div class="h-2 rounded-full bg-gray-800/80">
                    <div
                      class="h-2 rounded-full transition-all"
                      :style="{
                        width: percent(len(editValue)) + '%',
                        background: barBg(len(editValue)),
                      }"
                    />
                  </div>
                  <div class="mt-1 text-[11px] text-gray-400">
                    Length: {{ len(editValue) }} / {{ maxLength }}
                  </div>
                </div>

                <div class="flex gap-2">
                  <button
                    class="px-2 py-1 text-xs rounded bg-green-600 text-white hover:bg-green-500"
                    @click="saveEdit(row)"
                  >
                    Save
                  </button>
                  <button
                    class="px-2 py-1 text-xs rounded bg-gray-700 text-white hover:bg-gray-600"
                    @click="cancelEdit"
                  >
                    Cancel
                  </button>
                </div>
              </div>

              <div v-else class="flex flex-col gap-2">
                <div class="flex items-start justify-between gap-2 w-full">
                  <template v-if="row.suggestedFix">
                    <span class="text-gray-200">
                      {{ row.suggestedFix }}
                    </span>
                  </template>
                  <template v-else-if="hasDeployedChange(row)">
                    <span class="text-gray-400"></span>
                  </template>
                  <template v-else>
                    <div class="flex items-center gap-2 animate-pulse">
                      <div
                        class="h-2.5 w-2.5 rounded-full bg-gradient-to-r from-sky-400 via-fuchsia-500 to-pink-500 shadow-lg"
                      ></div>
                      <span
                        class="text-fuchsia-200 font-medium italic tracking-wide"
                      >
                        Awaiting AI Fix...
                      </span>
                    </div>
                  </template>

                  <!-- Action Buttons -->
                  <div class="flex items-center gap-1">
                    <!-- Reload button -->
                    <button
                      class="p-1 text-xs rounded bg-blue-700 text-white hover:bg-blue-600"
                      @click="handleReload(row)"
                      title="Reload suggested fix"
                    >
                      <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="w-4 h-4"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 
         11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 
         2H15"
                        />
                      </svg>
                    </button>

                    <!-- Edit button -->
                    <button
                      class="p-1 text-xs rounded bg-gray-700 text-white hover:bg-gray-600"
                      @click="() => startEdit(row)"
                      title="Edit suggested fix"
                    >
                      ✏️
                    </button>
                  </div>
                </div>

                <template v-if="showLengthInfo">
                  <div class="mt-2">
                    <div class="h-2 rounded-full bg-gray-800/80">
                      <div
                        class="h-2 rounded-full transition-all"
                        :style="{
                          width: percent(len(row.suggestedFix)) + '%',
                          background: barBg(len(row.suggestedFix)),
                        }"
                      />
                    </div>
                    <div class="mt-1 text-[11px] text-gray-400">
                      Length: {{ len(row.suggestedFix) }} / {{ maxLength }}
                    </div>
                  </div>
                </template>
              </div>
            </td>
          </tr>

          <!-- Empty State -->
          <tr v-if="pagedRows.length === 0">
            <td
              :colspan="showContentColumns ? 6 : 3"
              class="py-10 text-center text-white/60"
            >
              No rows match this filter.
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination Footer -->
    <div
      class="flex flex-col md:flex-row items-center justify-between gap-3 mt-4"
    >
      <div class="text-xs text-white/60">
        Showing <strong>{{ startIndex + 1 }}</strong
        >–<strong>{{ endIndex }}</strong> of
        <strong>{{ filteredRows.length }}</strong>
      </div>
      <div class="flex items-center gap-2">
        <button
          class="px-3 py-1.5 rounded-lg text-sm bg-surface-inner text-white hover:bg-surface-hover disabled:opacity-50"
          :disabled="page === 1"
          @click="page--"
        >
          Prev
        </button>
        <div class="text-white/80 text-sm">
          Page {{ page }} / {{ totalPages }}
        </div>
        <button
          class="px-3 py-1.5 rounded-lg text-sm bg-surface-inner text-white hover:bg-surface-hover disabled:opacity-50"
          :disabled="page === totalPages || totalPages === 0"
          @click="page++"
        >
          Next
        </button>
      </div>
    </div>

    <!-- Add Page Modal -->
    <AddDynamicIndexPageModal
      v-model="showAddModal"
      :pages="candidatesForAdd"
      :busy="addingBusy"
      @added="handleAddOne"
    />
  </div>
</template>

<script setup>
import { computed, reactive, ref, watch } from "vue";
import apiService from "@/services/apiService";
import { useSeoStore } from "@/store/seoIssues";
import { useNetworkStore } from "@/store/network";
import AddDynamicIndexPageModal from "../../../modules/myaio-audit/Overview1/IndexPageModal.vue"; // adjust path

/* ---------- Props & Emits ---------- */
const props = defineProps({
  issueName: { type: String, required: true },
  tablesData: { type: Array, default: () => [] },
  hasEnableAll: { type: Boolean, default: false },
  hasRollbackAll: { type: Boolean, default: false },
  pageTitleLabel: { type: String, default: "" },
});
console.log("props", props);
const emit = defineEmits([
  "ai-suggestion",
  "deploy-fixes",
  "save-suggested",
  "reload-fix",
]);

const seoStore = useSeoStore();
const network = useNetworkStore?.() || {
  setSuccess: () => {},
  setError: () => {},
};

/* ---------- Constants ---------- */
const STANDARD = 60;
const GOOD_MIN = 30;
const PERFECT_MIN = 50;
const DYNAMIC_KEY = "dynamicIndexing";

const META_DESCRIPTION = {
  STANDARD: 160,
  GOOD_MIN: 70,
  PERFECT_MIN: 110,
};

const TITLE_TAG_LIMITS = {
  STANDARD: 60,
  GOOD_MIN: 30,
  PERFECT_MIN: 50,
};

/* ---------- State ---------- */
const rows = computed(() => props.tablesData ?? []);
const selected = reactive(new Set());
const query = ref("");
const filter = ref("all"); // 'all' | 'yes' | 'not'
console.log("rows", rows.value);

/* pagination */
const page = ref(1);
const pageSize = ref(10);

/* inline edit */
const editingId = ref(null);
const editValue = ref("");

/* add page modal */
const showAddModal = ref(false);
const addingBusy = ref(false);

/* ---------- Schema awareness ---------- */
const isDynamicIndexing = computed(() => {
  const name = (props.issueName || "").toLowerCase();
  if (name.includes("indexing")) return true;
  const first = rows.value?.[0];
  return first
    ? "indexed" in first ||
        "indexing" in first ||
        "status_for_indexing" in first
    : false;
});

const isCanonicalIssue = computed(() =>
  (props.issueName || "").toLowerCase().includes("canonical")
);
const isMissingImageIssue = computed(() =>
  (props.issueName || "").toLowerCase().includes("missing image alt text")
);
const showContentColumns = computed(() => !isDynamicIndexing.value);
const isOrignalTitle = computed(
  () => !isMissingImageIssue.value && !isCanonicalIssue.value
);
const showCurrentImgAltColumn = computed(() => isMissingImageIssue.value);
const showAIFixColumn = computed(
  () => !(props.issueName || "").toLowerCase().includes("canonical")
);

const originalColumnLabel = computed(() => {
  const name = (props.issueName || "").toLowerCase();
  if (name.includes("meta keywords")) return "Original Meta Keywords";
  if (name.includes("meta description")) return "Original Description";
  return "Original Title";
});

const deployedColumnLabel = computed(() => {
  const name = (props.issueName || "").toLowerCase();
  if (name.includes("meta keywords")) return "Current Meta Keywords";
  if (name.includes("meta description")) return "Current Description";
  if (name.includes("title tags")) return "Current Title";
  return "Deployed Change";
});
watch(rows, () => {
  selected.clear();
  page.value = 1;
});

const selectedIds = computed(() => Array.from(selected));

function resolveImageUrl(row) {
  return row?.img_url || row?.imageUrl || null;
}

function currentImgAltText(row) {
  return row?.deployed_text || row?.deployedText || "";
}

function selectOnlyOne(id) {
  selected.clear(); // Clear any previously selected row
  selected.add(id); // Add the new selected row
}

function toggleRow(id) {
  if (selected.has(id)) selected.delete(id);
  else selected.add(id);
}
function onSelect(id, event) {
  const checked = event?.target?.checked;
  if (checked) {
    selected.add(id);
  } else {
    selected.delete(id);
  }
}
function toggleAll(e) {
  const checked = e.target.checked;
  if (checked) selectAll();
  else clearAll();
}
function selectAll() {
  selected.clear();
  rows.value.forEach((r) => selected.add(r.id));
}
function clearAll() {
  selected.clear();
}
const showImageUrlColumn = computed(() => {
  return rows.value.some((row) => !!resolveImageUrl(row));
});
function emitDeployFixes() {
  const readyRows = rows.value.filter((r) => selected.has(r.id));
  emit("deploy-fixes", readyRows);
}

/* ---------- Status helpers ---------- */
function isTruthyFlag(flag) {
  if (flag === true || flag === "true") return true;
  const num = Number(flag);
  return Number.isNaN(num) ? false : num === 1;
}

function isDeployed(row) {
  return (
    [row.deployed, row.status, row.deploy_status, row.status_for_indexing].some(
      isTruthyFlag
    ) || false
  );
}

function statusText(row) {
  // Use deployed semantics across UI tabs for consistency
  return isDeployed(row) ? "Deployed" : "Not Deployed";
}
function statusBadgeClass(row) {
  return isDeployed(row)
    ? "inline-flex px-2 py-0.5 rounded bg-green-900/70 text-green-300"
    : "inline-flex px-2 py-0.5 rounded bg-red-900/60 text-red-300";
}

function originalText(row) {
  return (
    row.originalTitle ||
    row.originalMeta ||
    row.headingText ||
    row.originalKeyword ||
    ""
  );
}

function deployedText(row) {
  return (
    row.deployedText ||
    row.fix_text ||
    row.fixText ||
    originalText(row)
  );
}

function hasDeployedChange(row) {
  return typeof (row.deployedText || row.fix_text || row.fixText) === "string"
    ? (row.deployedText || row.fix_text || row.fixText).trim().length > 0
    : false;
}


/* ---------- Length helpers ---------- */
function len(v) {
  return typeof v === "string" ? v.trim().length : 0;
}
function percent(value) {
  const s = Math.max(1, maxLength.value);
  return Math.min(100, Math.round((value / s) * 100));
}

function barBg(value) {
  const limits = activeLimits.value;

  if (value >= limits.STANDARD) return "#ef4444"; // Too long
  if (value >= limits.PERFECT_MIN)
    return "linear-gradient(90deg, #a855f7, #ec4899)"; // ✅
  if (value >= limits.GOOD_MIN) return "#8b5cf6"; // ⚠️
  return "#ec4899"; // ❌ too short
}

/* ---------- Inline edit ---------- */
function startEdit(row) {
  if (!showContentColumns.value) return;
  editingId.value = row.id;
  editValue.value = row.suggestedFix || "";
}
function cancelEdit() {
  editingId.value = null;
  editValue.value = "";
}
function saveEdit(row) {
  row.suggestedFix = editValue.value;
  emit("save-suggested", { ...row });
  editingId.value = null;
  editValue.value = "";
}

/* ---------- Filtered view ---------- */
const baseRowsForCounts = computed(() =>
  isDynamicIndexing.value
    ? rows.value.filter((row) => row.indexing === 1)
    : rows.value
);
const deployedCount = computed(() =>
  baseRowsForCounts.value.filter(isDeployed).length
);
const notDeployedCount = computed(() =>
  baseRowsForCounts.value.filter((row) => !isDeployed(row)).length
);

const filteredRows = computed(() => {
  let r = rows.value;

  // ❌ Current logic (hides indexing = 1 if status_for_indexing is 0)
  // r = r.filter((row) => Number(row.status_for_indexing) === 1);

  // ✅ Instead, show ALL rows where indexing === 1
  if (isDynamicIndexing.value) {
    r = r.filter((row) => row.indexing === 1);
  }

  if (filter.value === "yes") r = r.filter(isDeployed);
  else if (filter.value === "not") r = r.filter((x) => !isDeployed(x));

  const q = query.value.trim().toLowerCase();
  if (q) {
    r = r.filter(
      (x) =>
        ((x.pageUrl || x.url || "") + "").toLowerCase().includes(q) ||
        (originalText(x) || "").toLowerCase().includes(q) ||
        (deployedText(x) || "").toLowerCase().includes(q) ||
        ((x.suggestedFix || "") + "").toLowerCase().includes(q)
    );
  }

  return r;
});

const candidatesForAdd = computed(() =>
  rows.value.filter((r) => {
    const idx = Number(r.indexing) === 1;
    const deployed = Number(r.status_for_indexing) === 1;
    return !idx || (idx && !deployed);
  })
);

function handleReload(row) {
  console.log("🔄 Reload clicked for row:", row);
  emit("reload-fix", row); // ✅ send to parent with full row
}

/* ---------- Pagination ---------- */
const totalPages = computed(() =>
  filteredRows.value.length === 0
    ? 0
    : Math.ceil(filteredRows.value.length / pageSize.value)
);

watch([filteredRows, pageSize], () => {
  if (page.value > totalPages.value)
    page.value = Math.max(1, totalPages.value || 1);
});

const startIndex = computed(() => {
  if (filteredRows.value.length === 0) return 0;
  return (page.value - 1) * pageSize.value;
});
const endIndex = computed(() => {
  if (filteredRows.value.length === 0) return 0;
  return Math.min(startIndex.value + pageSize.value, filteredRows.value.length);
});
const pagedRows = computed(() =>
  filteredRows.value.slice(startIndex.value, endIndex.value)
);

/* ---------- Modal handlers (call API here) ---------- */
async function handleAddOne(pickedPage) {
  // pickedPage is a single object from the modal
  if (!pickedPage?.id) return;

  addingBusy.value = true;
  try {
    // POST { id } to add & deploy
    const res = await apiService.addPageIndex(pickedPage.id);
    const ok =
      (res?.data && (res.data.success === true || res.data.status === "ok")) ||
      res?.success === true;

    if (!ok) {
      network.setError?.("Failed to add page to indexing", {
        headline: "Error",
      });
      return;
    }

    // Optimistic update for this id in the store:
    // - marks deployed and indexed
    seoStore.updateIssueRow(DYNAMIC_KEY, pickedPage.id, {
      indexing: 1,
      indexed: true,
      status_for_indexing: 1,
    });

    network.setSuccess?.("Added page to Dynamic Indexing", {
      headline: "Success",
      autoHideMs: 2200,
    });

    showAddModal.value = false;
  } catch (e) {
    console.error("addPageIndex error:", e);
    network.setError?.("Failed to add page to indexing", {
      headline: "Network error",
    });
  } finally {
    addingBusy.value = false;
  }
}

const showLengthInfo = computed(() => {
  const name = props.issueName?.toLowerCase() || "";
  return name.includes("title tags") || name.includes("meta description");
});

const activeLimits = computed(() => {
  const name = props.issueName?.toLowerCase() || "";
  return name.includes("meta description")
    ? META_DESCRIPTION
    : TITLE_TAG_LIMITS;
});

const maxLength = computed(() => activeLimits.value.STANDARD);

</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
