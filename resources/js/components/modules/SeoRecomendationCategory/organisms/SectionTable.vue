<template>
  <div class="flex flex-col gap-6">
    <!-- ───────────────────── Title + Global Actions ───────────────────── -->
    <div class="flex items-center justify-end">
      <div class="flex items-center gap-2">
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

    <!-- ───────────────────── Sections (one per key) ───────────────────── -->
    <section
      v-for="(section, idx) in normalizedSections"
      :key="section.key || idx"
      class="bg-surface-inner/40 overflow-hidden"
    >
      <!-- Section header: label + controls -->
      <div
        class="flex items-center justify-between px-3 py-2 border-b border-gray-800"
      >
        <div class="text-white font-medium">
          {{ issueName }} — {{ formatSectionLabel(section.key) }}
          <span class="text-white/60 text-sm">
            • {{ filteredRows(section).length }} rows
          </span>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
          <input
            v-model="ui[section.key].query"
            class="bg-surface-inner text-white/80 placeholder:text-white/40 rounded-lg px-3 py-1.5 border border-gray-800 focus:outline-none"
            placeholder="Search (optional)…"
          />

          <button
            class="px-3 py-1.5 rounded-lg text-sm border"
            :class="btnClass(ui[section.key].filter === 'all')"
            @click="ui[section.key].filter = 'all'"
          >
            All
          </button>
          <button
            class="px-3 py-1.5 rounded-lg text-sm border"
            :class="btnClass(ui[section.key].filter === 'not')"
            @click="ui[section.key].filter = 'not'"
          >
            Not Deployed ({{ deployedCounts(section).notDeployed }})
          </button>
          <button
            class="px-3 py-1.5 rounded-lg text-sm border"
            :class="btnClass(ui[section.key].filter === 'yes')"
            @click="ui[section.key].filter = 'yes'"
          >
            Deployed ({{ deployedCounts(section).deployed }})
          </button>

          <label class="text-xs text-white/70 ml-2">Rows per page</label>
          <select
            class="bg-surface-inner text-white/90 rounded border border-gray-800 px-2 py-1"
            v-model.number="ui[section.key].pageSize"
          >
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
          </select>
        </div>
      </div>

      <!-- Table -->
      <div class="w-full overflow-x-auto">
        <table class="min-w-[1100px] w-full table-fixed text-sm text-white/80">
          <thead>
            <tr class="border-b border-gray-800 text-left text-gray-300">
              <th class="py-3 px-2 w-8">✔</th>
              <th class="py-3 px-2 w-20">Deploy</th>
              <th class="py-3 px-2 w-[20%]">Page URL</th>
              <th v-if="showImageUrlColumn(section)" class="py-3 px-2 w-[16%]">
                Image URL
              </th>
              <th class="py-3 px-2">
                Original {{ labelForKey(section.key) }}
              </th>
               <th class="py-3 px-2">
                Current {{ labelForKey(section.key) }}
              </th>
              <th class="py-3 px-2 w-[28%]">Suggested Fix</th>
            </tr>
          </thead>

          <tbody>
            <tr
              v-for="row in paged(section)"
              :key="row.id"
              class="border-b border-gray-900 hover:bg-surface-hover align-top"
            >
              <!-- Checkbox -->
              <td class="py-3 px-2">
                <input
                  type="checkbox"
                  :checked="selected.has(row.id)"
                  @change="toggleRow(row.id)"
                />
              </td>

              <!-- Deploy status -->
              <td class="py-3 px-2">
                <span :class="statusBadgeClass(row)">
                  {{ statusText(row) }}
                </span>
              </td>

              <!-- URL -->
              <td class="py-3 px-2 break-words">
                <a
                  :href="row.pageUrl || row.url"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="text-indigo-400 hover:underline"
                >
                  {{ row.pageUrl || row.url }}
                </a>
              </td>
              <!-- Optional image -->
              <td v-if="showImageUrlColumn(section)" class="py-3 px-2">
                <a
                  v-if="row.imageUrl"
                  :href="row.imageUrl"
                  target="_blank"
                  rel="noopener noreferrer"
                >
                  <img
                    :src="row.imageUrl"
                    alt="Image Preview"
                    class="max-w-[120px] max-h-[80px] object-contain rounded hover:opacity-90 transition-opacity"
                  />
                </a>
                <span v-else class="text-gray-500 italic">N/A</span>
              </td>

              <!-- Original text -->
              <td class="py-3 px-2 whitespace-normal break-words text-gray-200">
                <div class="mb-2">
                  {{ mainText(row, section.key) || "—" }}
                </div>

                <template v-if="showLengthInfo">
                  <div class="h-2 rounded-full bg-gray-800/80">
                    <div
                      class="h-2 rounded-full transition-all"
                      :style="{
                        width:
                          percentForKey(
                            len(mainText(row, section.key)),
                            section.key
                          ) + '%',
                        background: barBg(
                          len(mainText(row, section.key)),
                          section.key
                        ),
                      }"
                    />
                  </div>
                  <div class="mt-1 text-[11px] text-gray-400">
                    Length: {{ len(mainText(row, section.key)) }} /
                    {{ maxLengthForKey(section.key) }}
                  </div>
                </template>
              </td>

               <!-- Current text -->
              <td class="py-3 px-2 whitespace-normal break-words text-gray-200">
                <div class="mb-2">
                    {{ row.deployedText ?? row.headingText ?? "-" }}

                </div>

                <template v-if="showLengthInfo">
                  <div class="h-2 rounded-full bg-gray-800/80">
                    <div
                      class="h-2 rounded-full transition-all"
                      :style="{
                        width:
                          percentForKey(
                            len(mainText(row, section.key)),
                            section.key
                          ) + '%',
                        background: barBg(
                          len(mainText(row, section.key)),
                          section.key
                        ),
                      }"
                    />
                  </div>
                  <div class="mt-1 text-[11px] text-gray-400">
                    Length: {{ len(mainText(row, section.key)) }} /
                    {{ maxLengthForKey(section.key) }}
                  </div>
                </template>
              </td>

              <!-- Suggested Fix -->
              <td class="py-3 px-2 whitespace-normal break-words text-gray-200">
                <div v-if="editingId === row.id" class="flex flex-col gap-2">
                  <textarea
                    v-model="editValue"
                    class="w-full bg-surface-inner text-white rounded-lg px-2 py-1 border border-gray-700 focus:outline-none"
                    rows="2"
                  ></textarea>
                  <div v-if="showLengthInfo" class="mt-2">
                    <div class="h-2 rounded-full bg-gray-800/80">
                      <div
                        class="h-2 rounded-full transition-all"
                        :style="{
                          width:
                            percentForKey(len(editValue), section.key) + '%',
                          background: barBg(len(editValue), section.key),
                        }"
                      />
                    </div>
                    <div class="mt-1 text-[11px] text-gray-400">
                      Length: {{ len(editValue) }} /
                      {{ maxLengthForKey(section.key) }}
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
                    <span v-if="row.suggestedFix" class="text-gray-200">
                      {{ row.suggestedFix }}
                    </span>
                    <span
                      v-else-if="hasDeployedChange(row)"
                      class="text-gray-400"
                    ></span>
                    <span
                      v-else
                      class="flex items-center gap-2 animate-pulse text-fuchsia-200 italic tracking-wide"
                    >
                      <div
                        class="h-2.5 w-2.5 rounded-full bg-gradient-to-r from-sky-400 via-fuchsia-500 to-pink-500 shadow-lg"
                      ></div>
                      Awaiting AI Fix...
                    </span>

                    <div class="flex items-center gap-1">
                      <button
                        class="p-1 text-xs rounded bg-blue-700 text-white hover:bg-blue-600"
                        @click="handleReload(row)"
                        title="Reload suggested fix"
                      >
                        🔄
                      </button>

                      <button
                        class="p-1 text-xs rounded bg-gray-700 text-white hover:bg-gray-600"
                        @click="startEdit(row, section)"
                        title="Edit suggested fix"
                      >
                        ✏️
                      </button>
                    </div>
                  </div>

                  <div v-if="showLengthInfo" class="mt-2">
                    <div class="h-2 rounded-full bg-gray-800/80">
                      <div
                        class="h-2 rounded-full transition-all"
                        :style="{
                          width:
                            percentForKey(len(row.suggestedFix), section.key) +
                            '%',
                          background: barBg(
                            len(row.suggestedFix),
                            section.key
                          ),
                        }"
                      />
                    </div>
                    <div class="mt-1 text-[11px] text-gray-400">
                      Length: {{ len(row.suggestedFix) }} /
                      {{ maxLengthForKey(section.key) }}
                    </div>
                  </div>
                </div>
              </td>
            </tr>

            <tr v-if="paged(section).length === 0">
              <td
                :colspan="showImageUrlColumn(section) ? 7 : 6"
                class="py-10 text-center text-white/60"
              >
                No rows match this filter.
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div
        class="flex items-center justify-between gap-3 p-3 border-t border-gray-800"
      >
        <div class="text-xs text-white/60">
          Showing <strong>{{ sectionStart(section) + 1 }}</strong>–<strong>{{
            sectionEnd(section)
          }}</strong> of
          <strong>{{ filteredRows(section).length }}</strong>
        </div>

        <div class="flex items-center gap-2">
          <button
            class="px-3 py-1.5 rounded-lg text-sm bg-surface-inner text-white hover:bg-surface-hover disabled:opacity-50"
            :disabled="ui[section.key].page === 1"
            @click="ui[section.key].page--"
          >
            Prev
          </button>
          <div class="text-white/80 text-sm">
            Page {{ ui[section.key].page }} / {{ totalPages(section) }}
          </div>
          <button
            class="px-3 py-1.5 rounded-lg text-sm bg-surface-inner text-white hover:bg-surface-hover disabled:opacity-50"
            :disabled="
              ui[section.key].page === totalPages(section) ||
              totalPages(section) === 0
            "
            @click="ui[section.key].page++"
          >
            Next
          </button>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { computed, reactive, ref, watch } from "vue";

