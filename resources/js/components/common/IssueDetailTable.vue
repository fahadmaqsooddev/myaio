<template>
  <div>
    <!-- Header -->
    <div
      class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-4 gap-2 sm:gap-4"
    >
      <h2 class="text-xl font-bold text-gray-900 flex-shrink-0">
        {{ issueName }}
        <span class="ml-2 text-gray-500 font-normal text-sm">
          {{ issuesFoundText }}
        </span>
      </h2>
      <div class="flex items-center gap-2 sm:gap-4 flex-wrap justify-end">
        <label class="flex items-center text-sm text-gray-600 cursor-pointer">
          <input
            type="checkbox"
            v-model="hideCompliantPages"
            class="form-checkbox h-4 w-4 text-blue-600 rounded"
          />
          <span class="ml-2 whitespace-nowrap">Hide Compliant Pages</span>
        </label>
        <button class="icon-btn">👍</button>
        <button class="icon-btn">👎</button>
        <button class="icon-btn">?</button>
      </div>
    </div>

    <!-- Tables -->
    <div
      v-for="(table, tableIndex) in tablesData"
      :key="tableIndex"
      class="mb-8"
    >
      <!-- Table label -->
      <h3 v-if="table.label" class="text-md font-semibold text-gray-800 mb-2">
        {{ table.label }}
      </h3>

      <!-- Top controls -->
      <div
        class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-4"
      >
        <!-- Search -->
        <div
          class="flex items-center border border-gray-300 rounded-md px-2 py-1 w-full sm:w-auto flex-shrink-0 gap-2"
        >
          <span class="font-medium text-sm whitespace-nowrap">
            {{ table.pageTitleLabel || "Page Title" }}
          </span>
          <svg
            class="h-4 w-4 text-gray-400"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
            />
          </svg>
          <input
            v-model="searchQueries[tableIndex]"
            type="text"
            placeholder="Search..."
            class="text-sm border-none outline-none w-full sm:w-[200px] bg-transparent"
          />
        </div>

        <!-- Buttons -->
        <div
          class="flex items-center gap-2 sm:gap-4 flex-wrap justify-end w-full sm:w-auto"
        >
          <div
            class="flex items-center gap-2 text-sm text-gray-600 flex-shrink-0"
          >
            AI Generation:
            <span class="font-semibold text-black">0 of 500</span>
            <span class="ml-4">All</span>
            <span class="font-semibold text-black">Deployed (0)</span>
            <span class="ml-4">Not Deployed (0)</span>
          </div>

          <!-- AI Suggestion -->
          <button
            class="btn-green flex items-center gap-2"
            @click="$emit('ai-suggestion', { tableIndex, issueName })"
          >
            <svg
              xmlns="http://www.w3.org/2000/svg"
              class="h-4 w-4"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M13 10V3L4 14h7v7l9-11h-7z"
              />
            </svg>
            AI Suggestion
          </button>

          <!-- Deploy Changes -->
          <button
            v-if="deploySelections[tableIndex]?.length"
            class="btn-purple"
            @click="deployChanges(tableIndex)"
          >
            Deploy Changes ({{ deploySelections[tableIndex].length }})
          </button>
        </div>
      </div>
      <!-- Fixed / Not Fixed Tabs -->
      <div class="flex gap-2 text-sm font-medium mb-4">
        <button
          :class="[
            'px-4 py-1.5 rounded-md border transition-all duration-150',
            selectedStatusTab === 'all'
              ? 'bg-gray-800 text-white border-gray-800'
              : 'bg-white text-gray-600 border-gray-300 hover:bg-gray-100 hover:text-black',
          ]"
          @click="selectedStatusTab = 'all'"
        >
          All
        </button>

        <button
          :class="[
            'px-4 py-1.5 rounded-md border transition-all duration-150',
            selectedStatusTab === 'fixed'
              ? 'bg-green-600 text-white border-green-600'
              : 'bg-white text-gray-600 border-gray-300 hover:bg-green-50 hover:text-green-700',
          ]"
          @click="selectedStatusTab = 'fixed'"
        >
          Fixed
        </button>

        <button
          :class="[
            'px-4 py-1.5 rounded-md border transition-all duration-150',
            selectedStatusTab === 'notFixed'
              ? 'bg-red-600 text-white border-red-600'
              : 'bg-white text-gray-600 border-gray-300 hover:bg-red-50 hover:text-red-700',
          ]"
          @click="selectedStatusTab = 'notFixed'"
        >
          Not Fixed
        </button>
      </div>

      <!-- ✅ Table -->
      <div
        class="overflow-auto rounded-lg border border-gray-200 bg-white custom-scrollbar"
      >
        <table class="w-full table-auto divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th
                v-for="column in table.columns"
                :key="column.key"
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider whitespace-nowrap min-w-[120px]"
              >
                {{ column.label }}
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-if="paginateTableData(table.data, tableIndex).length === 0">
              <td
                :colspan="table.columns.length"
                class="px-6 py-4 text-center text-sm text-gray-500"
              >
                No data
              </td>
            </tr>
            <tr
              v-else
              v-for="(row, rowIndex) in paginateTableData(
                table.data,
                tableIndex
              )"
              :key="rowIndex"
            >
              <td
                v-for="column in table.columns"
                :key="column.key"
                class="px-6 py-4 text-sm text-gray-900 align-top break-words max-w-xs"
              >
                <!-- Status -->
                <span
                  v-if="column.key === 'status'"
                  class="flex items-center gap-2"
                >
                  <input
                    type="checkbox"
                    :checked="
                      deploySelections[tableIndex]?.some((r) => r.id === row.id)
                    "
                    class="form-checkbox h-4 w-4 text-blue-600 rounded"
                    @change="onDeploySelect(row, tableIndex)"
                  />
                  <span v-if="row.status === 1" class="text-green-600">✅</span>
                  <span v-else class="text-red-600">❌</span>
                </span>

                <!-- Page URL -->
                <a
                  v-else-if="column.key === 'pageUrl'"
                  :href="row[column.key]"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="text-blue-600 font-semibold hover:text-blue-800 hover:underline break-words"
                >
                  {{ formatUrl(row[column.key]) }}
                </a>

                <!-- Title & Suggested Fix -->
                <div
                  v-else-if="
                    ['originalTitle', 'suggestedFix'].includes(column.key)
                  "
                  class="flex flex-col gap-1"
                >
                  <div class="flex items-center justify-between gap-2">
                    <!-- Editable -->
                    <template
                      v-if="
                        editingCell.rowId === row.id &&
                        editingCell.key === column.key
                      "
                    >
                      <input
                        v-model="row[column.key]"
                        type="text"
                        class="border px-2 py-1 text-sm w-full rounded"
                        placeholder="Edit..."
                      />
                      <div class="flex items-center gap-2">
                        <button
                          class="text-green-600"
                          @click="saveEdit(row, column.key)"
                        >
                          ✅
                        </button>
                        <button
                          class="text-red-600"
                          @click="cancelEdit(row, column.key)"
                        >
                          ❌
                        </button>
                      </div>
                    </template>

                    <!-- Readonly -->
                    <template v-else>
                      <span class="text-gray-800 font-semibold">
                        {{ row[column.key] }}
                      </span>
                      <button
                        class="text-blue-600 hover:text-blue-800 ml-2"
                        @click="startEdit(row, column.key)"
                      >
                        ✏️
                      </button>
                    </template>
                  </div>

                  <!-- Length -->
                  <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span>Length:</span>
                    <span
                      :class="{
                        'text-orange-500 font-semibold':
                          getLength(row[column.key]) <= 30,
                        'text-green-600 font-semibold':
                          getLength(row[column.key]) > 30 &&
                          getLength(row[column.key]) <= 60,
                        'text-red-500 font-semibold':
                          getLength(row[column.key]) > 60,
                      }"
                    >
                      {{ getLength(row[column.key]) }}
                    </span>
                    / 60
                  </div>
                  <div class="w-full bg-gray-200 h-2 rounded">
                    <div
                      class="h-2 rounded"
                      :class="{
                        'bg-orange-500': getLength(row[column.key]) <= 30,
                        'bg-green-500':
                          getLength(row[column.key]) > 30 &&
                          getLength(row[column.key]) <= 60,
                        'bg-red-500': getLength(row[column.key]) > 60,
                      }"
                      :style="{
                        width:
                          Math.min(
                            (getLength(row[column.key]) / 60) * 100,
                            100
                          ) + '%',
                      }"
                    ></div>
                  </div>
                </div>

                <!-- Other fields -->
                <pre
                  v-else-if="
                    [
                      'twitter_site',
                      'originalMeta',
                      'originalOgTitle',
                      'originalOgDescription',
                      'originalOgUrl',
                    ].includes(column.key)
                  "
                  class="whitespace-pre-wrap text-gray-900 text-sm break-words"
                  >{{ row[column.key] }}</pre
                >
                <span v-else class="break-words">{{ row[column.key] }}</span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from "vue";

