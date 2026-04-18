<template>
  <div class="w-full bg-surface-inner rounded-xl overflow-hidden">
    <!-- Header -->
    <div
      class="flex items-center justify-between py-4 bg-[#131327] border-b border-[#1F2339] rounded-t-xl"
    >
      <h2 class="text-[18px] font-semibold text-white leading-none">
        Dynamic Indexing
      </h2>

      <button
        @click="emitDeployFixes"
        :disabled="isDeploying"
        class="bg-[#2B82F7] hover:bg-[#2267c4] text-white font-medium text-[15px] px-6 py-2.5 rounded-lg shadow-md transition-all duration-200 flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed"
        style="line-height: 1.2"
      >
        <span v-if="!isDeploying">Deploy Fixes</span>
        <span v-else class="animate-pulse">Deploying...</span>
      </button>
    </div>

    <!-- Table -->
    <div class="w-full overflow-x-auto p-3">
      <table class="min-w-full text-sm text-white/80">
        <colgroup>
          <col class="w-[5%] sm:w-[6%]" />
          <col class="w-[40%] sm:w-[45%]" />
          <col class="w-[30%] sm:w-[30%]" />
          <col class="w-[25%] sm:w-[20%]" />
        </colgroup>

        <thead>
          <tr
            class="border-b border-gray-800 text-left text-[#B0B0B0] text-[17px] font-semibold"
          >
            <th class="py-3 px-2">
              <input
                type="checkbox"
                class="custom-checkbox"
                :checked="allSelected"
                @change="toggleSelectAll"
              />
            </th>
            <th class="py-3 px-2">URLS</th>
            <th class="py-3 px-2">STATUS</th>
            <th class="py-3 px-2"></th>
          </tr>
        </thead>

        <tbody>
          <template v-for="(group, groupId) in groupedRows" :key="groupId">
            <tr>
              <td colspan="4" class="p-0">
                <div :class="{ 'grouped-border': group.some(item => item.indexing !== 0) }">
                    <table class="w-full">
                    <colgroup>
                      <col class="w-[5%] sm:w-[6%]" />
                      <col class="w-[40%] sm:w-[45%]" />
                      <col class="w-[30%] sm:w-[30%]" />
                      <col class="w-[25%] sm:w-[20%]" />
                    </colgroup>

                    <tbody>
                      <tr
                        v-for="(row, index) in group"
                        :key="row.id"
                        :class="[
                          'border-b border-[#2A2A40] last:border-none transition-colors',
                          'hover:bg-[#1E223D]/60',
                        ]"
                      >
                        <!-- Checkbox -->
                        <td class="py-3 px-2">
                          <input
                            type="checkbox"
                            class="custom-checkbox"
                            :checked="isSelected(row.id)"
                            :disabled="!!row.rapid_url_project_id"
                            @change="toggleSelect(row.id)"
                          />
                        </td>

                        <!-- URL -->
                        <td
                          class="py-3 px-2 break-words max-w-[200px] whitespace-normal"
                        >
                          <a
                            v-if="row.pageUrl || row.url"
                            :href="row.pageUrl || row.url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="text-[#2B82F7] hover:underline font-medium transition-colors text-base break-all"
                          >
                            {{ row.pageUrl || row.url }}
                          </a>
                          <span v-else class="text-gray-500 italic text-base"
                            >N/A</span
                          >
                        </td>

                        <!-- Status -->
                        <td class="py-3 px-2">
                          <span
                            :class="[
                              'inline-flex items-center justify-center rounded-[10px] font-semibold px-4 py-2.5 min-w-[110px] text-center shadow-sm transition-colors duration-200 text-sm sm:text-[16px]',
                              row.indexing === 0
                                ? 'bg-[#90909014] text-gray-300 shadow-inner'
                                : 'bg-[#2563EB3D] text-[#cfd4ff] shadow-inner',
                            ]"
                          >
                            {{
                              row.indexing === 0 ? "Not Indexed" : "In-process"
                            }}
                          </span>
                        </td>

                        <!-- Group Button -->
                        <td
                          v-if="
                            index === 0 &&
                            group.some((item) => item.indexing !== 0)
                          "
                          :rowspan="group.length"
                          class="py-3 px-2 text-center align-middle"
                        >
                          <button
                            class="px-4 py-2.5 text-[15px] font-semibold rounded-[10px] bg-[#00FF2180] hover:bg-[#00FF2180] text-white shadow-lg shadow-[#00FF21]/20 transition-all"
                            @click="checkStatus(group[0])"
                          >
                            Check Status
                          </button>

                          <div
                            v-if="group[0].rapid_url_date"
                            class="mt-1 text-[14px] text-gray-400 font-medium"
                          >
                            Submitted date:
                            <span class="text-gray-300">{{
                              formatDate(group[0].rapid_url_date)
                            }}</span>
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </td>
            </tr>
          </template>

          <tr v-if="rows.length === 0">
            <td colspan="4" class="py-10 text-center text-gray-500 italic">
              No pages found.
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Modal -->
  <CheckStatusModal
    v-if="showModal"
    :visible="showModal"
    :results="selectedGroupResults"
    :submittedDate="selectedGroupDate"
    @close="showModal = false"
  />
  <DeployFix ref="deployFixModal" />
