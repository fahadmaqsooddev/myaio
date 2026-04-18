<template>
    <div class="flex flex-col gap-6">
      <!-- Top: Title + Global Actions -->
      <div class="flex items-center justify-end">
        <!-- <div class="text-base font-semibold text-white">
          {{ issueName }}
        </div> -->
  
        <div class="flex items-center gap-2">
          <!-- Global deploy (single selection across ALL sections) -->
          <button
            class="px-3 py-1.5 rounded-lg text-sm bg-indigo-600 text-white hover:bg-indigo-500 disabled:opacity-50"
            :disabled="selectedIds.length === 0"
            @click="emitDeployFixes"
          >
            Deploy Fixes ({{ selectedIds.length }})
          </button>
  
          <!-- Global clear selection -->
          <button
            v-if="hasRollbackAll"
            class="px-3 py-1.5 rounded-lg text-sm bg-surface-inner text-white hover:bg-surface-hover"
            @click="clearAll"
          >
            Clear
          </button>
        </div>
      </div>
  
      <!-- Sections (one per heading level) -->
      <section
        v-for="(section, idx) in normalizedSections"
        :key="section.key || idx"
        class=" bg-surface-inner/40"
      >
        <!-- Section header: label + per-section controls -->
        <div class="flex items-center justify-between px-3 py-2 border-b border-gray-800">
          <div class="text-white font-medium">
            {{ issueName }} — {{ section.key }}
            <span class="text-white/60 text-sm">
              • {{ filteredRows(section).length }} rows
            </span>
          </div>
  
          <div class="flex items-center gap-2 flex-wrap">
            <!-- Per-section search -->
            <input
              v-model="ui[section.key].query"
              class="bg-surface-inner text-white/80 placeholder:text-white/40 rounded-lg px-3 py-1.5 border border-gray-800 focus:outline-none"
              placeholder="Search (optional)…"
            />
            <!-- Per-section filter buttons -->
            <button
              class="px-3 py-1.5 rounded-lg text-sm border"
              :class="btnClass(ui[section.key].filter === 'all')"
              @click="ui[section.key].filter = 'all'"
            >All</button>
            <button
              class="px-3 py-1.5 rounded-lg text-sm border"
              :class="btnClass(ui[section.key].filter === 'not')"
              @click="ui[section.key].filter = 'not'"
            >Not Deployed</button>
            <button
              class="px-3 py-1.5 rounded-lg text-sm border"
              :class="btnClass(ui[section.key].filter === 'yes')"
              @click="ui[section.key].filter = 'yes'"
            >Deployed</button>
  
            <!-- Per-section page size -->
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
                <th class="py-3 px-2 w-28">Deploy</th>
                <th class="py-3 px-2 w-[28%]">Page URL</th>
                <th class="py-3 px-2">Heading Text</th>
                <th class="py-3 px-2 w-[28%]">Suggested Fix</th>
              </tr>
            </thead>
  
            <tbody>
              <tr
                v-for="row in paged(section)"
                :key="row.id"
                class="border-b border-gray-900 hover:bg-surface-hover align-top"
              >
                <!-- Global single-select checkbox -->
                <td class="py-3 px-2">
                  <input
                    type="checkbox"
                    :checked="selected.has(row.id)"
                    @change="selectOnlyOne(row.id)"
                  />
                </td>
  
                <!-- Deploy badge -->
                <td class="py-3 px-2">
                  <span :class="statusBadgeClass(row)">{{ statusText(row) }}</span>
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
  
                <!-- Heading text w/ optional length meter -->
                <td class="py-3 px-2 whitespace-normal break-words text-gray-200">
                  <div class="mb-2">
                    {{ row.headingText || '—' }}
                  </div>
  
                  <template v-if="showLengthInfo">
                    <div class="h-2 rounded-full bg-gray-800/80">
                      <div
                        class="h-2 rounded-full transition-all"
                        :style="{
                          width: percent(len(row.headingText)) + '%',
                          background: barBg(len(row.headingText)),
                        }"
                      />
                    </div>
                    <div class="mt-1 text-[11px] text-gray-400">
                      Length: {{ len(row.headingText) }} / {{ maxLength }}
                    </div>
                  </template>
                </td>
  
                <!-- Suggested fix (inline edit like your default table) -->
                <td class="py-3 px-2 whitespace-normal break-words text-gray-200">
                  <div v-if="editingId === row.id" class="flex flex-col gap-2">
                    <textarea
                      v-model="editValue"
                      class="w-full bg-surface-inner text-white rounded-lg px-2 py-1 border border-gray-700 focus:outline-none"
                      rows="2"
                    ></textarea>
  
                    <template v-if="showLengthInfo">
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
                    </template>
  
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
  
                      <button
                        class="p-1 text-xs rounded bg-gray-700 text-white hover:bg-gray-600"
                        @click="() => startEdit(row)"
                        title="Edit suggested fix"
                      >
                        ✏️
                      </button>
                    </div>
  
                    <template v-if="showLengthInfo">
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
                    </template>
                  </div>
                </td>
              </tr>
  
              <tr v-if="paged(section).length === 0">
                <td colspan="6" class="py-10 text-center text-white/60">
                  No rows match this filter.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
  
        <!-- Section pagination (independent per section) -->
        <div class="flex items-center justify-between gap-3 p-3 border-t border-gray-800">
          <div class="text-xs text-white/60">
            Showing
            <strong>{{ sectionStart(section) + 1 }}</strong>–<strong>{{ sectionEnd(section) }}</strong>
            of <strong>{{ filteredRows(section).length }}</strong>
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
              :disabled="ui[section.key].page === totalPages(section) || totalPages(section) === 0"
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
  /**
   * HeadingSectionsTable.vue
   * - Multi-section (H1/H2/H3...) table with per-section search/filter/page-size/pagination
   * - Global single-select across all sections + top action bar
   * - Inline edit for Suggested Fix, plus length meters (like your default table)
   */
  
  import { computed, reactive, ref, watch } from 'vue';

  /* ---------- Props & Emits ---------- */
  const props = defineProps({
    issueName: { type: String, required: true },
    sectionsData: { type: Array, default: () => [] }, // [{ key:'H1', rows:[...] }, ...]
    hasRollbackAll: { type: Boolean, default: false },
  });
  const emit = defineEmits(['deploy-fixes', 'ai-suggestion', 'save-suggested']);
  
  /* ---------- Constants (length bars use these) ---------- */
  const STANDARD = 60;
  const GOOD_MIN = 30;
  const PERFECT_MIN = 50;
  
  const TITLE_TAG_LIMITS = {
    STANDARD,
    GOOD_MIN,
    PERFECT_MIN,
  };
  
  /* ---------- Global selection (one across all sections) ---------- */
  const selected = reactive(new Set());
  const selectedIds = computed(() => Array.from(selected));
  function selectOnlyOne(id) {
    selected.clear();
    selected.add(id);
  }
  function clearAll() {
    selected.clear();
  }
  function emitDeployFixes() {
    const all = normalizedSections.value.flatMap(s => s.rows);
    const picked = all.filter(r => selected.has(r.id));
    emit('deploy-fixes', picked);
  }
  
  /* ---------- Normalize sections ---------- */
  const normalizedSections = computed(() =>
    (props.sectionsData || []).map(s => ({
      key: s.key,
      rows: Array.isArray(s.rows) ? s.rows : [],
    }))
  );
  
  /* ---------- Per-section UI (query/filter/page/pageSize) ---------- */
  const ui = reactive({}); // { [key]: { query, filter, page, pageSize } }
  function ensureSectionState(key) {
    if (!ui[key]) ui[key] = { query: '', filter: 'all', page: 1, pageSize: 10 };
  }
  watch(
    normalizedSections,
    () => normalizedSections.value.forEach(s => ensureSectionState(s.key)),
    { immediate: true }
  );
  
  /* ---------- Inline edit (Suggested Fix) ---------- */
  const editingId = ref(null);
  const editValue = ref('');
  function startEdit(row) {
    editingId.value = row.id;
    editValue.value = row.suggestedFix || '';
  }
  function cancelEdit() {
    editingId.value = null;
    editValue.value = '';
  }
  function saveEdit(row) {
    row.suggestedFix = editValue.value;
    emit('save-suggested', { ...row }); // bubble up so parent persists
    editingId.value = null;
    editValue.value = '';
  }
  
  /* ---------- Status helpers ---------- */
  function isTruthyFlag(flag) {
    if (flag === true || flag === 'true') return true;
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
    return isDeployed(row) ? 'Deployed' : 'Not Deployed';
  }
  function statusBadgeClass(row) {
    return isDeployed(row)
      ? 'inline-flex px-2 py-0.5 rounded bg-blue-900/70 text-blue-300'
      : 'inline-flex px-2 py-0.5 rounded bg-amber-900/60 text-amber-300';
  }
  
  /* ---------- Length helpers (progress bars) ---------- */
  function len(v) {
    return typeof v === 'string' ? v.trim().length : 0;
  }
  const showLengthInfo = computed(() => {
    // Turn on the bars generally for headings
    // Or mirror your rule (e.g. only for title/meta issues)
    const name = props.issueName?.toLowerCase() || '';
    return true || name.includes('title tags') || name.includes('meta description');
  });
  function hasDeployedChange(row) {
    return typeof (row.deployedText || row.fix_text || row.fixText) === 'string'
      ? (row.deployedText || row.fix_text || row.fixText).trim().length > 0
      : false;
  }
  const activeLimits = computed(() => {
    // You can swap to META_DESCRIPTION on other issue types if desired
    return TITLE_TAG_LIMITS;
  });
  const maxLength = computed(() => activeLimits.value.STANDARD);
  function percent(value) {
    const s = Math.max(1, maxLength.value);
    return Math.min(100, Math.round((value / s) * 100));
  }
  function barBg(value) {
    const limits = activeLimits.value;
    if (value >= limits.STANDARD) return '#ef4444'; // too long
    if (value >= limits.PERFECT_MIN) return 'linear-gradient(90deg, #a855f7, #ec4899)'; // ✅
    if (value >= limits.GOOD_MIN) return '#8b5cf6'; // ⚠️
    return '#ec4899'; // ❌ too short
  }
  
  /* ---------- Per-section filtering/search ---------- */
  function filteredRows(section) {
    const { key, rows } = section;
    const q = (ui[key].query || '').trim().toLowerCase();
    let r = rows;
  
    if (ui[key].filter === 'yes') r = r.filter(isDeployed);
    else if (ui[key].filter === 'not') r = r.filter(x => !isDeployed(x));
  
    if (q) {
      r = r.filter(x =>
        ((x.pageUrl || x.url || '') + '').toLowerCase().includes(q) ||
        ((x.headingText || '') + '').toLowerCase().includes(q) ||
        ((x.suggestedFix || '') + '').toLowerCase().includes(q)
      );
    }
    return r;
  }
  
  /* ---------- Per-section pagination ---------- */
  function totalPages(section) {
    const total = filteredRows(section).length;
    return total === 0 ? 0 : Math.ceil(total / ui[section.key].pageSize);
  }
  function paged(section) {
    const key = section.key;
    const list = filteredRows(section);
    const pages = totalPages(section);
    if (ui[key].page > Math.max(1, pages)) ui[key].page = Math.max(1, pages || 1);
  
    const start = (ui[key].page - 1) * ui[key].pageSize;
    return list.slice(start, start + ui[key].pageSize);
  }
  function sectionStart(section) {
    if (filteredRows(section).length === 0) return 0;
    return (ui[section.key].page - 1) * ui[section.key].pageSize;
  }
  function sectionEnd(section) {
    if (filteredRows(section).length === 0) return 0;
    return Math.min(sectionStart(section) + ui[section.key].pageSize, filteredRows(section).length);
  }
  
  /* Reset page to 1 when filter/search/pageSize changes */
  watch(
    () => normalizedSections.value.map(s => [ui[s.key].filter, ui[s.key].query, ui[s.key].pageSize]),
    () => normalizedSections.value.forEach(s => (ui[s.key].page = 1)),
    { deep: true }
  );
  
  
  /* ---------- Small UI helper ---------- */
  function btnClass(active) {
    return active
      ? 'bg-surface-hover text-white border-gray-700'
      : 'bg-surface-inner text-white/80 border-gray-800 hover:text-white';
  }
  </script>
  
  <style scoped>
  /* reuses your style language */
  </style>
  