const props = defineProps({
  issueName: { type: String, required: true },
  sectionsData: { type: Array, default: () => [] },
  hasRollbackAll: { type: Boolean, default: false },
  fieldConfig: {
    type: Object,
    default: () => ({
      default: { textField: "headingText", label: "Heading", maxLength: 60 },
      og_title: { textField: "og_title", label: "OG Title", maxLength: 60 },
      og_description: { textField: "og_description", label: "OG Description", maxLength: 160 },
      og_url: { textField: "og_url", label: "OG URL", maxLength: 60 },
      twitter_card: { textField: "twitter_card", label: "Twitter Card", maxLength: 60 },
      twitter_title: { textField: "twitter_title", label: "Twitter Title", maxLength: 60 },
      twitter_description: { textField: "twitter_description", label: "Twitter Description", maxLength: 160 },
      twitter_site: { textField: "twitter_site", label: "Twitter Site", maxLength: 60 },
    }),
  },
});

const emit = defineEmits(["deploy-fixes", "ai-suggestion", "save-suggested", "reload-fix"]);

/* --- helpers and rendering logic (same as before) --- */
const selected = reactive(new Set());
const selectedIds = computed(() => Array.from(selected));
function toggleRow(id) {
  if (selected.has(id)) {
    selected.clear();
  } else {
    selected.clear();
    selected.add(id);
  }
}
function clearAll() { selected.clear(); }
function emitDeployFixes() {
  const allRows = normalizedSections.value.flatMap((s) => s.rows);
  emit("deploy-fixes", allRows.filter((r) => selected.has(r.id)));
}
function handleReload(row) { emit("reload-fix", row); }