const props = defineProps({
  issueName: String,
  tablesData: { type: Array, required: true, default: () => [] },
  hasEnableAll: Boolean,
  hasRollbackAll: Boolean,
  pageTitleLabel: { type: String, default: "Page Title" },
  issuesFoundText: { type: String, default: "No issues found" },
});

const emit = defineEmits(["ai-suggestion", "deploy-fixes"]);

const hideCompliantPages = ref(false);
const deploySelections = reactive({});
const searchQueries = reactive({});
const currentPage = reactive({});
const itemsPerPage = reactive({});
const selectedStatusTab = ref("all");

props.tablesData.forEach((_, index) => {
  searchQueries[index] = "";
  currentPage[index] = 1;
  itemsPerPage[index] = 10;
  deploySelections[index] = [];
});

// 🔑 Inline editing
const editingCell = reactive({ rowId: null, key: null });
const backupValue = ref(null);

function startEdit(row, key) {
  editingCell.rowId = row.id;
  editingCell.key = key;
  backupValue.value = row[key];
}
function saveEdit(row, key) {
  console.log("Saved:", row.id, key, row[key]);
  editingCell.rowId = null;
  editingCell.key = null;
}
function cancelEdit(row, key) {
  row[key] = backupValue.value;
  editingCell.rowId = null;
  editingCell.key = null;
}

