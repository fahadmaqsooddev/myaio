<template>
  <div class="relative" :class="props?.rows?.length > 0 ? 'overflow-x-auto' : ''">
    <table class="w-full min-w-max bg-[#1a1a2e]">
      <thead class="bg-[#16213a]">
        <tr :class="rows.length > 0 ? '[&>*]:min-w-0 [&>*]:font-semibold [&>*]:px-6 [&>*]:py-2 whitespace-nowrap' : ''">
          <th
            v-for="(header, idx) in displayHeaders"
            :key="header"
            :ref="el => setHeaderRef(el, idx)"
            :class="[
              idx < stickyCount && rows.length > 0 ? 'sticky left-0 z-10 bg-[#16213a]' : '',
              rows.length > 0 ? 'uppercase tracking-wider font-semibold px-6 py-4 min-w-32 text-gray-400 text-xs' : 'text-lg font-bold py-4 px-2 text-gray-300'
            ]"
            :style="idx < stickyCount && rows.length > 0 ? { left: stickyLeft(idx) + 'px', width: stickyWidths[idx] + 'px' } : {}"
          >
            <template v-if="header.toLowerCase() === props.selectableKey.toLowerCase()">
              <div class="flex items-center gap-3">
                <input 
                  type="checkbox" 
                  :checked="allSelected" 
                  @change="toggleAll" 
                  class="h-4 w-4 rounded border-2 border-gray-600 bg-transparent checked:bg-purple-600 checked:border-purple-600 focus:ring-purple-500 focus:ring-offset-0 cursor-pointer"
                />
                <span>{{ prettifyHeader(header) }}</span>
              </div>
            </template>
            <template v-else>
              {{ prettifyHeader(header) }}
            </template>
          </th>
          <th v-if="rowActions" class="bg-[#16213a]"></th>
        </tr>
      </thead>

      <tbody class="bg-[#1a1a2e]">
        <tr v-if="rows.length === 0">
          <td :colspan="displayHeaders.length + (rowActions ? 1 : 0)" class="py-16 px-6 text-center text-gray-500">
            <div class="flex flex-col items-center justify-center">
              <svg class="w-16 h-16 text-gray-600 mb-4" fill="currentColor" viewBox="0 0 64 41">
                <g transform="translate(0 1)" fill="none" fill-rule="evenodd">
                  <ellipse class="fill-gray-700" cx="32" cy="33" rx="32" ry="7" />
                  <g class="fill-gray-600" fill-rule="nonzero">
                    <path
                      d="M55 12.76L44.854 1.258C44.367.474 43.656 0 42.907 0H21.093c-.749 0-1.46.474-1.947 1.257L9 12.761V22h46v-9.24z" />
                    <path
                      d="M41.613 15.931c0-1.605.994-2.93 2.227-2.931H55v18.137C55 33.26 53.68 35 52.05 35h-40.1C10.32 35 9 33.259 9 31.137V13h11.16c1.233 0 2.227 1.323 2.227 2.928v.022c0 1.605 1.005 2.901 2.237 2.901h14.752c1.232 0 2.237-1.308 2.237-2.913v-.007z" />
                  </g>
                </g>
              </svg>
              <p class="text-gray-400 text-lg">No data found</p>
            </div>
          </td>
        </tr>

        <tr
          v-for="(row, rowIdx) in rows"
          :key="row.id || rowIdx"
          class="border-b border-gray-800 hover:bg-[#252540] text-gray-200 transition-colors"
        >
          <td
            v-for="(header, idx) in displayHeaders"
            :key="header"
            :class="[
              rows.length > 0 ? 'px-6 py-4 min-w-32' : '',
              idx < stickyCount && rows.length > 0 ? 'sticky bg-[#1a1a2e] z-10 whitespace-nowrap' : ''
            ]"
            :style="idx < stickyCount && rows.length > 0 ? { left: stickyLeft(idx) + 'px', width: stickyWidths[idx] + 'px' } : {}"
          >
            <!-- ✅ SLOT FIRST -->
            <slot :name="'cell-' + header" :row="row">
              <!-- Fallback: HTML injection -->
              <div
                v-if="props.htmlKeys.includes(header)"
                v-html="row[header]"
                :class="[String(row[header] || '').length > 100 ? 'min-w-96' : '']"
              />
              <!-- Fallback: Plain text -->
              <div
                v-else
                :class="[row[header] && String(row[header]).length > 100 ? 'min-w-96' : '']"
              >
                {{ row[header] }}
              </div>
            </slot>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { ref, onMounted, nextTick, computed } from 'vue';