const normalizedSections = computed(() =>
  (props.sectionsData || []).map((s) => ({ key: s.key, rows: s.rows || [] }))
);

const ui = reactive({});
function ensureSectionState(key) {
  if (!ui[key]) ui[key] = { query: "", filter: "all", page: 1, pageSize: 10 };
}
watch(normalizedSections, () => normalizedSections.value.forEach((s) => ensureSectionState(s.key)), { immediate: true });

function isTruthyFlag(flag) {
  if (flag === true || flag === "true") return true;
  const num = Number(flag);
  return Number.isNaN(num) ? false : num === 1;
}
function isDeployed(row) {
  const extraFlags = [
    row.deployed_og_title,
    row.deployed_og_description,
    row.deployed_og_url,
    row.deployed_twitter_card,
    row.deployed_twitter_title,
    row.deployed_twitter_description,
    row.deployed_twitter_site,
  ];
  return (
    [
      row.deployed,
      row.status,
      row.deploy_status,
      row.status_for_indexing,
      ...extraFlags,
    ].some(isTruthyFlag) || false
  );
}

function deployedCounts(section) {
  const list = filteredRows(section);
  const deployed = list.filter((r) => isDeployed(r)).length;
  return {
    deployed,
    notDeployed: Math.max(0, list.length - deployed),
  };
}
function statusText(row) { return isDeployed(row) ? "Deployed" : "Not Deployed"; }
function statusBadgeClass(row) {
  return isDeployed(row)
    ? "inline-flex px-2 py-0.5 rounded bg-green-900/70 text-green-300"
    : "inline-flex px-2 py-0.5 rounded bg-red-900/60 text-red-300";
}