const paginateTableData = (data, index) => {
  const f = getFilteredData(data, index);
  const start = (currentPage[index] - 1) * itemsPerPage[index];
  return f.slice(start, start + itemsPerPage[index]);
};
function formatUrl(url) {
  try {
    return new URL(url).pathname;
  } catch {
    return url;
  }
}
function getLength(t) {
  return t ? t.length : 0;
}

const getFilteredData = (data, tableIndex) => {
  const query = searchQueries[tableIndex]?.toLowerCase() || "";

  return data.filter((row) => {
    const matchesSearch =
      !query ||
      Object.values(row).some((v) => String(v).toLowerCase().includes(query));

    const matchesStatus =
      selectedStatusTab.value === "all" ||
      (selectedStatusTab.value === "fixed" && row.status === 1) ||
      (selectedStatusTab.value === "notFixed" && row.status !== 1);

    return matchesSearch && matchesStatus;
  });
};

function onDeploySelect(row, tableIndex) {
  const already = deploySelections[tableIndex].some((r) => r.id === row.id);
  deploySelections[tableIndex] = already ? [] : [row];
}
function deployChanges(tableIndex) {
  if (deploySelections[tableIndex]?.length) {
    emit("deploy-fixes", deploySelections[tableIndex]);
    deploySelections[tableIndex] = [];
  }
}
</script>

<style scoped>
/* Scrollbar */
.custom-scrollbar::-webkit-scrollbar {
  height: 8px;
}
.custom-scrollbar::-webkit-scrollbar-track {
  background: #f1f1f1;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
  background: #888;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
  background: #555;
}

/* Responsive cells */
td,
th {
  padding-left: 1.5rem;
  padding-right: 1.5rem;
  padding-top: 0.75rem;
  padding-bottom: 0.75rem;
  vertical-align: top;
}

th {
  min-width: 120px;
  white-space: nowrap;
  text-overflow: ellipsis;
  overflow: hidden;
}

/* ✅ Allow wrapping for data cells */
td {
  min-width: 150px;
  max-width: 400px;
  white-space: normal !important;
  overflow-wrap: break-word;
  word-break: break-word;
  vertical-align: top;
}

/* Buttons */
.btn-green {
  background-color: #16a34a;
  color: white;
  padding: 0.5rem 1rem;
  font-weight: 600;
  font-size: 0.875rem;
  border-radius: 0.375rem;
}
.btn-gray {
  background-color: #e5e7eb;
  color: #374151;
  padding: 0.5rem 1rem;
  font-weight: 600;
  font-size: 0.875rem;
  border-radius: 0.375rem;
}
.btn-purple {
  background-color: #7c3aed;
  color: white;
  padding: 0.5rem 0.75rem;
  font-weight: 600;
  font-size: 0.75rem;
  border-radius: 0.375rem;
}
.btn-blue {
  background-color: #2563eb;
  color: white;
  padding: 0.5rem 1rem;
  font-weight: 600;
  font-size: 0.75rem;
  border-radius: 0.375rem;
}
.btn-page {
  padding: 0.25rem 0.75rem;
  border: 1px solid #d1d5db;
  border-radius: 0.375rem;
  background: white;
}
.icon-btn {
  color: #9ca3af;
  background: white;
  border: 1px solid #e5e7eb;
  padding: 0.375rem;
  border-radius: 0.375rem;
  transition: color 0.2s;
}
.icon-btn:hover {
  color: #4b5563;
}
.btn-green {
  background-color: #16a34a;
  color: white;
  padding: 0.5rem 1rem;
  font-weight: 600;
  font-size: 0.875rem;
  border-radius: 0.375rem;
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  transition: background 0.2s;
}
.btn-green:hover {
  background-color: #15803d;
}
</style>
