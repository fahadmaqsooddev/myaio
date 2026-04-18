<template>
  <div class="flex flex-col gap-4">
    <!-- Title + Deploy -->
    <div class="flex items-center justify-between">
      <div class="text-base font-semibold text-white break-words max-w-md">
        {{ formattedIssueName }}
      </div>

      <div class="flex items-center gap-2">
        <button
          class="px-3 py-1.5 rounded-lg text-sm bg-indigo-600 text-white hover:bg-indigo-500 disabled:opacity-50"
          :disabled="selectedIds.length === 0"
          @click="emitDeployFixes"
        >
          Deploy Fixes ({{ selectedIds.length }})
        </button>
      </div>
    </div>

    <!-- Filters -->
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-2">
        <input
          v-model="query"
          class="bg-surface-inner text-white/80 placeholder:text-white/40 rounded-lg px-3 py-1.5 border border-gray-800 focus:outline-none"
          placeholder="Search URLs…"
        />
        <button
          class="px-3 py-1.5 rounded-lg text-sm border"
          :class="filter === 'all' ? activeBtnClass : inactiveBtnClass"
          @click="filter = 'all'"
        >
          All
        </button>
        <button
          class="px-3 py-1.5 rounded-lg text-sm border"
          :class="filter === 'not' ? activeBtnClass : inactiveBtnClass"
          @click="filter = 'not'"
        >
          Not Deployed ({{ notDeployedCount }})
        </button>
        <button
          class="px-3 py-1.5 rounded-lg text-sm border"
          :class="filter === 'yes' ? activeBtnClass : inactiveBtnClass"
          @click="filter = 'yes'"
        >
          Deployed ({{ deployedCount }})
        </button>
      </div>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
      <table class="min-w-full w-full text-sm text-white/80">
        <thead>
          <tr class="text-left border-b border-gray-800 text-white/70">
            <th class="py-3 px-2 w-10">✔</th>
            <th class="py-3 px-2">Status</th>
            <th class="py-3 px-2">Page URL</th>
            <th class="py-3 px-2 max-w-xs">OG Title</th>
            <th class="py-3 px-2">Suggested Fix</th>
          </tr>
        </thead>
        <tbody>
          <tr
            v-for="row in paginatedRows"
            :key="row.id"
            class="border-b border-gray-900 hover:bg-surface-hover"
          >
            <td class="py-3 px-2">
              <input type="checkbox" :checked="selected.has(row.id)" @change="toggleRow(row.id)" />
            </td>
            <td class="py-3 px-2">
              <span :class="statusBadgeClass(row)">{{ statusText(row) }}</span>
            </td>
            <td class="py-3 px-2">
              <a
                :href="row.url"
                class="text-indigo-400 hover:underline break-all"
                target="_blank"
              >
                {{ row.url }}
              </a>
            </td>
            <td class="py-3 px-2 text-white max-w-xs whitespace-normal break-words">
              {{ row.og_title || "—" }}
            </td>
            <td class="py-3 px-2 text-white">
              {{ row.suggestedFix || "—" }}
            </td>
          </tr>

          <tr v-if="paginatedRows.length === 0">
            <td colspan="5" class="py-10 text-center text-white/60">
              No pages match this filter.
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div class="flex items-center justify-end gap-4 mt-4">
      <button
        class="text-sm px-3 py-1.5 border rounded-lg text-white bg-surface-inner border-gray-800 hover:bg-surface-hover"
        :disabled="currentPage === 1"
        @click="currentPage--"
      >
        Previous
      </button>

      <span class="text-sm text-white/60">Page {{ currentPage }} of {{ totalPages }}</span>

      <button
        class="text-sm px-3 py-1.5 border rounded-lg text-white bg-surface-inner border-gray-800 hover:bg-surface-hover"
        :disabled="currentPage === totalPages"
        @click="currentPage++"
      >
        Next
      </button>
    </div>
  </div>
</template>

<script setup>
import { computed, reactive, ref, watch } from 'vue';

const props = defineProps({
  tablesData: { type: Array, default: () => [] },
  issueName: { type: String, default: 'Open Graph Issue' },
});
const emit = defineEmits(['deploy-fixes']);

const formattedIssueName = computed(() => {
  return (props.issueName || 'Open Graph Issue')
    .replace(/_/g, ' ')
    .replace(/\b\w/g, (char) => char.toUpperCase());
});

const rows = computed(() => props.tablesData ?? []);
const selected = reactive(new Set());
const filter = ref('all');
const query = ref('');

const currentPage = ref(1);
const rowsPerPage = 10;

const selectedIds = computed(() => Array.from(selected));
function toggleRow(id) {
  if (selected.has(id)) selected.delete(id);
  else selected.add(id);
}

function emitDeployFixes() {
  emit('deploy-fixes', rows.value.filter((r) => selected.has(r.id)));
}

function isTruthyFlag(flag) {
  if (flag === true || flag === 'true') return true;
  const num = Number(flag);
  return Number.isNaN(num) ? false : num === 1;
}
function isDeployed(row) {
  return (
    [row.deploy_status, row.status, row.deployed].some(isTruthyFlag) || false
  );
}
function statusText(row) {
  return isDeployed(row) ? 'Deployed' : 'Not Deployed';
}
function statusBadgeClass(row) {
  return isDeployed(row)
    ? 'inline-flex px-2 py-0.5 rounded bg-blue-900/70 text-blue-300'
    : 'inline-flex px-2 py-0.5 rounded bg-amber-900/60 text-amber-300';
}

const deployedCount = computed(() =>
  rows.value.filter((r) => isDeployed(r)).length
);
const notDeployedCount = computed(() =>
  rows.value.filter((r) => !isDeployed(r)).length
);

const filteredRows = computed(() => {
  let r = [...rows.value];

  if (filter.value === 'yes') {
    r = r.filter((row) => isDeployed(row));
  } else if (filter.value === 'not') {
    r = r.filter((row) => !isDeployed(row));
  }

  const q = query.value.trim().toLowerCase();
  if (q) {
    r = r.filter((row) => (row.url || '').toLowerCase().includes(q));
  }

  return r;
});

const paginatedRows = computed(() => {
  const start = (currentPage.value - 1) * rowsPerPage;
  return filteredRows.value.slice(start, start + rowsPerPage);
});

const totalPages = computed(() =>
  Math.ceil(filteredRows.value.length / rowsPerPage) || 1
);

watch([filter, query], () => {
  currentPage.value = 1; // reset to first page when filter/search changes
});

const activeBtnClass = 'bg-surface-hover text-white border-gray-700';
const inactiveBtnClass = 'bg-surface-inner text-white/80 border-gray-800 hover:text-white';
</script>