/* --- Dynamic Label/Text Field Config --- */
function textFieldForKey(key) { return props.fieldConfig[key]?.textField || props.fieldConfig.default.textField; }
function labelForKey(key) { return props.fieldConfig[key]?.label || props.fieldConfig.default.label; }
function maxLengthForKey(key) { return props.fieldConfig[key]?.maxLength || props.fieldConfig.default.maxLength; }

/* --- Helper for readable section headers --- */
function formatSectionLabel(key) {
  return labelForKey(key).replace(/_/g, " ");
}

/* --- Text helpers --- */
function mainText(row, key) {
  const base = row?.[textFieldForKey(key)] ?? "";
  if (
    key === "og_title" ||
    key === "og_description" ||
    key === "og_url" ||
    key === "twitter_card" ||
    key === "twitter_title" ||
    key === "twitter_description" ||
    key === "twitter_site"
  ) {
    const originalKey = `original_${key}`;
    return row?.[originalKey] ?? base;
  }
  return base;
}
function hasDeployedChange(row) {
  return typeof (row.deployedText || row.fix_text || row.fixText) === "string"
    ? (row.deployedText || row.fix_text || row.fixText).trim().length > 0
    : false;
}
function len(v) { return typeof v === "string" ? v.trim().length : 0; }
function percentForKey(value, key) {
  const s = Math.max(1, maxLengthForKey(key));
  return Math.min(100, Math.round((value / s) * 100));
}
function barBg(value, key) {
  const max = maxLengthForKey(key);
  const PERFECT_MIN = Math.round(max * 0.85);
  const GOOD_MIN = Math.round(max * 0.5);
  if (value >= max) return "#ef4444";
  if (value >= PERFECT_MIN) return "linear-gradient(90deg, #a855f7, #ec4899)";
  if (value >= GOOD_MIN) return "#8b5cf6";
  return "#ec4899";
}

const showLengthInfo = computed(() => true);

/* --- Filtering, Pagination, Inline Edit --- */
function filteredRows(section) {
  const q = (ui[section.key].query || "").trim().toLowerCase();
  let r = section.rows;
  if (ui[section.key].filter === "yes") r = r.filter(isDeployed);
  else if (ui[section.key].filter === "not") r = r.filter((x) => !isDeployed(x));
  if (q)
    r = r.filter(
      (x) =>
        ((x.pageUrl || x.url || "") + "").toLowerCase().includes(q) ||
        ((mainText(x, section.key) || "") + "").toLowerCase().includes(q) ||
        ((x.suggestedFix || "") + "").toLowerCase().includes(q)
    );
  return r;
}
function totalPages(section) { const total = filteredRows(section).length; return total ? Math.ceil(total / ui[section.key].pageSize) : 0; }
function paged(section) {
  const key = section.key;
  const list = filteredRows(section);
  const pages = totalPages(section);
  if (ui[key].page > Math.max(1, pages)) ui[key].page = Math.max(1, pages || 1);
  const start = (ui[key].page - 1) * ui[key].pageSize;
  return list.slice(start, start + ui[key].pageSize);
}
function sectionStart(section) { if (!filteredRows(section).length) return 0; return (ui[section.key].page - 1) * ui[section.key].pageSize; }
function sectionEnd(section) {
  if (!filteredRows(section).length) return 0;
  return Math.min(sectionStart(section) + ui[section.key].pageSize, filteredRows(section).length);
}
watch(
  () => normalizedSections.value.map((s) => [ui[s.key].filter, ui[s.key].query, ui[s.key].pageSize]),
  () => normalizedSections.value.forEach((s) => (ui[s.key].page = 1)),
  { deep: true }
);

const editingId = ref(null);
const editValue = ref("");
const editingSectionKey = ref(null);
function startEdit(row, section) {
  editingId.value = row.id;
  editingSectionKey.value = section.key;
  editValue.value = row.suggestedFix || "";
}
function cancelEdit() { editingId.value = null; editValue.value = ""; }
function saveEdit(row) {
  row.suggestedFix = editValue.value;
  emit("save-suggested", { ...row });
  cancelEdit();
}

function showImageUrlColumn(section) {
  return section.rows.some((r) => !!r.imageUrl);
}
function btnClass(active) {
  return active
    ? "bg-surface-hover text-white border-gray-700"
    : "bg-surface-inner text-white/80 border-gray-800 hover:text-white";
}
</script>