const props = defineProps({
  stickyColumns: { type: Number, default: 1 },
  headers: { type: Array, required: true },
  rows: { type: Array, required: true },
  rowActions: { type: Boolean, default: false },
  selectableKey: { type: String, default: '' },
  selectedRows: { type: Array, default: () => [] },
  htmlKeys: { type: Array, default: () => [] },
  hiddenColumns: { type: Array, default: () => [] }
});

const emit = defineEmits(['update:selectedRows']);

const _hidden = computed(() => props.hiddenColumns.map(h => String(h).toLowerCase()));
const displayHeaders = computed(() =>
  props.headers.filter(h => !_hidden.value.includes(String(h).toLowerCase()))
);
const stickyCount = computed(() => Math.min(props.stickyColumns, displayHeaders.value.length));

const selectedSet = computed(() => props.selectedRows);
const allSelected = computed(() => props.rows.length > 0 && props.rows.every(r => selectedSet.value.includes(r[props.selectableKey])));

function toggleAll(e) {
  emit('update:selectedRows', e.target.checked ? props.rows.map(r => r[props.selectableKey]) : []);
}
function toggleOne(val, checked) {
  emit('update:selectedRows', checked ? [...selectedSet.value, val] : selectedSet.value.filter(select => select != val));
}

const stickyWidths = ref([]);
const headerRefs = ref([]);

const setHeaderRef = (el, idx) => {
  if (el) headerRefs.value[idx] = el;
};
const stickyLeft = idx => {
  return stickyWidths.value.slice(0, idx).reduce((a, b) => a + b, 0);
};

onMounted(async () => {
  await nextTick();
  stickyWidths.value = headerRefs.value.map(th => th?.offsetWidth || 0);
});

function prettifyHeader(header) {
  return header.replace(/([A-Z])/g, ' $1').replace(/^./, s => s.toUpperCase());
}
</script>

<style scoped>
/* Custom checkbox styling for better dark theme support */
input[type="checkbox"] {
  -webkit-appearance: none;
  appearance: none;
  margin: 0;
  font: inherit;
  color: currentColor;
  width: 1rem;
  height: 1rem;
  border: 2px solid #4b5563;
  border-radius: 0.25rem;
  transform: translateY(-0.075em);
  display: grid;
  place-content: center;
  background-color: transparent;
  transition: all 0.2s;
}

input[type="checkbox"]:checked {
  background-color: #9333ea;
  border-color: #9333ea;
}

input[type="checkbox"]:checked::before {
  transform: scale(1);
}

input[type="checkbox"]::before {
  content: "";
  width: 0.65em;
  height: 0.65em;
  transform: scale(0);
  transition: 120ms transform ease-in-out;
  box-shadow: inset 1em 1em white;
  transform-origin: bottom left;
  clip-path: polygon(14% 44%, 0 65%, 50% 100%, 100% 16%, 80% 0%, 43% 62%);
}

input[type="checkbox"]:hover:not(:checked) {
  border-color: #9333ea;
}

/* Ensure sticky columns have proper shadows */
.sticky {
  box-shadow: 2px 0 5px -2px rgba(0,0,0,0.3);
}

/* Row hover effect */
tbody tr:hover td.sticky {
  background-color: #252540 !important;
}
</style>