</template>

<script setup>
import { computed, ref } from "vue";
import CheckStatusModal from "./CheckStatusModal.vue";
import apiService from "../../../../services/apiService";
import { handleResponse } from "../../../../services/responseHandler";
import DeployFix from "../../../loader/DeployFix.vue";
import { useNotificationStore } from "../../../../store/notification";
import { useSeoStore } from "../../../../store/seoIssues";
import { useNetworkStore } from "../../../../store/network";

// ✅ User/project info
let user = {};
try {
  user = JSON.parse(localStorage.getItem("user") || "{}");
} catch {
  console.warn("⚠️ Failed to parse user from localStorage.");
}
const projectUrl = user?.project_url ?? "";
const projectName =
  projectUrl?.replace(/^https?:\/\//, "")?.split(".")[0] || "default";

// ✅ Props
const props = defineProps({
  data: { type: Object, default: () => ({ tablesData: [] }) },
});

const deployFixModal = ref(null);

// ✅ State
const showModal = ref(false);
const selectedGroupResults = ref([]);
const selectedGroupDate = ref("");
const selected = ref(new Set());
const isDeploying = ref(false);

// ✅ Computed Rows
const rows = computed(() =>
  Array.isArray(props.data?.tablesData) ? props.data.tablesData : []
);

// ✅ Group rows by project id
const groupedRows = computed(() => {
  const groups = {};
  for (const row of rows.value) {
    const key = row.rapid_url_project_id || `no-id-${row.id}`;
    if (!groups[key]) groups[key] = [];
    groups[key].push(row);
  }
  return groups;
});

// ✅ Check if selected (Fix for .has error)
function isSelected(id) {
  return selected.value instanceof Set && selected.value.has(id);
}

// ✅ Toggle single checkbox
function toggleSelect(id) {
  const set = selected.value;
  if (!(set instanceof Set)) {
    selected.value = new Set();
  }
  set.has(id) ? set.delete(id) : set.add(id);
}

// ✅ Select All
const allSelected = computed(() => {
  const allIds = rows.value.map((r) => r.id);
  return allIds.length > 0 && allIds.every((id) => selected.value.has(id));
});

function toggleSelectAll(event) {
  if (event.target.checked) {
    const selectable = rows.value
      .filter((r) => !r.rapid_url_project_id)
      .map((r) => r.id);
    selected.value = new Set(selectable);
  } else {
    selected.value.clear();
  }
}

// ✅ Deploy Fixes
async function emitDeployFixes() {
  if (selected.value.size === 0) {
    alert("Please select at least one row before deploying fixes.");
    return;
  }

  const ids = Array.from(selected.value);
  const payload = { ids, project_name: projectName };

  try {
    isDeploying.value = true;
    deployFixModal.value?.show("deploy", "Deploying your selected pages...");

    // 🔹 Simulate animation delay
    await new Promise((r) => setTimeout(r, 1500));

    // 🔹 API call
    const response = await handleResponse(apiService.addPageIndex(payload), {
      successMsg: `✅ Fix deployed for ${ids.length} page(s) under "${projectName}"`,
      errorMsg: `❌ Error while deploying fixes for "${projectName}"`,
    });

    const isSuccess =
      response?.success === true ||
      response?.data?.success === true ||
      response?.data?.message?.toLowerCase()?.includes("success");

    if (isSuccess) {
      // ✅ Update only after success
      const seoStore = useSeoStore();
      seoStore.bulkUpdateIssueRows(
        "dynamicIndexing",
        ids.map((id) => ({
          id,
          patch: {
            indexing: 1,
            deployed: true,
            status: 1,
            rapid_url_project_id: "in-progress", // mark as in progress so button hides
          },
        }))
      );

      // Refresh UI
      props.data.tablesData = seoStore.getIssues("dynamicIndexing");
      selected.value.clear();

      setTimeout(() => {
        deployFixModal.value?.closeModal();
        const network = useNetworkStore();
        network.setSuccess(
          response.data?.message || "Dynamic Indexing deployed successfully!",
          {
            headline: "Fix deployed successfully!",
            autoHideMs: 2500,
          }
        );
      }, 1000);
    } else {
      deployFixModal.value?.closeModal();
      const notificationStore = useNotificationStore();
      notificationStore.error("Failed to deploy fixes.");
    }
  } catch (error) {
    console.error("❌ Deploy Fixes failed:", error);
    const notificationStore = useNotificationStore();
    notificationStore.error("Failed to deploy fixes.");
    deployFixModal.value?.closeModal();
  } finally {
    isDeploying.value = false;
  }
}

// ✅ Modal - Check Status
async function checkStatus(row) {
  try {
    const payload = { projectId: row.rapid_url_project_id };

    const response = await handleResponse(apiService.checkIndexStatus(payload), {
      successMsg: "✅ Indexing status fetched successfully!",
      errorMsg: "❌ Failed to fetch indexing status.",
    });

    console.log("API raw response:", response);

    const csvString = response?.data?.data;
    if (!csvString) {
      const notificationStore = useNotificationStore();
      notificationStore.warning("No data returned from indexing API.");
      return;
    }

    // ✅ Parse CSV string into array of { url, status }
    const lines = csvString.trim().split("\n");
    const parsedResults = lines
      .slice(1) // Skip the header line "URL,Status"
      .map((line) => {
        // Remove quotes and split safely by comma
        const [url, status] = line
          .split(",")
          .map((s) => s.replace(/(^"|"$)/g, "").trim());
        return { url, status };
      })
      .filter((item) => item.url); // Filter out empty rows

    // ✅ Show results in modal
    selectedGroupResults.value = parsedResults;
    selectedGroupDate.value = row.rapid_url_date || new Date().toISOString();
    showModal.value = true;
  } catch (error) {
    console.error("❌ checkStatus failed:", error);
    const notificationStore = useNotificationStore();
    notificationStore.error("Failed to check indexing status.");
  }
}




// ✅ Format Date
function formatDate(dateStr) {
  if (!dateStr) return "--";
  return new Date(dateStr).toLocaleDateString("en-US", {
    month: "short",
    day: "numeric",
    year: "numeric",
  });
}
</script>

<style scoped>
table {
  border-collapse: separate;
  border-spacing: 0 2px;
}

thead {
  position: sticky;
  top: 0;
  z-index: 10;
}

thead th {
  font-size: 17px;
  font-weight: 400;
  color: #b0b0b0;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

td,
th {
  padding: 0.9rem 0.75rem;
  vertical-align: middle;
}

/* ✅ Only grouped items (indexing !== 0) get border & background */
.grouped-border {
  border: 1.5px solid #2f314d;
  border-radius: 10px;
  margin-bottom: 14px;
  background: #16162d;
  overflow: hidden;
  box-shadow: 0 0 8px rgba(0, 0, 0, 0.25);
  transition: border-color 0.2s ease-in-out;
}

.grouped-border:hover {
  border-color: #3d3f6b;
}

/* ✅ Remove hover background from rows */
tbody tr {
  transition: none !important;
}

tbody tr:hover {
  background-color: transparent !important;
}

/* ✅ Row separators inside groups */
tbody tr:not(:last-child) {
  border-bottom: 1px solid #252545;
}

/* ✅ Checkbox styling */
.custom-checkbox {
  appearance: none;
  -webkit-appearance: none;
  position: relative;
  width: 22px;
  height: 22px;
  border-radius: 6px;
  border: 2px solid #9ea3ae;
  background-color: transparent;
  cursor: pointer;
  transition: all 0.25s ease;
  outline: none;
  display: inline-block;
  vertical-align: middle;
}

.custom-checkbox:checked {
  background-color: #2b82f7;
  border-color: #2b82f7;
  box-shadow: 0 0 6px rgba(43, 130, 247, 0.4);
}

.custom-checkbox:checked::after {
  content: "";
  position: absolute;
  top: 3px;
  left: 7px;
  width: 5px;
  height: 10px;
  border: solid #fff;
  border-width: 0 2px 2px 0;
  transform: rotate(45deg);
}

/* Disabled look */
.custom-checkbox:disabled {
  opacity: 0.4;
  cursor: not-allowed;
  box-shadow: none;
}
</style>


